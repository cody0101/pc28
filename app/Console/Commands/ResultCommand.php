<?php

namespace App\Console\Commands;


use App\Models\Azresult;
use App\Models\TgBot;
use App\Models\TgBotGroup;
use App\Services\ApiService;
use App\Services\ConfigService;
use App\Services\HttpService;
use App\Services\TaskService;
use App\Services\TelegramService;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use SergiX44\Nutgram\Nutgram;

class ResultCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    protected $telegram;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('开始...');

        $lastRequestTime = 0; // 上次请求时间戳
        $minRequestInterval = 3; // 最小请求间隔（秒）
        $errorRetryCount = 0; // 错误重试次数
        $maxErrorRetry = 5; // 最大错误重试次数
        $lastPeriod = null; // 上次成功获取的期号
        $samePeriodCount = 0; // 连续相同期号次数
        $maxSamePeriodCount = 10; // 最大连续相同期号次数（超过后强制检查）

        while (true) {
            $drawTs = time();
            $begin = strtotime(date('Y-m-d') . ' 19:00:00');
            $end   = strtotime(date('Y-m-d') . ' 19:30:00');
            
            // 维护时间段暂停
            if ($drawTs >= $begin && $drawTs <= $end) {
                sleep(5);
                continue;
            }

            // 检查是否需要请求（避免过于频繁）
            $timeSinceLastRequest = time() - $lastRequestTime;
            if ($timeSinceLastRequest < $minRequestInterval) {
                sleep($minRequestInterval - $timeSinceLastRequest);
            }

            try {
                $ApiService = new ApiService();
                $res = $ApiService->period();
                $lastRequestTime = time();
                
                if($res['code'] != 1){
                    $errorRetryCount++;
                    // 指数退避：错误次数越多，等待时间越长
                    $sleepTime = min(3 * pow(2, $errorRetryCount - 1), 30); // 最大30秒
                    $this->warn("请求失败，{$sleepTime}秒后重试 (第{$errorRetryCount}次)");
                    sleep($sleepTime);
                    continue;
                }

                // 请求成功，重置错误计数
                $errorRetryCount = 0;

                $resultData = $res['data'][0];
                $currentQihao = (int) $resultData['qihao'];
                $qihao = $currentQihao + 1;

                $this->syncDrawnPeriod($resultData);

                // 检测期号是否变化
                $periodChanged = ($lastPeriod !== null && $lastPeriod != $qihao);
                if ($periodChanged) {
                    // 期号变化，重置计数器
                    $samePeriodCount = 0;
                    $this->info("期号变化: {$lastPeriod} -> {$qihao}");
                } else if ($lastPeriod === $qihao) {
                    // 期号没变化，增加计数
                    $samePeriodCount++;
                    $this->warn("期号未变化: {$qihao} (连续{$samePeriodCount}次)");
                }

                $lastPeriod = $qihao;

                $drawTs = $this->resolveNextDrawTs($resultData, $res['countdown'] ?? '');
                if ($drawTs === false) {
                    $this->error("开奖时间解析失败: " . ($resultData['opentime'] ?? ''));
                    sleep(3);
                    continue;
                }
                if ($drawTs < time() - 3600 || $drawTs > time() + 3600) {
                    $this->error("开奖时间异常: " . date('Y-m-d H:i:s', $drawTs) . " (opentime={$resultData['opentime']})");
                    sleep(3);
                    continue;
                }
                $drawTime = date('Y-m-d H:i:s', $drawTs);
                $fengpan = ConfigService::getConfigValue('fengpan') ?? 30;
                $endTime = Carbon::parse($drawTime)->subSeconds($fengpan)->toDateTimeString();

                $info = Azresult::query()->where('period', $qihao)->first();
                $needWrite = !$info || $this->isInvalidDrawTime($info->draw_time);

                if ($needWrite) {
                    $payload = [
                        'period' => $qihao,
                        'end_time' => $endTime,
                        'draw_time' => $drawTime,
                    ];
                    if ($info) {
                        if (empty($info->result)) {
                            $payload['is_settled'] = 0;
                            $payload['is_closed'] = 0;
                            $payload['is_notify_30'] = 0;
                        }
                        $info->update($payload);
                        $this->info("修复期数: {$qihao}, 开奖时间: {$drawTime}");
                    } else {
                        $payload['start_time'] = now()->toDateTimeString();
                        Azresult::query()->create($payload);
                        $this->info("创建新期数: {$qihao}, 开奖时间: {$drawTime}");
                    }
                    $samePeriodCount = 0;
                } else {
                    // 已存在期数，计算到开奖时间的剩余时间
                    $remainingSeconds = strtotime($info->draw_time) - time();

                    // 如果期号连续多次未变化，缩短等待时间，避免卡住
                    if ($samePeriodCount >= $maxSamePeriodCount) {
                        $this->warn("期号连续{$samePeriodCount}次未变化，缩短等待时间继续检查");
                        sleep(10); // 只等待10秒后继续检查
                        continue;
                    }

                    if($remainingSeconds > 0){
                        // 根据剩余时间动态调整请求频率
                        if($remainingSeconds > 300){ // 距离开奖时间超过5分钟
                            // 如果期号没变化，缩短等待时间
                            $sleepTime = $periodChanged ? min($remainingSeconds - 60, 60) : 30; // 期号未变化时最多等待30秒
                            $this->info("距离开奖还有 {$remainingSeconds} 秒，等待 {$sleepTime} 秒后继续检查");
                            sleep($sleepTime);
                        }elseif($remainingSeconds > 60){ // 距离开奖时间1-5分钟
                            // 如果期号没变化，缩短等待时间
                            $sleepTime = $periodChanged ? min($remainingSeconds - 30, 30) : 15; // 期号未变化时最多等待15秒
                            $this->info("距离开奖还有 {$remainingSeconds} 秒，等待 {$sleepTime} 秒后继续检查");
                            sleep($sleepTime);
                        }elseif($remainingSeconds > 20){ // 距离开奖时间20-60秒
                            $sleepTime = $remainingSeconds - 10; // 等待到开奖前10秒
                            $this->info("距离开奖还有 {$remainingSeconds} 秒，等待 {$sleepTime} 秒");
                            sleep($sleepTime);
                        }else{
                            // 接近开奖时间，短暂等待后继续检查
                            sleep(5);
                        }
                    }else{
                        // 已过开奖时间，短暂等待后继续检查
                        $this->warn("期号 {$qihao} 已过开奖时间，继续检查新期号");
                        sleep(5);
                    }
                }
            }catch (\Exception $e){
                $errorRetryCount++;
                Log::error('=getData=>'.$e->getMessage());
                
                // 指数退避
                $sleepTime = min(3 * pow(2, $errorRetryCount - 1), 30);
                $this->error("异常: {$e->getMessage()}, {$sleepTime}秒后重试 (第{$errorRetryCount}次)");
                
                // 如果错误次数过多，延长等待时间
                if($errorRetryCount >= $maxErrorRetry){
                    $this->warn("错误次数过多，等待60秒后重置重试计数");
                    sleep(60);
                    $errorRetryCount = 0;
                }else{
                    sleep($sleepTime);
                }
            }
            
            // 基础等待时间，避免CPU占用过高
            sleep(1);
        }
    }

    private function syncDrawnPeriod(array $resultData): void
    {
        $period = (int) ($resultData['qihao'] ?? 0);
        $opennum = $resultData['opennum'] ?? '';
        $opentime = $resultData['opentime'] ?? '';
        if ($period <= 0 || $opennum === '' || $opentime === '') {
            return;
        }

        $nums = explode('+', $opennum);
        $row = Azresult::query()->where('period', $period)->first();
        $payload = [
            'period' => $period,
            'draw_time' => $opentime,
            'result' => json_encode($nums, JSON_UNESCAPED_UNICODE),
            'sum_num' => array_sum($nums),
            'is_open' => 1,
            'is_closed' => 1,
            'is_notify_30' => 1,
        ];

        if (!$row) {
            $payload['start_time'] = $opentime;
            $payload['end_time'] = $opentime;
            $payload['is_settled'] = 0;
            Azresult::query()->create($payload);
            $this->info("补写当期: {$period}, 开奖号码: {$opennum}");
            return;
        }

        $needFix = $this->isInvalidDrawTime($row->draw_time) || empty($row->result);
        if (!$needFix) {
            return;
        }
        if (empty($row->result)) {
            $payload['is_settled'] = 0;
        }
        if ($this->isInvalidDrawTime($row->draw_time) || empty($row->end_time) || strtotime((string) $row->end_time) < strtotime('2000-01-01')) {
            $payload['end_time'] = $opentime;
        }
        $row->update($payload);
        $this->info("修复当期: {$period}, 开奖号码: {$opennum}, 开奖时间: {$opentime}");
    }

    private function resolveNextDrawTs(array $resultData, string $countdown)
    {
        if (preg_match('/^(\d{1,2}):(\d{2})$/', trim($countdown), $m)) {
            $seconds = (int) $m[1] * 60 + (int) $m[2];
            if ($seconds >= 0 && $seconds <= 3600) {
                return time() + $seconds;
            }
        }
        $openTs = strtotime($resultData['opentime'] ?? '');
        if ($openTs === false) {
            $openTs = strtotime(date('Y-') . ($resultData['opentime'] ?? ''));
        }
        if ($openTs === false) {
            return false;
        }
        return $openTs + 210;
    }

    private function isInvalidDrawTime($drawTime): bool
    {
        $ts = strtotime((string) $drawTime);
        return $ts === false || $ts < strtotime('2000-01-01');
    }

}

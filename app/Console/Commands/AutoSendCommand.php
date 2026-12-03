<?php

namespace App\Console\Commands;


use App\Models\Azbet;
use App\Models\Azresult;
use App\Models\JoinGroups;
use App\Models\TgBot;
use App\Models\TgUser;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use SergiX44\Nutgram\Nutgram;

class AutoSendCommand extends Command
{
    /**
     * author [@cody](https://t.me/cody0512)
     * 自动发包
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'autosend';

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
        $botInfo = TgBot::query()->where('id', 1)->first();
        if(empty($botInfo)){
            $this->info('TgBot无数据...');
            return false;
        }
        $bot = TelegramService::getBot($botInfo->bot_token);
        $groupList = JoinGroups::query()->where('status',1)->get();
        while (true) {
            // 停盘时间 20:00-20:30 不发
            $drawTs = time();
            $begin = strtotime(date('Y-m-d') . ' 20:00:00');
            $end = strtotime(date('Y-m-d') . ' 20:30:00');
            if ($drawTs >= $begin && $drawTs <= $end) {
                sleep(5);
                continue;
            }

            $text = self::randomBetText();
            self::doBet($groupList[0], $text, $bot, []);

            sleep(mt_rand(5, 20));
        }


    }
    public static function randomBetText(): string
    {
        // 随机选择一个大玩法组：1=大小单双, 2=复式, 3=特殊, 4=点杀
        $type = mt_rand(1, 4);

        // =========================
        // 1. 普通 大/小/单/双（1-50000）
        // =========================
        if ($type === 1) {
            $base = ['大', '小', '单', '双'];
            $count = mt_rand(1, 2); // 可同时选择多个（符合你示例）
            $keys = array_rand($base, $count);

            if (!is_array($keys)) {
                $keys = [$keys];
            }

            $bets = [];
            foreach ($keys as $k) {
                $amount = mt_rand(10, 200);
                $bets[] = $base[$k] . $amount;
            }

            return implode(' ', $bets);
        }

        // =========================
        // 2. 复式（1-20000）
        // 小单 小双 大单 大双
        // =========================
        if ($type === 2) {
            $fu = ['小单', '小双', '大单', '大双'];
            $f = $fu[array_rand($fu)];
            $amount = mt_rand(10, 200);
            return $f . $amount;
        }

        // =========================
        // 3. 特殊玩法（对子/顺子/豹子/极大/极小）
        // =========================
        if ($type === 3) {
            $special = [
                '对子' => [1, 20],
                '顺子' => [1, 20],
                '豹子' => [1, 20],
                '极大' => [1, 20],
                '极小' => [1, 20],
            ];

            $key = array_rand($special);
            $range = $special[$key];
            $amount = mt_rand($range[0], $range[1]);

            return $key . $amount;
        }

        // =========================
        // 4. 点杀玩法（1-500）
        // 下注格式：
        //   100押3
        //   100.3
        // =========================
        if ($type === 4) {

            $amount = mt_rand(10, 200);

            // 随机点杀号码 0-27
            $num = mt_rand(0, 27);

            // 两种写法随机选择
            $mode = mt_rand(1, 2);

            if ($mode === 1) {
                // 例：100押3
                return "{$amount}押{$num}";
            } else {
                // 例：100.3
                return "{$amount}.{$num}";
            }
        }

        return '大10'; // fallback
    }

    public static function doBet($groupItem,$text, Nutgram $bot, array $opt): void
    {
// 解析下注
        $bets = TelegramService::parseBets($text);
        //Log::info($bets);
        if (empty($bets)) {
            //send_msg($bot, "无效的下注格式\n正确格式：<code>大10 小10 单10 双10</code>", $opt);
            return;
        }
        // 获取当前活跃期数
        $round = Azresult::where('is_open', true)
            ->where('is_closed', false)
            ->orderBy('draw_time', 'desc')
            ->first();

        if (!$round) {
            //send_msg($bot, "未开始！下注无效", $opt);
            return;
        }


        // 本期已下注过的用户不再重复下注，保证每期每个用户只下注一次，让不同玩家轮流出现
        $betUserIds = Azbet::query()->where('period', $round->period)->pluck('tg_id')->toArray();
        $user = TgUser::query()
            ->where('balance', '>', 10)
            ->where('auto_send', 1)
            ->when(!empty($betUserIds), function ($query) use ($betUserIds) {
                $query->whereNotIn('tg_id', $betUserIds);
            })
            ->orderBy(DB::raw('rand()'))
            ->first();
        if (!$user) {
            return;
        }

        $totalBet = 0;
        foreach ($bets as $bet) {
            $totalBet += $bet['amount'];
        }
        if ($totalBet > $user['balance']) {
            //send_msg($bot, "积分不足！总下注：{$totalBet}，当前积分：{$user['balance']}", $opt);
            return;
        }

        $chatType = 1;
        $userId = '****' . mb_substr($user['tg_id'], strlen($user['tg_id']) - 6);
        $userFirstName = "【私聊玩家-{$userId}】";
        foreach ($bets as $bet) {
            $odds = TelegramService::getOddsItem($bet['type']);
            if (!$odds) {
                continue;
            }
            if ($bet['amount'] > $odds['max_amount'] || $bet['amount'] < 1) {
                continue;
            }
            $betInfo = Azbet::query()->where('tg_id', $user['tg_id'])->where('period', $round->period)->where('bet_type', $bet['type'])->first();
            if (!$betInfo) {
                // 创建下注记录
                Azbet::create([
                    'tg_id' => $user['tg_id'],
                    'first_name' => $user['first_name'],
                    'username' => $user['username'],
                    'period' => $round->period,
                    'result_id' => $round->id,
                    'content' => $bet['raw'],
                    'bet_type' => $bet['type'],
                    'amount' => $bet['amount'],
                    'odds' => $odds['value'],
                    'chat_type' => $chatType,
                ]);
            } else {
                $betInfo->amount += $bet['amount'];
                $betInfo->save();
            }

        }
        $list = Azbet::query()->where('tg_id', $user['tg_id'])->where('period', $round->period)->get();
        $listText = '';
        foreach ($list as $item) {
            $amount = round($item['amount']);
            $listText .= "{$item['bet_type']} {$amount},";
        }
        $listText = trim($listText, ',');
        $balance = $user['balance'] - $totalBet;

        TgUser::query()->where('id', $user['id'])->update(['balance' => $balance]);



        $opt['chat_id'] = $groupItem['group_id'];
        $text = "{$userFirstName}\n✅下注内容\n-------\n{$listText}";
        send_msg($bot, $text, $opt);
    }
}

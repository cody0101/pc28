<?php

namespace App\Services;

use App\Models\Azbet;
use App\Models\Azresult;
use App\Models\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Geometry\Factories\RectangleFactory;
use Intervention\Image\ImageManager;
use Intervention\Image\Typography\FontFactory;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;

class TaskService
{

    public function main(Nutgram $bot)
    {
        $this->checkDailyCloseTip($bot);
        // ---- 8:00 - 8:30 停止执行所有逻辑 ----
        $now = time();
        $begin = strtotime(date('Y-m-d') . ' 19:00:00');
        $end   = strtotime(date('Y-m-d') . ' 19:30:00');

        if ($now >= $begin && $now <= $end) {
            // 防止 CPU 100%
            sleep(5);
            return false;
        }
        // 结算检测（优先于开盘，确保先公布上一期开奖结果再开始下一期下注）
        // 必须用 desc 取最新的未结算记录，因为 API 只返回最新一期的开奖结果
        $azResult = Azresult::query()->select('id', 'period', 'result', 'draw_time', 'end_time', 'is_closed')->where('draw_time', '<=', now())->where('draw_time', '>=', '2000-01-01 00:00:00')->where('is_settled', 0)->orderBy('id','desc')->first();
        if($azResult){
            // 停机太久、库里又没有开奖号码的旧期，对不上当前接口，跳过以免每轮都卡在它上面
            $missingStale = empty($azResult->result) && $this->isStalePeriod($azResult->draw_time, 1800);
            if (!$missingStale) {
                $settled = $this->settle($bot,$azResult);
                // 过期补结算不阻断开盘/封盘；当期结算成功才停，避免和开盘消息挤在同一轮
                if($settled && !$this->isStalePeriod($azResult->draw_time)) return true;
            }
        }
        // 开盘检测
        $azResult = Azresult::query()->select('id', 'period', 'end_time', 'is_closed')->where('start_time', '<=', now())->where('draw_time', '>=', '2000-01-01 00:00:00')->where('is_open', 0)->orderBy('id','desc')->first();
        if($azResult){
            $azResult->is_open = 1;
            $azResult->save();
            if ($this->isStalePeriod($azResult->end_time)) {
                // 补历史期只改状态，不再往群里发开盘
            } else {
                $this->sendStart($bot,$azResult->period);
                return true;
            }
        }
        //封盘提醒
        $azResult = Azresult::query() ->select('id', 'period', 'end_time', 'is_closed', 'is_notify_30')->where('end_time', '<=',now()->addSeconds(30))->where('draw_time', '>=', '2000-01-01 00:00:00')->where('is_notify_30', 0)->orderBy('id','desc')->first();
        if($azResult){
            $azResult->is_notify_30 = 1;
            $azResult->save();
            $seconds = strtotime($azResult->end_time) - time();
            if ($seconds >= 1 && $seconds <= 60) {
                $this->send30Tip($bot,$azResult->period,$seconds);
                return true;
            }
        }
        //封盘检测
        $azResult = Azresult::query() ->select('id', 'period', 'end_time', 'is_closed')->where('end_time', '<=', now())->where('draw_time', '>=', '2000-01-01 00:00:00')->where('is_closed', 0)->orderBy('id','desc')->first();
        if($azResult){
            $azResult->is_closed = 1;
            $azResult->save();
            if ($this->isStalePeriod($azResult->end_time)) {
                // 补历史期只改状态，不再往群里发封盘和下注名单
            } else {
                $this->overTip($bot,$azResult->period);
                return true;
            }
        }
    }

    /**
     * 开奖/封盘时间早于当前超过 $seconds 秒，视为停机补数，不再向群里补发。
     */
    private function isStalePeriod($time, int $seconds = 900): bool
    {
        $ts = strtotime((string) $time);
        return $ts !== false && $ts < time() - $seconds;
    }


    private function sendStart(Nutgram $bot, $period)
    {
        $me = $bot->getMe();
        $rule_url = ConfigService::getConfigValue('rule_url');
        $period_start = ConfigService::getConfigValue('period_start');
        $text = "❗第 {$period} 期
{$period_start}

<a href='{$rule_url}'>📖赔率规则</a> <a href='https://t.me/{$me->username}'>👉输赢流水查询</a>
";
//        $helpText = TelegramService::helpText();
//
//        $text .= $helpText;
        $InlineKeyboardMarkup = get_keyboard('下注', 2);
        $opt = ['chat_id'=>$bot->getGlobalData('chat_id'),'reply_markup'=>$InlineKeyboardMarkup,'disable_web_page_preview'=>true];
        $bet_start_photo = ConfigService::getConfigValue('bet_start_photo');
        if($bet_start_photo){
            $opt['caption'] = $text;
            send_photo($bot,$bet_start_photo,$opt);
        }else{
            send_msg($bot,$text,$opt);
        }
    }
    private function send30Tip(Nutgram $bot,$period,$seconds)
    {
        $text = "------ 封盘提醒 ------
{$period}期封盘剩下 <b>{$seconds}</b> 秒！
封盘倒计时";
        $opt = ['chat_id'=>$bot->getGlobalData('chat_id')];
        send_msg($bot,$text,$opt);
    }

    private function overTip(Nutgram $bot, $period)
    {
        $period_end = ConfigService::getConfigValue('period_end');
        $text = "<b>{$period}期</b>
{$period_end}
";
        $opt = ['chat_id'=>$bot->getGlobalData('chat_id')];
        $bet_end_photo = ConfigService::getConfigValue('bet_end_photo');
        if($bet_end_photo){
            $opt['caption'] = $text;
            send_photo($bot,$bet_end_photo,$opt);
        }else{
            send_msg($bot,$text,$opt);
        }
        sleep(1);
        $this->betUser($bot,$period);
    }

    private function betUser(Nutgram $bot, mixed $period)
    {
        //
        $text = "-----本期下注玩家-----\n\n";

        $list = Azbet::query()->with(['user','oddsConfig'])->where('period',$period)->get();
        $chunkSize = 50; // 每批发送的条目数
        $chunks = $list->chunk($chunkSize); // 将数据分割成多个小块

        $opt = ['chat_id' => $bot->getGlobalData('chat_id')];
        // 遍历每个小块并分批发送
        foreach ($chunks as $index => $chunk) {
            $currentText = ($index === 0) ? $text : "-----下注玩家（续）-----\n\n"; // 后续批次标题
            foreach ($chunk as $item) {
                $amount = round($item['amount']);
                if($item['chat_type']==1){
                    $firstName = '私聊玩家【****'.mb_substr($item['tg_id'], strlen($item['tg_id'])-6).'】' ;
                }else{
                    $firstName = $item['first_name'];
                }
                $currentText .= "【{$firstName}】 {$item['bet_type']} <b>{$amount}</b>\n";
            }
            send_msg($bot, $currentText, $opt); // 发送当前批次
        }
//        Log::info($period.'$bets===>'.json_encode($bets,256));
//        $apiService = new ApiService();
//        $apiService->doBet($period,$bets);
    }


    private function settle(Nutgram $bot, $azResult): bool
    {
        if(empty($azResult->result)){
            // 获取开奖结果
            $ApiService = new ApiService();
            $res = $ApiService->period();
            if($res['code'] != 1){
                Log::error('$res[code] != 1:'.json_encode($res,256));
                return false;
            }
            $resultData = $res['data'][0];
//            Log::info('qihao='.$resultData['qihao']);
            if($resultData['qihao'] != $azResult->period){
                //Log::error('qihao==:'.$resultData['qihao'].'==$azResult->period=='.$azResult->period);
                return false;
            }
            $result = explode('+', $resultData['opennum']);
        }else{
            $result = json_decode($azResult->result,true);
        }

        $sum = array_sum($result);
        try {
            $azResult->update(['result' => $result, 'sum_num' => $sum, 'is_settled' => true]);
        }catch (\Exception $e){
            Log::error('azResult->update=='.$e);
        }


        // 检查是否为特殊号码13、14
        $isSpecialNumber = ($sum == 13 || $sum == 14);

        // 结算所有下注
        $betList = Azbet::query()->where('result_id', $azResult->id)->get();
        $winArr = [];
        foreach ($betList as $bet){
            $isWin = $this->checkWin($bet->bet_type, $result, $sum);

            // 计算实际赔率（处理特殊号码情况）
            $actualOdds = $this->getActualOdds($bet->bet_type, $bet->odds, $isSpecialNumber, $isWin);

            $payout = $isWin ? $bet->amount * $actualOdds : 0;
            $status = 2;
            if ($isWin) {
                $status = 1;
                $bet->user->increment('balance', $payout);
                $winText = "{$bet->bet_type} 中 <b>{$payout}</b>";
                if ($isSpecialNumber && in_array($bet->bet_type, ['大', '小', '单', '双', '小单', '小双', '大单', '大双'])) {
                    $winText .= " (特殊赔率)";
                }
                $winArr[$bet->tg_id][] = $winText;
            }
            $bet->update([
                'status' => $status,
                'prize' => $payout
            ]);
        }
        $betSumArr = Azbet::query()->select(['first_name','tg_id','chat_type',DB::raw('sum(prize-amount) as sum')])
            ->where('result_id', $azResult->id)->groupBy(['first_name','tg_id','chat_type'])->get();
        $winText = '';
        foreach ($betSumArr as $val){
            $sumAmount = round($val['sum']);
            if($val['chat_type']==1){
                $firstName = '私聊玩家【****'.mb_substr($val['tg_id'], strlen($val['tg_id'])-6).'】' ;
            }else{
                $firstName = "【{$val['first_name']}】";
            }
            $winText .= "\n\n{$firstName}[{$sumAmount}]\n";
            if(isset($winArr[$val['tg_id']])){
                $winText .= implode("\n",$winArr[$val['tg_id']]);
            }
        }
        // 停机补结算：注单照常入账，超过 15 分钟的旧期不再往群里补发
        if ($this->isStalePeriod($azResult->draw_time ?? $azResult->end_time)) {
            Log::info('跳过过期开奖播报: '.$azResult->period);
            return true;
        }
        $this->sendResultMessage($bot,$azResult->period, $result,$winText);
        $this->sendLotteryResultImg($bot);
        return true;
    }

    /**
     * 获取实际赔率（处理特殊号码情况）
     */
    private function getActualOdds(string $betType, float $originalOdds, bool $isSpecialNumber, bool $isWin): float
    {
        // 如果不是特殊号码13、14，或者没有中奖，返回原始赔率
        if (!$isSpecialNumber || !$isWin) {
            return $originalOdds;
        }

        // 两面玩法：大/小/单/双，特殊赔率1.6
        if (in_array($betType, ['大', '小', '单', '双'])) {
            return 1.6;
        }

        // 复式玩法：小单/小双/大单/大双，特殊赔率1（返还本金）
        if (in_array($betType, ['小单', '小双', '大单', '大双'])) {
            return 1.0;
        }

        // 其他玩法保持原始赔率
        return $originalOdds;
    }

    private function checkWin(string $betType, array $numbers, $sumNum): int
    {
        // PC28是3个数字，总和范围0-27
        $num1 = (int)$numbers[0];
        $num2 = (int)$numbers[1];
        $num3 = (int)$numbers[2];

        // 两面玩法 - 大/小/单/双
        if ($betType === '大') return $sumNum >= 14 && $sumNum <= 27 ? 1 : 0;
        if ($betType === '小') return $sumNum >= 0 && $sumNum <= 13 ? 1 : 0;
        if ($betType === '单') return $sumNum % 2 === 1 ? 1 : 0;
        if ($betType === '双') return $sumNum % 2 === 0 ? 1 : 0;

        // 复式玩法 - 小单/小双/大单/大双
        if ($betType === '小单') return ($sumNum >= 0 && $sumNum <= 13 && $sumNum % 2 === 1) ? 1 : 0;
        if ($betType === '小双') return ($sumNum >= 0 && $sumNum <= 13 && $sumNum % 2 === 0) ? 1 : 0;
        if ($betType === '大单') return ($sumNum >= 14 && $sumNum <= 27 && $sumNum % 2 === 1) ? 1 : 0;
        if ($betType === '大双') return ($sumNum >= 14 && $sumNum <= 27 && $sumNum % 2 === 0) ? 1 : 0;

        // 特殊玩法 - 对子/顺子/豹子
        if ($betType === '对子') {
            return (($num1 === $num2 && $num2 !== $num3) ||
                ($num2 === $num3 && $num3 !== $num1) ||
                ($num1 === $num3 && $num3 !== $num2)) ? 1 : 0;
        }

        if ($betType === '顺子') {
            $sorted = [$num1, $num2, $num3];
            sort($sorted);
            // 顺子判断：连续数字或包含0,9的特殊情况
            $isStraight = ($sorted[1] - $sorted[0] === 1 && $sorted[2] - $sorted[1] === 1);
            $isSpecial = ($sorted[0] === 0 && $sorted[1] === 8 && $sorted[2] === 9) ||
                ($sorted[0] === 0 && $sorted[1] === 1 && $sorted[2] === 9);
            return $isStraight || $isSpecial ? 1 : 0;
        }

        if ($betType === '豹子') return ($num1 === $num2 && $num2 === $num3) ? 1 : 0;

        // 极大/极小
        if ($betType === '极大') return $sumNum >= 22 && $sumNum <= 27 ? 1 : 0;
        if ($betType === '极小') return $sumNum >= 0 && $sumNum <= 5 ? 1 : 0;

        // 点杀玩法 - 押具体总和数字
        if (preg_match('/^点杀(\d+)$/', $betType, $matches)) {
            $targetSum = (int)$matches[1];
            return $sumNum === $targetSum ? 1 : 0;
        }

        return 0;
    }

    private function sendResultMessage($bot, $period, $resultArr, $winText = '')
    {
        $sum = array_sum($resultArr);
        $sumbs = $sum >= 14 ? '大' : '小';
        $sumds = $sum % 2 === 1 ? '单' : '双';
        $resultText = implode(' + ', $resultArr);

        // PC28只有3个数字，不需要龙虎
        $special_type = $this->getPc28Special($resultArr);

        $text = "🎰 <b>{$period}</b> 期开奖号码

🔹<b>{$resultText} = {$sum}</b>

大小|单双|组合类型
----------------------------
<b> {$sumbs} | {$sumds} | {$special_type}</b>
";

        // 特殊号码13、14提示
        if ($sum == 13 || $sum == 14) {
            $text .= "\n⚠️ 特殊号码 {$sum}，大小单双赔率1:1.6，复式返还本金";
        }

        $opt = ['chat_id' => $bot->getGlobalData('chat_id')];
        send_msg($bot, $text, $opt);
        $text2 = "----- 本期成绩单 -----{$winText}";
        $resultPhoto = ConfigService::getConfigValue('result_photo');
        if($resultPhoto){
            $opt['caption'] = $text2;
            send_photo($bot, $resultPhoto, $opt);
        }else{
            send_msg($bot, $text2, $opt);
        }
    }

    public function sendLotteryResultImg(Nutgram $bot)
    {
        $jndResult = Azresult::query()->whereNotNull('result')->orderBy('id', 'desc')->limit(10)->get();
        $resultData = [];
        foreach ($jndResult as $value) {
            $resultArr = json_decode($value->result, true);
            $sum = array_sum($resultArr);

            $resultData[] = [
                'period' => $value->period,
                'numbers' => $resultArr,
                'special' => $sum ?? 0,
                'size' => $sum >= 14 ? '大' : '小',
                'parity' => $sum % 2 === 1 ? '单' : '双',
                'combo_type' => $this->getPc28Special($resultArr),
            ];
        }
        $savePath = storage_path('app/lottery_result.png');
        $this->genPc28LotteryResultImg($resultData, $savePath);
        $resultPhoto = InputFile::make(fopen($savePath, 'r+'));
        send_photo($bot, $resultPhoto, ['chat_id' => $bot->getGlobalData('chat_id')]);
        sleep(2);
        unlink($savePath);
    }

    public function genPc28LotteryResultImg($data, $savePath)
    {
        $manager = new ImageManager(new Driver());
        $rowHeight = 50;
        $headerHeight = $rowHeight + 30;
        $bgHeight = $headerHeight + count($data) * $rowHeight;

        // PC28列定义
        $colWidths = [
            '期数' => 100,
            '结果' => 150,   // 3个数字球
            '特码' => 50,
            '大小' => 50,
            '单双' => 50,
            '组合' => 80,    // 组合类型
        ];

        $totalWidth = array_sum($colWidths);
        $image = $manager->create($totalWidth, $bgHeight)->fill('#f0f5ff');

        $headers = array_keys($colWidths);
        $headerY = 25;
        $fontSize = 16;

        $boldFontPath = public_path('fonts/msyhbd.ttf');

        // 绘制表头
        $currentX = 0;
        foreach ($headers as $header) {
            $width = $colWidths[$header];
            $image->drawRectangle($currentX, $headerY - $rowHeight / 2, function (RectangleFactory $rectangle) use ($width, $rowHeight) {
                $rectangle->size($width, $rowHeight);
                $rectangle->background('#283c64');
                $rectangle->border('#000000', 1);
            });

            $image->text($header, $currentX + $width / 2, $headerY, function (FontFactory $font) use ($fontSize, $boldFontPath) {
                $font->file($boldFontPath);
                $font->size($fontSize);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('middle');
            });

            $currentX += $width;
        }

        // 数字球颜色
        $ballColors = [
            '#dc3232', '#3278dc', '#32b450', '#a032dc', '#dc9632',
            '#dc3282', '#32c8c8', '#c8c832', '#9664c8', '#46b496'
        ];

        // 绘制表格内容
        foreach ($data as $rowIndex => $row) {
            $y = $headerY + ($rowIndex + 1) * $rowHeight;
            $currentX = 0;

            foreach ($headers as $header) {
                $width = $colWidths[$header];
                $cellValue = $this->getPc28CellValue($header, $row);

                list($bgColor, $textColor) = $this->getPc28CellStyle($header, $row);

                // 绘制单元格
                $image->drawRectangle($currentX, $y - $rowHeight / 2, function (RectangleFactory $rectangle) use ($bgColor, $width, $rowHeight) {
                    $rectangle->size($width, $rowHeight);
                    $rectangle->background($bgColor);
                    $rectangle->border('#000000', 1);
                });

                // 特殊处理"结果"列（绘制3个数字球）
                if ($header === '结果') {
                    $ballRadius = 14;
                    $ballSpacing = 40;
                    $startX = $currentX + 25;
                    $centerY = $y;

                    foreach ($row['numbers'] as $number) {
                        $colorIndex = $number % count($ballColors);
                        $ballColor = $ballColors[$colorIndex];

                        // 绘制球
                        $image->drawCircle($startX, $centerY, function ($draw) use ($ballRadius, $ballColor) {
                            $draw->radius($ballRadius);
                            $draw->background($ballColor);
                            $draw->border('#fff', 1);
                        });

                        // 绘制球内数字
                        $image->text($number, $startX, $centerY, function (FontFactory $font) use ($boldFontPath) {
                            $font->file($boldFontPath);
                            $font->size(16);
                            $font->color('#ffffff');
                            $font->align('center');
                            $font->valign('middle');
                        });

                        $startX += $ballSpacing;
                    }
                }
                // 其他列绘制文本
                else {
                    $image->text($cellValue, $currentX + $width / 2, $y, function (FontFactory $font) use ($fontSize, $boldFontPath, $textColor) {
                        $font->file($boldFontPath);
                        $font->size($fontSize);
                        $font->color($textColor);
                        $font->align('center');
                        $font->valign('middle');
                    });
                }

                $currentX += $width;
            }
        }

        // 绘制底部信息
        $image->text(date('Y-m-d H:i:s'), $totalWidth - 10, $bgHeight - 10, function (FontFactory $font) use ($boldFontPath) {
            $font->file($boldFontPath);
            $font->size(12);
            $font->color('#666666');
            $font->align('right');
        });

        $image->save($savePath);
    }

    private function getPc28CellValue($header, $row)
    {
        switch ($header) {
            case '期数': return $row['period'];
            case '特码': return $row['special'];
            case '大小': return $row['size'];
            case '单双': return $row['parity'];
            case '组合': return $row['combo_type'] ?? '无';
            default: return '';
        }
    }

    private function getPc28CellStyle($header, $row)
    {
        $bgColor = '#ffffff';
        $textColor = '#000000';

        switch ($header) {
            case '特码':
                $textColor = '#a032dc';
                break;

            case '大小':
                $textColor = $row['size'] === '大' ? '#dc3232' : '#3278dc';
                break;

            case '单双':
                $textColor = $row['parity'] === '单' ? '#dc3232' : '#3278dc';
                break;

            case '组合':
                $value = $row['combo_type'] ?? '无';
                $textColor = match($value) {
                    '豹子' => '#a032dc',    // 紫色
                    '顺子' => '#32b450',    // 绿色
                    '对子' => '#3278dc',    // 蓝色
                    '杂六' => '#dc3232',    // 红色
                    default => '#aaaaaa'    // 灰色
                };
                break;
        }

        return [$bgColor, $textColor];
    }

    public function getPc28Special(array $nums)
    {
        if (count($nums) !== 3) {
            return '杂六';
        }

        $num1 = (int)$nums[0];
        $num2 = (int)$nums[1];
        $num3 = (int)$nums[2];

        // 豹子判断
        if ($num1 === $num2 && $num2 === $num3) {
            return '豹子';
        }

        // 对子判断
        if ($num1 === $num2 || $num2 === $num3 || $num1 === $num3) {
            return '对子';
        }

        // 顺子判断
        $sorted = [$num1, $num2, $num3];
        sort($sorted);

        $isStraight = ($sorted[1] - $sorted[0] === 1 && $sorted[2] - $sorted[1] === 1);
        $isSpecial = ($sorted[0] === 0 && $sorted[1] === 8 && $sorted[2] === 9) ||
            ($sorted[0] === 0 && $sorted[1] === 1 && $sorted[2] === 9);

        if ($isStraight || $isSpecial) {
            return '顺子';
        }

        return '杂六';
    }

    private function checkDailyCloseTip(Nutgram $bot)
    {
        // Redis key 防止重复发送
        $redisKey = 'close_tip_1900_' . date('Ymd');

        // 已发送过就不再发
        if (Redis::get($redisKey)) {
            return;
        }

        // 当前时间
        $now = now()->format('H:i');

        // 到 19:00 就发一次
        if ($now >= '19:00' && $now < '19:01') {

            $text = "📢📢尊敬的各位老板：\n"
                ."⚠️官方停盘休息，请耐心等待官方开盘后方可下注\n\n"
                ."⏰(北京时间)官方休盘 19:00-19:30左右（30分钟）";

            $opt = ['chat_id' => $bot->getGlobalData('chat_id')];
            send_msg($bot, $text, $opt);

            // 写入 redis，今天不再重复发送
            Redis::setex($redisKey, 86400, 1);
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Azresult;
use App\Models\Forecast;
use App\Models\TgBot;
use App\Services\ApiService;
use App\Services\ConfigService;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ForecastCommand extends Command
{
    /** author [@cody](https://t.me/cody0101)
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'forecast';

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
     * @return void
     */
    public function handle()
    {
        $this->info('开始...');
        $botInfo = TgBot::query()->where('id', 1)->first();
        if (empty($botInfo)) {
            return;
        }

        $bot = TelegramService::getBot($botInfo->bot_token);
        while (true) {
            try {
                $chatId = ConfigService::getConfigValue('forecast_chat_id');
                if (empty($chatId)) {
                    sleep(5);
                    continue;
                }
                $azResult = Azresult::query()->select('id', 'period')->where('is_open', 1)->where('is_settled', 0)->orderBy('id', 'desc')->first();
                if ($azResult) {
                    $period = $azResult->period;
                    $count = Forecast::query()->where('period', $period)->count();
                    if ($count == 0) {
                        $apiService = new ApiService();
                        $res = $apiService->forecast();
                        //Log::info('===>' . json_encode($res, 256));
                        if ($res['success'] != 'true') {
                            sleep(5);
                            continue;
                        }
                        $resultData = $res['result'];
                        //Log::info($resultData[0]['period'] . '==period=>' . $period);
                        if ($resultData[0]['period'] == $period) {
                            $data = $resultData[0]['data'];

                            $text = "<b>{$period}</b> 期 等待开奖...\n\n";
                            $text .= "第一球 {$data[1]['referenceNum']} {$data[1]['bigOrSmall']} {$data[1]['singleOrDouble']}\n";
                            $text .= "第二球 {$data[2]['referenceNum']} {$data[2]['bigOrSmall']} {$data[2]['singleOrDouble']}\n";
                            $text .= "第三球 {$data[3]['referenceNum']} {$data[3]['bigOrSmall']} {$data[3]['singleOrDouble']}\n";
                            $text .= "第四球 {$data[4]['referenceNum']} {$data[4]['bigOrSmall']} {$data[4]['singleOrDouble']}\n";
                            $text .= "第五球 {$data[5]['referenceNum']} {$data[5]['bigOrSmall']} {$data[5]['singleOrDouble']}\n";
                            $text .= "龙虎       {$data[0]['referenceNum']}\n\n";
                            $text .= "🔥打造澳洲幸运5史上最优待遇🔥
👉澳5客服：@ywyw0066 @ywyw0088

👉澳五预测稳赢计划群:@ywaozw01
👉澳五赔率规则群:@aozxy5

㊗️各位老板把把爆庄";
                            $response = send_msg($bot, $text, ['chat_id' => $chatId]);
                            if(!$response){
                                sleep(5);
                                continue;
                            }
                            $messageId = $response->message_id;
                            $insert = [
                                'message_id' => $messageId,
                                'period' => $period,
                                'data' => json_encode($data, 256),

                            ];
                            Forecast::query()->create($insert);
                            $lastPeriod = $period - 1;
                            $lastResult = Azresult::query()->select('id', 'result')->where('period', $lastPeriod)->first();
                            if ($lastResult) {
                                $resultArr = json_decode($lastResult->result, true);
                                $lastForecast = Forecast::query()->where('period', $lastPeriod)->first();
                                if ($lastForecast) {

                                    $lastData = json_decode($lastForecast->data, true);

                                    $num1 = $resultArr[0];
                                    $num1Coin = get_num_icon($num1);
                                    $referenceNum1 = str_replace($num1, $num1Coin, $lastData[1]['referenceNum']);
                                    $bigOrSmall1 = $num1 > 4 ? '大' : '小';
                                    $lastData[1]['bigOrSmall'] = $bigOrSmall1 == $lastData[1]['bigOrSmall'] ? "✅{$lastData[1]['bigOrSmall']}" : $lastData[1]['bigOrSmall'];
                                    $singleOrDouble1 = $num1 % 2 == 0 ? '双' : '单';
                                    $lastData[1]['singleOrDouble'] = $singleOrDouble1 == $lastData[1]['singleOrDouble'] ? "✅{$lastData[1]['singleOrDouble']}" : $lastData[1]['singleOrDouble'];

                                    $num2 = $resultArr[1];
                                    $num2Coin = get_num_icon($num2);
                                    $referenceNum2 = str_replace($num2, $num2Coin, $lastData[1]['referenceNum']);
                                    $bigOrSmall2 = $num2 > 4 ? '大' : '小';
                                    $lastData[2]['bigOrSmall'] = $bigOrSmall2 == $lastData[2]['bigOrSmall'] ? "✅{$lastData[2]['bigOrSmall']}" : $lastData[2]['bigOrSmall'];
                                    $singleOrDouble2 = $num2 % 2 == 0 ? '双' : '单';
                                    $lastData[2]['singleOrDouble'] = $singleOrDouble2 == $lastData[2]['singleOrDouble'] ? "✅{$lastData[2]['singleOrDouble']}" : $lastData[2]['singleOrDouble'];

                                    $num3 = $resultArr[2];
                                    $num3Coin = get_num_icon($num3);
                                    $referenceNum3 = str_replace($num3, $num3Coin, $lastData[1]['referenceNum']);
                                    $bigOrSmall3 = $num3 > 4 ? '大' : '小';
                                    $lastData[3]['bigOrSmall'] = $bigOrSmall3 == $lastData[3]['bigOrSmall'] ? "✅{$lastData[3]['bigOrSmall']}" : $lastData[3]['bigOrSmall'];
                                    $singleOrDouble3 = $num3 % 2 == 0 ? '双' : '单';
                                    $lastData[3]['singleOrDouble'] = $singleOrDouble3 == $lastData[3]['singleOrDouble'] ? "✅{$lastData[3]['singleOrDouble']}" : $lastData[3]['singleOrDouble'];

                                    $num4 = $resultArr[3];
                                    $num4Coin = get_num_icon($num4);
                                    $referenceNum4 = str_replace($num4, $num4Coin, $lastData[1]['referenceNum']);
                                    $bigOrSmall4 = $num4 > 4 ? '大' : '小';
                                    $lastData[4]['bigOrSmall'] = $bigOrSmall4 == $lastData[4]['bigOrSmall'] ? "✅{$lastData[4]['bigOrSmall']}" : $lastData[4]['bigOrSmall'];
                                    $singleOrDouble4 = $num4 % 2 == 0 ? '双' : '单';
                                    $lastData[4]['singleOrDouble'] = $singleOrDouble4 == $lastData[4]['singleOrDouble'] ? "✅{$lastData[4]['singleOrDouble']}" : $lastData[4]['singleOrDouble'];

                                    $num5 = $resultArr[4];
                                    $num5Coin = get_num_icon($num5);
                                    $referenceNum5 = str_replace($num5, $num5Coin, $lastData[1]['referenceNum']);
                                    $bigOrSmall5 = $num5 > 4 ? '大' : '小';
                                    $lastData[5]['bigOrSmall'] = $bigOrSmall5 == $lastData[5]['bigOrSmall'] ? "✅{$lastData[5]['bigOrSmall']}" : $lastData[5]['bigOrSmall'];
                                    $singleOrDouble5 = $num5 % 2 == 0 ? '双' : '单';
                                    $lastData[5]['singleOrDouble'] = $singleOrDouble5 == $lastData[5]['singleOrDouble'] ? "✅{$lastData[5]['singleOrDouble']}" : $lastData[5]['singleOrDouble'];

                                    $special = $num1>$num5?'龙':($num1<$num5?'虎':'和');

                                    $lastData[0]['referenceNum'] = $lastData[0]['referenceNum']==$special?'✅'.$lastData[0]['referenceNum']:$lastData[0]['referenceNum'];

                                    $text = "<b>{$lastForecast->period}</b> 期 \n\n";
                                    $text .= "第一球 {$num1Coin} {$referenceNum1} {$lastData[1]['bigOrSmall']} {$lastData[1]['singleOrDouble']}\n";
                                    $text .= "第二球 {$num2Coin} {$referenceNum2} {$lastData[2]['bigOrSmall']} {$lastData[2]['singleOrDouble']}\n";
                                    $text .= "第三球 {$num3Coin} {$referenceNum3} {$lastData[3]['bigOrSmall']} {$lastData[3]['singleOrDouble']}\n";
                                    $text .= "第四球 {$num4Coin} {$referenceNum4} {$lastData[4]['bigOrSmall']} {$lastData[4]['singleOrDouble']}\n";
                                    $text .= "第五球 {$num5Coin} {$referenceNum5} {$lastData[5]['bigOrSmall']} {$lastData[5]['singleOrDouble']}\n";
                                    $text .= "龙虎       {$lastData[0]['referenceNum']}\n\n";
                                    $text .= "🔥打造澳洲幸运5史上最优待遇🔥
👉澳5客服：@ywyw0066 @ywyw0088

👉澳五预测稳赢计划群:@ywaozw01
👉澳五赔率规则群:@aozxy5

㊗️各位老板把把爆庄";
                                    $response = edit_msg($bot, $text, ['message_id' => $lastForecast->message_id, 'chat_id' => $chatId]);
                                }
                            }
                        }
                    }
                }


            } catch (\Exception $e) {
                Log::error($e);
            }
            sleep(5);
            //$this->info('==>' . now()->toDateTimeString());
        }
    }
}

<?php

namespace App\Console\Commands;


use App\Constants\TrcToken;
use App\Models\RechargeRecord;
use App\Models\TgBot;
use App\Models\TgUser;
use App\Services\ConfigService;
use App\Services\TelegramService;
use App\Services\TrcService;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;

class PayCheckCommand extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'paycheck';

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
     * @throws \Exception
     */
    public function handle()
    {
        $this->info('开始...');
        $botInfo = TgBot::query()->where('id',1)->first();
        if(empty($botInfo)){
            $this->info('机器人数据不存在');
            return;
        }


        $bot = TelegramService::getBot($botInfo->bot_token);
        for($i=0;$i<6;$i++){
            $recordList = RechargeRecord::query()->where('status', 0)->get();
            if ($recordList->isEmpty()) {
                sleep(3);
                continue;
            }
            foreach ($recordList as $record) {
                if (strtotime($record['created_at']) + (int)config('tron.valid_time') < time()) {
                    try {
                        $bot->sendMessage(trans('telegram.recharge_err'), chat_id:$record->chat_id, parse_mode:ParseMode::HTML);
                    } catch (\Exception $e) {

                    }
                    $record->status = 2;
                    $record->save();
                    continue;
                }
                $this->checkTrcTransfer($bot, $record);
                sleep(1);
            }
            sleep(8);
        }
    }

    public function checkTrcTransfer($bot, $record)
    {
        $recharge_addr = ConfigService::getConfigValue('trx_addr');
        $checkAmount = number_format($record['amount'], 4, '.', '');
        $contract = TrcToken::USDT;

//        $result = TrcService::request($recharge_addr);
//        if($result['status']==0){
//            Log::error($result['msg']);
//            return false;
//        }
//        $data = $result['data'];
//        $totalCount = $data['total'];
//        $pageSize = 100;
//        $endPage = ceil($totalCount / $pageSize);//总页数
        try {
            $result = TrcService::request($recharge_addr, 0, 20);
            if($result['status']==0){
                Log::error($result['msg']);
                return false;
            }
            $data = $result['data'];
            if ($data && isset($data['token_transfers'])) {
                foreach ($data['token_transfers'] as $transaction) {
                    if ($transaction['contract_address'] == $contract && $transaction['quant'] > 0 && $transaction['status'] == 0) {
                        $amount = number_format($transaction['quant'] / pow(10, 6), 4, '.', ''); // USDT小数位数为6位
                        //to_address
                        if ($amount == $checkAmount) {
                            $count = RechargeRecord::query()->where('transaction_id', $transaction['transaction_id'])->count();
                            if ($count > 0 || $transaction['block_ts'] / 1000 < strtotime($record->created_at)) {
                                continue;
                            }
                            DB::beginTransaction();
                            $record->status = 1;
                            $record->transaction_id = $transaction['transaction_id'];
//                                $record->amount = $amount;
                            $rs = $record->save();
                            if ($rs) {
                                $userInfo = TgUser::query()->where('tg_id', $record->tg_id)->first();
                                $nowBalance = $userInfo->balance;
                                $newBalance = (float)bcadd((string)$nowBalance, $amount,4);
                                $userInfo->balance = $newBalance;
                                $rs2 = $userInfo->save();
                                if (!$rs2) {
                                    DB::rollBack();
                                    continue;
                                }
                                money_log(0, $record->tg_id, $amount, 'recharge', '自助充值');
                                DB::commit();
                                $text = trans('telegram.recharge_success', ['username' => $record->username, 'amount' => $amount]);
                                try {
                                    $bot->sendMessage($text, chat_id: $record->chat_id, parse_mode: ParseMode::HTML);
                                    $adminId = ConfigService::getConfigValue('admin_id');
                                    if ($adminId && $record->chat_id != $adminId) {
                                        $text1 = "<b>充值提醒</b>\n <a href=\"tg://user?id={$record->chat_id}\">{$record->chat_id}</a>\n{$record->first_name}\n @{$record->username}\n\n";
                                        $text1 .= "当前余额：{$nowBalance}\n充值金额：{$amount}\n更新余额：{$newBalance}";
                                        $bot->sendMessage($text1, chat_id:$adminId, parse_mode:ParseMode::HTML);
                                    }
                                } catch (\Exception $e) {
                                    Log::error($e);
                                }
                            } else {
                                DB::rollBack();
                                continue;
                            }
                            break;
                        }
                    }
//                    $timestamp = date('Y-m-d H:i:s', $transaction['timestamp'] / 1000);

                }
            } else {
                Log::error("无法获取交易记录");
            }
        } catch (\Exception $e) {
            Log::error("无法获取交易记录" . $e);
            sleep(3);
        }
//        for ($page = 1; $page <= $endPage; $page++) {
//            $start = ($page - 1) * $pageSize;
//            $limit = $pageSize;
//
//            sleep(3);
//        }
        return true;
    }

}

<?php

namespace App\Services;

use App\Models\Azbet;
use App\Models\BotKeyboard;
use App\Models\RechargeRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Nette\Utils\Random;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * author [@cody](https://t.me/cody0101)
 */
class PrivateService
{

    public static function handle(Nutgram $bot)
    {
//        $bot->onCommand('start', function (Nutgram $bot) {
//            self::start($bot);
//        });
        $bot->onMessage(function (Nutgram $bot) {
//            Log::info('==message=='.json_encode($bot->message()));
//            Log::info('==forward_origin=='.json_encode($bot->message()->forward_origin));
            if ($bot->chat()->type->value == 'private' && !empty($bot->message()->photo)) {
                $adminId = ConfigService::getConfigValue('admin_id');
                $adminArr = explode(',', $adminId);
                if ($adminId && in_array($bot->userId(), $adminArr)) {
                    $fileId = $bot->message()->photo[count($bot->message()->photo) - 1]->file_id;
                    $bot->sendMessage(text: "<code>{$fileId}</code>", parse_mode: ParseMode::HTML);
                }

                return true;
            }
            TgUserService::getUser($bot);
            $messageObj = $bot->message();
//            $messageText = str_replace(["%", "?", "'", "<", ">", "&", "\\"], '', mb_substr($messageObj->text, 0, 100));
            $messageText = $messageObj->text;

            $pattern = '/^@(\w+)$/'; // 匹配@后面的字母、数字、下划线
            if (in_array($bot->message()->text, ['流水'])) {
                TelegramService::liushui($bot);
                return true;
            }
            $botKeyboardInfo = BotKeyboard::query()->where('keyboard_name', $messageText)->where('scene', '开始')->first();
            if ($botKeyboardInfo && $botKeyboardInfo['id'] == 1) {
                self::userInfo($bot);
                return true;
            }

            if ($botKeyboardInfo && $botKeyboardInfo['id'] == 2) {
                self::service($bot);

                return true;
            }
            if ($botKeyboardInfo && $botKeyboardInfo['id'] == 3) {
                self::recharge($bot);
                return true;
            }
            if ($botKeyboardInfo && $botKeyboardInfo['id'] == 4) {
                self::finance_service($bot);
                return true;
            }
            if ($botKeyboardInfo && $botKeyboardInfo['id'] == 5) {
                TelegramService::fanshui($bot);
                return true;
            }
            if ($botKeyboardInfo && $botKeyboardInfo['id'] == 6) {
                self::wanfa($bot);
                return true;
            }
            $input_custom_amount = Redis::get('input_custom_amount' . $bot->userId());
            if ($input_custom_amount && preg_match('/(\d+)/i', $messageText, $matches)) {
                Redis::del('input_custom_amount' . $bot->userId());
                // $matches[1] 包含了匹配的数字
                $amount = $matches[0];
                if ($amount >= 5) {
                    self::doRecharge($bot, $amount, 0);
                }
                return true;
            }
            if(ConfigService::getConfigValue('private_bet')==1){
                TelegramService::userBet($bot);
            }

//            $adminId = ConfigService::getConfigValue('admin_id');
//            $adminArr = explode(',',$adminId);
//            if (in_array($bot->userId(),$adminArr)) {
//                self::adminMsg($bot);
//            }

        });
        $bot->onCallbackQueryData('recharge-{amount}', function (Nutgram $bot, $amount) {
            self::doRecharge($bot, $amount, 1);
        });

        $bot->onCallbackQueryData('cancelorder-{id}', function (Nutgram $bot, $id) {
            RechargeRecord::query()->where('id', $id)->delete();
            self::recharge($bot, 1);
        });
        $bot->onCallbackQueryData('custom_amount', function (Nutgram $bot) {
            try {
                Redis::setex('input_custom_amount' . $bot->userId(), 30, 1);
                $bot->sendMessage("请给我发送你需要充值的金额", parse_mode: ParseMode::HTML, reply_to_message_id: $bot->messageId());
                $bot->answerCallbackQuery();
            } catch (\Exception $e) {
                Log::error($e);
            }
        });
    }


    public static function start(Nutgram $bot)
    {
        $text = ConfigService::getConfigValue('start_msg');
        $InlineKeyboardMarkup = get_keyboard('开始', 1);

        $bot->sendMessage(text: $text, parse_mode: ParseMode::HTML, reply_markup: $InlineKeyboardMarkup);
    }

    public static function doRecharge(Nutgram $bot, $amount, $isEdit = 0)
    {
        $userInfo = TgUserService::getUser($bot);
        $recharge_addr = ConfigService::getConfigValue('trx_addr');
        if (!$recharge_addr) {
            try {
                $bot->sendMessage(trans('telegram.no_recharge_addr'));
            } catch (\Exception $e) {
                Log::error($e);
            }

            return true;
        }
        if ($amount <= 0 || $amount > 100000) {
            $text = trans('telegram.amount_err_input');
            try {
                $bot->sendMessage($text);
            } catch (\Exception $e) {
                Log::error($e);
            }
            return true;
        }

        $checkAmount = self::generateAmount($amount, 1);
        try {
            $orderNo = date("YmdHis") . mt_rand(10000, 99999);
            $insert = [
                'tg_id' => $userInfo['tg_id'],
                'username' => $userInfo['username'],
                'first_name' => $userInfo['first_name'],
//                'recharge_addr' => $userInfo['bind_addr'],
                'order_no' => $orderNo,
                'amount' => $checkAmount,
                'remark' => '用户充值',
                'status' => 0,
                'type' => 2,
                'admin_id' => 0,
                'coin' => 'usdt',
                'recharge_amount' => $amount,
                'chat_id' => $bot->chat()->id,
            ];
            $res = RechargeRecord::query()->create($insert);

            $text = "👩‍💼 您正在使用 USDT-TRC20 付款

订单号:{$orderNo}

付款金额<code>(付款金额必须一致才能到账)</code>: {$checkAmount} U

收款地址(USDT-TRC20)：
<code>{$recharge_addr}</code>

👆 点击复制钱包地址进行充值！

提示：
- 充值金额必须与订单金额一样，否则导致支付不能到帐
- 请在30分钟内完成充值订单操作，超时可能导致支付不能到帐
- 对上述地址👆充值后，经过3次网络确认，充值成功！
- 请耐心等待，充值成功后 Bot 会通知您！";
            $reply_markup = InlineKeyboardMarkup::make()->addRow(InlineKeyboardButton::make("取消此订单", callback_data: 'cancelorder-' . $res->id)
            );
            if ($isEdit) {
                $bot->editMessageCaption(caption: $text, parse_mode: ParseMode::HTML, reply_markup: $reply_markup);
            } else {
                $photo = ConfigService::getConfigValue('trx_addr_photo_id');
                $bot->sendPhoto($photo, caption: $text, parse_mode: ParseMode::HTML, reply_markup: $reply_markup);
            }


        } catch (\Exception $e) {
            Log::error(trans('telegram.message_err') . $e);
        }
    }


    public static function generateAmount($amount, $decimal = 1)
    {
        $zero = str_repeat('0', $decimal);
        $amount = $amount . '.' . $zero . Random::generate(3, '1-9');
        $newAmount = number_format((float)$amount, $decimal + 3, '.', '');
        $count = RechargeRecord::query()->where('status', 0)->where('amount', $newAmount)->count();
        if ($count > 0) {
            return self::generateAmount($amount);
        }
        return $newAmount;
    }

    public static function recharge(Nutgram $bot, $isEdit = 0)
    {
        $recharge_addr = ConfigService::getConfigValue('trx_addr');
        if (!$recharge_addr) {
            try {
                $bot->sendMessage(trans('telegram.no_recharge_addr'));
            } catch (\Exception $e) {
                Log::error($e);
            }

            return true;
        }

        $reply_markup = InlineKeyboardMarkup::make()->addRow(InlineKeyboardButton::make("5U", callback_data: 'recharge-' . 5),
            InlineKeyboardButton::make("10U", callback_data: 'recharge-' . 10),
            InlineKeyboardButton::make("15U", callback_data: 'recharge-' . 15),
            InlineKeyboardButton::make("20U", callback_data: 'recharge-' . 20),
        )->addRow(InlineKeyboardButton::make("50U", callback_data: 'recharge-' . 50),
            InlineKeyboardButton::make("100U", callback_data: 'recharge-' . 100),
            InlineKeyboardButton::make("200U", callback_data: 'recharge-' . 200),
            InlineKeyboardButton::make("500U", callback_data: 'recharge-' . 500),
        )->addRow(InlineKeyboardButton::make('自定义数量', callback_data: 'custom_amount'));

        $text = "💡 请选择下面充值订单金额:";
        try {
            if ($isEdit) {
                $bot->editMessageCaption(caption: $text, parse_mode: ParseMode::HTML, reply_markup: $reply_markup);
            } else {
                $photo = ConfigService::getConfigValue('trx_addr_photo_id');
                $bot->sendPhoto($photo, caption: $text, parse_mode: ParseMode::HTML, reply_markup: $reply_markup);
            }

        } catch (\Exception $e) {
            Log::error($e);
        }

    }

    public static function userBalance(Nutgram $bot)
    {
        $userInfo = TgUserService::getUser($bot);


        $balance = round($userInfo['balance'], 2);
        $betAmount = Azbet::query()->where('tg_id', $bot->userId())->where('status', '>', 0)->where('isreturn', 0)->sum('amount');
        $text = "ID：{$bot->userId()}
用户名：{$bot->user()->first_name} {$bot->user()->last_name}
余额：<code>{$balance}</code>
流水：{$betAmount}";
        send_msg($bot, $text, ['reply_to_message_id' => $bot->messageId()]);
    }


    private static function adminMsg(Nutgram $bot)
    {
//        if ($bot->message()->text == '/start') {
//            return true;
//        }
//        Log::info('reply_to_message=='.json_encode($bot->message(),256));
//        if (!empty($bot->message()->reply_to_message)) {
//
//
//        }
    }

    private static function userInfo(Nutgram $bot)
    {
        $userInfo = TgUserService::getUser($bot);


        $balance = round($userInfo['balance'], 2);
        $betAmount = Azbet::query()->where('tg_id', $bot->userId())->where('status', '>', 0)->where('isreturn', 0)->sum('amount');
        $todayBetAmount = Azbet::query()->where('tg_id', $bot->userId())->where('status', '>', 0)->whereBetween('created_at', [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()])->sum('amount');
        $text = "ID：{$bot->userId()}
用户名：{$bot->user()->first_name} {$bot->user()->last_name}
余额：<code>{$balance}</code>
流水：{$betAmount}
今日输赢：{$todayBetAmount}
";
        send_msg($bot, $text, ['reply_to_message_id' => $bot->messageId()]);
    }

    private static function service(Nutgram $bot)
    {
        $service_user = ConfigService::getConfigValue('service_user');
        $service_text = '';
        $financeArr = explode('|', $service_user);
        foreach ($financeArr as $item) {
            $service_text = "@{$item} ";
        }
        $text = "💁‍♀️客服：{$service_text}";
        send_msg($bot, $text, ['reply_to_message_id' => $bot->messageId()]);
    }

    private static function finance_service(Nutgram $bot)
    {
        $finance = ConfigService::getConfigValue('finance');
        $service_text = '';
        $financeArr = explode('|', $finance);
        foreach ($financeArr as $item) {
            $service_text = "@{$item} ";
        }
        $text = "👩‍💻 充值/提现，请联系财务：{$service_text}";
        send_msg($bot, $text, ['reply_to_message_id' => $bot->messageId()]);
    }

    private static function wanfa(Nutgram $bot)
    {
        $rules_url = ConfigService::getConfigValue('rule_url');
        $text = "<a href='{$rules_url}'>📖赔率规则</a>";
        send_msg($bot, $text, ['reply_to_message_id' => $bot->messageId()]);
    }


}

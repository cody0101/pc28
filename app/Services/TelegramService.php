<?php

namespace App\Services;

use App\Models\Azbet;
use App\Models\Azresult;
use App\Models\BotKeyboard;
use App\Models\Odds;
use App\Models\RechargeRecord;
use App\Models\ReturnRecord;
use App\Models\TgUser;
use App\Models\WithdrawRecord;
use App\Telegram\Middleware\ChannelVerify;
use App\Telegram\Middleware\GroupVerify;
use App\Telegram\Middleware\PrivateVerify;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;

/**
 * author [@cody](https://t.me/cody0512)
 */
class TelegramService
{
    public static function getBot($token, ?int $pollingTimeout = null)
    {
        $config = new Configuration(
            apiUrl: config('api.telegram_url'),
            clientTimeout: 86400,
            pollingTimeout: $pollingTimeout ?? 86400,
            enableHttp2: false,
        );

        return new Nutgram($token, $config);
    }

    public static function handle(Nutgram $bot, $botInfo)
    {
        $bot->onMyChatMember(function (Nutgram $bot) {
            //Log::info('onMyChatMember消息日志：' . json_encode($bot->chatMember(),256));
            GroupsService::addJoinGroup($bot);
        });
//        $bot->onGroupChatCreated(function (Nutgram $bot) use ($botInfo) {
//            //Log::info('onGroupChatCreated=>'.json_encode($bot->update(),256));
//            GroupsService::addGroup($bot);
//        });
        $bot->onMessage(function (Nutgram $bot) use ($botInfo) {
//            Log::info('$messageObj=>'.json_encode($bot->message(),256));
            if (str_contains($bot->message()->text, '/start')) {
                if ($bot->chat()->type->value == 'private') {
                    PrivateService::start($bot);
                } else {
                    self::start($bot);
                }
                return true;
            }

//            if(isValidTrc20Address($bot->message()->text)){
//                HttpService::querytronbalance($bot);
//            }

            //KeyReplyService::reply($bot);

        });


        $bot->group(function (Nutgram $bot) use ($botInfo) {
            PrivateService::handle($bot);
            return true;
        })->middleware(PrivateVerify::class);
        $bot->group(function (Nutgram $bot) use ($botInfo) {
            self::channelFunc($bot, $botInfo);
        })->middleware(ChannelVerify::class);
        $bot->group(function (Nutgram $bot) use ($botInfo) {
//            $bot->onCommand('start', function (Nutgram $bot) {
//                self::start($bot);
//            });
            $bot->onMessage(function (Nutgram $bot) use ($botInfo) {
                //Log::info('group messageObj=>'.json_encode($bot->message(),256));
                if (!empty($bot->message()->new_chat_members) || !empty($bot->message()->left_chat_member)) {
                    return false;
                }
                if (!empty($bot->chatMember())) {
                    return false;
                }
                //GroupsService::addGroup($bot);
                $messageObj = $bot->message();

                $messageObj->text = str_replace(["%", "?", "'", "<", ">", "&", "\\"], '', mb_substr($messageObj->text, 0, 100));
                $messageText = $messageObj->text;
                TgUserService::MessageCount($bot);
                if (str_contains($bot->message()->text, '/help')) {
                    self::help($bot);
                    return true;
                }
                if (preg_match('/^上分(\d+)$/', $messageText, $matches)) {
                    self::shangfen($bot, (int)$matches[1]);
                    return true;
                }
                if (preg_match('/^下分(\d+)$/', $messageText, $matches)) {
                    self::xiafen($bot, (int)$matches[1]);
                    return true;
                }

                if (in_array($bot->message()->text, ['反水'])) {
                    self::fanshuiTip($bot);
                    return true;
                }

                if (in_array($bot->message()->text, ['ye', '余额','查'])) {
                    PrivateService::userBalance($bot);
                    return true;
                }
                if ($messageText == '活跃排名') {
                    $admin_id = ConfigService::getConfigValue('admin_id');
                    $adminIdArr = explode(',', $admin_id);
                    if (in_array($bot->userId(), $adminIdArr)) {
                        TgUserService::MessageRank($bot);
                        return true;
                    }
                }
                if(ConfigService::getConfigValue('chat_bet')==1){
                    self::userBet($bot);
                }
            });
            $bot->onChatMember(function (Nutgram $bot) use ($botInfo) {
                if ($bot->chatMember()->new_chat_member->status->value == 'member' || ($bot->chatMember()->new_chat_member->status->value == 'restricted' && $bot->chatMember()->new_chat_member->is_member)) {
                    if ($bot->chatMember()->from->is_bot) {
                        return true;
                    }
                    $userInfo = TgUserService::getUser($bot);
                }
            });
            $bot->onCallbackQueryData('myinfo', function (Nutgram $bot) {
                PrivateService::userBalance($bot);
                $bot->answerCallbackQuery();
            });
            $bot->onCallbackQueryData('liushui', function (Nutgram $bot) {
                self::liushui($bot);
                $bot->answerCallbackQuery();
            });
            $bot->onCallbackQueryData('doBotRestrictChatMember', function (Nutgram $bot) {
                $focus_channel_id = ConfigService::getConfigValue('focus_channel_id');
                try {
                    $chatMemberResult = $bot->getChatMember($focus_channel_id, $bot->userId());
                } catch (\Exception $e) {
                    $chatMemberResult = null;
                    Log::error('==$chatMemberResult Exception==' . $e);
                }
                if ($chatMemberResult && ($chatMemberResult->status->value == 'creator' || $chatMemberResult->status->value == 'administrator' || $chatMemberResult->status->value == 'member')) {
                    $overall_chat_id = ConfigService::getConfigValue('overall_chat_id');
                    TgUserService::botRestrictChatMember($bot, $bot->userId(), $overall_chat_id, true);
                    $bot->answerCallbackQuery(text: '已解除禁言', show_alert: true);
                    $bot->deleteMessage($bot->chatId(), $bot->messageId());
                } else {
                    $bot->answerCallbackQuery(text: '未关注频道', show_alert: true);
                }
            });
            // Called on command "/help"
        })->middleware(GroupVerify::class);
    }

    public static function start(Nutgram $bot)
    {
        $text = ConfigService::getConfigValue('start_msg');
        $InlineKeyboardMarkup = get_keyboard('群组开始', 1);

        send_msg($bot, $text, ['reply_markup' => $InlineKeyboardMarkup]);
    }
    public static function parseBets(string $text): array
    {
        $bets = [];
        $parts = preg_split('/\s+/', $text);

        foreach ($parts as $part) {
            // PC28特殊玩法 (最高优先级)
            if (preg_match('/^(对子|顺子|豹子|极大|极小)(\d+)$/u', $part, $matches)) {
                $bets[] = [
                    'raw' => $part,
                    'type' => $matches[1],
                    'amount' => (float)$matches[2]
                ];
                continue;
            }

            // 复式玩法 (小单/小双/大单/大双)
            if (preg_match('/^(小单|小双|大单|大双)(\d+)$/u', $part, $matches)) {
                $bets[] = [
                    'raw' => $part,
                    'type' => $matches[1],
                    'amount' => (float)$matches[2]
                ];
                continue;
            }

            // 两面玩法 (大/小/单/双)
            if (preg_match('/^(大|小|单|双)(\d+)$/u', $part, $matches)) {
                $bets[] = [
                    'raw' => $part,
                    'type' => $matches[1],
                    'amount' => (float)$matches[2]
                ];
                continue;
            }

            // 点杀玩法 - 格式1: 金额押数字 (例: 100押3)
            if (preg_match('/^(\d+)押(\d{1,2})$/u', $part, $matches)) {
                $amount = (float)$matches[1];
                $number = (int)$matches[2];
                if ($number >= 0 && $number <= 27) {
                    $bets[] = [
                        'raw' => $part,
                        'type' => '点杀' . $number,
                        'amount' => $amount
                    ];
                }
                continue;
            }

            // 点杀玩法 - 格式2: 金额.数字 (例: 100.5)
            if (preg_match('/^(\d+)\.(\d{1,2})$/u', $part, $matches)) {
                $amount = (float)$matches[1];
                $number = (int)$matches[2];
                if ($number >= 0 && $number <= 27) {
                    $bets[] = [
                        'raw' => $part,
                        'type' => '点杀' . $number,
                        'amount' => $amount
                    ];
                }
                continue;
            }

            // 多重点杀 (支持同时押多个数字，用逗号分隔)
            if (preg_match('/^(\d+)[-.,，\/](\d{1,2}(?:,\d{1,2})*)[-.,，\/]?(\d+)?$/u', $part, $matches)) {
                $amount = isset($matches[3]) ? (float)$matches[3] : (float)$matches[1];
                $numbers = explode(',', $matches[2]);

                foreach ($numbers as $number) {
                    $number = (int)$number;
                    if ($number >= 0 && $number <= 27) {
                        $bets[] = [
                            'raw' => $part,
                            'type' => '点杀' . $number,
                            'amount' => $amount
                        ];
                    }
                }
                continue;
            }

            // 格式: 数字/金额 (例: 3/100 或 13,14/50)
            if (preg_match('/^(\d{1,2}(?:,\d{1,2})*)\/(\d+)$/u', $part, $matches)) {
                $amount = (float)$matches[2];
                $numbers = explode(',', $matches[1]);

                foreach ($numbers as $number) {
                    $number = (int)$number;
                    if ($number >= 0 && $number <= 27) {
                        $bets[] = [
                            'raw' => $part,
                            'type' => '点杀' . $number,
                            'amount' => $amount
                        ];
                    }
                }
                continue;
            }
        }

        return $bets;
    }

    private static function channelFunc(Nutgram $bot, $botInfo)
    {
        //频道消息
//        $bot->onChannelPost(function (Nutgram $bot) use ($botInfo) {
//            $messageObj = $bot->message();
//            //Log::info('消息日志onChannelPost$message：' . json_encode($messageObj,256));
//            //self::channelPost($messageObj);
//            TgUserService::addChannel($botInfo['id'], $messageObj);
//        });
//        $bot->onChatMember(function (Nutgram $bot) use ($botInfo) {
//            //Log::info('channel onChatMember=' . json_encode($bot->chatMember(),256));
//            $messageObj = $bot->chatMember();
//            if($messageObj->chat->id == ConfigService::getConfigValue('focus_channel_id')){
//                $userInfo = TgUser::query()->where('tg_id', $messageObj->new_chat_member->user->id)->first();
//                if($messageObj->new_chat_member->status->value == 'member' || ($messageObj->new_chat_member->status->value == 'restricted' && $messageObj->new_chat_member->is_member) ){
//                    if($userInfo){
//                        if($userInfo->focus_channel != 1){
//                            $userInfo->focus_channel = 1;
//                            $userInfo->save();
//                        }
//                    }else{
//                        TgUserService::getUser($messageObj->from);
//                    }
//                    $overall_chat_id = ConfigService::getConfigValue('overall_chat_id');
//                    if($overall_chat_id){
//                        TgUserService::welcomeAd($bot,$overall_chat_id);
//                        TgUserService::botRestrictChatMember($bot,$bot->userId(),$overall_chat_id,true);
//                    }
//
//                }elseif($messageObj->new_chat_member->status->value == 'left' || ($messageObj->new_chat_member->status->value == 'restricted' && !$messageObj->new_chat_member->is_member)){
//                    if($userInfo){
//                        if($userInfo->focus_channel == 1){
//                            $userInfo->focus_channel = 0;
//                            $userInfo->save();
//                        }
//                    }
//                }
//
//            }
//        });
    }

    public static function userBet(Nutgram $bot)
    {
        $message = $bot->message();
        $text = $message->text;
        $opt = [];
        if($bot->chat()->type->value != 'private') {
            $opt = ['reply_to_message_id' => $message->message_id];
        }
        // 解析下注
        $bets = self::parseBets($text);
        //Log::info($bets);
        if (empty($bets)) {
            if($bot->chat()->type->value == 'private'){
                return;
            }
            send_msg($bot,"无效的下注格式\n正确格式：<code>大10 小10 单10 双10</code>",$opt);
            return;
        }
        // 获取当前活跃期数
        $round = Azresult::where('is_open', true)
            ->where('is_closed', false)
            ->orderBy('draw_time', 'desc')
            ->first();

        if (!$round) {
            send_msg($bot,"未开始！下注无效",$opt);
            return;
        }



        $user = TgUserService::getUser($bot);
        $totalBet = 0;
        foreach ($bets as $bet) {
            $totalBet += $bet['amount'];
        }
        if ($totalBet > $user['balance']) {
            send_msg($bot, "积分不足！总下注：{$totalBet}，当前积分：{$user['balance']}", $opt);
            return;
        }

        if($bot->chat()->type->value == 'private'){
            $chatType=1;
            $userId = '****'.mb_substr($user['tg_id'], strlen($user['tg_id'])-6) ;
            $userFirstName = "【私聊玩家-{$userId}】";
        }else{
            $chatType=2;
            $userFirstName = "【{$user['first_name']}--{$user['tg_id']}】";
        }
        foreach ($bets as $bet) {
            $odds = self::getOddsItem($bet['type']);
            if (!$odds) {
                continue;
            }
            if($bet['amount'] > $odds['max_amount'] || $bet['amount'] < 1){
                continue;
            }
            $betInfo = Azbet::query()->where('tg_id',$user['tg_id'])->where('period',$round->period)->where('bet_type',$bet['type'])->first();
            if(!$betInfo){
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
            }else{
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
        $listText = trim($listText,',');
        $balance = $user['balance'] - $totalBet;

        TgUser::query()->where('id', $user['id'])->update(['balance' => $balance]);


        $chatId = $bot->getGlobalData('chat_id');

        if($bot->chat()->type->value == 'private'){
            $text = "✅您的下注内容\n-------\n{$listText}\n-------\n用：{$totalBet} 余额：{$balance}";
            $opt['chat_id']=$bot->userId();
            send_msg($bot, $text, $opt);
        }
        $opt['chat_id']=$chatId;
        $text = "{$userFirstName}\n✅下注内容\n-------\n{$listText}";
        send_msg($bot, $text, $opt);
    }

    public static function shangfen(Nutgram $bot, $amount)
    {
        $finance = ConfigService::getConfigValue('finance');
        $financeArr = explode('|', $finance);
        if (!in_array($bot->user()->username, $financeArr)) {
            return false;
        }
        $params = [];
        if ($amount < 1 || !$amount) {
            send_msg($bot, '金额错误', $params);
            return false;
        }
        $reply_to_message = $bot->message()->reply_to_message;
        if (!$reply_to_message) {
            return false;
        }
        if ($reply_to_message->from->is_bot == true) {
            return false;
        }
        $username = $reply_to_message->from->first_name != '' ? $reply_to_message->from->first_name : $reply_to_message->from->username;
        $tgId = $reply_to_message->from->id;
        $user = TgUser::query()->where('tg_id', $tgId)->first();

        $balance = (float)bcadd((string)$user->balance, (string)$amount, 2);
        try {
            DB::beginTransaction();
            $user->balance = $balance;
            $rs = $user->save();
            if ($rs) {
                money_log($user->group_id, $user->tg_id, $amount, 'recharge', '财务上分');
                $insert = [
                    'tg_id' => $user->tg_id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'group_id' => $user->group_id,
                    'amount' => $amount,
                    'remark' => '财务上分',
                    'status' => 1,
                    'type' => 3,//财务群聊上分
                    'admin_id' => 0,
                ];
                $rs2 = RechargeRecord::query()->create($insert);
                if (!$rs2) {
                    DB::rollBack();
                    send_msg($bot, '上分失败，请联系管理员', $params);
                    return false;
                }
                DB::commit();
                send_msg($bot, trans('telegram.rechargemsg', ['amount' => $amount, 'username' => $username, 'tgId' => $tgId, 'balance' => $balance]), $params);
            } else {
                DB::rollBack();
                send_msg($bot, '上分失败，请联系管理员', $params);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('上分异常:' . $e->getMessage() . ' code=>' . $e->getCode());
            send_msg($bot, '上分失败，请联系管理员', $params);
        }
    }
    public static function getOddsItem($bet_type){
        $odds = Redis::get('odds');
        if(!$odds){
            $odds = Odds::query()->get();
            Redis::setex('odds',60,json_encode($odds->toArray(),256));
        }else{
            $odds = json_decode($odds,true);
        }
        foreach ($odds as $val){
            if($val['bet_type'] == $bet_type){
                return $val;
            }
        }
        return false;
    }
    public static function xiafen($bot, $amount)
    {
        $finance = ConfigService::getConfigValue('finance');
        $financeArr = explode('|', $finance);
        if (!in_array($bot->user()->username, $financeArr)) {
            return false;
        }
        $params = [];
        if ($amount < 1 || !$amount) {
            send_msg($bot, '金额错误', $params);
            return false;
        }
        $reply_to_message = $bot->message()->reply_to_message;
        if (!$reply_to_message) {
            return false;
        }
        if ($reply_to_message->from->is_bot == true) {
            return false;
        }
        $username = $reply_to_message->from->first_name != '' ? $reply_to_message->from->first_name : $reply_to_message->from->username;
        $tgId = $reply_to_message->from->id;
        $user = TgUser::query()->where('tg_id', $tgId)->first();
        if (!$user || $amount > $user->balance) {
            send_msg($bot, '余额不足', $params);
            return false;
        }
        $balance = (float)bcsub((string)$user->balance, (string)$amount, 2);
        try {
            DB::beginTransaction();
            $user->balance = $balance;
            $rs = $user->save();
            if ($rs) {
                money_log($user->group_id, $user->tg_id, -$amount, 'withdraw', '财务下分');
                $insert = [
                    'tg_id' => $user->tg_id,
                    'username' => $user->username,
                    'first_name' => $user->first_name,
                    'group_id' => $user->group_id,
                    'amount' => $amount,
                    'remark' => '财务下分',
                    'status' => 1,
                    'address' => '',
                    'addr_type' => '',
                    'admin_id' => 0,
                ];
                $rs2 = WithdrawRecord::query()->create($insert);
                if (!$rs2) {
                    DB::rollBack();
                    send_msg($bot, '下分失败，请联系管理员', $params);
                    return false;
                }
                DB::commit();
                send_msg($bot, trans('telegram.withdrawmsg', ['amount' => $amount, 'username' => $username, 'tgId' => $tgId, 'balance' => $balance]), $params);
            } else {
                DB::rollBack();
                send_msg($bot, '上分失败，请联系管理员', $params);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('下分异常:' . $e->getMessage() . ' code=>' . $e->getCode());
            send_msg($bot, '下分失败，请联系管理员', $params);
        }
    }

    private static function help(Nutgram $bot)
    {

        $helpText = self::helpText();
        send_msg($bot,$helpText);
    }
    public static function helpText()
    {
        $helpText = "🎮 <b>PC28投注指南</b> 🎮\n\n";

        $helpText .= "📌 <b>两面玩法：</b>\n";
        $helpText .= "• <code>大200</code> - 总和14-27，赔率1:2\n";
        $helpText .= "• <code>小50</code> - 总和0-13，赔率1:2\n";
        $helpText .= "• <code>单100</code> - 总和单数，赔率1:2\n";
        $helpText .= "• <code>双10</code> - 总和双数，赔率1:2\n";
        $helpText .= "⚠️ 特殊：开奖13/14时赔率1:1.6\n\n";

        $helpText .= "🎯 <b>复式玩法：</b>\n";
        $helpText .= "• <code>小单100</code> - 小且单，赔率1:4.6\n";
        $helpText .= "• <code>小双50</code> - 小且双，赔率1:4.2\n";
        $helpText .= "• <code>大单100</code> - 大且单，赔率1:4.2\n";
        $helpText .= "• <code>大双50</code> - 大且双，赔率1:4.6\n";
        $helpText .= "⚠️ 特殊：开奖13/14时返还本金\n\n";

        $helpText .= "🎲 <b>特殊玩法：</b>\n";
        $helpText .= "• <code>对子100</code> - 任意两数相同，赔率1:3.4\n";
        $helpText .= "• <code>顺子50</code> - 三数连续，赔率1:16\n";
        $helpText .= "• <code>豹子20</code> - 三数相同，赔率1:88\n";
        $helpText .= "• <code>极大100</code> - 总和22-27，赔率1:15\n";
        $helpText .= "• <code>极小100</code> - 总和0-5，赔率1:15\n\n";

        $helpText .= "🎯 <b>点杀玩法：</b>\n";
        $helpText .= "• <code>100押3</code> - 押总和3，赔率1:85\n";
        $helpText .= "• <code>100.5</code> - 押总和5，赔率1:35\n";
        $helpText .= "• <code>100/3,5,7</code> - 押多个数字\n";
        $helpText .= "• <code>3,5,7/100</code> - 押多个数字\n\n";

        $helpText .= "💰 <b>点杀赔率表：</b>\n";
        $helpText .= "0/27=888倍   1/26=280倍\n";
        $helpText .= "2/25=138倍   3/24=85倍\n";
        $helpText .= "4/23=50倍    5/22=35倍\n";
        $helpText .= "6/21=30倍    7/20=25倍\n";
        $helpText .= "8/19=20倍    9/18=17倍\n";
        $helpText .= "10/17=15倍   11/16=14倍\n";
        $helpText .= "12/15=13倍   13/14=12倍\n\n";

        $helpText .= "💡 <b>下注规则：</b>\n";
        $helpText .= "• 使用空格隔开多个投注\n";
        $helpText .= "• 例：<code>大200 小单100 对子50 100押3</code>\n\n";

        $helpText .= "📋 <b>常用命令：</b>\n";
        $helpText .= "• 余额, ye, 查 - 查询当前余额\n";
        $helpText .= "• /help - 显示本指南\n";
        $helpText .= "• /odds - 查看详细赔率表";

        return $helpText;
    }

    public static function fanshui(Nutgram $bot)
    {
        $userId = $bot->user()->id;
        $groupId = $bot->chat()->id;
        $user = TgUserService::getUser($bot);
        $balance = $user['balance'];
        $sum = Azbet::query()->where('tg_id', $userId)->where('isreturn', 0)->where('status', '>', 0)->sum('amount');
        $validAmount = $sum;
        $opt = ['reply_to_message_id' => $bot->message()->message_id];
        $fanshui_amount = ConfigService::getConfigValue( 'fanshui_amount');
        if ( $sum > $fanshui_amount ) {

            $rate = ConfigService::getConfigValue( 'fanshui_rate');
            if($user['return_rate']>0){
                $rate = $user['return_rate'];
            }
            $rewardAmount = round($validAmount * $rate / 100,2);
            $text = "🎉成功领取 {$rewardAmount} 返水";

            $InlineKeyboardMarkup = get_keyboard('反水', 2);
            if ($InlineKeyboardMarkup) {
                $opt['reply_markup'] = $InlineKeyboardMarkup;
            }
            send_msg($bot,$text, $opt);

            $balance += $rewardAmount;
            TgUser::query()->where('id',$user['id'])->update(['balance'=>$balance]);

            $returnInsert = [
                'bet_amount' => $validAmount,
                'return_amount' => $rewardAmount,
                'tg_id' => $userId,
                'group_id' => $groupId,
            ];
            ReturnRecord::query()->create($returnInsert);
            Azbet::query()->where('tg_id', $userId)->where('status', '>', 0)->where('isreturn', 0)->update(['isreturn'=>1,'amountreturn' => DB::raw('amount * 0.02')]);
            money_log($groupId, $userId, $rewardAmount, 'return', '反水');
            return true;
        }else{
            send_msg($bot,'流水为0，无法领取', $opt);
        }
    }

    public static function liushui(Nutgram $bot)
    {
        $tgId = $bot->user()->id;
        $user = TgUserService::getUser($bot);
        $balance = $user['balance'];
        $amount = Azbet::query()->where('tg_id', $tgId)->where('status', '>', 0)->where('isreturn',0)->sum('amount');
        $userName =$bot->user()->first_name.' '.$bot->user()->last_name;
        $text = "Hi , <a href=\"tg://user?id={$tgId}\">{$userName}</a>
余额 : {$balance}
流水 : {$amount} ";

        $opt = [ 'reply_to_message_id' => $bot->message()->message_id];
        $InlineKeyboardMarkup = get_keyboard('流水', 2);
        if ($InlineKeyboardMarkup) {
            $opt['reply_markup'] = $InlineKeyboardMarkup;
        }
        send_msg($bot,$text, $opt);

    }

    private static function fanshuiTip(Nutgram $bot)
    {
        $text = "反水请前往机器人";
        $me = $bot->getMe();
        $markUps = InlineKeyboardMarkup::make()->addRow( InlineKeyboardButton::make("领取反水",url:"https://t.me/{$me->username}"));//内联键盘

        $opt = [
            'reply_to_message_id' => $bot->message()->message_id,
            'reply_markup' => $markUps,
        ];
        send_msg($bot,$text, $opt);
    }

}

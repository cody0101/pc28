<?php

namespace App\Services;

use App\Models\TgBotKeyreply;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;

class KeyReplyService
{
    //'opt_type'=>[
    //            "1" => "回复消息(通用)",
    //            "2" => "回复ID",
    //            "3" => "开课情况",
    //            "4" => "签到",
    //        ]
    public static function reply(Nutgram $bot)
    {
        $chatid = $bot->chatId();
        $messageObj = $bot->message();
        $messageText = $messageObj->text;
        #判断消息和回复内容
        $keyreply = TgBotKeyreply::where('status', 1)->whereRaw("FIND_IN_SET('$messageText',monitor_word)")->first();
        if (!$keyreply) {
            return '';
        }
        $replytext = $keyreply->reply_content;
        $replyphoto = $keyreply->reply_photo;
        //回复消息(通用)，签到
        if (in_array($keyreply->opt_type, [1, 4])) {
            $reply_markup = null;
            if (!empty($keyreply->reply_markup)) {
                $reply_markup = parse_inline_keyboard(json_decode($keyreply->reply_markup, true));
            }

            //签到
            if($keyreply->opt_type == 1){
                try {
                    #发送图片
                    if (!empty($replyphoto)) {
                        $photo = fopen(public_path('uploads') . '/' . $replyphoto, 'r+');
                        $response = $bot->sendPhoto(InputFile::make($photo), chat_id: $chatid,
                            caption: $replytext,
                            parse_mode: 'HTML',
                            reply_to_message_id: $messageObj->message_id,
                            allow_sending_without_reply: true,
                            reply_markup: $reply_markup);
                    } else {
                        $response = $bot->sendMessage($replytext, chat_id: $chatid,
                            parse_mode: 'HTML',
                            reply_to_message_id: $messageObj->message_id,
                            allow_sending_without_reply: true,
                            reply_markup: $reply_markup);
                    }
                    if($response && $keyreply->del_time>0){
                        MessageService::addMessage( $response->message_id, $response->chat->id, $keyreply->del_time, $replytext);
                    }

                } catch (\Exception $e) {
                    Log::error($e);
                }
            }


        } elseif ($keyreply->opt_type == 2) {
            $replytext = "<b>用户ID：</b><code>" . $messageObj->from->id . "</code>\n"
                . "用户名：@" . ($messageObj->from->username ?? '') . "\n"
                . "用户昵称：<code>" . ($messageObj->from->first_name ?? '') . ($messageObj->from->last_name ?? '') . "</code>\n\n";

            if ($messageObj->chat->type->value == 'group' || $messageObj->chat->type->value == 'supergroup') {
                $replytext = $replytext . "<b>群组ID：</b><code>" . $messageObj->chat->id . "</code>\n"
                    . "群组名：@" . ($messageObj->chat->username ?? '') . "\n"
                    . "群组昵称：<code>" . $messageObj->chat->title . "</code>\n"
                    . "群组类型：<code>" . $messageObj->chat->type->value . "</code>\n";
            }
            try {
                $response = $bot->sendMessage($replytext,
                    chat_id: $chatid,
                    parse_mode: 'HTML',
                    reply_to_message_id: $messageObj->message_id,
                    allow_sending_without_reply: true
                );
                if($response && $keyreply->del_time>0){
                    MessageService::addMessage( $response->message_id, $response->chat->id, $keyreply->del_time, $replytext);
                }
            } catch (\Exception $e) {
                Log::error($e);
            }

        }

        return true;
    }

}

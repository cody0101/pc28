<?php

namespace App\Telegram\Middleware;

use App\Services\ConfigService;
use SergiX44\Nutgram\Nutgram;

class PrivateVerify
{

    public function __invoke(Nutgram $bot, $next): void
    {
        //Log::info('消息日志4：'.json_encode($bot->update()));
        if($bot->chat()->type->value == 'private'){
//            $adminId = ConfigService::getConfigValue('admin_id');
//            $adminArr = explode(',',$adminId);
//            if($adminId && !in_array($bot->userId(),$adminArr)){
//                foreach ($adminArr as $adminId){
//                    $text = "=====私聊机器人转发=====\n @".$bot->user()->username.'('.$bot->user()->first_name.')'."\n-------------------\n".$bot->message()->text;
//                    send_msg($bot,$text,['chat_id'=>$adminId]);
//                }
//            }

            $next($bot);
        }else{

            return;
        }



    }
}

<?php

namespace App\Services;

use App\Models\MessageRecord;
use App\Models\TgBot;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;

class MessageService
{

    public static function addMessage( $message_id, $chat_id,$del_time=0,$content='')
    {
        if($del_time<0) {
            return;
        }
        if(ConfigService::getConfigValue('del_msg_time')<=0) {
            return;
        }
        $count=MessageRecord::query()->where('chat_id',$chat_id)->where('message_id',$message_id)->count();
        if($count>0){
            return;
        }
        if($del_time===0){
            $del_time = ConfigService::getConfigValue('del_msg_time');
        }
        $delete_time = date('Y-m-d H:i:s', strtotime("+" . $del_time . " seconds"));
        $insert = [
            'message_id'=>$message_id,
            'chat_id'=>$chat_id,
            'content'=>$content,
            'delete_time'=>$delete_time,
        ];

        MessageRecord::query()->create($insert);
    }

    public static function delMessage(){
        $list = MessageRecord::query()->where('status',1)->limit(100)->where('delete_time','<',now()->toDateTimeString())->get();
        if($list->isEmpty()){
            return false;
        }
        $botInfo = TgBot::query()->where('id', 1)->first();
        if(empty($botInfo)){
            return '';
        }
        $config = new Configuration(
            apiUrl: config('api.telegram_url'),
            clientTimeout: 86400, // default in seconds, when contacting the Telegram API
            pollingTimeout: 86400,
        );

        $bot = new Nutgram($botInfo->bot_token,$config);
        foreach ($list as $item){
            if(strtotime($item['delete_time']) < time() && !empty($item['message_id'])){
                try {
                    $bot->deleteMessage($item['chat_id'],(int)$item['message_id']);
                }catch (\Exception $e){
                    //Log::error($e);
                }
                $item->status = 0;
                $item->save();
            }

        }
    }


}

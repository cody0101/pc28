<?php

namespace App\Services;

use App\Models\JoinGroups;
use SergiX44\Nutgram\Nutgram;


class GroupsService
{



    public static function addJoinGroup(Nutgram $bot)
    {
        if($bot->chatMember()->new_chat_member->status->value == 'administrator' || $bot->chatMember()->new_chat_member->status->value == 'member'){
            $chatId = $bot->chatMember()->chat->id;
            $type = $bot->chatMember()->chat->type->value;
            $title = $bot->chatMember()->chat->title;
            $username = $bot->chatMember()->chat->username;
            $info = JoinGroups::query()->where('group_id', $chatId)->first();
            if (!$info) {
                $insert = [
                    'group_title' => $title,
                    'group_id' => $chatId,
                    'group_type' => $type,
                    'group_username' => !empty($username)?$username:null,
                    'user_count' => 0,
                    'description' => '',
                    'status' => 0,
                    'group_status' => $bot->chatMember()->new_chat_member->status->value,
                ];
                JoinGroups::query()->create($insert);
            }else{
                $isUpdate = false;
                if($info->group_status != $bot->chatMember()->new_chat_member->status->value){
                    $info->group_status = $bot->chatMember()->new_chat_member->status->value;
                    $isUpdate = true;
                }
                if($info->group_title != $title){
                    $info->group_title = $title;
                    $isUpdate = true;
                }

                if($isUpdate){
                    $info->save();
                }
            }
        }elseif($bot->chatMember()->new_chat_member->status->value == 'left'){
            $chatId = $bot->chatMember()->chat->id;
            $info = JoinGroups::query()->where('group_id', $chatId)->first();
            if ($info) {
                $info->group_status = $bot->chatMember()->new_chat_member->status->value;
                $info->save();
            }
        }
    }
}

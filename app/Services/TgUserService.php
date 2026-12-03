<?php

namespace App\Services;

use App\Models\MessageCount;
use App\Models\TgBotGroup;
use App\Models\TgUser;
use App\Models\WelcomeAd;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Chat\ChatPermissions;
use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;

/**
 * author [@cody](https://t.me/cody0512)
 */
class TgUserService
{

    public function __construct()
    {

    }
    public static function chatMember( $messageObj)
    {
        $TelegramBotUserServices = new TgUserService();
        $userpara = [
            'chattype' => $messageObj->chat->type,
            'chatid' => $messageObj->chat->id,
            'chatusername' => $messageObj->chat->username ?? '',
            'chattitle' => $messageObj->chat->title ?? '',

            'tguserid' => $messageObj->new_chat_member->user->id,
            'tgusername' => $messageObj->new_chat_member->user->username ?? '',
            'tgusernickname' => ($messageObj->new_chat_member->user->first_name ?? '') . ' ' . ($messageObj->new_chat_member->user->last_name ?? ''),
            'status' => $messageObj->new_chat_member->status,
        ];
        $TelegramBotUserServices->userfollow($userpara);
    }

    public static function startCommandGroup( $messageObj)
    {
        if (!$messageObj) {
            return '';
        }
        $chat = $messageObj->chat;
        if (isset($messageObj->new_chat_member) ) {
            $status = $messageObj->new_chat_member->status;
            $TelegramBotUserServices = new TgUserService();
            $userpara = [
                'chattype' => $chat->type,
                'chatid' => $chat->id,
                'chatusername' => $chat->username ?? '',
                'chattitle' => ($chat->first_name ?? '') . ($chat->last_name ?? ''),
                'grouptitle' => $chat->title ?? '',
                'status' => $status,
            ];
            $TelegramBotUserServices->groupAdd($userpara);
        }
    }
    /**
     * 用户关注
     * @param $data json数据
     */
    public function userfollow($param)
    {
        //私聊
        $model = TgUser::where('tg_id',$param['tguserid'])->first();
        //不存在,且新关注
        if(empty($model) && $param['status'] == 'member'){
            TgUser::create([
                'tg_id' => $param['tguserid'],
                'username' => $param['tgusername'],
                'status' => 1, //当前状态:1使用中,2已停用
                'first_name' => $param['tgusernickname'],
            ]);
            //已存在,重复关注
        }elseif ($param['status'] == 'member') {
            $save_data = [];
            $save_data['status'] = 1;
            $save_data['username'] = $param['tgusername'];
            $save_data['first_name'] = $param['tgusernickname'];
            $save_data['last_time'] = now();
            $save_data['stop_time'] = null;
            TgUser::where('id',$model['id'])->update($save_data);
        }
        //已存在,取消关注
        if(!empty($model) && ($param['status'] == 'kicked' || $param['status'] == 'left' )){
            $save_data = [];
            $save_data['status'] = 2;
            $save_data['stop_time'] = now();
            TgUser::where('id',$model['id'])->update($save_data);
        }


    }
    public function groupAdd($param){
        //群组
        if($param['chattype'] == 'supergroup' || $param['chattype'] == 'group' || $param['chattype'] == 'channel'){
            $model = TgBotGroup::where('bot_id',$param['bot_id'])->where('tg_groupid',$param['chatid'])->first();
            //不存在,且新关注
            if(empty($model) && ($param['status'] == 'member' )){
                TgBotGroup::create([
                    'bot_id' => $param['bot_id'],
                    'group_type' => $param['chattype'],
                    'tg_groupid' => $param['chatid'],
                    'tg_groupusername' => $param['chatusername'],
                    'tg_groupnickname' => $param['grouptitle'],
                    'status' => 1, //当前状态:1使用中,2已停用
                ]);
                //已存在,重复关注
            }
        }
    }
    public static function addUser($memberInfo)
    {
        $info = TgUser::query()->where('tg_id', $memberInfo->id)->first();
        if (!$info) {
            $locale = App::currentLocale();
            $first_name = $memberInfo->first_name.$memberInfo->last_name;
            $insert = [
                'username' => $memberInfo->username,
                'first_name' => $first_name,
                'tg_id' => $memberInfo->id,
                'balance' => 0,
                'status' => 1,
                'lang' => $locale,
            ];

            $rs = TgUser::query()->create($insert);
            if (!$rs) {
                return ['state' => 0, 'msg' => trans('telegram.registerfailed')];
            }
            return ['state' => 1];
        } else {
            return ['state' => 2];
        }

    }


    public static function leftUser($memberInfo)
    {
        $info = TgUser::query()->where('tg_id', $memberInfo->id)->first();
        if ($info && $info['status'] == 1) {
            $info->status = 0;
            $info->save();
        }
    }
    public static function updateAddr($tg_id,$addr)
    {
        return  TgUser::query()->where('tg_id', $tg_id)->update(['bind_addr'=>$addr]);
    }

    public static function checkBalance($senderInfo, $amount)
    {
        if (!$senderInfo) {
            return ['state' => 0, 'msg' => trans('telegram.notregistered')];
        } else if (!$senderInfo->status) {
            return ['state' => 0, 'msg' => trans('telegram.userbanned')];
        } else if ($senderInfo->balance < $amount) {
            return ['state' => 0, 'msg' => trans('telegram.insufficientbalance')];
        }
        return ['state' => 1];
    }


    public static function getUser($bot)
    {
        if(!empty($bot->chatMember()->new_chat_member->user)){
            $user = $bot->chatMember()->new_chat_member->user;
        }else{
            $user = $bot->user();
        }

        $info = TgUser::query()->where('tg_id', $user->id)->first();
        if (!$info) {
            $first_name = $user->first_name.' '.$user->last_name;
            $free_times = ConfigService::getConfigValue('free_times');
            $insert = [
                'username' => $user->username,
                'first_name' => $first_name,
                'tg_id' => $user->id,
                'balance' => 0,
                'status' => 1,
                'focus_channel' => 0,
                'return_rate' => 0,
                'free_times' => $free_times,
            ];
            $rs = TgUser::query()->create($insert);
            $insert['id'] = $rs->id;
            return $insert;
        }else{
            $info = $info->toArray();
        }
        return $info;
    }
    public static function getUserById($id, $groupId='')
    {
        return TgUser::query()->where('tg_id', $id)->orderBy('id','desc')->first();

    }

    public static function welcomeAd(Nutgram $bot,$chatId=null)
    {
        if(!$chatId){
            $chatId = $bot->chatId();
        }
        $info = WelcomeAd::query()->where('notice_obj',$chatId)->where('status',1)->first();
        if($info){
            $reply_markup = null;
            if(!empty($info['reply_markup'])){
                $reply_markup = parse_inline_keyboard(json_decode($info['reply_markup'],true));
            }
            $content = null;
            if(!empty($info['content'])){
                $content = replace_variables($info['content'],[
                    'nickname'=>"<a href='tg://user?id={$bot->userId()}'>".$bot->user()->first_name.$bot->user()->last_name."</a>"
                ]);
            }


            if(!empty($info['notice_photo'])){
                $photo = fopen(public_path('uploads').'/'.$info['notice_photo'], 'r+');
                $res = $bot->sendPhoto(InputFile::make($photo), chat_id: $chatId, caption: $content, parse_mode: ParseMode::HTML,reply_markup:$reply_markup);
            }else{
                if(empty($content)){
                    return true;
                }
                $res = $bot->sendMessage($content,chat_id:$chatId,parse_mode:ParseMode::HTML,reply_markup:$reply_markup);
            }
            //Log::info('==welcomeAd=='.json_encode($res,256));
            if($res){
                MessageService::addMessage($res->message_id,$chatId,$info['del_second']);
            }
        }
    }

    public static function MessageRank(Nutgram $bot){
        $list = MessageCount::query()->with('user')->orderBy('count','desc')->where('group_id',$bot->chatId())->limit('20')->get();
        $text = "---------------活跃排名----------------\n";
        foreach ($list as $k=> $item){
            $num = $k+1;
            $nickname = $item->user->first_name;
            $text  .= "{$num}. {$nickname}   发言{$item['count']}次\n";
        }
        $bot->sendMessage($text,parse_mode:ParseMode::HTML);
    }
    public static function MessageCount(Nutgram $bot)
    {
        $info = MessageCount::query()->where('tg_id',$bot->userId())->where('group_id',$bot->chatId())->first();
        if(!$info){
            $insert = [
                'group_id'=>$bot->chatId(),
                'tg_id'=>$bot->userId(),
                'count'=>1
            ];
            MessageCount::query()->create($insert);
        }else{
            $info->count +=1;
            $info->save();
        }
    }

    public static function botRestrictChatMember(Nutgram $bot, $userId, $tg_groupid,$bool): void
    {
        $ChatPermissions = new ChatPermissions();
        $ChatPermissions->can_send_messages = $bool;
        $ChatPermissions->can_send_audios = $bool;
        $ChatPermissions->can_send_documents = $bool;
        $ChatPermissions->can_send_photos = $bool;
        $ChatPermissions->can_send_videos = $bool;
        $ChatPermissions->can_send_video_notes = $bool;
        $ChatPermissions->can_send_voice_notes = $bool;
        $ChatPermissions->can_add_web_page_previews = $bool;
        $ChatPermissions->can_send_other_messages = $bool;

        $ChatPermissions->can_send_polls = false;
        $ChatPermissions->can_invite_users = false;
        $ChatPermissions->can_change_info = false;
        $ChatPermissions->can_pin_messages = false;
        $ChatPermissions->can_manage_topics = false;
        try {
            Log::info('restrictChatMember消息日志 '.($bool?'解除禁言':'禁言') . $userId . '  ==> ' . $tg_groupid);
            $bot->restrictChatMember($tg_groupid, $userId, $ChatPermissions);
        } catch (\Exception $e) {
            if ($e->getCode() == 429) {
                $retry_after = $e->getParameter('retry_after');
                sleep($retry_after);
            } else {
                Log::error('==botRestrictChatMember=='.$e);
            }
        }
    }
}

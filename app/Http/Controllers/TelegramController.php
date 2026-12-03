<?php

namespace App\Http\Controllers;
use App\Models\JoinGroups;
use App\Models\TgBot;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Psr\SimpleCache\InvalidArgumentException;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\RunningMode\Polling;
use SergiX44\Nutgram\RunningMode\Webhook;

class TelegramController extends Controller
{

    public function webhook(Request $request){
        Log::info('=============TelegramController===============');
        $botId = $request->get('bot_id');

        $botInfo = TgBot::query()->where('id', $botId)->first();
        if(empty($botInfo)){
            return $this->responseData(400, '数据不存在');
        }
        $bot = TelegramService::getBot($botInfo->bot_token);
        $groupList = JoinGroups::query()->where('status', 1)->get();
        if($groupList->isEmpty()){
            Log::info('未设置群组...');
            return ;
        }
        try {
            $res = $bot->setGlobalData('chat_id', $groupList[0]['group_id']);
        } catch (InvalidArgumentException $e) {
        }
        try {
            $bot->setGlobalData('botInfo', $botInfo->toArray());
        } catch (InvalidArgumentException $e) {
        }

        $bot->setRunningMode(Webhook::class);
        TelegramService::handle($bot,$botInfo);

        $bot->run();
    }

    /**
     * Handle the request.
     */
//    public function __invoke(Nutgram $bot)
//    {
//
//        TelegramService::handle($bot);
//
//        $bot->run();
//         // start to listen to updates, until stopped
//    }
}

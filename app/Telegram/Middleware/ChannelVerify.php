<?php

namespace App\Telegram\Middleware;

use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Nutgram;

class ChannelVerify
{

    public function __invoke(Nutgram $bot, $next): void
    {

        if($bot->chat()->type->value == 'channel'){
            Log::info('ChannelVerify消息');
            //Log::info('ChannelVerify消息日志：'.json_encode($bot->update(),256));
            $next($bot);
        }
    }
}

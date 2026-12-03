<?php

namespace App\Telegram\Middleware;

use App\Models\TgBotGroup;
use App\Models\TgUser;
use App\Services\ConfigService;
use App\Services\MessageService;
use App\Services\TgUserService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;

class GroupVerify
{

    public function __invoke(Nutgram $bot, $next): void
    {
//        Log::info('消息日志4：'.json_encode($bot->update()));
        if( in_array($bot->chat()->type->value,['group','supergroup'])){

            $next($bot);
        }



    }
}

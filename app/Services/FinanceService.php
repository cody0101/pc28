<?php

namespace App\Services;

use App\Models\AuthGroup;
use App\Models\Orders;
use App\Models\RechargeRecord;
use App\Models\TgUser;
use App\Models\WithdrawRecord;
use App\Telegram\Middleware\PrivateVerify;
use Dcat\Admin\Admin;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Nette\Utils\Random;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Attributes\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use SergiX44\Nutgram\Telegram\Types\Keyboard\KeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\ReplyKeyboardMarkup;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * author [@cody](https://t.me/cody0512)
 */
class FinanceService
{

    public static function handleRed(Nutgram $bot)
    {

//        $bot->onText('(💳Recharge Balance$)', function (Nutgram $bot, $ac) {
//            if ($ac == trans('telegram.pri_recharge_btn')) {
//                FinanceService::recharge($bot);
//            }
//        });





    }



}

<?php

namespace App\Console\Commands;


use App\Models\JoinGroups;
use App\Models\PinAd;
use App\Models\TgBot;
use App\Services\TelegramService;
use Dcat\Admin\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use function Termwind\breakLine;

class PinAdCommand extends Command
{
    /**
     * The name and signature of the console command.
     * 置顶广告
     * 此广告在所有搜索群自动投放，每5分钟刷新一次。
     *
     * 此类型广告不限制广告数量，每次按购买顺序提取20个广告轮流展示，每1分钟更新一次，广告数量越多，大家分到的展示次数越少。
     * @var string
     */
    protected $signature = 'pinchat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
    protected $telegram;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $this->info('开始');

        $botInfo = TgBot::query()->where('id', 1)->first();
        if (empty($botInfo)) {
            return false;
        }

        $bot = TelegramService::getBot($botInfo->bot_token);
        $joinGroups = JoinGroups::query()->where('status', 1)->get();
        foreach ($joinGroups as $joinGroup) {
            $chatId = $joinGroup['group_id'];

            $list = PinAd::query()->where('status', 1)
                ->where('start_time', '<', now()->toDateTimeString())->where('end_time', '>', now()->toDateTimeString())->get();
            foreach ($list as $item){
                try {
                    $text = $item['content'];
                    $reply_markup = null;
                    if(!empty($item['reply_markup'])){
                        $reply_markup = parse_inline_keyboard(json_decode($item['reply_markup'],true));
                    }
                    $res = $bot->sendMessage($text, chat_id: $chatId, parse_mode: ParseMode::HTML, disable_web_page_preview: true,reply_markup:$reply_markup);
                    $bot->pinChatMessage($chatId, $res->message_id);
                } catch (\Exception $e) {
                    if ($e->getCode() == 429) {
                        $retry_after = $e->getParameter('retry_after');
                        sleep($retry_after);
                    }
                    Log::error($e);
                }
            }

        }


    }


}

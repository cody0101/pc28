<?php

namespace App\Console\Commands;


use App\Models\JoinGroups;
use App\Models\PinAd;
use App\Models\TgBot;
use Dcat\Admin\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use function Termwind\breakLine;

class PinAdBakCommand extends Command
{
    /**
     * The name and signature of the console command.
     * 置顶广告
     * 此广告在所有搜索群自动投放，每5分钟刷新一次。
     *
     * 此类型广告不限制广告数量，每次按购买顺序提取20个广告轮流展示，每1分钟更新一次，广告数量越多，大家分到的展示次数越少。
     * @var string
     */
    protected $signature = 'pinchatbak';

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
        $config = new Configuration(
            apiUrl: config('api.telegram_url'),
            clientTimeout: 86400, // default in seconds, when contacting the Telegram API
            pollingTimeout: 86400,
        );

        $bot = new Nutgram($botInfo->bot_token,$config);
        $me = $bot->getMe();
        $now = now()->toDateTimeString();
        $joinGroups = JoinGroups::query()->where('status', 1)->get();
        foreach ($joinGroups as $joinGroup) {
            $chatId = $joinGroup['group_id'];

            $total = PinAd::query()->where('status', 1)
                ->where('start_time', '<', now()->toDateTimeString())->where('end_time', '>', now()->toDateTimeString())->count();
            //连续滚动
            if ($total > 0) {
                $perBatch = 20;
                $batches = ceil($total / $perBatch);

                $currentBatch = Cache::get('pin_current_' . $chatId, 0);
                $nextBatch = ($currentBatch + 1) % $batches;

                $list = PinAd::query()->where('status', 1)
                    ->where('start_time', '<', now()->toDateTimeString())->where('end_time', '>', now()->toDateTimeString())
                    ->skip($currentBatch * $perBatch)->take($perBatch)->get();
                Cache::put('pin_current_' . $chatId, $nextBatch, now()->addMinutes(5));


                $text = '';
                foreach ($list as $key => $item) {
                    $groupTitle = format_name($item['content'], 20);
                    if($item['link']){
                        $text .= ($key + 1) . ". <a href='{$item['link']}'>$groupTitle</a>\n";
                    }else{
                        $text .= ($key + 1) . ". $groupTitle\n";
                    }
                }
                $editMessageId = Cache::get('pin_current_message' . $chatId, 0);
                if ($editMessageId) {
                    try {
                        $bot->editMessageText($text, chat_id: $chatId, message_id: $editMessageId, parse_mode: ParseMode::HTML, disable_web_page_preview: true);
                    } catch (\Exception $e) {
                        if ($e->getCode() == 429) {
                            $retry_after = $e->getParameter('retry_after');
                            sleep($retry_after);
                        }
                        Log::error($e);
                    }
                } else {
                    try {
                        $bot->unpinAllChatMessages($chatId);
                    } catch (\Exception $e) {
                        if ($e->getCode() == 429) {
                            $retry_after = $e->getParameter('retry_after');
                            sleep($retry_after);
                        }
                        Log::error($e);
                    }
                    try {
                        $res = $bot->sendMessage($text, chat_id: $chatId, parse_mode: ParseMode::HTML, disable_web_page_preview: true);
                        Cache::put('pin_current_message' . $chatId, $res->message_id, now()->addDay());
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


}

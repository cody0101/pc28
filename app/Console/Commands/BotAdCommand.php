<?php

namespace App\Console\Commands;


use App\Models\TgBot;
use App\Models\TgBotAd;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;

class BotAdCommand extends Command
{
    /**
     * 广告
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ad';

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
        $botInfo = TgBot::query()->where('id',1)->first();
        if(empty($botInfo)){
            $this->info('机器人数据不存在');
            return;
        }
        $config = new Configuration(
            apiUrl: config('api.telegram_url'),
            clientTimeout: 86400, // default in seconds, when contacting the Telegram API
            pollingTimeout: 86400,
        );

        $bot = new Nutgram($botInfo->bot_token,$config);
        $list = TgBotAd::query()->where('status',1)->get();
        foreach ($list as $item){
            $notice_cycle = explode(',',$item['notice_cycle']);
            //通知周期:1每分钟,2每10分钟,3每30分钟,4每小时,5每天

            $send = false;
            $now = date('H:i');
            if(in_array($now,$notice_cycle)){
                $send = true;
            }
            if($send){

                $reply_markup = null;
                if(!empty($item['reply_markup'])){
                    $reply_markup = parse_inline_keyboard(json_decode($item['reply_markup'],true));
                }
                $sendList = explode(',',$item['notice_obj']);
                foreach ($sendList as $sendChatId){
                    try {
                        if(!empty($item['notice_photo'])){
                            $photo = fopen(public_path('uploads').'/'.$item['notice_photo'], 'r+');
                            $bot->sendPhoto(InputFile::make($photo), chat_id: $sendChatId, caption: $item['notice_ad']??null, parse_mode: ParseMode::HTML,reply_markup:$reply_markup);
                        }else{
                            $bot->sendMessage($item['notice_ad'],chat_id:$sendChatId,parse_mode:ParseMode::HTML,reply_markup:$reply_markup);
                        }
                    }catch (\Exception $e){
                        Log::error('ad handle =='.$e->getMessage());
                    }

                }
                $item->last_notice_time = date('Y-m-d H:i:s');
                $item->save();

            }
        }

    }
}

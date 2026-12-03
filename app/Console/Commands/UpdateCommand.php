<?php

namespace App\Console\Commands;

use App\Models\TgBot;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\RunningMode\Polling;
use SergiX44\Nutgram\Telegram\Types\Command\BotCommand;

class UpdateCommand extends Command
{
    /** author [@cody](https://t.me/cody0512)
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update';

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
     * @return void
     */
    public function handle()
    {
        $this->info('开始...');
        $info = TgBot::query()->where('id',1)->first();

        $bot = TelegramService::getBot($info->bot_token);
        $res = $bot->getMe();
        try {
            $bot->getUpdates(allowed_updates:["message","edited_message","channel_post","chosen_inline_result","shipping_query","pre_checkout_query","poll","poll_answer","edited_channel_post","callback_query","chat_member","inline_query","my_chat_member","chat_member"]);
        }catch (\Exception $e){}

            $info->bot_firstname = $res->first_name;
            $info->bot_username = $res->username;
            $info->save();


        // 定义命令
        $commands = [
            'start' => '开始',
        ];

        // 转换为 BotCommand 对象数组
        $botCommands = [];
        foreach ($commands as $cmd => $desc) {
            $botCommands[] = BotCommand::make($cmd, $desc);
        }
        $bot->setMyCommands(commands: $botCommands);




    }
}

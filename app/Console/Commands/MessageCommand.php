<?php

namespace App\Console\Commands;

use App\Models\JoinGroups;
use App\Models\TgBot;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Psr\SimpleCache\InvalidArgumentException;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\RunningMode\Polling;
use SergiX44\Nutgram\Telegram\Exceptions\TelegramException;
use Throwable;

class MessageCommand extends Command
{
    /** author [@cody](https://t.me/cody0512)
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'message';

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
        $botInfo = TgBot::query()->where('id', 1)->first();

        // 长轮询不宜挂太久，代理或 Telegram 超时后会返回 Bad Gateway
        $bot = TelegramService::getBot($botInfo->bot_token, 30);
        $bot->setRunningMode(Polling::class);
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
        TelegramService::handle($bot,$botInfo);
        Log::info('============MessageCommand================');

        // 定义命令
//        $commands = [
//            'start' => '开始',
//        ];
//
//        // 转换为 BotCommand 对象数组
//        $botCommands = [];
//        foreach ($commands as $cmd => $desc) {
//            $botCommands[] = BotCommand::make($cmd, $desc);
//        }
//        $bot->setMyCommands(commands: $botCommands);

        $this->startPolling($bot);
    }

    /**
     * 长轮询与 webhook 不能同时使用。启动前先删 webhook，
     * Bad Gateway 等临时错误只记录并重试，避免进程退出后被反复拉起。
     */
    private function startPolling(Nutgram $bot): void
    {
        $this->disableWebhook($bot);

        while (true) {
            try {
                $bot->run();
                return;
            } catch (TelegramException $e) {
                $message = $e->getMessage();
                $this->warn($message);
                Log::warning('MessageCommand: '.$message);

                if (str_contains($message, 'webhook is active')) {
                    $this->disableWebhook($bot);
                }
                sleep(3);
            } catch (Throwable $e) {
                $this->warn($e->getMessage());
                Log::error('MessageCommand: '.$e->getMessage());
                sleep(3);
            }
        }
    }

    private function disableWebhook(Nutgram $bot): void
    {
        try {
            $bot->deleteWebhook(drop_pending_updates: false);
        } catch (Throwable $e) {
            Log::warning('MessageCommand deleteWebhook: '.$e->getMessage());
        }
    }
}

<?php

namespace App\Console\Commands;


use App\Models\JoinGroups;
use App\Models\TgBot;
use App\Models\TgBotGroup;
use App\Services\HttpService;
use App\Services\TaskService;
use App\Services\TelegramService;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Psr\SimpleCache\InvalidArgumentException;
use SergiX44\Nutgram\Nutgram;

class MainCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'main';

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
        $this->info('开始...');

        $botInfo = TgBot::query()->where('id', 1)->first();
        if(empty($botInfo)){
            $this->info('TgBot无数据...');
            return false;
        }
        $bot = TelegramService::getBot($botInfo->bot_token);
        $groupList = JoinGroups::query()->where('status', 1)->get();
        if($groupList->isEmpty()){
            $this->info('未设置群组...');
            return false;
        }

        try {
           $res = $bot->setGlobalData('chat_id', $groupList[0]['group_id']);
        } catch (InvalidArgumentException $e) {
        }
        try {
            $bot->setGlobalData('botInfo', $botInfo->toArray());
        } catch (InvalidArgumentException $e) {
        }

        $taskService = new TaskService();


        while (true) {
            try {
                $taskService->main($bot);
            }catch (\Exception $e){
                Log::error($e);
                sleep(3);
            }
            //$this->info('main...'.now()->toDateTimeString());
            sleep(5);
        }

    }


}

<?php

namespace App\Console\Commands;

use App\Models\Odds;
use App\Services\ApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateOddsCommand extends Command
{
    /** author [@cody](https://t.me/cody0101)
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'updateodds';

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
        Log::info('updateodds');
        try {
            $apiService = new ApiService();
            $res = $apiService->odds();
            if($res['status']==0){
                return;
            }
            $resultData = $res['result'];
            $list = Odds::query()->get();
            foreach ($list as $val){
                if(isset($resultData[$val->post_tag]) && $resultData[$val->post_tag] != $val->podds){
                    $val->podds = $resultData[$val['post_tag']];
                    $val->save();
                }
            }
        }catch (\Exception $e){

        }

        $this->info('完成');
    }
}

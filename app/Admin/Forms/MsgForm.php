<?php

namespace App\Admin\Forms;

use App\Models\TgBot;
use App\Models\TgUser;
use Dcat\Admin\Models\Administrator;
use Dcat\Admin\Support\Helper;
use Dcat\Admin\Traits\LazyWidget;
use Dcat\Admin\Widgets\Form;
use Dcat\Admin\Contracts\LazyRenderable;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;

class MsgForm extends Form implements LazyRenderable
{
    use LazyWidget; // 使用异步加载功能

    // 处理请求
    public function handle(array $input)
    {
        // 获取外部传递参数
        //$id = $this->payload['id'] ?? null;
        $ids = Helper::array($input['id'] ?? null);
        if(count($ids)==0){
            return $this->response()->error('请选择用户');
        }
        $content = $input['message'] ?? null;
        $image = $input['image'] ?? null;
        if(empty($content)){
            return $this->response()->error('内容不能为空');
        }
        $botToken = TgBot::query()->where('id',1)->value('bot_token');
        $config = new Configuration(
            apiUrl: config('api.telegram_url'),
            clientTimeout: 86400,
            pollingTimeout: 86400,
        );

        $bot = new Nutgram($botToken,$config);
        $list = TgUser::query()->find($ids);
        foreach ($list as $item){
            $text = $content;
            $chat_id = $item['tg_id'];
            try{
                if($image){
                    $path = public_path('uploads/' . $image);
                    $photo =  fopen($path,'r+');
                    $bot->sendPhoto($photo,caption:$text,chat_id:$chat_id,parse_mode: ParseMode::HTML);
                }else{
                    $bot->sendMessage($text,chat_id:$chat_id,parse_mode: ParseMode::HTML);
                }

            }catch (\Exception $e){
                if ($e->getCode() == 429) {
                    $retry_after = $e->getParameter('retry_after');
                    sleep($retry_after);
                }
                Log::error($e);
            }

        }

        return $this->response()->success('发送消息成功');
    }

    public function form()
    {
        // 获取外部传递参数
        //$id = $this->payload['id'] ?? null;

        $this->image('image','图片')->autoUpload()->accept('jpg,png,jpeg');
        $this->textarea('message','消息内容')->required();
        $this->hidden('id')->attribute('id', 'tg-ids');
    }

    // 返回表单数据，如不需要可以删除此方法
    public function default()
    {
        return [
            'message'         => '',
        ];
    }
}

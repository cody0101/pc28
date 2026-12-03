<?php

namespace App\Admin\Actions\Bot;

use App\Admin\Forms\RechargeForm;
use App\Models\TgBot;
use App\Services\TelegramService;
use Dcat\Admin\Traits\LazyWidget;
use Dcat\Admin\Widgets\Modal;
use Dcat\Admin\Grid\RowAction;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;


class DeleteWebhookAction extends RowAction
{
    use LazyWidget; // 使用异步加载功能


    protected $title = '<button class="btn btn-danger">删除Webhook</button> ';


    public function handle(Request $request)
    {
        $id = $this->getKey();
        $info = TgBot::query()->where('id',$id)->first();
        $bot = TelegramService::getBot($info->bot_token);


        $res = $bot->deleteWebhook();

        if($res){
            return $this->response()
                ->success('删除Webhook成功')
                ->refresh();
        }else{
            return $this->response()
                ->error('删除Webhook失败');
        }
    }

    /**
     * @return string|void
     */
    public function confirm()
    {
        // return 'Confirm?';
    }

    /**
     * @param Model|Authenticatable|HasPermissions|null $user
     *
     * @return bool
     */
    protected function authorize($user): bool
    {
        return true;
    }

    /**
     * @return array
     */
    protected function parameters()
    {
        return [];
    }
}

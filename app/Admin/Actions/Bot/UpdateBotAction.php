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


class UpdateBotAction extends RowAction
{
    use LazyWidget; // 使用异步加载功能


    protected $title = '<button class="btn btn-primary">更新</button> ';


    public function handle(Request $request)
    {
        $id = $this->getKey();
        $info = TgBot::query()->where('id',$id)->first();
        $bot = TelegramService::getBot($info->bot_token);
        $res = $bot->getMe();
        try {
            $bot->getUpdates(allowed_updates:["message","edited_message","channel_post","chosen_inline_result","shipping_query","pre_checkout_query","poll","poll_answer","edited_channel_post","callback_query","chat_member","inline_query","my_chat_member","chat_member"]);
        }catch (\Exception $e){}

        if($res){
            $info->bot_firstname = $res->first_name;
            $info->bot_username = $res->username;
            $info->save();
            return $this->response()
                ->success('更新成功')
                ->refresh();
        }else{
            return $this->response()
                ->error('更新失败');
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

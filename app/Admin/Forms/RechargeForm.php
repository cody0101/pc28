<?php

namespace App\Admin\Forms;

use App\Models\JoinGroups;
use App\Models\RechargeRecord;
use App\Models\TgBot;
use App\Models\TgUser;
use App\Services\TelegramService;
use Dcat\Admin\Admin;
use Dcat\Admin\Traits\LazyWidget;
use Dcat\Admin\Widgets\Form;
use Dcat\Admin\Contracts\LazyRenderable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Psr\SimpleCache\InvalidArgumentException;
use SergiX44\Nutgram\Configuration;
use SergiX44\Nutgram\Nutgram;

class RechargeForm extends Form implements LazyRenderable
{
    use LazyWidget;

    // 使用异步加载功能
    protected function authorize($user): bool
    {
        return $user->can('user_recharge');
    }
    public function failedAuthorization()
    {
        return $this->response()->error(__('admin.deny'));
    }
    // 处理请求
    public function handle(array $input)
    {
        // 获取外部传递参数
        $id = $this->payload['id'] ?? null;
//        $id = Helper::array($input['id'] ?? null);

        // 表单参数
        $amount = $input['amount'] ?? 0;
        $remark = $input['remark'] ?? null;
        $sendChat = $input['sendChat'] ?? 0;

        if (!$id) {
            return $this->response()->error('参数错误');
        }
        if ($amount <= 0 || !is_numeric($amount)) {
            return $this->response()->error('金额必须大于0');
        }

        $user = TgUser::query()->find($id);

        if (!$user) {
            return $this->response()->error('用户不存在');
        }
        DB::beginTransaction();
        $rs = TgUser::query()->where('tg_id', $user->tg_id)->increment('balance', $amount);
        if (!$rs) {
            DB::rollBack();
            return $this->response()->error('充值失败');
        }
        $groupList = JoinGroups::query()->where('status', 1)->get();
        if($groupList->isEmpty()){
            return $this->response()->error('未设置群组');

        }
        money_log($groupList[0]['group_id'],$user->tg_id,$amount,'recharge','充值');
        $insert = [
            'tg_id' => $user['tg_id'],
            'username' => $user['username'],
            'first_name' => $user['first_name'],
            'amount' => $amount,
            'remark' => $remark,
            'status' => 1,
            'type' => 1,
            'admin_id' => Admin::user()->id,
        ];
        $rs2 = RechargeRecord::query()->create($insert);
        if(!$rs2){
            DB::rollBack();
            return $this->response()->error('充值失败');
        }

        DB::commit();
        if($sendChat){
            $botInfo = TgBot::query()->where('id',1)->first();
            $bot = TelegramService::getBot($botInfo->bot_token);
            $userName = $user['username'].'（'.$user['first_name'].'）';
            $bot->sendMessage('@'.$userName.' 充值 '.$amount.' 成功',chat_id:$groupList[0]['group_id']);
        }
        return $this->response()->success('充值成功')->refresh();
    }

    public function form()
    {
        // 获取外部传递参数
        $id = $this->payload['id'] ?? null;

        $this->number('amount','充值金额')->required();
        $this->text('remark','备注');
        $this->radio('sendChat','是否发送到群聊')->options(['否', '是'])->default('0');

        $this->hidden('id')->attribute('id', $id);
    }

}

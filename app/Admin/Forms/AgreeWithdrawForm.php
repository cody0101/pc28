<?php

namespace App\Admin\Forms;

use App\Models\RechargeRecord;
use App\Models\TgUser;
use App\Models\WithdrawRecord;
use Dcat\Admin\Admin;
use Dcat\Admin\Traits\LazyWidget;
use Dcat\Admin\Widgets\Form;
use Dcat\Admin\Contracts\LazyRenderable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Nutgram;

class AgreeWithdrawForm extends Form implements LazyRenderable
{
    use LazyWidget;

    // 使用异步加载功能
    protected function authorize($user): bool
    {
        return $user->can('agree_withdraw');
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

        $status = $input['status'] ?? 0;
        $remark = $input['remark'] ?? '';
        if (!$id) {
            return $this->response()->error('参数错误');
        }


        $info = WithdrawRecord::query()->find($id);

        if (!$info) {
            return $this->response()->error('数据不存在');
        }
        if ($info['status'] == 1) {
            return $this->response()->error('已审核，无法再操作');
        }
        if ($info['status'] == -1) {
            return $this->response()->error('已拒绝，无法再操作');
        }
        if ($info['status'] == $status) {
            return $this->response()->error('无需操作');
        }
        $bot = new Nutgram(config('nutgram.token'),[
            'api_url'=>config('api.telegram_url'),
            'timeout' => 3600
        ]);
        $info->remark = $remark;
        $info->status = $status;
        $info->save();
        if($status == 1){
            $bot->sendMessage(trans('telegram.withdraw_check_success',['username'=>$info['username'],'amount'=>$info['amount']]),['chat_id'=>$info['tg_id']]);
            return $this->response()->success('审核成功')->refresh();
        }else{
            $rs2 = TgUser::query()->where('tg_id',$info['tg_id'])->increment('balance',$info['amount']);
            if(!$rs2){
                DB::rollBack();
                return false;
            }
            DB::commit();
            money_log(0,$info['tg_id'],$info['amount'],'withdraw','提现审核拒绝返还');

            $bot->sendMessage(trans('telegram.withdraw_check_fail',['username'=>$info['username'],'amount'=>$info['amount']]).($remark!=''?'【'.$remark.'】':''),['chat_id'=>$info['tg_id']]);
            return $this->response()->success('拒绝成功')->refresh();
        }


    }

    public function form()
    {
        // 获取外部传递参数
        $id = $this->payload['id'] ?? null;

        $this->radio('status', '审核状态')->options([ 1=>'同意',-1=>'拒绝（拒绝后金额返还用户）'])->default('1')->required();
        $this->text('remark','备注(拒绝后备注将会发送给用户)');
        $this->hidden('id')->attribute('id', $id);
    }

}

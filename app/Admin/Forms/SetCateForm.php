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

class SetCateForm extends Form implements LazyRenderable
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
        $cate = $input['cate'] ?? null;
        if(empty($cate)){
            return $this->response()->error('分类不能为空');
        }
        $list = TgUser::query()->whereIn('id',$ids)->update(['cate'=>$cate]);
        return $this->response()->success('设置成功')->refresh();
    }

    public function form()
    {
        // 获取外部传递参数
        //$id = $this->payload['id'] ?? null;

        $this->radio('cate','分类')->options(['分类1'=>'分类1','分类2'=>'分类2','分类3'=>'分类3','分类4'=>'分类4','分类5'=>'分类5','分类6'=>'分类6'])->required();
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

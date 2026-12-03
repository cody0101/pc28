<?php

namespace App\Admin\Actions\Group;

use App\Admin\Forms\GroupMsgForm;
use App\Models\TgBot;
use Dcat\Admin\Grid\RowAction;
use Dcat\Admin\Traits\LazyWidget;
use Dcat\Admin\Widgets\Modal;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use SergiX44\Nutgram\Nutgram;


class SendGroupMsgAction extends RowAction
{
    use LazyWidget; // 使用异步加载功能


    protected $title = '发送消息';


    public function render()
    {
        // 实例化表单类并传递自定义参数
        $form = GroupMsgForm::make()->payload(['id' => $this->getKey()]);

        return Modal::make()
            ->lg()
            ->title($this->title)
            ->body($form)
            ->button($this->title);
    }
}

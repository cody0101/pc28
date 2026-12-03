<?php

namespace App\Admin\Actions;

use App\Admin\Forms\MsgForm;
use App\Admin\Forms\SetCateForm;
use Dcat\Admin\Grid\BatchAction;
use Dcat\Admin\Grid\RowAction;
use Dcat\Admin\Traits\LazyWidget;
use Dcat\Admin\Widgets\Modal;


class SetCateAction extends BatchAction
{
    use LazyWidget; // 使用异步加载功能


    protected $title = '设置分类';


    public function render()
    {
        // 实例化表单类并传递自定义参数
        $form = SetCateForm::make();

        return Modal::make()
            ->lg()
            ->title($this->title)
            ->onLoad($this->getModalScript()) // 弹窗显示后往隐藏表单写入选中的ID
            ->body($form)
            ->button('<button class="btn btn-primary ">设置分类</button>');
    }
    protected function getModalScript()
    {
        // 弹窗显示后往隐藏的id表单中写入批量选中的行ID
        return <<<JS
// 获取选中的ID数组
var key = {$this->getSelectedKeysScript()}
 if (key.length === 0) {
        Dcat.warning('请选择用户');
        return false;
    }
$('#tg-ids').val(key);
JS;
    }
}

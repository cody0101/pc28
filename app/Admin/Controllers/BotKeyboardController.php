<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\BotKeyboard;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class BotKeyboardController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new BotKeyboard(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('scene');
            $grid->column('keyboard_type')->using([1 => '键盘', 2 => '内联按钮']);
            $grid->column('keyboard_name')->editable(true);
            $grid->column('inline_type')->using([1 => 'url', 2 => '回调']);
            $grid->column('keyboard_value')->editable(true);
            $grid->column('status')->switch('', true);
            $grid->column('seq_sn')->editable(true)->sortable();
            $grid->column('line')->editable(true)->help('按钮在第几行')->sortable();
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                // 更改为 panel 布局
                $filter->panel();
                $filter->like('keyboard_name','名称')->width('250px');
                $filter->equal('scene','使用场景')->width('250px');
            });
        });
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     *
     * @return Show
     */
    protected function detail($id)
    {
        return Show::make($id, new BotKeyboard(), function (Show $show) {
            $show->field('id');
            $show->field('keyboard_type');
            $show->field('keyboard_name');
            $show->field('inline_type');
            $show->field('keyboard_value');
            $show->field('status');
            $show->field('seq_sn');
            $show->field('scene');
            $show->field('admin_id');
            $show->field('line');
            $show->field('created_at');
            $show->field('updated_at');
        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new BotKeyboard(), function (Form $form) {
            $form->display('id');
            $form->select('scene')->options(['开始'=>'开始','下注'=>'下注'])->required();
            $form->text('keyboard_name')->required();
            $form->radio('keyboard_type')->options([1=>'键盘',2=>'内联按钮']);
            $form->radio('inline_type')->options([1=>'url链接',2=>'回调']);
            $form->text('keyboard_value')->help('类型为【键盘】时不填，内联按钮类型为【url】时填链接，内联按钮类型为【回调】时需要技术配合');
            $form->radio('status')->options(['禁用','启用'])->default(1);
            $form->text('line')->help('按钮在第几行')->required();
            $form->text('seq_sn');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

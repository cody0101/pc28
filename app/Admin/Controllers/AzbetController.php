<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Azbet;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class AzbetController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Azbet(), function (Grid $grid) {
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id')->sortable();
            $grid->column('period')->label();
            $grid->column('tg_id')->display(function (){
                return "{$this->tg_id}<br>@{$this->username}<br>{$this->first_name}";
            });
            $grid->column('amount');
            $grid->column('bet_type');
            $grid->column('content');

            $grid->column('prize');
            $grid->column('isreturn')->using(['0'=>'否','1'=>'是']);
            $grid->column('amountreturn');
            $grid->column('odds');
            $grid->column('status')->using(['0'=>'进行中','1'=>'已中奖','2'=>'未中奖'])->label([
                '0' => 'primary', // 设置默认颜色，不设置则默认为 default
                '1' => 'success', // 设置默认颜色，不设置则默认为 default
                '2' => 'warning', // 设置默认颜色，不设置则默认为 default
            ]);
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();
            $grid->footer(function ($collection) use ($grid) {
                $query = \App\Models\Azbet::query();
                // 拿到表格筛选 where 条件数组进行遍历
                $grid->model()->getQueries()->unique()->each(function ($value) use (&$query) {
                    if (in_array($value['method'], ['paginate', 'get', 'orderBy', 'orderByDesc'], true)) {
                        return;
                    }

                    $query = call_user_func_array([$query, $value['method']], $value['arguments'] ?? []);
                });
                // 查出统计数据
                $sum = $query->sum('amount');
                $prize = $query->sum('prize');
                $amountreturn = $query->sum('amountreturn');

                return "<div style='padding: 10px;background: #cccc77;'>总金额 ： {$sum} ，总中奖金额：{$prize}，总回水金额：{$amountreturn}</div>";
            });
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal('period', '期号')->width('250px');
                $filter->equal('username', '用户名')->width('250px');
                $filter->equal('first_name', '用户昵称')->width('250px');
                $filter->equal('tg_id', '用户id')->width('250px');
                $filter->between('created_at', '时间')->datetime()->width('340px');
            });
            // 禁用新增
            $grid->disableCreateButton();
            $grid->disableBatchDelete();
            $grid->actions(function (\App\Admin\Actions\TextActions $actions) {
                $actions->disableView();
                $actions->disableEdit();
                $actions->disableDelete();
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
        return Show::make($id, new Azbet(), function (Show $show) {
            $show->field('id');
            $show->field('tg_id');
            $show->field('username');
            $show->field('first_name');
            $show->field('amount');
            $show->field('bet_type');
            $show->field('content');
            $show->field('period');
            $show->field('prize');
            $show->field('isreturn');
            $show->field('amountreturn');
            $show->field('odds');
            $show->field('status');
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
        return Form::make(new Azbet(), function (Form $form) {
            $form->display('id');
            $form->text('tg_id');
            $form->text('username');
            $form->text('first_name');
            $form->text('amount');
            $form->text('bet_type');
            $form->text('content');
            $form->text('period');
            $form->text('prize');
            $form->text('isreturn');
            $form->text('amountreturn');
            $form->text('odds');
            $form->text('status');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

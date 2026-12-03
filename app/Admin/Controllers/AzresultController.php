<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Azresult;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Validation\ValidationException;

class AzresultController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Azresult(), function (Grid $grid) {
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id')->sortable();
            $grid->column('period');
            $grid->column('start_time');
            $grid->column('result')->editable();
            $grid->column('sum_num');
            $grid->column('end_time');
            $grid->column('draw_time');
            $grid->column('is_open')->using(['0'=>'否','1'=>'是'])->label([
                'default' => 'success', // 设置默认颜色，不设置则默认为 default
                '1' => 'primary', // 设置默认颜色，不设置则默认为 default
            ]);
            $grid->column('is_closed')->using(['0'=>'否','1'=>'是'])->label([
                'default' => 'success', // 设置默认颜色，不设置则默认为 default
                '1' => 'primary', // 设置默认颜色，不设置则默认为 default
            ]);
            $grid->column('is_settled')->using(['0'=>'否','1'=>'是'])->label([
                'default' => 'success', // 设置默认颜色，不设置则默认为 default
                '1' => 'primary', // 设置默认颜色，不设置则默认为 default
            ]);
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal('period', '用户名')->width('250px');
            });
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
        return Show::make($id, new Azresult(), function (Show $show) {
            $show->field('id');
            $show->field('period');
            $show->field('start_time');
            $show->field('result');
            $show->field('sum_num');
            $show->field('end_time');
            $show->field('draw_time');
            $show->field('is_open');
            $show->field('is_closed');
            $show->field('is_settled');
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
        return Form::make(new Azresult(), function (Form $form) {
            $form->display('id');
            $form->text('period');
            $form->text('start_time');
            $form->text('result');
            $form->text('sum_num');
            $form->text('end_time');
            $form->text('draw_time');
            $form->text('is_open');
            $form->text('is_closed');
            $form->text('is_settled');

            $form->display('created_at');
            $form->display('updated_at');
            $form->saving(function (Form $form) {
                if ($form->isEditing()) {
                    $result = $form->input('result');
                    if (!preg_match('/^\[\s*"(?:\d+)",?\s*"(?:\d+)",?\s*"(?:\d+)",?\s*"(?:\d+)",?\s*"(?:\d+)"\s*\]$/', $result)) {
                        return $form->response()->error('result 字段格式无效，请使用类似 ["4","3","5","4","3"] 的格式');
                    }
                }
            });
        });
    }
}

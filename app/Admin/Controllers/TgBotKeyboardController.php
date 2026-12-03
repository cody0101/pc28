<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\TgBotKeyboard;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class TgBotKeyboardController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new TgBotKeyboard(), function (Grid $grid) {
            $grid->model()->orderBy('id','desc');
            $grid->column('id')->sortable();
            $grid->column('keyboard_type');
            $grid->column('keyboard_name');
            $grid->column('inline_type');
            $grid->column('keyboard_value');
            $grid->column('status');
            $grid->column('create_by');
            $grid->column('update_by');
            $grid->column('seq_sn');
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('id');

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
        return Show::make($id, new TgBotKeyboard(), function (Show $show) {
            $show->field('id');
            $show->field('keyboard_type');
            $show->field('keyboard_name');
            $show->field('inline_type');
            $show->field('keyboard_value');
            $show->field('status');
            $show->field('create_by');
            $show->field('update_by');
            $show->field('seq_sn');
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
        return Form::make(new TgBotKeyboard(), function (Form $form) {
            $form->display('id');
            $form->text('keyboard_type');
            $form->text('keyboard_name');
            $form->text('inline_type');
            $form->text('keyboard_value');
            $form->text('status');
            $form->text('create_by');
            $form->text('update_by');
            $form->text('seq_sn');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

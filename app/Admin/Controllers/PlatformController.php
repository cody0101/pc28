<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Platform;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Layout\Content;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Widgets\Alert;

class PlatformController extends AdminController
{
    public function index(Content $content)
    {
        return $content
            ->header('平台管理')
            ->body(Alert::make("<p>只能有一个平台是启用状态</p>")->warning())
            ->body($this->grid());
    }
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Platform(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('url');
            $grid->column('account');
            $grid->column('password');
            $grid->column('status')->switch();
//            $grid->column('token');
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
        return Show::make($id, new Platform(), function (Show $show) {
            $show->field('id');
            $show->field('url');
            $show->field('account');
            $show->field('password');
            $show->field('status');
            $show->field('token');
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
        return Form::make(new Platform(), function (Form $form) {
            $form->display('id');
            $form->text('url');
            $form->text('account');
            $form->text('password');
            $form->radio('status')->options([0=>'停用',1=>'启用']);
//            $form->text('token');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

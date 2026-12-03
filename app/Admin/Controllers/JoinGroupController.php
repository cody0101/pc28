<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\JoinGroup;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Layout\Content;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Widgets\Alert;

class JoinGroupController extends AdminController
{
    public function index(Content $content)
    {
        return $content
            ->header('加入群组列表')
            ->body(Alert::make("<p>注意：只能一个群组在使用</p>")->warning())
            ->body($this->grid());
    }
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new JoinGroup(), function (Grid $grid) {
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id')->sortable();
            $grid->column('group_title');
            $grid->column('group_id');
            $grid->column('group_username');
            $grid->column('status')->switch();
            $grid->column('description');
            $grid->column('sq_sort');
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like('group_title', '群标题')->width('250px');
                $filter->like('group_username', '链接')->width('250px');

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
        return Show::make($id, new JoinGroup(), function (Show $show) {
            $show->field('id');
            $show->field('group_title');
            $show->field('group_id');
            $show->field('group_username');
            $show->field('status');
            $show->field('description');
            $show->field('sq_sort');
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
        return Form::make(new JoinGroup(), function (Form $form) {
            $form->display('id');
            $form->text('group_title');
            $form->text('group_id');
            $form->text('group_username');
            $form->radio('status')->options([0=>'停止',1=>'开启']);
            $form->text('description');
            $form->text('sq_sort');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

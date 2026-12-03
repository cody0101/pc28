<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\Odd;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Layout\Content;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Widgets\Alert;

class OddController extends AdminController
{
    public function index(Content $content)
    {
        return $content
            ->header('赔率配置')
            ->body($this->grid());
    }
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new Odd(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('bet_type');
            $grid->column('value')->editable();
            $grid->column('max_amount')->editable();
            $grid->column('description');
            $grid->column('category');
            $grid->column('position');
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal('bet_type')->width('250px');

            });
            $grid->paginate(200);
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
        return Show::make($id, new Odd(), function (Show $show) {
            $show->field('id');
            $show->field('bet_type');
            $show->field('value');
            $show->field('max_amount');
            $show->field('description');
            $show->field('category');
            $show->field('position');
            $show->field('podds');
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
        return Form::make(new Odd(), function (Form $form) {
            $form->display('id');
            $form->display('bet_type');
            $form->text('value');
            $form->text('max_amount');
            $form->display('description');
            $form->display('category');
            $form->display('position');
            $form->display('podds');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

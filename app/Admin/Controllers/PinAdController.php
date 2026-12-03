<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\PinAd;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class PinAdController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new PinAd(), function (Grid $grid) {
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id')->sortable();
            $grid->column('content')->limit(30);
            $grid->column('start_time')->sortable();
            $grid->column('end_time')->sortable();
            $grid->column('status')->switch();
            $grid->column('tg_id');
            $grid->column('created_at')->sortable();
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                // 更改为 panel 布局
                $filter->panel();
                $filter->like('content', '内容')->width('250px');
                $filter->like('link', '链接')->width('250px');
                $filter->equal('tg_id', '用户id')->width('250px');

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
        return Show::make($id, new PinAd(), function (Show $show) {
            $show->field('id');
            $show->field('content');
            $show->field('link');
            $show->field('end_time');
            $show->field('start_time');
            $show->field('status');
            $show->field('tg_id');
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
        return Form::make(new PinAd(), function (Form $form) {
            $form->display('id');
            $form->textarea('content');
            $form->datetime('start_time');
            $form->datetime('end_time');
            $form->radio('status')->options([0=>'停止',1=>'开启']);
            $form->table('reply_markup', function ($table) {
                $table->text('text','按钮文字')->required();
                $table->text('url','按钮链接')->rules('nullable|url', [
                    'url' => '链接格式错误',
                ]);
                $table->text('callback_data','回调内容')->maxLength(64, '不能超过64个字符');
                $table->text('line','显示行')->type('number')->attribute('min', 1)
                    ->attribute('max', 30)->required();
            })->saving(function ($v) {
                return json_encode($v,256);
            });
            $form->display('tips','内联键盘说明')->value("<b>链接：</b>表示按钮链接，格式:https://t.me/xxx;<br><b>回调内容：</b>表示回调内容,只能是代码中监控的内容，其他内容无效;<br><b>显示行：</b>表示按钮显示在第几行，一行最多5个按钮，最多10行<br><b>！！注意：</b>链接和回调内容只能填一个");


            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

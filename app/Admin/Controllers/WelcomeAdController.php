<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\WelcomeAd;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class WelcomeAdController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new WelcomeAd(), function (Grid $grid) {
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id')->sortable();
            $grid->column('notice_obj')->limit(30);
            $grid->column('content')->limit(30);
            $grid->column('notice_photo')->image();
            $grid->column('status')->switch();
            $grid->column('del_second');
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
        return Show::make($id, new WelcomeAd(), function (Show $show) {
            $show->field('id');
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
        return Form::make(new WelcomeAd(), function (Form $form) {
            $form->display('id');

            $form->text('notice_obj')->help('输入群ID');
            $form->image('notice_photo')->uniqueName()->autoUpload();
            $form->textarea('content');
            $form->radio('status')->options(admin_trans('tg-bot-ad.options.status'))->default(1);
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
            $form->number('del_second');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

<?php

namespace App\Admin\Controllers;

use App\Admin\Repositories\TgBotAd;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class TgBotAdController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new TgBotAd(), function (Grid $grid) {
            $grid->setActionClass(\App\Admin\Actions\TextActions::class);
            $grid->model()->orderBy('id','desc');
            $grid->column('id')->sortable();
            $grid->column('notice_cycle');
            $grid->column('notice_obj');
            $grid->column('notice_photo')->image();
            $grid->column('notice_ad');
            $grid->column('status')->switch();
            $grid->column('last_notice_time');
//            $grid->column('create_by');
//            $grid->column('update_by');
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('status')->select(admin_trans('tg-bot-ad.options.status'))->width('180px');
                $filter->equal('notice_cycle')->select(admin_trans('tg-bot-ad.options.notice_cycle'))->width('180px');

            });
            $grid->actions(function (\App\Admin\Actions\TextActions $actions) {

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
        return Show::make($id, new TgBotAd(), function (Show $show) {
            $show->field('id');
            $show->field('notice_cycle')->using(admin_trans('tg-bot-ad.options.notice_cycle'));
            $show->field('notice_obj');
            $show->field('notice_photo');
            $show->field('notice_ad');
            $show->field('status')->using(admin_trans('tg-bot-ad.options.status'));
            $show->field('last_notice_time');
//            $show->field('create_by');
//            $show->field('update_by');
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
        return Form::make(new TgBotAd(), function (Form $form) {
            $form->display('id');
            $form->text('notice_cycle')->default('12:00,14:00,16:00')->help('填写时间，多个用英文逗号隔开，格式：12:00,14:00,16:00');
            $form->text('notice_obj')->help('可多个,英文逗号隔开,可为用户或者群组');
            $form->image('notice_photo')->uniqueName()->autoUpload();
            $form->textarea('notice_ad');
            $form->radio('status')->options(admin_trans('tg-bot-ad.options.status'))->default(1);
            $form->datetime('last_notice_time');
//            $form->text('create_by');
//            $form->text('update_by');
            $form->table('reply_markup', function ($table) {
                $table->text('text','按钮文字')->required();
                $table->text('url','按钮链接')->rules('nullable|url', [
                    'url' => '链接格式错误',
                ]);
                $table->text('callback_data','回调内容')->maxLength(64, '不能超过64个字符');
                $table->text('line','显示行')->type('number')->attribute('min', 1)
                    ->attribute('max', 10)->required();
            })->saving(function ($v) {
                return json_encode($v,256);
            });
            $form->display('tips','内联键盘说明')->value("<b>链接：</b>表示按钮链接，格式:https://t.me/xxx;<br><b>回调内容：</b>表示回调内容,只能是代码中监控的内容，其他内容无效;<br><b>显示行：</b>表示按钮显示在第几行，一行最多5个按钮，最多10行<br><b>！！注意：</b>链接和回调内容只能填一个");

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

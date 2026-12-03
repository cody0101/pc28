<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\Bot\DeleteWebhookAction;
use App\Admin\Actions\Bot\SetWebhookAction;
use App\Admin\Actions\Bot\UpdateBotAction;
use App\Admin\Repositories\TgBot;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Layout\Content;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Widgets\Alert;
use Dcat\Admin\Widgets\Card;

class TgBotController extends AdminController
{
    public function index(Content $content)
    {
        return $content
            ->header('机器人配置')
            ->body(Alert::make("<p><b>步骤:</b></p><p>1.修改机器人token</p><p>2.点击更新</p><p>3.点击Webhook</p>")->warning())
            ->body($this->grid());
    }
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new TgBot(), function (Grid $grid) {
            $grid->setActionClass(\App\Admin\Actions\TextActions::class);
            $grid->model()->orderBy('id','desc');
            $grid->column('id')->sortable();
            $grid->column('bot_token')->setAttributes(['style' => 'word-wrap: word-break;word-break: break-all; ']);
//            $grid->column('bot_admin_username');
            $grid->column('bot_firstname');
            $grid->column('bot_username');
            $grid->column('status')->switch();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('id');

            });
            $grid->disableCreateButton();
            $grid->actions(function (\App\Admin\Actions\TextActions $actions) {
                $actions->disableDelete();
                $actions->disableView();
                $actions->append(new UpdateBotAction());
                $actions->append(new SetWebhookAction());
                $actions->append(new DeleteWebhookAction());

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
        return Show::make($id, new TgBot(), function (Show $show) {
            $show->field('id');
            $show->field('bot_token');
            $show->field('bot_admin_username');
            $show->field('bot_firstname');
            $show->field('bot_username');
            $show->field('comments');
            $show->field('status')->using(['1'=>'正常','2'=>'禁用']);
            $show->field('create_by');
            $show->field('update_by');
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
        return Form::make(new TgBot(), function (Form $form) {
            $form->display('id');
            $form->text('bot_token');
            $form->text('bot_admin_username');
            $form->text('bot_firstname');
            $form->text('bot_username');
            $form->text('comments');
            $form->radio('status')->options(['0' => '禁用', '1' => '正常'])->default('1');
            $form->text('create_by');
            $form->text('update_by');

            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

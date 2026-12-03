<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\Group\SendGroupMsgAction;
use App\Admin\Repositories\TgBotGroup;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;

class TgBotGroupController extends AdminController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new TgBotGroup(['bot']), function (Grid $grid) {
            $grid->setActionClass(\App\Admin\Actions\TextActions::class);
            $grid->model()->orderBy('id','desc');
            $grid->column('id')->sortable();
            $grid->column('bot.bot_username');
            $grid->column('city')->filter();
            $grid->column('group_type')->using(['supergroup'=>'超级群组','group'=>'普通群组','channel'=>'频道'])->label([
                'default' => 'success', // 设置默认颜色，不设置则默认为 default
                'channel' => 'primary', // 设置默认颜色，不设置则默认为 default
            ]);
            $grid->column('tg_groupid');
            $grid->column('tg_groupusername');
            $grid->column('tg_groupnickname');
            $grid->column('cooperation')->switch('', true);
            $grid->column('status')->using(['1'=>'使用中','2'=>'已停用']);
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();
            $grid->tools(new SendGroupMsgAction());
            $grid->filter(function (Grid\Filter $filter) {
                // 更改为 panel 布局
                $filter->panel();
                $filter->equal('city','城市')->width('250px');
                $filter->equal('tg_groupid','TG群组id')->width('250px');
                $filter->equal('tg_groupusername','群组名')->width('250px');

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
        return Show::make($id, new TgBotGroup(), function (Show $show) {
            $show->field('id');
            $show->field('bot_id');
            $show->field('city');
            $show->field('group_type')->using(['supergroup'=>'超级群组','group'=>'普通群组','channel'=>'频道']);
            $show->field('tg_groupid');
            $show->field('tg_groupusername');
            $show->field('tg_groupnickname');
            $show->field('cooperation')->using(['0'=>'否','1'=>'是']);
            $show->field('status')->using(['1'=>'使用中','2'=>'已停用']);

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
        return Form::make(new TgBotGroup(), function (Form $form) {
            $form->display('id');
            $form->select('bot_id','机器人')->options('/api/bot/lists');
            $form->text('city');
            $form->radio('group_type')->options(['supergroup'=>'超级群组','group'=>'普通群组','channel'=>'频道'])->default('supergroup');
            $form->text('tg_groupid')->required();
            $form->text('tg_groupusername');
            $form->text('tg_groupnickname');
            $form->radio('cooperation')->options(['0' => '否', '1' => '是'])->default('1');
            $form->radio('status')->options(['0' => '禁用', '1' => '正常'])->default('1');


            $form->display('created_at');
            $form->display('updated_at');
        });
    }
}

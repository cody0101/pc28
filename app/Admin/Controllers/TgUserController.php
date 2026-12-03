<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\Grid\RechargeAction;
use App\Admin\Actions\Grid\WithdrawAction;
use App\Admin\Actions\SendMsgAction;
use App\Admin\Actions\SetCateAction;
use App\Admin\Metrics\TgUser\RechargeAmount;
use App\Admin\Repositories\TgUser;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Layout\Column;
use Dcat\Admin\Layout\Content;
use Dcat\Admin\Layout\Row;
use Dcat\Admin\Http\Auth\Permission;

use Dcat\Admin\Show;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Widgets\Dropdown;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TgUserController extends AdminController
{
    public function report(Content $content, Request $request)
    {
        $tgId = $request->get('tg_id');
        $username = $request->get('username') ?? '';
        $option = $request->get('option') ?? '';
        $options = [
            '1' => '今日',
            '7' => '最近7天',
            '15' => '最近15天',
            '30' => '最近一个月',
            '180' => '最近半年',
            '365' => '最近一年',
        ];
        $btn = $options[$option] ?? $options[1];
        Admin::style(
            <<<CSS
    .mb10 {
        margin-bottom: 10px;
    }
CSS
        );
        $dropdown = Dropdown::make($options)
            ->button($btn) // 设置按钮
            ->buttonClass('btn btn-white  waves-effect mb10') // 设置按钮样式
            ->map(function ($label, $key) use ($tgId) {
                // 格式化菜单选项
                $url = admin_url('tgusers/report?tg_id=' . $tgId . '&option=' . $key);

                return "<a href='$url'>{$label}</a>";
            });
        return $content
            ->header('个人报表【' . $username . '(' . $tgId . ')】')
            ->description('')
            ->body($dropdown)
            ->body(function ($row) use ($tgId, $option) {

                $row->column(12, function (Column $column) use ($tgId, $option) {
                    $column->row(function (Row $row) use ($tgId, $option) {
                        $row->column(3, new RechargeAmount(['tg_id' => $tgId, 'option' => $option]));
                    });

                });
                $row->column(12, function (Column $column) use ($tgId, $option) {
                    $column->row(function (Row $row) use ($tgId, $option) {

                    });

                });

            });
    }

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new TgUser(), function (Grid $grid) {
            $grid->setActionClass(\App\Admin\Actions\TextActions::class);
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id')->sortable();
            $grid->column('cate');
            $grid->column('username');
            $grid->column('first_name');
            $grid->column('tg_id');
            $grid->column('balance')->sortable();
//            $grid->column('point')->sortable();
            $grid->column('status')->using([0 => '禁用', 1 => '正常']);

            $grid->column('invite_user');
            $grid->column('return_rate','反水比例')->editable();
            $grid->column('to_plat')->switch();
            $grid->column('auto_send')->switch();
            $grid->column('created_at');
            $grid->column('updated_at')->sortable();

            $grid->filter(function (Grid\Filter $filter) {
                // 更改为 panel 布局
                $filter->panel();
                $filter->equal('username', '用户名')->width('250px');
                $filter->equal('first_name', '用户昵称')->width('250px');
                $filter->equal('tg_id', '用户id')->width('250px');
                $filter->equal('to_plat')->radio([0=>'否',1=>'是'])->width('250px');

            });
            $grid->selector(function (Grid\Tools\Selector $selector) {
                $selector->selectOne('cate', '分类', ['分类1'=>'分类1','分类2'=>'分类2','分类3'=>'分类3','分类4'=>'分类4','分类5'=>'分类5','分类6'=>'分类6']);
            });
            // 禁用新增
            $grid->disableCreateButton();
            $grid->tools(new SendMsgAction());
            $grid->tools(new SetCateAction());
            $grid->actions(function (\App\Admin\Actions\TextActions $actions) {
                $actions->disableDelete();
                $actions->append(new RechargeAction());
                $actions->append(new WithdrawAction());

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
        return Show::make($id, new TgUser(), function (Show $show) {
            $show->field('id');
            $show->field('username');
            $show->field('first_name');
            $show->field('tg_id');
            $show->field('balance');
            $show->field('total_nums');
            $show->field('status')->using(['0' => '禁用', '1' => '正常']);
            $show->field('bind_addr');
            $show->field('invite_user');
            $show->field('created_at');
            $show->field('updated_at');
            $show->panel()
                ->tools(function ($tools) {
                    $tools->disableEdit();
                    $tools->disableDelete();
                    // 显示快捷编辑按钮
                });
        });

    }

    public function edit($id, Content $content)
    {
        Permission::check('tguser_edit');
        return $content
            ->translation($this->translation())
            ->title($this->title())
            ->description($this->description()['edit'] ?? trans('admin.edit'))
            ->body($this->form()->edit($id));
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new TgUser(), function (Form $form) {
            $form->display('id');
            $form->text('username')->disable();
            $form->text('first_name');
            $form->text('tg_id')->disable();

            $form->text('balance');
//            $form->text('point');
            $form->radio('status')->options(['0' => '禁用', '1' => '正常'])->default('1');
            $form->radio('to_plat')->options(['0' => '否', '1' => '是'])->default('1');
            $form->radio('auto_send')->options(['0' => '否', '1' => '是'])->default('0');
//            $form->text('bind_addr');
            $form->text('invite_user');
            $form->text('return_rate');
            $form->tools(function (Form\Tools $tools) {
                $tools->disableDelete();
            });
        });
    }
}

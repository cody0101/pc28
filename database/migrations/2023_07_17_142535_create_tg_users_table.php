<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTgUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('tg_users')) {
            return;
        }
        Schema::create('tg_users', function (Blueprint $table) {
            $table->increments('id')->comment('ID');
            $table->string('username', 50)->nullable()->comment('用户名');
            $table->timestamps();
            $table->string('first_name', 200)->nullable()->comment('用户名');
            $table->bigInteger('tg_id')->nullable()->comment('tgId');
            $table->decimal('balance', 10, 2)->default(0)->nullable()->comment('余额');
            $table->tinyInteger('status')->default(1)->nullable()->comment('状态:1=正常;0=离开');
            $table->string('invite_user', 200)->nullable()->comment('邀请人id');
            $table->string('bind_addr')->nullable()->comment('绑定地址');
            $table->integer('point')->default(0)->nullable()->comment('点券');
            $table->tinyInteger('to_plat')->default(1)->nullable()->comment('下注到平台');
            $table->integer('return_rate')->default(0)->nullable()->comment('反水比例');
            $table->string('cate', 20)->nullable()->comment('分类');
            $table->tinyInteger('auto_send')->default(0)->nullable()->comment('自动发包:1=是;0=否');
            $table->index('tg_id', 'tg_id_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tg_users');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('tg_users')) {
            return;
        }

        $this->addColumnIfMissing('bind_addr', function (Blueprint $table) {
            $table->string('bind_addr', 255)->nullable()->comment('绑定地址');
        });
        $this->addColumnIfMissing('point', function (Blueprint $table) {
            $table->integer('point')->default(0)->nullable()->comment('点券');
        });
        $this->addColumnIfMissing('to_plat', function (Blueprint $table) {
            $table->tinyInteger('to_plat')->default(1)->nullable()->comment('下注到平台');
        });
        $this->addColumnIfMissing('return_rate', function (Blueprint $table) {
            $table->integer('return_rate')->default(0)->nullable()->comment('反水比例');
        });
        $this->addColumnIfMissing('cate', function (Blueprint $table) {
            $table->string('cate', 20)->nullable()->comment('分类');
        });
        $this->addColumnIfMissing('auto_send', function (Blueprint $table) {
            $after = Schema::hasColumn('tg_users', 'cate') ? 'cate' : 'status';
            $table->tinyInteger('auto_send')->default(0)->nullable()->comment('自动发包:1=是;0=否')->after($after);
        });
    }

    public function down()
    {
        if (!Schema::hasTable('tg_users') || !Schema::hasColumn('tg_users', 'auto_send')) {
            return;
        }
        Schema::table('tg_users', function (Blueprint $table) {
            $table->dropColumn('auto_send');
        });
    }

    private function addColumnIfMissing(string $column, callable $definition): void
    {
        if (Schema::hasColumn('tg_users', $column)) {
            return;
        }
        Schema::table('tg_users', $definition);
    }
};

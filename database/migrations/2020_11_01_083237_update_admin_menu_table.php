<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAdminMenuTable extends Migration
{
    public function getConnection()
    {
        return $this->config('database.connection') ?: config('database.default');
    }

    public function config($key)
    {
        return config('admin.'.$key);
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $table = $this->config('database.menu_table');
        $schema = Schema::connection($this->getConnection());
        if (!$schema->hasTable($table)) {
            return;
        }
        if (!$schema->hasColumn($table, 'show')) {
            $schema->table($table, function (Blueprint $blueprint) {
                $blueprint->tinyInteger('show')->default(1)->after('uri');
            });
        }
        if (!$schema->hasColumn($table, 'extension')) {
            $schema->table($table, function (Blueprint $blueprint) {
                $blueprint->string('extension', 50)->default('')->after('uri');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $table = $this->config('database.menu_table');
        $schema = Schema::connection($this->getConnection());
        if (!$schema->hasTable($table)) {
            return;
        }
        $columns = [];
        if ($schema->hasColumn($table, 'show')) {
            $columns[] = 'show';
        }
        if ($schema->hasColumn($table, 'extension')) {
            $columns[] = 'extension';
        }
        if ($columns) {
            $schema->table($table, function (Blueprint $blueprint) use ($columns) {
                $blueprint->dropColumn($columns);
            });
        }
    }
}

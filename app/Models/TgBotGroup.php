<?php

namespace App\Models;

use Dcat\Admin\Traits\HasDateTimeFormatter;

use Illuminate\Database\Eloquent\Model;

class TgBotGroup extends Model
{
	use HasDateTimeFormatter;
    protected $table = 'tg_bot_group';
    protected $fillable = [
        'group_type',
        'tg_groupid',
        'tg_groupusername',
        'tg_groupnickname',
        'status',
        'first_time',
        'last_time',
        'stop_time',
        'is_admin',
    ];

}

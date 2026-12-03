<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class JoinGroups extends Model
{
    use  DateTrait;

    protected $table = 'join_groups';
    protected $fillable = [
        'group_title',
        'group_id',
        'group_username',
        'user_count',
        'description',
        'status',
        'sq_sort',
        'group_status',
    ];


}

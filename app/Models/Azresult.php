<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class Azresult extends Model
{
    use  DateTrait;
    protected $table = 'azresult';
    protected $fillable = [
        'period',
        'result',
        'start_time',
        'end_time',
        'draw_time',
        'is_open',
        'is_closed',
        'is_settled',
        'is_notify_30',
        'sum_num',
    ];
}

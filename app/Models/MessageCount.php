<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class MessageCount extends Model
{
    use  DateTrait;
    protected $table = 'message_count';
    protected $fillable = [
        'count',
        'tg_id',
        'group_id',
    ];
    public function user()
    {
        return $this->hasOne(TgUser::class,'tg_id','tg_id');
    }
}

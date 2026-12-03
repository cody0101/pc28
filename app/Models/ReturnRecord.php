<?php

namespace App\Models;

use App\Traits\DateTrait;

use Illuminate\Database\Eloquent\Model;

class ReturnRecord extends Model
{
    use  DateTrait;
    protected $table = 'return_record';
    protected $fillable = [
        'bet_amount',
        'return_amount',
        'tg_id',
        'group_id',
        'remark',
    ];
    public function user()
    {
        return $this->hasOne(TgUser::class,'tg_id','tg_id');
    }

}




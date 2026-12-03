<?php

namespace App\Models;

use App\Traits\DateTrait;

use Illuminate\Database\Eloquent\Model;

class TgUser extends Model
{
    use  DateTrait;
    protected $table = 'tg_users';
    protected $fillable = [
        'username',
        'first_name',
        'tg_id',
        'balance',
        'status',
        'invite_user',
        'bind_addr',
        'point',
        'to_plat',
        'return_rate',
        'cate',
        'auto_send',
    ];
    public function invite()
    {
        return $this->hasOne(TgUser::class,'tg_id','invite_user');
    }
}




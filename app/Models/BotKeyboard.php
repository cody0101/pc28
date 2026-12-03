<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class BotKeyboard extends Model
{
    use  DateTrait;
    protected $table = 'bot_keyboard';
    protected $fillable = [
        'keyboard_type',
        'keyboard_name',
        'inline_type',
        'keyboard_value',
        'status',
        'seq_sn',
        'scene',
        'en_keyboard_name',
    ];
    public function adminuser()
    {
        return $this->hasOne(AdminUser::class,'id','admin_id');
    }
}

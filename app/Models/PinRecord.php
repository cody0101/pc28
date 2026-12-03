<?php

namespace App\Models;

use App\Traits\DateTrait;

use Illuminate\Database\Eloquent\Model;

class PinRecord extends Model
{
    use  DateTrait;
    protected $table = 'pin_record';
    protected $fillable = [
        'ad_id',
        'chat_id',
        'message_id',

    ];
}




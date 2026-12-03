<?php

namespace App\Models;

use App\Traits\DateTrait;

use Illuminate\Database\Eloquent\Model;

class PinAd extends Model
{
    use  DateTrait;
    protected $table = 'pin_ad';
    protected $fillable = [
        'tg_id',
        'content',
        'link',

    ];
}




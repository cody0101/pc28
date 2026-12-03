<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class BetFormat extends Model
{
    use  DateTrait;
    protected $table = 'bet_formats';
    protected $fillable = [
      'format',
      'bet_type',
      'example',

    ];

}

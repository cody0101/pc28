<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class Forecast extends Model
{
    use  DateTrait;
    protected $table = 'forecast';
    protected $fillable = [
      'period',
      'data',
      'message_id',
    ];
}

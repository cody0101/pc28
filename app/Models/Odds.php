<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class Odds extends Model
{
    use  DateTrait;
    protected $table = 'odds';
    protected $fillable = [
      'bet_type',
      'value',
      'max_amount',
      'description',
      'category',
      'position',

    ];
}

<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class Azbet extends Model
{
    use  DateTrait;
    protected $table = 'azbet';
    protected $fillable = [
      'tg_id',
      'username',
      'amount',
      'content',
      'period',
      'prize',
      'isreturn',
      'amountreturn',
      'first_name',
      'odds',
      'bet_type',
      'win',
      'status',
      'result_id',
      'chat_type',
    ];


    public function user()
    {
        return $this->hasOne(TgUser::class,'tg_id','tg_id');
    }
    public function oddsConfig()
    {
        return $this->hasOne(Odds::class,'bet_type','bet_type');
    }
}

<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use  DateTrait;
    protected $table = 'orders';
    protected $fillable = [
        'tg_id',
        'username',
        'amount',
        'status',
        'first_name',
        'numbers',
        'nums',
        'category_id',
        'country_id',
    ];



}

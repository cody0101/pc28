<?php

namespace App\Models;

use Dcat\Admin\Traits\HasDateTimeFormatter;

use Illuminate\Database\Eloquent\Model;

class MessageRecord extends Model
{
	use HasDateTimeFormatter;
    protected $table = 'message_record';
    protected $fillable = [
        'message_id',
        'chat_id',
        'content',
        'delete_time',
    ];


}

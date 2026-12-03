<?php

namespace App\Models;

use Dcat\Admin\Traits\HasDateTimeFormatter;

use Illuminate\Database\Eloquent\Model;

class WelcomeAd extends Model
{
	use HasDateTimeFormatter;
    protected $table = 'welcome_ad';
    
}

<?php

namespace App\Services;

use App\Models\Config;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

class ConfigService
{

    public function __construct()
    {

    }

    public static function getConfigValue($name,$cacheTime = 10,$lang='zh_CN'){
        $value = Redis::get('config_'.$name);
        if(!$value){
            $info =  Config::query()->where('name', $name)->first();
            if(!$info){
                if(config('tgbot.'.$name) >0){
                    return config('tgbot.'.$name);
                }
                return '';
            }else{
                $value = $info['value'];
                if($lang=='en'){
                    $value = $info['en_value'];
                }

                Redis::setex('config_'.$name,$cacheTime,$value);
                return $value;
            }

        }else{
            return $value;
        }

    }
}

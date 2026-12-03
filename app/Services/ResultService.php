<?php

namespace App\Services;

use App\Models\Config;
use App\Models\Jndresult;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

class ResultService
{


    public static function addResult($period,$result_time)
    {
        $insert = [
            'period'=>$period,
            'kj_time'=>$result_time,
        ];
        Jndresult::query()->create($insert);

    }

    public static function updateResult($result)
    {
        $info = Jndresult::query()->where('period',$result['period'])->first();
        if($info){
            $info->xingtai_color = $result['xingtai_color'];
            $info->xingtai = $result['xingtai'];
            $info->sum = $result['sum'];
            $info->daxiao = $result['daxiao'];
            $info->danshuang = $result['danshuang'];
            $info->dxds = $result['dxds'];
            $info->result = json_encode($result['result']);

            return $info->save();
        }
        return false;


    }
}

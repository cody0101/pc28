<?php

namespace App\Admin\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TgBot;
use App\Models\TgBotGroup;

class TgBotGroupController extends Controller
{
    public function lists(){
        $list = TgBotGroup::query()->select(['tg_groupid as id','tg_groupnickname as text'])->get();
        return response()->json($list);
    }
}

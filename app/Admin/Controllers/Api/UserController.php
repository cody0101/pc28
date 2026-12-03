<?php

namespace App\Admin\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TgUser;

class UserController extends Controller
{
    public function lists(){
        $list = TgUser::query()->select(['tg_id as id','username as text'])->where('status',1)->get();
        return response()->json($list);
    }
}

<?php

return [
    'recharge_addr' => env('RECHARGE_ADDR', ''),//收款trc20钱包地址
    'tron_key' => env('TRON_KEY', ''),//接口api key；申请地址：https://tronscan.org/#/myaccount/apiKeys/
    'valid_time' => env('VALID_TIME', 1800),//充值有效时间（秒）
    'admin_id' => env('ADMIN_ID', ''),//管理员id
];

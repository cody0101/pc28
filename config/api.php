<?php

return [

    /*
    |--------------------------------------------------------------------------
    | 第三方接口地址
    |--------------------------------------------------------------------------
    |
    | 所有外部接口统一从 .env 读取，换域名/换源只改环境变量，
    | 不要再在业务代码里写死 URL。
    |
    */

    // PC28 开奖接口
    'pc28_url' => env('API_PC28_URL', 'https://pc28.help/api/kj.json?nbr=1'),

    // 第三方下单接口域名（ApiService::doBet）
    'bet_host' => env('API_BET_HOST', ''),

    // BTC / LTC 链上查询
    'btc_chain_url' => env('API_BTC_CHAIN_URL', 'https://chain.api.btc.com'),
    'ltc_chain_url' => env('API_LTC_CHAIN_URL', 'https://ltc-chain.api.btc.com'),

    // TRON 链上查询
    'tronscan_url' => env('API_TRONSCAN_URL', 'https://apilist.tronscan.org'),

    // 天气、汇率
    'k780_url' => env('API_K780_URL', 'https://sapi.k780.com/'),
    'exchange_rate_url' => env('API_EXCHANGE_RATE_URL', 'https://api.exchangerate-api.com/v4/latest/USD'),

    // Telegram Bot API
    'telegram_url' => env('BASE_BOT_URL', 'https://api.telegram.org'),

];

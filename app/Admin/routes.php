<?php

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Dcat\Admin\Admin;

Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
], function (Router $router) {
    $router->prefix('api')->group(function ($router) {
        $router->get('user/lists', 'Api\UserController@lists');
        $router->get('bot/lists', 'Api\TgBotController@lists');
    });
    $router->get('/dashboard', 'HomeController@index');
    $router->get('auth/captcha', 'AuthController@captcha');
    $router->get('auth/login', 'AuthController@getLogin');
    $router->post('auth/login', 'AuthController@postLogin');
    $router->resource('users', 'UserController');


    $router->resource('tgusers', 'TgUserController');
    $router->resource('configs', 'ConfigController');
    $router->resource('inviterecord', 'InviteRecordController');
    $router->resource('rechargerecord', 'RechargeRecordController');
    $router->resource('withdrawrecord', 'WithdrawRecordController');
    $router->resource('botkeyboard', 'BotKeyboardController');
    $router->resource('order', 'OrderController');
    $router->resource('tgbot', 'TgBotController');
    $router->resource('tgbotgroup', 'TgBotGroupController');
    $router->resource('tgbotad', 'TgBotAdController');
    $router->resource('tgbotkeyreply', 'TgBotKeyreplyController');
    $router->resource('welcomead', 'WelcomeAdController');
    $router->resource('pinad', 'PinAdController');
    $router->resource('joingroups', 'JoinGroupController');
    $router->resource('azbet', 'AzbetController');
    $router->resource('azresult', 'AzresultController');
    $router->resource('odd', 'OddController');
    $router->resource('platform', 'PlatformController');




});

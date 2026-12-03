<?php
return [
    'labels' => [
        'TgBotAd' => '广告列表',
        'tg-bot-ad' => '广告列表',
    ],
    'fields' => [
        'bot_id' => '机器人ID',
        'notice_cycle' => '通知周期',
        'notice_obj' => '通知对象',
        'notice_photo' => '广告图片',
        'notice_ad' => '广告内容',
        'status' => '状态',
        'last_notice_time' => '上次通知时间',
        'create_by' => '创建人',
        'update_by' => '修改人',
        'reply_markup' => '内联键盘',
    ],
    'options' => [
        'status' => [
            0 => '关闭',
            1 => '开启',
        ],
        //1每分钟,2每10分钟,3每30分钟,4每小时,5每天
        'notice_cycle'=>[
            1=>'1分钟',
            2=>'10分钟',
            3=>'30分钟',
            4=>'每小时',
            5=>'每天',
        ]
    ],
];

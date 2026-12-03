<?php
return [
    'labels' => [
        'TgBotKeyreply' => '关键字回复',
        'tg-bot-keyreply' => '关键字回复',
    ],
    'fields' => [
        'bot_id' => '机器人ID',
        'key_type' => '关键字类型',
        'monitor_word' => '关键字',
        'reply_photo' => '回复图片',
        'reply_content' => '回复内容',
        'opt_type' => '操作指令',
        'status' => '状态',
        'del_time' => '消息删除时间(秒)',
        'create_by' => '创建人',
        'update_by' => '修改人',
        'reply_markup' => '内联键盘',
    ],
    'options' => [
        'key_type'=>[
            '1'=>'消息内容',
            '2'=>'入群通知',
        ],
        'status'=>[
            '1'=>'启动',
            '0'=>'禁用',
        ],
        'opt_type'=>[
            "1" => "回复消息(通用)",
            "2" => "回复ID",
        ]
    ],
];

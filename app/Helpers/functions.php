<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\InlineKeyboardMarkup;
use SergiX44\Nutgram\Telegram\Types\Keyboard\KeyboardButton;
use SergiX44\Nutgram\Telegram\Types\Keyboard\ReplyKeyboardMarkup;


function pp($arr)
{
    echo '<pre>';
    print_r($arr);
    echo '</pre>';
    exit;
}


if (!function_exists('user_admin_config')) {
    function user_admin_config($key = null, $value = null)
    {
        $session = session();

        if (!$config = $session->get('admin.config')) {
            $config = config('admin');

            $config['lang'] = config('app.locale');
        }

        if (is_array($key)) {
            // 保存
            foreach ($key as $k => $v) {
                Arr::set($config, $k, $v);
            }

            $session->put('admin.config', $config);

            return;
        }

        if ($key === null) {
            return $config;
        }

        return Arr::get($config, $key, $value);
    }
}
function get_keyboard($scene, $keyboard_type = 2, $InlineKeyboardMarkup = null, $lang = 'zh_CN')
{
    $list = \App\Models\BotKeyboard::query()->where('scene', $scene)->where('keyboard_type', $keyboard_type)->where('status', 1)->orderBy('seq_sn', 'desc')->get();
    if ($keyboard_type == 1) {
        $markUps = ReplyKeyboardMarkup::make(resize_keyboard: true);//键盘
    } else {
        $markUps = InlineKeyboardMarkup::make();//内联键盘
    }
    if ($InlineKeyboardMarkup) {
        $markUps = $InlineKeyboardMarkup;
    }
    if (!$list->isEmpty()) {
        $newArr = [];
        foreach ($list->toArray() as $item) {
            $newArr[$item['line']][] = $item;
        }
        ksort($newArr);
        foreach ($newArr as $line) {
            $buttons = [];
            foreach ($line as $row) {
                if ($keyboard_type == 2) {
                    if ($row['inline_type'] == 1) {
                        $buttons[] = InlineKeyboardButton::make($row['keyboard_name'], $row['keyboard_value']);
                    } else if ($row['inline_type'] == 2) {
                        $buttons[] = InlineKeyboardButton::make($row['keyboard_name'], null, null, $row['keyboard_value']);
                    }
                } else {
                    $buttons[] = KeyboardButton::make($row['keyboard_name']);
                }
            }
            $markUps->addRow(...$buttons);
        }
    } else {
        return null;
    }
    return $markUps;
}

function amount_count($amount)
{
    $amount = number_format($amount, 2, '.', '');
    $number = str_replace('.', '', $amount);
    return strlen($number);
}


function format_name($str, $maxLen = 8)
{
    if (strlen($str) > $maxLen) {
        $str = mb_substr($str, 0, $maxLen - 3) . '..';
    }
    return $str;
}


function add_log($msg, $type = '日志', $filename = 'local_log')
{
    $handler = new \Monolog\Handler\RotatingFileHandler(storage_path('logs/' . $filename . '.log'));
    $handler->setFormatter(new \App\Logging\LogJsonFormatter());
    (new \Monolog\Logger($type))
        ->pushHandler($handler)
        ->info($msg);
}

function common_reply_markup($chatId, $InlineKeyboardMarkup = null)
{
    $key = 'group_' . $chatId;
    $groupInfo = Redis::get($key);
    if (!$groupInfo) {
        $groupInfo = AuthGroup::query()->where('status', 1)->where('group_id', $chatId)->first();
        if ($groupInfo) {
            $groupInfo = $groupInfo->toArray();
        } else {
            return [];
        }
        Redis::setex($key, 60, serialize($groupInfo));
    } else {
        $groupInfo = unserialize($groupInfo);
    }

    if ($InlineKeyboardMarkup) {
        $markUps = $InlineKeyboardMarkup->addRow(
            InlineKeyboardButton::make(trans('telegram.btn_service'), url: $groupInfo['service_url']),
            InlineKeyboardButton::make(trans('telegram.btn_recharge'), url: $groupInfo['recharge_url']),
            InlineKeyboardButton::make(trans('telegram.btn_rule'), url: $groupInfo['channel_url']),
            InlineKeyboardButton::make(trans('telegram.btn_balance'), callback_data: 'balance'),
        )->addRow(
            InlineKeyboardButton::make(trans('telegram.btn_invitelink'), callback_data: "invitelink"),
            InlineKeyboardButton::make(trans('telegram.btn_promotion'), callback_data: 'share_data'),
        )->addRow(
            InlineKeyboardButton::make(trans('telegram.btn_report'), callback_data: "today_data"),
            InlineKeyboardButton::make(trans('telegram.yesterday_report'), callback_data: 'yesterday_data'),
            InlineKeyboardButton::make(trans('telegram.team_report'), callback_data: 'team_report'),
        );
    } else {
        $markUps = InlineKeyboardMarkup::make()->addRow(
            InlineKeyboardButton::make(trans('telegram.btn_service'), url: $groupInfo['service_url']),
            InlineKeyboardButton::make(trans('telegram.btn_recharge'), url: $groupInfo['recharge_url']),
            InlineKeyboardButton::make(trans('telegram.btn_rule'), url: $groupInfo['channel_url']),
            InlineKeyboardButton::make(trans('telegram.btn_balance'), callback_data: 'balance'),
        )->addRow(
            InlineKeyboardButton::make(trans('telegram.btn_invitelink'), callback_data: "invitelink"),
            InlineKeyboardButton::make(trans('telegram.btn_promotion'), callback_data: 'share_data'),
        )->addRow(
            InlineKeyboardButton::make(trans('telegram.btn_report'), callback_data: "today_data"),
            InlineKeyboardButton::make(trans('telegram.yesterday_report'), callback_data: 'yesterday_data'),
            InlineKeyboardButton::make(trans('telegram.team_report'), callback_data: 'team_report'),
        );
    }
    $common_reply_markup = config('reply_markup.common_reply_markup');
    if ($common_reply_markup) {
        foreach ($common_reply_markup as $line) {
            $buttons = [];
            foreach ($line as $row) {
                $buttons[] = InlineKeyboardButton::make($row['text'], $row['url'], null, $row['callback_data']);
            }
            $markUps->addRow(...$buttons);
        }
    }


    return $markUps;


}

function del_lucklist($luckyId)
{
    $luckyKey = 'lucky_' . $luckyId;
    Redis::del($luckyKey);
    $historyListKey = 'history_list_' . $luckyId;
    Redis::del($historyListKey);

}

function get_photo($groupId)
{
    $key = 'photo_' . $groupId;
    $photoId = Redis::get($key);
    if (!$photoId) {
        $groupInfo = AuthGroup::query()->where('status', 1)->where('group_id', $groupId)->first();
        $photoId = $groupInfo['photo_id'];
        Redis::setex($key, 60, $photoId);
    }

    return $photoId;
}

function money_log($groupId, $tgId, $amount, $type, $remark = '', $lucky_id = null)
{
    if ($amount == 0) {
        return false;
    }
    $balance = \App\Models\TgUser::query()->where('tg_id', $tgId)->value('balance');
    $insert = [
        'amount' => $amount,
        'tg_id' => $tgId,
        'group_id' => $groupId,
        'type' => $type,
        'remark' => $remark,
        'lucky_id' => $lucky_id,
        'balance' => $balance,
    ];
    return \App\Models\MoneyLog::query()->create($insert);
}

function validateTRC20Address($address)
{
    if (preg_match('/^T[1-9a-km-zA-HJ-NP-Z]{33}$/', $address)) {
        return true;
    }
    return false;
}

function format_no($date)
{
    return date('YmdHis', strtotime($date));
}

function parse_inline_keyboard($keyboardList, $markUps = null)
{
    $s = 0;
    $keyboard = [];
    foreach ($keyboardList as $v) {
        $keyboardone['text'] = $v['text'];
        //url
        if (!empty($v['url'])) {
            $keyboardone['url'] = $v['url'];
            //回调
        } elseif (!empty($v['callback_data'])) {
            $keyboardone['callback_data'] = $v['callback_data'];
        }

        $keyboard[$v['line']][] = $keyboardone;
        $keyboardone = [];
    }
    if (!$markUps) {
        $markUps = InlineKeyboardMarkup::make();
    }

    foreach ($keyboard as $line) {
        $buttons = [];
        foreach ($line as $row) {
            $buttons[] = InlineKeyboardButton::make($row['text'], $row['url'] ?? null, null, $row['callback_data'] ?? null);
        }
        $markUps->addRow(...$buttons);
    }
    return $markUps;
}


function nowapiRequest($postData, &$errMsg = '')
{
    $apiUrl = (string) config('api.k780_url');
    $useContext = stream_context_create(array(
        'http' => array(
            'method' => 'POST',
            'header' => 'Content-type:application/x-www-form-urlencoded',
            'content' => http_build_query($postData)
        )
    ));
    if (!$resData = file_get_contents($apiUrl, false, $useContext)) {
        $errMsg = 'ERR_CONNECT';
        return false;
    }
    if (!$arrData = json_decode($resData, true)) {
        $errMsg = 'ERR_DECODE';
        return false;
    }
    if ($arrData['success'] != 1) {
        $errMsg = $arrData['msgid'] . ' ' . $arrData['msg'];
        return false;
    }
    return $arrData['result'];
}

function get_all_rate()
{
    $cache = Redis::get('all_rate');
    if (!$cache) {
        $res = file_get_contents((string) config('api.exchange_rate_url'));
        $arr = json_decode($res, true);
        $rates = $arr['rates'];
        foreach ($rates as $key => $rate) {
            if ($key == 'CNY') {
                $data['USD_CNY'] = number_format($rate, 2, '.', '');
            }
            if ($key == 'TWD') {
                $data['USD_TWD'] = number_format($rate, 2, '.', '');
            }
            if ($key == 'JPY') {
                $data['USD_JPY'] = number_format($rate, 2, '.', '');
            }
            if ($key == 'MYR') {
                $data['USD_MYR'] = number_format($rate, 2, '.', '');
            }
            if ($key == 'AED') {
                $data['USD_AED'] = number_format($rate, 2, '.', '');
            }
            if ($key == 'SGD') {
                $data['USD_SGD'] = number_format($rate, 2, '.', '');
            }
        }
        Redis::setex('all_rate', 3600, json_encode($data));
    } else {
        $data = json_decode($cache, true);
    }
    return $data;
}
//function get_all_rate(){
//    $cache = Redis::get('all_rate');
//    if(!$cache){
//        $USD_CNY = get_rate('USD','CNY');
//        $data['USD_CNY'] = number_format($USD_CNY['rate'], 2, '.', '');
//
//        $USD_TWD = get_rate('USD','TWD');
//        $data['USD_TWD'] = number_format($USD_TWD['rate'], 2, '.', '');
//
//        $USD_JPY = get_rate('USD','JPY');
//        $data['USD_JPY'] = number_format($USD_JPY['rate'], 2, '.', '');
//
//        $USD_MYR = get_rate('USD','MYR');
//        $data['USD_MYR'] = number_format($USD_MYR['rate'], 2, '.', '');
//
//        $USD_AED = get_rate('USD','AED');
//        $data['USD_AED'] = number_format($USD_AED['rate'], 2, '.', '');
//
//        $USD_SGD = get_rate('USD','SGD');
//        $data['USD_SGD'] = number_format($USD_SGD['rate'], 2, '.', '');
//        Redis::setex('all_rate',3600,json_encode($data));
//    }else{
//        $data = json_decode($cache,true);
//    }
//
//
//    return $data;
//}
//function get_rate($from,$to){
//    $app_id = '75861';
//    $app_secret = '51f9449adf5d753cd70149656fdc4767';
//    $postData['app'] = 'finance.rate';
//    $postData['scur'] = $from;
//    $postData['tcur'] = $to;
//    $postData['appkey'] = $app_id;//替换成自己的appkey
//    $postData['sign'] = $app_secret;//替换成自己的sign
//    $postData['format'] = 'json';
////        $res = curl_post_https($this->url,$postData);
////        return json_decode($res,true);
//
//
//    $result = nowapiRequest($postData,$errMsg);
//    return $result;
//}
function isValidTrc20Address($address) {
    // TRC20 地址的长度应该是 34 个字符，并且以 "T" 开头
    if (strlen($address) !== 34 || $address[0] !== 'T') {
        return false;
    }

    // Base58 字符集
    $base58Chars = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';

    // 验证地址是否只包含 Base58 字符
    for ($i = 0; $i < strlen($address); $i++) {
        if (strpos($base58Chars, $address[$i]) === false) {
            return false;
        }
    }

    return true;
}
/**
 * 高精度计算相除
 * @param $price [金额]
 * @param $number [多少个0]
 */
function calculationExcept($price,$number){
    $multiple = 1;          //倍数
    if($number > 0){
        for ($i=0; $i < $number; $i++) {
            $multiple = $multiple.'0';
        }
        $multiple = (int)$multiple;
    }
    $data = bcdiv($price,$multiple,$number);

    if(strpos(floatval($data),'-') == false){
        // 精度未失效
        $data = floatval($data);
    }else{
        // 精度失效
        $data = rtrim(rtrim($data, '0'), '.');
    }

    return $data;
}
//变量替换
function replace_variables($template, $variables)
{
    foreach ($variables as $key => $value) {
        $template = str_replace('{'.$key.'}', $value, $template);
    }
    return $template;
}

function send_msg(Nutgram $bot, $msg, $opt = [], $delTime = 0)
{
    try {
        if(empty($opt['chat_id'])){
            $chatId = $bot->chatId();
        }else{
            $chatId = $opt['chat_id'];
        }


        $reply_markup = null;
        if(!empty($opt['reply_markup'])){
            $reply_markup = $opt['reply_markup'];
        }

        $reply_to_message_id = null;
        if(!empty($opt['reply_to_message_id'])){
            $reply_to_message_id = $opt['reply_to_message_id'];
        }
        $disable_web_page_preview = null;
        if(!empty($opt['disable_web_page_preview'])){
            $disable_web_page_preview = $opt['disable_web_page_preview'];
        }

        $response = $bot->sendMessage(text: $msg, chat_id: $chatId, parse_mode: ParseMode::HTML, disable_web_page_preview: $disable_web_page_preview, reply_to_message_id: $reply_to_message_id, reply_markup: $reply_markup);
        return $response;
    } catch (\Exception $e) {
        Log::error('send_msg===>  ' . $e);
        return false;
    }
}
function send_photo(Nutgram $bot, $photo, $opt = [], $delTime = 0)
{
    try {
        if(empty($opt['chat_id'])){
            $chatId = $bot->chatId();
        }else{
            $chatId = $opt['chat_id'];
        }
        $reply_markup = null;
        if(!empty($opt['reply_markup'])){
            $reply_markup = $opt['reply_markup'];
        }
        $caption = null;
        if(!empty($opt['caption'])){
            $caption = $opt['caption'];
        }
        //$photo = InputFile::make(fopen(public_path('uploads') . '/' . $replyphoto, 'r+'));
        $response = $bot->sendPhoto($photo, chat_id: $chatId, caption: $caption, parse_mode: ParseMode::HTML, reply_markup: $reply_markup);
        return $response;
    } catch (\Exception $e) {
        Log::error('send_msg===>  ' . $e);
        return false;
    }
}

function send_video(Nutgram $bot, $video, $opt = [], $delTime = 0)
{
    try {
        if(empty($opt['chat_id'])){
            $chatId = $bot->chatId();
        }else{
            $chatId = $opt['chat_id'];
        }
        $reply_markup = null;
        if(!empty($opt['reply_markup'])){
            $reply_markup = $opt['reply_markup'];
        }
        $caption = null;
        if(!empty($opt['caption'])){
            $caption = $opt['caption'];
        }
        //$video = InputFile::make(fopen(public_path('uploads') . '/' . $replyphoto, 'r+'));
        $response = $bot->sendVideo($video, chat_id: $chatId, caption: $caption, parse_mode: ParseMode::HTML, reply_markup: $reply_markup);
        return $response;
    } catch (\Exception $e) {
        Log::error('send_video===>  ' . $e);
        return false;
    }
}

function edit_msg(Nutgram $bot, $msg,$opt = [], $delTime = 0)
{
    try {
        if(empty($opt['chat_id'])){
            $chatId = $bot->chatId();
        }else{
            $chatId = $opt['chat_id'];
        }
        $reply_markup = null;
        if(!empty($opt['reply_markup'])){
            $reply_markup = $opt['reply_markup'];
        }
        if(!empty($opt['message_id'])){
            $messageId = $opt['message_id'];
        }else{
            $messageId = $bot->messageId();
        }

        $disable_web_page_preview = null;
        if(!empty($opt['disable_web_page_preview'])){
            $disable_web_page_preview = $opt['disable_web_page_preview'];
        }

        $response = $bot->editMessageText(text: $msg, chat_id: $chatId, message_id: $messageId, parse_mode: ParseMode::HTML, disable_web_page_preview: $disable_web_page_preview, reply_markup: $reply_markup);
        return $response;
    } catch (\Exception $e) {
        Log::error('edit_msg===>  ' . $e);
        return false;
    }
}

function send_animation(Nutgram $bot, $animation, $opt = [], $delTime = 0)
{
    try {
        if(empty($opt['chat_id'])){
            $chatId = $bot->chatId();
        }else{
            $chatId = $opt['chat_id'];
        }
        $reply_markup = null;
        if(!empty($opt['reply_markup'])){
            $reply_markup = $opt['reply_markup'];
        }
        $caption = null;
        if(!empty($opt['caption'])){
            $caption = $opt['caption'];
        }
        //$video = InputFile::make(fopen(public_path('uploads') . '/' . $replyphoto, 'r+'));
        $response = $bot->sendAnimation($animation, chat_id: $chatId, caption: $caption, parse_mode: ParseMode::HTML, reply_markup: $reply_markup);
        return $response;
    } catch (\Exception $e) {
        Log::error('send_animation===>  ' . $e);
        return false;
    }
}


// 用户请求频率限制处理函数
function handleRateLimit($chatId, $userId, $requestLimit=3, $timeInterval=10)
{
    // 设置请求频率限制阈值和时间间隔（示例值）
//    $requestLimit = 3; // 每分钟最多请求次数
//    $timeInterval = 10; // 时间间隔，单位：秒
    // 生成用户请求频率的缓存键
    $cacheKey = "rate_limit:$chatId:$userId";

    // 获取上次请求时间和请求次数
    $lastRequestTime = cache($cacheKey.'_time');
    $requestCount = cache($cacheKey.'_count', 0);

    // 检查时间间隔是否已过，重置请求次数
    if ($lastRequestTime && (time() - $lastRequestTime) > $timeInterval) {
        $requestCount = 0;
    }

    // 增加请求次数
    $requestCount++;

    // 更新请求时间和请求次数
    cache([$cacheKey.'_time' => time()], now()->addSeconds($timeInterval));
    cache([$cacheKey.'_count' => $requestCount], now()->addSeconds($timeInterval));

    // 检查请求次数是否超过限制
    if ($requestCount > $requestLimit) {
        // 超过限制，返回 false 表示拒绝处理请求
        return false;
    }

    // 请求未超过限制，返回 true 表示允许处理请求
    return true;
}
function parseBetType(string $input): string
{
    $mapping = [
        '总和大' => 'total_big',
        '总和小' => 'total_small',
        '总和单' => 'total_single',
        '总和双' => 'total_double',
        '龙' => 'dragon',
        '虎' => 'tiger',
        '和' => 'draw',
        '豹子' => 'leopard',
        '顺子' => 'straight',
        '对子' => 'pair',
        // 添加更多映射...
    ];

    return $mapping[$input] ?? $input;
}

//function recognize_captcha($imagePath) {
//    // 创建 Tesseract OCR 实例
//    $ocr = new \thiagoalessio\TesseractOCR\TesseractOCR($imagePath);
//
//    // 设置 OCR 语言（如需要，可根据具体情况修改）
//    $ocr->lang('eng');
//
//    // 执行识别并获取结果
//    $text = $ocr->run();
//
//    // 返回识别到的文本
//    return $text;
//}
function recognize_captcha($imagePath) {
    $response = \Godruoyi\LaravelOCR\OCR::baidu()->generalBasic($imagePath);
    $rsArr = $response->toArray();
    $text = '';
    if(!empty($rsArr['words_result']) && !empty($rsArr['words_result'][0]['words'])){
        $text = $rsArr['words_result'][0]['words'];
    }

    // 返回识别到的文本
    return $text;
}
//
//function recognize_captcha($img) {
//    $host = "https://gjbsb.market.alicloudapi.com";
//    $path = "/ocrservice/advanced";
//    $method = "POST";
//    $appcode = "54ac8d6dc25c41e5b665fa5c3d53a840";
//    $headers = array();
//    array_push($headers, "Authorization:APPCODE " . $appcode);
//    //根据API的要求，定义相对应的Content-Type
//    array_push($headers, "Content-Type".":"."application/json; charset=UTF-8");
//    $querys = "";
//    $bodys = "{\"img\":\"{$img}\",\"url\":\"\",\"prob\":false,\"charInfo\":false,\"rotate\":false,\"table\":false}";
//    $url = $host . $path;
//
//    $curl = curl_init();
//    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
//    curl_setopt($curl, CURLOPT_URL, $url);
//    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
//    curl_setopt($curl, CURLOPT_FAILONERROR, false);
//    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
//    curl_setopt($curl, CURLOPT_HEADER, false);
//    if (1 == strpos("$".$host, "https://"))
//    {
//        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
//        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
//    }
//    curl_setopt($curl, CURLOPT_POSTFIELDS, $bodys);
//    $res = curl_exec($curl);
//    $resArr = json_decode($res,true);
//    if(!empty($resArr['error_code']) && $resArr['error_code']>0){
//        return '';
//    }
//    // 返回识别到的文本
//    return $resArr['content'];
//}
function get_num_icon($num){
    $arr = [
        '0' => "0️⃣",
        '1' => "1️⃣",
        '2' => "2️⃣",
        '3' => "3️⃣",
        '4' => "4️⃣",
        '5' => "5️⃣",
        '6' => "6️⃣",
        '7' => "7️⃣",
        '8' => "8️⃣",
        '9' => "9️⃣",
    ];
    return $arr[$num];
}

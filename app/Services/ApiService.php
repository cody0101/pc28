<?php

namespace App\Services;

use App\Models\Config;
use App\Models\Platform;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

class ApiService
{

    public function __construct()
    {
     }

    

    public function period()
    {
//        Log::info('===period===');
        $times = 0;
        $maxRetries = 3;
        while (true) {
            try {
                $url = config('api.pc28_url');
                $httpService = new HttpService();
                $rs = $httpService->request($url, []);
                if($rs['status'] != 1){
                    Log::error('=period=请求失败:'.json_encode($rs));
                    // 如果是服务器错误（5xx）或连接错误，进行重试
                    $errorMsg = $rs['msg'] ?? '';
                    $isRetryableError = strpos($errorMsg, '服务器错误') !== false ||
                                       strpos($errorMsg, '连接服务器失败') !== false ||
                                       strpos($errorMsg, '请求失败') !== false;

                    if ($isRetryableError && $times < $maxRetries) {
                        $times++;
                        Log::info("=period=重试第{$times}次");
                        sleep(3);
                        continue;
                    }
                    return ['code' => 0, 'msg' => $rs['msg'] ?? '请求失败'];
                }
                $data = $rs['data'];
                // 检查返回的数据是否包含错误信息
                if (($data['message'] ?? '') !== 'success') {
                    $errorMsg = $data['message'] ?? '主源返回错误';
                    Log::error('=period=主源错误:'.$errorMsg);
                    if ($times < $maxRetries) {
                        $times++;
                        Log::info("=period=主源错误，重试第{$times}次");
                        sleep(3);
                        continue;
                    }
                    return ['code' => 0, 'msg' => $errorMsg];
                }
                // 转换为原有格式: { code: 1, data: [{ qihao, opentime, opennum }] }
                if (empty($data['data']) || !is_array($data['data'])) {
                    Log::error('=period=data empty');
                    if ($times < $maxRetries) {
                        $times++;
                        Log::info("=period=数据格式异常，重试第{$times}次");
                        sleep(3);
                        continue;
                    }
                    return ['code' => 0, 'msg' => '数据格式异常'];
                }
                $issue = $data['data'][0];
                $openDateTime = trim(($issue['date'] ?? '') . ' ' . ($issue['time'] ?? ''));
                $openTs = strtotime($openDateTime);
                $transformed = [
                    'code' => 1,
                    'countdown' => $data['countdown'] ?? '',
                    'data' => [
                        [
                            'qihao' => (int) ($issue['nbr'] ?? 0),
                            'opentime' => $openTs ? date('Y-m-d H:i:s', $openTs) : '',
                            'opennum' => $issue['number'] ?? '',
                        ]
                    ]
                ];
                return $transformed;
            } catch (\Exception $e) {
                Log::error('=period=异常:'.$e->getMessage());
                if($times >= $maxRetries){
                    break;
                }
                $times++;
                Log::info("=period=异常重试第{$times}次");
                sleep(3);
            }
        }
        return ['code' => 0, 'msg' => '获取数据失败'];
    }
    //{"lottery":"AULUCKY5","drawNumber":"51225854","bets":[{"game":"TS1","contents":"0","amount":1,"odds":75}]}
    public function doBet($drawNumber, $bets)
    {
        Log::info('===doBet===');
        if(empty($bets)){
            return ['status' => 0];
        }
        $host = rtrim((string) config('api.bet_host'), '/');
        if ($host === '') {
            Log::error('===doBet=== 未配置 API_BET_HOST');
            return ['status' => 0, 'msg' => '未配置下单接口地址'];
        }
        $url = $host . '/web/rest/member/placebet';
        //$bets
        $params = [
            'lottery' => 'AULUCKY5',
            'drawNumber' => $drawNumber,
            'bets' => $bets,
        ];

        $times = 0;
        while (true) {
            try {
                $token = $this->getToken();
                if(!$token){
                    if($times>=1){
                        break;
                    }
                    $times++;
                    sleep(3);
                    continue;
                }

                $httpService = new HttpService();
                $res = $httpService->request($url, $params, ['Cookie' => "token={$token}"], 'POST', 'json');
                if ($res['status'] == 0) {
                    return ['status' => 0, 'msg' => '下单失败'];
                }
                $data = $res['data'];
                if ($data['status'] == 'unauthorized') {
                    if($times>=3){
                        break;
                    }
                    $times++;
                    //{
                    //	"message": "您还没有登录",
                    //	"status": "unauthorized",
                    //	"statusCode": 1
                    //}

                    $this->login();
                    sleep(3);

                } elseif ($data['status'] != 'success') {
                    return ['status' => 0, 'msg' => $data['message']];
                } else {
                    break;
                }
            } catch (\Exception $e) {
                if($times>=1){
                    break;
                }
                $times++;

                $this->login();
                sleep(3);
            }
        }
        return ['status' => 1];
    }
}

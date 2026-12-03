<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Log;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;

class HttpService
{
    /**
     * 最大重试次数
     */
    const MAX_RETRIES = 5;

    public function post($url, $params, $header = [], $paramType = 'form_params')
    {

        try {
            $http = new \GuzzleHttp\Client([
                'verify' => false
            ]);
            $postData = [$paramType => $params, 'headers' => $header, 'timeout' => 300];
            $req = $http->post($url, $postData)->getBody()->getContents();
            try {
                return \GuzzleHttp\json_decode($req, true);
            } catch (\GuzzleHttp\Exception\InvalidArgumentException $e) {
                add_log($e->getMessage() . '=req=' . json_encode($req), '通知第三方请求异常', 'business_err/err');
                return ['status' => 0, 'msg' => 'json格式错误'];
            }
        } catch (\Throwable $throwable) {
            if ($throwable instanceof ClientException) {
                //4XX  异常
                add_log('ClientException==' . $throwable, '第三方请求4xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '业务异常'];
            }
            if ($throwable instanceof ServerException) {
                //5XX  异常
                add_log('ServerException==' . $throwable, '第三方请求5xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '第三方服务器异常'];
            }
            throw new \Exception('HTTP网络异常');
        }
    }

    public function request($url, $params, $headers = [], $method = 'GET', $paramType = 'form_params')
    {
        $http = new Client([
            // You can set any number of default request options.
            'timeout' => 300,
            'verify' => false
        ]);

        $body['headers'] = $headers;
        if (($method == 'POST' || $method == 'PUT') && $params) {
            $body[$paramType] = $params;
        }
        if ($method == 'GET' && $params) {
            $url .= '?' . http_build_query($params);
        }

        //add_log("日志：url=>" . $url . ",params=>" . json_encode($params, JSON_UNESCAPED_UNICODE), '参数-请求第三方', 'business/log');
        try {
            $response = $http->request($method, $url, $body);
        } catch (ClientException $e) {
            $msg = (string)$e->getResponse()->getBody();
            add_log('ClientException-业务错误信息:' . $msg, '请求错误-请求第三方', 'business_err/err');
            try {
                $result = json_decode($msg, true);
                return ['status' => 1, 'data' => $result];
            }catch (\Exception $e){
                return ['status' => 0, 'msg' => $msg];
            }

        } catch (ServerException $e) {
            // 5xx 服务器错误
            $response = $e->getResponse();
            $statusCode = $response ? $response->getStatusCode() : 500;
            $msg = $response ? (string)$response->getBody() : $e->getMessage();
            add_log('ServerException-服务器错误信息:Server error: `' . $method . ' ' . $url . '` resulted in a `' . $statusCode . ' ' . $response->getReasonPhrase() . '` response:' . $msg, '请求错误-请求第三方', 'business_err/err');
            try {
                $result = json_decode($msg, true);
                return ['status' => 0, 'msg' => $result['message'] ?? '服务器错误', 'data' => $result];
            } catch (\Exception $ex) {
                return ['status' => 0, 'msg' => '服务器错误: ' . $statusCode];
            }
        } catch (ConnectException $ce) {
            $msg = $ce->getMessage();
            add_log('ConnectException-连接错误信息:' . $msg, '请求错误-请求第三方', 'business_err/err');
            //TODO:连接错误记录错误日志表，重试。

            return ['status' => 0, 'msg' => '连接服务器失败'];
        } catch (RequestException $ce) {
            // 其他请求异常，尝试获取响应体
            $response = $ce->getResponse();
            if ($response) {
                $statusCode = $response->getStatusCode();
                $msg = (string)$response->getBody();
                add_log('RequestException-连接错误信息:Server error: `' . $method . ' ' . $url . '` resulted in a `' . $statusCode . ' ' . $response->getReasonPhrase() . '` response:' . $msg, '请求错误-请求第三方', 'business_err/err');
                try {
                    $result = json_decode($msg, true);
                    return ['status' => 0, 'msg' => $result['message'] ?? '请求失败', 'data' => $result];
                } catch (\Exception $ex) {
                    return ['status' => 0, 'msg' => '请求失败: ' . $statusCode];
                }
            } else {
                $msg = $ce->getMessage();
                add_log('RequestException-连接错误信息:' . $msg, '请求错误-请求第三方', 'business_err/err');
                return ['status' => 0, 'msg' => '连接服务器失败'];
            }
        }
        $body = $response->getBody();
        //add_log("返回：result=>" . (string)$body, '返回结果-请求第三方', 'business/log');
        try {
            $result = json_decode((string)$body, true);
            return ['status' => 1, 'data' => $result];
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            //json解析错误
            return ['status' => 0, 'msg' => $msg];
        }

    }

    /**
     * 返回一个匿名函数, 匿名函数若返回false 表示不重试，反之则表示继续重试
     * @return \Closure
     */
    private function retryDecider()
    {
        return function ($retries, Request $request, Response $response = null, RequestException $exception = null) {
            // 超过最大重试次数，不再重试
            if ($retries >= self::MAX_RETRIES) {
                return false;
            }

            // 请求失败，继续重试
            if ($exception instanceof ConnectException) {
                return true;
            }

            if ($response) {
                // 如果请求有响应，但是状态码大于等于500，继续重试(这里根据自己的业务而定)
                if ($response->getStatusCode() >= 500) {
                    return true;
                }

            }

            return false;
        };
    }

    /**
     * 返回一个匿名函数，该匿名函数返回下次重试的时间（毫秒）
     * 1 2 3 4 5
     * 5s 15s 30s 3分钟 30分钟
     * @return \Closure
     */
    private function retryDelay()
    {
        return function ($numberOfRetries) {
            switch ($numberOfRetries) {
                case 1:
                    return 5000;
                case 2:
                    return 15000;
                case 3:
                    return 30000;
                case 4:
                    return 180000;
                case 5:
                    return 1800000;
                default:
                    return 1000 * $numberOfRetries;
            }
        };
    }
}

<?php

namespace App\Services;

use App\Constants\TrcToken;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use Illuminate\Support\Facades\Log;

class TrcService
{

    public static function btc_request($address,  $page = 1, $limit = 20){
        //https://chain.api.btc.com/v3/address/15urYnyeJe3gwbGJ74wcX89Tz7ZtsFDVew/tx

        $http = new Client([
            // Base URI is used with relative requests
            'base_uri' => (string) config('api.btc_chain_url'),
            // You can set any number of default request options.
            'timeout' => 30,
            'verify' => false,
        ]);
        $headers = [];
        $api = "/v3/address/{$address}/unspent?page={$page}&pagesize={$limit}";
//        $api = "/v3/address/{$address}/tx?page={$page}&pagesize={$limit}";
        try {
            $response = $http->get($api, $headers);
        }catch (\Throwable $throwable) {
            if ($throwable instanceof ClientException) {
                //4XX  异常
                add_log('ClientException=='.$throwable, '第三方请求4xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '业务异常'];
            }
            if ($throwable instanceof ServerException) {
                //5XX  异常
                add_log('ServerException=='.$throwable, '第三方请求5xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '第三方服务器异常'];
            }
            Log::error($throwable);
            return ['status' => 0, 'msg' => 'HTTP网络异常'];
        }
        $body = $response->getBody();

        try {
            $result = json_decode((string)$body, true);
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            //json解析错误
            return ['status' => 0, 'msg' => $msg];
        }

        return ['status' => 1, 'data' => $result];
    }
    public static function ltc_request($address,  $page = 1, $limit = 20){
        //https://ltc-chain.api.btc.comv3/address/15urYnyeJe3gwbGJ74wcX89Tz7ZtsFDVew/tx
        $http = new Client([
            // Base URI is used with relative requests
            'base_uri' => (string) config('api.ltc_chain_url'),
            // You can set any number of default request options.
            'timeout' => 30,
            'verify' => false,
        ]);
        $headers = [];
//        $api = "/v3/address/{$address}/tx?page={$page}&pagesize={$limit}";
        $api = "/v3/address/{$address}/unspent?page={$page}&pagesize={$limit}";
        try {
            $response = $http->get($api, $headers);
        }catch (\Throwable $throwable) {
            if ($throwable instanceof ClientException) {
                //4XX  异常
                add_log('ClientException=='.$throwable, '第三方请求4xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '业务异常'];
            }
            if ($throwable instanceof ServerException) {
                //5XX  异常
                add_log('ServerException=='.$throwable, '第三方请求5xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '第三方服务器异常'];
            }
            Log::error($throwable);
            return ['status' => 0, 'msg' => 'HTTP网络异常'];
        }
        $body = $response->getBody();

        try {
            $result = json_decode((string)$body, true);

        } catch (\Exception $e) {
            $msg = $e->getMessage();
            //json解析错误
            return ['status' => 0, 'msg' => $msg];
        }

        return ['status' => 1, 'data' => $result];


    }
    public static function request($address,  $start = 0, $limit = 20,$contract = TrcToken::USDT)
    {
        $http = new Client([
            // Base URI is used with relative requests
            'base_uri' => (string) config('api.tronscan_url'),
            // You can set any number of default request options.
            'timeout' => 30,
        ]);
        $headers = [];
        if(ConfigService::getConfigValue('tron_key')){
            $headers = [
                'TRON-PRO-API-KEY' => ConfigService::getConfigValue('tron_key')
            ];
        }

        $params = [
            'start' => $start,
            'limit' => $limit,
            'sort' => '-timestamp',
            'count' => 'true',
            'address' => $contract,
//            'fromAddress'=>$address,
//            'toAddress' => $address,
            'relatedAddress' => $address,
        ];
        $api = '/api/token_trc20/transfers';

        $api .= '?' . http_build_query($params);
        try {
            $response = $http->get($api, $headers);
        }catch (\Throwable $throwable) {
            if ($throwable instanceof ClientException) {
                //4XX  异常
                add_log('ClientException=='.$throwable, '第三方请求4xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '业务异常'];
            }
            if ($throwable instanceof ServerException) {
                //5XX  异常
                add_log('ServerException=='.$throwable, '第三方请求5xx异常', 'business_err/err');
                return ['status' => 0, 'msg' => '第三方服务器异常'];
            }
            throw new \Exception('HTTP网络异常');
        }
        $body = $response->getBody();

        try {
            $result = json_decode((string)$body, true);
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            //json解析错误
            return ['status' => 0, 'msg' => $msg];
        }

        return ['status' => 1, 'data' => $result];


    }
}

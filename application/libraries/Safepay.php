<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Safepay
{
    protected $CI;
    protected $apiUrl;
    protected $apiKey;
    protected $secretKey;

    public function __construct()
    {
        $this->CI =& get_instance();

        $this->CI->config->load('safepay');

        $this->apiUrl =
            $this->CI->config->item('safepay_api_url');

        $this->apiKey =
            $this->CI->config->item('safepay_api_key');

        $this->secretKey =
            $this->CI->config->item('safepay_secret_key');
    }

    private function request(
        $method,
        $endpoint,
        $data = null,
        $headers = []
    ) {
        $url = $this->apiUrl . $endpoint;

        $ch = curl_init();

        $defaultHeaders = [
            'Content-Type: application/json',
            'Accept: application/json'
        ];

        $headers = array_merge(
            $defaultHeaders,
            $headers
        );

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers
        ]);

        if ($data !== null) {
            curl_setopt(
                $ch,
                CURLOPT_POSTFIELDS,
                json_encode($data)
            );
        }

        $response = curl_exec($ch);

        $httpCode = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'http_code' => $httpCode,
                'error' => $error
            ];
        }

        return [
            'success' =>
                $httpCode >= 200 &&
                $httpCode < 300,

            'http_code' => $httpCode,

            'data' => json_decode(
                $response,
                true
            )
        ];
    }

    public function createTracker(
        $amount,
        $currency,
        $orderId
    ) {
        $payload = [
            'merchant_api_key' => $this->apiKey,

            'intent' => 'CYBERSOURCE',

            'mode' => 'payment',

            'entry_mode' => 'raw',

            'currency' => strtoupper($currency),

            'amount' => (int) $amount,

            'include_fees' => false,

            'metadata' => [
                'source' => 'sastakhana_flutter',
                'order_id' => (string) $orderId
            ]
        ];

        return $this->request(
            'POST',
            '/order/payments/v3/',
            $payload,
            [
                'X-SFPY-MERCHANT-SECRET: ' .
                $this->secretKey
            ]
        );
    }

    /*public function generateToken()
    {
        return $this->request(
            'POST',
            '/client/passport/v1/token',
            [],
            [
                'X-SFPY-MERCHANT-SECRET: ' .
                $this->secretKey
            ]
        );
    }*/

    // public function generateToken()
    // {
    //     $url = rtrim($this->apiUrl, '/') .
    //            '/client/passport/v1/token';

    //     $ch = curl_init($url);

    //     curl_setopt_array($ch, [
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_POST => true,
    //         CURLOPT_HTTPHEADER => [
    //             'X-SFPY-MERCHANT-SECRET: ' . $this->secretKey,
    //             'Accept: application/json',
    //             'Content-Type: application/json'
    //         ],
    //         CURLOPT_POSTFIELDS => '{}',
    //         CURLOPT_CONNECTTIMEOUT => 10,
    //         CURLOPT_TIMEOUT => 30
    //     ]);

    //     $response = curl_exec($ch);
    //     $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    //     $curlError = curl_error($ch);

    //     curl_close($ch);

    //     if ($response === false) {
    //         return [
    //             'success' => false,
    //             'http_code' => $httpCode,
    //             'error' => $curlError
    //         ];
    //     }

    //     return [
    //         'success' => $httpCode >= 200 && $httpCode < 300,
    //         'http_code' => $httpCode,
    //         'data' => json_decode($response, true)
    //     ];
    // }

    public function generateToken()
    {
        $url = rtrim($this->apiUrl, '/') .
               '/client/passport/v1/token';

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'X-SFPY-MERCHANT-SECRET: ' . $this->secretKey,
                'Accept: application/json'
            ],
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'data' => json_decode($response, true),
            'curl_error' => $error ?: null
        ];
    }

    public function paymentStatus($tracker)
    {
        return $this->request(
            'GET',
            '/reporter/api/v1/payments/' .
            urlencode($tracker),
            null,
            [
                'X-SFPY-MERCHANT-SECRET: ' .
                $this->secretKey
            ]
        );
    }
}
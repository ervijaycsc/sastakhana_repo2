<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firebase
{
    private $credentials;

    public function __construct()
    {
        $this->credentials = json_decode(
            file_get_contents(APPPATH . 'third_party/firebase/firebase_credentials.json'),
            true
        );
    }

    private function base64UrlEncode($data)
    {
        return str_replace(
            ['+', '/', '='],
            ['-', '_', ''],
            base64_encode($data)
        );
    }

    public function getAccessToken()
    {
        $now = time();

        $header = [
            "alg" => "RS256",
            "typ" => "JWT"
        ];

        $payload = [
            "iss"   => $this->credentials['client_email'],
            "sub"   => $this->credentials['client_email'],
            "aud"   => $this->credentials['token_uri'],
            "iat"   => $now,
            "exp"   => $now + 3600,
            "scope" => "https://www.googleapis.com/auth/firebase.messaging"
        ];

        $base64Header  = $this->base64UrlEncode(json_encode($header));
        $base64Payload = $this->base64UrlEncode(json_encode($payload));

        $signatureInput = $base64Header . "." . $base64Payload;

        openssl_sign(
            $signatureInput,
            $signature,
            $this->credentials['private_key'],
            'SHA256'
        );

        $jwt = $signatureInput . "." . $this->base64UrlEncode($signature);

        $postFields = http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt
        ]);

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $this->credentials['token_uri'],
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => $postFields
        ]);

        $response = json_decode(curl_exec($ch), true);

        curl_close($ch);

        return $response['access_token'] ?? false;
    }

    public function sendNotification($token, $title, $body, $data = [])
    {
        $accessToken = $this->getAccessToken();

        if (!$accessToken) {
            return false;
        }

        $projectId = $this->credentials['project_id'];

        $payload = [
            "message" => [
                "token" => $token,
                "notification" => [
                    "title" => $title,
                    "body"  => $body
                ],
                "data" => $data,
                "android" => [
                    "priority" => "high"
                ]
            ]
        ];

        $headers = [
            "Authorization: Bearer ".$accessToken,
            "Content-Type: application/json"
        ];

        $url = "https://fcm.googleapis.com/v1/projects/".$projectId."/messages:send";

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);

        $response = curl_exec($ch);

        curl_close($ch);

        return json_decode($response, true);
    }
}
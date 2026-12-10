<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function generate_jwt($data) {
    $key = "newkeyshousing#123@"; // Change this to a secure secret key
    $payload = [
        'iss' => base_url(),
        'aud' => base_url(),
        'iat' => time(),
        'exp' => time() + (365 * 24 * 60 * 60), // Token expires in 1 year
        'data' => $data
    ];
    return JWT::encode($payload, $key, 'HS256');
}

function verify_jwt($token) {
    $key = "newkeyshousing#123@"; // Same secret key as in `generate_jwt`
    try {
        $decoded = JWT::decode($token, new Key($key, 'HS256'));
        return (array) $decoded->data;
    } catch (Exception $e) {
        return false;
    }
}

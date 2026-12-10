<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuthMiddleware {
    public function check_auth() {
        $CI = &get_instance();
        $headers = $CI->input->get_request_header('Authorization');

        if (!$headers) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $token = str_replace('Bearer ', '', $headers);
        $user_data = verify_jwt($token);

        if (!$user_data) {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
            exit;
        }

        $CI->user_data = $user_data; // Pass user data to the controller
    }
}

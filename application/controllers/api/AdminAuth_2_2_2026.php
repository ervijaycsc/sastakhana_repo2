<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminAuth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'jwt']);
        $this->load->model('api/Api');
    }

    // User Login - Generate JWT
    public function login() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $email = $post['email'];
        $password = $post['password'];
        
        if (!$email) {
            echo json_encode(["status" => false, "message" => "Email is required"]);
            return;
        }
        if (!$password) {
            echo json_encode(["status" => false, "message" => "Password is required"]);
            return;
        }
       
        $user = $this->db->select('id,f_name,email,mobile,agent')->get_where('tbl_user', ['email' => $email,'password'=>md5($password),'agent'=>3])->row();
        
        if ($user) {

            // Generate OTP
            //$otp = generate_otp(6);
           // $otp_data = ['phone' => $phone, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
           // $this->db->replace('otp_verification', $otp_data);
            
            //$token = generate_jwt(['id' => $user->id, 'email' => $user->email]);
            $userDetails = ['id' => $user->id, 'name' => $user->f_name,'phone'=>$user->mobile,'email'=>$user->email,'agent'=>$user->agent];
            $token = generate_jwt($userDetails);
            echo json_encode(["status" => true, "message" => "Login success.",'token'=>$token,'data'=>$userDetails]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid user']);
        }
    }

    // Verify JWT Token
    public function admin_details() {
        header('Content-Type: application/json');
        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            //$user = $this->db->get_where('tbl_user', ['id' => $decoded_data['id']])->row();
            $userDetails = $this->Api->get_admin_details($decoded_data['id']);
            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'), 'data' => $userDetails]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }
}
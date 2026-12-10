<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'jwt']);
        $this->load->model('api/Api');
        date_default_timezone_set('Asia/Kolkata');
        $this->load->library('firebase');
    }

    // User Login - Generate JWT
    public function login() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
       // $email = $post['email'];
        //$password = $post['password'];
        
        $email = isset($post['email']) ? $post['email'] : '';
        $password = isset($post['password']) ? $post['password'] : '';
        
        
        if (!$email) {
            echo json_encode(["code"=>400,"status" => false, "message" => "Email is required","body"=>(object)[]
]);
            return;
        }
        if (!$password) {
            echo json_encode(["code"=>400,"status" => false, "message" => "Password is required","body"=>(object)[]]);
            return;
        }
       
        $user = $this->db->select('*')->get_where('tbl_user', ['email' => $email,'password'=>md5($password),'is_delete'=>0])->row();
        
        if ($user) {

            // Generate OTP
            //$otp = generate_otp(6);
           // $otp_data = ['phone' => $phone, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
           // $this->db->replace('otp_verification', $otp_data);
            
            //$token = generate_jwt(['id' => $user->id, 'email' => $user->email]);

             if($user->email_verify !=1 ){
                 $verify_data = array('email_verified_status'=>$user->email_verify);
                 echo json_encode(['code'=>200,'status' => false, 'message' => 'Your email not verified.Please verify first.','body'=>$verify_data]); 
                 return;
             }
            
            if($user->agent==1){ // customer
                $userDetails = ['id' => $user->id, 'name' => $user->f_name,'phone'=>$user->mobile,'email'=>$user->email,'agent'=>$user->agent,'image'=>$user->image,'referral_code'=>$user->referral_code];
                $token_data = $userDetails;
            }else if($user->agent==2){ // merchant

                 if($user->active !=1 ){
                     echo json_encode(["code"=>400,"status" => false, "message" => "Your account not verified by admin.Please verified first.","body"=>(object)[]]);
                     return;
                 }

                $userDetails = $this->Api->get_single_record_byId($user->id);
                $token_data = $userDetails;
                $business_timing = $this->db->get_where('business_timing', ['user_id' => $user->id])->result_array();
                $shop_image = $this->db->get_where('merchant_shop_images', ['user_id' => $user->id])->result_array();
                $userDetails['business_timing']=$business_timing;
                $userDetails['shop_image']=$shop_image;

                

            }else{// admin
                $userDetails = ['id' => $user->id, 'name' => $user->f_name,'phone'=>$user->mobile,'email'=>$user->email,'agent'=>$user->agent,'image'=>$user->image];
                $token_data = $userDetails;
            }

            $update_data = array(
                'deviceId'=>$post['deviceId'],
                'deviceType'=>$post['deviceType'],
                'fcmToken'=>$post['fcmToken'],
            );
            $this->Api->update_record('tbl_user', array('id' => $user->id),$update_data);

            
            $token = generate_jwt($token_data);
            echo json_encode(["code"=>200,"status" => true, "message" => "Login success.",'token'=>$token,'data'=>$userDetails]);
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid email id and password.','body'=>(object)[]]);  
        }
    }

    // Verify JWT Token
    public function profile() {
        header('Content-Type: application/json');
        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            //$user = $this->db->get_where('tbl_user', ['id' => $decoded_data['id']])->row();
            $userDetails = $this->Api->get_user_details($decoded_data['id']);
            
            echo json_encode(['code'=>200,'status' => true,'message'=>'Profile details fetched successfully.','baseUrl'=>base_url('upload/img'), 'body' => $userDetails]);
            
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function signup() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $postData = $this->input->post();

        $phone = $postData['phone'];
        $name =  $postData['name'];
        $email =  $postData['email'];
        $agent =  1;
        $bio =  $postData['bio'];
        $deviceId =  $postData['deviceId'];
        $deviceType =  $postData['deviceType'];
        $password =  $postData['password'];
        //echo $email;die;
        $referral_input =  $postData['referral_code'];

        $check_phone = $this->Api->check_record('tbl_user', ['mobile' => $phone]);
        if($check_phone){
             
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Phone number already exist.','body'=>(object)[]]);
             return;
        }

        $check_email = $this->Api->check_record('tbl_user', ['email' => $email]);

        if($check_email){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Email id already exist.','body'=>(object)[]]);
             
            return;
        }

        // Generate UNIQUE referral code
        do {
            $referral_code = generate_referral_code();
        } while ($this->Api->is_referral_exists($referral_code));



        $config['upload_path']   = 'upload/img/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
        $config['max_size']      = 204800000;
        $config['encrypt_name']  = TRUE;
        $this->load->library('upload', $config);

            
            $postData = array(
                "f_name"=>$name,
                "email"=>$email,
                "mobile"=>$phone,
                "agent"=>$agent,
                "deviceId"=>$deviceId,
                "deviceType"=>$deviceType,
                "bio"=>$bio,
                "password"=>md5($password),
                "created_date"=>date('Y-m-d H:i:s'),
                'referral_code' => 'SK'.$referral_code,
                'referred_by' => $referral_input ? $referral_input : NULL, 
                "status"=>'1',
            );

            /* ========= logo ========= */
            if (!empty($_FILES['logo']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('logo')) {
                     $postData['image'] = $this->upload->data('file_name');
                }
            }



            $row = $this->Api->insert_record('tbl_user', $postData);
            if($row){

                $otp = generate_otp(6);
                $otp_data = ['phone' => $email, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
                $this->db->replace('otp_verification', $otp_data);
                send_otp_email($email, $otp);

                //$userDetails = $this->Api->get_single_record('tbl_user', array("id"=>$row));
                echo json_encode(['code'=>200,'status' => true, 'message' => 'User signup done. We have sent OTP to your email id.Please verify First.','body'=>(object)[]]);

            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }

        
    }

    public function userExit() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $phone = $post['phone'];

        $user = $this->db->get_where('tbl_user', ['mobile' => $phone])->row();
        
        if ($user) { //password_verify($password, $user->password)
            echo json_encode(['code'=>200,'status' => true, 'phone' => $phone,'exist'=>true,'message'=>'User exist','body'=>(object)[]]);
        } else {
            echo json_encode(['code'=>400,'status' => false,'phone' => $phone,'exist'=>false, 'message' => 'User not exist','body'=>(object)[]]);
        }
    }

    // get otp
    public function get_otp() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $email = $post['email'];
        
        if (!$email) {
            echo json_encode(["code"=>400,"status" => false, "message" => "Email is required","body"=>(object)[]]);
            return;
        }
       
        //$user = $this->db->get_where('tbl_user', ['mobile' => $phone])->row();

        $check_email = $this->Api->check_record('tbl_user', ['email' => $email]);

        if(!$check_email){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Email id not exist.','body'=>(object)[]]);
             
            return;
        }
        
        

            // Generate OTP
            $otp = generate_otp(6);
            $otp_data = ['phone' => $email, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
            $this->db->replace('otp_verification', $otp_data);
            send_otp_email($email, $otp); 
            //$token = generate_jwt(['id' => $user->id, 'email' => $user->email]);
            //echo json_encode(['code'=>200,'status' => true, 'otp' => $otp,'message'=>'your OTP','body'=>(object)[]]);
            echo json_encode(['code'=>200,'status' => true, 'message' => 'We have sent OTP to your email id.Please verify First.','body'=>(object)[]]);
        
    }

    // public function verify_otp() {
    //     header('Content-Type: application/json');
    //      // Get raw POST data
    //      $json = file_get_contents('php://input');

    //      // Decode JSON to PHP array
    //      $post = json_decode($json, true); // true = associative array
    //      $phone = $post['phone'];
    //      $otp = $post['otp'];
    
    //     if (!$phone || !$otp) {
    //         echo json_encode(["status" => false, "message" => "Phone and OTP are required"]);
    //         return;
    //     }
    

    //     $stored_otp = $this->Api->get_last_record('otp_verification', ['phone' => $phone]);
       
    //     if ($stored_otp && $stored_otp->otp == $otp) {
           
    //         echo json_encode(["status" => true, "message" => "OTP verified.","phone"=>$phone]);
    //     } else {
            
    //         echo json_encode(["status" => false, "message" => "Invalid OTP"]);
    //     }
    // }

    public function verify_otp() {
        header('Content-Type: application/json');
         // Get raw POST data
         $json = file_get_contents('php://input');

         // Decode JSON to PHP array
         $post = json_decode($json, true); // true = associative array
         $email = $post['email'];
         $otp = $post['otp'];
    
        if (!$email || !$otp) {
            echo json_encode(["code"=>400,"status" => false, "message" => "Email and OTP are required","body"=>(object)[]]);
            return;
        }
    
        // Fetch OTP from database
        $stored_otp = $this->Api->get_last_record('otp_verification', ['phone' => $email]);
        //print_r($stored_otp);die;
        //$stored_otp && $stored_otp->otp == $otp
      //  if ($otp == '123456') {
        if ($stored_otp && $stored_otp->otp == $otp) {
            // OTP is valid

            //$user = $this->db->get_where('tbl_user', ['mobile' => $phone])->row();
            //$userDetails = ['id' => $user->id, 'name' => $user->f_name,'phone'=>$phone,'agent'=>$user->agent];
           // $token = generate_jwt($userDetails);

            $this->db->where('email', $email)->update('tbl_user', ['email_verify' => '1']);

            echo json_encode(["code"=>200,"status" => true, "message" => "OTP verified.","email"=>$email,"body"=>(object)[]]);
        } else {
            // OTP is invalid
            echo json_encode(["code"=>400,"status" => false, "message" => "Invalid OTP","body"=>(object)[]]);
        }
    }

    public function upload_photo() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

            // Set up the file upload config
        $config['upload_path'] = 'upload/img/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size'] = 204800000; // 2MB max
        $config['file_name'] = 'profile_' . time(); // Generate unique file name

        $this->load->library('upload', $config);

        // Check if the image is uploaded successfully
        if (!$this->upload->do_upload('image')) {
            // If upload fails, return the error message
            $error = $this->upload->display_errors();
            echo json_encode(['code'=>400,'status' => false, 'message' => $error,'body'=>(object)[]]);
            return;
        }

        // Get uploaded image data
        $uploadData = $this->upload->data();
        
        // Update the user's profile image path in the database
        $updateData = ['image' =>  $uploadData['file_name']];
        
        $row = $this->Api->update_record('tbl_user', ['id' => $decoded_data['id']],$updateData);

        if($row){
            $userDetails = $this->Api->get_user_details($decoded_data['id']);
            echo json_encode(['code'=>200,'status' => true, 'message' => 'Profile Image uploaded successfully.','body'=>$userDetails]);
        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Sorry! Try again.','body'=>(object)[]]);
        }

        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }

    }

    public function getSupperDiscountItemsList() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        

        $pageNo = 6;
        //$merchentId = $post['merchentId'];
        $superDiscount = 1;
         $lat=$post['lat'];
         $lng=$post['lng'];
         $distance = $post['distance'];
         $price = $post['price'];
         $pickupTimeFrom = $post['pickupTimeFrom'];
         

        $itemsData = $this->Api->getSupperDiscountItemsList($superDiscount,$pageNo,$lat,$lng,$distance,$price,$pickupTimeFrom);
       // $itemCountData = $this->Api->count_items_list($merchentId,$superDiscount);
        //print_r($itemCountData);die;
        $result = [];
        foreach ($itemsData as $key => $value) {
            $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value['item_id']));
            $result[$key] = $value;
            $result[$key]['items_image']=$items_image;
        }

        if(!empty($result)){
            echo json_encode(['code'=>200,'status' => true,'message'=>'Items list fetched successfully.','baseUrl'=>base_url('upload/img'),'body' => $result]);
        }else{
            echo json_encode(['code'=>200,'status' => true,'message'=>'No data found.','baseUrl'=>base_url('upload/img'),'body' => []]);
        }
        
    }

    public function getHomeItemsList() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        

        $pageNo = $post['pageNo'];
        $lat=$post['lat'];
        $lng=$post['lng'];
        $distance = $post['distance'];
        $price = $post['price'];
        $pickupTimeFrom = $post['pickupTimeFrom'];
        //$merchentId = $post['merchentId'];
        $business_category = $post['business_category'] ?? 'all';

        $itemsData = $this->Api->getHomeItemsList($pageNo,$lat,$lng,$distance,$price,$pickupTimeFrom,$business_category);
       $itemCountData = $this->Api->count_HomeItemsList($lat,$lng,$distance,$price,$pickupTimeFrom,$business_category);
        //print_r($itemCountData);die;
        $result = [];
        foreach ($itemsData as $key => $value) {
            $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value['item_id']));
            $result[$key] = $value;
            $result[$key]['items_image']=$items_image;
        }

        if(!empty($result)){
            echo json_encode(['code'=>200,'status' => true,'message'=>'Items list fetched successfully.','baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => $result]);
        }else{
            echo json_encode(['code'=>200,'status' => true,'message'=>'No data found.','baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => []]);
        }
        
    }

     public function get_shop_details() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchant_id = $post["merchant_id"];
            $userDetails = $this->Api->get_single_record_byId($merchant_id);
            $business_timing = $this->db->get_where('business_timing', ['user_id' => $merchant_id])->result_array();
            $shop_image = $this->db->get_where('merchant_shop_images', ['user_id' => $merchant_id])->result_array();
            $super_discount_item = $this->db->get_where('items', ['user_id' => $merchant_id,'ItemStatue'=>1,'superDiscount'=>1])->result_array();
            
            $rating = $this->Api->get_review_rating($merchant_id);
            $campaign_list = $this->Api->get_active_campaign_list($merchant_id);
            
            $super_discount_result = [];
            foreach ($super_discount_item as $key => $value) {
                $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value['id']));
                $super_discount_result[$key] = $value;
                $super_discount_result[$key]['items_image']=$items_image;
            }

            $no_discount_item = $this->db->get_where('items', ['user_id' => $merchant_id,'ItemStatue'=>1,'superDiscount'=>0])->result_array();
            $no_discount_result = [];
            foreach ($no_discount_item as $key => $value) {
                $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value['id']));
                $no_discount_result[$key] = $value;
                $no_discount_result[$key]['items_image']=$items_image;
            }

            $userDetails['business_timing']=$business_timing;
            $userDetails['shop_image']=$shop_image;
            $userDetails['super_discount_item']=$super_discount_result;
            $userDetails['no_discount_item']=$no_discount_result;
            $userDetails['rating']=$rating;
            $userDetails['campaign_list']=$campaign_list;
            echo json_encode(['code'=>200,'status' => true,'message'=>'Shop details fetched successfully.','baseUrl'=>base_url('upload/img'), 'body' => $userDetails]);
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function view_item_details() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            $userDetails = $this->Api->get_single_item($id);

            if(!empty($userDetails)){
                $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$id));
                $userDetails['items_image']=$items_image;
                echo json_encode(['code'=>200,'status' => true,'message'=>'Item details fetched successfully.','baseUrl'=>base_url('upload/img'), 'body' => $userDetails]);
            }else{
                echo json_encode(['code'=>200,'status' => true, 'message' => 'No data found','body'=>(object)[]]);
            }
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function get_customer_review() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchant_id = $post["merchant_id"];
            $pageNo = $post["pageNo"];
            $agent = $post["agent"];
            $reviewData = $this->Api->get_review_list($merchant_id,$pageNo,$agent);
            $reviewCountData = $this->Api->count_review_list($merchant_id,$agent);

            if(empty($reviewData)){
                echo json_encode(['code'=>200,'status' => true, 'message' => 'No data found','body'=>[]]);
                return;
            }

            foreach ($reviewData as $key => $value) {
                $t = time_ago($value['review_date']);
                $reviewData[$key]['review_time_ago']=$t;
            }

            echo json_encode(['code'=>200,'status' => true,'message'=>'Review list fetched successfully.','baseUrl'=>base_url('upload/img'),'totalItems'=>$reviewCountData,'body' => $reviewData]);
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function add_to_cart() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchant_id = $post["merchant_id"];
            $user_id = $post["user_id"];
            $items_id = $post["items_id"];
            $qty = $post["qty"];

            $item_row = $this->Api->get_single_record('items',array("id"=>$items_id,'ItemStatue'=>1));
            $check_item_in_cart = $this->Api->get_single_record('add_to_cart',array("items_id"=>$items_id,'user_id'=>$user_id));

            // if($check_item_in_cart){
            //     echo json_encode(['code'=>400,'status' => false, 'message' => 'This item already added into cart. Please update qty.','body'=>(object)[]]);
            //     return;
            // }

            if(empty($item_row)){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Item not available.','body'=>(object)[]]);
                return;
            }

            if($qty==0){

            
                $row = $this->Api->delete_record('add_to_cart',[
                    'user_id'=>$user_id,
                    'items_id'=>$items_id
                ]);

                echo json_encode(['code'=>200,'status' => true,'message' => 'Item remove from cart.','body'=>(object)[]]);
                return;
            }

            if($qty > $item_row['numberOfItme']){
                $availableQty = $item_row['numberOfItme'];
                echo json_encode(['code'=>400,'status' => false, 'message' => "Only {$availableQty} items available. Please reduce quantity.",'body'=>(object)[]]);
                return;
            }

            if($check_item_in_cart){

                $this->db->update('add_to_cart', ['qty'=>$qty], [
                'user_id'=>$user_id,
                'items_id'=>$items_id
            ]);

                echo json_encode(['code'=>200,'status' => true,'message' => 'Qty updated','body'=>(object)[]]);
                return;
            }

            $arr = array(
                "merchant_id"=>$merchant_id,
                "user_id"=>$user_id,
                "items_id"=>$items_id,
                "qty"=>$qty,
                "created_at"=>date('Y-m-d H:i:s')
            );

            $row = $this->Api->insert_record('add_to_cart',$arr);

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Items added into cart.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }

            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function delete_cart_items() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            
            $row = $this->Api->delete_record('add_to_cart',array("id"=>$id));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Item deleted','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function cart_list() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post["user_id"];
            //echo $user_id;die;
            
            $result = $this->Api->get_cart_item($user_id);

            if(!empty($result)){

                $totalAmount = 0;
                foreach ($result as $key => $value) {
                    
                    if($key==0){
                        $merchant_id = $value['merchant_id'];
                        $merchantData = $this->Api->get_single_record_byId($merchant_id);
                    }

                    if($value['superDiscount']==0){
                        if($value['sale_price']!=''){
                            $totalAmount = $totalAmount + ($value['sale_price']*$value['qty']);

                        }else{
                            $totalAmount = $totalAmount + ($value['price']*$value['qty']);
                        }
                        
                    }else{
                        $totalAmount = $totalAmount + ($value['superDiscountPrice']*$value['qty']);
                    }
                    
                    $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value['items_id']));

                    $result[$key]['item_iamge'] = $items_image;
                    
                }

                 $coupon_data = $this->Api->get_active_coupons();
                 $userDetails = $this->Api->get_user_details($user_id);
                 $merchantDetails = array("id"=>$merchantData['id'],"name"=>$merchantData['f_name'],"mobile"=>$merchantData['mobile']);

                echo json_encode(['code'=>200,'status' => true,'message' => 'Cart items.','totalAmount'=>$totalAmount,'coupon'=>$coupon_data,'userDetails'=>$userDetails,'merchantDetails'=>$merchantDetails,'body'=>$result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No data found.','body'=>[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function pay_now() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

            $user_id = $post["user_id"];
            $merchant_id = $post["merchant_id"];
            $totalAmount = $post["totalAmount"];
            $delivery_fee = $post["delivery_fee"];
            $gst_charges = $post["gst_charges"];
            $transaction_id = $post["transaction_id"];
            $transaction_status = $post["transaction_status"];
            $coupon_code = $post["coupon_code"];
            $coupon_discount = $post["coupon_discount"];
            $payment_order_id = $post["payment_order_id"] ?? '';
            //echo $user_id;die;

            $check_record = $this->Api->check_record('add_to_cart',array('user_id'=>$user_id,'merchant_id'=>$merchant_id));

            if(empty($check_record)){
                echo json_encode(['code'=>400,'status' => false,'message' => 'Your cart is empty.','body'=>(object)[]]);
                return;
            }

            $unique_order_id = $this->Api->generate_order_id();

            //generate qr code
            //$this->load->library('phpqrcode/qrlib');
            include_once APPPATH . 'libraries/phpqrcode/qrlib.php';
            $qr_data = $unique_order_id;
            $qr_file = 'upload/img/' . $unique_order_id . '.png'; 
            QRcode::png($qr_data, $qr_file, QR_ECLEVEL_L, 5);   

            $arr = array(
                         "user_id"=>$user_id,
                         "merchant_id"=>$merchant_id,
                         "unique_order_id"=>$unique_order_id,
                         "order_status"=>0,
                         "payment"=>$totalAmount,
                         "payment_mode"=>'online',
                         "discount_amount"=>0,
                         "delivery_fee"=>$gst_charges,
                         "gst_charges"=>$gst_charges,
                         "order_date"=>date('Y-m-d H:i:s'),
                         "transaction_id"=>$transaction_id,
                         "transaction_status"=>$transaction_status,
                         "coupon_code"=>$coupon_code,
                         "coupon_discount"=>$coupon_discount,
                         "qr_file"=>$qr_file,
                         "payment_order_id"=>$payment_order_id,
                         "created_at"=>date('Y-m-d H:i:s')
            );
            
            $last_id = $this->Api->insert_record('user_order_details',$arr);

            if($last_id){

                $cart_item = $this->Api->get_cart_item($user_id);

                foreach ($cart_item as $key => $value) {

                    $qty = $value['qty'];

                    if($value['superDiscount']==0){
                        if($value['sale_price']!=''){
                            $offer_price = $value['sale_price'];
                        }else{
                            $offer_price = $value['price'];
                        }
                    }else{
                        $offer_price = $value['superDiscountPrice'];
                    }

                    $arr_i = array(
                        "user_order_details_id"=>$last_id,
                        "items_id"=>$value['items_id'],
                        "items_name"=>$value['itemName'],
                        "qty"=>$value['qty'],
                        "price"=>$value['price'],
                        "offer_price"=>$offer_price,
                        "weight"=>$value['items_weight'],
                        "created_at"=>date('Y-m-d H:i:s')
                    );

                    $this->Api->insert_record('order_items_details',$arr_i);
                    $this->db->set('numberOfItme', 'numberOfItme - '.$qty, FALSE)->where('id', $value['items_id'])->update('items');

                }

                $this->Api->delete_record('add_to_cart',array('user_id'=>$user_id));
                
                $user = $this->db->select('fcmToken')->from('tbl_user')->where('id', $merchant_id)->get()->row();
                $title = 'New Order Received';
                $msg = 'You have received a new order #'.$last_id;

                if(!empty($user->fcmToken))
                {

                    $this->firebase->sendNotification(
                        $user->fcmToken,
                        $title,
                        $msg,
                        [
                            'order_id' => (string)$last_id,
                            'status'   => '0'
                        ]
                    );

                }

                $n_data = array(
                    "user_id"=>$user_id,
                    "order_id"=>$last_id,
                    "title"=>$title,
                    "message"=>$msg,
                    "msg_type"=>'order',
                    "created_at"=>date('Y-m-d H:i:s')
                );

                $this->Api->insert_record('notifications',$n_data);

                echo json_encode(['code'=>200,'status' => true,'message' => 'Order done successfully.','body'=>array("order_id"=>$last_id)]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function order_history() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post["user_id"];
            $order_status = $post["order_status"];
            $status_arr = explode(',', $order_status);
            $pageNo = $post["pageNo"];
            //echo $user_id;die;
            
            $result = $this->Api->get_order_history($user_id,$pageNo,$status_arr);
            $countTotalRecord = $this->Api->count_order_history($user_id,$status_arr);

            if(!empty($result)){

                foreach ($result as $key => $value) {

                    $items = $this->Api->get_result_record_arr('*','order_items_details',array('user_order_details_id'=>$value['id']));
                    
                    foreach ($items as $key1 => $value1) {
                       $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value1['items_id']));

                       $items[$key1]['item_iamge'] = $items_image;
                    }

                    $result[$key]['items'] = $items;
                    
                }

                echo json_encode(['code'=>200,'status' => true,'message' => 'Order history fetched successfully.','baseUrl'=>base_url('upload/img'),'countTotalRecord'=>$countTotalRecord,'body'=>$result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function order_details() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $order_id = $post["order_id"];
           
            $result = $this->Api->get_single_record('user_order_details',array('id'=>$order_id));
        
            if(!empty($result)){

                    $customerData = $this->Api->get_single_record('tbl_user',array('id'=>$result['user_id']));
                    $merchantData = $this->Api->get_single_record('tbl_user',array('id'=>$result['merchant_id']));
                    
                    $items = $this->Api->get_result_record_arr('*','order_items_details',array('user_order_details_id'=>$order_id));
                    
                    foreach ($items as $key1 => $value1) {
                       $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value1['items_id']));

                       $items[$key1]['item_iamge'] = $items_image;
                    }

                    $result['items'] = $items;
                    $result['customerData'] = array('id'=>$customerData['id'],'name'=>$customerData['f_name'],'mobile'=>$customerData['mobile'],'image'=>$customerData['image']);
                    $result['merchantData'] = array('id'=>$merchantData['id'],'name'=>$merchantData['f_name'],'mobile'=>$merchantData['mobile'],'address'=>$merchantData['address'],'image'=>$merchantData['image']);
                    

                echo json_encode(['code'=>200,'status' => true,'message' => 'Order details fetched successfully','baseUrl'=>base_url('upload/img'),'body'=>$result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function add_review() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post["user_id"];
            $merchant_id = $post["merchant_id"];
            $rating = $post["rating"];
            $content = $post["content"];
            $order_id = $post["order_id"];

            // $check_record = $this->Api->check_record('review_tbl',array('user_id'=>$user_id,'merchant_id'=>$merchant_id));
            $check_record = $this->Api->check_record('review_tbl',array('order_id'=>$order_id));

            if(!empty($check_record)){
                echo json_encode(['code'=>400,'status' => false,'message' => 'You already send review.','body'=>(object)[]]);
                return;
            }

            $arr = array(
                "order_id"=>$order_id,
                "user_id"=>$user_id,
                "merchant_id"=>$merchant_id,
                "rating"=>$rating,
                "content"=>$content,
                "review_date"=>date('Y-m-d H:i:s'),
                "status"=>1
            );
           
            $row = $this->Api->insert_record('review_tbl',$arr);
        
            if($row){

                echo json_encode(['code'=>200,'status' => true,'message' => 'Review send successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function contact_us() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
           
            $row = $this->Api->get_single_record('conact_table',array('status'=>1),'id,wel1,address,email,facebook,youtube,instagram,linkdin');
        
            if($row){

                echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$row]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function contact_enquiry() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $this->input->post('user_id');
            $message = $this->input->post('message');
            $subject = $this->input->post('subject');
            $agent = $this->input->post('agent');
            $question_id = $this->input->post('question_id');
            

            $arr = array(
                "user_id"=>$user_id,
                "message"=>$message,
                "subject"=>$subject,
                "agent"=>$agent,
                "contact_enquiry_question_id"=>$question_id,
                "created_at"=>date('Y-m-d H:i:s'),
            );


            if (!empty($_FILES['file']['name'])) {

                $config['upload_path'] = 'upload/img/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
                $config['max_size'] = 204800000; // 2MB max
                $config['file_name'] = 'profile_' . time(); // Generate unique file name

                $this->load->library('upload', $config);

                // Check if the image is uploaded successfully
                if (!$this->upload->do_upload('file')) {
                    // If upload fails, return the error message
                    $error = $this->upload->display_errors();
                    echo json_encode(['status' => 'error', 'message' => $error]);
                    return;
                }

                // Get uploaded image data
                $uploadData = $this->upload->data();
                
                // Update the user's profile image path in the database
               // $updateData = ['image' =>  $uploadData['file_name']];

                 $arr['file'] = $uploadData['file_name'];
                
            }
           
            $row = $this->Api->insert_record('contact_enquiry',$arr);
        
            if($row){

                echo json_encode(['code'=>200,'status' => true,'message' => 'Information send successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function live_campaign() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        // $headers = $this->input->get_request_header('Authorization');
        // if (!$headers) {
        //     echo json_encode(['status' => false, 'message' => 'Token is required']);
        //     return;
        // }

        // $token = str_replace('Bearer ', '', $headers);
        // $decoded_data = verify_jwt($token);

            $limit = $post['limit'];
            $pageNo = $post['pageNo'];
            $result = $this->Api->get_live_campaign($limit,$pageNo);

            if($result){
                echo json_encode(['code'=>200,'status' => true,'message'=>'live campaign fetched successfully.','baseUrl'=>base_url('upload/img'),'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message'=>'No record found.','baseUrl'=>base_url('upload/img'),'body'=>[]]);

            }

    }

    public function merchant_campaign() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        // $headers = $this->input->get_request_header('Authorization');
        // if (!$headers) {
        //     echo json_encode(['status' => false, 'message' => 'Token is required']);
        //     return;
        // }

        // $token = str_replace('Bearer ', '', $headers);
        // $decoded_data = verify_jwt($token);

            $id = $post['id'];
            $result = $this->Api->get_all_merchant_campaign($id);

            if($result){
                echo json_encode(['code'=>200,'status' => true,'message'=>'live campaign fetched successfully.','baseUrl'=>base_url('upload/img'),'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message'=>'No record found.','baseUrl'=>base_url('upload/img'),'body'=>[]]);

            }

    }


    public function merchent_details() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"]; 
            //$user = $this->db->get_where('tbl_user', ['id' => $decoded_data['id']])->row();
            $userDetails = $this->Api->get_single_record_byId($id);
            if($userDetails){
                $business_timing = $this->db->get_where('business_timing', ['user_id' => $id])->result_array();
                $shop_image = $this->db->get_where('merchant_shop_images', ['user_id' => $id])->result_array();
                $userDetails['business_timing']=$business_timing;
                $userDetails['shop_image']=$shop_image;
                echo json_encode(['code'=>200,'status' => true,'message'=>'Record found.','baseUrl'=>base_url('upload/img'),"body"=>$userDetails]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message'=>'No record found.','body'=>(object)[]]);
            }
            
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function businessCategory() {
        header('Content-Type: application/json');
        // Get raw POST data
        //$json = file_get_contents('php://input');

        // Decode JSON to PHP array
        ///$post = json_decode($json, true); // true = associative array
        //$email = $post['email'];

       $record = $this->db->select("id,name")->get_where('business_category', ['status' => 1])->result();

    //    $data = array(
    //     array("id"=>1,"name"=>"Flowers"),
    //     array("id"=>2,"name"=>"Restaurants"),
    //    );
        
        if ($record) {
            echo json_encode(['code'=>200,'status' => true,'message'=>'Business category fetched successfully.',"body"=>$record]); 
        } else {
            echo json_encode(['code'=>200,'status' => true,'message'=>'No record found.','body'=>[]]);
        }
    }

    public function state() {
        header('Content-Type: application/json');
        // Get raw POST data
        //$json = file_get_contents('php://input');

        // Decode JSON to PHP array
        ///$post = json_decode($json, true); // true = associative array
        //$email = $post['email'];

       $record = $this->db->select("id,name")->get_where('states', ['country_id'=>101,'status' => '1'])->result();

    //    $data = array(
    //     array("id"=>1,"name"=>"Flowers"),
    //     array("id"=>2,"name"=>"Restaurants"),
    //    );
        
        if ($record) {
            echo json_encode(['code'=>200,'status' => true,'message'=>'State fetched successfully.',"body"=>$record]);
        } else {
            echo json_encode(['code'=>200,'status' => true, 'message' => 'No record found.','body'=>[]]);
        }
    }

     public function city() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $state_id = $post['state_id'];

       $record = $this->db->select("id,name")->get_where('cities', ['state_id'=>$state_id,'status' => '1'])->result();

    //    $data = array(
    //     array("id"=>1,"name"=>"Flowers"),
    //     array("id"=>2,"name"=>"Restaurants"),
    //    );
        
        if ($record) {
            echo json_encode(['code'=>200,'status' => true,'message'=>'City fetched successfully.',"body"=>$record]);
        } else {
            echo json_encode(['code'=>200,'status' => true, 'message' => 'No record found.','body'=>[]]);
        }
    }

    public function upload_document() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

            // Set up the file upload config
        $config['upload_path'] = 'upload/img/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
        $config['max_size'] = 204800000; // 2MB max
        $config['file_name'] = 'profile_' . time(); // Generate unique file name

        $this->load->library('upload', $config);

        // Check if the image is uploaded successfully
        if (!$this->upload->do_upload('document_file')) {
            // If upload fails, return the error message
            $error = $this->upload->display_errors();
            echo json_encode(['code'=>400,'status' => false, 'message' => $error,'body'=>(object)[]]);
            return;
        }

        // Get uploaded image data
        $uploadData = $this->upload->data();
        
        // Update the user's profile image path in the database
        $key_val = $this->input->post('key_val');

        if($key_val=='fssai_doc'){
             $updateData = ['fssai_doc' =>  $uploadData['file_name']];
        }elseif($key_val=='merchant_identity'){
            $updateData = ['merchant_identity' =>  $uploadData['file_name']];
        }elseif($key_val=='pan_card'){
             $updateData = ['pan_card' =>  $uploadData['file_name']];
        }else{
            $updateData = ['other_doc' =>  $uploadData['file_name']];
        }
       
        
        $row = $this->Api->update_record('tbl_user', ['id' => $decoded_data['id']],$updateData);

        if($row){
            $userDetails = $this->Api->get_single_record_byId($decoded_data['id']);
            echo json_encode(['code'=>200,'status' => true, 'message' => 'Document uploaded successfully.','body'=>$userDetails]);
        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Sorry! Try again.','body'=>(object)[]]);
        }

        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }

    }

    public function create_items() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
        
        $itemName = $this->input->post('itemName');
        $itemDescription = $this->input->post('itemDescription');
        $category = $this->input->post('category');
        $numberOfItme = $this->input->post('numberOfItme');
        $price = $this->input->post('price');
        $pickupTimeFrom = $this->input->post('pickupTimeFrom');
        $pickupTimeTo = $this->input->post('pickupTimeTo');
        $ItemStatue = $this->input->post('ItemStatue');
        $superDiscount = $this->input->post('superDiscount');
        $sale_price = $this->input->post('sale_price');
        $discount = $this->input->post('discount');
        //$superDiscountPrice = $this->input->post('superDiscountPrice');
        $merchentId = $this->input->post('merchentId');
        $item_weight = ($this->input->post('item_weight') !== null && $this->input->post('item_weight') !== '')
    ? $this->input->post('item_weight')
    : 0.5;
    
    $tomorrow_status = $this->input->post('tomorrow_status');
    $pickupTomorrowTimeFrom = $this->input->post('pickupTomorrowTimeFrom');
    $pickupTomorrowTimeTo = $this->input->post('pickupTomorrowTimeTo');

        if($itemName==''){
             echo json_encode(['code'=>400,'status' => false, 'message' => 'Item name is required.','body'=>(object)[]]);
             return;
        }

        if($price==''){
             echo json_encode(['code'=>400,'status' => false, 'message' => 'Price is required.','body'=>(object)[]]);
             return;
        }

        $postData = array(
            "user_id"=>$merchentId,
            "itemName"=>$itemName,
            "itemDescription"=>$itemDescription,
            "category"=>$category,
            "numberOfItme"=>$numberOfItme,
            "price"=>$price,
            "pickupTimeFrom"=>$pickupTimeFrom,
            "pickupTimeTo"=>$pickupTimeTo,
            "ItemStatue"=>$ItemStatue,
            "superDiscount"=>$superDiscount,
            "sale_price"=>$sale_price,
            "discount"=>$discount,
            "items_weight"=>$item_weight,
            "tomorrow_status"=>$tomorrow_status,
            "created_at"=>date('Y-m-d H:i:s')
        );

        if($superDiscount){
            $postData['superDiscountPrice'] = $this->input->post('superDiscountPrice');
        }
        
        if($tomorrow_status=='1'){
            $postData['pickupTomorrowTimeFrom'] = $pickupTomorrowTimeFrom;
            $postData['pickupTomorrowTimeTo'] = $pickupTomorrowTimeTo;
            $postData['pickupTomorrowDate'] = date('Y-m-d', strtotime('+1 day'));
        }else{
            $postData['pickupTomorrowTimeFrom'] = '';
            $postData['pickupTomorrowTimeTo'] = '';
            $postData['pickupTomorrowDate'] = '';
        }
       
        
         $row = $this->Api->insert_record('items', $postData);

        if($row){

            $config['upload_path']   = 'upload/img/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 204800000; // 2MB per file
            $config['encrypt_name']  = TRUE;
            $this->load->library('upload', $config);

            $files = $_FILES;

            if(isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {

            $count = count($_FILES['images']['name']);
            $uploaded = [];
            for ($i = 0; $i < $count; $i++) {
                if (empty($files['images']['name'][$i])) continue;

                // repack single file for CI upload
                $_FILES['file']['name']     = $files['images']['name'][$i];
                $_FILES['file']['type']     = $files['images']['type'][$i];
                $_FILES['file']['tmp_name'] = $files['images']['tmp_name'][$i];
                $_FILES['file']['error']    = $files['images']['error'][$i];
                $_FILES['file']['size']     = $files['images']['size'][$i];

                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $data = $this->upload->data();
                    // $data['file_name'], $data['full_path'], etc.
                    //$uploaded[] = $data['file_name'];

                    // optional: insert to DB

                    $image_data = array(
                        "items_id"=>$row,
                        "image"=>$data['file_name'],
                        "created_at"=>date('Y-m-d H:i:s')
                    );

                    $this->db->insert('items_image', $image_data);

                } else {
                    // collect errors (or handle as you want)
                    $error[] = $this->upload->display_errors('', '');
                }
            }

        }



            $records = $this->Api->get_single_item($row);
            $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$row));
            $records['items_image']=$items_image;
            echo json_encode(['code'=>200,'status' => true, 'message' => 'Item created successfully','body'=>$records]);
        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Sorry! Try again.','body'=>(object)[]]);
        }

        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }

    }

    public function items_details() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

        $itemId = $post['itemId'];

        if($itemId==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Item id required.','body'=>(object)[]]);
            return;
        }
        $records = $this->Api->get_single_item($itemId);
        if($records){

            $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$itemId));
            $records['items_image']=$items_image;
            echo json_encode(['code'=>200,'status' => true, 'message' => 'Item fetched successfully.','body'=>$records]);
        }else{
            echo json_encode(['code'=>200,'status' => true, 'message' => 'No data found.','body'=>(object)[]]);
        }

        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }

    }

    public function edit_items() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
        
        $itemName = $this->input->post('itemName');
        $itemDescription = $this->input->post('itemDescription');
        $category = $this->input->post('category');
        $numberOfItme = $this->input->post('numberOfItme');
        $price = $this->input->post('price');
        $pickupTimeFrom = $this->input->post('pickupTimeFrom');
        $pickupTimeTo = $this->input->post('pickupTimeTo');
        $ItemStatue = $this->input->post('ItemStatue');
        $superDiscount = $this->input->post('superDiscount');
        //$superDiscountPrice = $this->input->post('superDiscountPrice');
        $merchentId = $this->input->post('merchentId');
        $itemId = $this->input->post('itemId');
        $sale_price = $this->input->post('sale_price');
        $discount = $this->input->post('discount');
        $item_weight = ($this->input->post('item_weight') !== null && $this->input->post('item_weight') !== '')
    ? $this->input->post('item_weight')
    : 0.5;
    
    $tomorrow_status = $this->input->post('tomorrow_status');
    $pickupTomorrowTimeFrom = $this->input->post('pickupTomorrowTimeFrom');
    $pickupTomorrowTimeTo = $this->input->post('pickupTomorrowTimeTo');

        if($itemName==''){
             echo json_encode(['code'=>400,'status' => false, 'message' => 'Item name is required.','body'=>(object)[]]);
             return;
        }

        if($price==''){
             echo json_encode(['code'=>400,'status' => false, 'message' => 'Price is required.','body'=>(object)[]]);
             return;
        }

        $postData = array(
            "user_id"=>$merchentId,
            "itemName"=>$itemName,
            "itemDescription"=>$itemDescription,
            "category"=>$category,
            "numberOfItme"=>$numberOfItme,
            "price"=>$price,
            "pickupTimeFrom"=>$pickupTimeFrom,
            "pickupTimeTo"=>$pickupTimeTo,
            "ItemStatue"=>$ItemStatue,
            "superDiscount"=>$superDiscount,
            "sale_price"=>$sale_price,
            "discount"=>$discount,
            "items_weight"=>$item_weight,
            "tomorrow_status"=>$tomorrow_status,
            "updated_at"=>date('Y-m-d H:i:s')
        );

        if($superDiscount){
            $postData['superDiscountPrice'] = $this->input->post('superDiscountPrice');
        }
        
        if($tomorrow_status=='1'){
            $postData['pickupTomorrowTimeFrom'] = $pickupTomorrowTimeFrom;
            $postData['pickupTomorrowTimeTo'] = $pickupTomorrowTimeTo;
            $postData['pickupTomorrowDate'] = date('Y-m-d', strtotime('+1 day'));
        }else{
            $postData['pickupTomorrowTimeFrom'] = '';
            $postData['pickupTomorrowTimeTo'] = '';
            $postData['pickupTomorrowDate'] = '';
        }
       
        
         $row = $this->Api->update_record('items',array("id"=>$itemId), $postData);

        if($row){



            $config['upload_path']   = 'upload/img/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 204800000; // 2MB per file
            $config['encrypt_name']  = TRUE;
            $this->load->library('upload', $config);

            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {

            $files = $_FILES;
            $count = count($_FILES['images']['name']);
            $uploaded = [];
            for ($i = 0; $i < $count; $i++) {
                if (empty($files['images']['name'][$i])) continue;

                // repack single file for CI upload
                $_FILES['file']['name']     = $files['images']['name'][$i];
                $_FILES['file']['type']     = $files['images']['type'][$i];
                $_FILES['file']['tmp_name'] = $files['images']['tmp_name'][$i];
                $_FILES['file']['error']    = $files['images']['error'][$i];
                $_FILES['file']['size']     = $files['images']['size'][$i];

                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $data = $this->upload->data();
                    // $data['file_name'], $data['full_path'], etc.
                    //$uploaded[] = $data['file_name'];

                    // optional: insert to DB

                    $image_data = array(
                        "items_id"=>$itemId,
                        "image"=>$data['file_name'],
                        "created_at"=>date('Y-m-d H:i:s')
                    );

                    $this->db->insert('items_image', $image_data);

                } else {
                    // collect errors (or handle as you want)
                    $error[] = $this->upload->display_errors('', '');
                }
            }

        }



            $records = $this->Api->get_single_item($itemId);
            $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$itemId));
            $records['items_image']=$items_image;
            echo json_encode(['code'=>200,'status' => true, 'message' => 'Item updated successfully.','body'=>$records]);
        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Sorry! Try again.','body'=>(object)[]]);
        }

        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }

    }

    public function delete_items_image() {
        header('Content-Type: application/json');

        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $imageId = $post['imageId'];
            //$itemsId = $post['itemsId'];
            $row = $this->Api->delete_record('items_image',array('id'=>$imageId));
            echo json_encode(['code'=>200,'status' => true,'message' => 'Image deleted.','body'=>(object)[]]);
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function itemsList() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post['pageNo'];
            $merchentId = $post['merchentId'];
            $superDiscount = $post['superDiscount'];

            $itemsData = $this->Api->get_items_list($merchentId,$superDiscount,$pageNo);
            $itemCountData = $this->Api->count_items_list($merchentId,$superDiscount);
            //print_r($itemCountData);die;
            $result = [];
            foreach ($itemsData as $key => $value) {
                $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value['id']));
                $result[$key] = $value;
                $result[$key]['items_image']=$items_image;
            }

            if($result){
                echo json_encode(['code'=>200,'status' => true,'baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => (object)[]]);
            }
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function list_of_review() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post['pageNo'];
            $merchentId = $post['merchentId'];

            $itemsData = $this->Api->get_review_list($merchentId,$pageNo);
            $itemCountData = $this->Api->count_review_list($merchentId);

            if($itemsData){
                echo json_encode(['code'=>200,'status' => true,'baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => $itemsData]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => (object)[]]);
            }
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }

    }

    public function upload_shop_images() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

            if (!empty($_FILES['shop_images']['name'][0])) {

            $filesCount = count($_FILES['shop_images']['name']);

            for ($i = 0; $i < $filesCount; $i++) {

                $_FILES['file']['name']     = $_FILES['shop_images']['name'][$i];
                $_FILES['file']['type']     = $_FILES['shop_images']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['shop_images']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['shop_images']['error'][$i];
                $_FILES['file']['size']     = $_FILES['shop_images']['size'][$i];

                $config['upload_path']   = 'upload/img/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 204800000;
                $config['encrypt_name']  = TRUE;

                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {

                    $uploadData = $this->upload->data();

                    $this->db->insert('merchant_shop_images', [
                        'user_id' => $decoded_data['id'],
                        'image_name'  => $uploadData['file_name'],
                        'created_at'=>date('Y-m-d H:i:s')
                    ]);
                }
            }
            echo json_encode(['code'=>200,'status' => true, 'message' => 'Image uploaded successfully.','body'=>(object)[]]);
        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Please select image.','body'=>(object)[]]);
        }

        }else{
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }

    }

    public function delete_items() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["items_id"];
            
            $row = $this->Api->delete_record('items',array("id"=>$id));

            if($row){
                $row = $this->Api->delete_record('items_image',array("items_id"=>$id));
                echo json_encode(['code'=>200,'status' => true,'message' => 'Item deleted successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    /*public function update_order_status_by_merchant() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["order_id"];
            $order_status = $post["order_status"];
            
            $row = $this->Api->update_record('user_order_details',array("id"=>$id),array('order_status'=>$order_status));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Order status updated successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }*/
    
    public function update_order_status_by_merchant() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["order_id"];
            $order_status = $post["order_status"];
            
            $row = $this->Api->update_record('user_order_details',array("id"=>$id),array('order_status'=>$order_status));

            if($row){

                $items_details = $this->Api->get_result_record('*','order_items_details',array("user_order_details_id"=>$id));

                if(in_array($order_status, ['2','4'])){
                    foreach ($items_details as $value) {
                        $qty_u = $value->qty;
                        $items_id = $value->items_id;
                        $this->db->set('numberOfItme', 'numberOfItme + '.$qty_u, FALSE)
                                 ->where('id', $items_id)
                                 ->update('items');
                    }
                }

                // if($order_status=='2'){

                //     foreach ($items_details as $key => $value) {
                //         $qty_u = $value->qty;
                //         $items_id = $value->items_id;
                //         $this->db->set('numberOfItme', 'numberOfItme + '.$qty_u, FALSE)
                //          ->where('id', $items_id)
                //          ->update('items');
                //     }

                // }else if($order_status=='4'){
                //     foreach ($items_details as $key => $value) {
                //         $qty_u = $value->qty;
                //         $items_id = $value->items_id;
                //         $this->db->set('numberOfItme', 'numberOfItme + '.$qty_u, FALSE)
                //          ->where('id', $items_id)
                //          ->update('items');
                //     }

                // }

                $order = $this->db->select('user_id')->from('user_order_details')->where('id', $id)->get()->row();

                $user = $this->db->select('fcmToken')->from('tbl_user')->where('id', $order->user_id)->get()->row();

                if($order_status=='1'){
                    $title = 'Order Accepted';
                    $msg = 'Your order #'.$id.' has been accepted.';
                }else if($order_status=='2'){
                    $title = 'Order Rejected';
                    $msg = 'Your order #'.$id.' has been rejected. by Merchent.';
                }else if($order_status=='3'){
                    $title = 'Order Completed';
                    $msg = 'Your order #'.$id.' has been completed.';
                }else if($order_status=='4'){
                    $title = 'Order Cancelled';
                    $msg = 'Your order #'.$id.' has been cancelled. by Merchent.';
                }else if($order_status=='5'){
                    $title = 'Order Preparation';
                    $msg = 'Your order #'.$id.' is being prepared.';
                }else{
                    $title = 'Order Update';
                    $msg = 'Order status updated.';
                }

                if(!empty($user->fcmToken))
                {

                    $this->firebase->sendNotification(
                        $user->fcmToken,
                        $title,
                        $msg,
                        [
                            'order_id' => (string)$id,
                            'status'   => (string)$order_status
                        ]
                    );

                }

                $n_data = array(
                    "user_id"=>$order->user_id,
                    "order_id"=>$id,
                    "title"=>$title,
                    "message"=>$msg,
                    "msg_type"=>'order',
                    "created_at"=>date('Y-m-d H:i:s')
                );

                $this->Api->insert_record('notifications',$n_data);


                echo json_encode(['code'=>200,'status' => true,'message' => $msg,'body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function get_merchant_order() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchant_id = $post["merchant_id"];
            $order_status = $post["order_status"];
            $status_arr = explode(',', $order_status);
            $pageNo = $post["pageNo"];
            $agent = $post["agent"];
            //echo $user_id;die;
            
            $result = $this->Api->get_merchant_order($merchant_id,$pageNo,$status_arr,$agent);
            $countTotalRecord = $this->Api->count_merchant_order($merchant_id,$status_arr,$agent);

            if(!empty($result)){

                foreach ($result as $key => $value) {

                    $items = $this->Api->get_result_record_arr('*','order_items_details',array('user_order_details_id'=>$value['id']));
                    
                    foreach ($items as $key1 => $value1) {
                       $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$value1['items_id']));

                       $items[$key1]['item_iamge'] = $items_image;
                    }

                    $result[$key]['items'] = $items;
                    
                }

                echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','baseUrl'=>base_url('upload/img'),'countTotalRecord'=>$countTotalRecord,'body'=>$result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No data found.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function merchant_registration() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
         
        $postData = $this->input->post();
       // print_r($postData);die;
        $storeName =  $postData['storeName'];
        $description =  $postData['description'];
        $category =  $postData['category'];
        $address =  $postData['address'];
        $cityId =  $postData['cityId'];
        $StateId =  $postData['StateId'];
        $pincode =  $postData['pincode'];
        $contactPerson =  $postData['contactPerson'];
        $phone = $postData['phone'];
        $email =  $postData['email'];
        $password =  $postData['password'];
        //$agent =  $post['agent'];
        $agent =  2;
        $deviceId =  $postData['deviceId'];
        $deviceType =  $postData['deviceType'];
        $gstnumber =  $postData['gstnumber'];
        $pannumber =  $postData['pannumber'];
        $businessTiming =  json_decode($postData['businessTiming'], true);
        $fcmToken =  $postData['fcmToken'];
        $lats =  $postData['lats'];
        $longs =  $postData['longs'];
        $bank_name =  $postData['bank_name'];
        $account_holder_name =  $postData['account_holder_name'];
        //echo $email;die;

        if($storeName==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Store name is required.','body'=>(object)[]]);
             return;
        }
        if($phone==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Phone number is required.','body'=>(object)[]]);
             return;
        }

        if($email==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Email is required.','body'=>(object)[]]);
             return;
        }
        if($password==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Password is required.','body'=>(object)[]]);
             return;
        }

        $user = $this->Api->check_record('tbl_user', ['mobile' => $phone]);
        $email_exist = $this->db->get_where('tbl_user', ['email' => $email])->row();

        if($user){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Phone number already exist.','body'=>(object)[]]);
            return;
        }
        if($email_exist){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Email already exist.','body'=>(object)[]]);
            return;
        }

        $config['upload_path']   = 'upload/img/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
        $config['max_size']      = 204800000;
        $config['encrypt_name']  = TRUE;
        $this->load->library('upload', $config);
       

            $postData = array(
                "f_name"=>$storeName,
                "description"=>$description,
                "category"=>$category,
                "address"=>$address,
                "city"=>$cityId,
                "state"=>$StateId,
                "zip"=>$pincode,
                "contactPerson"=>$contactPerson,
                "email"=>$email,
                "mobile"=>$phone,
                "password"=>md5($password),
                "agent"=>$agent,
                "deviceId"=>$deviceId,
                "deviceType"=>$deviceType,
                "gstnumber"=>$gstnumber,
                "pannumber"=>$pannumber,
                "fcmToken"=>$fcmToken,
                "lats"=>$lats,
                "longs"=>$longs,
                "bank_name"=>$bank_name,
                "account_holder_name"=>$account_holder_name,
                "status"=>'1',
                "created_date"=>date('Y-m-d H:i:s'),
            );

             /* ========= logo ========= */
            if (!empty($_FILES['logo']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('logo')) {
                     $postData['image'] = $this->upload->data('file_name');
                }
            }

            /* ========= FSSAI CERTIFICATE ========= */
            if (!empty($_FILES['fssai_certificate']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('fssai_certificate')) {
                     $postData['fssai_doc'] = $this->upload->data('file_name');
                }
            }

            /* ========= MERCHANT IDENTITY ========= */
            if (!empty($_FILES['merchant_identity']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('merchant_identity')) {
                    $postData['merchant_identity'] = $this->upload->data('file_name');
                } 
            }

            /* ========= PAN CARD ========= */
            if (!empty($_FILES['pan_card']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('pan_card')) {
                    $postData['pan_card'] = $this->upload->data('file_name');
                } 
            }

            /* ========= OTHER DOCUMENT ========= */
            if (!empty($_FILES['other_document']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('other_document')) {
                    $postData['other_doc'] = $this->upload->data('file_name');

                }
            }
            
            /* ========= trade licence  ========= */
            if (!empty($_FILES['trade_licence']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('trade_licence')) {
                    $postData['trade_licence'] = $this->upload->data('file_name');

                }
            }
            

            $row = $this->Api->insert_record('tbl_user', $postData);
            if($row){

                if (!empty($_FILES['shop_images']['name'][0])) {

                    $filesCount = count($_FILES['shop_images']['name']);

                    for ($i = 0; $i < $filesCount; $i++) {

                        $_FILES['file']['name']     = $_FILES['shop_images']['name'][$i];
                        $_FILES['file']['type']     = $_FILES['shop_images']['type'][$i];
                        $_FILES['file']['tmp_name'] = $_FILES['shop_images']['tmp_name'][$i];
                        $_FILES['file']['error']    = $_FILES['shop_images']['error'][$i];
                        $_FILES['file']['size']     = $_FILES['shop_images']['size'][$i];

                        

                         $this->upload->initialize($config);

                        if ($this->upload->do_upload('file')) {

                            $uploadData = $this->upload->data();

                            $this->db->insert('merchant_shop_images', [
                                'user_id' => $row,
                                'image_name'  => $uploadData['file_name'],
                                'created_at'=>date('Y-m-d H:i:s')
                            ]);
                        }
                    }
                    //echo json_encode(['status' => true, 'message' => 'Image uploaded.']);
                }


                foreach($businessTiming as $list){

                    $timing_arr = array(
                        "user_id"=>$row,
                        "day"=>$list['day'],
                        "from_timing"=>$list['timing']['from'],
                        "to_timing"=>$list['timing']['to'],
                        "created_at"=>date('Y-m-d H:i:s'),
                    );

                    $this->Api->insert_record('business_timing', $timing_arr);

                }
                $otp = generate_otp(6);
                $otp_data = ['phone' => $email, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
                $this->db->replace('otp_verification', $otp_data);
                send_otp_email($email, $otp); 
                $userDetails = $this->Api->get_single_record_byId($row);
                echo json_encode(['code'=>200,'status' => true, 'message' => 'We have sent OTP to your email id.Please verify First.','body'=>$userDetails]);
            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }

        
    }

    public function today_sale() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post['user_id'];
            $agent = $post['agent'];
           
            $today_sale = $this->Api->get_today_sale($id,$agent);
            $food_saved = $this->Api->get_weekly_qty($id,$agent); 

            $result = array(
                'today_sale' => $today_sale,
                'food_saved_in_week' => $food_saved
            );
        
            echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$result]);
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function add_campaign() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $decoded_data['id'];

        $postData = $this->input->post();
       // print_r($postData);die;
        $title =  $postData['title'];
        $description =  $postData['description'];
        $start_date =  $postData['start_date'];
        $end_date =  $postData['end_date'];
        $status =  $postData['status'];
        //$price =  $postData['price'];
        $promotion_plans_id =  $postData['promotion_plans_id'];
        $transaction_id =  $postData['transaction_id'];
        $transaction_status =  $postData['transaction_status'];
        $payment_order_id =  $postData['payment_order_id'];

        if($title==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'title name is required.','body'=>(object)[]]);
             return;
        }
        if($start_date==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Start date is required.','body'=>(object)[]]);
             return;
        }

        if($end_date==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'End date is required.','body'=>(object)[]]);
             return;
        }
        // if($price==''){
        //     echo json_encode(['code'=>400,'status' => false, 'message' => 'Price is required.','body'=>(object)[]]);
        //      return;
        // }
        
        if($promotion_plans_id==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Please select promotion plans.','body'=>(object)[]]);
             return;
        }

       

        $config['upload_path']   = 'upload/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 204800000;
        $config['encrypt_name']  = TRUE;
        $this->load->library('upload', $config);
       

            $postData = array(
                "user_id"=>$id,
                "title"=>$title,
                "description"=>$description,
                "start_date"=>$start_date,
                "end_date"=>$end_date,
                "status"=>$status,
                "promotion_plans_id"=>$promotion_plans_id,
                "transaction_id"=>$transaction_id,
                "transaction_status"=>$transaction_status,
                "payment_order_id"=>$payment_order_id,
                "created_at"=>date('Y-m-d H:i:s'),
            );

             /* ========= logo ========= */
            if (!empty($_FILES['image']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('image')) {
                     $postData['image'] = $this->upload->data('file_name');
                }
            }

            

            $row = $this->Api->insert_record('campaign', $postData);
            if($row){
                
                $plan = $this->Api->get_single_record('promotion_plans', array('id' => $promotion_plans_id));

                $postData1 = array(
                    "campaign_id"=>$row,
                    "promotion_plans_id"=>$promotion_plans_id,
                    "plan_name"=>$plan['name'],
                    "plan_price"=>$plan['price'],
                    "no_of_days"=>$plan['no_of_days'],
                    "description"=>$plan['description'],
                    "created_at"=>date('Y-m-d H:i:s'),
                );

                $this->Api->insert_record('merchant_campaign_buy_plan', $postData1);
                
                echo json_encode(['code'=>200,'status' => true, 'message' => 'Campaign added sucessfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }
           
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
         
        
    }

    public function campaingn_details() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post['campaign_id'];
           
            $record = $this->Api->get_campaingn_details($id);

            if(!empty($record)){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$record]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'No record found.','body'=>(object)[]]);
            }
        
            
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function edit_campaign() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchant_id = $decoded_data['id'];

        $postData = $this->input->post();
       // print_r($postData);die;
        $id =  $postData['campaign_id'];
        $title =  $postData['title'];
        $description =  $postData['description'];
        //$start_date =  $postData['start_date'];
        //$end_date =  $postData['end_date'];
        $status =  $postData['status'];
        //$price =  $postData['price'];
        //$promotion_plans_id =  $postData['promotion_plans_id'];


        if($title==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'title name is required.','body'=>(object)[]]);
             return;
        }
        // if($start_date==''){
        //     echo json_encode(['code'=>400,'status' => false, 'message' => 'Start date is required.','body'=>(object)[]]);
        //      return;
        // }

        // if($end_date==''){
        //     echo json_encode(['code'=>400,'status' => false, 'message' => 'End date is required.','body'=>(object)[]]);
        //      return;
        // }
        // if($price==''){
        //     echo json_encode(['code'=>400,'status' => false, 'message' => 'Price is required.','body'=>(object)[]]);
        //      return;
        // }
        
        // if($promotion_plans_id==''){
        //     echo json_encode(['code'=>400,'status' => false, 'message' => 'Please select promotion plans.','body'=>(object)[]]);
        //      return;
        // }

       

        $config['upload_path']   = 'upload/img/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 204800000;
        $config['encrypt_name']  = TRUE;
        $this->load->library('upload', $config);
       

            $postData = array(
                "user_id"=>$merchant_id,
                "title"=>$title,
                "description"=>$description,
                //"start_date"=>$start_date,
                //"end_date"=>$end_date,
                "status"=>$status,
                //"promotion_plans_id"=>$promotion_plans_id,
                "updated_at"=>date('Y-m-d H:i:s'),
            );

             /* ========= logo ========= */
            if (!empty($_FILES['image']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('image')) {
                     $postData['image'] = $this->upload->data('file_name');
                }
            }

            

            $row = $this->Api->update_record('campaign',array('id'=>$id),$postData);
            if($row){
                echo json_encode(['code'=>200,'status' => true, 'message' => 'Campaign updated sucessfully.','body'=>(object)[]]);

            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }
           
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
         
        
    }

    public function delete_campaign() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["campaign_id"];
            
            $row = $this->Api->delete_record('campaign',array("id"=>$id));


            if($row){
               
                echo json_encode(['code'=>200,'status' => true,'message' => 'Campaign deleted','body'=>(object)[]]);

            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function campaignList() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post['pageNo'];
            $merchentId = $post['merchentId'];
            $agent = $post['agent'];

            $result = $this->Api->get_campaign_list($merchentId,$pageNo,$agent);
            $itemCountData = $this->Api->count_campaign_list($merchentId,$agent);

            if($result){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Campaign list fetched successfully.','baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]);
            }
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function payout_history() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchentId = $post['merchentId'];
            $from_date = $post['from_date'];
            $to_date = $post['to_date'];
            $agent = $post['agent'];

            $result = $this->Api->get_payout($merchentId,$from_date, $to_date,$agent);

            if($result){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Payout history fetched successfully.','baseUrl'=>base_url('upload/img'),'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]);
            }
            
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function analytics() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchentId = $post['merchentId'];
            $year  = ($post['year']=='') ? date('Y') : $post['year'];

            $result = $this->Api->get_monthly_revenue($merchentId,$year);
            $impact = $this->Api->get_environmental_impact($merchentId);

            $combined = array_merge($result, $impact);
            
            if($combined){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Analytics fetched successfully.','baseUrl'=>base_url('upload/img'),'body' => $combined]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]);
            }
            
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    

    public function master_api() {
        header('Content-Type: application/json');
        // Get raw POST data
        //$json = file_get_contents('php://input');

        // Decode JSON to PHP array
        ///$post = json_decode($json, true); // true = associative array
        //$email = $post['email'];

       $state = $this->db->select("id,name")->get_where('states', ['country_id'=>101,'status' => '1'])->result();
       $business_category = $this->db->select("id,name")->get_where('business_category', ['status' => 1])->result();
       $data = array(
        "state"=>$state,
        "business_category"=>$business_category
       );
        
        if ($data) {
            echo json_encode(['code'=>200,'status' => true,'message'=>'Record found.','body'=>$data]);
        } else {
            echo json_encode(['code'=>200,'status' => true,'message'=>'No record found.','body'=>[]]);
        }
    }

    public function weekly_sales() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchentId = $post['merchentId'];

            $result = $this->Api->get_weekly_sales($merchentId);
            
            if($result){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Weekly sales fetched successfully.','baseUrl'=>base_url('upload/img'),'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]); 
            }
            
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function manage_merchant() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $search = $post["search"];
            $verify_status = $post["verify_status"];
            $pageNo = $post["pageNo"];
            //echo $user_id;die;
            
            $result = $this->Api->get_merchant($pageNo,$verify_status,$search);
            $countTotalRecord = $this->Api->count_merchant($verify_status,$search); 

            if(!empty($result)){


                echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','countTotalRecord'=>$countTotalRecord,'data'=>$result]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'No record found.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function update_qty() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post["user_id"];
            $items_id = $post["items_id"];
            $type = $post["type"];
            //$qty = $post["qty"];

            // Get stock
            $item = $this->db->get_where('items', ['id'=>$items_id])->row_array();
            if(!$item){
                echo json_encode(['code'=>400,'status' => false,'message' => 'Item not found.','body'=>(object)[]]);
                return;
            }
            $totalQty = $item['numberOfItme'];

            // Get current qty
            $cart = $this->db->get_where('add_to_cart', [
                'user_id'=>$user_id,
                'items_id'=>$items_id
            ])->row_array();

            if(!$cart){
                echo json_encode(['code'=>400,'status' => false,'message' => 'Item not in cart.','body'=>(object)[]]);
                return;
            }

            $new_qty = $cart['qty'];

            if($type == 'increase'){
                $new_qty++;
                if($new_qty > $totalQty){
                    echo json_encode(['code'=>400,'status' => false,'message' => 'No more quantity available.','body'=>(object)[]]);
                    return;
                }
            }

            if($type == 'decrease'){
                $new_qty--;
                if($new_qty < 1){
                
                    echo json_encode(['code'=>400,'status' => false,'message' => 'Minimum qty is 1.','body'=>(object)[]]);
                    return;
                }
            }

            $this->db->update('add_to_cart', ['qty'=>$new_qty], [
                'user_id'=>$user_id,
                'items_id'=>$items_id
            ]);

            echo json_encode(['code'=>200,'status' => true,'message' => 'Qty updated','body'=>(object)[]]);

      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function update_verify_status() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            $verify_status = $post["verify_status"];
            
            $row = $this->Api->update_record('tbl_user',array("id"=>$id),array('active'=>$verify_status,'email_verify'=>'1'));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Status updated.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function delete_account() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];

            if($id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
                return;
            }

            $check_id = $this->Api->check_record('tbl_user', ['id' => $id]);
            if(!$check_id){
                
                echo json_encode(['code'=>400,'status' => false, 'message' => 'No user exist.','body'=>(object)[]]);
                return;
            }
            
            $row = $this->Api->delete_record('tbl_user',array("id"=>$id));
           // $row = $this->Api->update_record('tbl_user',array("id"=>$id),array('is_delete'=>1));

            if($row){
                //$userDetails = $this->Api->get_user_details($id);
                echo json_encode(['code'=>200,'status' => true,'message' => 'Account deleted successfully.']);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something went wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function change_password() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            $old_password = $post["old_password"];
            $new_password = $post["new_password"];
            $confirm_password = $post["confirm_password"];

            if($id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
                return;
            }

            if($old_password==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Old password is required.','body'=>(object)[]]);
                return;
            }

            if($new_password==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'New password is required.','body'=>(object)[]]);
                return;
            }

            if($confirm_password==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Confirm password is required.','body'=>(object)[]]);
                return;
            }

            if($new_password!=$confirm_password){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Confirm password does not match.','body'=>(object)[]]);
                return;
            }

            $user = $this->db->get_where('tbl_user', array("id"=>$id))->row();
            if($user->password != md5($old_password)){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Old password does not match.','body'=>(object)[]]);
                return;
            }
            
            $row = $this->Api->update_record('tbl_user',array("id"=>$id),array('password'=>md5($new_password)));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Password changed successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something went wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function edit_profile() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $this->input->post('user_id');
            $name = $this->input->post('name');
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            

            $arr = array(
                "f_name"=>$name,
                "email"=>$email,
                "mobile"=>$phone,
                "updated_date"=>date('Y-m-d H:i:s'),
            );


            if (!empty($_FILES['file']['name'])) {

                $config['upload_path'] = 'upload/img/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
                $config['max_size'] = 204800000; // 2MB max
                $config['file_name'] = 'profile_' . time(); // Generate unique file name

                $this->load->library('upload', $config);

                // Check if the image is uploaded successfully
                if (!$this->upload->do_upload('file')) {
                    // If upload fails, return the error message
                    $error = $this->upload->display_errors();
                    echo json_encode(['status' => 'error', 'message' => $error]);
                    return;
                }

                // Get uploaded image data
                $uploadData = $this->upload->data();
                
                // Update the user's profile image path in the database
               // $updateData = ['image' =>  $uploadData['file_name']];

                 $arr['image'] = $uploadData['file_name'];
                
            }
           
            $row = $this->Api->update_record('tbl_user',array("id"=>$user_id),$arr);
        
            if($row){
                $userDetails = $this->Api->get_user_details($user_id);

                echo json_encode(['code'=>200,'status' => true,'message' => 'Profile updated successfully.','body'=>$userDetails]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function get_referral() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            

            if($id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
                return;
            }


            $user = $this->db->get_where('tbl_user', array("id"=>$id))->row();
            if(!$user){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'User not found.','body'=>(object)[]]);
                return;
            }

            $message = "Join SastaKhana & save money!\n\n" .
               "Use my referral code: {$user->referral_code}\n\n" .
               "Download now: https://yourapp.com";
            

            
            echo json_encode(['code'=>200,'status' => true,'message' => 'Your referral code.','referral_code' => $user->referral_code,'share_text' => $message,'body'=>(object)[]]);
           
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function customer_review() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            

            if($id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
                return;
            }


             $row = $this->Api->get_reviews_by_merchant($id);
            
            if($row){

                echo json_encode(['code'=>200,'status' => true,'message' => 'Customer reviews.','body'=>$row]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'No reviews found.','body'=>(object)[]]);
            }

      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function get_coupons() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post["pageNo"];
            

            // if($id==''){
            //     echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
            //     return;
            // }


            //$row = $this->Api->get_coupons();
            $result = $this->Api->get_coupons_list($pageNo);
           $itemCountData = $this->Api->count_coupon_list();
            
            
            if($result){
               
               echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','totalItems'=>$itemCountData,'body'=>$result]);
            }else{
                 echo json_encode(['code'=>400,'status' => false, 'message' => 'No record found.','body'=>(object)[]]);

            }

      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function add_coupon() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

             if($post['coupon_code']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Coupon code is required.','body'=>(object)[]]);
                return;
            }

            if($post['title']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Titel is required.','body'=>(object)[]]);
                return;
            }


            if($post['coupon_type']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Coupon type is required.','body'=>(object)[]]);
                return;
            }

            if($post['total_apply_amount']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Total apply amount is required.','body'=>(object)[]]);
                return;
            }

            if($post['discount']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Discount is required.','body'=>(object)[]]);
                return;
            }

            if($post['start_date']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Start date is required.','body'=>(object)[]]);
                return;
            }

            if($post['end_date']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'End date is required.','body'=>(object)[]]);
                return;
            }
            

            $arr = [
                'coupon_code' => $post['coupon_code'],
                'title' => $post['title'],
                'description' => $post['description'],
                'coupon_type' => $post['coupon_type'],
                'total_apply_amount' => $post['total_apply_amount'],
                'discount' => $post['discount'],
                'start_date' => $post['start_date'],
                'end_date' => $post['end_date'],
                'created_at' => date('Y-m-d H:i:s')
            ];

             $check_record = $this->Api->check_record('coupon',array('coupon_code'=>$post['coupon_code']));

            if(!empty($check_record)){
                echo json_encode(['code'=>400,'status' => false,'message' => 'Coupon code already exists.','body'=>(object)[]]);
                return;
            }
           
            $row = $this->Api->insert_record('coupon',$arr);
        
            if($row){

                echo json_encode(['code'=>200,'status' => true,'message' => 'Coupon added successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function edit_coupon() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

            if($post['id']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
                return;
            }   

            if($post['coupon_code']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Coupon code is required.','body'=>(object)[]]);
                return;
            }

            if($post['title']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Titel is required.','body'=>(object)[]]);
                return;
            }


            if($post['coupon_type']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Coupon type is required.','body'=>(object)[]]);
                return;
            }

            if($post['total_apply_amount']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Total apply amount is required.','body'=>(object)[]]);
                return;
            }

            if($post['discount']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Discount is required.','body'=>(object)[]]);
                return;
            }

            if($post['start_date']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Start date is required.','body'=>(object)[]]);
                return;
            }

            if($post['end_date']==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'End date is required.','body'=>(object)[]]);
                return;
            }
            

            $arr = [
                'coupon_code' => $post['coupon_code'],
                'title' => $post['title'],
                'description' => $post['description'],
                'coupon_type' => $post['coupon_type'],
                'total_apply_amount' => $post['total_apply_amount'],
                'discount' => $post['discount'],
                'start_date' => $post['start_date'],
                'end_date' => $post['end_date'],
                'updated_at' => date('Y-m-d H:i:s')
            ];

            
           
            $row = $this->Api->update_record('coupon',array('id'=>$post['id']),$arr); 
        
            if($row){

                echo json_encode(['code'=>200,'status' => true,'message' => 'Coupon updated successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function delete_coupon() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            
            $row = $this->Api->delete_record('coupon',array("id"=>$id));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Coupon deleted successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function apply_coupon() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post["user_id"];
            $coupon_code = $post["coupon_code"];
            $total_amount = $post["total_amount"];
            
            $coupon = $this->Api->get_single_record('coupon',array("coupon_code"=>$coupon_code));

            if(!$coupon){
                echo json_encode(['code'=>400,'status' => false,'message' => 'Coupon not found.','body'=>(object)[]]);
                return;
            }
            if($coupon['total_apply_amount'] > $total_amount){
                echo json_encode(['code'=>400,'status' => false,'message' => 'Coupon not allowed for this amount.','body'=>(object)[]]);
                return;
            }

            if($coupon['coupon_type']=='2'){
                $discount = $total_amount * $coupon['discount'] / 100;
            }else{
                $discount = $coupon['discount'];
            }

            $arr = [
                'user_id' => $user_id,
                'coupon_id' => $coupon['id'],
                'discount' => $discount,
                'coupon_status' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $row = $this->Api->insert_record('coupon_apply',$arr);

            if($row){
                $arr2 = [
                    'total_discount' => $discount,
                    'total_amount' => $total_amount,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $row2 = $this->Api->insert_record('coupon_apply',$arr);
                echo json_encode(['code'=>200,'status' => true,'message' => 'Coupon applied successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    // public function report() {
    //     header('Content-Type: application/json');
    //     // Get raw POST data
    //     $json = file_get_contents('php://input');
    //     // Decode JSON to PHP array
    //     $post = json_decode($json, true); // true = associative array

    //     $headers = $this->input->get_request_header('Authorization');
    //     if (!$headers) {
    //         echo json_encode(['status' => false, 'message' => 'Token is required']);
    //         return;
    //     }

    //     $token = str_replace('Bearer ', '', $headers);
    //     $decoded_data = verify_jwt($token);

    //     if ($decoded_data) {
            
    //         // Revenue
    //         $current = $this->db->query("SELECT IFNULL(SUM(payment),0) total FROM user_order_details 
    //         WHERE order_status=3 AND MONTH(order_date)=MONTH(CURDATE())")->row()->total;

    //         $last = $this->db->query("SELECT IFNULL(SUM(payment),0) total FROM user_order_details 
    //         WHERE order_status=3 AND MONTH(order_date)=MONTH(CURDATE()-INTERVAL 1 MONTH)")->row()->total;

    //         $revenue_growth = ($last > 0) ? (($current - $last)/$last)*100 : 0;

    //         // Active users
    //         $current_users = $this->db->query("SELECT COUNT(id) total FROM tbl_user 
    //         WHERE status=1 AND MONTH(created_date)=MONTH(CURDATE())")->row()->total;

    //         $last_users = $this->db->query("SELECT COUNT(id) total FROM tbl_user 
    //         WHERE status=1 AND MONTH(created_date)=MONTH(CURDATE()-INTERVAL 1 MONTH)")->row()->total;

    //         $user_growth = ($last_users > 0) ? (($current_users - $last_users)/$last_users)*100 : 0;

    //         // Quarterly chart
    //         $chart = $this->db->query("
    //         SELECT CONCAT(YEAR(created_date),'-Q',QUARTER(created_date)) label, COUNT(id) total
    //         FROM tbl_user
    //         GROUP BY YEAR(created_date), QUARTER(created_date)
    //         ORDER BY YEAR(created_date), QUARTER(created_date)
    //         ")->result();
            
    //          $result = $this->Api->get_monthly_revenue($merchentId='',$year='');

    //         echo json_encode([
    //             "status" => true,
    //             "message" => "Report generated successfully",
    //         "revenue" => [
    //             "current" => $current,
    //             "last" => $last,
    //             "growth_percent" => round($revenue_growth,2)
    //         ],
    //         "active_users" => [
    //             "current" => $current_users,
    //             "last" => $last_users,
    //             "growth_percent" => round($user_growth,2)
    //         ],
    //         "quarterly_growth" => $chart,
    //         "monthly_revenue"=>$result['monthly_revenue']
    //         ]);
            
            
    //     } else {
    //         echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
    //     }
    // }
    
    public function report()
    {
        header('Content-Type: application/json');

        $json = file_get_contents('php://input');
        $post = json_decode($json, true);

        $headers = $this->input->get_request_header('Authorization');

        if (!$headers) {
            echo json_encode([
                'status' => false,
                'message' => 'Token is required'
            ]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if (!$decoded_data) {
            echo json_encode([
                'status' => false,
                'message' => 'Invalid or expired token'
            ]);
            return;
        }

        // ================= Revenue =================

        $current = $this->db->query("
            SELECT IFNULL(SUM(payment),0) AS total
            FROM user_order_details
            WHERE order_status = '3'
            AND order_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
            AND order_date < DATE_FORMAT(CURDATE() + INTERVAL 1 MONTH, '%Y-%m-01')
        ", [3])->row()->total;

        $last = $this->db->query("
            SELECT IFNULL(SUM(payment),0) AS total
            FROM user_order_details
            WHERE order_status = '3'
            AND order_date >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
            AND order_date < DATE_FORMAT(CURDATE(), '%Y-%m-01')
        ", [3])->row()->total;

        $revenue_growth = ($last > 0)
            ? (($current - $last) / $last) * 100
            : 0;

        // ================= Active Users =================
        
        $active_users = $this->db->query("
            SELECT COUNT(id) AS total
            FROM tbl_user
            WHERE status = '1'
            AND agent = '1'
        ", [1, 1])->row()->total;

        $current_users = $this->db->query("
            SELECT COUNT(id) AS total
            FROM tbl_user
            WHERE status = '1'
            AND agent = '1'
            AND created_date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
            AND created_date < DATE_FORMAT(CURDATE() + INTERVAL 1 MONTH, '%Y-%m-01')
        ", [1, 1])->row()->total;

        $last_users = $this->db->query("
            SELECT COUNT(id) AS total
            FROM tbl_user
            WHERE status = '1'
            AND agent = '1'
            AND created_date >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01')
            AND created_date < DATE_FORMAT(CURDATE(), '%Y-%m-01')
        ", [1, 1])->row()->total;

        $user_growth = ($last_users > 0)
            ? (($current_users - $last_users) / $last_users) * 100
            : 0;

        // ================= Quarterly Growth =================

        $chart = $this->db->query("
            SELECT
                CONCAT(YEAR(created_date), '-Q', QUARTER(created_date)) AS label,
                COUNT(id) AS total
            FROM tbl_user
            WHERE status = ?
            AND agent = ?
            GROUP BY YEAR(created_date), QUARTER(created_date)
            ORDER BY YEAR(created_date), QUARTER(created_date)
        ", [1, 1])->result();

        // ================= Monthly Revenue =================

        $result = $this->Api->get_monthly_revenue($merchentId='',$year='');

        // ================= Response =================

        echo json_encode([
            "status" => true,
            "message" => "Report generated successfully",

            "revenue" => [
                "current" => (float)$current,
                "last" => (float)$last,
                "growth_percent" => round($revenue_growth, 2)
            ],

            "active_users" => [
                "current" => (int)$active_users,
                "last" => (int)$last_users,
                "growth_percent" => round($user_growth, 2)
            ],

            "quarterly_growth" => $chart,

            "monthly_revenue" => $result['monthly_revenue']
        ]);
    }

     public function impact() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post['user_id'];
            $agent = $post['agent'];
           
            //$today_sale = $this->Api->get_today_sale($id,$agent);
           $result = $this->Api->get_environmental_impact($id,$agent); 
 
            // $result = array(
            //     //'today_sale' => $today_sale,
            //     'food_saved' => $food_saved,
            //     'meals' => $food_saved,
            //     'co2_reduced'=>0,
            //     'energy_saved'=>0
            // );
        
            echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$result]);
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function update_order_status_by_merchant_qr() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $unique_order_id = $post["unique_order_id"];
            $order_status = '3';
            
            $row = $this->Api->update_record('user_order_details',array("unique_order_id"=>$unique_order_id),array('order_status'=>$order_status));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Order status updated successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function items_weight() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        //$state_id = $post['state_id'];

       //$record = $this->db->select("id,name")->get_where('cities', ['state_id'=>$state_id,'status' => '1'])->result();

       $record = array(
        array("name"=>'Default',"value"=>"0.5"),
        array("name"=>'250 gm',"value"=>"250"),
        array("name"=>'500 gm',"value"=>"500"),
        array("name"=>'750 gm',"value"=>"750"),
        array("name"=>'1000 gm',"value"=>"1000")
       );
        
        if ($record) {
            echo json_encode(['code'=>200,'status' => true,'message'=>'Record found.',"data"=>$record]);
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'No record found.']);
        }
    }

     public function add_business_category() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $decoded_data['id'];

        //$postData = $this->input->post();
       // print_r($postData);die;
        $name =  $post['name'];
        $status =  $post['status'];
       

        if($name==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Name is required.','body'=>(object)[]]);
             return;
        }
        
            $postData = array(
                "name"=>$name,
                "status"=>$status,
                "created_at"=>date('Y-m-d H:i:s')
            );

            $row = $this->Api->insert_record('business_category', $postData);
            if($row){
                echo json_encode(['code'=>200,'status' => true, 'message' => 'Business category added sucessfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }
           
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
         
        
    }

    public function edit_business_category() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $decoded_data['id'];

        //$postData = $this->input->post();
       // print_r($postData);die;
        $id =  $post['id'];
        $name =  $post['name'];
        $status =  $post['status'];
       

        if($name==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Name is required.','body'=>(object)[]]);
             return;
        }

        if($id==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
             return;
        }
        
            $postData = array(
                "name"=>$name,
                "status"=>$status,
                "updated_at"=>date('Y-m-d H:i:s')
            );

            $row = $this->Api->update_record('business_category', array("id"=>$id), $postData);
            if($row){
                echo json_encode(['code'=>200,'status' => true, 'message' => 'Business category updated sucessfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }
           
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
         
        
    }

    public function delete_business_category() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $decoded_data['id'];

       // $postData = $this->input->post();
       // print_r($postData);die;
        $id =  $post['id'];
       

        if($id==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
             return;
        }
        
            $row = $this->Api->delete_record('business_category', array("id"=>$id));
            if($row){
                echo json_encode(['code'=>200,'status' => true, 'message' => 'Business category deleted sucessfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }
           
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
         
        
    }

    public function get_business_category_by_id() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $decoded_data['id'];

        //$postData = $this->input->post();
       // print_r($postData);die;
        $id =  $post['id'];
       

        if($id==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
             return;
        }
        
            $row = $this->Api->get_single_record('business_category', array("id"=>$id));
            if($row){
                echo json_encode(['code'=>200,'status' => true, 'message' => 'Record found.','body'=>$row]);
            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'No record found.','body'=>(object)[]]);
            }
           
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
         
        
    }

    public function business_category_list() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
           
            
            $result = $this->Api->get_business_category_list();
    
            if($result){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Business category list fetched successfully.','body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]);
            }
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function manage_finance_payment() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post['user_id'];
            $agent = $post['agent'];
           
            $today_sale = $this->Api->get_manage_finance_order_payment($id,$agent);
            $food_saved = $this->Api->get_manage_finance_campaign_payment($id,$agent); 

            $result = array(
                'order_payment' => $today_sale,
                'campaign_payment' => $food_saved
            );
        
            echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$result]);
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function support_center() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $agent = $post["agent"];
            $pageNo = $post["pageNo"];
            //echo $user_id;die;
            
            $result = $this->Api->get_support_center($pageNo,$agent);
            $countTotalRecord = $this->Api->count_support_center($agent);

            if(!empty($result)){

                echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'),'message' => 'Record found.','countTotalRecord'=>$countTotalRecord,'data'=>$result]);
            }else{
                echo json_encode(['status' => false,'message' => 'No record found.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }
    
    public function update_support_center_status_by_admin() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["id"];
            $status = $post["status"];

            if($id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Id is required.','body'=>(object)[]]);
                return;
            }

            if($status==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Status is required.','body'=>(object)[]]);
                return;
            }
            
            $row = $this->Api->update_record('contact_enquiry',array("id"=>$id),array('status'=>$status));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Query resolved successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    // forgot password
    public function forgot_password() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $email = $post['email'];
        
        if (!$email) {
            echo json_encode(["code"=>400,"status" => false, "message" => "Email is required","body"=>(object)[]]);
            return;
        }
       
        //$user = $this->db->get_where('tbl_user', ['mobile' => $phone])->row();

        $check_email = $this->Api->check_record('tbl_user', ['email' => $email]);

        if(!$check_email){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Email id not exist.','body'=>(object)[]]);
             
            return;
        }
        
        

            // Generate OTP
            $password = generate_password(8);
            $data['password'] = $password;
            //$otp_data = ['phone' => $email, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
            //$this->db->replace('otp_verification', $otp_data);

            $this->Api->update_record('tbl_user', array('email' => $email),array("password"=>md5($password)));

            //$html = '<h3>Your new password is : </h3>'.$password;

            $html = $this->load->view('reset_password', $data, true);

            send_email($email, $html); 
            //$token = generate_jwt(['id' => $user->id, 'email' => $user->email]);
            //echo json_encode(['code'=>200,'status' => true, 'otp' => $otp,'message'=>'your OTP','body'=>(object)[]]);
            echo json_encode(['code'=>200,'status' => true, 'message' => 'New password has been sent to your email id successfully.','body'=>(object)[]]);
        
    }
    
    public function contact_enquiry_question() {
        header('Content-Type: application/json');
        // Get raw POST data
        //$json = file_get_contents('php://input');

        // Decode JSON to PHP array
        ///$post = json_decode($json, true); // true = associative array
        //$email = $post['email'];

       $record = $this->db->select("id,title")->get_where('contact_enquiry_question', ['status' => '1'])->result();

    //    $data = array(
    //     array("id"=>1,"name"=>"Flowers"),
    //     array("id"=>2,"name"=>"Restaurants"),
    //    );
        
        if ($record) {
            echo json_encode(['code'=>200,'status' => true,'message'=>'Question fetched successfully.',"body"=>$record]);
        } else {
            echo json_encode(['code'=>200,'status' => true, 'message' => 'No record found.','body'=>[]]);
        }
    }
    
    public function promotion_plans() {
        header('Content-Type: application/json');
        // Get raw POST data
        //$json = file_get_contents('php://input');

        // Decode JSON to PHP array
        ///$post = json_decode($json, true); // true = associative array
        //$email = $post['email'];

       $record = $this->db->select("id,name,price,no_of_days,description")->get_where('promotion_plans', ['status' => '1'])->result();

    //    $data = array(
    //     array("id"=>1,"name"=>"Flowers"),
    //     array("id"=>2,"name"=>"Restaurants"),
    //    );
        
        if ($record) {
            echo json_encode(['code'=>200,'status' => true,'message'=>'Promotion plans fetched successfully.',"body"=>$record]);
        } else {
            echo json_encode(['code'=>200,'status' => true, 'message' => 'No record found.','body'=>[]]);
        }
    }

    public function update_campaign_status_by_admin() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $campaign_id = $post["campaign_id"];
            $status = $post["status"];

            if($campaign_id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'campaign id is required.','body'=>(object)[]]);
                return;
            }

            if($status==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Status is required.','body'=>(object)[]]);
                return;
            }
            
            $row = $this->Api->update_record('campaign',array("id"=>$campaign_id),array('approved_status'=>$status));

            if($row){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Status updated successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function campaignAdminList() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post['pageNo'];
            $approved_status = $post['approved_status'];
            $merchentId = '';
            $agent = '3';

            $result = $this->Api->get_campaign_list_admin($merchentId,$pageNo,$agent,$approved_status);
            $itemCountData = $this->Api->count_campaign_list_admin($merchentId,$agent,$approved_status);

            if($result){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Campaign list fetched successfully.','baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]);
            }
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function rate_your_experience() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post["user_id"];
            $rating = $post["rating"];
            $content = $post["content"];

             $check_record = $this->Api->check_record('rate_your_experience',array('user_id'=>$user_id));

            if(!empty($check_record)){
                echo json_encode(['code'=>400,'status' => false,'message' => 'You already rate your experience.','body'=>(object)[]]);
                return;
            }

            $arr = array(
                "user_id"=>$user_id,
                "rating"=>$rating,
                "review"=>$content,
                "created_at"=>date('Y-m-d H:i:s')
            );
           
            $row = $this->Api->insert_record('rate_your_experience',$arr);
        
            if($row){

                echo json_encode(['code'=>200,'status' => true,'message' => 'Your experience send successfully.','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Something wrong try again.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function get_rate_your_experience_by_admin() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post['pageNo'];

            $result = $this->Api->get_rate_your_experience_by_admin($pageNo);
            $itemCountData = $this->Api->count_rate_your_experience_by_admin();

            if($result){
                echo json_encode(['code'=>200,'status' => true,'message' => 'Record fetched successfully.','baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'body' => $result]);
            }else{
                echo json_encode(['code'=>200,'status' => true,'message' => 'No record found.','body'=>(object)[]]);
            }
            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function delete_shop_image() {
        header('Content-Type: application/json');

        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $imageId = $post['imageId'];
            //$itemsId = $post['itemsId'];
            $row = $this->Api->delete_record('merchant_shop_images',array('id'=>$imageId));
            echo json_encode(['code'=>200,'status' => true,'message' => 'Image deleted.','body'=>(object)[]]);
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function get_shop_image() {
        header('Content-Type: application/json');

        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchant_id = $post['merchant_id'];
            //$itemsId = $post['itemsId'];
            $row = $this->Api->get_result_record('*','merchant_shop_images',array('user_id'=>$merchant_id));
            echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$row]);
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function edit_merchant() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if(!$decoded_data){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
            return;
        }

         
        $postData = $this->input->post();
       // print_r($postData);die;

        $merchant_id =  $postData['merchant_id'];
        $storeName =  $postData['storeName'] ?? '';
        $description =  $postData['description'] ?? '';
        $category =  $postData['category'] ?? '';
        $address =  $postData['address'] ?? '';
        $cityId =  $postData['cityId'] ?? '';
        $StateId =  $postData['StateId'] ?? '';
        $pincode =  $postData['pincode'] ?? '';
        $contactPerson =  $postData['contactPerson'] ?? '';
        $phone = $postData['phone'] ?? '';
        //$email =  $postData['email'];
        //$password =  $postData['password'];
        //$agent =  $post['agent'];
        $agent =  2;
        $deviceId =  $postData['deviceId'] ?? '';
        $deviceType =  $postData['deviceType'] ?? '';
        $gstnumber =  $postData['gstnumber'] ?? '';
        $pannumber =  $postData['pannumber'] ?? '';
        //$businessTiming =  json_decode($postData['businessTiming'], true);
        $businessTiming =  isset($postData['businessTiming']) ? json_decode($postData['businessTiming'], true) : '';
        //$fcmToken =  $postData['fcmToken'];
        $lats =  $postData['lats'] ?? '';
        $longs =  $postData['longs'] ?? '';
        $bank_name =  $postData['bank_name'] ?? '';
        $account_holder_name =  $postData['account_holder_name'] ?? '';
        //echo $email;die;

        if($storeName==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Store name is required.','body'=>(object)[]]);
             return;
        }
        if($phone==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Phone number is required.','body'=>(object)[]]);
             return;
        }

        /*if($email==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Email is required.','body'=>(object)[]]);
             return;
        }
        if($password==''){
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Password is required.','body'=>(object)[]]);
             return;
        }*/

        $user = $this->Api->check_record('tbl_user', ['mobile' => $phone]);
        // $email_exist = $this->db->get_where('tbl_user', ['email' => $email])->row();

        // if($user){
        //     echo json_encode(['code'=>400,'status' => false, 'message' => 'Phone number already exist.','body'=>(object)[]]);
        //     return;
        // }
        // if($email_exist){
        //     echo json_encode(['code'=>400,'status' => false, 'message' => 'Email already exist.','body'=>(object)[]]);
        //     return;
        // }

        $config['upload_path']   = 'upload/img/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
        $config['max_size']      = 204800000;
        $config['encrypt_name']  = TRUE;
        $this->load->library('upload', $config);
       

            $postData = array(
                "f_name"=>$storeName,
                "description"=>$description,
                "category"=>$category,
                "address"=>$address,
                "city"=>$cityId,
                "state"=>$StateId,
                "zip"=>$pincode,
                "contactPerson"=>$contactPerson,
                //"email"=>$email,
                "mobile"=>$phone,
                //"password"=>md5($password),
                "agent"=>$agent,
                "deviceId"=>$deviceId,
                "deviceType"=>$deviceType,
                "gstnumber"=>$gstnumber,
                "pannumber"=>$pannumber,
                //"fcmToken"=>$fcmToken,
                "lats"=>$lats,
                "longs"=>$longs,
                "bank_name"=>$bank_name,
                "account_holder_name"=>$account_holder_name,
                //"status"=>'1',
                "updated_date"=>date('Y-m-d H:i:s'),
            );

             /* ========= logo ========= */
            if (!empty($_FILES['logo']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('logo')) {
                     $postData['image'] = $this->upload->data('file_name');
                }
            }

            /* ========= FSSAI CERTIFICATE ========= */
            /*if (!empty($_FILES['fssai_certificate']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('fssai_certificate')) {
                     $postData['fssai_doc'] = $this->upload->data('file_name');
                }
            }*/

            /* ========= MERCHANT IDENTITY ========= */
            /*if (!empty($_FILES['merchant_identity']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('merchant_identity')) {
                    $postData['merchant_identity'] = $this->upload->data('file_name');
                } 
            }*/

            /* ========= PAN CARD ========= */
            /*if (!empty($_FILES['pan_card']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('pan_card')) {
                    $postData['pan_card'] = $this->upload->data('file_name');
                } 
            }*/

            /* ========= OTHER DOCUMENT ========= */
            /*if (!empty($_FILES['other_document']['name'])) {

                $this->upload->initialize($config);

                if ($this->upload->do_upload('other_document')) {
                    $postData['other_doc'] = $this->upload->data('file_name');

                }
            }*/

            /* ========= trade licence  ========= */
            // if (!empty($_FILES['trade_licence']['name'])) {

            //     $this->upload->initialize($config);

            //     if ($this->upload->do_upload('trade_licence')) {
            //         $postData['trade_licence'] = $this->upload->data('file_name');

            //     }
            // }

            $row = $this->Api->update_record('tbl_user',array("id"=>$merchant_id), $postData);
            if($row){

                if (!empty($_FILES['shop_images']['name'][0])) {

                    $filesCount = count($_FILES['shop_images']['name']);

                    for ($i = 0; $i < $filesCount; $i++) {

                        $_FILES['file']['name']     = $_FILES['shop_images']['name'][$i];
                        $_FILES['file']['type']     = $_FILES['shop_images']['type'][$i];
                        $_FILES['file']['tmp_name'] = $_FILES['shop_images']['tmp_name'][$i];
                        $_FILES['file']['error']    = $_FILES['shop_images']['error'][$i];
                        $_FILES['file']['size']     = $_FILES['shop_images']['size'][$i];

                        

                         $this->upload->initialize($config);

                        if ($this->upload->do_upload('file')) {

                            $uploadData = $this->upload->data();

                            $this->db->insert('merchant_shop_images', [
                                'user_id' => $merchant_id,
                                'image_name'  => $uploadData['file_name'],
                                'created_at'=>date('Y-m-d H:i:s')
                            ]);
                        }
                    }
                    //echo json_encode(['status' => true, 'message' => 'Image uploaded.']);
                }

               if($businessTiming!=''){

                    $this->Api->delete_record('business_timing',array("user_id"=>$merchant_id));

                    foreach($businessTiming as $list){

                        $timing_arr = array(
                            "user_id"=>$merchant_id,
                            "day"=>$list['day'],
                            "from_timing"=>$list['timing']['from'],
                            "to_timing"=>$list['timing']['to'],
                            "created_at"=>date('Y-m-d H:i:s'),
                        );

                        $this->Api->insert_record('business_timing', $timing_arr);

                    }

                }

                //$otp = generate_otp(6);
                //$otp_data = ['phone' => $email, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
                //$this->db->replace('otp_verification', $otp_data);
                //send_otp_email($email, $otp); 
                $userDetails = $this->Api->get_single_record_byId($merchant_id);
                echo json_encode(['code'=>200,'status' => true, 'message' => 'Record updated successfully','body'=>$userDetails]);
            }else{
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Something wrong. please try again.','body'=>(object)[]]);
            }

        
    }
    
    public function order_cancel_by_customer() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["order_id"];
            $order_status = $post["order_status"];
            
            $row = $this->Api->update_record('user_order_details',array("id"=>$id),array('order_status'=>$order_status));

            if($row){

                $items_details = $this->Api->get_result_record('*','order_items_details',array("user_order_details_id"=>$id));

                if(in_array($order_status, ['2','4'])){
                    foreach ($items_details as $value) {
                        $qty_u = $value->qty;
                        $items_id = $value->items_id;
                        $this->db->set('numberOfItme', 'numberOfItme + '.$qty_u, FALSE)
                                 ->where('id', $items_id)
                                 ->update('items');
                    }
                }


                $order = $this->db->select('merchant_id')->from('user_order_details')->where('id', $id)->get()->row();

                $user = $this->db->select('fcmToken')->from('tbl_user')->where('id', $order->merchant_id)->get()->row();

                if($order_status=='1'){
                    $title = 'Order Accepted';
                    $msg = 'Your order #'.$id.' has been accepted.';
                }else if($order_status=='2'){
                    $title = 'Order Rejected';
                    $msg = 'Your order #'.$id.' has been rejected. by Merchent.';
                }else if($order_status=='3'){
                    $title = 'Order Completed';
                    $msg = 'Your order #'.$id.' has been completed.';
                }else if($order_status=='4'){
                    $title = 'Order Cancelled';
                    $msg = 'Your order #'.$id.' has been cancelled. by Customer.';
                }else if($order_status=='5'){
                    $title = 'Order Preparation';
                    $msg = 'Your order #'.$id.' is being prepared.';
                }else{
                    $title = 'Order Update';
                    $msg = 'Order status updated.';
                }

                if(!empty($user->fcmToken))
                {

                    $this->firebase->sendNotification(
                        $user->fcmToken,
                        $title,
                        $msg,
                        [
                            'order_id' => (string)$id,
                            'status'   => (string)$order_status
                        ]
                    );

                }

                $n_data = array(
                    "user_id"=>$order->merchant_id,
                    "order_id"=>$id,
                    "title"=>$title,
                    "message"=>$msg,
                    "msg_type"=>'order',
                    "created_at"=>date('Y-m-d H:i:s')
                );

                $this->Api->insert_record('notifications',$n_data);


                echo json_encode(['code'=>200,'status' => true,'message' => 'Your order has been cancelled. ','body'=>(object)[]]);
            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }

    public function check_order_status() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $post["order_id"];
            
            $row = $this->Api->get_single_record('user_order_details',array("id"=>$id));

            if($row){
                $site_data = $this->Api->get_single_record('site_setting',array("status"=>'1'));

                if($row['order_status']=='0'){

                    $data = array("order_payment"=>$row['payment'],"reveived_payment"=>$row['payment'],"cancel_per"=>0);
                    echo json_encode(['code'=>200,'status' => true,'message' => 'Your received full amount after  cancel order. ','body'=>$data]);

                }else if($row['order_status']=='1'){

                    $result = ($row['payment'] * $site_data['cancel_per']) / 100;
                    $final_result = number_format($result, 2);
                    $data = array("order_payment"=>$row['payment'],"reveived_payment"=>$final_result,"cancel_per"=>$site_data['cancel_per']);
                    echo json_encode(['code'=>200,'status' => true,'message' => 'Your can not received full amount after  cancel order. ','body'=>$data]);

                }else{

                    echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry you con not cancelled the order. ','body'=>(object)[]]);
                }


            }else{
                echo json_encode(['code'=>400,'status' => false,'message' => 'Sorry! something wrong.','body'=>(object)[]]);
            }
      
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function get_notifications() {
        header('Content-Type: application/json');

        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post['user_id'];
            $pageNo = $post['pageNo'];

            if($user_id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'User id is required.','body'=>(object)[]]);
                 return;
            }

            $check_user = $this->Api->check_record('tbl_user', ['id' => $user_id]);

            if(!$check_user){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid user.','body'=>(object)[]]);
                return;
            }

            $notifications = $this->Api->get_notifications($user_id,$pageNo);
            $notifications_count = $this->Api->get_notifications_count($user_id);
            $unread_count = $this->Api->get_unread_count($user_id);

           
            echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$notifications,'total_notification'=>$notifications_count,'unread_count' => $unread_count]);


            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }
    
    public function count_merchant_new_order() {
        header('Content-Type: application/json');

        // Get raw POST data
        $json = file_get_contents('php://input');
        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array

        $headers = $this->input->get_request_header('Authorization');
        if (!$headers) {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Token is required','body'=>(object)[]]);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $user_id = $post['user_id'];

            if($user_id==''){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'User id is required.','body'=>(object)[]]);
                 return;
            }

            $check_user = $this->Api->check_record('tbl_user', ['id' => $user_id]);

            if(!$check_user){
                echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid user.','body'=>(object)[]]);
                return;
            }

            $order_count = $this->Api->count_merchant_new_order($user_id);

            $data = array("total_new_order"=>$order_count);
            echo json_encode(['code'=>200,'status' => true,'message' => 'Record found.','body'=>$data]);

            
        } else {
            echo json_encode(['code'=>400,'status' => false, 'message' => 'Invalid or expired token','body'=>(object)[]]);
        }
    }



    
    
}

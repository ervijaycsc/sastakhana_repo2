<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantAuth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'jwt','mail']);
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
       
        $user = $this->db->select('id,f_name,email,mobile,agent,active')->get_where('tbl_user', ['email' => $email,'password'=>md5($password),'agent'=>2])->row();
        
        if ($user) {

            if($user->active !=1 ){
                echo json_encode(["status" => false, "message" => "Your account not verified by admin.Please verified first."]);
                return;
            }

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
    public function merchent_details() {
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
            $userDetails = $this->Api->get_single_record_byId($decoded_data['id']);
            $business_timing = $this->db->get_where('business_timing', ['user_id' => $decoded_data['id']])->result_array();
            $shop_image = $this->db->get_where('merchant_shop_images', ['user_id' => $decoded_data['id']])->result_array();
            $userDetails['business_timing']=$business_timing;
            $userDetails['shop_image']=$shop_image;
            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'), 'data' => $userDetails]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function userExist() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $email = $post['email'];

        $user = $this->db->get_where('tbl_user', ['email' => $email])->row();
        
        if (!$user) { //password_verify($password, $user->password)
            $otp = generate_otp(6);
            $otp_data = ['phone' => $email, 'otp' => $otp, 'created_at' => date('Y-m-d H:i:s')];
            $this->db->replace('otp_verification', $otp_data);
            //echo json_encode(['status' => true,'exist'=>true,'message'=>'User exist']);
            echo json_encode(['status' => true, 'otp' => $otp,'message'=>'OTP send successfully.Please check given email id.']);
        } else {
            echo json_encode(['status' => false,'exist'=>true, 'message' => 'User exist']);
        }
    }

    public function verify_otp() {
        header('Content-Type: application/json');
         // Get raw POST data
         $json = file_get_contents('php://input');

         // Decode JSON to PHP array
         $post = json_decode($json, true); // true = associative array
         $email = $post['email'];
         $otp = $post['otp'];
    
        if (!$email || !$otp) {
            echo json_encode(["status" => false, "message" => "Email and OTP are required"]);
            return;
        }
    
        // Fetch OTP from database
        $stored_otp = $this->Api->get_last_record('otp_verification', ['phone' => $email]);
        //print_r($stored_otp);die;
        if ($stored_otp && $stored_otp->otp == $otp) {
            // OTP is valid

            //$user = $this->db->get_where('tbl_user', ['mobile' => $phone])->row();
            //$userDetails = ['id' => $user->id, 'name' => $user->f_name,'phone'=>$phone,'agent'=>$user->agent];
           // $token = generate_jwt($userDetails);
            echo json_encode(["status" => true, "message" => "OTP verified.","email"=>$email]);
        } else {
            // OTP is invalid
            echo json_encode(["status" => false, "message" => "Invalid OTP"]);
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
            echo json_encode(['status' => true,'message'=>'Record found.',"data"=>$record]);
        } else {
            echo json_encode(['status' => false, 'message' => 'No record found.']);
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
            echo json_encode(['status' => true,'message'=>'Record found.',"data"=>$record]);
        } else {
            echo json_encode(['status' => false, 'message' => 'No record found.']);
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
            echo json_encode(['status' => true,'message'=>'Record found.',"data"=>$record]);
        } else {
            echo json_encode(['status' => false, 'message' => 'No record found.']);
        }
    }

    public function signup() {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
         
        
        $storeName =  $post['storeName'];
        $description =  $post['description'];
        $category =  $post['category'];
        $address =  $post['address'];
        $cityId =  $post['cityId'];
        $StateId =  $post['StateId'];
        $pincode =  $post['pincode'];
        $contactPerson =  $post['contactPerson'];
        $phone = $post['phone'];
        $email =  $post['email'];
        $password =  $post['password'];
        //$agent =  $post['agent'];
        $agent =  2;
        $deviceId =  $post['deviceId'];
        $deviceType =  $post['deviceType'];
        $gstnumber =  $post['gstnumber'];
        $pannumber =  $post['pannumber'];
        $businessTiming =  $post['businessTiming'];
        //echo $email;die;

        if($storeName==''){
            echo json_encode(['status' => false, 'message' => 'Store name is required.']);
             return;
        }
        if($phone==''){
            echo json_encode(['status' => false, 'message' => 'Phone number is required.']);
             return;
        }

        if($email==''){
            echo json_encode(['status' => false, 'message' => 'Email is required.']);
             return;
        }
        if($password==''){
            echo json_encode(['status' => false, 'message' => 'Password is required.']);
             return;
        }

        $user = $this->Api->check_record('tbl_user', ['mobile' => $phone]);

        if($user){
            echo json_encode(['status' => false, 'message' => 'Phone number already exist.']);
            return;
        }

        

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
            );

            $row = $this->Api->insert_record('tbl_user', $postData);
            if($row){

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

                $userDetails = $this->Api->get_single_record_byId($row);
                echo json_encode(['status' => true, 'message' => 'Registration sucessfully.','data'=>$userDetails]);
            }else{
                echo json_encode(['status' => false, 'message' => 'Something wrong. please try again.']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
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
            echo json_encode(['status' => 'error', 'message' => $error]);
            return;
        }

        // Get uploaded image data
        $uploadData = $this->upload->data();
        
        // Update the user's profile image path in the database
        $updateData = ['image' =>  $uploadData['file_name']];
        
        $row = $this->Api->update_record('tbl_user', ['id' => $decoded_data['id']],$updateData);

        if($row){
            $userDetails = $this->Api->get_single_record_byId($decoded_data['id']);
            echo json_encode(['status' => true, 'message' => 'Profile Image uploaded successfully.','data'=>$userDetails]);
        }else{
            echo json_encode(['status' => false, 'message' => 'Sorry! Try again.']);
        }

        }else{
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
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
            echo json_encode(['status' => 'error', 'message' => $error]);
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
            echo json_encode(['status' => true, 'message' => 'Document uploaded successfully.','data'=>$userDetails]);
        }else{
            echo json_encode(['status' => false, 'message' => 'Sorry! Try again.']);
        }

        }else{
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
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

        if($itemName==''){
             echo json_encode(['status' => false, 'message' => 'Item name is required.']);
             return;
        }

        if($price==''){
             echo json_encode(['status' => false, 'message' => 'Price is required.']);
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
            "created_at"=>date('Y-m-d H:i:s')
        );

        if($superDiscount){
            $postData['superDiscountPrice'] = $this->input->post('superDiscountPrice');
        }
       
        
         $row = $this->Api->insert_record('items', $postData);

        if($row){

            $config['upload_path']   = 'upload/img/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 204800000; // 2MB per file
            $config['encrypt_name']  = TRUE;
            $this->load->library('upload', $config);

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



            $records = $this->Api->get_single_item($row);
            $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$row));
            $records['items_image']=$items_image;
            echo json_encode(['status' => true, 'message' => 'item added done','data'=>$records]);
        }else{
            echo json_encode(['status' => false, 'message' => 'Sorry! Try again.']);
        }

        }else{
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {

        $itemId = $post['itemId'];

        if($itemId==''){
            echo json_encode(['status' => false, 'message' => 'Item id required.']);
            return;
        }
        $records = $this->Api->get_single_item($itemId);
        if($records){

            $items_image = $this->Api->get_result_record('*','items_image',array("items_id"=>$itemId));
            $records['items_image']=$items_image;
            echo json_encode(['status' => true, 'message' => 'Item found.','data'=>$records]);
        }else{
            echo json_encode(['status' => false, 'message' => 'Sorry! No record found.']);
        }

        }else{
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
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

        if($itemName==''){
             echo json_encode(['status' => false, 'message' => 'Item name is required.']);
             return;
        }

        if($price==''){
             echo json_encode(['status' => false, 'message' => 'Price is required.']);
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
            "updated_at"=>date('Y-m-d H:i:s')
        );

        if($superDiscount){
            $postData['superDiscountPrice'] = $this->input->post('superDiscountPrice');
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
            echo json_encode(['status' => true, 'message' => 'item updated successfully.','data'=>$records]);
        }else{
            echo json_encode(['status' => false, 'message' => 'Sorry! Try again.']);
        }

        }else{
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $imageId = $post['imageId'];
            //$itemsId = $post['itemsId'];
            $row = $this->Api->delete_record('items_image',array('id'=>$imageId));
            echo json_encode(['status' => true,'message' => 'Image deleted.']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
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

            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'data' => $result]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post['pageNo'];
            $merchentId = $post['merchentId'];

            $itemsData = $this->Api->get_review_list($merchentId,$pageNo);
            $itemCountData = $this->Api->count_review_list($merchentId);
            
            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'data' => $itemsData]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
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
            echo json_encode(['status' => true, 'message' => 'Image uploaded.']);
        }else{
            echo json_encode(['status' => false, 'message' => 'Please select image.']);
        }

        }else{
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }

    }

    public function delete_items() {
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
            $id = $post["items_id"];
            
            $row = $this->Api->delete_record('items',array("id"=>$id));

            if($row){
                $row = $this->Api->delete_record('items_image',array("items_id"=>$id));
                echo json_encode(['status' => true,'message' => 'Item deleted']);
            }else{
                echo json_encode(['status' => false,'message' => 'Sorry! something wrong.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function update_order_status_by_merchant() {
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
            $id = $post["order_id"];
            $order_status = $post["order_status"];
            
            $row = $this->Api->update_record('user_order_details',array("id"=>$id),array('order_status'=>$order_status));

            if($row){
                echo json_encode(['status' => true,'message' => 'Order status updated.']);
            }else{
                echo json_encode(['status' => false,'message' => 'Sorry! something wrong.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function get_merchant_order() {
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
            $merchant_id = $post["merchant_id"];
            $order_status = $post["order_status"];
            $status_arr = explode(',', $order_status);
            $pageNo = $post["pageNo"];
            //echo $user_id;die;
            
            $result = $this->Api->get_merchant_order($merchant_id,$pageNo,$status_arr);
            $countTotalRecord = $this->Api->count_merchant_order($merchant_id,$status_arr);

            if(!empty($result)){

                foreach ($result as $key => $value) {

                    $items = $this->Api->get_result_record_arr('*','order_items_details',array('user_order_details_id'=>$value['id']));

                    $result[$key]['items'] = $items;
                    
                }

                echo json_encode(['status' => true,'message' => 'Record found.','countTotalRecord'=>$countTotalRecord,'data'=>$result]);
            }else{
                echo json_encode(['status' => false,'message' => 'No record found.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function order_details() {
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
            $order_id = $post["order_id"];
           
            $result = $this->Api->get_single_record('user_order_details',array('id'=>$order_id));
        
            if(!empty($result)){

               
                    $items = $this->Api->get_result_record_arr('*','order_items_details',array('user_order_details_id'=>$order_id));

                    $result['items'] = $items;
                    

                echo json_encode(['status' => true,'message' => 'Record found.','data'=>$result]);
            }else{
                echo json_encode(['status' => false,'message' => 'No record found.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
        //echo $email;die;

        if($storeName==''){
            echo json_encode(['status' => false, 'message' => 'Store name is required.']);
             return;
        }
        if($phone==''){
            echo json_encode(['status' => false, 'message' => 'Phone number is required.']);
             return;
        }

        if($email==''){
            echo json_encode(['status' => false, 'message' => 'Email is required.']);
             return;
        }
        if($password==''){
            echo json_encode(['status' => false, 'message' => 'Password is required.']);
             return;
        }

        $user = $this->Api->check_record('tbl_user', ['mobile' => $phone]);
        $email_exist = $this->db->get_where('tbl_user', ['email' => $email])->row();

        if($user){
            echo json_encode(['status' => false, 'message' => 'Phone number already exist.']);
            return;
        }
        if($email_exist){
            echo json_encode(['status' => false, 'message' => 'Email already exist.']);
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
                echo json_encode(['status' => true, 'message' => 'We have sent OTP to your email id.Please verify First.','data'=>$userDetails]);
            }else{
                echo json_encode(['status' => false, 'message' => 'Something wrong. please try again.']);
            }

        
    }

    public function today_sale() {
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
            $id = $decoded_data['id'];
           
            $today_sale = $this->Api->get_today_sale($id);

            $result = array(
                'today_sale' => $today_sale
            );
        
            echo json_encode(['status' => true,'message' => 'Record found.','data'=>$result]);
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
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
        $price =  $postData['price'];

        if($title==''){
            echo json_encode(['status' => false, 'message' => 'title name is required.']);
             return;
        }
        if($start_date==''){
            echo json_encode(['status' => false, 'message' => 'Start date is required.']);
             return;
        }

        if($end_date==''){
            echo json_encode(['status' => false, 'message' => 'End date is required.']);
             return;
        }
        if($price==''){
            echo json_encode(['status' => false, 'message' => 'Price is required.']);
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
                "price"=>$price,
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
                echo json_encode(['status' => true, 'message' => 'Campaign added sucessfully.']);
            }else{
                echo json_encode(['status' => false, 'message' => 'Something wrong. please try again.']);
            }
           
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
         
        
    }

    public function campaingn_details() {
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
            $id = $post['campaign_id'];
           
            $record = $this->Api->get_single_record('campaign',array('id'=>$id));

            if(!empty($record)){
                echo json_encode(['status' => true,'message' => 'Record found.','data'=>$record]);
            }else{
                echo json_encode(['status' => false,'message' => 'No record found.']);
            }
        
            
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $id = $decoded_data['id'];

        $postData = $this->input->post();
       // print_r($postData);die;
        $id =  $postData['campaign_id'];
        $title =  $postData['title'];
        $description =  $postData['description'];
        $start_date =  $postData['start_date'];
        $end_date =  $postData['end_date'];
        $status =  $postData['status'];
        $price =  $postData['price'];


        if($title==''){
            echo json_encode(['status' => false, 'message' => 'title name is required.']);
             return;
        }
        if($start_date==''){
            echo json_encode(['status' => false, 'message' => 'Start date is required.']);
             return;
        }

        if($end_date==''){
            echo json_encode(['status' => false, 'message' => 'End date is required.']);
             return;
        }
        if($price==''){
            echo json_encode(['status' => false, 'message' => 'Price is required.']);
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
                "price"=>$price,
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
                echo json_encode(['status' => true, 'message' => 'Campaign updated sucessfully.']);

            }else{
                echo json_encode(['status' => false, 'message' => 'Something wrong. please try again.']);
            }
           
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
         
        
    }

    public function delete_campaign() {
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
            $id = $post["campaign_id"];
            
            $row = $this->Api->delete_record('campaign',array("id"=>$id));


            if($row){
               
                echo json_encode(['status' => true,'message' => 'Campaign deleted']);

            }else{
                echo json_encode(['status' => false,'message' => 'Sorry! something wrong.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $pageNo = $post['pageNo'];
            $merchentId = $post['merchentId'];

            $result = $this->Api->get_campaign_list($merchentId,$pageNo);
            $itemCountData = $this->Api->count_campaign_list($merchentId);

            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'),'totalItems'=>$itemCountData,'data' => $result]);
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchentId = $post['merchentId'];
            $from_date = $post['from_date'];
            $to_date = $post['to_date'];

            $result = $this->Api->get_payout($merchentId,$from_date, $to_date);

            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'),'data' => $result]);
            
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => false, 'message' => 'Token is required']);
            return;
        }

        $token = str_replace('Bearer ', '', $headers);
        $decoded_data = verify_jwt($token);

        if ($decoded_data) {
            $merchentId = $post['merchentId'];
            $year  = ($post['year']=='') ? date('Y') : $post['year'];

            $result = $this->Api->get_monthly_revenue($merchentId,$year);

            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'),'data' => $result]);
            
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function contact_enquiry() {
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
            $user_id = $this->input->post('merchant_id');
            $message = $this->input->post('message');
            $subject = $this->input->post('subject');
            

            $arr = array(
                "user_id"=>$user_id,
                "message"=>$message,
                "subject"=>$subject,
                "agent"=>'2',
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

                echo json_encode(['status' => true,'message' => 'Information send successfully.']);
            }else{
                echo json_encode(['status' => false,'message' => 'Something wrong try again.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            echo json_encode(['status' => true,'message'=>'Record found.',"data"=>$data]);
        } else {
            echo json_encode(['status' => false, 'message' => 'No record found.']);
        }
    }

    public function send_otp_for_testing()
    {
        header('Content-Type: application/json');
        // Get raw POST data
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array
        $post = json_decode($json, true); // true = associative array
        $email = $post['email'];
        //echo $email;die;

        $otp = rand(100000, 999999);

        // store OTP in session or DB
        //$this->session->set_userdata('email_otp', $otp);
        //print_r($aap);die; 
        if (send_otp_email($email, $otp)) { 
            echo "OTP sent successfully";
        } else {
            echo "Failed to send OTP";
        }
    }

    
}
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
            //$id = $decoded_data['id'];
           
            $today_sale = $this->Api->get_today_sale();

            $result = array(
                'today_sale' => $today_sale
            );
        
            echo json_encode(['status' => true,'message' => 'Record found.','data'=>$result]);
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

     public function manage_merchant() {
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
            $search = $post["search"];
            $verify_status = $post["verify_status"];
            $pageNo = $post["pageNo"];
            //echo $user_id;die;
            
            $result = $this->Api->get_merchant($pageNo,$verify_status,$search);
            $countTotalRecord = $this->Api->count_merchant($verify_status,$search); 

            if(!empty($result)){


                echo json_encode(['status' => true,'message' => 'Record found.','countTotalRecord'=>$countTotalRecord,'data'=>$result]);
            }else{
                echo json_encode(['status' => false,'message' => 'No record found.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function update_verify_status() {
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
            $verify_status = $post["verify_status"];
            
            $row = $this->Api->update_record('tbl_user',array("id"=>$id),array('active'=>$verify_status));

            if($row){
                echo json_encode(['status' => true,'message' => 'Status updated.']);
            }else{
                echo json_encode(['status' => false,'message' => 'Sorry! something wrong.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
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
            $business_timing = $this->db->get_where('business_timing', ['user_id' => $id])->result_array();
            $shop_image = $this->db->get_where('merchant_shop_images', ['user_id' => $id])->result_array();
            $userDetails['business_timing']=$business_timing;
            $userDetails['shop_image']=$shop_image;
            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'), 'data' => $userDetails]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function delete_merchant() {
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
            $id = $post['id'];
            //$itemsId = $post['itemsId'];
            $row = $this->Api->delete_record('tbl_user',array('id'=>$id));
            echo json_encode(['status' => true,'message' => 'Merchant deleted.']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function manage_user() {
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
            $search = $post["search"];
            $pageNo = $post["pageNo"];
            //echo $user_id;die;
            
            $result = $this->Api->get_manage_user($pageNo,$search);
            $countTotalRecord = $this->Api->count_manage_user($search); 

            if(!empty($result)){

                echo json_encode(['status' => true,'message' => 'Record found.','countTotalRecord'=>$countTotalRecord,'data'=>$result]);
            }else{
                echo json_encode(['status' => false,'message' => 'No record found.']);
            }
      
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function track_order() {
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
            $order_status = $post["order_status"];
            $status_arr = explode(',', $order_status);
            $pageNo = $post["pageNo"];
            //echo $user_id;die;
            
            $result = $this->Api->get_track_order($pageNo,$status_arr);
            $countTotalRecord = $this->Api->count_track_order($status_arr);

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
            $year  = ($post['year']=='') ? date('Y') : $post['year'];

            $result = $this->Api->get_monthly_revenue('',$year);

            echo json_encode(['status' => true,'baseUrl'=>base_url('upload/img'),'data' => $result]);
            
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }

    public function report() {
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
            
            // Revenue
            $current = $this->db->query("SELECT IFNULL(SUM(payment),0) total FROM user_order_details 
            WHERE order_status=3 AND MONTH(order_date)=MONTH(CURDATE())")->row()->total;

            $last = $this->db->query("SELECT IFNULL(SUM(payment),0) total FROM user_order_details 
            WHERE order_status=3 AND MONTH(order_date)=MONTH(CURDATE()-INTERVAL 1 MONTH)")->row()->total;

            $revenue_growth = ($last > 0) ? (($current - $last)/$last)*100 : 0;

            // Active users
            $current_users = $this->db->query("SELECT COUNT(id) total FROM tbl_user 
            WHERE status=1 AND MONTH(created_date)=MONTH(CURDATE())")->row()->total;

            $last_users = $this->db->query("SELECT COUNT(id) total FROM tbl_user 
            WHERE status=1 AND MONTH(created_date)=MONTH(CURDATE()-INTERVAL 1 MONTH)")->row()->total;

            $user_growth = ($last_users > 0) ? (($current_users - $last_users)/$last_users)*100 : 0;

            // Quarterly chart
            $chart = $this->db->query("
            SELECT CONCAT(YEAR(created_date),'-Q',QUARTER(created_date)) label, COUNT(id) total
            FROM tbl_user
            GROUP BY YEAR(created_date), QUARTER(created_date)
            ORDER BY YEAR(created_date), QUARTER(created_date)
            ")->result();

            echo json_encode([
                "status" => true,
                "message" => "Report generated successfully",
            "revenue" => [
                "current" => $current,
                "last" => $last,
                "growth_percent" => round($revenue_growth,2)
            ],
            "active_users" => [
                "current" => $current_users,
                "last" => $last_users,
                "growth_percent" => round($user_growth,2)
            ],
            "quarterly_growth" => $chart
            ]);
            
            
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid or expired token']);
        }
    }





}
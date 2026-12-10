<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Safepay_payment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('safepay');
        $this->load->model('api/Api');

        $this->output
            ->set_content_type('application/json');
    }

    private function jsonInput()
    {
        return json_decode(
            $this->input->raw_input_stream,
            true
        );
    }

    public function create()
    {
        $input = $this->jsonInput();

        $user_id = isset($input['user_id'])
            ? intval($input['user_id'])
            : 0;

        if (!$user_id) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' => 'User ID is required.'
            ], 400);
        }

        $result = $this->Api->get_cart_item($user_id);

        if (!$result) {
            return $this->response([
                'code'=>400,
                'success' => false,
                'message' => 'Order not found.'
            ], 404);
        }

        $totalAmount = 0;
        foreach ($result as $key => $value) {


            if($value['superDiscount']==0){
                if($value['sale_price']!=''){
                    $totalAmount = $totalAmount + ($value['sale_price']*$value['qty']);

                }else{
                    $totalAmount = $totalAmount + ($value['price']*$value['qty']);
                }
                
            }else{
                $totalAmount = $totalAmount + ($value['superDiscountPrice']*$value['qty']);
            }
            
        }



        /*if ($order['payment_status'] === 'paid') {
            return $this->response([
                'success' => false,
                'message' => 'Order already paid.'
            ], 400);
        }*/

        /*
         * IMPORTANT:
         * Never take payment amount from Flutter.
         * Read it from your orders table.
         */

        $amount = (int) round(
            $totalAmount * 100
        );

        //echo $amount;die;

        $currency = 'PKR';
        $orderId = $this->Api->generatePaymentOrderId();

        $trackerResponse =
            $this->safepay->createTracker(
                $amount,
                $currency,
                $orderId
            );

        /*echo '<pre>';
        print_r($trackerResponse);die;*/

        if (!$trackerResponse['success']) {
            log_message(
                'error',
                'Safepay tracker error: ' .
                json_encode($trackerResponse)
            );

            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Unable to initialize payment.'
            ], 500);
        }

        $tracker = $trackerResponse['data']
            ['data']['tracker']['token']
            ?? null;

        if (!$tracker) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Safepay tracker not received.'
            ], 500);
        }

        $tokenResponse =
            $this->safepay->generateToken();

        // echo '<pre>';
        // print_r($tokenResponse);die;

        if (!$tokenResponse['success']) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Unable to generate payment token.'
            ], 500);
        }

        $tbt =
            $tokenResponse['data']['data']
            ?? null;

        if (!$tbt) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Safepay token not received.'
            ], 500);
        }

        /*$this->db
            ->where('id', $orderId)
            ->update('orders', [
                'payment_gateway' => 'safepay',
                'payment_status' => 'pending',
                'payment_tracker' => $tracker
            ]);*/

        return $this->response([
            'code'=>200,
            'status' => true,

            'data' => [
                'user_id'=>$user_id,
                'payment_order_id' => $orderId,
                'tracker' => $tracker,
                'tbt' => $tbt,
                'environment' => 'sandbox'
            ]

        ], 200);
    }

    private function response(
        $data,
        $statusCode = 200
    ) {
        $this->output
            ->set_status_header($statusCode)
            ->set_output(json_encode($data));
    }

    public function webhook()
    {
        $payload =
            $this->input->raw_input_stream;

        $headers =
            $this->input->request_headers();

        log_message(
            'info',
            'Safepay Webhook: ' . $payload
        );

        $data = json_decode(
            $payload,
            true
        );

        /*
         * Verify webhook signature here
         * using Safepay webhook secret.
         *
         * Never process an unverified webhook.
         */

        $tracker =
            $data['tracker']['token']
            ?? $data['data']['tracker']['token']
            ?? null;

        if (!$tracker) {
            return $this->response([
                'success' => false
            ], 400);
        }

        $order = $this->db
            ->where(
                'payment_tracker',
                $tracker
            )
            ->get('orders')
            ->row_array();

        if (!$order) {
            return $this->response([
                'success' => false
            ], 404);
        }

        /*
         * Based on verified Safepay event:
         *
         * SUCCESS / CAPTURED
         */

        $this->db
            ->where('id', $order['id'])
            ->where(
                'payment_status !=',
                'paid'
            )
            ->update('orders', [

                'payment_status' => 'paid',

                'payment_gateway' =>
                    'safepay',

                'paid_at' =>
                    date('Y-m-d H:i:s')
            ]);

        return $this->response([
            'success' => true
        ]);
    }
    
    public function create_campaign_payment()
    {
        $input = $this->jsonInput();

        $promotion_plans_id = isset($input['promotion_plans_id'])
            ? intval($input['promotion_plans_id'])
            : 0;

        $user_id = isset($input['user_id'])
            ? intval($input['user_id'])
            : 0;

        if (!$promotion_plans_id) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' => 'Plan ID is required.'
            ], 400);
        }

        if (!$user_id) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' => 'User ID is required.'
            ], 400);
        }

        $plan = $this->Api->get_single_record('promotion_plans', array('id' => $promotion_plans_id));
        $user_exist = $this->Api->get_single_record('tbl_user', array('id' => $user_id));

        if (!$plan) {
            return $this->response([
                'code'=>400,
                'success' => false,
                'message' => 'Plan not found.'
            ], 404);
        }

        if (!$user_exist) {
            return $this->response([
                'code'=>400,
                'success' => false,
                'message' => 'Invalid user.'
            ], 404);
        }

        $totalAmount = $plan['price'];
        



        /*if ($order['payment_status'] === 'paid') {
            return $this->response([
                'success' => false,
                'message' => 'Order already paid.'
            ], 400);
        }*/

        /*
         * IMPORTANT:
         * Never take payment amount from Flutter.
         * Read it from your orders table.
         */

        $amount = (int) round(
            $totalAmount * 100
        );

        //echo $amount;die;

        $currency = 'PKR';
        $orderId = $this->Api->generatePaymentOrderId();

        $trackerResponse =
            $this->safepay->createTracker(
                $amount,
                $currency,
                $orderId
            );

        /*echo '<pre>';
        print_r($trackerResponse);die;*/

        if (!$trackerResponse['success']) {
            log_message(
                'error',
                'Safepay tracker error: ' .
                json_encode($trackerResponse)
            );

            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Unable to initialize payment.'
            ], 500);
        }

        $tracker = $trackerResponse['data']
            ['data']['tracker']['token']
            ?? null;

        if (!$tracker) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Safepay tracker not received.'
            ], 500);
        }

        $tokenResponse =
            $this->safepay->generateToken();

        // echo '<pre>';
        // print_r($tokenResponse);die;

        if (!$tokenResponse['success']) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Unable to generate payment token.'
            ], 500);
        }

        $tbt =
            $tokenResponse['data']['data']
            ?? null;

        if (!$tbt) {
            return $this->response([
                'code'=>400,
                'status' => false,
                'message' =>
                    'Safepay token not received.'
            ], 500);
        }

        /*$this->db
            ->where('id', $orderId)
            ->update('orders', [
                'payment_gateway' => 'safepay',
                'payment_status' => 'pending',
                'payment_tracker' => $tracker
            ]);*/

        return $this->response([
            'code'=>200,
            'status' => true,

            'data' => [
                'user_id'=>$user_id,
                'payment_order_id' => $orderId,
                'tracker' => $tracker,
                'tbt' => $tbt,
                'environment' => 'sandbox'
            ]

        ], 200);
    }

    

}
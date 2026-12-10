<?php

defined('BASEPATH') OR exit('No direct script access allowed');

//$config['safepay_environment'] = 'sandbox';
$config['safepay_environment'] = 'production';

//$config['safepay_api_url'] = 'https://sandbox.api.getsafepay.com';  //https://api.getsafepay.com
$config['safepay_api_url'] = 'https://api.getsafepay.com';  //https://api.getsafepay.com

//$config['safepay_api_key'] = 'sec_38975658-1c2a-4efd-b9ac-d8189e21e1cc';
$config['safepay_api_key'] = 'sec_355e8634-e706-45c8-8321-80e5bfb18d61';

//$config['safepay_secret_key'] = 'f42ec824fa3cc617c4319fd4447b9eaf9079656963d70b323b067fc6744db883';
$config['safepay_secret_key'] = 'b2deacfa9f5f4b8965110358c41464b916dd8509f8e81b22791398fd151588ab';

$config['safepay_success_url'] =
    'https://sastakhana.com/payment/safepay/success';

$config['safepay_cancel_url'] =
    'https://sastakhana.com/payment/safepay/cancel';
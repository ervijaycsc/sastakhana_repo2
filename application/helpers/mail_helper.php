<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_otp_email($to_email, $otp)
{
    require APPPATH.'libraries/PHPMailer/Exception.php';
    require APPPATH.'libraries/PHPMailer/PHPMailer.php';
    require APPPATH.'libraries/PHPMailer/SMTP.php';

    $mail = new PHPMailer(true);

    try {
        // SMTP config

        $CI =& get_instance();

        $mail->isSMTP();
        $mail->Host       = 'mail.conceptitsolutions.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mail@conceptitsolutions.com';
        $mail->Password   = 'vrTFl4Hxxrfb';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email
        $mail->setFrom('mail@conceptitsolutions.com', 'Sastakhana');
        $mail->addAddress($to_email);

        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code'; 
        $data['otp'] = $otp; 
        $html=$CI->load->view('otp_mail', $data, true);

        // $mail->Body    = "
        //     <h3>Your OTP Code</h3>
        //     <p><b>$otp</b></p>
            
        // ";

        $mail->Body    =$html;
        // <p>Valid for 5 minutes.</p>


        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}

function send_email($to_email, $html)
{
    require APPPATH.'libraries/PHPMailer/Exception.php';
    require APPPATH.'libraries/PHPMailer/PHPMailer.php';
    require APPPATH.'libraries/PHPMailer/SMTP.php';

    $mail = new PHPMailer(true);

    try {
        // SMTP config
        $mail->isSMTP();
        $mail->Host       = 'mail.conceptitsolutions.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mail@conceptitsolutions.com';
        $mail->Password   = 'vrTFl4Hxxrfb';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email
        $mail->setFrom('mail@conceptitsolutions.com', 'Sastakhana');
        $mail->addAddress($to_email);

        $mail->isHTML(true);
        $mail->Subject = 'Your Password'; 
        $mail->Body    = $html;
        // <p>Valid for 5 minutes.</p>


        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}

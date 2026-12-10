<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>
<body style="font-family: Arial, sans-serif; font-size: 14px; color: #333;">

    <p>Dear Customer,</p>

    <p>Your OTP for verification is:</p>

    <p style="font-size: 22px; font-weight: bold; letter-spacing: 2px;">
        <?= $otp; ?>
    </p>

    <p>
        This OTP is valid for 1 minutes. Please do not share it with anyone.
    </p>

    <p>Thank you.</p>

</body>
</html>
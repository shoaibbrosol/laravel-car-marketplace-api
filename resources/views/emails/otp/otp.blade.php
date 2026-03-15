<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h2>Dear {{ $data['name'] }},</h2>
    <p>
        Thank you for choosing Wise Wheels. Please find the OTP below to complete your registration.
    </p>
    <p>
        <h4 href="#">
            {{ $data['otp'] }}
        </h4>
    </p>


    <p>Thank you!</p>
</body>
</html>
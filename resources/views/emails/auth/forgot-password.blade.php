<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h2>Dear {{ $data['name'] }},</h2>
    <p>
        Thank you for choosing Wise Wheels. Please click on the button to reset password.
    </p>
    <p>
        <a href="{{ $data['url'] }}" target="_blank"
            style="display: inline-block; padding: 10px 20px; color: green; text-decoration: none; border: 1px solid green; border-radius: 5px; font-weight: bold;">
            Reset Password
        </a>
    </p>


    <p>Thank you!</p>
</body>
</html>
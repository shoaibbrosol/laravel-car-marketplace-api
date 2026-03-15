<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h2>Dear {{ $data['name'] }},</h2>
    <p>
        Thank you for choosing Wise Wheels. Please find the link below to get your requested Auction Sheet.
    </p>
    <p>
        @php
            $url = env('FRONTEND_URL') . '/auction-sheet-pdf/' . $data['chassis_number'] . '/' . $data['id'];
        @endphp
        <a href="{{ $url }}" target="_blank"
            style="display: inline-block; padding: 10px 20px; color: green; text-decoration: none; border: 1px solid green; border-radius: 5px; font-weight: bold;">
            Download Your Auction Sheet
        </a>
    </p>


    <p>Thank you!</p>
</body>
</html>
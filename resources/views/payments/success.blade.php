<html>
<head>
    <title>MCB Success</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">  
    <script>
        document.getElementById("doneBtn").addEventListener("click", () => {
            window.ReactNativeWebView.postMessage("goToSuccess");
        });
    </script>    
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
        }
    </style>
</head>
<body>
    <div id="payment-success" style="text-align: center; padding: 40px;">
        <img src="{{ asset('images/congrats.png') }}" />
        <h1>Congratulations!</h1>
        <p>Our Customer Support team will be sending you the auction sheet shortly. If you have any questions or need clarification, please contact us at 042 1111 09473</p>    
        <button
        style="padding: 14px 48px;
            background: #1DAB6E;
            border-radius: 8px;
            color: white;
            border: none;
            height: 56px;
            font-size: 14px;
            font-weight: 600;"
        id="doneBtn">Continue to your app</button>
    </div>
</body>
</html>
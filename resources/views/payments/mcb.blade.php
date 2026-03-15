@php
    $keys = $gateway->bank->is_production ? $gateway->bank->production_keys : $gateway->bank->sandbox_keys;
@endphp
<html>
<head>
    <title>MCB Payment</title>      
</head>
<body>
    <div id="payment-container"></div>
    <script
            src='{{ $keys['apiUrl'] }}/static/checkout/checkout.min.js'
            data-error="errorCallback" data-cancel="cancelCallback"></script>
    <script>
        function errorCallback(error) {
                    mcbError.style.display = "block";
                    mcbError.textContent = 'Payment error: ' + (error.message || JSON.stringify(error));
                    console.error('Checkout.js Error:', error);
                    clearSession();
                }

                function cancelCallback() {
                    mcbModal.hide();
                    mcbError.style.display = "block";
                    mcbError.textContent = 'Payment was cancelled.';
                    console.log('Payment cancelled');
                    clearSession();
                }
        function initMcbCheckout(sessionId, transactionId, merchantId) {
                    if (!window.Checkout) {
                        mcbError.style.display = "block";
                        mcbError.textContent = 'Checkout.js script not loaded. Please try again later.';
                        console.error('Checkout.js not loaded');
                        clearSession();
                        return;
                    }

                    try {
                        Checkout.configure({
                            session: {
                                id: sessionId
                            }
                        });
                        Checkout.showEmbeddedPage('#payment-container');
                    } catch (error) {
                        console.error('MCB Checkout.js Error:', error);
                        clearSession();
                    }
                }

                document.addEventListener('DOMContentLoaded', function() {
                    initMcbCheckout('{{ $session_id }}', '{{ $order_number }}', '{{ $version }}');
                });
    </script>
</body>
</html>
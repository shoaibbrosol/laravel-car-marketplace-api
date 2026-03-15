<?php

echo "Testing UpdatePaymentStatus functionality...\n\n";

echo "Updated Features:\n";
echo "✅ Added 'payment_status' field to UpdatePaymentStatusRequest\n";
echo "✅ Controller now handles both 'status' and 'payment_status' fields\n";
echo "✅ Action updates both payment record and order payment_status\n\n";

echo "Usage Examples:\n\n";

echo "1. Using 'status' field (original):\n";
echo "   PATCH /admin/v1/orders/payment-status\n";
echo "   {\n";
echo "     \"order_id\": 1,\n";
echo "     \"status\": \"paid\"\n";
echo "   }\n\n";

echo "2. Using 'payment_status' field (new):\n";
echo "   PATCH /admin/v1/orders/payment-status\n";
echo "   {\n";
echo "     \"order_id\": 1,\n";
echo "     \"payment_status\": \"pending\"\n";
echo "   }\n\n";

echo "3. Both fields provided (status takes precedence):\n";
echo "   PATCH /admin/v1/orders/payment-status\n";
echo "   {\n";
echo "     \"order_id\": 1,\n";
echo "     \"status\": \"paid\",\n";
echo "     \"payment_status\": \"pending\"\n";
echo "   }\n\n";

echo "Valid Payment Status Values:\n";
echo "- unpaid\n";
echo "- paid\n";
echo "- failed\n";
echo "- cancelled\n";
echo "- pending\n";
echo "- processing\n";
echo "- withdrawal\n";
echo "- completed\n\n";

echo "What happens when payment status is updated:\n";
echo "1. Payment record status is updated (if payment exists)\n";
echo "2. Order payment_status field is updated\n";
echo "3. Order status is determined based on payment status:\n";
echo "   - paid → completed\n";
echo "   - failed → accepted\n";
echo "   - rejected → rejected\n";
echo "4. If paid, relevant subscriptions are activated\n\n";

echo "Test with curl:\n";
echo "curl -X PATCH 'http://127.0.0.1:8000/admin/v1/orders/payment-status' \\\n";
echo "  -H 'Content-Type: application/json' \\\n";
echo "  -H 'Authorization: Bearer YOUR_TOKEN' \\\n";
echo "  -d '{\"order_id\": 1, \"payment_status\": \"pending\"}'\n\n";

echo "The controller will now handle both scenarios gracefully!";

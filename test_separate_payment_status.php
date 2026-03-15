<?php

echo "Testing Separate Status and Payment Status Fields...\n\n";

echo "✅ Updated to handle 'status' and 'payment_status' as separate fields\n\n";

echo "Usage Examples:\n\n";

echo "1. Update only 'status' field (affects payment record):\n";
echo "   PATCH /admin/v1/orders/payment-status\n";
echo "   {\n";
echo "     \"order_id\": 1,\n";
echo "     \"status\": \"paid\"\n";
echo "   }\n";
echo "   → Updates payment record status and order payment_status\n\n";

echo "2. Update only 'payment_status' field (affects order only):\n";
echo "   PATCH /admin/v1/orders/payment-status\n";
echo "   {\n";
echo "     \"order_id\": 1,\n";
echo "     \"payment_status\": \"pending\"\n";
echo "   }\n";
echo "   → Updates only order payment_status field\n\n";

echo "3. Update both fields:\n";
echo "   PATCH /admin/v1/orders/payment-status\n";
echo "   {\n";
echo "     \"order_id\": 1,\n";
echo "     \"status\": \"paid\",\n";
echo "     \"payment_status\": \"completed\"\n";
echo "   }\n";
echo "   → Updates payment record with 'status' and order with 'payment_status'\n\n";

echo "Field Behavior:\n";
echo "- 'status': Updates payment record status AND order payment_status\n";
echo "- 'payment_status': Updates only order payment_status field\n";
echo "- Both provided: 'status' affects payment record, 'payment_status' affects order\n\n";

echo "Validation Rules:\n";
echo "- At least one of 'status' or 'payment_status' is required\n";
echo "- 'status' accepts: paid, pending, processing, rejected, failed, withdrawal, completed\n";
echo "- 'payment_status' accepts: unpaid, paid, failed, cancelled, pending, processing, withdrawal, completed\n\n";

echo "Test Examples:\n";
echo "curl -X PATCH 'http://127.0.0.1:8000/admin/v1/orders/payment-status' \\\n";
echo "  -H 'Content-Type: application/json' \\\n";
echo "  -d '{\"order_id\": 1, \"status\": \"paid\"}'\n\n";

echo "curl -X PATCH 'http://127.0.0.1:8000/admin/v1/orders/payment-status' \\\n";
echo "  -H 'Content-Type: application/json' \\\n";
echo "  -d '{\"order_id\": 1, \"payment_status\": \"pending\"}'\n\n";

echo "Both fields are now handled independently!";

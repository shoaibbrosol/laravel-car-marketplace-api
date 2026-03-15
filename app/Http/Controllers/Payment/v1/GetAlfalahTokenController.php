<?php

namespace App\Http\Controllers\Payment\v1;

use App\Models\PaymentGateway;

final readonly class GetAlfalahTokenController
{
    public function __invoke()
    {
        $paymentGateway = PaymentGateway::with('bank')->where('slug', 'card')->first();

        if (!$paymentGateway) {
            return response()->json([
                'status' => 'error',
                'message' => 'Payment gateway not found',
            ], 400);
        }

        $bank_details = $paymentGateway->bank;
        $keys = $bank_details->is_production ? $bank_details->production_keys : $bank_details->sandbox_keys;

        $HS_ChannelId = $keys["channelId"];
        $HS_IsRedirectionRequest = "0";
        $HS_MerchantId = $keys["merchantId"];
        $HS_StoreId = $keys["storeId"];
        $HS_ReturnURL = $keys["ReturnURL"];
        $HS_MerchantHash = $keys["merchantHash"];
        $HS_MerchantUsername = $keys["merchantUsername"];
        $HS_MerchantPassword = $keys["merchantPassword"];
        $HS_TransactionReferenceNumber = rand(0, 9999999);

        $key = $keys["key1"];
        $iv = $keys["key2"];
        $cipher = "aes-128-cbc";

        $mapString =
            "HS_ChannelId=$HS_ChannelId" .
            "&HS_IsRedirectionRequest=$HS_IsRedirectionRequest" .
            "&HS_MerchantId=$HS_MerchantId" .
            "&HS_StoreId=$HS_StoreId" .
            "&HS_MerchantHash=$HS_MerchantHash" .
            "&HS_MerchantPassword=$HS_MerchantPassword" .
            "&HS_MerchantUsername=$HS_MerchantUsername" .
            "&HS_TransactionReferenceNumber=$HS_TransactionReferenceNumber" .
            "&HS_ReturnURL=$HS_ReturnURL";

        $cipher_text = openssl_encrypt($mapString, $cipher, $key, OPENSSL_RAW_DATA, $iv);
        $hashRequest = base64_encode($cipher_text);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://sandbox.bankalfalah.com/HS/HS/HS',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode([
                "HS_IsRedirectionRequest"          => "0", // 0 = server API request
                "HS_RequestHash"                   => $hashRequest,
                "HS_ChannelId"                     => $HS_ChannelId,
                "HS_ReturnURL"                     => $HS_ReturnURL,
                "HS_MerchantId"                    => $HS_MerchantId,
                "HS_StoreId"                       => $HS_StoreId,
                "HS_MerchantHash"                  => $HS_MerchantHash,
                "HS_MerchantUsername"              => $HS_MerchantUsername,
                "HS_MerchantPassword"              => $HS_MerchantPassword,
                "HS_TransactionReferenceNumber"    => $HS_TransactionReferenceNumber,
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
        ));

        $response = json_decode(curl_exec($curl), true);
        curl_close($curl);

        return response()->json([
            'success' => $response["success"] == "true" ? true : false,
            'message' => 'Alfalah token generated successfully.',
            'data' => $response,
        ], 200);
    }
}

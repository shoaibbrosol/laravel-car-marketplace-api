<?php

namespace App\Classes;

use App\Models\PaymentGateway;
use DateTime;
use DateTimeZone;
use GuzzleHttp\Client;

class JazzCash
{
    private $merchantID;
    private $password;
    private $hashKey;
    private $returnURL;
    private $postURL;
    private $client;
    private $merchantMPIN;
    
    public function __construct(PaymentGateway $paymentGateway)
    {
        // Load the bank relationship
        $bank = $paymentGateway->bank;
        
        if (!$bank) {
            throw new \Exception("Bank not found for payment gateway: {$paymentGateway->slug}");
        }
        
        // Get active keys (production or sandbox) based on is_production flag
        $keys = $bank->getActiveKeys();
        
        if (empty($keys)) {
            $environment = $bank->is_production ? 'production' : 'sandbox';
            throw new \Exception("Payment gateway {$environment} keys not configured for {$paymentGateway->slug}");
        }
        
        // Set URL based on environment
        $this->postURL = $bank->is_production 
            ? "https://payments.jazzcash.com.pk/ApplicationAPI/Api"
            : "https://sandbox.jazzcash.com.pk/ApplicationAPI/Api";
        // JazzCash credentials
        $this->merchantID = $keys["merchantID"] ?? "MC125554";
        $this->password = $keys["password"] ?? "e999yvx9yy";
        $this->hashKey = $keys["hashKey"] ?? "s13179syt5";
        $this->returnURL = $keys["returnURL"] ?? "http://localhost:3000/checkout";
        $this->merchantMPIN = $keys["merchantMPIN"] ?? "1111";
        
        // Guzzle client setup
        $this->client = new Client();
    }

    public function generateSecureHash($params)
    {
        // Sort parameters A-Z and concatenate with hash key
        ksort($params);
        $sortedString = $this->hashKey;
        foreach ($params as $key => $value) {
            if (!empty($value)) {
                $sortedString .= "&" . $value;
            }
        }
        // Return the SHA-256 HMAC hash
        return hash_hmac('sha256', $sortedString, $this->hashKey);
    }

    public function createTransaction($phone_number,$cnic_number,$amount, $billReference, $description)
    {
        $txnDateTime = date('YmdHis');
        $txnExpiryDateTime = date('YmdHis', strtotime('+3 Days'));
        $now = new DateTime('now', new DateTimeZone('Asia/Karachi'));
        $txnRefNumber = $now->format('YmdHis');
        $randomString = substr(str_shuffle("9123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6);
        $txnRefNumber .= $randomString;

        $params = [
            'pp_Amount' => $amount * 100,
            'pp_BillReference' => $billReference,
            'pp_CNIC' => $cnic_number,
            'pp_Description' => $description,
            'pp_Language' => 'EN',
            'pp_MerchantID' => $this->merchantID,
            'pp_MobileNumber' => $phone_number,
            'pp_Password' => $this->password,
            'pp_TxnCurrency' => 'PKR',
            'pp_TxnDateTime' => $txnDateTime,
            'pp_TxnExpiryDateTime' => $txnExpiryDateTime,
            'pp_TxnRefNo' => $txnRefNumber, // Ensure it's now 20 characters
            'ppmpf_1' => '',
            'ppmpf_2' => '',
            'ppmpf_3' => '',
            'ppmpf_4' => '',
            'ppmpf_5' => '',
        ];
        $params['pp_SecureHash'] = $this->generateSecureHash($params);
        return $params;
    }


    public function sendTransaction($request,$order)
    {
        // Create transaction data
        $params = $this->createTransaction($request->phone_number,$request->cnic_number,$order->total_amount, $order->order_number,$order->order_number);

        try {
            // Send POST request using Guzzle
            $response = $this->client->post($this->postURL.'/2.0/Purchase/DoMWalletTransaction', [
                'form_params' => $params
            ]);

            // Parse and return response
            return (object) json_decode($response->getBody()->getContents());
        } catch (\Exception $e) {
            // Handle exceptions
            return 'Error: ' . $e->getMessage();
        }
    }

    public function capturePayment($txnRefNo){
        $params = [
            'pp_TxnRefNo' => $txnRefNo,
            'pp_MerchantID' => $this->merchantID,
            'pp_Password' => $this->password,
        ];
        $params['pp_SecureHash'] = $this->generateSecureHash($params);

        try {
            // Send POST request using Guzzle for Status Inquiry
            $response = $this->client->post($this->postURL.'/PaymentInquiry/Inquire', [
                'form_params' => $params
            ]);

            // Parse and return response
            return (object) json_decode($response->getBody()->getContents());


        } catch (\Exception $e) {
            // Log error
            return 'Error: ' . $e->getMessage();
        }


    }


    public function processRefund($txnRefNo, $amount)
    {
        $params = [
            'pp_TxnRefNo' => $txnRefNo,
            'pp_Amount' => $amount * 100, // Convert to minor units
            'pp_MerchantID' => $this->merchantID,
            'pp_MerchantMPIN'=>$this->merchantMPIN,
            'pp_Password' => $this->password,
            'pp_TxnCurrency'=>'PKR'
        ];
        $params['pp_SecureHash'] = $this->generateSecureHash($params);

        try {
            // Send POST request using Guzzle for Refund
            $response = $this->client->post($this->postURL.'/Purchase/domwalletrefundtransaction', [
                'form_params' => $params
            ]);

            // Parse and return response
            return (object) json_decode($response->getBody()->getContents());

        } catch (\Exception $e) {
            // Log error
            return 'Error: ' . $e->getMessage();
        }
    }
}


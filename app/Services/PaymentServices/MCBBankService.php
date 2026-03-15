<?php

declare(strict_types=1);

namespace App\Services\PaymentServices;

use App\Models\PaymentGateway;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

final class MCBBankService
{
    private $merchantId;
    private $apiUsername;
    private $apiPassword;
    private $apiUrl;
    private $test_checkbox;
    private $returnUrl;
    private $client;

    public function __construct($slug = 'mcb')
    {
        $gateway = PaymentGateway::where('slug', '=', $slug)->with('bank')->first();
        if ($gateway) {
            $keys = $gateway->bank->is_production ? $gateway->bank->production_keys : $gateway->bank->sandbox_keys;
            $this->merchantId = $keys['merchantId'];
            $this->apiUsername = $keys['apiUsername'];
            $this->apiPassword = $keys['apiPassword'];
            $this->test_checkbox = !empty($keys["test_checkbox"]) ? $keys["test_checkbox"] : 1;
            $this->returnUrl = $keys['returnUrl'];
            $this->apiUrl = $keys['apiUrl'] . '/api/rest/version/63/merchant/' . $this->merchantId . '/';
            $this->client = new Client();
        }
    }

    public function getConfiguration($request)
    {
        return [
            'merchantId' => $this->merchantId,
            'apiUsername' => $this->apiUsername,
            'apiPassword' => $this->apiPassword,
            'apiUrl' => $this->apiUrl,
            'test_checkbox' => $this->test_checkbox,
            'returnUrl' => filter_var($request->returnUrl, FILTER_VALIDATE_URL) ? $request->returnUrl : $this->returnUrl,
        ];
    }

    public function generateSecureHash($params)
    {
        ksort($params);
        $sortedString = implode('&', array_map(fn($k, $v) => ! empty($v) ? "{$k}={$v}" : '', array_keys($params), $params));
        return hash_hmac('sha256', rtrim($sortedString, '&'), $this->apiPassword);
    }

    public function sendTransaction($order, $mobile = false)
    {
        $transactionId = 'TXN_' . Str::random(12);
        try {
            $url = rtrim($this->apiUrl, '/') . '/session';
            $view_url = $mobile ? route('mcb-payment-endpoint.success') : (
                auth()->user()->hasRole('admin') ? env('ADMIN_APPLICATION_URL') . '/payments/auction_payments/'
                : route('client-v1:mcb:success')
            );
            $returnUrl = filter_var($view_url, FILTER_VALIDATE_URL) ? $view_url  : $view_url;

            if (empty($order->order_number) || ! is_numeric($order->total) || $order->total <= 0) {
                throw new Exception('Invalid order data: order_number or total is missing or invalid');
            }

            $payload = [
                'apiOperation' => 'INITIATE_CHECKOUT',
                'checkoutMode' => 'WEBSITE',
                'interaction' => [
                    'operation' => 'PURCHASE',
                    'returnUrl' => $returnUrl,
                    'cancelUrl' => $returnUrl,
                    'merchant' => [
                        'name' => 'Wise Wheels V2',
                        'url' => env('APPLICATION_URL') . '',
                    ],
                ],
                'order' => [
                    'id' => (string) $order->order_number,
                    'amount' => number_format($order->total, 2, '.', ''),
                    'currency' => 'PKR',
                    'description' => 'Order #' . $order->order_number,
                ],
            ];

            $response = $this->client->post($url, [
                'auth' => [$this->apiUsername, $this->apiPassword],
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Cache-Control' => 'no-cache',
                    'Pragma' => 'no-cache',
                ],
                'json' => $payload,
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);

            Log::info('MCB INITIATE CHECKOUT Response', [
                'status' => $response->getStatusCode(),
                'response' => $responseData,
                'headers' => $response->getHeaders(),
                'transactionId' => $transactionId,
            ]);

            if (! isset($responseData['session']['id'])) {
                throw new Exception('Session ID not returned: ' . json_encode($responseData));
            }
            return (object) [
                'transactionId' => $transactionId,
                'status' => $responseData['result'] ?? 'PENDING',
                'message' => $responseData['status'] ?? 'Transaction initiated',
                'response' => (object) $responseData,
            ];
        } catch (ClientException $e) {
            $errorResponse = $e->hasResponse() ? json_decode($e->getResponse()->getBody()->getContents(), true) : null;
            Log::error('MCB INITIATE CHECKOUT Failed', [
                'error' => $e->getMessage(),
                'status' => $e->getResponse() ? $e->getResponse()->getStatusCode() : null,
                'response' => $errorResponse,
                'transactionId' => $transactionId,
                'payload' => $payload,
            ]);
            throw new Exception('INITIATE CHECKOUT failed: ' . ($errorResponse['error']['explanation'] ?? $e->getMessage()));
        } catch (Exception $e) {
            Log::error('MCB INITIATE CHECKOUT Failed', [
                'error' => $e->getMessage(),
                'transactionId' => $transactionId,
                'payload' => null,
            ]);
            throw $e;
        }
    }

    public function capturePayment($transactionId)
    {
        $params = [
            'apiOperation' => 'CAPTURE',
            'transaction.id' => $transactionId,
            'time' => now()->format('Y-m-d\TH:i:s\Z'),
        ];
        $params['secureHash'] = $this->generateSecureHash($params);

        try {
            $response = $this->client->put($this->apiUrl . 'transaction/' . $transactionId, [
                'auth' => [$this->apiUsername, $this->apiPassword],
                'json' => $params,
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);
            Log::info('MCB Capture Payment Response', [
                'transactionId' => $transactionId,
                'response' => $responseData,
            ]);

            return (object) [
                'transactionId' => $transactionId,
                'status' => $responseData['result'] ?? 'SUCCESS',
                'message' => $responseData['status'] ?? 'Payment captured',
                'response' => (object) $responseData,
            ];
        } catch (Exception $e) {
            Log::error('MCB Capture Payment Failed', [
                'error' => $e->getMessage(),
                'transactionId' => $transactionId,
            ]);
            return (object) [
                'status' => 'ERROR',
                'message' => $e->getMessage(),
            ];
        }
    }

    public function checkStatus($transactionId)
    {
        try {
            $response = $this->client->get($this->apiUrl . 'transaction/' . $transactionId, [
                'auth' => [$this->apiUsername, $this->apiPassword],
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);
            Log::info('MCB Check Status Response', [
                'transactionId' => $transactionId,
                'response' => $responseData,
            ]);

            return (object) [
                'transactionId' => $transactionId,
                'status' => $responseData['result'] ?? 'UNKNOWN',
                'message' => $responseData['status'] ?? 'Status retrieved',
                'response' => (object) $responseData,
            ];
        } catch (Exception $e) {
            Log::error('MCB Check Status Failed', [
                'error' => $e->getMessage(),
                'transactionId' => $transactionId,
            ]);
            return (object) [
                'status' => 'ERROR',
                'message' => $e->getMessage(),
            ];
        }
    }

    public function processRefund($transactionId, $amount)
    {
        $params = [
            'apiOperation' => 'REFUND',
            'order.amount' => number_format($amount, 2, '.', ''),
            'order.currency' => 'PKR',
            'transaction.id' => $transactionId,
            'time' => now()->format('Y-m-d\TH:i:s\Z'),
        ];
        $params['secureHash'] = $this->generateSecureHash($params);

        try {
            $response = $this->client->post($this->apiUrl . 'transaction/' . $transactionId, [
                'auth' => [$this->apiUsername, $this->apiPassword],
                'json' => $params,
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);
            Log::info('MCB Refund Response', [
                'transactionId' => $transactionId,
                'response' => $responseData,
            ]);

            return (object) [
                'transactionId' => $transactionId,
                'status' => $responseData['result'] ?? 'SUCCESS',
                'message' => $responseData['status'] ?? 'Refund processed',
                'response' => (object) $responseData,
            ];
        } catch (Exception $e) {
            Log::error('MCB Refund Failed', [
                'error' => $e->getMessage(),
                'transactionId' => $transactionId,
            ]);
            return (object) [
                'status' => 'ERROR',
                'message' => $e->getMessage(),
            ];
        }
    }

    private function toAbsoluteUrl(string $url): string
    {
        $url = trim($url);
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        $base = (string) (config('app.url') ?: env('APP_URL') ?: env('APPLICATION_URL') ?: '');
        $base = rtrim($base, '/');
        $path = '/' . ltrim($url, '/');

        return $base . $path;
    }
}

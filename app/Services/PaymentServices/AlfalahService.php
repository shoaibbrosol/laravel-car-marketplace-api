<?php

namespace App\Services\PaymentServices;

use Illuminate\Support\Facades\Log;

class AlfalahService
{
    private string $sandbox_url = 'https://sandbox.bankalfalah.com/HS/api/HSAPI/HSAPI';
    private string $production_url = 'https://bankalfalah.com/HS/api/HSAPI/HSAPI';
    private string $url;
    private string $key1;
    private string $key2;
    private string $storeId;
    private string $channelId;
    private string $merchantId;
    private string $merchantHash;
    private string $merchantUsername;
    private string $merchantPassword;
    private bool $production = false;

    public function __construct($config)
    {
        $this->production = $config->bank->is_production;
        if (!$this->production) {
            $config = $config->bank->sandbox_keys;
            $this->url = $this->sandbox_url;
        } else {
            $config = $config->bank->production_keys;
            $this->url = $this->production_url;
        }
        
        if (!is_array($config)) {
            throw new \Exception("Invalid configuration format. Expected JSON-decoded array.");
        }

        // Assign config values safely
        $this->storeId = $config["storeId"] ?? '';
        $this->channelId = $config["channelId"] ?? '';
        $this->merchantId = $config["merchantId"] ?? '';
        $this->merchantHash = $config["merchantHash"] ?? '';
        $this->merchantUsername = $config["merchantUsername"] ?? '';
        $this->merchantPassword = $config["merchantPassword"] ?? '';
        $this->key1 = $config["key1"] ?? '';
        $this->key2 = $config["key2"] ?? '';
    }

    public function getConfig()
    {
        return [
            "storeId" => $this->storeId,
            "channelId" => $this->channelId,
            "merchantId" => $this->merchantId,
            "merchantHash" => $this->merchantHash,
            "merchantPassword" => $this->merchantPassword,
            "merchantUsername" => $this->merchantUsername,
            "key1" => $this->key1,
            "key2" => $this->key2,
            "returnURL" => $this->url,
        ];
    }
}

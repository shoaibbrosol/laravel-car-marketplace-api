<?php

declare(strict_types=1);

namespace App\Enums\Admin\v1;

class PaymentMethods
{
    const payment_methods = [
        "dbt" => [
            "title" => "Direct Bank",
            "value" => "dbt",
            'production_keys' => null,
            'sandbox_keys' => null,
        ],
        "card" => [
            "title" => "Card Payment",
            "value" => "card",
            'production_keys' => '{"ReturnURL":"https:\/\/wisemarket.com.pk\/payment\/response","key1":"nUrTXWDsz64bKEnh","key2":"9184043130063294","storeId":"021120","merchantId":"15232","test_checkbox":"0","channelId":"1001","merchantHash":"OUU362MB1upX7LCYqy\/GcrdtkUuuW3\/P\/t+Rl3BNtXoT46K1dmmhOiYqwJkvuPqU","merchantPassword":"Rge9YBwykJxvFzk4yqF7CA==","merchantUsername":"qusame"}',
            'sandbox_keys' => '{"HS_ChannelId":"10027","HS_MerchantId":"197","HS_StoreId":"000001","HS_ReturnURL":"http:\/\/localhost:3000\/checkout","HS_MerchantHash":"olqgSxwnlSgwFFtjDXqrshxR6zl782RvXkJud3PelFYnY\/WGnDucmQzrHHAvnzbDqiqbFIDek9moI\/UAlACgUdQPZCIiFMJa","HS_MerchantUsername":"tyoiqwy","HS_MerchantPassword":"m8Kqw@8Nep+YraUg==","HS_TransactionReferenceNumber":"a100"}',
        ],
        "mcb" => [
            "title" => "MCB Bank",
            "value" => "mcb",
            'production_keys' => '{"merchantId":"541110286373","apiUsername":"merchant.541110286373","apiPassword":"38c78dba6612c741de53c7e2d3861f34","test_checkbox":1,"returnUrl":"http://localhost:3000/checkout"}',
            'sandbox_keys' => '{"merchantId":"541110286373","apiUsername":"merchant.541110286373","apiPassword":"38c78dba6612c741de53c7e2d3861f34","test_checkbox":1,"returnUrl":"http://localhost:3000/checkout"}',
        ],
        "jazz-cash" => [
            "title" => "JazzCash",
            "value" => "jazz-cash",
            'production_keys' => '{"ReturnURL":"http:\/\/localhost:3000\/payment\/response","key1":"nUrTXWDsz64bKEnh","key2":"9184043130063294","storeId":"021120","merchantId":"15232","test_checkbox":"0","channelId":"1001","merchantHash":"OUU362MB1upX7LCYqy\/GcrdtkUuuW3\/P\/t+Rl3BNtXoT46K1dmmhOiYqwJkvuPqU","merchantPassword":"Rge9YBwykJxvFzk4yqF7CA==","merchantUsername":"qusame"}',
            'sandbox_keys' => '{"ReturnURL":"http:\/\/localhost:3000\/payment\/response","key1":"nUrTXWDsz64bKEnh","key2":"9184043130063294","storeId":"021120","merchantId":"15232","test_checkbox":"0","channelId":"1001","merchantHash":"OUU362MB1upX7LCYqy\/GcrdtkUuuW3\/P\/t+Rl3BNtXoT46K1dmmhOiYqwJkvuPqU","merchantPassword":"Rge9YBwykJxvFzk4yqF7CA==","merchantUsername":"qusame"}',
        ],
        "cash" => [
            "title" => "Cash",
            "value" => "cash",
            'production_keys' => null,
            'sandbox_keys' => null,
        ],
    ];

    const payment_status = [
        'PAID' => 'paid',
        'PENDING' => 'pending',
        'PROCESSING' => 'processing',
        'REJECTED' => 'rejected',
        'FAILED' => 'failed',
        'WITHDRAWAL' => 'withdrawal',
        'COMPLETED' => 'completed',
    ];
}

<?php

namespace Database\Seeders\v1;

use App\Enums\Admin\v1\PaymentMethods;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class BankSeeder extends Seeder
{
    public function run(): void
    {
        // Upsert JazzCash bank with sandbox/production keys
        $banks = PaymentMethods::payment_methods;
        foreach ($banks as $key => $bank_key) {
            $now = now();
            $bankId = DB::table('banks')->updateOrInsert(
                ['slug' => $key],
                [
                    'name' => $bank_key['title'],
                    'processing_fee' => 0.0,
                    'minimum_amount' => 0.0,
                    'maximum_amount' => 0.0,
                    'production_keys' => $bank_key['production_keys'],
                    'sandbox_keys' => $bank_key['sandbox_keys'],
                    'is_production' => false,
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders\v1;

use App\Enums\Admin\v1\PaymentMethods;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentGatewaySeeder extends Seeder
{
    public function run(): void
    {
        $banks = PaymentMethods::payment_methods;
        foreach ($banks as $key => $bank_key) {
            $bank = DB::table('banks')->where('slug', $key)->first();
            if (!$bank) {
                // Ensure bank exists before creating gateway
                $this->call(BankSeeder::class);
                $bank = DB::table('banks')->where('slug', $key)->first();
            }

            DB::table('payment_gateways')->updateOrInsert(
                ['slug' => $key],
                [
                    'name' => $bank_key['title'],
                    'note' => $bank_key['title'],
                    'bank_id' => $bank?->id,
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}

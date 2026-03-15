<?php

namespace App\Http\Controllers\Mobile\v1\Auction;

use App\Models\PaymentGateway;
use Illuminate\Http\Request;

final readonly class McbPaymentController
{
    public function __invoke(Request $request)
    {
        $gateway = PaymentGateway::where('slug', '=', 'mcb')->with('bank')->first();
        return view('payments.mcb', [
            'session_id' => $request->query('session_id'),
            'order_number' => $request->query('order_number'),
            'version' => $request->query('version'),
            'gateway' => $gateway
        ]);
    }
}

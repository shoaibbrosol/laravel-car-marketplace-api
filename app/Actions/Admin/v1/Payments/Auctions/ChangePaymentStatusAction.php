<?php

namespace App\Actions\Admin\v1\Payments\Auctions;

use App\Enums\Admin\v1\PaymentMethods;
use App\Http\Payloads\Admin\v1\Payments\Auctions\PaymentStatusPayload;
use App\Models\AuctionSheetDetail;
use App\Models\Payment;
use App\Services\GenericEmail;
use App\Services\PaymentServices\AuctionSheetDetail\PaymentService;

final readonly class ChangePaymentStatusAction
{
    public function handle(PaymentStatusPayload $payload): Payment
    {
        $payment = Payment::findOrFail($payload->payment_id);
        $previousPaymentStatus = (string) ($payment->status ?? 'pending');
        $payment->status = $payload->status;
        $payment->save();

        activity()
            ->performedOn($payment)
            ->causedBy(auth()->user())
            ->useLog('payment_status_changed')
            ->withProperties([
                'method' => 'admin_change_auction_payment_status',
                'old_status' => $previousPaymentStatus,
                'new_status' => $payload->status,
                'order_id' => $payment->order_id,
            ])
            ->log("Payment status changed for order_id={$payment->order_id} from {$previousPaymentStatus} to {$payload->status}");
        $status = $payload->status == PaymentMethods::payment_status['PAID'] ? 'completed' : ($payload->status == 'failed' ? 'accepted' : 'rejected');
        $payment->order()->update([
            'payment_status' => $payload->status,
            'status' => $status
        ]);

        $auction = AuctionSheetDetail::findOrFail($payload->id);
        $auction->status = $payload->status == PaymentMethods::payment_status['PAID'] ? 'completed' : ($payload->status == 'failed' ? 'completed' : 'failed');
        $auction->save();

        activity()
                ->performedOn($auction)
                ->causedBy(auth()->user())
                ->useLog('auction_payment_status_changed')
                ->withProperties(['method' => 'auction_payment_status_changed', 'status' => 'success'])
                ->log(auth()->user()->name . ' changed payment status for auction ID ' . $auction->order_number . ' to ' . $payload->status);

        $paymentService = new PaymentService();
        $paymentService->fetchAndAttachAuctionSheet($auction, $auction->auction_id, $auction->chassis_number);

        if ($payload->status == PaymentMethods::payment_status['PAID']) {
            $emailData = [
                'name' => $auction->name,
                'email' => $auction->email,
                'id' => $auction->auction_id,
                'chassis_number' => $auction->chassis_number
            ];

            new GenericEmail(
                $auction->email,
                'Auction Sheet',
                'emails.auction_sheets.auction_sheet',
                $emailData
            );

            GenericEmail::sendEmail();
        }
        
        if ($payload->status == PaymentMethods::payment_status['FAILED']) {
            $emailData = [
                'name' => $auction->name,
                'email' => $auction->email
            ];

            new GenericEmail(
                $auction->email,
                'Auction Sheet',
                'emails.auction_sheets.auction_sheet_failed',
                $emailData
            );

            GenericEmail::sendEmail();
        }

        return $payment;
    }
}

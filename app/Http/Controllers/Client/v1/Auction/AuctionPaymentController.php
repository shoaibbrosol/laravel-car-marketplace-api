<?php

namespace App\Http\Controllers\Client\v1\Auction;

use App\Actions\Client\v1\AuctionSheet\AuctionPaymentAction;
use App\Events\Marketing\AuctionSheetVerificationCheckoutStarted;
use App\Events\Marketing\AuctionSheetVerificationPaymentsSuccess;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\v1\Auction\PaymentRequest;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;

class  AuctionPaymentController extends Controller
{
    public function __construct(private readonly AuctionPaymentAction $storeAction) {}

    public function __invoke(PaymentRequest $request)
    {
        try {
            $payload = $request->payload();
            $user = $request->user();

            if ($user) {
                $auctionSheetId = (string) ($payload->auction_id ?? '');
                $carName = $payload->car_name ?? null;

                AuctionSheetVerificationCheckoutStarted::dispatch(
                    $auctionSheetId,
                    (string) ($user->name ?? ''),
                    (int) $user->id,
                    $carName
                );
            }

            $data = $this->storeAction->handle($payload);
            
            if ($data instanceof Response || $data instanceof JsonResponse) {
                $content = $data->getContent();
                $array   = json_decode($content, true);

                $message = $array['message'] ?? null;
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'error' => $message,
                ], 500);
            }

            if (is_array($data) && !$data['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $data['message'],
                    'data' => null,
                ], $data['code']);
            }

            // dispatch event for marketing when checkout payment completed (success)
            if ($user && is_array($data) && ($data['success'] ?? false)) {
                $auctionSheetId = (string) ($payload->auction_id ?? '');
                $carName = $payload->car_name ?? null;

                AuctionSheetVerificationPaymentsSuccess::dispatch(
                    $auctionSheetId,
                    (string) ($user->name ?? ''),
                    (int) $user->id,
                    $carName
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Auction order placed successfully.',
                'data' => $data['data'],
                'paymentGateway' => $data['paymentGateway'],
                'url' => $data['url']
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to perform this action.',
            ], 403);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Mobile\v1\Auction;

use App\Actions\Mobile\v1\AuctionSheet\AuctionPaymentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\v1\Auction\PaymentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class  AuctionPaymentController extends Controller
{
     public function __construct(private readonly AuctionPaymentAction $storeAction)
    {
        
    }

    public function __invoke(PaymentRequest $request)
    {
        try {
            $data = $this->storeAction->handle($request->payload());
            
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

<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\General\v1\SyncSubscriptionsController;
use App\Http\Controllers\General\StoreBehalfController;
use App\Http\Controllers\Client\v1\Auction\AuctionReportController;
use App\Http\Controllers\Client\v1\Auction\AuctionReportControllerV2;
use App\Http\Controllers\Otp\WhatsappIsVerifiedController;
use App\Http\Controllers\Otp\WhatsappResendOtpController;
use App\Http\Controllers\Otp\WhatsappSendOtpController;
use App\Http\Controllers\Otp\WhatsappVerifyOtpController;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'can:view-activity-logs'])->get('/activity-logs', [ActivityLogController::class, 'api']);

Route::post('/subscriptions/sync', SyncSubscriptionsController::class)->middleware('api');

// Admin Apis
Route::prefix('admin/v1')
    ->as('admin-v1:')
    ->middleware('api')
    ->group(static function (): void {
        Route::get('/', fn() => response()->json(request()->route));

        Route::get('/auction-sheet-pdf/{chassis_no}/{auction_id}', AuctionReportControllerV2::class)->withoutMiddleware('auth:sanctum');

        Route::prefix('auth')->as('auth:')->group(base_path(
            path: 'routes/api/Admin/v1/auth.php',
        ))->middleware(['throttle:100,1']);

        // Dashboard
        Route::prefix('dashboard')->as('dashboard:')->group(base_path(
            path: 'routes/api/Admin/v1/dashboard.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:departments.manage_menu')->prefix('departments')->as('departments:')
            ->group(base_path(
                path: 'routes/api/Admin/v1/departments.php',
            ))
            ->middleware(['throttle:100,1', 'role_or_permission:super-admin|departments.view,super-admin']);

        Route::middleware('permission:users.manage_menu')->prefix('users')->as('users:')->group(base_path(
            path: 'routes/api/Admin/v1/users.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:categories.manage_menu')->prefix('categories')->as('categories:')->group(base_path(
            path: 'routes/api/Admin/v1/categories.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('faqs')->as('faqs:')->group(base_path(
            path: 'routes/api/Admin/v1/faqs.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('generic')->as('generic:')->group(base_path(
            path: 'routes/api/Admin/v1/generic.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:sub_categories.manage_menu')->prefix('sub-categories')->as('sub_categories:')->group(base_path(
            path: 'routes/api/Admin/v1/sub-categories.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:roles.manage_menu')->prefix('roles')->as('roles:')->group(base_path(
            path: 'routes/api/Admin/v1/roles.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('media')->as('media:')->group(base_path(
            path: 'routes/api/Admin/v1/media.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:permissions.manage_menu')->prefix('permissions')->as('permissions:')->group(base_path(
            path: 'routes/api/Admin/v1/permissions.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:attributes.manage_menu')->prefix('attributes')->as('attributes:')->group(base_path(
            path: 'routes/api/Admin/v1/attributes.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:options.manage_menu')->prefix('attributes-values')->as('attributes-values:')->group(base_path(
            path: 'routes/api/Admin/v1/attributes-values.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:brands.manage_menu')->prefix('brands')->as('brands:')->group(base_path(
            path: 'routes/api/Admin/v1/brands.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('banners')->as('banners:')->group(base_path(
            path: 'routes/api/Admin/v1/banners.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('banner-media')->as('banner-media:')->group(base_path(
            path: 'routes/api/Admin/v1/banner-media.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('newsletter')->as('newsletter:')->group(base_path(
            path: 'routes/api/Admin/v1/newsletter.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('colors')->as('colors:')->group(base_path(
            path: 'routes/api/Admin/v1/colors.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('external-links')->as('external-links:')->group(base_path(
            path: 'routes/api/Admin/v1/external-links.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:banks.manage_menu')->prefix('banks')->as('banks:')->group(base_path(
            path: 'routes/api/Admin/v1/banks.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('years')->as('years:')->group(base_path(
            path: 'routes/api/Admin/v1/years.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:makes.manage_menu')->prefix('makes')->as('makes:')->group(base_path(
            path: 'routes/api/Admin/v1/makes.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:models.manage_menu')->prefix('models')->as('models:')->group(base_path(
            path: 'routes/api/Admin/v1/models.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:variants.manage_menu')->prefix('variants')->as('variants:')->group(base_path(
            path: 'routes/api/Admin/v1/variants.php',
        ))->middleware(['throttle:100,1']);

        Route::middleware('permission:quota_payments.manage_menu')->prefix('quota')->as('quota:')->group(base_path(
            path: 'routes/api/Admin/v1/quota.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('wishlists')->as('wishlists:')->group(base_path(
            path: 'routes/api/Admin/v1/wishlists.php',
        ))->middleware(['throttle:100,1']);


        Route::prefix('settings')->as('settings:')->group(base_path(
            path: 'routes/api/Admin/v1/settings.php',
        ))->middleware(['throttle:100,1']);

        // Admin Posts (Used Cars) routes
        Route::middleware('permission:ads_management.manage_menu')->prefix('posts')->as('posts:')->group(base_path(
            path: 'routes/api/Admin/v1/posts.php',
        ))->middleware(['throttle:100,1']);
        // Location listings (Admin)
        Route::prefix('location')
            ->as('location:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Admin/v1/location.php',
            ));

        Route::middleware('permission:auction_payments.manage_menu')->prefix('payments')->as('payments:')->group(static function (): void {
            Route::prefix('auctions')->as('auctions:')->group(base_path(
                path: 'routes/api/Admin/v1/payments/auctions.php',
            ))->middleware(['throttle:100,1']);

            Route::prefix('payment')->as('payment:')->group(base_path(
                path: 'routes/api/Admin/v1/payments/payments.php',
            ))->middleware(['throttle:100,1']);
        });

        // Simple test endpoint for WhatsappService
        Route::post('test/whatsapp', function (Request $request) {
            $data = $request->validate([
                'phone' => ['required', 'string'],
                'message' => ['required', 'string'],
            ]);

            $result = WhatsappService::sendWhatsappMessage($data['phone'], $data['message']);

            return response()->json([
                'success' => true === $result,
                'result' => $result,
            ]);
        })->middleware(['throttle:10,1'])->name('test:whatsapp');

        Route::prefix('activity-logs')
            ->as('activity-logs:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Admin/v1/activity-logs.php',
            ));

        Route::prefix('chats')->as('chats:')->group(base_path(
            path: 'routes/api/Admin/v1/chats.php',
        ))->middleware(['throttle:100,1']);


        Route::prefix('promotions')->as('promotions:')->group(base_path(
            path: 'routes/api/Admin/v1/promotions.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('modules')->as('modules:')->group(base_path(
            path: 'routes/api/Admin/v1/modules.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscription-products')->as('subscription-products:')->group(base_path(
            path: 'routes/api/Admin/v1/subscription-products.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscription-plans')->as('subscription-plans:')->group(base_path(
            path: 'routes/api/Admin/v1/subscription-plans.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscriptions')->as('subscriptions:')->group(base_path(
            path: 'routes/api/Admin/v1/subscriptions.php',
        ))->middleware(['throttle:100,1']);
        Route::prefix('inspection')
            ->as('inspection:')
            ->middleware(['throttle:100,1'])
            ->group(base_path('routes/api/Admin/v1/inspection.php'));

        Route::prefix('subscription-entitlement-usage-histories')
            ->as('subscription-entitlement-usage-histories:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Admin/v1/subscription-entitlement-usage-histories.php',
            ));

        Route::prefix('orders')
            ->as('orders:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Admin/v1/orders.php',
            ));

        Route::prefix('order-items')
            ->as('order-items:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Admin/v1/order-items.php',
            ));

        Route::prefix('transactions')
            ->as('transactions:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Admin/v1/transactions.php',
            ));
    });


// OTP api
Route::prefix('otp/v1')
    ->as('otp-v1:')
    ->middleware('api')
    ->group(base_path(
        path: 'routes/api/General/v1/opt.php',
    ));

// Direct mapping to ensure paths like /otp/v1/whatsapp/* work regardless of nested file prefixes
Route::prefix('otp/v1/whatsapp')
    ->middleware('api')
    ->group(static function (): void {
        Route::post('send', WhatsappSendOtpController::class);
        Route::post('resend', WhatsappResendOtpController::class);
        Route::post('verify', WhatsappVerifyOtpController::class);
        Route::post('is-verified', WhatsappIsVerifiedController::class);
    });

// Clients api
Route::prefix('client/v1')
    ->as('client-v1:')
    ->middleware('api')
    ->group(static function (): void {
        Route::get('/', fn() => response()->json(request()->route));

        Route::get('/auction-sheet-pdf/{chassis_no}/{auction_id}', AuctionReportControllerV2::class)->withoutMiddleware('auth:sanctum');

        Route::prefix('auth')->as('auth:')->group(base_path(
            path: 'routes/api/Admin/v1/auth.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('otp')->as('otp:')->group(base_path(
            path: 'routes/api/Admin/v1/otp.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('auction')->as('auction:')->group(base_path(
            path: 'routes/api/Client/v1/auction.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('payment')
            ->as('payment:')
            ->middleware('api')
            ->group(base_path(path: 'routes/api/Payment/payment.php'));
        Route::prefix('quota')->as('quota:')->middleware(['api', 'auth'])->group(base_path(
            path: 'routes/api/Client/v1/quota.php',
        ));

        // New Cars (Client) - top-level as per spec: /api/new-cars
        Route::prefix('new-cars')
            ->as('new-cars:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/new-cars.php',
            ));

        Route::prefix('orders')
            ->as('orders:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/orders.php',
            ));


        // FAQs (Client)
        Route::prefix('faqs')
            ->as('faqs:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/faqs.php',
            ));

        // External Links (Client)
        Route::prefix('external-links')
            ->as('external-links:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/external-links.php',
            ));

        // Newsletter (Client)
        Route::prefix('newsletter')
            ->as('newsletter:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/newsletter.php',
            ));

        // Home Search (Client) - top-level home page quick search
        Route::prefix('home-search')
            ->as('home-search:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/home-search.php',
            ));

        // Used Cars (Client) - top-level: /api/client/v1/used-cars
        Route::prefix('used-cars')
            ->as('used-cars:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/used-cars.php',
            ));
        // Me (Client) - authenticated user endpoints
        Route::prefix('me')
            ->as('me:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/me.php',
            ));
        // Colors (Client)
        Route::prefix('colors')
            ->as('colors:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/colors.php',
            ));
        // Location listings
        Route::prefix('location')
            ->as('location:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/location.php',
            ));

        Route::prefix('media')
            ->as('media:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/media.php',
            ));

        Route::prefix('wishlists')
            ->as('wishlists:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/wishlists.php',
            ));

        Route::prefix('banners')
            ->as('banners:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/banners.php',
            ));
        Route::prefix('notification')->as('notification:')->group(base_path(
            path: 'routes/api/Client/v1/notification.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('user')->as('users:')->group(base_path(
            path: 'routes/api/Client/v1/users.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('chats')->as('chats:')->group(base_path(
            path: 'routes/api/Admin/v1/chats.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('inspection')
            ->as('inspection:')
            ->middleware(['throttle:100,1'])
            ->group(base_path('routes/api/Client/v1/inspection.php'));
        Route::prefix('mcb')->as('mcb:')->group(base_path(
            path: 'routes/api/Client/v1/mcb.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscription-plans')->as('subscription-plans:')->group(base_path(
            path: 'routes/api/Client/v1/subscription-plans.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscription-products')->as('subscription-products:')->group(base_path(
            path: 'routes/api/Client/v1/subscription-products.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscriptions')->as('subscriptions:')->group(base_path(
            path: 'routes/api/Client/v1/subscriptions.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('marketing')->as('marketing:')->group(base_path(
            path: 'routes/api/Client/v1/marketing.php',
        ))->middleware(['throttle:100,1']);
    });


// Mobile api
Route::prefix('mobile/v1')
    ->as('mobile-v1:')
    ->middleware('api')
    ->group(static function (): void {
        // New Cars (Mobile) - top-level as per spec: /api/new-cars

        Route::prefix('user')->as('users:')->group(base_path(
            path: 'routes/api/Client/v1/users.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('user')->as('users:')->group(base_path(
            path: 'routes/api/Mobile/v1/users.php',
        ))->middleware(['throttle:100,1']);

        Route::post('create-behalf', StoreBehalfController::class)->middleware('auth:sanctum');

        Route::get('/auction-sheet-pdf/{chassis_no}/{auction_id}', AuctionReportControllerV2::class)->withoutMiddleware('auth:sanctum');
        

        Route::prefix('new-cars')
            ->as('new-cars:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/new-cars.php',
            ));

        // Used Cars (Mobile)
        Route::prefix('used-cars')
            ->as('used-cars:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/used-cars.php',
            ));

        // FAQs (Mobile)
        Route::prefix('faqs')
            ->as('faqs:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/faqs.php',
            ));

        // External Links (Mobile)
        Route::prefix('external-links')
            ->as('external-links:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/external-links.php',
            ));

        // Newsletter (Mobile)
        Route::prefix('newsletter')
            ->as('newsletter:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/newsletter.php',
            ));

        // Home Search (mobile) - top-level home page quick search
        Route::prefix('home-search')
            ->as('home-search:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/home-search.php',
            ));

        Route::prefix('media')->as('media:')->group(base_path(
            path: 'routes/api/Admin/v1/media.php',
        ))->middleware(['throttle:100,1']);

        // Colors (Mobile)
        Route::prefix('colors')
            ->as('colors:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/colors.php',
            ));

        Route::prefix('auction')
            ->as('auction:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/auction.php',
            ));

        Route::prefix('quota')
            ->as('quota:')
            ->middleware(['api', 'auth'])
            ->group(base_path(
                path: 'routes/api/Mobile/v1/quota.php',
            ));

        Route::prefix('wishlists')
            ->as('wishlists:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/wishlists.php',
            ));

        // Route::prefix('auth')
        //     ->as('auth:')
        //     ->middleware('api')
        //     ->group(base_path(
        //         path: 'routes/api/Mobile/v1/auth.php',
        //     ));


        Route::prefix('auth')->as('auth:')->group(base_path(
            path: 'routes/api/Admin/v1/auth.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('otp')->as('otp:')->group(base_path(
            path: 'routes/api/Admin/v1/otp.php',
        ))->middleware(['throttle:100,1']);
        // Location listings
        Route::prefix('location')
            ->as('location:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/location.php',
            ));

        Route::prefix('media')
            ->as('media:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/media.php',
            ));

        Route::prefix('banners')
            ->as('banners:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/banners.php',
            ));
        // Me (Mobile) - authenticated user endpoints
        Route::prefix('me')
            ->as('me:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Mobile/v1/me.php',
            ));
        Route::prefix('notification')->as('notification:')->group(base_path(
            path: 'routes/api/Mobile/v1/notification.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('chats')->as('chats:')->group(base_path(
            path: 'routes/api/Admin/v1/chats.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscription-plans')->as('subscription-plans:')->group(base_path(
            path: 'routes/api/Mobile/v1/subscription-plans.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscriptions')->as('subscriptions:')->group(base_path(
            path: 'routes/api/Mobile/v1/subscriptions.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('subscription-products')->as('subscription-products:')->group(base_path(
            path: 'routes/api/Mobile/v1/subscription-products.php',
        ))->middleware(['throttle:100,1']);

        Route::prefix('orders')
            ->as('orders:')
            ->middleware('api')
            ->group(base_path(
                path: 'routes/api/Client/v1/orders.php',
            ));

        Route::prefix('payment')
            ->as('payment:')
            ->middleware('api')
            ->group(base_path(path: 'routes/api/Payment/payment.php'));

         Route::prefix('inspection')
             ->as('inspection:')
             ->middleware(['throttle:100,1'])
             ->group(base_path('routes/api/Mobile/v1/inspection.php'));
    });



Route::prefix('v2')->as('v2')->group(static function (): void {
    Route::get('/', fn() => response()->json(request()->route));
});

Route::get('/generate-hash', function (): void {

    $HS_ChannelId = "1001";
    $HS_IsRedirectionRequest = "0";
    $HS_MerchantId = "15232";
    $HS_StoreId = "021120";
    $HS_ReturnURL = "https://wisewmarket.com.pk/payment/success";
    $HS_MerchantHash = "c4ca/k9t5DQ=";
    $HS_MerchantUsername = "kopodi";
    $HS_MerchantPassword = "02O63SI+sClvFzk4yqF7CA==";
    $HS_TransactionReferenceNumber = "125554";

    $key = "j3ncMSVSnsR6MyAA";
    $iv = "0851101739514676";
    $cipher = "aes-128-cbc";

    $mapString
        = "HS_ChannelId={$HS_ChannelId}"
        . "&HS_IsRedirectionRequest={$HS_IsRedirectionRequest}"
        . "&HS_MerchantId={$HS_MerchantId}"
        . "&HS_StoreId={$HS_StoreId}"
        . "&HS_MerchantHash={$HS_MerchantHash}"
        . "&HS_MerchantPassword={$HS_MerchantPassword}"
        . "&HS_MerchantUsername={$HS_MerchantUsername}"
        . "&HS_TransactionReferenceNumber={$HS_TransactionReferenceNumber}"
        . "&HS_ReturnURL={$HS_ReturnURL}";

    $cipher_text = openssl_encrypt($mapString, $cipher, $key, OPENSSL_RAW_DATA, $iv);
    $hashRequest = base64_encode($cipher_text);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://sandbox.bankalfalah.com/HS/HS/HS',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode([
            "HS_IsRedirectionRequest"          => "0", // 0 = server API request
            "HS_RequestHash"                   => $hashRequest,
            "HS_ChannelId"                     => $HS_ChannelId,
            "HS_ReturnURL"                     => $HS_ReturnURL,
            "HS_MerchantId"                    => $HS_MerchantId,
            "HS_StoreId"                       => $HS_StoreId,
            "HS_MerchantHash"                  => $HS_MerchantHash,
            "HS_MerchantUsername"              => $HS_MerchantUsername,
            "HS_MerchantPassword"              => $HS_MerchantPassword,
            "HS_TransactionReferenceNumber"    => $HS_TransactionReferenceNumber,
        ]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    echo $response;
});

Route::get('/generate-card-hash', function (): void {

    // Input field values
    $ChannelId = "1001";
    $Currency = "PKR";
    $IsBIN = "0";
    $ReturnURL = "https://wisemarket.com.pk/payment/success";
    $MerchantId = "15232";
    $StoreId = "021120";
    $MerchantHash = "c4ca/k9t5DQ=";
    $MerchantUsername = "kopodi";
    $MerchantPassword = "02O63SI+sClvFzk4yqF7CA==";

    // Dynamic fields
    $TransactionTypeId = "3";                      // Card Payment
    $TransactionReferenceNumber = "ORD-12345";     // Example
    $TransactionAmount = "500";                    // Example
    $AuthToken = "heuBok7rFreNnsaTD9Q37fOJQrdNnGvZqwi6BDAy97oRU3pZDW0eBK8ZECHO7m3XrgbRwPHWpvcZwNe5SVqD87WpAvMYZrFFUQgjHtkB40cSuplCNmeiFsmTJEIQmjeM3K5wmuaDVxlu2";                               // if required

    // Encryption Keys
    $key = "j3ncMSVSnsR6MyAA";
    $iv  = "0851101739514676";
    $cipher = "aes-128-cbc";

    // Map string (Order must match Alfalah docs)
    $mapString
        = "ChannelId={$ChannelId}"
        . "&Currency={$Currency}"
        . "&IsBIN={$IsBIN}"
        . "&ReturnURL={$ReturnURL}"
        . "&MerchantId={$MerchantId}"
        . "&StoreId={$StoreId}"
        . "&MerchantHash={$MerchantHash}"
        . "&MerchantPassword={$MerchantPassword}"
        . "&MerchantUsername={$MerchantUsername}"
        . "&TransactionTypeId={$TransactionTypeId}"
        . "&TransactionReferenceNumber={$TransactionReferenceNumber}"
        . "&TransactionAmount={$TransactionAmount}";

    // Encrypt AES-128-CBC
    $cipher_text = openssl_encrypt($mapString, $cipher, $key, OPENSSL_RAW_DATA, $iv);
    $RequestHash = base64_encode($cipher_text);

    // API POST
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL            => 'https://sandbox.bankalfalah.com/SSO/SSO/SSO',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => json_encode([
            "AuthToken"                   => $AuthToken,
            "RequestHash"                 => $RequestHash,
            "ChannelId"                   => $ChannelId,
            "Currency"                    => $Currency,
            "IsBIN"                       => $IsBIN,
            "ReturnURL"                   => $ReturnURL,
            "MerchantId"                  => $MerchantId,
            "StoreId"                     => $StoreId,
            "MerchantHash"                => $MerchantHash,
            "MerchantUsername"            => $MerchantUsername,
            "MerchantPassword"            => $MerchantPassword,
            "TransactionTypeId"           => $TransactionTypeId,
            "TransactionReferenceNumber"  => $TransactionReferenceNumber,
            "TransactionAmount"           => $TransactionAmount,
        ]),
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    echo "Generated RequestHash:<br>";
    echo $RequestHash . "<br><br>";

    echo "API Response:<br>";
    echo $response;
});

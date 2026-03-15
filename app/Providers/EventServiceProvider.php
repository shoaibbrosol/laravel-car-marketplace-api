<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [

        // Page
        \App\Events\Marketing\PageViewed::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        // Auth
        \App\Events\Marketing\SignupStarted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\SignupCompleted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\LoginStarted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\LoginCompleted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        // Ads
        \App\Events\Marketing\AdPostingStarted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\AdCarDetailsAdded::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\AdSubmitted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\FeatureAdSubmitted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        // Auction Sheet
        \App\Events\Marketing\AuctionSheetVerificationStarted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\AuctionSheetVerificationCheckoutStarted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\AuctionSheetVerificationPaymentsSuccess::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        // Car Inspection
        \App\Events\Marketing\CarInspectionServiceUserDetails::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\CarInspectionServiceCarDetails::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        \App\Events\Marketing\CarInpesctionServiceBookedSuccess::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

        // Car Search
        \App\Events\Marketing\CarSearchStarted::class => [
            \App\Listeners\Marketing\SendToMarketing::class,
        ],

    ];
}

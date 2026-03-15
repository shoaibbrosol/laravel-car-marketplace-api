<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Observers\Admin\v1\UserObserver;
use App\Models\Attribute;
use App\Observers\Admin\v1\AttributeObserver;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void 
    {
        Schema::defaultStringLength(191);
        User::observe(UserObserver::class);
        Attribute::observe(AttributeObserver::class);

        /* Gate::define('view-activity-logs', function ($user) {
            // replace with your admin check
            return $user->is_admin ?? false;
        }); */

        Gate::define('view-activity-logs', function ($user) {
            return $user->hasPermissionTo('view activity logs');
        });
    }
}

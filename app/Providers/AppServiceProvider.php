<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Trip;
use App\Observers\UserObserver;
use App\Observers\TripObserver;
use Illuminate\Support\ServiceProvider;
use App\Observers\UserSubscriptionObserver;
use App\Models\UserSubscription;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);
        Trip::observe(TripObserver::class);
        UserSubscription::observe(UserSubscriptionObserver::class);
    }
}

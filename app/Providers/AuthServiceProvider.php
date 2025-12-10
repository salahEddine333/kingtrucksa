<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Plan;
use App\Policies\UserPolicy;
use App\Policies\PlanPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
        Plan::class => PlanPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}

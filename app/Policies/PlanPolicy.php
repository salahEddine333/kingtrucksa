<?php

namespace App\Policies;

use App\Models\Plan;
use App\Models\Admin;

class PlanPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return true;
    }

    public function view(Admin $admin, Plan $plan): bool
    {
        return true;
    }

    public function create(Admin $admin): bool
    {
        return true;
    }

    public function update(Admin $admin, Plan $plan): bool
    {
        return true;
    }

    public function delete(Admin $admin, Plan $plan): bool
    {
        return $plan->users()->count() === 0;
    }
}
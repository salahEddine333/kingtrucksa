<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Driver;

class DriverPolicy
{
    public function view(User $user, Driver $driver)
    {
        return $driver->user_id === $user->id;
    }

    public function update(User $user, Driver $driver)
    {
        return $driver->user_id === $user->id;
    }

    public function delete(User $user, Driver $driver)
    {
        return $driver->user_id === $user->id;
    }
}

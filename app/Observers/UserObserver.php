<?php
namespace App\Observers;

use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        try {
            // Automatically subscribe new users to the free plan
            $user->subscribeToFreePlan();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
    public function deleting(User $user)
    {
        if ($user->user_type === 'individual' && $user->driver) {
            $user->driver->delete();
        }
    }
}

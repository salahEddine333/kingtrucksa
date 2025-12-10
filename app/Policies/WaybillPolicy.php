<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Waybill;

class WaybillPolicy
{
    public function view(User $user, Waybill $waybill): bool
    {
        return $user->id === $waybill->trip->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Waybill $waybill): bool
    {
        return $user->id === $waybill->trip->user_id;
    }

    public function delete(User $user, Waybill $waybill): bool
    {
        return $user->id === $waybill->trip->user_id && $waybill->status === 'pending';
    }
}

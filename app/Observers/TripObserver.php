<?php

namespace App\Observers;

use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TripObserver
{
    public function retrieved(Trip $trip)
    {
        $this->checkAndUpdateExpiredStatus($trip);
    }

    public function created(Trip $trip)
    {
        $this->checkAndUpdateExpiredStatus($trip);
    }

    public function updated(Trip $trip)
    {
        $this->checkAndUpdateExpiredStatus($trip);
    }

    private function checkAndUpdateExpiredStatus(Trip $trip)
    {
        if (!$trip->expected_delivery_date) {
            return;
        }

        $now = Carbon::now();
        $expectedDelivery = Carbon::parse($trip->expected_delivery_date);

        if ($now->isAfter($expectedDelivery) && $trip->status !== 'expired' && $trip->status !== 'completed' && $trip->status !== 'cancelled') {
            $trip->forceFill(['status' => 'expired'])->saveQuietly();

            Log::info('Trip auto-expired by observer', [
                'trip_id' => $trip->id,
                'expected_delivery_date' => $trip->expected_delivery_date,
                'current_date' => $now->format('Y-m-d'),
                'previous_status' => $trip->getOriginal('status')
            ]);
        }
    }
}

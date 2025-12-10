<?php

namespace App\Console\Commands;

use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireTrips extends Command
{
    protected $signature = 'trips:expire';

    protected $description = 'Automatically expire trips that have passed their expected delivery date';

    public function handle()
    {
        $this->info('Starting trip expiration check...');

        $now = Carbon::now();

        try {
            $expiredTrips = Trip::where('status', '!=', 'expired')
                ->where('status', '!=', 'completed')
                ->where('status', '!=', 'cancelled')
                ->where('expected_delivery_date', '<', $now->format('Y-m-d'))
                ->get();

            $count = $expiredTrips->count();

            if ($count === 0) {
                $this->info('No trips to expire.');
                Log::info('Trip expiration check completed: no trips to expire');
                return Command::SUCCESS;
            }

            foreach ($expiredTrips as $trip) {
                $trip->update(['status' => 'expired']);

                Log::info('Trip expired by scheduled command', [
                    'trip_id' => $trip->id,
                    'expected_delivery_date' => $trip->expected_delivery_date,
                    'current_date' => $now->format('Y-m-d'),
                    'previous_status' => $trip->getOriginal('status')
                ]);
            }

            $this->info("Successfully expired {$count} trip(s).");
            Log::info('Trip expiration check completed', ['expired_count' => $count]);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Error during trip expiration: {$e->getMessage()}");
            Log::error('Error during trip expiration', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return Command::FAILURE;
        }
    }
}

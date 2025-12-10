<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('trips:expire')->daily()->at('00:01');
//        $schedule->command('subscriptions:check-expired')->daily();
        $schedule->command('subscriptions:check-expired')
            ->dailyAt('00:00')
            ->name('check-expired-subscriptions')
            ->description('Check and update expired subscriptions daily');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

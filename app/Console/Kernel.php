<?php

namespace App\Console;

use App\Jobs\FetchOilPricesJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Fetch oil prices hourly
        $schedule->job(new FetchOilPricesJob)
            ->hourly()
            ->onOneServer()
            ->withoutOverlapping(30);

        // Note: Additional jobs would be scheduled here:
        // - DispatchNotificationsJob every 5 minutes
        // - CleanupErrorLogsJob daily at 2 AM
        // - GenerateXmlSitemapJob daily at 3 AM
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

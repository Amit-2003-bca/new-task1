<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\UserMembership;
use App\Models\User;
use App\Notifications\GracePeriodNotification;
use Notification;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('membership:expiry-reminder')->daily();
        $schedule->command('membership:expiry-reminder')->everyMinute();
        $schedule->command('membership:7days-reminder')->everyMinute();
        $schedule->command('membership:grace-reminder')->everyMinute();
        $schedule->command('constantcontact:refresh-token')->hourly();
               
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}

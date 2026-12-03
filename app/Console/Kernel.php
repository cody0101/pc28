<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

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
        //* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
         $schedule->command('paycheck')->everyMinute();
         $schedule->command('updateodds')->everyTenMinutes();
//        $schedule->command('delmessage')->everyMinute();
//        $schedule->command('ad')->everyMinute();
//        $schedule->command('pinchat')->hourly();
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

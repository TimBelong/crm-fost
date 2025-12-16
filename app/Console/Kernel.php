<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\MailGrabPdfCommand::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('tickets:notify-expired-recurring-tickets')->dailyAt('09:00');
        $schedule->command('tickets:notify-expired-single-tickets')->dailyAt('09:00');
        $schedule->command('tickets:notify-ticket-reminder')->everyTwoHours();
        $schedule->command('tickets:generate-recurring')->everyFifteenMinutes();
        $schedule->command('app:restore-visits')->everyFiveMinutes();
        $schedule->command('orders:rescan-emails')->dailyAt('22:07');
//        $schedule->command('mail:grab-pdf')->everyFiveMinutes();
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

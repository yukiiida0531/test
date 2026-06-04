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
        Commands\CheckDailyReport::Class,
        Commands\DailyUpdatePaidHoliday::Class,       
        Commands\MonthlyUpdatePaidHoliday::Class,       
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('paidholiday:daily-update')->dailyAt('07:00');       //毎日 7時実行
        $schedule->command('daily-report:check')->dailyAt('10:00');             //毎日 10時実行
        $schedule->command('paidholiday:monthly-update')->monthlyOn(5, '08:00');//毎月5日　8時実行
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

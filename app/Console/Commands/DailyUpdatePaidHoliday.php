<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PaidHolidayService;

class DailyUpdatePaidHoliday extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'paidholiday:daily-update {date=null}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calcurate attendance rate';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        Log::debug('command.dailyUpdatePaidHoliday START');
        $date1 = $this->argument('date');

        try {
            if ($date1!='null') {
                $date1 = new Carbon($date1);
            } else {
                $date1 = Carbon::now();
            }

            $date2 = $date1->copy()->addDays(-1);
            $date1 = $date1->format('Y-m-d');
            $date2 = $date2->format('Y-m-d');
            Log::debug('command.dailyUpdatePaidHoliday', ['date1' => $date1,'date2' => $date2]);

            PaidHolidayService::dailyUpdateAttendanceRate($date2);
            PaidHolidayService::dailyUpdateNextGranted($date1);
            PaidHolidayService::sendTaken5daysCheckedMail(5,$date1);
            PaidHolidayService::sendTaken5daysCheckedMail(4,$date1);
            PaidHolidayService::sendTaken5daysCheckedMail(3,$date1);
            PaidHolidayService::sendTaken5daysCheckedMail(2,$date1);
            PaidHolidayService::sendTaken5daysCheckedMail(1,$date1);
        } catch (\Exception $e) {
            Log::error('command.dailyUpdatePaidHoliday: error', [$e->__toString()]);
        }
        Log::debug('command.dailyUpdatePaidHoliday END ');
    }
}

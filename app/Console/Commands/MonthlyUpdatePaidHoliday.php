<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PaidHolidayService;

class MonthlyUpdatePaidHoliday extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'paidholiday:monthly-update {date=null}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Confirmed attendance rate';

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
        Log::debug('command.monthlyUpdatePaidHoliday START');
        $date = $this->argument('date');

        try {
            if ($date!='null') {
                $date = new Carbon($date);
            } else {
                $date = Carbon::now();
            }
            $date = $date->format('Y-m-d');
            PaidHolidayService::monthlyUpdateAttendanceRate($date);

        } catch (\Exception $e) {
            Log::error('command.monthlyUpdatePaidHoliday: error', [$e->__toString()]);
        }
        Log::debug('command.monthlyUpdatePaidHoliday END ');
    }
}

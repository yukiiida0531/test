<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PaidHolidayService;

class PatchPaidHoliday extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'paidholiday:attendancerate {date=null}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate attendance rate';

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
        Log::debug('command.patchPaidHoliday START');
        $date = $this->argument('date');

        try {
            if ($date!='null') {
                $date = new Carbon($date);
            } else {
                $date = Carbon::now();
                $date = $date->addDays(-1);
            }
            $date = $date->format('Y-m-d');

            PaidHolidayService::dailyUpdateAttendanceRate($date);
        } catch (\Exception $e) {
            Log::error('command.patchPaidHoliday: error', [$e->__toString()]);
        }
        Log::debug('command.patchPaidHoliday END ');
    }
}

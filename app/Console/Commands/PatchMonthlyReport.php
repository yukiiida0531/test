<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use ReportService;

class PatchMonthlyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'monthly-report:patch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Patch of monthly  reports';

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
        Log::debug('command.patchMonthlyReport START');

        try {
            ReportService::patchMonthlyReport();
        } catch (\Exception $e) {
            Log::error('command.patchMonthlyReport: error', [$e->__toString()]);
        }
        Log::debug('command.patchMonthlyReport END ');
    }
}

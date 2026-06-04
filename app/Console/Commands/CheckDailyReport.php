<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use ReportService;
use ApprovalService;

class CheckDailyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'daily-report:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for omissions in daily reports';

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
        Log::debug('command.checkDailyReport');

        try {
            ReportService::sendDailyReportMail();
            ReportService::sendOvertimeReportMail();
            ApprovalService::sendApprovalServerUpdateMail(0);
            ApprovalService::sendApprovalServerUpdateMail(1);
            ApprovalService::sendApprovalServerUpdateMail(2);
            ApprovalService::sendApprovalServerUpdateMail(3);
            ApprovalService::sendApprovalServerUpdateMail(4);
            ApprovalService::sendApprovalServerUpdateMail(5);
            ApprovalService::sendApprovalServerUpdateMail(6);
            ApprovalService::sendApprovalServerUpdateMail(7);
            ApprovalService::sendApprovalServerUpdateMail(8);
            ApprovalService::sendApprovalServerUpdateMail(9);
            ApprovalService::sendApprovalServerUpdateMail(10);
            ApprovalService::sendApprovalServerUpdateMail(11);
            ApprovalService::sendApprovalServerUpdateMail(12);
            ApprovalService::sendApprovalServerUpdateMail(13);
            ApprovalService::sendApprovalServerUpdateMail(14);
            ApprovalService::sendApprovalServerUpdateMail(30);
            ApprovalService::sendApprovalServerUpdateMail(60);
        } catch (\Exception $e) {
            Log::error('command.checkDailyReport: error', [$e->__toString()]);
        }
    }
}

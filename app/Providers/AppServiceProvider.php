<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

use App\Services\CompanyService;
use App\Services\ProjectService;
use App\Services\ProjectQuotationService;
use App\Services\ProjectBillService;
use App\Services\ProjectTotalBillService;
use App\Services\ProjectWorkingTimeService;
use App\Services\ProjectTaskService;
use App\Services\ProjectSupplierService;
use App\Services\UserService;
use App\Services\NoticeService;
use App\Services\ReportService;
use App\Services\EvmService;
use App\Services\TaxService;
use App\Services\WebRequestService;
use App\Services\HolidayService;
use App\Services\AttendanceService;
use App\Services\AggregateService;
use App\Services\ApprovalService;
use App\Services\LeaveService;
use App\Services\PaidHolidayService;
use App\Services\SettingService;
use App\Services\SegmentService;
use App\Services\DeptSegmentService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('CompanyService', CompanyService::class);
        $this->app->bind('ProjectService', ProjectService::class);
        $this->app->bind('ProjectQuotationService', ProjectQuotationService::class);
        $this->app->bind('ProjectBillService', ProjectBillService::class);
        $this->app->bind('ProjectTotalBillService', ProjectTotalBillService::class);
        $this->app->bind('ProjectWorkingTimeService', ProjectWorkingTimeService::class);
        $this->app->bind('ProjectTaskService', ProjectTaskService::class);
        $this->app->bind('ProjectSupplierService', ProjectSupplierService::class);
        $this->app->bind('UserService', UserService::class);
        $this->app->bind('NoticeService', NoticeService::class);
        $this->app->bind('ReportService', ReportService::class);
        $this->app->bind('EvmService', EvmService::class);
        $this->app->bind('TaxService', TaxService::class);
        $this->app->bind('WebRequestService', WebRequestService::class);
        $this->app->bind('HolidayService', HolidayService::class);
        $this->app->bind('AttendanceService', AttendanceService::class);
        $this->app->bind('AggregateService', AggregateService::class); 
        $this->app->bind('ApprovalService', ApprovalService::class); 
        $this->app->bind('LeaveService', LeaveService::class); 
        $this->app->bind('PaidHolidayService', PaidHolidayService::class); 
        $this->app->bind('SettingService', SettingService::class); 
        $this->app->bind('SegmentService', SegmentService::class); 
        $this->app->bind('DeptSegmentService', DeptSegmentService::class); 
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
      Schema::defaultStringLength(191);
    }
}

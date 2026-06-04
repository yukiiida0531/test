<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\AggregateSearchRequest;
use App\Http\Requests\Management\AggregateMonthlySearchRequest;
use App\Http\Requests\Management\AggregateCostSearchRequest;
use App\Http\Requests\Management\AggregateProjectCostSearchRequest;
use App\Http\Requests\Management\AggregateWorkingReportRequest;
use App\Http\Requests\Management\AggregateAttendanceSummaryRequest;
use App\Http\Requests\Management\AggregateAttendanceBookRequest;
use App\Exports\WorkTimeExport;
use App\Exports\MonthlyWorkTimeExport;
use App\Exports\CostExport;
use App\Exports\ProjectCostExport;
use ProjectService;
use AggregateService;
use UserService;

class AggregateController extends Controller
{
  /**
   * コンストラクタ
   *
   */
  public function __construct()
  {
      $this->middleware('auth');
  }

  /**
   * 表示
   *
   */
  public function index() {
    Log::debug('mng.aggregate.index');

    $user = Auth::user();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $groupDepts = ProjectService::getDepts(1,9);
    $users = UserService::getUserEmployeeCodeAndNames();

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'groupDepts' => $groupDepts,
      'users' => $users
    ];

    return view('mng.aggregate.index', $data);
  }

  public function outputWorkTimes(AggregateSearchRequest $request) {
    Log::debug('mng.aggregate.outputWorkTimes');

    DB::beginTransaction();
      try {
      $data = AggregateService::searchProjectTasks($request->all());

    } catch (\Exception $e) {
      Log::error('mng.aggregate.outputWorkTimes: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $view = view('mng.aggregate.worktime', $data);
    return Excel::download(new WorkTimeExport($view), '作業時間集計.xlsx');
  }

  public function outputMonthlyWorkTimes(AggregateMonthlySearchRequest $request) {
    Log::debug('mng.aggregate.outputMonthlyWorkTimes');

    $data = AggregateService::searchMonthlyTasks($request->all());

    $view = view('mng.aggregate.monthlyworktime', $data);
    return Excel::download(new MonthlyWorkTimeExport($view), '作業時間集計(月).xlsx');
  }

  public function outputCosts(AggregateCostSearchRequest $request) {
    Log::debug('mng.aggregate.outputCosts');

    if (!$data = AggregateService::searchProjectDetailsForCost($request->all())) {
      return;
    }

    $view = view('mng.aggregate.cost', $data);
    return Excel::download(new CostExport($view), '原価管理集計.xlsx');
  }

  public function outputCostsByProject(AggregateProjectCostSearchRequest $request) {
    Log::debug('mng.aggregate.outputCostsByProject');

    if (!$data = AggregateService::searchProjectDetailsForProjectCost($request->all())) {
      return;
    }

   $view = view('mng.aggregate.project', $data);
   return Excel::download(new ProjectCostExport($view), 'プロジェクト収支集計.xlsx');
  }

  public function exportWorkingReport(AggregateWorkingReportRequest $request) {
    Log::debug('mng.aggregate.exportWorkingReport');

    AggregateService::exportWorkingReport($request->all());

  }
  public function exportAttendanceSummary(AggregateAttendanceSummaryRequest $request) {
    Log::debug('mng.aggregate.exportAttendanceSummary');

    AggregateService::exportAttendanceSummary($request->all());

  }
  public function exportAttendanceBook(AggregateAttendanceBookRequest $request) {
    Log::debug('mng.aggregate.exportAttendanceBook');

    AggregateService::exportAttendanceBook($request->all());

  }

}

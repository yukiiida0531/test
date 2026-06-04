<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\ReportSearchRequest;
use App\Http\Requests\Management\ReportStoreRequest;
use Carbon\Carbon;
use ProjectService;
use ProjectTaskService;
use ProjectWorkingTimeService;
use UserService;
use ReportService;
use WebRequestService;
use AttendanceService;
use SettingService;

class ReportController extends Controller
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
   * 一覧表示
   *
   * @param ReportSearchRequest $request
   */
  public function index(ReportSearchRequest $request) {
    Log::debug('mng.report.index', [$request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $reports = empty($request->query()) ?
      [] : ReportService::searchReports($request->all(), config('common.pageSize'));

    $user = Auth::user();

    $depts = ProjectService::getDepts();
    $deptId = isset($request->dept) ? $request->dept : null;
    $users = UserService::getUserEmployeeCodeAndNames();

    $date = [
      'year' => $request->year,
      'month' => $request->month,
    ];

    // 検索条件をセッション登録
    $search = [
      'type' => 'reports',
      'sub_type' => 'reports',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    return view('mng.reports.index',  [
      'user' => $user,
      'date' => $date,
      'depts' => $depts,
      'users' => $users,
      'reports' => $reports,
      'allSubordinateIds' => $user->getAllSubordinateIds(),
    ]);
  }

  /**
   * 勤務報告書表示
   *
   * @param Request $request
   */
  public function show(Request $request, $employee_code,$isModify) {
    Log::debug('mng.report.show', ['request' => $request->all(), 'employee_code' => $employee_code, 'isModify' => $isModify]);

    $user = Auth::user();
    $isKeiei = isset($user->dept_id) && in_array($user->dept_id, config('common.report_role_keiei')) ? true : false;

    $targetUser = UserService::getUserByEmployeeCode($employee_code);
    if (!isset($targetUser)) {
      $data = ['error' => "未登録の社員番号が指定されました。"];
      return view('errors.error', $data);
    }

    $targetDate = isset($request->ym) ? $this->createDateFromYm($request->ym) : Carbon::now();
    $now = Carbon::now();

    if($targetDate->year==$now->year&&$targetDate->month==$now->month) {
      $targetDate = $now;
    }





    $startDate = $targetDate->clone()->setDay(1);
    $endDate = $targetDate->clone()->endOfMonth();

    $dayOfWeek = ReportService::getDayOfWeek($targetDate->year, $targetDate->month, range(1, $endDate->day));

    $monthlyReport = ReportService::getMonthlyReport($targetUser->id, $targetDate->year, $targetDate->month);
    if (!isset($monthlyReport)) {
      return view('errors.error', ['error' => '勤務報告書が登録されていません。']);
    }
    $dailyReports = ReportService::getDailyReports($targetUser->id, $startDate, $endDate);
    $dailyWorkingTimes = ReportService::getDailyWorkingTimes($targetUser->id, $startDate, $endDate);

    $aggregation = ReportService::aggregateMonthlyReport($targetUser->id, $targetDate->year, $targetDate->month);
    $webrequests = WebRequestService::getMonthlyWebreq($targetUser->id, $startDate, $endDate);
    $attendances = AttendanceService::getAttendances($targetUser->id, $startDate, $endDate);
    $approvalRank = ReportService::getApprovalRank($user, $targetUser);
    $baseTime = UserService::getBaseTimeByEmployeeCodeAndDate($targetUser->employee_code,$targetDate->format('Y-m-d'));
    $subscribedTimes = reportService::getSubscribedTimes($baseTime);
    $yms = ReportService::getYm();

    $date = [
      'year' => $targetDate->year,
      'month' => $targetDate->month,
      'day' => $targetDate->day,
      'endOfMonth' => $endDate->day,
      'dayOfWeek' => $dayOfWeek
    ];

    // セッション取得
    $search = $request->session()->get('search');

    return view('mng.reports.show',  [
      'user' => $user,
      'targetUser' => $targetUser,
      'date' => $date,
      'monthlyReport' => $monthlyReport,
      'dailyReports' => $dailyReports,
      'dailyWorkingTimes' => $dailyWorkingTimes,
      'aggregation' => $aggregation,
      'webreq' => $webrequests,
      'attendances' => $attendances,
      'approvalRank' => $approvalRank,
      'isMine' => false,
      'yms' => $yms,
      'search' => $search,
      'isKeiei' => $isKeiei,
      'isModify' => $isModify,
      'baseTime' => $baseTime,
      'subscribedTimes' => $subscribedTimes,
    ]);
  }

  /**
   * 勤務報告書編集
   *
   * @param Request $request
   * @param string $employee_code
   * @param string $number
   */
  public function edit(Request $request, $employee_code, $isModify, $number) {
    Log::debug('mng.report.edit', ['request' => $request->all(), 'isModify' => $isModify, 'number' => $number]);

    //$request->flash();
    $user = Auth::user();

    $targetUser = UserService::getUserByEmployeeCode($employee_code);
    $targetDate = isset($request->ym) ? $this->createDateFromYm($request->ym) : Carbon::now();
    if (isset($request->day)) {
      $days = range($request->day,$request->day);
    } else {
      $days = $this->getDivisionDays($targetDate->year, $targetDate->month, $number);
    }
    $startDate = $targetDate->clone()->setDay($days[0]);
    $endDate = $targetDate->clone()->setDay($days[count($days)-1]);
    $dayOfWeek = ReportService::getDayOfWeek($targetDate->year, $targetDate->month, $days);

    $projectTasks = ProjectTaskService::getMonthlyTasksByUserId($targetUser->id, $targetDate->year, $targetDate->month);
    $reports = ReportService::getDailyReports($targetUser->id, $startDate, $endDate);
    $workingTimes = ProjectWorkingTimeService::getMonthlyWorkingTime($targetUser->id, $startDate, $endDate);
    $baseTimes = ReportService::getDailyBaseTimes($targetUser->id, $targetDate->year, $targetDate->month, $startDate->day, $endDate->day);
    $currentDate = Carbon::createFromDate($targetDate->year,$targetDate->month,$days[0]);
    $baseTime = UserService::getBaseTimeByEmployeeCodeAndDate($targetUser->employee_code,$currentDate->format('Y-m-d'));
    $subscribedTimes = reportService::getSubscribedTimes($baseTime);

    $yms = ReportService::getYm();

    $settingDate = $targetDate->clone()->format('Y-m-d');
    $setting = SettingService::getSetting('SYSTEM_MEETING_PCODE',$settingDate);


    $date = [
      'year' => $targetDate->year,
      'month' => $targetDate->month,
      'day' => $targetDate->day,
      'endOfMonth' => $targetDate->clone()->endOfMonth()->day,
      'days' => $days,
      'dayOfWeek' => $dayOfWeek
    ];

    // セッション取得
    $search = $request->session()->get('search');

    return view('user.reports.edit', [
      'user' => $user,
      'targetUser' => $targetUser,
      'date' => $date,
      'projectTasks' => $projectTasks,
      'reports' => $reports,
      'workingTimes' => $workingTimes,
      'baseTime' => $baseTime,
      'baseTimes' => $baseTimes,
      'subscribedTimes' => $subscribedTimes,
      'isMine' => false,
      'yms' => $yms,
      'search' => $search,
      'isModify' => $isModify,
      'setting' => $setting,
    ]);
  }

    /**
   * 勤務報告書登録
   *
   * @param ReportStoreRequest $request
   * @param string $number
   */
  public function store(ReportStoreRequest $request, $employee_code, $isModify, $number=null) {
    Log::debug('mng.report.store', ['request' => $request->all(), 'employee_code' => $employee_code, 'isModify' => $isModify, 'number' => $number]);

    // $user = Auth::user();

    $user = UserService::getUserByEmployeeCode($employee_code);

    if (!isset($number)) {
      $day = Carbon::now()->day;
      if ($day <= 10) $number = 1;
      else if ($day >= 21) $number = 3;
      else $number = 2;
    }

    DB::beginTransaction();
    try {
      $result = ReportService::updateDailyReportsCheck($request->all());
      if ($result !== true) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $result = ReportService::updateDailyReports($user->id, $request->all());
      if ($result !== true) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $year = $request['year'];
      $month = $request['month'];
      $userId = $user->id;

      $result = ReportService::updateMonthlyReport($userId,$year,$month);
      if ($result !== true) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $result = ProjectWorkingTimeService::updateWorkingTimes($user->id, $request->all());
      if ($result !== true) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.report.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();
      $param = $this->getCurrentYmParam($request->year, $request->month);
      if (isset($request->targetDay)) {
        // $connector = empty($param) ? '?' : '&';
        // $param = $param.$connector.'day='.$request->targetDay;
        $successMessage = $request->month.'月'.$request->targetDay.'日の勤務報告書を更新しました。';
        return redirect('/mng/reports/'.$employee_code.'/'.$isModify.$param)->with('status', $successMessage);
      }

    // return redirect('/user/reports/'.$number.'/edit'.$param);
    $successMessage = '勤務報告書を更新しました。';
    return redirect('/mng/reports/'.$employee_code.'/'.$isModify.$param)->with('status', $successMessage);
  }
  /**
   * 年月からymパラメータを作成
   *
   * @param string $ym
   */

  private function getCurrentYmParam($year, $month) {
    $now = Carbon::now();
    $param = ($now->year!=$year || $now->month!=$month) ? '?ym='.$year.sprintf("%02d",$month) : '';
    var_dump($param);
    return $param;
  }

  /**
   * 勤務報告書出力
   *
   * @param Request $request
   * @param string $employee_code
   */
  public function export(Request $request, $employee_code, $isModify=null) {
    Log::debug('mng.report.export', ['request' => $request->all(), 'employee_code' => $employee_code]);

    $user = Auth::user();
    $isKeiei = isset($user->dept_id) && in_array($user->dept_id, config('common.report_role_keiei')) ? true : false;

    $targetDate = isset($request->ym) ? $this->createDateFromYm($request->ym) : Carbon::now();    
    $targetUser = UserService::getUserByEmployeeCode($employee_code);

    ReportService::export($targetUser->id, $targetDate->year, $targetDate->month, $isKeiei);
  }

  /**
   * 勤務報告書出力(複数)
   *
   * @param ReportSearchRequest $request
   */
  public function exportMultiple(ReportSearchRequest $request) {
    Log::debug('mng.report.exportMultiple', [$request->all()]);

    $data = $request->all();
    if (!isset($data['year'])) {
      $targetDate = Carbon::now();
      $data['year'] = $targetDate->year;
      $data['month'] = $targetDate->month;
    }

    $user = Auth::user();
    $isKeiei = isset($user->dept_id) && in_array($user->dept_id, config('common.report_role_keiei')) ? true : false;

    if (!ReportService::exportMultiple($data, $isKeiei)) {
      return redirect()
        ->back()
        ->withInput();
    }
  }

  /**
   * 分割日付取得
   *
   * @param string $year
   * @param string $month
   * @param string $number
   */
  private function getDivisionDays($year, $month, $number) {
    if ($number==1) return range(1,10);
    else if ($number==2) return range(11,20);
    else return range(21, Carbon::createFromDate($year, $month, 1)->endOfMonth()->day);
  }

  /**
   * 指定年月の一日の日付情報取得
   *
   * @param string $ym
   */
  private function createDateFromYm($ym) {
    $year = substr($ym, 0, 4);
    $month = substr($ym, 4, 2);
    return Carbon::createFromDate($year, $month, 1);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($error) {
    $day = isset($error['day']) ? $error['day'] : null;
    switch($error['code']) {
      case "R_UDR1":
        $key = 'All';
        $message = "基準時間が登録されていません。";
        break;
      case "R_UDR2":
        $key = 'holiday_class.'.$day;
        $message = "休暇の選択が正しくありません。";
        break;
      case "R_DD11":
        $key = 'holiday_class.'.$day;
        $message = "勤務時間が入力されていますが、休暇が選択されています。";
        break;
      case "R_DD21":
        $key = 'start_time.'.$day;
        $message = "半休(午前)を選択した時、半休時の始業時間を入力してください。";
        break;
      case "R_DD31":
        $key = 'end_time.'.$day;
        $message = "半休(午後)を選択した時、半休時の終業時間を入力してください。";
        break;
      case "R_AD1":
        $key = 'start_time.'.$day;
        $message = "始業時間は、基準始業時間から30分刻みで入力してください。";
        break;
      case "R_AD2":
        $key = 'start_time.'.$day;
        $message = "始業時間は、基準始業時間から30分刻みで入力してください。";
        break;
      case "R_AD3":
        $key = 'in_time.'.$day;
        $message = "入室時間は、休憩時間を除外して30分単位になるように入力してください。";
        break;
      case "R_AD4":
        $key = 'end_time.'.$day;
        $message = "終業時間は、基準終業時間か残業時間が30分単位になるように入力してください。";
        break;

      case "R_AD5":
        $key = 'end_time.'.$day;
        $message = "終業時間は、基準終業時間から30分刻みで入力してください。";
        break;

      // 基準時間
      case "R_UDR_BT0":
        $key = "end_time.".$day;
        $message = "(基準時間)終業時間 は 始業時間 以降である必要があります。";
        break;
      // 休憩時間1
      case "R_UDR_BT1_1":
        $key = "break_end_time1.".$day;
        $message = "(基準時間)休憩時間1(終了) は 休憩時間1(開始) 以降である必要があります。";
        break;
      case "R_UDR_BT1_2":
        $key = "break_start_time1.".$day;
        $message = "(基準時間)休憩時間1 は 休憩時間2 がある場合、入力されている必要があります。";
        break;
      // 休憩時間2
      case "R_UDR_BT2_1":
        $key = "break_start_time2.".$day;
        $message = "(基準時間)休憩時間2(開始) は 休憩時間1(終了) 以降である必要があります。";
        break;
      case "R_UDR_BT2_2":
        $key = "break_end_time2.".$day;
        $message = "(基準時間)休憩時間2(終了) は 休憩時間2(開始) 以降である必要があります。";
        break;
      case "R_UDR_BT2_3":
        $key = "break_start_time2.".$day;
        $message = "(基準時間)休憩時間2 は 休憩時間3 がある場合、入力されている必要があります。";
        break;
      // 休憩時間3
      case "R_UDR_BT3_1":
        $key = "break_start_time3.".$day;
        $message = "(基準時間)休憩時間3(開始) は 休憩時間2(終了) 以降である必要があります。";
        break;
      case "R_UDR_BT3_2":
        $key = "break_end_time3.".$day;
        $message = "(基準時間)休憩時間3(終了) は 休憩時間3(開始) 以降である必要があります。";
        break;
      case "R_UDR_BT3_3":
        $key = "break_start_time3.".$day;
        $message = "(基準時間)休憩時間3 は 休憩時間4 がある場合、入力されている必要があります。";
        break;
      // 休憩時間4
      case "R_UDR_BT4_1":
        $key = "break_start_time4.".$day;
        $message = "(基準時間)休憩時間4(開始) は 休憩時間3(終了) 以降である必要があります。";
        break;
      case "R_UDR_BT4_2":
        $key = "break_end_time4.".$day;
        $message = "(基準時間)休憩時間4(終了) は 休憩時間4(開始) 以降である必要があります。";
        break;
      case "R_UDR_BT4_3":
        $key = "break_start_time4.".$day;
        $message = "(基準時間)休憩時間4 は 休憩時間5 がある場合、入力されている必要があります。";
        break;
      // 休憩時間5
      case "R_UDR_BT5_1":
        $key = "break_start_time5.".$day;
        $message = "(基準時間)休憩時間5(開始) は 休憩時間4(終了) 以降である必要があります。";
        break;
      case "R_UDR_BT5_2":
        $key = "break_end_time5.".$day;
        $message = "(基準時間)休憩時間5(終了) は 休憩時間5(開始) 以降である必要があります。";
        break;
      case "R_UDR_BT5_3":
        $key = "break_start_time5.".$day;
        $message = "(基準時間)休憩時間5 は 休憩時間6 がある場合、入力されている必要があります。";
        break;
      // 休憩時間6
      case "R_UDR_BT6_1":
        $key = "break_start_time6.".$day;
        $message = "(基準時間)休憩時間6(開始) は 休憩時間5(終了) 以降である必要があります。";
        break;
      case "R_UDR_BT6_2":
        $key = "break_end_time6.".$day;
        $message = "(基準時間)休憩時間6(終了) は 休憩時間6(開始) 以降である必要があります。";
        break;

      case "PWT_UWT1":
        $key = 'task_progress.'.$day.'.'.$error['index'];
        $message = "進捗 は1と100の範囲である必要があります。";
        break;

      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }
    return [$key => $message];
  }
}

<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\User\ReportIndexRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ReportStoreRequest;
use Carbon\Carbon;
use UserService;
use ReportService;
use ProjectService;
use ProjectTaskService;
use ProjectWorkingTimeService;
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
   * @param Request $request
   */
  public function index(Request $request) {
    Log::debug('user.report.index', $request->all());

    $user = Auth::user();
    $isKeiei = isset($user->dept_id) && in_array($user->dept_id, config('common.report_role_keiei')) ? true : false;

    $targetDate = isset($request->ym) ? $this->createDateFromYm($request->ym) : Carbon::now();
    $now = Carbon::now();
    if($targetDate->year==$now->year&&$targetDate->month==$now->month) {
      $targetDate = $now;
    }

    $startDate = $targetDate->clone()->setDay(1);
    $endDate = $targetDate->clone()->endOfMonth();

    $dayOfWeek = ReportService::getDayOfWeek($targetDate->year, $targetDate->month, range(1, $endDate->day));

    $monthlyReport = ReportService::getMonthlyReport($user->id, $targetDate->year, $targetDate->month);
    $dailyReports = ReportService::getDailyReports($user->id, $startDate, $endDate);
    $dailyWorkingTimes = ReportService::getDailyWorkingTimes($user->id, $startDate, $endDate);

    $aggregation = ReportService::aggregateMonthlyReport($user->id, $targetDate->year, $targetDate->month);
    $webrequests = WebRequestService::getMonthlyWebreq($user->id, $startDate, $endDate);
    $attendances = AttendanceService::getAttendances($user->id, $startDate, $endDate);
    $baseTime = UserService::getBaseTimeByEmployeeCodeAndDate($user->employee_code,$targetDate->format('Y-m-d'));
    $subscribedTimes = reportService::getSubscribedTimes($baseTime);
    $yms = ReportService::getYm();

    // セッション取得
    $search = $request->session()->get('search');

    $date = [
      'year' => $targetDate->year,
      'month' => $targetDate->month,
      'day' => $targetDate->day,
      'endOfMonth' => $endDate->day,
      'dayOfWeek' => $dayOfWeek
    ];

    return view('user.reports.index',  [
      'user' => $user,
      'targetUser' => $user,
      'date' => $date,
      'monthlyReport' => $monthlyReport,
      'dailyReports' => $dailyReports,
      'dailyWorkingTimes' => $dailyWorkingTimes,
      'aggregation' => $aggregation,
      'webreq' => $webrequests,
      'attendances' => $attendances,
      'approvalRank' => null,
      'isMine' => true,
      'yms' => $yms,
      'search' => $search,
      'isKeiei' => $isKeiei,
      'baseTime' => $baseTime,
      'subscribedTimes' => $subscribedTimes,
    ]);
  }

  /**
   * 勤務報告書編集
   *
   * @param Request $request
   * @param string $number
   */
  public function edit(Request $request, $number=null) {
    Log::debug('user.report.edit', ['request' => $request->all(), 'number' => $number]);

    //$request->flash();
    $user = Auth::user();

    if (!isset($number)) {
      $day = Carbon::now()->day;
      if ($day <= 10) $number = 1;
      else if ($day >= 21) $number = 3;
      else $number = 2;
    }

    $targetDate = isset($request->ym) ? $this->createDateFromYm($request->ym) : Carbon::now();
    if (isset($request->day)) {
      $days = range($request->day,$request->day);
      $mobileDay = $request->day;
    } else {
      $days = $this->getDivisionDays($targetDate->year, $targetDate->month, $number);
      $mobileDay = '';
    }

    $startDate = $targetDate->clone()->setDay($days[0]);
    $endDate = $targetDate->clone()->setDay($days[count($days)-1]);
    $dayOfWeek = ReportService::getDayOfWeek($targetDate->year, $targetDate->month, $days);

    $projectTasks = ProjectTaskService::getMonthlyTasksByUserId($user->id, $targetDate->year, $targetDate->month);
    $reports = ReportService::getDailyReports($user->id, $startDate, $endDate);
    $workingTimes = ProjectWorkingTimeService::getMonthlyWorkingTime($user->id, $startDate, $endDate);
    $baseTimes = ReportService::getDailyBaseTimes($user->id, $targetDate->year, $targetDate->month, $startDate->day, $endDate->day);
    $settingDate = $targetDate->clone()->format('Y-m-d');
    $setting = SettingService::getSetting('SYSTEM_MEETING_PCODE',$settingDate);

    $currentDate = Carbon::createFromDate($targetDate->year,$targetDate->month,$days[0]);
    $baseTime = UserService::getBaseTimeByEmployeeCodeAndDate($user->employee_code,$currentDate->format('Y-m-d'));
    $subscribedTimes = reportService::getSubscribedTimes($baseTime);

    if (empty($baseTimes)) {
      return view('errors.error', ['error' => '基準時間が登録されていません。']);
    }

    $lastProgress = ProjectWorkingTimeService::getLastWorkingTime($user->id, $startDate, $endDate);

    $yms = ReportService::getYm();

    // セッション消去
    $search = $request->session()->forget('search');

    $date = [
      'year' => $targetDate->year,
      'month' => $targetDate->month,
      'day' => $targetDate->day,
      'endOfMonth' => $targetDate->clone()->endOfMonth()->day,
      'days' => $days,
      'dayOfWeek' => $dayOfWeek,
      'mobileDay' => $mobileDay,
    ];

    return view('user.reports.edit', [
      'user' => $user,
      'targetUser' => $user,
      'date' => $date,
      'projectTasks' => $projectTasks,
      'reports' => $reports,
      'workingTimes' => $workingTimes,
      'baseTime' => $baseTime,
      'baseTimes' => $baseTimes,
      'subscribedTimes' => $subscribedTimes,
      'isMine' => true,
      'yms' => $yms,
      'search' => $search,
      'lastProgress' => $lastProgress,
      'setting' => $setting,
    ]);
  }

  /**
   * 勤務報告書登録
   *
   * @param ReportStoreRequest $request
   * @param string $number
   */
  public function store(ReportStoreRequest $request, $number=null) {
    Log::debug('user.report.store', ['request' => $request->all(), 'number' => $number]);

    $user = Auth::user();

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
      Log::error('user.report.store: transaction error', [$e->__toString()]);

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
        return redirect('/user/reports/'.$param)->with('status', $successMessage);
      }

    // return redirect('/user/reports/'.$number.'/edit'.$param);
    $successMessage = '勤務報告書を更新しました。';
    return redirect('/user/reports/'.$param)->with('status', $successMessage);
}

  /**
   * Excel出力
   *
   * @param Request $request
   */
  public function export(Request $request) {
    Log::debug('user.report.export', ['request' => $request->all()]);

    $user = Auth::user();
    $targetDate = isset($request->ym) ? $this->createDateFromYm($request->ym) : Carbon::now();

    $monthlyReport = ReportService::getMonthlyReport($user->id, $targetDate->year, $targetDate->month);
    if (!isset($monthlyReport)) {
      $data = ['error' => "勤務報告書が登録されていません。"];
      return view('errors.error', $data);
    }

    ReportService::export($user->id, $targetDate->year, $targetDate->month);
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
   * 1日取得
   *
   * @param string $ym
   */
  private function createDateFromYm($ym) {
    $year = substr($ym, 0, 4);
    $month = substr($ym, 4, 2);
    return Carbon::createFromDate($year, $month, 1);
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

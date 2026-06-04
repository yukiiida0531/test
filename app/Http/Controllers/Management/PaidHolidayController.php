<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\PaidHolidaySearchRequest;
use App\Http\Requests\Management\PaidHolidayStoreRequest;
use App\Exports\PaidHolidayExport;
use PaidHolidayService;
use UserService;
use ProjectService;

class PaidHolidayController extends Controller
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
   * 有給休暇管理台帳一覧表示
   *
   * @param PaidHolidaySearchRequest $request
   */
  public function index(PaidHolidaySearchRequest $request) {
    Log::debug('mng.paidholidays.index', $request->all());

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $paidHolidays = empty($request->query()) ?
      [] : PaidHolidayService::getPaidHolidays($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();

    // 検索条件をセッション登録
    $search = [
      'type' => 'paidholidays',
      'sub_type' => 'paidholidays',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'users' => $users,
      'paidHolidays' => $paidHolidays,
    ];

    return view('mng.paidholidays.index', $data);
  }

  /**
   * 有給休暇管理台帳一覧（社員履歴）
   *
   * @param string $employee_code
   */
  public function list(Request $request, $id) {
    Log::debug('mng.paidholidays.list', ['id' => $id]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $paidholiday = PaidHolidayService::getPaidHoliday($id);

    $paidholidays = PaidHolidayService::getPaidHolidayByUserId($paidholiday->user_id);

    // セッション取得
    $search = $request->session()->get('search');
    
    $data = [
      'user' => $user,
      'paidholiday' => $paidholiday,
      'paidholidays' => $paidholidays,
      'search' => $search,
    ];

    return view('mng.paidholidays.list', $data);
  }

    /**
   * 有給休暇管理台帳【個人】Excel出力
   *
   */
  public function exportList(Request $request, $id) {
    Log::debug('mng.paidholidays.exportlist', ['id' => $id]);
    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $paidholiday = PaidHolidayService::getPaidHoliday($id);


    if (!isset($paidholiday)) {
      $data = ['error' => "選択したデータは存在しません。"];
      return view('errors.error', $request);
    }
    $paidholidays = PaidHolidayService::getPaidHolidayByUserId($paidholiday->user_id);

    PaidHolidayService::exportList($id);
  }

    /**
   * 有給休暇管理台帳一覧（社員履歴）
   *
   * @param string $employee_code
   */
  public function edit(Request $request, $id) {
    Log::debug('mng.paidholidays.edit', ['id' => $id]);
    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $paidholiday = PaidHolidayService::getPaidHoliday($id);

    $query = $request->query();
    $mode = isset($query['mode']) ? $query['mode'] : 0 ;
    $baseid = isset($query['baseid']) ? $query['baseid'] : $id ;
    Log::debug('mng.paidholidays.edit', ['mode' => $mode,'baseId' => $baseid]);

    // セッション取得
    $search = $request->session()->get('search');
    
    $data = [
      'user' => $user,
      'paidholiday' => $paidholiday,
      'search' => $search,
      'mode' => $mode,
      'baseid' => $baseid,
    ];

    return view('mng.paidholidays.edit', $data);
  }

  /**
   * 更新
   *
   * @param EmployeeStoreRequest $request
   * @param string $employee_code
   */
  public function update(paidholidayStoreRequest $request, $id) {
    Log::debug('mng.paiholidays.update', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();
    $mode = $request->mode;

    DB::beginTransaction();
    try {
      $result = PaidHolidayService::updatePaidholidayCheck($id);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      switch ($mode) {
        case 1 :
          PaidHolidayService::updatePaidHoliday($id, $request->all());
          break;
        case 2 :
          PaidHolidayService::updatePaidHolidayOfAttendanceRate($id, $request->all());
          break;
    
      }
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.paidholidays.update: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
      'paidHolidayId' => $request->baseid
    ];

    return view('mng.paidholidays.update', $data);
  }

  /**
   * 確定
   *
   * @param paidholidayStoreRequest $request
   * @param string $paidHoliday->id
   */
  public function confirm(paidholidayStoreRequest $request, $id) {
    Log::debug('mng.paiholidays.confirm', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();
    $mode = $request->mode;

    DB::beginTransaction();
    try {

      $result = PaidHolidayService::updatePaidholidayCheck($id);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      PaidHolidayService::updatePaidHolidayOfAttendanceRate($id, $request->all());
      PaidHolidayService::confirmedPaidHolidayByManual($request->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.paidholidays.update: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();
    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
      'paidHolidayId' => $request->baseid
    ];

    return view('mng.paidholidays.confirm', $data);
  }

  /**
   * 削除
   *
   * @param Request $request
   * @param string $employee_code
   */
  public function delete(Request $request, $id) {
    Log::debug('mng.paidholidays.delete', ['id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = PaidHolidayService::deletePaidHolidayCheck($id);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $paidholiday = PaidHolidayService::deletePaidHoliday($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.paidholidays.delete: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'paidholiday' => $paidholiday,
      'search' => $search,
    ];

    return view('mng.paidholidays.delete', $data);
  }

  /**
   * 更新
   *
   * @param EmployeeStoreRequest $request
   * @param string $employee_code
   */
  public function updateAttendanceRate(Request $request) {
    Log::debug('mng.paiholidays.updateAttendanceRate', ['request' => $request->all()]);
    $userId = $request->user_id;
    $baseDate = $request->base_date;
    
    Log::debug('mng.paiholidays.updateAttendanceRate', ['userId' => $userId, 'baseDate' => $baseDate]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      PaidHolidayService::dailyUpdateAttendanceRate($baseDate,$userId);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.paidholidays.updateAttendanceRate: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    // セッション取得
    $search = $request->session()->get('search');

    $successMessage = '出勤率を更新しました。';

    return redirect()->back()->with('status', $successMessage);
  }

  /**
   * 有給休暇管理台帳一覧Excel出力
   *
   * @param ProjectSearchRequest $request
   */
  public function export(PaidHolidaySearchRequest $request) {
    Log::debug('mng.paidholidays.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $paidHolidays = PaidHolidayService::getPaidHolidays($request->all());

    $view = view('mng.paidholidays.excel', ['paidHolidays' => $paidHolidays]);
    return Excel::download(new PaidHolidayExport($view), '有給休暇管理台帳.xlsx');
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "U_AU1":
        $key = "employee_code";
        $message = "社員番号 はすでに使用されています。";
        break;
      case "U_AU2":
        $key = "password";
        $message = "パスワード は必須です。";
        break;
      case "U_UU1":
        $key = "employee_code";
        $message = "社員番号 が登録されていません。";
        break;
      case "U_DU1":
        $key = "employee_code";
        $message = "社員番号 が登録されていません。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

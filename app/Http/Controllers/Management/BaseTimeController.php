<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\BaseTimeStoreRequest;
use UserService;

class BaseTimeController extends Controller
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
   * @param string $employee_code
   */
  public function index(Request $request, $employee_code) {
    Log::debug('mng.baseTime.index', ['employee_code' => $employee_code]);

    $baseTimes = UserService::getBaseTimes($employee_code);

    $user = Auth::user();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'baseTimes' => $baseTimes,
      'search' => $search,
    ];

    return view('mng.basetimes.index', $data);
  }

  /**
   * 追加
   *
   * @param string $employee_code
   */
  public function register(Request $request, $employee_code) {
    Log::debug('mng.baseTime.register', ['employee_code' => $employee_code]);

    $targetUser = UserService::getUserByEmployeeCode($employee_code);

    $user = Auth::user();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'employeeCode' => $targetUser->employee_code,
      'name' => $targetUser->name,
      'search' => $search,
    ];

    return view('mng.basetimes.register', $data);
  }

  /**
   * 登録
   *
   * @param BaseTimeStoreRequest $request
   */
  public function store(BaseTimeStoreRequest $request, $employee_code) {
    Log::debug('mng.baseTime.store', ['request' => $request->all(), 'employee_code' => $employee_code]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = UserService::addBaseTimeCheck($employee_code, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      UserService::addBaseTime($employee_code, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.baseTime.store: transaction error', [$e->__toString()]);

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
      'employeeCode' => $employee_code,
      'search' => $search,
    ];

    return view('mng.basetimes.store', $data);
  }

  /**
   * 編集
   *
   * @param string $employee_code
   * @param string $number
   */
  public function edit(Request $request, $employee_code, $number) {
    Log::debug('mng.baseTime.edit', ['employee_code' => $employee_code, 'number' => $number]);

    $user = Auth::user();
    $default = UserService::getBaseTimeByEmployeeCodeAndNumber($employee_code, $number);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'default' => $default,
      'search' => $search,
    ];

    return view('mng.basetimes.edit', $data);
  }

  /**
   * 更新
   *
   * @param BaseTimeStoreRequest $request
   * @param string $employee_code
   * @param string $number
   */
  public function update(BaseTimeStoreRequest $request, $employee_code, $number) {
    Log::debug('mng.baseTime.update', ['request' => $request->all(), 'employee_code' => $employee_code, 'number' => $number]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = UserService::updateBaseTimeCheck($employee_code, $number, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      UserService::updateBaseTime($employee_code, $number, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.baseTime.update: transaction error', [$e->__toString()]);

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
      'employeeCode' => $employee_code,
      'search' => $search,
    ];

    return view('mng.basetimes.update', $data);
  }

  /**
   * 更新
   *
   * @param Request $request
   * @param string $employee_code
   * @param string $number
   */
  public function delete(Request $request, $employee_code, $number) {
    Log::debug('mng.baseTime.delete', ['employee_code' => $employee_code, 'number' => $number]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = UserService::deleteBaseTimeCheck($employee_code, $number);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      UserService::deleteBaseTime($employee_code, $number);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.baseTime.delete: transaction error', [$e->__toString()]);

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
      'employeeCode' => $employee_code,
      'search' => $search,
    ];

    return view('mng.basetimes.delete', $data);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "U_ABT1":
        $key = "employee_code";
        $message = "社員番号 が登録されていません。";
        break;
      case "U_ABT2":
        $key = "date";
        $message = "期間 が登録済の基準時間の期間と重複しています。";
        break;
      case "U_ABT3":
        $key = "end_time";
        $message = "終業時間 は 始業時間 以降である必要があります。";
        break;

      case "U_UBT1":
        $key = "employee_code";
        $message = "社員番号 が登録されていません。";
        break;
      case "U_UBT2":
        $key = "number";
        $message = "基準時間 が登録されていません。";
        break;
      case "U_UBT3":
        $key = "date";
        $message = "期間 が登録済の基準時間の期間と重複しています。";
        break;
      case "U_UBT4":
        $key = "end_time";
        $message = "終業時間 は 始業時間 以降である必要があります。";
        break;
      // 休憩時間1
      case "U_ABT_BT1_1":
        $key = "break_end_time1";
        $message = "休憩時間1(終了) は 休憩時間1(開始) 以降である必要があります。";
        break;
      case "U_ABT_BT1_2":
        $key = "break_start_time1";
        $message = "休憩時間1 は 休憩時間2 がある場合、入力されている必要があります。";
        break;
      // 休憩時間2
      case "U_ABT_BT2_1":
        $key = "break_start_time2";
        $message = "休憩時間2(開始) は 休憩時間1(終了) 以降である必要があります。";
        break;
      case "U_ABT_BT2_2":
        $key = "break_end_time2";
        $message = "休憩時間2(終了) は 休憩時間2(開始) 以降である必要があります。";
        break;
      case "U_ABT_BT2_3":
        $key = "break_start_time2";
        $message = "休憩時間2 は 休憩時間3 がある場合、入力されている必要があります。";
        break;
      // 休憩時間3
      case "U_ABT_BT3_1":
        $key = "break_start_time3";
        $message = "休憩時間3(開始) は 休憩時間2(終了) 以降である必要があります。";
        break;
      case "U_ABT_BT3_2":
        $key = "break_end_time3";
        $message = "休憩時間3(終了) は 休憩時間3(開始) 以降である必要があります。";
        break;
      case "U_ABT_BT3_3":
        $key = "break_start_time3";
        $message = "休憩時間3 は 休憩時間4 がある場合、入力されている必要があります。";
        break;
      // 休憩時間4
      case "U_ABT_BT4_1":
        $key = "break_start_time4";
        $message = "休憩時間4(開始) は 休憩時間3(終了) 以降である必要があります。";
        break;
      case "U_ABT_BT4_2":
        $key = "break_end_time4";
        $message = "休憩時間4(終了) は 休憩時間4(開始) 以降である必要があります。";
        break;
      case "U_ABT_BT4_3":
        $key = "break_start_time4";
        $message = "休憩時間4 は 休憩時間5 がある場合、入力されている必要があります。";
        break;
      // 休憩時間5
      case "U_ABT_BT5_1":
        $key = "break_start_time5";
        $message = "休憩時間5(開始) は 休憩時間4(終了) 以降である必要があります。";
        break;
      case "U_ABT_BT5_2":
        $key = "break_end_time5";
        $message = "休憩時間5(終了) は 休憩時間5(開始) 以降である必要があります。";
        break;
      case "U_ABT_BT5_3":
        $key = "break_start_time5";
        $message = "休憩時間5 は 休憩時間6 がある場合、入力されている必要があります。";
        break;
      // 休憩時間6
      case "U_ABT_BT6_1":
        $key = "break_start_time6";
        $message = "休憩時間6(開始) は 休憩時間5(終了) 以降である必要があります。";
        break;
      case "U_ABT_BT6_2":
        $key = "break_end_time6";
        $message = "休憩時間6(終了) は 休憩時間6(開始) 以降である必要があります。";
        break;

      case "U_DBT1":
        $key = "employee_code";
        $message = "社員番号 が登録されていません。";
        break;
      case "U_DBT2":
        $key = "number";
        $message = "基準時間 が登録されていません。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

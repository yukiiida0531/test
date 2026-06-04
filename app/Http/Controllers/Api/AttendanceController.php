<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AttendanceStoreRequest;
use Carbon\Carbon;
use AttendanceService;
use WebRequestService;

class AttendanceController extends Controller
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
   * 出退勤一覧
   *
   */
  public function getAttendance() {
    Log::debug('api.attendance.getAttendance');

    $user = Auth::user();
    $now = Carbon::now();
    $attendance = AttendanceService::getAttendanceByUserId($user->id, $now);

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 出勤
   *
   * @param Request $request
   */
  public function start(Request $request) {
    Log::debug('api.attendance.start', ['request' => $request->all()]);

    $user = Auth::user();
    $now = Carbon::now();

    DB::beginTransaction();
    try {
      $result = AttendanceService::registerStartTimeCheck($user->id, $now);
      if (strcmp($result, "OK")!=0) {
        Log::warning('services.attendance.start: check error', ['status' => $result]);
        return $this->createResponse("failure", config('error.code.already_registered'));
      }

      $updater = $this->judgeUpdater($request->header('User-Agent'));
      $attendance = AttendanceService::registerStartTime($user->id, $now, $updater);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.attendance.start: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 退勤
   *
   * @param Request $request
   */
  public function end(Request $request) {
    Log::debug('api.attendance.end', ['request' => $request->all()]);

    $user = Auth::user();
    $now = Carbon::now();

    DB::beginTransaction();
    try {
      $isYesterday = false;
      $result = AttendanceService::registerEndTimeCheck($user->id, $now);
      if (strcmp($result, "YESTERDAY")==0) {
        Log::Debug('services.attendance.end: yesterday attendance');
        $isYesterday = true;
      }
      else if (strcmp($result, "OK")!=0) {
        Log::warning('services.attendance.end: check error', ['status' => $result]);
        return $this->createResponse("failure", config('error.code.already_registered'));
      }

      $updater = $this->judgeUpdater($request->header('User-Agent'));
      $attendance = AttendanceService::registerEndTime($user->id, $now, $updater, $isYesterday);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.attendance.end: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 外出
   *
   * @param Request $request
   */
  public function out(Request $request) {
    Log::debug('api.attendance.out', ['request' => $request->all()]);

    $user = Auth::user();
    $now = Carbon::now();

    DB::beginTransaction();
    try {
      $result = AttendanceService::registerOutTimeCheck($user->id, $now);
      if (strcmp($result, "OK")!=0) {
        Log::warning('services.attendance.out: check error', ['status' => $result]);
        return $this->createResponse("failure", config('error.code.already_registered'));
      }

      $updater = $this->judgeUpdater($request->header('User-Agent'));
      $attendance = AttendanceService::registerOutTime($user->id, $now, $updater);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.attendance.out: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 入出
   *
   * @param Request $request
   */
  public function in(Request $request) {
    Log::debug('api.attendance.in', ['request' => $request->all()]);

    $user = Auth::user();
    $now = Carbon::now();

    DB::beginTransaction();
    try {
      $result = AttendanceService::registerInTimeCheck($user->id, $now);
      if (strcmp($result, "OK")!=0) {
        Log::warning('services.attendance.in: check error', ['status' => $result]);
        return $this->createResponse("failure", config('error.code.already_registered'));
      }

      $updater = $this->judgeUpdater($request->header('User-Agent'));
      $attendance = AttendanceService::registerInTime($user->id, $now, $updater);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.attendance.in: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 直行
   *
   * @param Request $request
   */
  public function directStart(Request $request) {
    Log::debug('api.attendance.directStart', ['request' => $request->all()]);

    $user = Auth::user();
    $now = Carbon::now();

    DB::beginTransaction();
    try {
      $result = AttendanceService::registerNextStartTimeCheck($user->id, $now);
      if (strcmp($result, "OK")!=0) {
        Log::warning('services.attendance.directStart: check error', ['status' => $result]);
        return $this->createResponse("failure", config('error.code.already_registered'));
      }

      $updater = $this->judgeUpdater($request->header('User-Agent'));
      $attendance = AttendanceService::registerNextStartTime($user->id, $now, $updater);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.attendance.directStart: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 直帰
   *
   * @param Request $request
   */
  public function directEnd(Request $request) {
    Log::debug('api.attendance.directEnd', ['request' => $request->all()]);

    $user = Auth::user();
    $now = Carbon::now();

    DB::beginTransaction();
    try {
      $result = AttendanceService::registerDirectEndTimeCheck($user->id, $now);
      if (strcmp($result, "OK")!=0) {
        Log::warning('services.attendance.directEnd: check error', ['status' => $result]);
        return $this->createResponse("failure", config('error.code.already_registered'));
      }

      $updater = $this->judgeUpdater($request->header('User-Agent'));
      $attendance = AttendanceService::registerEndTime($user->id, $now, $updater, false, true);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.attendance.directEnd: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 更新
   *
   * @param AttendanceStoreRequest $request
   */
  public function update(AttendanceStoreRequest $request) {
    Log::debug('api.attendance.update: ', ['request' => $request->all()]);

    DB::beginTransaction();
    try {
      $attendance = AttendanceService::updateAttendance($request->all(), config('const.attendance.updater.manual'));
      if($request->is_remote==1) {
        WebRequestService::registerRemoteWebreqToDailyReport($request->user_id,$request->date,$request->all());
      } else{
        WebRequestService::deleteRemoteWebreqFromDailyReport($request->user_id,$request->date);
      }

      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.attendance.update: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['attendance' => $attendance];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * 更新者判定
   *
   * @param string $userAgent
   */
  private function judgeUpdater($userAgent) {
    if ((strpos($userAgent, 'iPhone') !== false)
      || (strpos($userAgent, 'iPod') !== false)
      || (strpos($userAgent, 'Android') !== false)) {
      return config('const.attendance.updater.smart_phone');

    } else if ((strpos($userAgent, 'DoCoMo') !== false)
      || (strpos($userAgent, 'SoftBank') !== false)
      || (strpos($userAgent, 'KDDI') !== false)) {
      return config('const.attendance.updater.feature_phone');

    } else {
        return config('const.attendance.updater.pc');
    }
  }

  /**
   * HTTPレスポンスを生成する。
   *
   * @param int $status
   * @param int $code
   * @param array $data
   * @return response
   */
  private function createResponse($status, $code, $data=[]) {
      $response = [
          "header" => ["status" => $status, "code" => $code],
          "response" => $data
      ];

      return response($response)
          ->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'POST')
          ->header('Access-Control-Max-Age', '1000');
  }
}

<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\AttendanceSearchRequest;
use AttendanceService;
use ProjectService;
use UserService;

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
   * 一覧表示
   *
   * @param AttendanceSearchRequest $request
   */
  public function index(AttendanceSearchRequest $request) {
    Log::debug('mng.attendance.index', ['request' => $request->all()]);

    $request->flash();

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $attendances = empty($request->query()) ?
      [] : AttendanceService::getAttendancesByDeptId($request->dept_id, $request->date);

    $user = Auth::user();
    // 選択項目データ
    $depts = ProjectService::getDepts();

    $data = [
      'user' => $user,
      'depts' => $depts,
      'attendances' => $attendances
    ];

    return view('mng.attendance.index', $data);
  }


}

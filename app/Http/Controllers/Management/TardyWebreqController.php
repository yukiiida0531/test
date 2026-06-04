<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\TardyWebreqSearchRequest;
use App\Exports\TardyWebreqExport;
use WebRequestService;
use UserService;
use ProjectService;

class TardyWebreqController extends Controller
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
   * @param TardyWebreqSearchRequest $request
   */
  public function index(TardyWebreqSearchRequest $request) {
    Log::debug('mng.tardywebreq.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = empty($request->query()) ?
      [] : WebRequestService::getTardyWebreqs($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $depts = ProjectService::getDepts();
    $deptId = isset($request->dept) ? $request->dept : null;
    $users = UserService::getUserEmployeeCodeAndNames();

    $data = [
      'user' => $user,
      'webreqs' => $webreqs,
      'users' => $users,
      'depts' => $depts
    ];

    return view('mng.tardyreq.index', $data);
  }

  /**
   * Excel出力
   *
   * @param TardyWebreqSearchRequest $request
   */
  public function export(TardyWebreqSearchRequest $request) {
    Log::debug('mng.tardywebreq.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = WebRequestService::getTardyWebreqs($request->all());

    $view = view('mng.tardyreq.excel', ['webreqs' => $webreqs]);
    return Excel::download(new TardyWebreqExport($view), '遅刻早退申請一覧表.xlsx');
  }
}

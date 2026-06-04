<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\RemoteWebreqSearchRequest;
use App\Exports\RemoteWebreqExport;
use WebRequestService;
use UserService;
use ProjectService;

class RemoteWebreqController extends Controller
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
   * @param RemoteWebreqSearchRequest $request
   */
  public function index(RemoteWebreqSearchRequest $request) {
    Log::debug('mng.remotewebreq.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = empty($request->query()) ?
      [] : WebRequestService::getRemoteWebreqs($request->all(), config('common.pageSize'));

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

    return view('mng.remotereq.index', $data);
  }

  /**
   * Excel出力
   *
   * @param RemoteWebreqSearchRequest $request
   */
  public function export(RemoteWebreqSearchRequest $request) {
    Log::debug('mng.remotewebreq.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = WebRequestService::getRemoteWebreqs($request->all());

    $view = view('mng.remotereq.excel', ['webreqs' => $webreqs]);
    return Excel::download(new RemoteWebreqExport($view), '在宅勤務申請申請一覧表.xlsx');
  }
}

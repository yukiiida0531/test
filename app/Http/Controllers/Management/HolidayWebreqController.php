<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\HolidayWebreqSearchRequest;
use App\Exports\HolidayWebreqExport;
use WebRequestService;
use UserService;
use ProjectService;

class HolidayWebreqController extends Controller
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
   * @param CardWebreqSearchRequest $request
   */
  public function index(HolidayWebreqSearchRequest $request) {
    Log::debug('mng.holidaywebreq.index', ['request' => $request->all()]);

    $request->flash();

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = empty($request->query()) ?
      [] : WebRequestService::getHolidayWebreqs($request->all(), config('common.pageSize'));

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

    return view('mng.holidayreq.index', $data);
  }

  /**
   * Excel出力
   *
   * @param HolidayWebreqSearchRequest $request
   */
  public function export(HolidayWebreqSearchRequest $request) {
    Log::debug('mng.holidaywebreq.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = WebRequestService::getHolidayWebreqsWithTimes($request->all());
    WebRequestService::exportHolidayWebrequest($webreqs);

    // $view = view('mng.holidayreq.excel', ['webreqs' => $webreqs]);
    // return Excel::download(new HolidayWebreqExport($view), 'total一覧表.xlsx');
  }
}

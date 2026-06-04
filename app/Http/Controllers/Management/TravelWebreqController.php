<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\TravelWebreqSearchRequest;

use WebRequestService;
use UserService;
use ProjectService;

class TravelWebreqController extends Controller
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
   * @param TravelWebreqSearchRequest $request
   */
  public function index(TravelWebreqSearchRequest $request) {
    Log::debug('mng.travelwebreq.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = empty($request->query()) ?
      [] : WebRequestService::getTravelWebreqs($request->all(), config('common.pageSize'));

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

    return view('mng.travelreq.index', $data);
  }
}

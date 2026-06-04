<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\CardWebreqSearchRequest;

use WebRequestService;
use UserService;
use ProjectService;

class CardWebreqController extends Controller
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
  public function index(CardWebreqSearchRequest $request) {
    Log::debug('mng.cardwebreq.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $webreqs = empty($request->query()) ?
      [] : WebRequestService::getCardWebreqs($request->all(), config('common.pageSize'));;

    $user = Auth::user();
    // 選択項目データ
    $depts = ProjectService::getDepts();
    $deptId = isset($request->dept) ? $request->dept : null;
    $users = UserService::getUserEmployeeCodeAndNames();

    $data = [
      'user' => $user,
      'webreqs' => $webreqs,
      'depts' => $depts,
      'users' => $users
    ];

    return view('mng.cardreq.index', $data);
  }
}

<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\DeptSegmentSearchRequest;
use App\Http\Requests\Management\DeptSegmentStoreRequest;
use App\Http\Requests\Management\DeptSegmentStoreListRequest;
use ProjectService;
use DeptSegmentService;

class DeptSegmentController extends Controller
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
   * @param DeptSegmentSearchRequest $request
   */
  public function index(DeptSegmentSearchRequest $request) {
    Log::debug('mng.deptsegments.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $segments = empty($request->query()) ?
      [] : DeptSegmentService::searchDeptSegments($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $depts = ProjectService::getDeptsOfSegment();
    $deptid = isset($request['dept_id']) ? $request['dept_id'] : null;

    // 検索条件をセッション登録
    $search = [
      'type' => 'deptsegments',
      'sub_type' => 'deptsegments',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'depts' => $depts,
      'segments' => $segments,
      'deptid' => $deptid,
    ];

    return view('mng.deptsegments.index', $data);
  }

  /**
   * 部署別セグメント更新
   *
   * @param DeptSegmentStoreRequest $request
   * @param string $id
   */
  public function updateList(DeptSegmentStoreListRequest $request) {
    Log::debug('mng.deptsegments.updateList', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      DeptSegmentService::updateDeptSegmentList($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.deptsegments.updatelist: transaction error', [$e->__toString()]);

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
    ];

    return view('mng.deptsegments.update', $data);
  }


  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "P_AD1":
        $key = "segment_id";
        $message = "セグメントIDはすでに使用されています。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

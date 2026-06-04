<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\DeptSearchRequest;
use App\Http\Requests\Management\DeptStoreRequest;
use ProjectService;

class DeptController extends Controller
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
   * @param DeptSearchRequest $request
   */
  public function index(DeptSearchRequest $request) {
    Log::debug('mng.dept.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $resultDepts = empty($request->query()) ?
      [] : ProjectService::searchDepts($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $depts = ProjectService::getDepts(99);

    // 検索条件をセッション登録
    $search = [
      'type' => 'depts',
      'sub_type' => 'depts',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'depts' => $depts,
      'resultDepts' => $resultDepts,
    ];

    return view('mng.depts.index', $data);
  }

  /**
   * 部署作成
   *
   * @param Request $request
   */
  public function create(Request $request) {
    Log::debug('mng.dept.create', ['request' => $request->all()]);

    $user = Auth::user();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
    ];

    return view('mng.depts.create', $data);
  }

  /**
   * 部署登録
   *
   * @param DeptStoreRequest $request
   */
  public function store(DeptStoreRequest $request) {
    Log::debug('mng.dept.store', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = ProjectService::addDeptCheck($request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      ProjectService::addDept($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.dept.store: transaction error', [$e->__toString()]);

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

    return view('mng.depts.store', $data);
  }

  /**
   * 部署編集
   *
   * @param Request $request
   * @param string $id
   */
  public function edit(Request $request, $id) {
    Log::debug('mng.dept.edit', ['request' => $request->all(), 'id' => $id]);

    $request->flash();

    $user = Auth::user();
    $dept = ProjectService::getDept($id);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'dept' => $dept,
      'search' => $search,
    ];

    return view('mng.depts.edit', $data);
  }

  /**
   * 部署更新
   *
   * @param DeptStoreRequest $request
   * @param string $id
   */
  public function update(DeptStoreRequest $request, $id) {
    Log::debug('mng.dept.update', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      ProjectService::updateDept($id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.dept.update: transaction error', [$e->__toString()]);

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

    return view('mng.depts.update', $data);
  }

  /**
   * 部署削除
   *
   * @param Request $request
   * @param string $id
   */
  public function delete(Request $request, $id) {
    Log::debug('mng.dept.delete', ['id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      ProjectService::deleteDept($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.dept.delete: transaction error', [$e->__toString()]);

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

    return view('mng.depts.delete', $data);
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
        $key = "dept_id";
        $message = "部署ID はすでに使用されています。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

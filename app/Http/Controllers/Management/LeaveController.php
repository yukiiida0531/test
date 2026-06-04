<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\LeaveSearchRequest;
use App\Http\Requests\Management\LeaveStoreRequest;
use App\Exports\LeaveExport;
use LeaveService;
use UserService;
use ProjectService;

class LeaveController extends Controller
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
   * 休業休職一覧表示
   *
   * @param LeaveSearchRequest $request
   */
  public function index(LeaveSearchRequest $request) {
    Log::debug('mng.leaves.index', $request->all());

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $leaves = empty($request->query()) ?
      [] : LeaveService::getLeaves($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();

    // 検索条件をセッション登録
    $search = [
      'type' => 'leaves',
      'sub_type' => 'leaves',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'users' => $users,
      'leaves' => $leaves,
    ];

    return view('mng.leaves.index', $data);
  }

  /**
   * 追加
   *
   */
  public function create(Request $request) {
    Log::debug('mng.leaves.create');

    $user = Auth::user();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'depts' => $depts,
      'users' => $users,
      'search' => $search,
    ];

    return view('mng.leaves.create', $data);
  }

  /**
   * 登録
   *
   * @param EmployeeStoreRequest $request
   */
  public function store(LeaveStoreRequest $request) {
    Log::debug('mng.leaves.store', $request->all());

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = LeaveService::addLeaveCheck($request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      LeaveService::addLeave($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.leaves.store: transaction error', [$e->__toString()]);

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

    return view('mng.leaves.store', $data);
  }

  /**
   * 編集
   *
   * @param string 
   */
  public function edit(Request $request, $id) {
    Log::debug('mng.leaves.edit', ['id' => $id]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $leave = LeaveService::getLeave($id);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();

    // セッション取得
    $search = $request->session()->get('search');
    
    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'users' => $users,
      'leave' => $leave,
      'search' => $search,
    ];

    return view('mng.leaves.edit', $data);
  }

  /**
   * 更新
   *
   * @param EmployeeStoreRequest $request
   * @param string $employee_code
   */
  public function update(LeaveStoreRequest $request, $id) {
    Log::debug('mng.leaves.update', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = LeaveService::updateLeaveCheck($id,$request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      LeaveService::updateLeave($id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.leaves.update: transaction error', [$e->__toString()]);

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

    return view('mng.leaves.update', $data);
  }

  /**
   * 削除
   *
   * @param Request $request
   * @param string $employee_code
   */
  public function delete(Request $request, $id) {
    Log::debug('mng.leaves.delete', ['id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = LeaveService::deleteLeaveCheck($id);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      LeaveService::deleteLeave($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.leaves.delete: transaction error', [$e->__toString()]);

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

    return view('mng.leaves.delete', $data);
  }

    /**
   * 休業休職一覧Excel出力
   *
   * @param LeaveSearchRequest $request
   */
  public function export(LeaveSearchRequest $request) {
    Log::debug('mng.leaves.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $leaves = LeaveService::getLeaves($request->all());

    $view = view('mng.leaves.excel', ['leaves' => $leaves]);
    return Excel::download(new LeaveExport($view), '休業休職一覧.xlsx');
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "L_001":
        $key = "All";
        $message = "期間が重複する休業休職が登録されています。";
        break;
      case "L_002":
        $key = "All";
        $message = "取得期間に休暇申請が登録されています。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

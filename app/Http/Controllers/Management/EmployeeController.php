<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\EmployeeSearchRequest;
use App\Http\Requests\Management\EmployeeStoreRequest;
use UserService;
use ProjectService;

class EmployeeController extends Controller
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
   * @param EmployeeSearchRequest $request
   */
  public function index(EmployeeSearchRequest $request) {
    Log::debug('mng.employee.index', $request->all());

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $employees = empty($request->query()) ?
      [] : UserService::getUsers($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();
    $roles = UserService::getRoles();

    // 検索条件をセッション登録
    $search = [
      'type' => 'employees',
      'sub_type' => 'employees',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'users' => $users,
      'roles' => $roles,
      'employees' => $employees,
    ];

    return view('mng.employees.index', $data);
  }

  /**
   * 追加
   *
   */
  public function register(Request $request) {
    Log::debug('mng.employee.register');

    $user = Auth::user();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();
    $roles = UserService::getRoles();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'users' => $users,
      'roles' => $roles,
      'search' => $search,
    ];

    return view('mng.employees.register', $data);
  }

  /**
   * 登録
   *
   * @param EmployeeStoreRequest $request
   */
  public function store(EmployeeStoreRequest $request) {
    Log::debug('mng.employee.store', $request->all());

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = UserService::addUserCheck($request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      UserService::addUser($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.employee.store: transaction error', [$e->__toString()]);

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

    return view('mng.employees.store', $data);
  }

  /**
   * 編集
   *
   * @param string $employee_code
   */
  public function edit(Request $request, $employee_code) {
    Log::debug('mng.employee.edit', ['employee_code' => $employee_code]);

    $user = Auth::user();
    $default = UserService::getUserByEmployeeCode($employee_code);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();
    $roles = UserService::getRoles();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'users' => $users,
      'roles' => $roles,
      'default' => $default,
      'search' => $search,
    ];

    return view('mng.employees.edit', $data);
  }

  /**
   * 更新
   *
   * @param EmployeeStoreRequest $request
   * @param string $employee_code
   */
  public function update(EmployeeStoreRequest $request, $employee_code) {
    Log::debug('mng.employee.update', ['request' => $request->all(), 'employee_code' => $employee_code]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = UserService::updateUserCheck($employee_code,$request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      UserService::updateUser($employee_code, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.employee.update: transaction error', [$e->__toString()]);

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

    return view('mng.employees.update', $data);
  }

  /**
   * 更新
   *
   * @param Request $request
   * @param string $employee_code
   */
  public function delete(Request $request, $employee_code) {
    Log::debug('mng.employee.delete', ['employee_code' => $employee_code]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = UserService::deleteUserCheck($employee_code);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      UserService::deleteUser($employee_code);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.employee.delete: transaction error', [$e->__toString()]);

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

    return view('mng.employees.delete', $data);
  }
  /**
   * 基準時間変更一覧表示
   *
   * @param EmployeeSearchRequest $request
   */
  public function list(EmployeeSearchRequest $request) {
    Log::debug('mng.employee.list', $request->all());

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $employees = empty($request->query()) ?
      [] : UserService::getUsers($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $users = UserService::getUserEmployeeCodeAndNames();
    $roles = UserService::getRoles();

    // 検索条件をセッション登録
    $search = [
      // 'type' => 'employees',
      // 'sub_type' => 'employees',
      'type' => 'reports',
      'sub_type' => 'employees',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'users' => $users,
      'roles' => $roles,
      'employees' => $employees,
      'search' => $search,
    ];

    return view('mng.employees.list', $data);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "U_AU1":
        $key = "employee_code";
        $message = "社員番号 はすでに使用されています。";
        break;
      case "U_AU2":
        $key = "password";
        $message = "パスワード は必須です。";
        break;
      case "U_UU1":
        $key = "employee_code";
        $message = "社員番号 が登録されていません。";
        break;
      case "U_DU1":
        $key = "employee_code";
        $message = "社員番号 が登録されていません。";
        break;
      // case "U_CU1":
      //   $key = "attendance_calculation";
      //   $message = "役員以外は「設定なし」は選択できません。";
      //   break;
      // case "U_CU2":
      //   $key = "employment_class";
      //   $message = "役員以外は「設定なし」は選択できません。";
      //   break;
      // case "U_CU3":
      //   $key = "attendance_calculation";
      //   $message = "役員は「設定なし」を選択してください。";
      //   break;
      // case "U_CU4":
      //   $key = "employment_class";
      //   $message = "役員は「設定なし」を選択してください。";
      //   break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

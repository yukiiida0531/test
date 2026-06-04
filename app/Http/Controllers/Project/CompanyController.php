<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\CompanySearchRequest;
use App\Http\Requests\Project\CompanyStoreRequest;
use App\Exports\CompanyExport;
use CompanyService;
use UserService;

class CompanyController extends Controller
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
   * @param CompanySearchRequest $request
   */
  public function list(CompanySearchRequest $request) {
    Log::debug('project.company.list', $request->all());

    $request->flash();

    $user = Auth::user();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $companies = empty($request->query()) ?
      [] : CompanyService::searchCompanies($request->all(), config('common.pageSize'));

      // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'companies',
      'sub_type' => 'companies',
      'query' => http_build_query($request->query()),
    ];
    $request->session()->put('search', $search);
    $data = [
      'user' => $user,
      'users' => $users,
      'companies' => $companies,
      'extraSearch' => $extraSearch,
    ];

    return view('proj.companies.list', $data);
  }

  /**
   * 新規作成
   *
   * @param Request $request
   */
  public function create(Request $request) {
    Log::debug('project.company.create', $request->all());

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = CompanyService::getEmptyCompany();
    $default->client->transfer_to = config('common.client_default_transfer_to');

    $users = UserService::getUsers();

    $data = [
      'user' => $user,
      'users' => $users,
      'default' => $default
    ];

    return view('proj.companies.create', $data);
  }

  /**
   * 登録
   *
   * @param CompanyStoreRequest $request
   */
  public function store(CompanyStoreRequest $request) {
    Log::debug('project.company.store', $request->all());

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $company = CompanyService::addCompany($user, $request->all());
      CompanyService::sendCompanyCreatedMail($company, $user);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.company.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    $data = [
      'user' => $user,
      'company' => $company,
    ];

    return view('proj.companies.store', $data);
  }

  /**
   * 編集
   *
   * @param Request $request
   * @param string $id
   */
  public function edit(Request $request, $id) {
    Log::debug('project.company.edit', ['request' => $request->all(), 'id' => $id]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = CompanyService::getCompany($id);
    if (!isset($default)) {
      $data = ['error' => "未登録の取引先IDが指定されました。"];
      return view('errors.error', $data);
    }

    // $users = UserService::getUsers();
    $users = UserService::getUserEmployeeCodeAndNames();
    $creditUpdateUserId = $default->credit_update_user_id;
    $creditUser = UserService::getUser($creditUpdateUserId);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'default' => $default,
      'users' => $users,
      'search' => $search,
      'creditUser' => $creditUser,
    ];

    return view('proj.companies.edit', $data);
  }

  /**
   * 更新
   *
   * @param CompanyStoreRequest $request
   * @param string $id
   */
  public function update(CompanyStoreRequest $request, $id) {
    Log::debug('project.company.update', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();
    $companyBefore = CompanyService::getCompany($id);

    DB::beginTransaction();
    try {
      $company = CompanyService::updateCompany($id, $user ,$request->all());
      $company = CompanyService::getCompany($id);
      CompanyService::sendCompanyUpdatedMail($company, $companyBefore, $user);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.company.update: transaction error', [$e->__toString()]);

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
      'company' => $company,
      'search' => $search,
    ];

    return view('proj.companies.update', $data);
  }

  /**
   * 削除
   *
   * @param Request $request
   * @param string $id
   */
  public function delete(Request $request, $id) {
    Log::debug('project.company.delete', ['id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $company = CompanyService::deleteCompany($id);
      CompanyService::sendCompanyDeletedMail($company, $user);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.company.delete: transaction error', [$e->__toString()]);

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

    return view('proj.companies.delete', $data);
  }

  /**
   * Excel出力
   *
   * @param CompanySearchRequest $request
   */
  // public function export(CompanySearchRequest $request) {
  //   Log::debug('project.company.export', $request->all());

  //   // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
  //   $companies = CompanyService::searchCompanies($request->all());

  //   $view = view('proj.companies.excel', ['companies' => $companies]);
  //   return Excel::download(new CompanyExport($view), '取引先一覧表.xlsx');

  // }
  public function export(CompanySearchRequest $request) {
    Log::debug('project.company.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $companies = CompanyService::searchCompanies($request->all());

    CompanyService::exportCompanyList($companies);

  }
}

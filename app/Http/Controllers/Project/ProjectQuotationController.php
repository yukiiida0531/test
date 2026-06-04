<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectQuotationSearchRequest;
use App\Http\Requests\Project\ProjectQuotationStoreRequest;
use ProjectService;
use ProjectQuotationService;
use UserService;
use TaxService;

use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class ProjectQuotationController extends Controller
{
  /**
   * コンストラクタ
   */
  public function __construct()
  {
      $this->middleware('auth');
  }

  /**
   * 見積一覧
   *
   * @param ProjectQuotationSearchRequest $request
   */
  public function list(ProjectQuotationSearchRequest $request) {
    Log::debug('project.quotation.list:', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $quotations = empty($request->query()) ?
      [] : ProjectQuotationService::searchProjectQuotations($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(1,9);

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'quotations',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'quotations' => $quotations,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,										// 2021/04 add
      'extraSearch' => $extraSearch,
    ];

    return view('proj.projects.quotations.list', $data);
  }

  /**
   * 見積書
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
  public function index(Request $request, $id, $number) {
    Log::debug('project.quotation.index:', ['id' => $id, 'number' => $number]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $taxes = TaxService::getTaxes();

    $projectDetail = ProjectService::getProjectDetail($id, $number);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    $quotation = $projectDetail->confirmedQuotation;
    if (!$quotation->exists)  $quotation = $projectDetail->latest_quotation;

    // セッション取得
    $search = $request->session()->get('search');

    if (isset($quotation)) {
      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $quotation,
        'search' => $search,
      ];

      return view('proj.projects.quotations.edit', $data);

    } else {
      $quotation = ProjectQuotationService::getEmptyProjectQuotation($projectDetail->id);
      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $quotation,
        'search' => $search,
      ];

      return view('proj.projects.quotations.create', $data);
    }
  }

  /**
   * 新規作成
   *
   * @param Request $request
   * @param string $project_id
   * @param string $detail
   */
  public function create(Request $request, $project_id, $detail) {
    Log::debug('project.quotation.create:', ['request' => $request->all(), 'project_id' => $project_id, 'detail' => $detail]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
    $quotation = ProjectQuotationService::getEmptyProjectQuotation($projectDetail->id);
    $taxes = TaxService::getTaxes();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'taxes' => $taxes,
      'default' => $quotation,
      'search' => $search,
    ];

    return view('proj.projects.quotations.create', $data);
  }

  /**
   * 複製
   *
   * @param Request $request
   * @param string $project_id
   * @param string $detail
   * @param string $quotation_number
   */
  public function duplicate(Request $request, $project_id, $detail, $quotation_number) {
    Log::debug('project.quotation.duplicate:', ['request' => $request->all(), 'project_id' => $project_id, 'detail' => $detail, 'quotation_number' => $quotation_number]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
    $default = ProjectQuotationService::getProjectQuotation($projectDetail->id, $quotation_number);
    $taxes = TaxService::getTaxes();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'taxes' => $taxes,
      'default' => $default,
      'search' => $search,
    ];

    return view('proj.projects.quotations.create', $data);
  }

  /**
   * 見積書登録
   *
   * @param ProjectQuotationStoreRequest $request
   * @param string $project_id
   * @param string $detail
   */
  public function store(ProjectQuotationStoreRequest $request, $project_id, $detail) {
    Log::debug('project.quotation.store:', ['request' => $request->all(), 'project_id' => $project_id, 'detail' => $detail]);

    $user = Auth::user();

    if ($request->total == 0) {
      return redirect()
        ->back()
        ->withInput()
        ->withErrors(array(config('validation.quotation')['total_zero']));
    }

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
      ProjectQuotationService::addQuotation($projectDetail->id, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.quotation.store: transaction error', [$e->__toString()]);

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
      'projectDetail' => $projectDetail,
      'search' => $search,
    ];

    return view('proj.projects.quotations.store', $data);
  }

  /**
   * 見積書編集
   *
   * @param Request $request
   * @param string $project_id
   * @param string $detail
   */
  public function edit(Request $request, $project_id, $detail, $number) {
    Log::debug('project.quotation.edit:', ['request' => $request->all(), 'project_id' => $project_id, 'detail' => $detail, 'number' => $number]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();

    $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    $default = ProjectQuotationService::getProjectQuotation($projectDetail->id, $number);
    if (!isset($default)) {
      $data = ['error' => "指定された見積書は存在しません。"];
      return view('errors.error', $data);
    }

    $taxes = TaxService::getTaxes();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'taxes' => $taxes,
      'default' => $default,
      'search' => $search,
    ];

    return view('proj.projects.quotations.edit', $data);
  }

  /**
   * 見積書更新
   *
   * @param ProjectBillStoreRequest $request
   * @param string $project_id
   * @param string $detail
   */
  public function update(ProjectQuotationStoreRequest $request, $project_id, $detail, $number) {
    Log::debug('project.quotation.update:', ['request' => $request->all(), 'project_id' => $project_id, 'detail' => $detail, 'number' => $number]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
      ProjectQuotationService::updateQuotation($projectDetail->id, $number, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.quotation.update: transaction error', [$e->__toString()]);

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
      'projectDetail' => $projectDetail,
      'search' => $search,
    ];

    return view('proj.projects.quotations.update', $data);
  }

  /**
   * 見積書削除
   *
   * @param Request $request
   * @param string $project_id
   * @param string $detail
   */
  public function delete(Request $request, $project_id, $detail, $number) {
    Log::debug('project.quotation.delete:', ['project_id' => $project_id, 'detail' => $detail, 'number' => $number]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
      ProjectQuotationService::deleteProjectQuotation($projectDetail->id, $number);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.quotation.delete: transaction error', [$e->__toString()]);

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
      'projectDetail' => $projectDetail,
      'search' => $search,
    ];

    return view('proj.projects.quotations.delete', $data);
  }

  /**
   * 見積書Excel出力
   *
   * @param string $project_id
   * @param string $detail
   */
  public function export($project_id, $detail, $number,$pattern=null) {
    Log::debug('project.quotation.export:', ['project_id' => $project_id, 'detail' => $detail, 'number' => $number]);

    $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    ProjectQuotationService::export($projectDetail->id, $number,$pattern);
  }
}

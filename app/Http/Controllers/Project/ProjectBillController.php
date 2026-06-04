<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectBillSearchRequest;
use App\Http\Requests\Project\ProjectBillStoreRequest;
use ProjectService;
use ProjectBillService;
use ProjectQuotationService;
use UserService;
use TaxService;

class ProjectBillController extends Controller
{
  /**
   * コンストラクタ
   */
  public function __construct()
  {
      $this->middleware('auth');
  }

  /**
   * 一覧表示
   *
   * @param ProjectBillSearchRequest $request
   */
  public function list(ProjectBillSearchRequest $request) {
    Log::debug('project.bill.list', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $bills =  empty($request->query()) ?
      [] : ProjectBillService::searchProjectBills($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(1,9);                    // 2021-04 add

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'bills',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'bills' => $bills,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,                                    // 2021-04 add
      'extraSearch' => $extraSearch,
    ];

    return view('proj.projects.bills.list', $data);
  }

  /**
   * 請求書
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
  public function index(Request $request, $id, $number) {
    Log::debug('project.bill.index', ['id' => $id, 'number' => $number]);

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

    // セッション取得
    $search = $request->session()->get('search');

    if ($projectDetail->projectBill()->exists()) {
      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $projectDetail->projectBill,
        'search' => $search,
        'isRegistered' => 1
      ];

      return view('proj.projects.bills.edit', $data);
    }
    else {
      $default = $projectDetail->confirmedQuotation->exists ? $projectDetail->confirmedQuotation : ProjectQuotationService::getEmptyProjectQuotation($projectDetail->id);

      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $default,
        'search' => $search,
        'isRegistered' => 0
      ];

      return view('proj.projects.bills.create', $data);
    }
  }
  /**
   * 請求書コピー
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
  public function copy(Request $request, $id, $number) {
    Log::debug('project.bill.copy', ['id' => $id, 'number' => $number]);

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

    $prevNumber = $number-1;
    $prevProjectDetail = ProjectService::getProjectDetail($id, $prevNumber);
    if (!isset($prevProjectDetail)) {
      $data = ['error' => "指定された前回プロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    // セッション取得
    $search = $request->session()->get('search');
    $isRegistered = $projectDetail->projectBill()->exists() ? 1 : 0 ;

    if ($prevProjectDetail->projectBill()->exists()) {
      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $projectDetail->projectBill,
        'prev' => $prevProjectDetail->projectBill,
        'search' => $search,
        'isRegistered' => $isRegistered
      ];

      return view('proj.projects.bills.edit', $data);
    }
    else {
      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $projectDetail->projectBill,
        'search' => $search,
        'isRegistered' => $isRegistered,
        'statusMessage' => '前回請求書は登録されていません。'
      ];

      return view('proj.projects.bills.edit', $data);
    }
  }

  /**
   * 請求書登録
   *
   * @param ProjectBillStoreRequest $request
   * @param string $project_id
   * @param string $detail
   */
  public function store(ProjectBillStoreRequest $request, $project_id, $detail) {
    Log::debug('project.bill.store', ['request' => $request->all(), 'project_id' => $project_id, 'detail' => $detail]);

    $user = Auth::user();

    if ($request->total == 0) {
      return redirect()
        ->back()
        ->withInput()
        ->withErrors(array(config('validation.bill')['total_zero']));
    }

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($project_id, $detail);

      ProjectBillService::addBill($projectDetail->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.bill.store: transaction error', [$e->__toString()]);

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

    return view('proj.projects.bills.store', $data);
  }

  /**
   * 請求書更新
   *
   * @param ProjectBillStoreRequest $request
   * @param string $project_id
   * @param string $detail
   */
  public function update(ProjectBillStoreRequest $request, $project_id, $detail) {
    Log::debug('project.bill.update', ['request' => $request->all(), 'project_id' => $project_id, 'detail' => $detail]);
    
    Log::debug('project.bill.update..total', ['request' => $request['total']]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($project_id, $detail);

      if (!is_null($projectDetail->parent_id)) {
        $result = ProjectBillService::updateProjectBillCheck($projectDetail->id,$request->all());
        if (strcmp($result, "OK") != 0) {
          $error = $this->getError($result);
          return redirect()
            ->back()
            ->withErrors($error)
            ->withInput();
        }
      }

      ProjectBillService::updateBill($projectDetail->id, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.bill.update: transaction error', [$e->__toString()]);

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
    if ($request->isRegistered==1) {
      return view('proj.projects.bills.update', $data);
    } else {
      return view('proj.projects.bills.store', $data);
    }
  }

  /**
   * 請求書削除
   *
   * @param Request $request
   * @param string $project_id
   * @param string $detail
   */
  public function delete(Request $request, $project_id, $detail) {
    Log::debug('project.bill.delete', ['project_id' => $project_id, 'detail' => $detail]);

    $user = Auth::user();
    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($project_id, $detail);

      $result = ProjectBillService::deleteProjectBillCheck($projectDetail->id);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      ProjectBillService::deleteProjectBill($projectDetail->id);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.bill.delete: transaction error', [$e->__toString()]);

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

    return view('proj.projects.bills.delete', $data);
  }

  /**
   * 納品書
   *
   * @param string $id
   * @param string $number
   */
  public function showDelivery(Request $request, $id, $number) {
    Log::debug('project.bill.showDelivery', ['id' => $id, 'number' => $number]);

    $user = Auth::user();
    $taxes = TaxService::getTaxes();

    $projectDetail = ProjectService::getProjectDetail($id, $number);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    // セッション取得
    $search = $request->session()->get('search');

    if ($projectDetail->projectBill()->exists()) {

      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $projectDetail->projectBill,
        'search' => $search,
      ];

      return view('proj.projects.bills.delivery', $data);
    }
    else {
      $default = ProjectQuotationService::getEmptyProjectQuotation($projectDetail->id);

      $data = [
        'user' => $user,
        'projectDetail' => $projectDetail,
        'taxes' => $taxes,
        'default' => $default,
        'search' => $search,
      ];

      return view('proj.projects.bills.delivery', $data);
    }
  }

  /**
   * 請求書Excel出力
   *
   * @param string $project_id
   * @param string $detail
   */
  public function export($project_id, $detail) {
    Log::debug('project.bill.export', ['project_id' => $project_id, 'detail' => $detail]);

    $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    ProjectBillService::export($projectDetail->id);
  }

  /**
   * 請求書Excel出力(適格請求書)
   *
   * @param string $project_id
   * @param string $detail
   */
  public function exportinvoice($project_id, $detail) {
    Log::debug('project.bill.exportinvoice', ['project_id' => $project_id, 'detail' => $detail]);

    $projectDetail = ProjectService::getProjectDetail($project_id, $detail);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    ProjectBillService::export($projectDetail->id,1);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "PB_DPB1":
        $key = "All";
        $message = "請求状態が 未請求以外の時、請求書を削除できません。";
        break;
      case "PB_DPB2":
        $key = "All";
        $message = "繰越データは 請求金額を変更できません。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
      }

      return [$key => $message];
    }

}

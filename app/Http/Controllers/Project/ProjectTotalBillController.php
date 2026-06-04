<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectTotalBillSearchRequest;
use App\Http\Requests\Project\ProjectTotalBillCreateRequest;
use App\Http\Requests\Project\ProjectTotalBillStoreRequest;
use App\Http\Requests\Project\ProjectTotalBillInfoStoreRequest;
use ProjectService;
use ProjectBillService;
use ProjectTotalBillService;
use UserService;
use TaxService;

class ProjectTotalBillController extends Controller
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
   * @param ProjectTotalBillSearchRequest $request
   */
  public function list(ProjectTotalBillSearchRequest $request) {
    Log::debug('project.totalbill.list:', $request->all());

    $request->flash();

    $user = Auth::user();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $bills =  empty($request->query()) ?
      [] : ProjectTotalBillService::searchProjectTotalBills($request->all(), config('common.pageSize'));

    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(1,9);                    // 2021-04 add

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'totalbills',
      'sub_type' => 'totalbills',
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

    return view('proj.projects.totalbills.list', $data);
  }

  /**
   * 合計請求書請求情報
   * @param  Request $request       [description]
   * @param  [type]  $total_bill_id [description]
   * @return [type]                 [description]
   */
  public function editInfo(Request $request, $total_bill_id) {
    Log::debug('project.totalbill.editInfo:', ['total_bill_id' => $total_bill_id]);

    $user = Auth::user();

    $totalBill = ProjectTotalBillService::getProjectTotalBill($total_bill_id);
    $taxes = TaxService::getTaxes();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'totalBill' => $totalBill,
      'taxes' => $taxes,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.editinfo', $data);
  }

  /**
   * 合計請求書請求情報
   * @param  Request $request       [description]
   * @param  [type]  $total_bill_id [description]
   * @return [type]                 [description]
   */
  public function updateInfo(ProjectTotalBillInfoStoreRequest $request, $total_bill_id) {
    Log::debug('project.totalbill.updateInfo:', ['request' => $request->all(), 'total_bill_id' => $total_bill_id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = ProjectTotalBillService::updateBillInfoCheck($request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      ProjectTotalBillService::updateBillInfo($total_bill_id, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.totalbill.updateInfo: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'totalBillId' => $total_bill_id,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.updateinfo', $data);
  }

  /**
   * 合計請求書請求書一覧
   * @param  Request $request       [description]
   * @param  [type]  $total_bill_id [description]
   * @return [type]                 [description]
   */
  public function showBills(Request $request, $total_bill_id) {
    Log::debug('project.totalbill.showBills:', ['request' => $request->all(), 'total_bill_id' => $total_bill_id]);

    $user = Auth::user();

    $totalBill = ProjectTotalBillService::getProjectTotalBill($total_bill_id);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'totalBill' => $totalBill,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.billlist', $data);
  }

  /**
   * 合計請求書作成
   *
   */
  public function create(ProjectTotalBillCreateRequest $request) {
    Log::debug('project.totalbill.create:', $request->all());

    if ($request->headers->get('referer') != $request->fullUrl()) {
      $request->flash();
    }

    $user = Auth::user();

    $result = ProjectTotalBillService::mergeProjectBillDetailsCheck($request->all());
    if (strcmp($result, "OK")!=0) {
      $error = $this->getError($result);
      return redirect()
        ->back()
        ->withErrors($error)
        ->withInput();
    }

    $details = ProjectTotalBillService::mergeProjectBillDetails($request->all());

    $taxes = TaxService::getTaxes();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'detailData' => $details,
      'taxes' => $taxes,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.create', $data);
  }

  /**
   * 合計請求書登録
   *
   * @param ProjectTotalBillStoreRequest $request
   */
  public function store(ProjectTotalBillStoreRequest $request) {
    Log::debug('project.totalbill.store:', $request->all());

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $totalBill = ProjectTotalBillService::addTotalBill($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.totalbill.store: transaction error', [$e->__toString()]);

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
      'totalBillId' => $totalBill->id,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.store', $data);
  }

  /**
   * 合計請求書編集
   *
   * @param Request $request
   * @param string $total_bill_id
   */
  public function edit(Request $request, $total_bill_id) {
    Log::debug('project.totalbill.edit:', ['total_bill_id' => $total_bill_id]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();

    $default = ProjectTotalBillService::getProjectTotalBill($total_bill_id);
    if (!isset($default)) {
      $data = ['error' => "指定された合計請求書は存在しません。"];
      return view('errors.error', $data);
    }

    $taxes = TaxService::getTaxes();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'taxes' => $taxes,
      'default' => $default,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.edit', $data);
  }

  /**
   * 合計請求書更新
   *
   * @param ProjectTotalBillStoreRequest $request
   * @param string $total_bill_id
   */
  public function update(ProjectTotalBillStoreRequest $request, $total_bill_id) {
    Log::debug('project.totalbill.update:', ['request' => $request->all(), 'total_bill_id' => $total_bill_id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      ProjectTotalBillService::updateTotalBill($total_bill_id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.totalbill.update: transaction error', [$e->__toString()]);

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
      'totalBillId' => $total_bill_id,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.update', $data);
  }

  /**
   * プロジェクト削除
   *
   * @param Request $request
   * @param string $total_bill_id
   */
  public function delete(Request $request, $total_bill_id) {
    Log::debug('project.totalbill.delete:', ['total_bill_id' => $total_bill_id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      ProjectTotalBillService::deleteProjectTotalBill($total_bill_id);

      DB::commit();
    } catch (\Exception $e) {
      Log::error('project.totalbill.delete: transaction error', [$e->__toString()]);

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

    return view('proj.projects.totalbills.delete', $data);
  }

  /**
   * 納品書
   *
   * @param string $total_bill_id
   */
  public function showDelivery(Request $request, $total_bill_id) {
    Log::debug('project.totalbill.showDelivery:', ['total_bill_id' => $total_bill_id]);

    $user = Auth::user();
    $taxes = TaxService::getTaxes();
    $projectTotalBill = ProjectTotalBillService::getProjectTotalBill($total_bill_id);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'taxes' => $taxes,
      'default' => $projectTotalBill,
      'search' => $search,
    ];

    return view('proj.projects.totalbills.delivery', $data);
  }

  /**
   * 合計請求書Excel出力
   *
   * @param string $total_bill_id
   */
  public function export($total_bill_id) {
    Log::debug('project.totalbill.export:', ['total_bill_id' => $total_bill_id]);

    ProjectTotalBillService::export($total_bill_id);
  }
  /**
   * 合計請求書Excel出力(適格請求書)
   *
   * @param string $total_bill_id
   */
  public function exportinvoice($total_bill_id) {
    Log::debug('project.totalbill.exportinvoice:', ['total_bill_id' => $total_bill_id]);

    ProjectTotalBillService::export($total_bill_id,1);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "PTB_MPBD1":
        $key = "merge";
        $message = "売上会社を同じにする必要があります。";
        break;
      case "PTB_MPBD2":
        $key = "merge";
        $message = "受注先を同じにする必要があります。";
        break;
      case "PTB_UBI1":
        $key = "bill_sent_date";
        $message = "請求書発送日 は 請求状態が請求済の時、必須です。";
        break;
      case "PTB_UBI2":
        $key = "planned_deposit_date";
        $message = "入金予定日 は 請求状態が請求済の時、必須です。";
        break;
      default:
        $key = "ALL";
        $message = "予期せぬエラーが発生しました。";
    }
    return [$key => $message];
  }

}

<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectSearchRequest;
use App\Http\Requests\Project\ProjectStoreRequest;
use App\Http\Requests\Project\ProjectDepositListSearchRequest;
use App\Http\Requests\Project\ProjectDepositListStoreRequest;
use App\Exports\ProjectExport;
use App\Exports\ProjectDetailExport;
use App\Exports\ProjectDepositListExport;
use CompanyService;
use ProjectService;
use ProjectTaskService;
use UserService;
use TaxService;
use SegmentService;

class ProjectController extends Controller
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
   * @param ProjectSearchRequest $request
   */
  public function list(ProjectSearchRequest $request) {
    Log::debug('project.project.list:', $request->all());

    $request->flash();

    $user = Auth::user();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $details = empty($request->query()) ?
      [] : ProjectService::searchProjectDetails($request->all(), config('common.pageSize'));

    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $salesDomains = ProjectService::getSalesDomains();
    $depts = ProjectService::getDepts(1,9);						// 2021-04 add
    $segments = SegmentService::getSegmentsList();// 2025/02 add

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'projects',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'projectDetails' => $details,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'salesDomains' => $salesDomains,
      'depts' => $depts,										// 2021/04 add
      'extraSearch' => $extraSearch,
      'segments' => $segments
    ];

    return view('proj.projects.list', $data);
  }

  /**
   * プロジェクト追加
   *
   * @param Request $request
   */
  public function create(Request $request) {
    Log::debug('project.project.create');

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();


    $default = ProjectService::getEmptyProjectDetail();
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $salesDomains = ProjectService::getSalesDomains();
    $groupCompanies = ProjectService::getGroupCompanies();
    $tasks = ProjectService::getTasks();
    $depts = ProjectService::getDepts();						// 2021/03 add
    
    $role = $user->roles[0]->name;
    $groupDepts = '';
    if ($role=='system') {
      $groupDepts = ProjectService::getDepts(1);			
    } else {
      $groupDeptIds = ProjectService::getGroupDeptIds($user);
      $groupDepts = ProjectService::getGroupDepts($groupDeptIds);
    }
    $groupDeptIds = ProjectService::getGroupDeptIds($user); // 2025/02 add
    array_push($groupDeptIds, $user->dept_id); // 2025/02 add
    $segments = SegmentService::getSegmentsByDept($groupDeptIds);// 2025/02 add
 
    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'salesDomains' => $salesDomains,
      'tasks' => $tasks,
      'depts' => $depts,										// 2021/03 add
      'groupDepts' => $groupDepts,
      'default' => $default,
      'segments' => $segments // 2025/02 add
    ];

    return view('proj.projects.create', $data);
  }

  /**
   * プロジェクト複製
   *
   * @param string $id
   * @param string $number
   */
  public function duplicate(Request $request, $id, $number, $mode=0) {
    Log::debug('project.project.duplicate:', ['id' => $id, 'number' => $number]);

    $user = Auth::user();
    $default = ProjectService::getProjectDetail($id, $number);
    $users = UserService::getUserEmployeeCodeAndNames();
    $salesDomains = ProjectService::getSalesDomains();
    $groupCompanies = ProjectService::getGroupCompanies();
    $tasks = ProjectService::getTasks();
    $depts = ProjectService::getDepts();						// 2021/03 add

    $role = $user->roles[0]->name;
    $groupDepts = '';

    if ($role=='system') {
      $groupDepts = ProjectService::getDepts(1);			
    } else {
      $groupDeptIds = ProjectService::getGroupDeptIds($user);
      $groupDepts = ProjectService::getGroupDepts($groupDeptIds);
    }

    $groupDeptIds = ProjectService::getGroupDeptIds($user); // 2025/02 add
    array_push($groupDeptIds, $user->dept_id); // 2025/02 add
    $segments = SegmentService::getSegmentsByDept($groupDeptIds);// 2025/02 add

    if ($mode==1) {
      $originalId = $default->id;
    } else {
      $originalId = "";
    }

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'salesDomains' => $salesDomains,
      'tasks' => $tasks,
      'depts' => $depts,										// 2021/03 add
      'groupDepts' => $groupDepts,
      'default' => $default,
      'segments' => $segments, // 2025/02 add
      'originalId' => $originalId
    ];

    return view('proj.projects.create', $data);
  }

  /**
   * 登録
   *
   * @param ProjectStoreRequest $request
   */
  public function store(ProjectStoreRequest $request) {
    Log::debug('project.project.store:', $request->all());

    $user = Auth::user();
    $salesDomains = ProjectService::getSalesDomains();

    DB::beginTransaction();
    try {
      $result = ProjectService::addProjectCheck($request->all());
    Log::debug('project.project.store:', $request->all());

      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $projectDetail = ProjectService::addProject($request->all());

      $originalId = $request['originalId']; // コピー元の projectDetail->id
      $newId = $projectDetail->id;  // コピー先の projectDetail->id
      $quotationMessage = '';
      if ($originalId !='') {
        ProjectService::copyProjectQuotation($originalId,$newId);
        $quotationMessage ='見積書を複製しましたので、確認・修正してください。';
      }
      ProjectService::sendProjectCreatedMail($projectDetail, $user, $salesDomains);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.project.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'quotationMessage' => $quotationMessage
    ];

    return view('proj.projects.store', $data);
  }

  /**
   * 編集
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
  public function edit(Request $request, $id, $number) {
    Log::debug('project.project.edit:', ['id' => $id, 'number' => $number]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();

    $default = ProjectService::getProjectDetail($id, $number);
    if (!isset($default)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    $users = UserService::getUserEmployeeCodeAndNames();
    $salesDomains = ProjectService::getSalesDomains();
    $groupCompanies = ProjectService::getGroupCompanies();
    $projectTasks = ProjectTaskService::getTasks($default->id);
    $tasks = ProjectService::getTasks();
    $taxes = TaxService::getTaxes();
    $depts = ProjectService::getDepts(1,9);
    $child = ProjectService::getProjectdetailById($default->child_id); // 2021-04 add
    $parent = ProjectService::getProjectdetailById($default->parent_id); // 2021-04 add
    $groupDeptIds = ProjectService::getGroupDeptIds($user); // 2025/02 add
    array_push($groupDeptIds, $user->dept_id); // 2025/02 add
    $segmentId = $default->project->segment_id; 
    $segments = SegmentService::getSegmentsByDept($groupDeptIds,$segmentId);// 2025/02 add

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'default' => $default,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'salesDomains' => $salesDomains,
      'projectTasks' => $projectTasks,
      'tasks' => $tasks,
      'taxes' => $taxes,
      'search' => $search,
      'depts' => $depts, // 2021-04 add
      'child' => $child, // 2021-04 add
      'parent' => $parent, // 2021-04 add
      'segments' => $segments // 2025/02 add
    ];

    return view('proj.projects.edit', $data);
  }

  /**
   * 更新
   *
   * @param ProjectStoreRequest $request
   * @param string $id
   * @param string $number
   */
  public function update(ProjectStoreRequest $request, $id, $number) {
    Log::debug('project.project.update:', ['id' => $id, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $projectDetailBefore = ProjectService::getProjectDetail($id, $number);
    $projectBefore = $projectDetailBefore->project;
    $salesDomains = ProjectService::getSalesDomains();

    DB::beginTransaction();
    try {
      $result = ProjectService::updateProjectCheck($id, $number, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $projectDetail = ProjectService::updateProject($id, $number, $request->all());
      ProjectService::sendProjectUpdatedMail($projectDetail, $projectDetailBefore, $projectBefore, $user, $salesDomains);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.project.update: transaction error', [$e->__toString()]);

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

    return view('proj.projects.update', $data);
  }

  /**
   * プロジェクト削除
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
  public function delete(Request $request, $id, $number) {
    Log::debug('project.project.delete:', ['id' => $id, 'number' => $number]);

    $user = Auth::user();
    $salesDomains = ProjectService::getSalesDomains();

    DB::beginTransaction();
    try {
      $result = ProjectService::deleteProjectDetailCheck($id, $number, 0);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $projectDetail = ProjectService::deleteProjectDetail($id, $number, 0);
      ProjectService::sendProjectDeletedMail($projectDetail, $user, $salesDomains);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.project.delete: transaction error', [$e->__toString()]);

      DB::rollback();
      $error = $this->getError();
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
      'isBranch' => 0
    ];

    return view('proj.projects.delete', $data);
  }

  /**
   * プロジェクト削除（定期請求の枝番削除）
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
  public function deletebranch(Request $request, $id, $number, $isBranch) {
    Log::debug('project.project.deletebranch:', ['id' => $id, 'number' => $number, 'isBranch' => $isBranch]);

    $user = Auth::user();
    $salesDomains = ProjectService::getSalesDomains();

    DB::beginTransaction();
    try {
      $result = ProjectService::deleteProjectDetailCheck($id, $number, $isBranch);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $projectDetail = ProjectService::deleteProjectDetail($id, $number, $isBranch);
      ProjectService::sendProjectDeletedMail($projectDetail, $user, $salesDomains);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.project.deletebranch: transaction error', [$e->__toString()]);

      DB::rollback();
      $error = $this->getError();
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
      'isBranch' => 1
    ];

    return view('proj.projects.delete', $data);
  }

  /**
   * Excel出力
   *
   * @param ProjectSearchRequest $request
   */
  public function export(ProjectSearchRequest $request) {
    Log::debug('project.project.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $projectDetails = ProjectService::searchProjectDetails($request->all());

    $view = view('proj.projects.excel', ['projectDetails' => $projectDetails]);
    return Excel::download(new ProjectExport($view), 'プロジェクト一覧表.xlsx');
  }

  /**
   * [export description]
   * @param  [type] $id     [description]
   * @param  [type] $number [description]
   * @return [type]         [description]
   */
  public function exportSlip($id, $number) {
    Log::debug('project.project.exportSlip', ['id' => $id, 'number' => $number]);

    $projectDetail = ProjectService::getProjectDetail($id, $number);

    $view = view('proj.projects.slip', ['projectDetail' => $projectDetail]);
    return Excel::download(new ProjectDetailExport($view), '商談・受注伝票.xlsx');
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "P_AP1":
        $key = "contract_period2";
        $message = "契約期間に含まれる月数は、請求間隔の倍数である必要があります。";
        break;
      case "P_AP2":
        $key = "progress";
        $message = "請求種別が定期請求の時、進捗 は 商談または見積 にする必要があります。";
        break;
      case "P_AP3":
        $key = "bill_type";
        $message = "売上会社と受注先が同じ場合、請求種別は 請求なし にする必要があります。";
        break;
  
      case "P_AP_P81":
        $key = "budget";
        $message = "予算 は 進捗が受注の時、必須です。";
        break;
      case "P_AP_P91":
        $key = "budget";
        $message = "予算 は 進捗が完了の時、必須です。";
        break;

      case "P_UP_P81":
        $key = "order_date";
        $message = "受注確定日 は 進捗が受注の時、必須です。";
        break;
      case "P_UP_P83":
        $key = "progress";
        $message = "受注にするには、予算の入力 か 見積確定 が必要です。";
        break;
      case "P_UP_P84":
        $key = "progress";
        $message = "受注にするには、予算の入力 か 見積確定(枝番01) が必要です。";
        break;
      case "P_UP_P91":
        $key = "order_date";
        $message = "受注確定日 は 進捗が完了の時、必須です。";
        break;
      case "P_UP_P93":
        $key = "billing_date";
        $message = "請求日 は 進捗が完了の時、必須です。";
        break;
      case "P_UP_P94":
        $key = "progress";
        $message = "完了にするには、予算の入力 か 見積確定 が必要です。";
        break;
      case "P_UP_P95":
        $key = "progress";
        $message = "完了にするには、予算の入力 か 見積確定(枝番01) が必要です。";
        break;
      case "P_UP_B21":
        $key = "bill_status";
        $message = "請求状態が請求済の時、請求書を作成している必要があります。";
        break;
      case "P_UP_B22":
        $key = "bill_sent_date";
        $message = "請求書発送日 は 請求状態が請求済の時、必須です。";
        break;
      case "P_UP_B23":
        $key = "planned_deposit_date";
        $message = "入金予定日 は 請求状態が請求済の時、必須です。";
        break;
      case "P_UP_B24":
        $key = "bill_sent_date";
        $message = "請求状態 を 未請求 に変更する時、請求書発送日 は空白にしてください。";
        break;
      case "P_UP_B31":
        $key = "bill_status";
        $message = "請求状態が入金済と入金報告済の時、請求書を作成している必要があります。";
        break;
      case "P_UP_B32":
        $key = "bill_sent_date";
        $message = "請求書発送日 は 請求状態が入金済、入金報告済の時、必須です。";
        break;
      case "P_UP_B33":
        $key = "planned_deposit_date";
        $message = "入金予定日 は 請求状態が入金済、入金報告済の時、必須です。";
        break;
      case "P_UP_B34":
        $key = "deposit_date";
        $message = "入金日 は 請求状態が入金済、入金報告済の時、必須です。";
        break;
      case "P_UP_B35":
        $key = "deposit_price";
        $message = "入金額 は 請求状態が入金済、入金報告済の時、必須です。";
        break;
      case "P_UP_B36":
        $key = "handling_fee";
        $message = "手数料 は 請求状態が入金済、入金報告済の時、必須です。";
        break;
      case "P_UP_B37":
        $key = "actual_transfer_to";
        $message = "振込先 は 請求状態が入金済、入金報告済の時、必須です。";
        break;
      case "P_UP_B40":
        $key = "planned_deposit_date";
        $message = "入金予定日 は 請求書発送日を入力した時、必須です。";
        break;
      case "P_UP_B41":
        $key = "billing_price";
        $message = "請求金額が登録されていないため、請求日、請求書発送日、入金予定日を同時に更新することはできません。\n　請求書を登録するか、「本システムとは別で請求書を発行」する場合、請求金額を入力してください。
";
        break;
      case "P_UP_BN1":
        $key = "billing_date";
        $message = "請求日 は 本システムとは別で請求書を発行 がonの時、必須です。";
        break;
      case "P_UP_BN2":
        $key = "billing_price";
        $message = "請求金額 は 本システムとは別で請求書を発行 がonの時、必須です。";
        break;
      case "P_UP_BN3":
        $key = "tax";
        $message = "消費税 は 本システムとは別で請求書を発行 がonの時、必須です。";
        break;
      case "P_UP_BN4":
        $key = "billing_total";
        $message = "請求合計 は 本システムとは別で請求書を発行 がonの時、必須です。";
        break;

      case "P_DPD_1":
        $key = "All";
        $message = "このプロジェクトの合計請求書が登録されているため、削除できません。";
        break;
      case "P_DPD_2":
        $key = "All";
        $message = "担当者がすでに作業を開始しているため、プロジェクトを削除できません。";
        break;

      case "P_DL_00":
        $key = "deposit_price[0]";
        $message = "更新対象データがありません。";
        break;
// 2021-04 add P_DL_XX 入金予定一覧
      case "P_DL_01":
        $key = "deposit_price[0]";
        $message = "入金日を入力した場合は、入金額、手数料、振込先をすべて入力してください。";
        break;
      case "P_DL_02":
        $key = "condition_check[0]";
        $message = "繰越データの子明細が作成されているため、削除できませんでした。子明細を削除してから削除してください。";
        break;
      case "P_DL_03":
        $key = "condition_check[0]";
        $message = "繰越データの入金が登録されてるため、削除できませんでした。入金情報をクリアしてから削除してください。";
        break;

      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }
  /**
   * 入金予定一覧表示
   *
   * @param ProjectDepositListSearchRequest $request
   */
  public function depositList(ProjectDepositListSearchRequest $request) {
    $request->flash();
    Log::debug('project.project.depositlist:', $request->all());
    
    $user = Auth::user();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $details = empty($request->query()) ?
      [] : ProjectService::searchProjectDepositList($request->all(), config('common.pageSize'));

    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $salesDomains = ProjectService::getSalesDomains();
    $depts = ProjectService::getDepts(1,9);
    $yms = ProjectService::getBaseYm(13);

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'depositlist',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'projectDetails' => $details,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'salesDomains' => $salesDomains,
      'depts' => $depts,										// 2021/04 add
      'extraSearch' => $extraSearch,
      'yms' => $yms,
    ];

    return view('proj.projects.depositlist.list', $data);
  }

    /**
     * 入金予定一覧更新
     *
     * @param  \Illuminate\Http\Request  $request
     */

    public function updateDepositList(ProjectDepositListStoreRequest $request) {
  
    $request->flash();
    $input = $request->input();
    $mode = $request->input('mode');
    Log::debug('project.updateDepositList-request', [$input]);

    $user = Auth::user();
    if ($mode=='update') {
      $result = ProjectService::updateDepositListCheck($input);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
    }
    DB::beginTransaction();

    try {
      if ($mode=='update') {
        $result = ProjectService::updateDepositList($input);
      } else if ($mode=='batch') {
        $result = ProjectService::updateBatchDepositList($input);
      } else if ($mode=='createcarryover') {
        $result = ProjectService::createCarryOverDepositList($input);
      } else if ($mode == 'deletecarryover') {
        $result = ProjectService::deleteCarryOverDepositList($input);
      }
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      DB::commit();
    } catch (\Exception $e) {
      Log::error('project.depositListUpdate: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();
    switch($mode){
      case 'update':
        $successMessage = '入金情報を更新しました。';
        break;
      case 'batch':
        $successMessage = '状態を更新しました。';
        break;
      case 'createcarryover':
        $successMessage = '繰越データを作成しました。';
        break;
      case 'deletecarryover':
        $successMessage = '繰越データを削除しました。';
        break;
      default:
        $successMessage = '更新しました。';
    }
    return redirect()
      ->back()
      ->with('status', $successMessage);
  }

  /**
   * Excel出力（入金予定一覧データ）
   *
   * @param ProjectDepositListSearchRequest $request
   */
  public function exportDepositList(ProjectDepositListSearchRequest $request)
  {
    Log::debug('project.project.exportDepositList', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $projectDetails = ProjectService::searchProjectDepositList($request->all());

    $view = view('proj.projects.depositlist.excel', ['projectDetails' => $projectDetails]);
    return Excel::download(new ProjectDepositListExport($view), '入金予定一覧表.xlsx');
  }

  /**
   * 入金予定一覧表示
   *
   * @param ProjectDepositListSearchRequest $request
   */
  public function keiriBankList(ProjectDepositListSearchRequest $request) {
    $request->flash();
    Log::debug('project.project.keiribanklist:', $request->all());
    
    $user = Auth::user();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $details = empty($request->query()) ?
      [] : ProjectService::searchProjectDepositList($request->all(), config('common.pageSize'));

    // 選択項目データ
    $groupCompanies = ProjectService::getGroupCompanies();
    $yms = ProjectService::getBaseYm(13);

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'depositlist',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'groupCompanies' => $groupCompanies,
      'yms' => $yms,
    ];

    return view('proj.projects.keiribanklist.list', $data);
  }

  /**
   * Excel出力（経理バンク送付用入金予定一覧）
   *
   * @param ProjectDepositListSearchRequest $request
   */
  public function exportKeiriBankList(ProjectDepositListSearchRequest $request)
  {
    Log::debug('project.project.depositlist.exportKeiriBank', $request->all());

    $result = ProjectService::getStartEndDate($request['base-ym'],$request['group_company']);
    $baseYm = $request['base-ym'];
    $startingDate = $result['start_date'];
    $endingDate = $result['end_date'];


    // 前年度売上分の当年度入金データ抽出
    $previousDetails = ProjectService::searchProjectKeiriBankList($startingDate,$endingDate,$request->all(),1,0);
    // 当年度売上分のデータ抽出
    $projectDetails = ProjectService::searchProjectKeiriBankList($startingDate,$endingDate,$request->all(),0,0);

    $groupCompanyId = $request['group_company'];
    ProjectService::exportKeiriBankList($previousDetails,$projectDetails,$startingDate,$baseYm,$groupCompanyId);

  }
}

<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ApprovalSearchRequest;
use App\Http\Requests\Project\ApprovalServerSearchRequest;
use App\Http\Requests\Project\ApprovalStoreRequest;
use App\Http\Requests\Project\ApprovalStoreOutsourceRequest;
use App\Http\Requests\Project\ApprovalStoreServerRequest;
use App\Http\Requests\Project\ApprovalStoreServerInfoRequest;
use App\Http\Requests\Project\ApprovalStoreCompanyRequest;
use App\Exports\ProjectExport;
use App\Exports\ApprovalExport;
use App\Exports\ApprovalServerListExport;
use CompanyService;
use ProjectService;
use ApprovalService;
use UserService;
use TaxService;
use Carbon\Carbon;

class ApprovalController extends Controller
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
   * @param ApprovalSearchRequest $request
   */
  public function list(ApprovalSearchRequest $request)
  {
    Log::debug('proj.approvals.list:', $request->all());

    $request->flash();

    $user = Auth::user();
    $order = 0;
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $details = empty($request->query()) ?
      [] : ApprovalService::searchApprovals($request->all(),$user ,$order ,config('common.pageSize'));

    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();

    $isKeiei = isset($user->dept_id) && in_array($user->dept_id, config('common.report_role_keiei')) ? true : false;

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';
    $hiddenSearch = !empty($details)&&$details->total()>0 ? 1 : 0;

    // 検索条件をセッション登録
    $search = [
      'type' => 'approvals',
      'sub_type' => 'approvals',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'approvals' => $details,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'extraSearch' => $extraSearch,
      'hiddenSearch' => $hiddenSearch,
      'isKeiei' => $isKeiei
    ];

    return view('proj.approvals.list', $data);
  }
  /**
   * 一覧表示
   *
   * @param ApprovalServerSearchRequest $request
   */
  public function serverlist(ApprovalServerSearchRequest $request)
  {
    Log::debug('proj.approvals.server.serverlist:', $request->all());

    $request->flash();

    $user = Auth::user();
    $order = 0;
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $details = empty($request->query()) ?
      [] : ApprovalService::searchApprovalServerList($request->all(),$user ,$order ,config('common.pageSize'));

    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $detailUnit = $details ? $request['detail_unit'] : '';

    $isKeiei = isset($user->dept_id) && in_array($user->dept_id, config('common.report_role_keiei')) ? true : false;

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';
    $hiddenSearch = !empty($details)&&$details->total()>0 ? 1 : 0;

    // 検索条件をセッション登録
    $search = [
      'type' => 'approvals',
      'sub_type' => 'server',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'approvals' => $details,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'detailUnit' => $detailUnit,
      'extraSearch' => $extraSearch,
      'hiddenSearch' => $hiddenSearch,
      'isKeiei' => $isKeiei
    ];

    return view('proj.approvals.server.serverlist', $data);
  }
  /**
   * Excel出力
   *
   * @param ProjectSearchRequest $request
   */
  public function exportList(ApprovalSearchRequest $request) {
    Log::debug('project.approvals.exportList', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $user = Auth::user();
    $order = 1; // descending
    $approvals = ApprovalService::searchApprovals($request->all(),$user,$order);
    
    $view = view('proj.approvals.excel', ['approvals' => $approvals]);
    return Excel::download(new ApprovalExport($view), '稟議書一覧表.xlsx');
  }

  /**
   * Excel出力（レンタルサーバー関連一覧）
   *
   * @param ProjectSearchRequest $request
   */
  public function exportServerList(ApprovalServerSearchRequest $request) {
    Log::debug('project.approvals.server.exportServerList', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $user = Auth::user();
    $order = 1; // descending
    $suppliers = ApprovalService::searchApprovalServerList($request->all(),$user,$order);
    
    $view = view('proj.approvals.server.excel', ['suppliers' => $suppliers]);
    return Excel::download(new ApprovalServerListExport($view), '稟議書一覧（レンタルサーバー関連）.xlsx');
  }


  /**
   * 稟議書追加
   *
   * @param Request $request
   */
  public function create(Request $request)
  {
    Log::debug('proj.approvals.create');

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = ApprovalService::getEmptyApproval();
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $suppliers = [];

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1,
      'default' => $default
    ];

    return view('proj.approvals.create', $data);
  }
  /**
   * 稟議書（一般）新規登録
   *
   * @param ApprovalStoreRequest $request
   */
  public function store(ApprovalStoreRequest $request) {
    Log::debug('proj.approvals.store:', $request->all());

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $result = ApprovalService::addApprovalCheck($request->all(),$user);
      Log::debug('proj.approvals.store:', [$result]);
  
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $approval = ApprovalService::addApproval($request->all(), $user);

      ApprovalService::addSupplier($approval->id, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approval.store: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.store', $data);
  }
  /**
   * 稟議書更新
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function edit(Request $request, $year, $number) {
    Log::debug('proj.approval.edit:', ['year' => $year,'number' => $number, 'request' => $request->all()]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = ApprovalService::getApprovalDetailbyNumber($year, $number);
    if (!isset($default)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $default->id;
    $suppliers = ApprovalService::getApprovalSuppliers($id);
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(0,9);
    $shareState = ApprovalService::getShareState($id,$user);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'default' => $default,
      'suppliers' => $suppliers,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'search' => $search,
      'depts' => $depts,
      'registryType' => 1,
      'shareState' => $shareState
    ];

    return view('proj.approvals.edit', $data);
  }

  /**
   * 稟議書更新（一般）
   *
   * @param ApprovalStoreRequest $request
   * @param string $year
   * @param string $number
   */
  public function update(ApprovalstoreRequest $request, $year, $number) {
    Log::debug('proj.approvals.update:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $approvalBefore = ApprovalService::getApprovalByNumber($year, $number);
      $id = $approvalBefore->id;

      $approvalSuppliersBefore = ApprovalService::getApprovalSuppliers($id);

      $result = ApprovalService::updateApprovalCheck($approvalBefore, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      
      
      $voter = ApprovalService::getUser($approvalBefore->voter_id,1);
      $approval = ApprovalService::updateApproval($id, $user, $request->all());
      $approvalState = ApprovalService::updateApprovalState($id, $user, $voter, $request->all());
      ApprovalService::updateSupplier($id, $request->all());

      // if (!is_null($request->file('file'))) {
      //   $file_name = $request->file('file')->getClientOriginalName();
      //   // $request->file('file')->storeAs('public\approvals',$file_name);
      //   Storage::putFileAs('public\approvals'.'\'.$id,$request->file('file'), $file_name);
      // }


      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.update: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.update', $data);
  }

  /**
   * 稟議書（一般）複製
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function duplicate(Request $request, $year, $number) {
    Log::debug('project.approvals.duplicate:', ['year' => $year, 'number' => $number]);

    $user = Auth::user();
    $default = ApprovalService::getApprovalByNumber($year, $number);
    $default = ApprovalService::setDuplicateApproval($default);
    $suppliers = ApprovalService::getApprovalSuppliers($default->id);
    $suppliers = ApprovalService::setDuplicateApprovalSuppliers($suppliers);
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,										// 2021/03 add
      'registryType' => 1,
      'default' => $default
    ];

    return view('proj.approvals.create', $data);
  }
  /**
   * 稟議書（一般）修正稟議
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function modify(Request $request, $year, $number) {
    Log::debug('project.approvals.modify:', ['year' => $year, 'number' => $number]);

    $user = Auth::user();
    $default = ApprovalService::getApprovalByNumber($year, $number);
    $default = ApprovalService::setModifyApproval($default);
    $suppliers = ApprovalService::getApprovalSuppliers($default->id);
    $suppliers = ApprovalService::setModifyApprovalSuppliers($suppliers);
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'default' => $default,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 2
    ];

    return view('proj.approvals.create', $data);
  }

  /**
   * 稟議書追加（外注申請）
   *
   * @param Request $request
   */
  public function createoutsource(Request $request)
  {
    Log::debug('proj.approvals.createoutsource');

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = ApprovalService::getEmptyApproval();
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $payments = [];
    $deposits = [];

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'default' => $default,
      'payments' => $payments,
      'deposits' => $deposits,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1,
    ];

    return view('proj.approvals.createoutsource', $data);
  }

    /**
   * 稟議書（外注）新規登録
   *
   * @param ApprovalStoreOutsourceRequest $request
   */
  public function storeoutsource(ApprovalStoreOutsourceRequest $request) {
    Log::debug('proj.approvals.storeoutsource:', $request->all());

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $result = ApprovalService::addApprovalCheck($request->all(),$user);
  
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $approval = ApprovalService::addApproval($request->all(), $user);

      $date = new Carbon($request['supplier_end_date']);
      $taxRate = TaxService::getTaxRate($date);

      ApprovalService::addSupplierOfOutsource($approval->id, $taxRate, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approval.store: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.store', $data);
  }

    /**
   * 稟議書更新（外注）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function editoutsource(Request $request, $year, $number) {
    Log::debug('proj.approval.editoutsource:', ['year' => $year,'number' => $number, 'request' => $request->all()]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();

    $default = ApprovalService::getApprovalDetailbyNumber($year, $number);
    if (!isset($default)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $default->id;
    $supplierId = $default->approvalSupplier->id;
    $clientId = $default->approvalClient->id;

    $payments = ApprovalService::getApprovalPayments($supplierId);
    $deposits = ApprovalService::getApprovalDeposits($clientId);

    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(0,9);
    $shareState = ApprovalService::getShareState($id,$user);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'default' => $default,
      'payments' => $payments,
      'deposits' => $deposits,
      'user' => $user,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'search' => $search,
      'depts' => $depts,
      'registryType' => 1,
      'shareState' => $shareState
    ];

    return view('proj.approvals.editoutsource', $data);
  }
  /**
   * 稟議書更新（外注）
   *
   * @param ApprovalStoreOutsourceRequest $request
   * @param string $year
   * @param string $number
   */
  public function updateoutsource(ApprovalStoreOutsourceRequest $request, $year, $number) {
    Log::debug('proj.approvals.updateoutsource:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $approvalBefore = ApprovalService::getApprovalByNumber($year, $number);
      $id = $approvalBefore->id;

      $approvalSuppliersBefore = ApprovalService::getApprovalSuppliers($id);

      $result = ApprovalService::updateApprovalCheck($approvalBefore, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $voter = ApprovalService::getUser($approvalBefore->voter_id,1);
      $approval = ApprovalService::updateApproval($id, $user, $request->all());
      $approvalState = ApprovalService::updateApprovalState($id, $user, $voter, $request->all());
      
      $date = new Carbon($request['supplier_end_date']);
      $taxRate = TaxService::getTaxRate($date);

      ApprovalService::updateSupplierOfOutsource($id, $taxRate, $request->all());
      ApprovalService::updateClientOfOutsource($id, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.updateoutsource: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.update', $data);
  }

  /**
   * 稟議書複製（外注申請）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function duplicateoutsource(Request $request, $year, $number) {
    Log::debug('project.approvals.duplicateoutsource:', ['year' => $year, 'number' => $number]);

    $user = Auth::user();
    $default = ApprovalService::getApprovalOutsourceByNumber($year, $number);
    $default = ApprovalService::setDuplicateApproval($default);
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $payments = [];
    $deposits = [];

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'default' => $default,
      'payments' => $payments,
      'deposits' => $deposits,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1
    ];

    return view('proj.approvals.createoutsource', $data);
  }

    /**
   * 稟議書修正稟議（外注申請）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function modifyoutsource(Request $request, $year, $number) {
    Log::debug('project.approvals.modifyoutsource:', ['year' => $year, 'number' => $number]);

    $user = Auth::user();
    $default = ApprovalService::getApprovalOutsourceByNumber($year, $number);
    $default = ApprovalService::setModifyApproval($default);
    $supplierId = $default->approvalSupplier->id;
    $clientId = $default->approvalClient->id;
    $payments = ApprovalService::getApprovalPayments($supplierId);
    $deposits = ApprovalService::getApprovalDeposits($clientId);
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'payments' => $payments,
      'deposits' => $deposits,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'default' => $default,
      'registryType' => 2
    ];

    return view('proj.approvals.createoutsource', $data);
  }

  /**
   * 稟議書追加（レンタルサーバー関連）
   *
   * @param Request $request
   */
  public function createserver(Request $request)
  {
    Log::debug('proj.approvals.createserver');

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = ApprovalService::getEmptyApproval();
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();

    // 3カ月前からの税率マスタを取得
    $baseDate = new Carbon('now');
    $targetDate = $baseDate->addMonths(-3);
    $currentTax = TaxService::getCurrentTax($targetDate);
    $nextTax = TaxService::getNextTax($targetDate);
    $parentId = null;
    Log::debug('proj.approval.createserver:', ['$currentTax' => $currentTax,'nextTax' => $nextTax]);

    $suppliers = [];

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1,
      'default' => $default,
      'currentTax' => $currentTax,
      'nextTax' => $nextTax,
      'parentId' => $parentId
    ];

    return view('proj.approvals.createserver', $data);
  }

    /**
   * 稟議書（レンタルサーバー関連）新規登録
   *
   * @param ApprovalStoreServerRequest $request
   */
  public function storeserver(ApprovalStoreServerRequest $request) {
    Log::debug('proj.approvals.storeserver:', $request->all());

    $user = Auth::user();
    $flowStatus = $request->flow_status;
    DB::beginTransaction();
    try {
      $result = ApprovalService::addApprovalCheck($request->all(),$user);
  
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $approval = ApprovalService::addApproval($request->all(), $user);
      ApprovalService::addClientOfServer($approval->id, $request->all());
      ApprovalService::addSupplierOfServer($approval->id, $request->all());
      if (isset($request['parent_id'])) {
        Log::debug('proj.approval.createserver:', ['parent_id' => $request['parent_id'], 'approvalId' => $approval->id]);

        ApprovalService::updateApprovalServerInfoNext($request['parent_id'],$approval->id);
      }

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approval.storeserver: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.store', $data);
  }

  /**
   * 稟議書更新（レンタルサーバー関連）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function editserver(Request $request, $year, $number)
  {
    Log::debug('proj.approval.editserver:', ['year' => $year,'number' => $number, 'request' => $request->all()]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = ApprovalService::getApprovalDetailbyNumber($year, $number);
    if (!isset($default)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $default->id;
    $suppliers = ApprovalService::getApprovalSuppliers($id);
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(0,9);
    $shareState = ApprovalService::getShareState($id,$user);
    // 3カ月前からの税率マスタを取得
    $baseDate = new Carbon($default->drafiting_date);
    $targetDate = $baseDate->addMonths(-3);
    $currentTax = TaxService::getCurrentTax($targetDate);
    $nextTax = TaxService::getNextTax($targetDate);
    Log::debug('proj.approval.createserver:', ['$currentTax' => $currentTax,'nextTax' => $nextTax,'suppliers' => $suppliers]);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'default' => $default,
      'search' => $search,
      'registryType' => 1,
      'shareState' => $shareState,
      'currentTax' => $currentTax,
      'nextTax' => $nextTax
    ];

    return view('proj.approvals.editserver', $data);
  }
  /**
   * 稟議書更新（レンタルサーバー関連）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function serveredit(Request $request, $year, $number)
  {
    Log::debug('proj.approval.server.serveredit:', ['year' => $year,'number' => $number, 'request' => $request->all()]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = ApprovalService::getApprovalDetailbyNumber($year, $number);
    if (!isset($default)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $default->id;
    $suppliers = ApprovalService::getApprovalSuppliers($id);
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(0,9);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'default' => $default,
      'search' => $search,
    ];

    return view('proj.approvals.server.serveredit', $data);
  }
  /**
   * 稟議書更新（レンタルサーバー関連）
   *
   * @param ApprovalStoreServerRequest $request
   * @param string $year
   * @param string $number
   */
  public function updateserver(ApprovalStoreServerRequest $request, $year, $number) {

    Log::debug('proj.approvals.updateserver:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $approvalBefore = ApprovalService::getApprovalByNumber($year, $number);
      $id = $approvalBefore->id;

      $approvalSuppliersBefore = ApprovalService::getApprovalSuppliers($id);

      $result = ApprovalService::updateApprovalCheck($approvalBefore, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $voter = ApprovalService::getUser($approvalBefore->voter_id,1);
      $approval = ApprovalService::updateApproval($id, $user, $request->all());
      $approvalState = ApprovalService::updateApprovalState($id, $user, $voter, $request->all());
      
      ApprovalService::updateClientOfServer($id, $request->all());
      ApprovalService::updateSupplierOfServer($id, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.updateserver: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.update', $data);
  }

    /**
   * 稟議書更新（レンタルサーバー関連）
   *
   * @param ApprovalStoreServerRequest $request
   * @param string $year
   * @param string $number
   */
  public function updateserverinfo(ApprovalStoreServerInfoRequest $request, $year, $number) {

    Log::debug('proj.approvals.updateserverinfo:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $approvalBefore = ApprovalService::getApprovalByNumber($year, $number);
      $id = $approvalBefore->id;

      // $result = ApprovalService::updateApprovalCheck($approvalBefore, $request->all(),1);
      // if (strcmp($result, "OK")!=0) {
      //   $error = $this->getError($result);
      //   return redirect()
      //     ->back()
      //     ->withErrors($error)
      //     ->withInput();
      // }

      $voter = ApprovalService::getUser($approvalBefore->voter_id,1);
      $approval = ApprovalService::updateApprovalServerInfo($id, $user, $request->all());
      
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.updateserverinfo: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();
    $successMessage = '更新しました。';
    return redirect('/proj/approvals/server/'.$year.'/'.$number.'/serveredit')->with('status', $successMessage);
  }

  /**
   * 稟議書複製（レンタルサーバー関連）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function duplicateserver(Request $request, $year, $number) {
  
    Log::debug('proj.approvals.duplicateserver:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $default = ApprovalService::getApprovalDetailbyNumber($year, $number);
    $default = ApprovalService::setDuplicateApproval($default);
    $id = $default->id;
    $suppliers = ApprovalService::getApprovalSuppliers($id);
    $suppliers = ApprovalService::setDuplicateApprovalSuppliers($suppliers);

    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    // 3カ月前からの税率マスタを取得
    $baseDate = new Carbon('now');
    $targetDate = $baseDate->addMonths(-3);
    $currentTax = TaxService::getCurrentTax($targetDate);
    $nextTax = TaxService::getNextTax($targetDate);
    $parentId = null;

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1,
      'default' => $default,
      'currentTax' => $currentTax,
      'nextTax' => $nextTax,
      'parentId' => $parentId
    ];

    return view('proj.approvals.createserver', $data);
  }
  /**
   * 稟議書複製（レンタルサーバー関連）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function duplicateserverupdate(Request $request, $year, $number) {
  
    Log::debug('proj.approvals.duplicateserverupdate:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $default = ApprovalService::getApprovalDetailbyNumber($year, $number);
    $default = ApprovalService::setDuplicateApproval($default,1); //更新稟議の場合 
    $default->projectDetail->project_id = null;
    $default->projectDetail->project_full_id = null;
    $default->projectDetail->subject = null;
    $default->projectDetail->id = null;
    $id = $default->id;
    $suppliers = ApprovalService::getApprovalSuppliers($id);
    $suppliers = ApprovalService::setDuplicateApprovalSuppliers($suppliers,1);

    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    // 3カ月前からの税率マスタを取得
    $baseDate = new Carbon('now');
    $targetDate = $baseDate->addMonths(-3);
    $currentTax = TaxService::getCurrentTax($targetDate);
    $nextTax = TaxService::getNextTax($targetDate);
    $parentId = $id;
    $statusMessage = "支払予定日、入金予定日、契約期間は、元の稟議書の日付に１年加算して複製しています。\nまた、金額は前年金額から変更となっている場合がありますので、必ず確認してください。";

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1,
      'default' => $default,
      'currentTax' => $currentTax,
      'nextTax' => $nextTax,
      'parentId' => $parentId,
      'statusMessage' => $statusMessage
    ];
    return view('proj.approvals.createserver', $data);
  }
  /**
   * 稟議書修正稟議（レンタルサーバー関連）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function modifyserver(Request $request, $year, $number) {
  
    Log::debug('proj.approvals.modifyserver:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $default = ApprovalService::getApprovalDetailbyNumber($year, $number);
    $default = ApprovalService::setModifyApproval($default);
    $id = $default->id;
    $suppliers = ApprovalService::getApprovalSuppliers($id);
    $suppliers = ApprovalService::setModifyApprovalSuppliers($suppliers);

    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    // 3カ月前からの税率マスタを取得
    $baseDate = new Carbon('now');
    $targetDate = $baseDate->addMonths(-3);
    $currentTax = TaxService::getCurrentTax($targetDate);
    $nextTax = TaxService::getNextTax($targetDate);
    $parentId = null;

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'suppliers' => $suppliers,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 2,
      'default' => $default,
      'currentTax' => $currentTax,
      'nextTax' => $nextTax,
      'parentId' => $parentId
    ];

    return view('proj.approvals.createserver', $data);
  }

    /**
   * 稟議書追加（新規取引口座開設）
   *
   * @param Request $request
   */
  public function createcompany(Request $request)
  {
  Log::debug('proj.approvals.createcompany');

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $default = ApprovalService::getEmptyApproval();
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();
    $default->approvalCompany->transfer_to = config('common.client_default_transfer_to');

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1,
      'default' => $default,
    ];

    return view('proj.approvals.createcompany', $data);
  }

    /**
   * 稟議書（新規取引先）新規登録
   *
   * @param ApprovalStoreCompanyRequest $request
   */
  public function storecompany(ApprovalStoreCompanyRequest $request) {
    Log::debug('proj.approvals.storecompany:', $request->all());

    $user = Auth::user();
    $flowStatus = $request->flow_status;
    Log::debug('proj.approvals.addApproval',['$flowStatus' => $flowStatus]);
    DB::beginTransaction();
    try {
      $result = ApprovalService::addApprovalCheck($request->all(),$user);
      Log::debug('proj.approvals.addApproval',['$result' => $result]);
  
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      $type = config('common.approval_type')['company']; // 新規取引口座
      $approval = ApprovalService::addApproval($request->all(), $user, $type);
      ApprovalService::addApprovalCompany($approval->id, $request->all(), $user);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approval.storecompany: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.store', $data);
  }

  /**
   * 稟議書更新（新規取引先）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function editcompany(Request $request, $year, $number)
  {
    Log::debug('proj.approval.editcompany:', ['year' => $year,'number' => $number, 'request' => $request->all()]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $type = config('common.approval_type')['company']; // 新規取引口座
    $default = ApprovalService::getApprovalCompanybyNumber($year, $number, $type);
    if (!isset($default)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $default->id;
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(0,9);
    $shareState = ApprovalService::getShareState($id,$user);
    $creditUpdateUserId = $default->approvalCompany->credit_update_user_id;
    $creditUser = UserService::getUser($creditUpdateUserId);
    $isKeiei = isset($user->dept_id) && in_array($user->dept_id, config('common.report_role_keiei')) ? true : false;

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'default' => $default,
      'search' => $search,
      'registryType' => 1,
      'shareState' => $shareState,
      'creditUser' => $creditUser,
      'isKeiei' => $isKeiei
    ];

    return view('proj.approvals.editcompany', $data);
  }
  /**
   * 稟議書更新（新規取引先）
   *
   * @param ApprovalStoreCompanyRequest $request
   * @param string $year
   * @param string $number
   */
  public function updatecompany(ApprovalStoreCompanyRequest $request, $year, $number) {

    Log::debug('proj.approvals.updatecompany:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $flowStatus = $request->flow_status;
    $type = config('common.approval_type')['company']; // 新規取引口座

    DB::beginTransaction();
    try {
      $approvalBefore = ApprovalService::getApprovalCompanybyNumber($year, $number, $type);
      $id = $approvalBefore->id;

      $result = ApprovalService::updateApprovalCheck($approvalBefore, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      $type = config('common.approval_type')['company']; // 新規取引口座
      $voter = ApprovalService::getUser($approvalBefore->voter_id,1);
      $approval = ApprovalService::updateApproval($id, $user, $request->all(), $type);
      $approvalState = ApprovalService::updateApprovalState($id, $user, $voter, $request->all());
      ApprovalService::updateApprovalCompany($id, $user, $request->all());

      // 与信登録時、メール送信
      if ($flowStatus==config('const.approval.status.credit')) {
        ApprovalService::sendApprovalForwardMail($approval, $user);
      }

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.updatecompany: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.update', $data);
  }

  /**
   * 稟議書更新（新規取引先）与信情報登録
   *
   * @param ApprovalStoreCompanyRequest $request
   * @param string $year
   * @param string $number
   */
  public function updatecredit(Request $request) {

    Log::debug('proj.approvals.updatecompanycredit:', ['param' => $request->all()]);

    $user = Auth::user();
    $type = config('common.approval_type')['company']; // 新規取引口座

    DB::beginTransaction();
    try {
      $approvalBefore = ApprovalService::getApproval($request->approval_id);
      $id = $approvalBefore->id;

      $result = ApprovalService::updateApprovalCheck($approvalBefore, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      // $type = config('common.approval_type')['company']; // 新規取引口座
      // $voter = ApprovalService::getUser($approvalBefore->voter_id);
      // $approval = ApprovalService::updateApproval($id, $user, $request->all(), $type);
      // $approvalState = ApprovalService::updateApprovalState($id, $user, $voter, $request->all());
      ApprovalService::updateApprovalCompanyCredit($id, $user, $request->all());

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.updatecompanycredit: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();
    $successMessage = '与信情報を更新しました。';
    return redirect('/proj/approvals/'.$approvalBefore->year.'/'.$approvalBefore->approval_number.'/editcompany')->with('status', $successMessage);

  }

  /**
   * 稟議書複製（新規取引口座）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function duplicatecompany(Request $request, $year, $number) {
  
    Log::debug('proj.approvals.duplicatecompany:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $type = config('common.approval_type')['company']; // 新規取引口座
    $default = ApprovalService::getApprovalCompanybyNumber($year, $number, $type);
    $default = ApprovalService::setDuplicateApproval($default);
    $default = ApprovalService::setDuplicateCompany($default);

    $id = $default->id;
    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 1,
      'default' => $default,
    ];

    return view('proj.approvals.createcompany', $data);
  }
  /**
   * 稟議書修正稟議（新規取引口座）
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function modifycompany(Request $request, $year, $number) {
  
    Log::debug('proj.approvals.modifycompany:', ['year' => $year, 'number' => $number, 'param' => $request->all()]);

    $user = Auth::user();
    $type = config('common.approval_type')['company']; // 新規取引口座
    $default = ApprovalService::getApprovalCompanybyNumber($year, $number, $type);
    $default = ApprovalService::setModifyApproval($default);
    $id = $default->id;

    $data = ['enrollment_type' => 1];
    $users = UserService::getUserEmployeeCodeAndNames($data);
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts();

    // セッションクリア
    $request->session()->forget('search');

    $data = [
      'user' => $user,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,
      'registryType' => 2,
      'default' => $default,
    ];

    return view('proj.approvals.createcompany', $data);
  }

  /**
   * 稟議書フロー更新
   *
   * @param Request $request
   */
  public function updateFlow(Request $request) {
    Log::debug('proj.approvals.updateFlow:', [ 'request' => $request->all()]);

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $approval = ApprovalService::getApproval($request->approval_id);
      $id = $approval->id;

      $result = ApprovalService::updateFlowCheck($approval, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      $beforeNextUserId = $approval->approvalState->next_user_id;
      $voter = ApprovalService::getUser($approval->voter_id,1);
      $approvalState = ApprovalService::updateApprovalState($id, $user, $voter, $request->all());
      $approvalFlow = ApprovalService::addApprovalFlow($id, $user, $request->all());
      $nextUserId = $approvalState->next_user_id;
      $approval = ApprovalService::getApproval($request->approval_id);
      // 新規取引口座開設の決裁時、取引先マスタに自動登録する
      if ($flowStatus==config('const.approval.status.decision')&&$approval->application_type==5) {
        $approvalCompany = ApprovalService::getApprovalCompany($id);
        $company = CompanyService::addCompanyByApproval($approval, $approvalCompany);
        $approvalCompany->company_id = $company->id;
        $approvalCompany->save();
      }
      // レンタルサーバー関連の決裁時、更新情報を自動登録する
      if ($flowStatus==config('const.approval.status.decision')&&$approval->application_type==4) {
        $approvalServerInfo = ApprovalService::addApprovalServerInfo($approval);
      }

      switch($flowStatus) {
        case config('const.approval.status.apply'):
        case config('const.approval.status.modify'):
        case config('const.approval.status.approve'):
        case config('const.approval.status.credit'):
            ApprovalService::sendApprovalForwardMail($approval, $user);
            break;
        case config('const.approval.status.decision'):
          $arraySharers = explode(',',$approvalState->route_sharers);
          ApprovalService::sendApprovalDecidedMail($approval, $user, $arraySharers);
          break;
        case config('const.approval.status.canceldecision'):
          $arraySharers = explode(',',$approvalState->route_sharers);
          ApprovalService::sendApprovalCancelDecidedMail($approval, $user, $arraySharers);
          break;
        case config('const.approval.status.reject'):
          ApprovalService::sendApprovalRejectedMail($approval, $user);
          break;
        case config('const.approval.status.remand'):
          ApprovalService::sendApprovalRemandedMail($approval, $user);
          break;
        case config('const.approval.status.regain'):
          ApprovalService::sendApprovalRegainedMail($approval, $user, $beforeNextUserId);
          break;
          // 共有完了
        case config('const.approval.status.share'):
          if ($approvalState->shared_count==99) {
            ApprovalService::sendApprovalSharedMail($approval, $user);
            break;
          }
        default:  
          if (isset($approvalFlow->flow_comment)) {
            ApprovalService::sendApprovalCommentedMail($approval, $user);
          }
        }
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.updateflow: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
      'flow_status' => $flowStatus,
    ];

    return view('proj.approvals.updateflow', $data);
  }
  /**
   * 稟議書フロー確認
   *
   * @param Request $request
   */
  public function confirm(Request $request) {
    Log::debug('proj.approvals.confirm:',  [ 'request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $approval = ApprovalService::getApproval($request->approval_id);
      $id = $approval->id;

      $result = ApprovalService::confirmApprovalCheck($approval, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $approvalState = ApprovalService::confirmApprovalState($id);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.confirm: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
    ];

    return view('proj.approvals.confirm', $data);
  }

  /**
   * 稟議書削除
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
    public function delete(Request $request,$year, $number) {
    Log::debug('proj.approvals.delete:', ['year' => $year, 'number' => $number]);

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $approval = ApprovalService::getApprovalByNumber($year, $number);
      $id = $approval->id;

      $result = ApprovalService::deleteApprovalCheck($approval, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      $Approval = ApprovalService::deleteApproval($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.delete: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
    ];

    return view('proj.approvals.delete', $data);
  }
  /**
   * 稟議書削除
   *
   * @param Request $request
   * @param string $id
   * @param string $number
   */
  public function deletecompany(Request $request,$year, $number) {
    Log::debug('proj.approvals.delete:', ['year' => $year, 'number' => $number]);

    $user = Auth::user();
    $flowStatus = $request->flow_status;

    DB::beginTransaction();
    try {
      $type = config('common.approval_type')['company']; // 新規取引口座
      $approval = ApprovalService::getApprovalCompanybyNumber($year, $number, $type);
      $id = $approval->id;

      $result = ApprovalService::deleteApprovalCheck($approval, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      $Approval = ApprovalService::deleteApproval($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.delete: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'search' => $search,
    ];

    return view('proj.approvals.delete', $data);
  }

  /**
   * 発注登録
   *
   * @param Request $request
   * @param string $year
   * @param string $number
   */
  public function order(Request $request, $year, $number) {
    Log::debug('proj.approvals.order:', ['year' => $year, 'number' => $number]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $approval = ApprovalService::getApprovalByNumber($year, $number);
      $projectDetail = ProjectService::getProjectDetailById($approval->project_detail_id);

      $result = ApprovalService::addProjectSupplierCheck($approval);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      if ($approval->application_type==2) {
        $projectSupplier = ApprovalService::addProjectSuppliersOfOutsource($approval);
      } else {
        $projectSupplier = ApprovalService::addProjectSuppliers($approval);
      } 
      DB::commit();

    } catch (\Exception $e) {
      Log::error('project.approvals.order: transaction error', [$e->__toString()]);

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
      'approval' => $approval,
      'projectDetail' => $projectDetail,
      'search' => $search,
    ];

    return view('proj.approvals.storesupplier', $data);
  }

  /**
   * 稟議書（一般）Excel出力
   *
   * @param string $year
   * @param string $number
   */
  public function export($year, $number) {
    Log::debug('proj.approvals.export', ['year' => $year, 'number' => $number]);

    $approval = ApprovalService::getApprovalbyNumber($year, $number);
    if (!isset($approval)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }

    ApprovalService::export($approval->id);
  }
  /**
   * 稟議書（外注）Excel出力
   *
   * @param string $year
   * @param string $number
   */
  public function exportoutsource($year, $number) {
    Log::debug('proj.approvals.exportoutsource', ['year' => $year, 'number' => $number]);

    $approval = ApprovalService::getApprovalbyNumber($year, $number);
    if (!isset($approval)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $approval->id;
    $supplierId = $approval->approvalSupplier->id;
    $clientId = $approval->approvalClient->id;

    $payments = ApprovalService::getApprovalPayments($supplierId);
    $deposits = ApprovalService::getApprovalDeposits($clientId);

    ApprovalService::exportOutsource($id,$payments,$deposits);
  }

  /**
   * 注文書（外注）Excel出力
   *
   * @param string $year
   * @param string $number
   */
  public function exportorderofoutsource($year, $number, $formno) {
    Log::debug('proj.approvals.exportorderofoutsource', ['year' => $year, 'number' => $number]);

    $approval = ApprovalService::getApprovalbyNumber($year, $number);
    if (!isset($approval)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $approval->id;
    $supplierId = $approval->approvalSupplier->id;

    $payments = ApprovalService::getApprovalPayments($supplierId);

    ApprovalService::exportOrderOfOutsource($id, $formno, $payments);
  }

  /**
   * 稟議書（レンタルサーバー関連）Excel出力
   *
   * @param string $year
   * @param string $number
   */
  public function exportserver($year, $number) {
    Log::debug('proj.approvals.exportserver', ['year' => $year, 'number' => $number]);

    $approval = ApprovalService::getApprovalbyNumber($year, $number);
    if (!isset($approval)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $approval->id;
    $supplierId = $approval->approvalSupplier->id;
    $clientId = $approval->approvalClient->id;

    $suppliers = ApprovalService::getApprovalSuppliers($id);

    ApprovalService::exportServer($id,$suppliers);
  }
  /**
   * 稟議書（レンタルサーバー関連）Excel出力
   *
   * @param string $year
   * @param string $number
   */
  public function exportcompany($year, $number) {
    Log::debug('proj.approvals.exportcompany', ['year' => $year, 'number' => $number]);

    $approval = ApprovalService::getApprovalbyNumber($year, $number);
    if (!isset($approval)) {
      $data = ['error' => "指定された稟議書は存在しません。"];
      return view('errors.error', $data);
    }
    $id = $approval->id;

    ApprovalService::exportCompany($id);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "A_C01":
        $key = "SYSTEM";
        $message = "他のユーザによりデータが更新されました。再読み込みしていますので、内容を確認してください。";
        break;
      case "A_C02":
        $key = "SYSTEM";
        $message = "入力した稟議番号は既に登録されています。確認してください。";
        break;
  
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

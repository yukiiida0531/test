<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectBillSearchRequest;
use App\Http\Requests\Project\ProjectBillStoreRequest;
use App\Http\Requests\Project\ProjectSupplierSearchRequest;
use App\Exports\ProjectSupplierExport;
use ProjectService;
use ProjectSupplierService;
use ProjectBillService;
use UserService;
use TaxService;

class ProjectSupplierController extends Controller
{
  /**
   * コンストラクタ
   */
  public function __construct()
  {
      $this->middleware('auth');
  }

  /**
   * 発注一覧
   *
   * @param ProjectSupplierSearchRequest $request
   */
  public function list(ProjectSupplierSearchRequest $request) {
    Log::debug('project.supplier.list:', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $suppliers = empty($request->query()) ?
      [] : ProjectSupplierService::searchProjectSuppliers($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $orders = ProjectService::getOrders();
    $depts = ProjectService::getDepts(1,9);						// 2021/04 add

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'suppliers',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'suppliers' => $suppliers,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'orders' => $orders,
      'depts' => $depts,										// 2021/04 add
      'extraSearch' => $extraSearch,
    ];

    return view('proj.projects.suppliers.list', $data);
  }

  /**
   * 一覧表示
   *
  * @param string $id
  * @param string $number
   */
  public function index(Request $request, $id, $number) {
    Log::debug('project.supplier.index:', ['project_id' => $id, 'detail_number' => $number]);

    $user = Auth::user();
    // 選択項目データ
    $projectDetail = ProjectService::getProjectDetail($id, $number);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    $suppliers = ProjectSupplierService::getProjectSuppliers($projectDetail->id);
    $users = UserService::getUserEmployeeCodeAndNames();
    $orders = ProjectService::getOrdersWithIndex();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'suppliers' => $suppliers,
      'users' => $users,
      'orders' => $orders,
      'search' => $search,
    ];

    return view('proj.projects.suppliers.index', $data);
  }

  /**
   * Excel出力
   *
   * @param ProjectSupplierSearchRequest $request
   */
  public function export(ProjectSupplierSearchRequest $request) {
    Log::debug('project.supplier.export', $request->all());

    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $projectSuppliers = ProjectSupplierService::searchProjectSuppliers($request->all());

    $view = view('proj.projects.suppliers.excel', ['projectSuppliers' => $projectSuppliers]);
    return Excel::download(new ProjectSupplierExport($view), '発注一覧表.xlsx');
  }

}

<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectBillShippingSearchRequest;
use App\Http\Requests\Project\ProjectBillShippingStoreRequest;
use ProjectService;
use ProjectBillService;
use UserService;
use SegmentService;

class ProjectBillShippingController extends Controller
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
  public function list(ProjectBillShippingSearchRequest $request) {
    Log::debug('project.bill.shipping.list', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $bills =  empty($request->query()) ?
      [] : ProjectBillService::searchProjectBillsShipping($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(1,9);                    // 2021-04 add
    $segments = SegmentService::getSegmentsList();// 2025/02 add

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'bills_shipping',
      'sub_type' => 'bills_shipping',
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
      'segments' => $segments,
      'search' =>$search
    ];

    return view('proj.projects.bills.shipping.list', $data);
  }


  /**
   * 請求書発送日更新
   *
   * @param ProjectBillShippingStoreRequest $request
   * @param string $project_id
   * @param string $detail
   */
  public function update(ProjectBillShippingStoreRequest $request) {
    Log::debug('project.bill.shipping.update', ['request' => $request->all()]);
    
    $user = Auth::user();

    DB::beginTransaction();
    try {
        $result = ProjectBillService::updateBillsShippingCheck($request->all());
        if (strcmp($result, "OK") != 0) {
          $error = $this->getError($result);
          return redirect()
            ->back()
            ->withErrors($error)
            ->withInput();
        }

        ProjectBillService::updateBillsShipping($request->all(),$user);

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

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $bills =  empty($request->query()) ?
      [] : ProjectBillService::searchProjectBillsShipping($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ
    $users = UserService::getUserEmployeeCodeAndNames();
    $groupCompanies = ProjectService::getGroupCompanies();
    $depts = ProjectService::getDepts(1,9);                    // 2021-04 add
    $segments = SegmentService::getSegmentsList();// 2025/02 add

    $extraSearch = isset($request->extra_search) && $request->extra_search != '0';

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'bills_shipping',
      'query' => $request['query']
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'bills' => $bills,
      'users' => $users,
      'groupCompanies' => $groupCompanies,
      'depts' => $depts,                                    // 2021-04 add
      'extraSearch' => $extraSearch,
      'segments' => $segments,
      'search' =>$search
    ];

    return redirect('/proj/bills/shipping'.'?'. $request['query']);

  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "P_BS_00":
        $key = "All";
        $message = "更新対象データがありません。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
      }

      return [$key => $message];
    }

}

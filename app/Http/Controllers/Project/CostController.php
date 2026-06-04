<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use ProjectService;
use EvmService;

class CostController extends Controller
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
   * コスト管理表示（見積ベース）
   *
   * @param string $id
   * @param string $number
   */
  public function index(Request $request, $id, $number) {
    Log::debug('project.cost.index', ['id' => $id, 'number' => $number]);

    $user = Auth::user();
    $projectDetail = ProjectService::getProjectDetail($id, $number);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    $evm = EvmService::getEvmData($projectDetail, 1);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'evm' => $evm,
      'evmType' => 1,
      'search' => $search,
    ];

    return view('proj.projects.cost.index', $data);
  }

  /**
   * コスト管理表示（社内単価ベース）
   *
   * @param string $id
   * @param string $number
   */
  public function cost(Request $request, $id, $number) {
    Log::debug('project.cost.cost', ['id' => $id, 'number' => $number]);

    $user = Auth::user();

    $projectDetail = ProjectService::getProjectDetail($id, $number);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    $evm = EvmService::getEvmData($projectDetail, 2);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'evm' => $evm,
      'evmType' => 2,
      'search' => $search,
    ];

    return view('proj.projects.cost.index', $data);
  }
}

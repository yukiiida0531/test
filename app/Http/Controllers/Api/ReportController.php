<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ReportApprovalRequest;
use ReportService;

class ReportController extends Controller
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
   * 勤務表承認
   *
   * @param ReportApprovalRequest $request
   */
  public function approval(ReportApprovalRequest $request) {
    Log::debug('api.report.approval', [$request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $approval = ReportService::approval($user->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.report.approval: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    $data = ['approval' => $approval];

    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * HTTPレスポンスを生成する。
   *
   * @param int $status
   * @param int $code
   * @param array $data
   * @return response
   */
  private function createResponse($status, $code, $data=[]) {
      $response = [
          "header" => ["status" => $status, "code" => $code],
          "response" => $data
      ];

      return response($response)
          ->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'POST')
          ->header('Access-Control-Max-Age', '1000');
  }
}

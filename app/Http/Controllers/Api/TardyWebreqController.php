<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TardyWebreqDeleteRequest;
use Carbon\Carbon;
use WebRequestService;

class TardyWebreqController extends Controller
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
   * @param TardyWebreqDeleteRequest $request
   */
  public function delete(TardyWebreqDeleteRequest $request) {
    Log::debug('api.tardywebreq.delete', [$request->all()]);

    DB::beginTransaction();
    try {
      $webreq = WebRequestService::deleteTardyWebreq($request->code);
      WebRequestService::sendWebreqTardyDeletedMail($webreq);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.tardywebreq.delete: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    return $this->createResponse("success", config('error.code.success'));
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

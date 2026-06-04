<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EmployeeSearchRequest;

use UserService;

class UserController extends Controller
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
   * 受注先取得
   *
   * @param EmployeeSearchRequest $request
   */
  public function getUsers(EmployeeSearchRequest $request) {
    Log::debug('api.user.getUser', [$request->all()]);

    $users = UserService::getUserEmployeeCodeAndNames($request->all());

    return $this->createResponse("success", config('error.code.success'), $users);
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

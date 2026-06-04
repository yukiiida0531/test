<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ClientSearchRequest;
use App\Http\Requests\Api\SupplierSearchRequest;

use CompanyService;

class CompanyController extends Controller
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
   * @param ClientSearchRequest $request
   */
  public function getClients(ClientSearchRequest $request) {
    Log::debug('api.company.getClients', [$request->all()]);

    $clients = CompanyService::searchClients($request->all(), config('common.pageSize'));

    return view('proj.companies.clients.list', ['clients' => $clients]);
  }

  /**
   * 発注先取得
   *
   * @param SupplierSearchRequest $request
   */
  public function getSuppliers(SupplierSearchRequest $request) {
    Log::debug('api.company.getSuppliers', [$request->all()]);

    $suppliers = CompanyService::searchSuppliers($request->all(), config('common.pageSize'));

    return view('proj.companies.suppliers.list', ['suppliers' => $suppliers]);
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

<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Http\Requests\Api\HolidayWebreqDeleteRequest;

use WebRequestService;
use ReportService;
use PaidHolidayService;

class HolidayWebreqController extends Controller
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
   * @param HolidayWebreqDeleteRequest $request
   */
  public function delete(HolidayWebreqDeleteRequest $request) {
    Log::debug('api.holidaywebreq.delete', [$request->all()]);

    DB::beginTransaction();
    try {
      $webreq = WebRequestService::deleteHolidayWebreq($request->code);
      $userId = $webreq->user_id;
      WebRequestService::deleteHolidayWebreqFromDailyReport($webreq);

      // 有給休暇管理台帳を更新
      if ($webreq->type==1) {
          $data = [
          'holiday_type' => $webreq->type,
          'holiday_class' => $webreq->class,
          'start_date' => $webreq->start_date,
          'end_date' => $webreq->end_date,
        ];
        PaidHolidayService::updateHolidayWebreqToPaidHoliday($userId, $data, 'DELETE'); // 2024-10 add
      } else {
        // 振替休暇の場合、振替元休日出勤日の振替有無をクリア
        if ($webreq->type==2&&isset($webreq->substitute_holiday_work)) {
          $substituteDate = $webreq->substitute_holiday_work;
          WebRequestService::deleteSubstituteWebreqFromDailyReport($userId,$substituteDate);
        }
      }
      // 月報再集計
      $year = substr($webreq->start_date,0,4);
      $month = substr($webreq->start_date,5,2);
      $userId = $webreq->user_id;
      ReportService::updateMonthlyReport($userId,$year,$month);
      
      WebRequestService::sendWebreqHolidayDeletedMail($webreq);

      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.holidaywebreq.delete: transaction error', [$e->__toString()]);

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

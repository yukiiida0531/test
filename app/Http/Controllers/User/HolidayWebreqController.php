<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Http\Requests\User\HolidayWebreqStoreRequest;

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
   * @param Request $request
   */
  public function index(Request $request) {
    Log::debug('user.holidaywebreq.index', ['request' => $request->all()]);

    $request->flash();

    $user = Auth::user();
    $webreqs = WebRequestService::getHolidayWebreqsByUserId($user->id);

    $data = [
      'user' => $user,
      'webreqs' => $webreqs
    ];

    return view('user.webreqs.holiday.index', $data);
  }

  /**
   * 休暇申請作成
   *
   */
  public function create() {
    Log::debug('user.holidaywebreq.create');

    $user = Auth::user();
    $date = new Carbon(now());
    $date = $date->format('Y-m-d');

    $paidHoliday = PaidHolidayService::getPaidHolidayOfEffectiveDate($user->id,$date);

    if ($paidHoliday) {
      $nextDate = new Carbon($paidHoliday->effective_end_date);
      $nextDate = $nextDate->addDay();
      $nextDate = $nextDate->format('Y-m-d');
      $nextPaidHoliday = PaidHolidayService::getPaidHolidayOfEffectiveDate($user->id,$nextDate);  
    } else {
      $nextPaidHoliday = null;
    }

    $data =  [
      'user' => $user,
      'paidHoliday' => $paidHoliday,
      'nextPaidHoliday' => $nextPaidHoliday
    ];

    return view('user.webreqs.holiday.create', $data);
  }

  /**
   * 休暇申請登録
   *
   * @param HolidayWebreqStoreRequest $request
   */
  public function store(HolidayWebreqStoreRequest $request) {
    Log::debug('user.holidaywebreq.store', ['request' => $request->all()]);
    Log::debug('user.holidaywebreq.store', ['request->type' => $request->holiday_type]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = WebRequestService::registerHolidayWebreqCheck($user->id, $request->all());
      Log::debug('user.holidaywebreq.store', ['result' => $result]);
      
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }
      // 有給申請時、有給残チェックを行う      
      if ($request->holiday_type==1) {
        $result = PaidHolidayService::registerHolidayWebreqCheck($user, $request->all());
        if (strcmp($result, "OK")!=0) {
          $error = $this->getError($result);
          return redirect()
            ->back()
            ->withErrors($error)
            ->withInput();
        }
  
      }
      
      $webreq = WebRequestService::registerHolidayWebreq($user->id, $request->all());
      WebRequestService::registerHolidayWebreqToDailyReport($user->id, $request->all()); //2022-01 add
      // 有給申請時、有給休暇管理台帳を更新する      
      if ($request->holiday_type==1) {
        PaidHolidayService::updateHolidayWebreqToPaidHoliday($user->id, $request->all(), 'UPDATE'); // 2024-10 add
      } else {
        // 振替休暇時、振替元の日報を登録する
        if ($request->holiday_type==2) {
          WebRequestService::registerSubstituteWebreqToDailyReport($user->id, $request->all()); //2024-12 add
        }
      }
      // 月報再集計
      $year = substr($webreq->start_date,0,4);
      $month = substr($webreq->start_date,5,2);
      $userId = $webreq->user_id;
      ReportService::updateMonthlyReport($userId,$year,$month);

      WebRequestService::sendWebreqHolidayRequestedMail($webreq);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.holidaywebreq.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    $data =  [
      'user' => $user,
    ];

    return view('user.webreqs.holiday.store', $data);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "WR_RHW1":
        $key = "end_date";
        $message = "取得日に土日祝、休業日を含むことはできません。";
        break;

      case "WR_RHW2":
        $key = "end_date";
        $message = "区分が半休の時、取得日(自)と取得日(至)を同じにしてください。";
        break;

      case "WR_RHW3":
        $key = "end_date";
        $message = "月を跨いで申請する場合は、月ごとに分けて申請してください。";
        break;
      case "WR_RHW4":
        $key = "end_date";
        $message = "取得可能日数を超える申請はできません。";
        break;
      case "WR_RHW5":
        $key = "start_date";
        $message = "取得する期間に 他の休暇申請が 登録されています。";
        break;
      case "WR_RHW6":
        $key = "substitute_holiday_work";
        $message = "振替元休日出勤日は、休日を指定してください。";
        break;

      case "PH_0010":
        $key = "ALL";
        $message = "有給休暇が付与されていないため、有給休暇は申請できません。";
        break;
      case "PH_0020":
        $key = "ALL";
        $message = "有給休暇の残日数が不足しているため、有給休暇は申請できません。";
        break;
      case "PH_0030":
        $key = "ALL";
        $message = "現時点の出勤率が8割未満のため、次回付与予定日以降の有給休暇は申請できません。";
        break;
      case "PH_0040":
        $key = "ALL";
        $message = "取得日時点の有給休暇は付与されていないため、有給休暇は申請できません。";
        break;

      case "PH_0050":
        $key = "ALL";
        $message = "休業休職が登録されている期間は、休暇申請は申請できません。";
        break;
      case "PH_0060":
        $key = "ALL";
        $message = "入社後3カ月間は、有給休暇は申請できません。";
        break;
  
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }
}
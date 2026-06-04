<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Http\Requests\User\RemoteWebreqStoreRequest;

use WebRequestService;

class RemoteWebreqController extends Controller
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
    Log::debug('user.remotewebreq.index', ['request' => $request->all()]);

    $request->flash();

    $user = Auth::user();
    $webreqs = WebRequestService::getRemoteWebreqsByUserId($user->id);

    $data = [
      'user' => $user,
      'webreqs' => $webreqs
    ];

    return view('user.webreqs.remote.index', $data);
  }

  /**
   * 在宅勤務申請作成
   *
   */
  public function create() {
    Log::debug('user.remotewebreq.create');

    $user = Auth::user();
    // $today = Carbon::today();
    // $time = Carbon::now()->format('Hi');

    // if ($time>=config('common.remote_deadline_time')) {
    //   $nextWorkingDay = WebRequestService::getDefaultWorkingDay($today);
    //   $nextWorkingDay = WebRequestService::getWorkingDay($nextWorkingDay)->format('Y-m-d');
    // } else {
    //   $nextWorkingDay = WebRequestService::getDefaultWorkingDay($today)->format('Y-m-d');
    // }
  
      $nextWorkingDay = WebRequestService::getDefaultWorkingDay()->format('Y-m-d');
  
    $data =  [
      'user' => $user,
      'nextWorkingDay' => $nextWorkingDay
    ];

    return view('user.webreqs.remote.create', $data);
  }

  /**
   * 在宅勤務申請登録
   *
   * @param RemoteWebreqStoreRequest $request
   */
  public function store(RemoteWebreqStoreRequest $request) {
    Log::debug('user.remotewebreq.store', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = WebRequestService::registerRemoteWebreqCheck($user->id, $request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      $webreq = WebRequestService::registerRemoteWebreq($user->id, $request->all());
      WebRequestService::registerRemoteWebreqToDailyReport($user->id, $request->remote_date, $request->all());
      WebRequestService::sendWebreqRemoteRequestedMail($webreq);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.remotewebreq.store: transaction error', [$e->__toString()]);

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

    return view('user.webreqs.remote.store', $data);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {

      case "WR_RRW1":
        $key = "remote_date";
        $message = "翌営業日の在宅勤務申請は15時締切のため申請できません。";
        break;
  
      case "WR_RRW2":
        $key = "remote_date";
        $message = "土日祝、休業日は 在宅勤務を申請できません。";
        break;
    
      case "WR_RRW3":
        $key = "remote_date";
        $message = "出勤日を連続して 在宅勤務は申請できません。";
        break;
      case "WR_RRW4":
        $key = "remote_date";
        $message = "週2日を超える在宅勤務は申請できません。";
        break;
      case "WR_RRW5":
        $key = "remote_date";
        $message = "休暇申請が 登録されているため在宅勤務は申請できません。";
        break;
      case "WR_RRW6":
        $key = "remote_date";
        $message = "入力した日付は、既に在宅勤務が申請されています。";
        break;
          
      case "WR_RRW7":
        $key = "remote_date";
        $message = "入力した日付の在宅勤務申請は 締め切られているため 申請できません。";
        break;
      case "WR_RRW8":
        $key = "remote_date";
        $message = "１週で２日を超える在宅勤務は申請できません。";
        break;
              
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }
}

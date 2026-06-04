<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\TardyWebreqStoreRequest;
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
   * @param Request $request
   */
  public function index(Request $request) {
    Log::debug('user.tardywebreq.index', ['request' => $request->all()]);

    $request->flash();

    $user = Auth::user();
    $webreqs = WebRequestService::getTardyWebreqsByUserId($user->id);

    $data = [
      'user' => $user,
      'webreqs' => $webreqs
    ];

    return view('user.webreqs.tardy.index', $data);
  }

  /**
   * 遅刻・早退申請追加
   *
   */
  public function create() {
    Log::debug('user.tardywebreq.create');

    $user = Auth::user();

    $data = [
      'user' => $user
    ];

    return view('user.webreqs.tardy.create', $data);
  }

  /**
   * 遅刻・早退申請登録
   *
   * @param TardyWebreqStoreRequest $request
   */
  public function store(TardyWebreqStoreRequest $request) {
    Log::debug('user.tardywebreq.store', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $webreq = WebRequestService::registerTardyWebreq($user->id, $request->all());
      WebRequestService::sendWebreqTardyRequestedMail($webreq);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.tardywebreq.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    $data = [
      'user' => $user
    ];

    return view('user.webreqs.tardy.store', $data);
  }
}

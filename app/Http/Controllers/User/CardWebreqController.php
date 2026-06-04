<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Http\Requests\User\CardWebreqStoreRequest;
use WebRequestService;
use ProjectService;

class CardWebreqController extends Controller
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
   * 名刺申請作成
   *
   */
  public function create() {
    Log::debug('user.cardwebreq.create');

    $user = Auth::user();
    $targetDate = Carbon::now();
    $targetDate = WebRequestService::getBusinessDate($targetDate,10);
    $groupCompanies = ProjectService::getGroupCompanies();

    $data = [
      'user' => $user,
      'groupCompanies' => $groupCompanies,
      'targetDate' => $targetDate->format('Y-m-d')
    ];

    return view('user.webreqs.card.create', $data);
  }

  /**
   * 名刺申請登録
   *
   * @param CardWebreqStoreRequest $request
   */
  public function store(CardWebreqStoreRequest $request) {
    Log::debug('user.cardwebreq.store', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $webreq = WebRequestService::registerCardWebreq($user->id, $request->all());
      WebRequestService::sendWebreqCardRequestedMail($webreq);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.cardwebreq.store: transaction error', [$e->__toString()]);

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

    return view('user.webreqs.card.store', $data);
  }
}

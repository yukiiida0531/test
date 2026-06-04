<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\TravelWebreqStoreRequest;
use Carbon\Carbon;
use WebRequestService;
use ProjectService;

class TravelWebreqController extends Controller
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
    Log::debug('user.travelwebreq.index', ['request' => $request->all()]);

    $request->flash();

    $user = Auth::user();

    $webreqs = WebRequestService::getTravelWebreqsByUserId($user->id);

    $data = [
      'user' => $user,
      'webreqs' => $webreqs,
    ];

    return view('user.webreqs.travel.index', $data);
  }

  /**
   * 出張・旅費申請追加
   *
   */
  public function create() {
    Log::debug('user.travelwebreq.create');

    $user = Auth::user();

    $data = [
      'user' => $user
    ];

    return view('user.webreqs.travel.create', $data);
  }

  /**
   * 出張・旅費申請登録
   *
   * @param TravelWebreqStoreRequest $request
   */
  public function store(TravelWebreqStoreRequest $request) {
    Log::debug('user.travelwebreq.store', ['request' => $request->all()]);

    $user = Auth::user();

    $ids = explode('-', $request->project_full_id);
    if (count($ids)!=2) {
      return redirect()
        ->back()
        ->withInput()
        ->withErrors(array(config('validation.travelWebreq')['invalid']));
    }

    $projectDetail = ProjectService::getProjectDetail($ids[0], $ids[1]);
    if (!isset($projectDetail)) {
      return redirect()
        ->back()
        ->withInput()
        ->withErrors(array(config('validation.travelWebreq')['not_exist']));
    }

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($ids[0], $ids[1]);
      $webreq = WebRequestService::registerTravelWebreq($user->id, $projectDetail->id, $request->all());
      WebRequestService::sendWebreqTravelRequestedMail($webreq);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.travelwebreq.store: transaction error', [$e->__toString()]);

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

    return view('user.webreqs.travel.store', $data);
  }

}

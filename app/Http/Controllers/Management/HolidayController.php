<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\HolidayStoreRequest;

use HolidayService;

class HolidayController extends Controller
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
    Log::debug('mng.holiday.index');

    $user = Auth::user();

    $years = HolidayService::getYears();

    // 検索条件をセッション登録
    $search = [
      'type' => 'holidays',
      'sub_type' => 'holidays',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'years' => $years
    ];

    return view('mng.holidays.index', $data);
  }

  /**
   * 休業日作成
   *
   */
  public function create(Request $request) {
    Log::debug('mng.holiday.create');

    $user = Auth::user();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
    ];

    return view('mng.holidays.create', $data);
  }

  /**
   * 休業日登録
   *
   * @param HolidayStoreRequest $request
   */
  public function store(HolidayStoreRequest $request) {
    Log::debug('mng.holiday.store', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      if (HolidayService::existsYear($request->year)) {
        return redirect()
          ->back()
          ->withInput()
          ->withErrors(array(config('validation.holiday')['registered']));
      }
      HolidayService::addHolidays($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.holiday.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
    ];

    return view('mng.holidays.store', $data);
  }

  /**
   * 休業日編集
   *
   * @param string $year
   */
  public function edit(Request $request, $year) {
    Log::debug('mng.holiday.edit', ['year' => $year]);

    $user = Auth::user();

    $holidays = HolidayService::getHolidays($year);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'holidays' => $holidays,
      'year' => $year,
      'search' => $search,
    ];

    return view('mng.holidays.edit', $data);
  }

  /**
   * 休業日更新
   *
   * @param HolidayStoreRequest $request
   * @param string $year
   */
  public function update(HolidayStoreRequest $request, $year) {
    Log::debug('mng.holiday.update', ['request' => $request->all(), 'year' => $year]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      HolidayService::updateHolidays($year, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.holiday.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
    ];

    return view('mng.holidays.update', $data);
  }

}

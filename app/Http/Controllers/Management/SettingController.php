<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\SettingSearchRequest;
use App\Http\Requests\Management\SettingStoreRequest;
use SettingService;

class SettingController extends Controller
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
   * @param SettingSearchRequest $request
   */
  public function index(SettingSearchRequest $request) {
    Log::debug('mng.setting.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $settings = empty($request->query()) ?
      [] : SettingService::getSettings($request->all(), config('common.pageSize'));

    $user = Auth::user();

    // 検索条件をセッション登録
    $search = [
      'type' => 'settings',
      'sub_type' => 'settings',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'settings' => $settings,
    ];

    return view('mng.settings.index', $data);
  }

  /**
   * 新規作成
   *
   * @param Request $request
   */
  public function create(Request $request) {
    Log::debug('mng.settings.create', ['request' => $request->all()]);

    $user = Auth::user();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
    ];

    return view('mng.settings.create', $data);
  }

  /**
   * システム設定登録
   *
   * @param SettingStoreRequest $request
   */
  public function store(SettingStoreRequest $request) {
    Log::debug('mng.setting.store', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = SettingService::addSettingCheck($request->all());
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      SettingService::addSetting($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.setting.store: transaction error', [$e->__toString()]);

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

    return view('mng.settings.store', $data);
  }

  /**
   * システム設定編集
   *
   * @param Request $request
   * @param string $id
   */
  public function edit(Request $request, $id) {
    Log::debug('mng.settings.edit', ['request' => $request->all(), 'id' => $id]);

    if ($request->headers->get('referer') != $request->url()) {
      $request->flash();
    }

    $user = Auth::user();
    $setting = SettingService::getSettingById($id);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'setting' => $setting,
      'search' => $search,
    ];

    return view('mng.settings.edit', $data);
  }

  /**
   * システム設定更新
   *
   * @para SettingStoreRequest $request
   * @param string $id
   */
  public function update(SettingStoreRequest $request, $id) {
    Log::debug('mng.settings.update', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      SettingService::updateSetting($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.settings.update: transaction error', [$e->__toString()]);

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

    return view('mng.settings.update', $data);
  }

  /**
   * システム設定削除
   *
   * @param Request $request
   * @param string $id
   */
  public function delete(Request $request, $id) {
    Log::debug('mng.settings.delete', ['id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      SettingService::deleteSetting($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.settings.delete: transaction error', [$e->__toString()]);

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

    return view('mng.settings.delete', $data);
  }

  /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
  private function getError($errorNumber=null) {
    switch($errorNumber) {
      case "P_AD1":
        $key = "setting_key";
        $message = "部署ID はすでに使用されています。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

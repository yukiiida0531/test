<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\NoticeStoreRequest;
use NoticeService;
use ProjectService;

class NoticeController extends Controller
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
   */
  public function index() {
    Log::debug('user.notice.index');

    $user = Auth::user();
    $notices = NoticeService::getNotices($user->id, config('common.pageSize'));

    $data = [
      'user' => $user,
      'notices' => $notices
    ];

    return view('user.notice.index', $data);
  }

  /**
   * 親戚作成
   *
   */
  public function create() {
    Log::debug('user.notice.create');

    $user = Auth::user();
    $depts = ProjectService::getDepts();

    $data = [
      'user' => $user,
      'depts' => $depts
    ];

    return view('user.notice.create', $data);
  }

  /**
   * 登録
   *
   * @param NoticeStoreRequest $request
   */
  public function store(NoticeStoreRequest $request) {
    Log::debug('user.notice.store', $request->all());

    $user = Auth::user();

    DB::beginTransaction();
    try {
      NoticeService::addNotice($user->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.notice.store: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    $data = [
      'user' => $user,
    ];

    return view('user.notice.store', $data);
  }

  /**
   * 編集
   *
   * @param string $id
   */
  public function edit($id) {
    Log::debug('user.notice.edit', ['id' => $id]);

    $user = Auth::user();
    $notice = NoticeService::getNotice($id);
    $depts = ProjectService::getDepts();

    if (empty($notice->dept_id)) $notice->dept_id = "all";

    $data = [
      'user' => $user,
      'depts' => $depts,
      'default' => $notice
    ];

    return view('user.notice.edit', $data);
  }

  /**
   * 更新
   *
   * @param NoticeStoreRequest $request
   * @param string $id
   */
  public function update(NoticeStoreRequest $request, $id) {
    Log::debug('user.notice.update', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      NoticeService::updateNotice($id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.notice.update: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $data = [
      'user' => $user,
    ];

    return view('user.notice.update', $data);
  }

  /**
   * 削除
   *
   * @param Request $request
   * @param string $id
   */
  public function delete(Request $request, $id) {
    Log::debug('user.notice.delete', ['id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      NoticeService::deleteNotice($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('user.notice.update: transaction error', [$e->__toString()]);

      DB::rollback();
      return redirect()
        ->back()
        ->withErrors(__('messages.system_error'))
        ->withInput();
    }

    $request->session()->regenerateToken();

    $data = [
      'user' => $user,
    ];

    return view('user.notice.delete', $data);
  }

}

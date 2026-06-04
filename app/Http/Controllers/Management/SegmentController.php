<?php

namespace App\Http\Controllers\Management;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\SegmentSearchRequest;
use App\Http\Requests\Management\SegmentStoreRequest;
use SegmentService;

class SegmentController extends Controller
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
   * @param SegmentSearchRequest $request
   */
  public function index(SegmentSearchRequest $request) {
    Log::debug('mng.segments.index', ['request' => $request->all()]);

    $request->flash();
    // 検索パラメータがあれば検索結果、なければ初回なので空配列を返す
    $segments = empty($request->query()) ?
      [] : SegmentService::searchSegments($request->all(), config('common.pageSize'));

    $user = Auth::user();
    // 選択項目データ

    // 検索条件をセッション登録
    $search = [
      'type' => 'segments',
      'sub_type' => 'segments',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    $data = [
      'user' => $user,
      'segments' => $segments,
    ];

    return view('mng.segments.index', $data);
  }

  /**
   * セグメント新規追加
   *
   * @param Request $request
   */
  public function create(Request $request) {
    Log::debug('mng.segments.create', ['request' => $request->all()]);

    $user = Auth::user();

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'search' => $search,
    ];

    return view('mng.segments.create', $data);
  }

  /**
   * セグメント登録
   *
   * @param SegmentStoreRequest $request
   */
  public function store(SegmentStoreRequest $request) {
    Log::debug('mng.segments.store', ['request' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $result = SegmentService::addSegmentCheck($request->all());
      Log::debug('mng.segments.store', ['result' => $result]);
      if (strcmp($result, "OK")!=0) {
        $error = $this->getError($result);
        return redirect()
          ->back()
          ->withErrors($error)
          ->withInput();
      }

      SegmentService::addSegment($request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.segments.store: transaction error', [$e->__toString()]);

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

    return view('mng.segments.store', $data);
  }

  /**
   * セグメント編集
   *
   * @param Request $request
   * @param string $id
   */
  public function edit(Request $request, $id) {
    Log::debug('mng.segments.edit', ['request' => $request->all(), 'id' => $id]);

    $request->flash();

    $user = Auth::user();
    $segment = SegmentService::getSegment($id);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'segment' => $segment,
      'search' => $search,
    ];

    return view('mng.segments.edit', $data);
  }

  /**
   * セグメント更新
   *
   * @param SegmentStoreRequest $request
   * @param string $id
   */
  public function update(SegmentStoreRequest $request, $id) {
    Log::debug('mng.segments.update', ['request' => $request->all(), 'id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      SegmentService::updateSegment($id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.segments.update: transaction error', [$e->__toString()]);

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

    return view('mng.segments.update', $data);
  }

  /**
   * セグメント削除
   *
   * @param Request $request
   * @param string $id
   */
  public function delete(Request $request, $id) {
    Log::debug('mng.segments.delete', ['id' => $id]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      SegmentService::deleteSegment($id);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('mng.segments.delete: transaction error', [$e->__toString()]);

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

    return view('mng.segments.delete', $data);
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
        $key = "segment_id";
        $message = "セグメントIDはすでに使用されています。";
        break;
      default:
        $key = "All";
        $message = "予期せぬエラーが発生しました。";
    }

    return [$key => $message];
  }

}

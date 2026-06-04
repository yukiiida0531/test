<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Attachment;


class DownloadController extends Controller
{
    /**
   * storageのファイルをダウンロードする。
   *
   * @param string $id
   * @return response
   */
    public function index($id) {
        Log::debug('download:', ['id' => $id]);

        $attachment = Attachment::find($id);

        // データ存在チェック
        if ($attachment===null) {
            $error = $this->getError('A_C01');
            return redirect()
              ->back()
              ->withErrors($error)
              ->withInput();
        }
        // ファイルパス設定
        $filePath = config('common.public_path').$attachment->path.$attachment->file_name;
        // ファイル名設定
        $fileName = $attachment->file_name;

        // ファイル存在チェック
        $isExist = Storage::exists($filePath);
        if ($isExist===false) {
            $error = $this->getError('A_C02');
            return redirect()
              ->back()
              ->withErrors($error)
              ->withInput();
        }
    
        $mimeType = Storage::mimeType($filePath);
        $headers = [['Content-Type' => $mimeType]];
        //　拡張子判定
        $ext = strtolower(substr($fileName, strrpos($fileName, '.') + 1));

        if (in_array($ext,config('common.inline_extention'))) {
            $disposition = 'inline';
        } else {
            $disposition = 'attachment';
        }
        return Storage::response($filePath, $fileName, $headers, $disposition);
    }
    /**
   * エラーメッセージを取得する。
   *
   * @param string $errorNumber
   * @return string
   */
    private function getError($errorNumber=null) {
        switch($errorNumber) {
            case "A_C01":
                $key = "SYSTEM";
                $message = "他のユーザによりデータが更新されました。再読み込みしていますので、内容を確認してください。";
                break;
            case "A_C02":
                $key = "SYSTEM";
                $message = "ファイルが見つかりません。他のユーザによりデータが更新されたか、ファイルが削除されています。";
                break;
            default:
                $key = "All";
                $message = "予期せぬエラーが発生しました。";
        }

        return [$key => $message];
    }
  
}

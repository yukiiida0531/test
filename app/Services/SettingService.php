<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Yasumi\Yasumi;
use App\Setting;

class SettingService
{
  /**
   * 設定データ一覧取得
   */
  // public function getSettings($key) {
  //   $settings = Setting::where($key)->get();
  //   return $settings;
  // }
  /**
   * 設定データキー検索
   */
  public function getSetting($key,$targetDate=null) {
    if (!$targetDate) {
        $targetDate = Carbon::now();
        $targetDate->format('Y-m-d');
    }
    Log::debug('getSetting', ['$key' => $key,'$targetDate' => $targetDate]);
    $setting = Setting::where('setting_key','=',$key)
                      ->where('effective_start_date','<=',$targetDate)
                      ->where('effective_end_date','>=',$targetDate)
                      ->orderby('id','desc')
                      ->first();
    return $setting->setting_value;
  }
  /**
   * 設定データ一件取得
   */
  public function getSettingById($id) {
    Log::debug('getSettingById', ['$id' => $id]);
    $setting = Setting::find($id);
    return $setting;
  }
  /**
   * 設定データ更新
  */
  public function updateSetting($data) {
    $setting = $this->getSettingById($data['id']);

    return $this->storeSetting($setting,$data);
  }
  /**
   * 有給休暇管理台帳更新チェック
   *
   * @param array $data
   */
  public function addSettingCheck($data) {
      return "OK";
  }
  /**
   * システム設定一覧取得
   * @param  [type]  $data     [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function getSettings($data=null, $pageSize=0) {

    $model = Setting::orderBy('setting_key','asc');

    if (isset($data['setting_key'])) {
      $settingKey = $data['setting_key'];
      $model = $model->where('setting_key','like',"%{$settingKey}%");
    }

    if (isset($data['key_name'])) {
      $keyName = $data['key_name'];
      $model = $model->where('key_name','like',"%{$keyName}%");
    }
                                    
    $settings = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $settings;
  }
  /**
   * 設定データ編集
  */
  public function addSetting($data) {
    $setting = new Setting();
    return $this->storeSetting($setting,$data);
  }
  /**
   * 設定データ編集
  */
  public function deleteSetting($id) {
    $setting = $this->getSettingById($id);
    $setting->delete();
    return;
  }
  /**
   * 設定データ編集
  */
  private function storeSetting($setting,$data) {
    Log::debug('storeSetting', ['$data' => $data['effective_start_date']]);

    $setting->effective_start_date = $data['effective_start_date'];
    $setting->effective_end_date = $data['effective_end_date'];
    $setting->setting_key = $data['setting_key'];
    $setting->key_name = $data['key_name'];
    // $setting->setting_order = $data['setting_order'];
    $setting->setting_value = $data['setting_value'];
    // $setting->setting_attribute = $data['setting_attribute'];
    $setting->note = $data['note'];
    $setting->save();
    return $setting;
  }
}

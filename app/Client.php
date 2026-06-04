<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
  protected $appends = ['transfer_to_name'];

  // リレーション

  public function company() {
    return $this->belongsTo('App\Company');
  }

  public function getTransferToNameAttribute() {
    if (empty($this->transfer_to)) return "";
    $transferToName = "";
    $transferTo = explode(',', $this->transfer_to);
    foreach($transferTo as $value) {
      $transferToName .= config('common.transfer_to')[$value]['name'] . ',';
    }
    return rtrim($transferToName, ',');
  }
}

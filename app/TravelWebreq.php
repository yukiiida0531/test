<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class TravelWebreq extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'travel_requests';

    protected $dates = ['deleted_at'];

    protected $hidden = [
      'created_at',
      'updated_at',
      'deleted_at',
    ];

    protected $appends = [
      'settlement_date',
      'settlement_time',
      'receipt_date',
      'receipt_time',
      'is_deleted',
    ];

    // 独自定義プロパティ
    public function getSettlementDateAttribute() {
      if (!isset($this->settlement_datetime)) return null;
      $datetime = new Carbon($this->settlement_datetime);
      return $datetime->format('Y-m-d');
    }

    public function getSettlementTimeAttribute() {
      if (!isset($this->settlement_datetime)) return null;
      $datetime = new Carbon($this->settlement_datetime);
      return $datetime->format('H:i');
    }

    public function getReceiptDateAttribute() {
      if (!isset($this->receipt_datetime)) return null;
      $datetime = new Carbon($this->receipt_datetime);
      return $datetime->format('Y-m-d');
    }

    public function getReceiptTimeAttribute() {
      if (!isset($this->receipt_datetime)) return null;
      $datetime = new Carbon($this->receipt_datetime);
      return $datetime->format('H:i');
    }

    public function getIsDeletedAttribute()
    {
      return isset($this->deleted_at);
    }

    public function user() {
      return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }

    public function projectDetail() {
      return $this->belongsTo('App\ProjectDetail');
    }
}

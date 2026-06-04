<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectQuotation extends Model
{
  use SoftDeletes;

  // テーブル名
  protected $table = 'project_quotations';

  protected $appends = [
    'full_quotation_number',
    'total',
    'max_detail_number',
    'quotation_details_with_index'
  ];
  protected $fillable = [
    'project_detail_id',
    'quotation_number',
    'quoted_date',
    'quoted_limit_date'
  ];


  // 独自定義プロパティ
  public function getFullQuotationNumberAttribute()
  {
    return $this->projectDetail->full_id.'-'.sprintf('%02d', $this->quotation_number);
  }

  public function getTotalAttribute()
  {
      if (!isset($this->quoted_price)) return null;
      return $this->quoted_price + $this->tax;
  }

  public function getMaxDetailNumberAttribute()
  {
    if (count($this->projectQuotationDetails)==0) return 12;
    $lastDetail = $this->projectQuotationDetails()->orderBy('detail_number', 'desc')->first();
    $maxDetailNumber = $lastDetail->detail_number > 12 ? $lastDetail->detail_number : 12;
    return $maxDetailNumber;
  }

  public function getQuotationDetailsWithIndexAttribute() {
    $dataset = [];
    foreach($this->projectQuotationDetails as $detail) {
      $dataset[$detail->detail_number] = $detail;
    }
    return $dataset;
  }

  public function projectDetail() {
    return $this->belongsTo('App\ProjectDetail');
  }

  public function projectQuotationDetails() {
    return $this->hasMany('App\ProjectQuotationDetail');
  }

  public function confirmedProjectDetail() {
    return $this->hasOne('App\ProjectDetail', 'confirmed_quotation_id')->withDefault();
  }

}

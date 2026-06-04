<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectBill extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'project_bills';

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
      'deleted_at',
      'created_at',
      'updated_at',
    ];

    protected $appends = [
      'full_bill_number',
      'total',
      'max_detail_number',
      'bill_details_with_index'
    ];

    // 独自定義プロパティ
    public function getFullBillNumberAttribute()
    {
      return $this->projectDetail->full_id.'-01';
    }

    public function getTotalAttribute()
    {
      if (!isset($this->billing_price)) return null;
      return $this->billing_price + $this->tax;
    }

    public function getMaxDetailNumberAttribute()
    {
      if (count($this->projectBillDetails)==0) return 12;
      $lastDetail = $this->projectBillDetails()->orderBy('detail_number', 'desc')->first();
      $maxDetailNumber = $lastDetail->detail_number > 12 ? $lastDetail->detail_number : 12;
      return $maxDetailNumber;
    }

    public function getBillDetailsWithIndexAttribute() {
      $dataset = [];
      foreach($this->projectBillDetails as $detail) {
        $dataset[$detail->detail_number] = $detail;
      }
      return $dataset;
    }

    public function projectDetail() {
      return $this->belongsTo('App\ProjectDetail');
    }

    public function projectBillDetails() {
      return $this->hasMany('App\ProjectBillDetail');
    }

    public function projectTotalBill() {
      return $this->belongsTo('App\ProjectTotalBill')->withDefault();
    }
}

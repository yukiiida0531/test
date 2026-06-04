<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTotalBill extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'project_total_bills';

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
      'total',
      'max_detail_number',
      'bill_details_with_index',
      'group_company',
      'company',
      'order_numbers',
      'representatives',
      'bill_numbers',
    ];

    private $groupCompany;
    private $company;
    private $orderNumbers;

    // 独自定義プロパティ
    public function getTotalAttribute()
    {
      return $this->billing_price + $this->tax;
    }

    public function getMaxDetailNumberAttribute()
    {
      if (!isset($this->projectTotalBillDetails)) return 12;
      $lastDetail = $this->projectTotalBillDetails()->orderBy('detail_number', 'desc')->first();
      $maxDetailNumber = $lastDetail->detail_number > 12 ? $lastDetail->detail_number : 12;
      return $maxDetailNumber;
    }

    public function getBillDetailsWithIndexAttribute() {
      $dataset = [];
      foreach($this->projectTotalBillDetails as $detail) {
        $dataset[$detail->detail_number] = $detail;
      }
      return $dataset;
    }

    public function getGroupCompanyAttribute()
    {
      if (isset($this->groupCompany)) return $this->groupCompany;
      if (!isset($this->projectBills)) return null;
      $this->groupCompany = $this->projectBills[0]->projectDetail->project->groupCompany;
      return $this->groupCompany;
    }

    public function getCompanyAttribute()
    {
      if (isset($this->company)) return $this->company;
      if (!isset($this->projectBills)) return null;
      $this->company = $this->projectBills[0]->projectDetail->project->company;
      return $this->company;
    }

    public function getOrderNumbersAttribute()
    {
      if (isset($this->orderNumbers)) return $this->orderNumbers;
      if (!isset($this->projectBills)) return null;
      $orderNumbers = "";
      foreach($this->projectBills as $bill) {
        $orderNumber = $bill->projectDetail->order_number;
        if (isset($orderNumber)) {
          $orderNumbers.= $orderNumber . ', ';
        }
      }
      $this->orderNumbers = rtrim($orderNumbers, ', ');
      return $this->orderNumbers;
    }

    public function getRepresentativesAttribute()
    {
      $representatives = [];
      foreach($this->projectBills as $bill) {
        $nickname = $bill->projectDetail->representative->nickname;
        if (!in_array($nickname, $representatives)) {
          $representatives[] = $nickname;
        }
      }
      return implode(',', $representatives);
    }

    public function getBillNumbersAttribute()
    {
      $billNumbers = [];
      foreach($this->projectBills as $bill) {
        $billNumbers[] = $bill->full_bill_number;
      }
      return implode(',', $billNumbers);
    }

    public function projectTotalBillDetails() {
      return $this->hasMany('App\ProjectTotalBillDetail');
    }

    public function projectBills() {
      return $this->hasMany('App\ProjectBill');
    }
}

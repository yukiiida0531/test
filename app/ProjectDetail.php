<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ProjectDetail extends Model
{
  use SoftDeletes;

  // テーブル名
  protected $table = 'project_details';

  // protected $appends = ['full_id', 'latest_quotation', 'handling_fee'];
  protected $appends = ['full_id', 'latest_quotation', 'not_deposited'];

  // 独自定義プロパティ
  public function getFullIdAttribute()
  {
    return $this->project_id.'-'.sprintf('%02d', $this->detail_number);
  }

  public function getLatestQuotationAttribute() {
    return $this->hasMany('App\ProjectQuotation')
      ->orderBy('quotation_number', 'desc')
      ->first();
  }

//  public function getHandlingFeeAttribute() {
//    if (!$this->projectBill->exists || !isset($this->deposit_price)) return null;
//    return $this->projectBill->total - $this->deposit_price;
//  }

 public function getNotDepositedAttribute() {
   if (!$this->projectBill->exists || !isset($this->deposit_price) || !isset($this->handling_fee)) return null;
   return $this->projectBill->total - $this->deposit_price - $this->handling_fee;
 }

  public function project() {
    return $this->belongsTo('App\Project')->withDefault();
  }

  public function projectTasks() {
    return $this->hasMany('App\ProjectTask');
  }

  public function projectSuppliers() {
    return $this->hasMany('App\ProjectSupplier');
  }

  public function projectQuotations() {
    return $this->hasMany('App\ProjectQuotation');
  }

  public function projectBill() {
    return $this->hasOne('App\ProjectBill')->withDefault();
  }

  public function representative() {
    return $this->belongsTo('App\User', 'representative_id')->withTrashed()->withDefault();
  }

  public function billingpic() {
    return $this->belongsTo('App\User', 'billing_pic')->withTrashed()->withDefault();
  }

  /**
   * 部署マスタ  2021-04 add
   */
  public function dept() {
    return $this->belongsTo('App\Dept')->withTrashed()->withDefault();
  }

  public function travelRequests() {
    return $this->hasMany('App\TravelWebreq');
  }

  public function confirmedQuotation() {
    return $this->belongsTo('App\ProjectQuotation', 'confirmed_quotation_id')->withDefault();
  }

  public function approvals() {
    return $this->hasMany('App\Approval');
  }
  
  // メソッド

  public function getCost() {
    $cost = 0;
    foreach($this->projectTasks as $task) {
      $cost += $task->cost * $task->quoted_man_days_cost;
    }
    foreach($this->projectSuppliers as $supplier) {
      $cost += $supplier->order_price;
    }
    return $cost;
  }

  public function getTaskCost() {
    $cost = 0;
    foreach($this->projectTasks as $task) {
      $cost += round($task->cost * $task->getTotalWorkingTime()/60/8);
    }
    return $cost;
  }

  public function getWorkingHourByMonth($year, $month, $userId) {
    $hour = 0;
    $tasks = $this->hasMany('App\ProjectTask')->where('user_id', $userId)->get();
    foreach($tasks as $task) {
      $hour += $task->getWorkingHourByMonth($year, $month);
    }

    return $hour;
  }

  public function getSupplierCost() {
    $cost = 0;
    foreach($this->projectSuppliers as $supplier) {
      $cost += $supplier->order_price;
    }
    return $cost;
  }

  public function getSupplierCostByMonth($year, $month) {
    $cost = 0;
    $suppliers = $this->hasMany('App\ProjectSupplier')->whereYear('payment_date', '=', $year)->whereMonth('payment_date', '=', $month)->get();
    foreach($suppliers as $supplier) {
      $cost += $supplier->order_price;
    }
    return $cost;
  }

  public function getPics()
  {
    $pics = [];
    foreach($this->projectTasks as $task) {
      $nickname = $task->user->nickname;
      if (!in_array($nickname, $pics)) {
        $pics[] = $nickname;
      }
    }
    return implode(',', $pics);
  }

  public function getPicIds()
  {
    $pics = [];
    foreach($this->projectTasks as $task) {
      if (!in_array($task->user_id, $pics)) {
        $user = $task->user;
        $pics[$task->user_id] = ['name' => $user->name, 'cost_rank' => $user->cost_rank];
      }
    }
    return $pics;
  }
  // 2021-06 add 
  public function getSupplierIds()
  {
    $suppliers = [];
    foreach($this->projectSuppliers as $supplier) {
      if (!in_array($supplier->company_id, $suppliers)) {
        $company = $supplier->company;
        $suppliers[$supplier->company_id] = ['name' => $company->name,'abbreviation' => $company->abbreviation];
      }
    }
    return $suppliers;
  }
  // 2021-06 add 
  public function getEachSupplierCost($companyId) {
    $cost = 0;
    $suppliers = $this->hasMany('App\ProjectSupplier')
      ->where('company_id', $companyId)
      ->get();
    foreach($suppliers as $supplier) {
      $cost += $supplier->order_price;
    }
    return $cost;
  }
  // 2021-06 add 
  public function getEachSupplierCostByMonth($year, $month, $companyId) {
    $cost = 0;
    $suppliers = $this->hasMany('App\ProjectSupplier')
      ->where('company_id', $companyId)
      ->whereYear('payment_date', '=', $year)
      ->whereMonth('payment_date', '=', $month)
      ->get();
    foreach($suppliers as $supplier) {
      $cost += $supplier->order_price;
    }
    return $cost;
  }
  // 2021-06 add 
  public function getProjectDetail($id) {
      return $this::find($id);
  }

  public function getParentBillingNumber() {
    $detail = $this;
    while(isset($detail->parent_id)) {
      $detail = $this->getProjectDetail($detail->parent_id);
    }
    $parentBillingNumber = $detail->billing_number;
    return $parentBillingNumber;
  }
}

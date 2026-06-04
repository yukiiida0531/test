<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Project extends Model
{
  use SoftDeletes;

  public $incrementing = false;
  protected $keyType = 'string';

  protected $appends = ['max_detail_number'];

  public function getMaxDetailNumberAttribute()
  {
    $lastDetail = $this->hasMany('App\ProjectDetail')->withTrashed()->orderBy('detail_number', 'desc')->first();
    return $lastDetail->detail_number;
  }

  public function company() {
    return $this->belongsTo('App\Company')->withDefault();
  }

  public function projectSuppliers() {
    return $this->hasManyThrough('App\ProjectSupplier','App\ProjectDetail','project_id','project_detail_id','id','id');
  }
  public function projectDetails() {
    return $this->hasMany('App\ProjectDetail')->orderBy('detail_number');
  }


  public function salesDomain() {
    return $this->belongsTo('App\SalesDomain');
  }

  public function salesDivision() {
    return $this->belongsTo('App\SalesDivision');
  }

  public function groupCompany() {
    return $this->belongsTo('App\GroupCompany');
  }

  public function segment() {
    return $this->belongsTo('App\Segment');
  }

  // メソッド

  public function getTotalQuotedPrice() {
    $total = 0;
    foreach($this->projectDetails as $detail) {
      if (isset($detail->confirmedQuotation->quoted_price)) {
        $total += $detail->confirmedQuotation->quoted_price;
      }
    }

    return $total;
  }

  public function getTotalSupplierCost() {
    $total = 0;
    foreach($this->projectDetails as $detail) {
      $total += $detail->getSupplierCost();
    }

    return $total;
  }

  public function getSupplierCost($year, $month, $progress) {
    $total = 0;
    $details = $this->hasMany('App\ProjectDetail')->whereHas('projectSuppliers', function($q) use($year, $month, $progress) {
      $q->where('progress', $progress)->whereYear('payment_date', '=', $year)->whereMonth('payment_date', '=', $month);
    })->get();
    foreach($details as $detail) {
      $total += $detail->getSupplierCostByMonth($year, $month);
    }

    return $total;
  }

  public function getBillingPrice($year, $month, $progress) {
    $total = 0;
    $details = $this->hasMany('App\ProjectDetail')->where('progress', $progress)->whereYear('billing_date', '=', $year)->whereMonth('billing_date', '=', $month)->get();
    foreach($details as $detail) {
      if (isset($detail->projectBill->billing_price)) {
        $total += $detail->projectBill->billing_price;
      }
    }

    return $total;
  }

  public function getWorkingHour($year, $month, $userId) {
    $total = 0;
    foreach($this->projectDetails as $detail) {
      $total += $detail->getWorkingHourByMonth($year, $month, $userId);
    }

    return $total;
  }

  public function getPic() {
    $pics = [];
    foreach($this->projectDetails as $detail) {
      $detailPics = $detail->getPicIds();
      foreach(array_keys($detailPics) as $id) {
        if (!isset($pics[$id])) {
          $pics[$id] = $detailPics[$id];
        }
      }
    }
    ksort($pics);
    return $pics;
  }
  public function getSupplier() {
    $suppliers = [];
    foreach($this->projectDetails as $detail) {
      $detailSuppliers = $detail->getSupplierIds();
      foreach(array_keys($detailSuppliers) as $id) {
        if (!isset($suppliers[$id])) {
          $suppliers[$id] = $detailSuppliers[$id];
        }
      }
    }
    ksort($suppliers);
    Log::debug('getSupplier', [$suppliers]);
    return $suppliers;
  }

  public function getEachTotalSupplierCost($companyId) {
    $total = 0;
    foreach($this->projectDetails as $detail) {
      $total += $detail->getEachSupplierCost($companyId);
    }

    return $total;
  }


  public function getEachSupplierCost($year, $month, $progress, $companyId) {
    $total = 0;
    $details = $this->hasMany('App\ProjectDetail')->whereHas('projectSuppliers', function($q) use($year, $month, $progress, $companyId) {
      $q->where('progress', $progress)
        ->where('company_id', $companyId)
        ->whereYear('payment_date', '=', $year)
        ->whereMonth('payment_date', '=', $month);
    })->get();
    foreach($details as $detail) {
      $total += $detail->getEachSupplierCostByMonth($year, $month, $companyId);
    }

    return $total;
  }



}

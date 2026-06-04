<?php

namespace App\Services;

use Carbon\Carbon;
use App\Tax;

class TaxService
{
  public function getTaxes() {
    $taxes = Tax::orderBy('start_date', 'desc')
      ->get();
    return $taxes;
  }

  public function getTaxRate($date) {
    $tax = Tax::whereDate('start_date', '<=', $date)
      ->orderBy('start_date', 'desc')
      ->first();
    return $tax->rate;
  }

  public function getCurrentTax($date) {
    $currentTax = Tax::whereDate('start_date', '<=', $date)
    ->whereNull('deleted_at')
    ->orderBy('start_date', 'desc')
      ->first();
    return $currentTax;
  }

  public function getNextTax($date) {
    $nextTax = Tax::whereDate('start_date', '>', $date)
      ->whereNull('deleted_at')
      ->orderBy('start_date', 'asc')
      ->first();
    return $nextTax;
  }
}

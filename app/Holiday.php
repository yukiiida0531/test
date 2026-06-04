<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Holiday extends Model
{
  protected $appends = ['month', 'day'];

  // 独自定義プロパティ
  public function getMonthAttribute()
  {
    $date = new Carbon($this->date);
    return $date->month;
  }

  public function getDayAttribute()
  {
    $date = new Carbon($this->date);
    return $date->day;
  }

}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BaseTime extends Model
{
  // テーブル名
  protected $table = 'base_times';

  // リレーション

  public function user() {
    return $this->belongsTo('App\User')->withTrashed();
  }

  protected $appends = [
    'start_time_min',
    'end_time_min',
    'am_end_time_min',
    'pm_start_time_min',
    'break_start_time1_min',
    'break_end_time1_min',
    'break_start_time2_min',
    'break_end_time2_min',
    'break_start_time3_min',
    'break_end_time3_min',
    'break_start_time4_min',
    'break_end_time4_min',
    'break_start_time5_min',
    'break_end_time5_min',
    'break_start_time6_min',
    'break_end_time6_min',
  ];

  // 独自定義プロパティ
  public function getStartTimeMinAttribute()
  {
    if (strpos($this->start_time, ':') === false)
      return 0;

    $data = explode(':', $this->start_time);
    return $data[0] * 60 + $data[1];
  }

  public function getEndTimeMinAttribute()
  {
    if (strpos($this->end_time, ':') === false)
      return 0;

    $data = explode(':', $this->end_time);
    return $data[0] * 60 + $data[1];
  }

  public function getAmEndTimeMinAttribute()
  {
    if (strpos($this->am_end_time, ':') === false)
      return 0;

    $data = explode(':', $this->am_end_time);
    return $data[0] * 60 + $data[1];
  }

  public function getPmStartTimeMinAttribute()
  {
    if (strpos($this->pm_start_time, ':') === false)
      return 0;

    $data = explode(':', $this->pm_start_time);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakStartTime1MinAttribute()
  {
    if (strpos($this->break_start_time1, ':') === false)
      return 0;

    $data = explode(':', $this->break_start_time1);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakEndTime1MinAttribute()
  {
    if (strpos($this->break_end_time1, ':') === false)
      return 0;

    $data = explode(':', $this->break_end_time1);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakStartTime2MinAttribute()
  {
    if (strpos($this->break_start_time2, ':') === false)
      return 0;

    $data = explode(':', $this->break_start_time2);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakEndTime2MinAttribute()
  {
    if (strpos($this->break_end_time2, ':') === false)
      return 0;

    $data = explode(':', $this->break_end_time2);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakStartTime3MinAttribute()
  {
    if (strpos($this->break_start_time3, ':') === false)
      return 0;

    $data = explode(':', $this->break_start_time3);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakEndTime3MinAttribute()
  {
    if (strpos($this->break_end_time3, ':') === false)
      return 0;

    $data = explode(':', $this->break_end_time3);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakStartTime4MinAttribute()
  {
    if (strpos($this->break_start_time4, ':') === false)
      return 0;

    $data = explode(':', $this->break_start_time4);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakEndTime4MinAttribute()
  {
    if (strpos($this->break_end_time4, ':') === false)
      return 0;

    $data = explode(':', $this->break_end_time4);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakStartTime5MinAttribute()
  {
    if (strpos($this->break_start_time5, ':') === false)
      return 0;

    $data = explode(':', $this->break_start_time5);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakEndTime5MinAttribute()
  {
    if (strpos($this->break_end_time5, ':') === false)
      return 0;

    $data = explode(':', $this->break_end_time5);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakStartTime6MinAttribute()
  {
    if (strpos($this->break_start_time6, ':') === false)
      return 0;

    $data = explode(':', $this->break_start_time6);
    return $data[0] * 60 + $data[1];
  }

  public function getBreakEndTime6MinAttribute()
  {
    if (strpos($this->break_end_time6, ':') === false)
      return 0;

    $data = explode(':', $this->break_end_time6);
    return $data[0] * 60 + $data[1];
  }

}

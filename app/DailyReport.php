<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DailyReport extends Model
{
  // テーブル名
  protected $table = 'daily_reports';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
      'monthly_report_id', 'day',
  ];

  protected $appends = [
    'working_time',
    'break_time',
    'tardy_time',
    'leave_early_time',
    'leave_time',
    'over_time',
    'late_night_over_time',
    'tardy_and_others_time',
    'start_time_min',
    'end_time_min',
    'out_time_min',
    'in_time_min',
    'base_start_time_min',
    'base_end_time_min',
    'base_am_end_time_min',
    'base_pm_start_time_min',
    'base_break_start_time1_min',
    'base_break_end_time1_min',
    'base_break_start_time2_min',
    'base_break_end_time2_min',
    'base_break_start_time3_min',
    'base_break_end_time3_min',
    'base_break_start_time4_min',
    'base_break_end_time4_min',
    'base_break_start_time5_min',
    'base_break_end_time5_min',
    'base_break_start_time6_min',
    'base_break_end_time6_min',
  ];

  public function monthlyReport() {
    return $this->belongsTo('App\MonthlyReport');
  }

  // 独自定義プロパティ
  public function getWorkingTimeAttribute() {
    return $this->m2h($this->working_minutes);
  }

  public function getBreakTimeAttribute() {
    return $this->m2h($this->break_minutes);
  }

  public function getTardyTimeAttribute() {
    return $this->m2h($this->tardy_minutes);
  }

  public function getLeaveEarlyTimeAttribute() {
    return $this->m2h($this->leave_early_minutes);
  }

  public function getLeaveTimeAttribute() {
    return $this->m2h($this->leave_minutes);
  }

  public function getOverTimeAttribute() {
    return $this->m2h($this->over_minutes);
  }

  public function getLateNightOverTimeAttribute() {
    return $this->m2h($this->late_night_over_minutes);
  }

  public function getTardyAndOthersTimeAttribute() {
    $minutes = $this->tardy_minutes + $this->leave_early_minutes + $this->leave_minutes;
    return $this->m2h($minutes);
  }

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

  public function getOutTimeMinAttribute()
  {
    if (strpos($this->out_time, ':') === false)
      return 0;

    $data = explode(':', $this->out_time);
    return $data[0] * 60 + $data[1];
  }

  public function getInTimeMinAttribute()
  {
    if (strpos($this->in_time, ':') === false)
      return 0;

    $data = explode(':', $this->in_time);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseStartTimeMinAttribute()
  {
    if (strpos($this->base_start_time, ':') === false)
      return 0;

    $data = explode(':', $this->base_start_time);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseEndTimeMinAttribute()
  {
    if (strpos($this->base_end_time, ':') === false)
      return 0;

    $data = explode(':', $this->base_end_time);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseAmEndTimeMinAttribute()
  {
    if (strpos($this->base_am_end_time, ':') === false)
      return 0;

    $data = explode(':', $this->base_am_end_time);
    return $data[0] * 60 + $data[1];
  }

  public function getBasePmStartTimeMinAttribute()
  {
    if (strpos($this->base_pm_start_time, ':') === false)
      return 0;

    $data = explode(':', $this->base_pm_start_time);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakStartTime1MinAttribute()
  {
    if (strpos($this->base_break_start_time1, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_start_time1);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakEndTime1MinAttribute()
  {
    if (strpos($this->base_break_end_time1, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_end_time1);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakStartTime2MinAttribute()
  {
    if (strpos($this->base_break_start_time2, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_start_time2);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakEndTime2MinAttribute()
  {
    if (strpos($this->base_break_end_time2, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_end_time2);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakStartTime3MinAttribute()
  {
    if (strpos($this->base_break_start_time3, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_start_time3);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakEndTime3MinAttribute()
  {
    if (strpos($this->base_break_end_time3, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_end_time3);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakStartTime4MinAttribute()
  {
    if (strpos($this->base_break_start_time4, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_start_time4);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakEndTime4MinAttribute()
  {
    if (strpos($this->base_break_end_time4, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_end_time4);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakStartTime5MinAttribute()
  {
    if (strpos($this->base_break_start_time5, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_start_time5);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakEndTime5MinAttribute()
  {
    if (strpos($this->base_break_end_time5, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_end_time5);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakStartTime6MinAttribute()
  {
    if (strpos($this->base_break_start_time6, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_start_time6);
    return $data[0] * 60 + $data[1];
  }

  public function getBaseBreakEndTime6MinAttribute()
  {
    if (strpos($this->base_break_end_time6, ':') === false)
      return 0;

    $data = explode(':', $this->base_break_end_time6);
    return $data[0] * 60 + $data[1];
  }

  private function m2h($minutes) {
    if (!isset($minutes) || $minutes == 0) return null;
    $hours = floor($minutes / 60);
    $minutes = floor($minutes % 60);
    return sprintf("%02d:%02d", $hours, $minutes);
  }

}

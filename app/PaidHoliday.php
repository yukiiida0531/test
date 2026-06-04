<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class PaidHoliday extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'paid_holidays';

    protected $dates = ['deleted_at'];

    protected $appends = ['attendance_rate'];

  // 独自定義プロパティ
  // 出勤率
  public function getAttendanceRateAttribute()
  {
    $attendanceRate = 0;
    if (isset($this->total_working_days)&&isset($this->attendance_days)&&$this->attendance_days>0) {
        $attendanceRate = round($this->attendance_days / $this->total_working_days * 100,2) ;
    }
    return $attendanceRate;
  }

    protected $hidden = [
      'created_at',
      'updated_at',
      'deleted_at',
    ];

    public function user() {
      return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }
}

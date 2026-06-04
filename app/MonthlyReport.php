<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Yasumi\Yasumi;
use App\Holiday;

class MonthlyReport extends Model
{
  // テーブル名
  protected $table = 'monthly_reports';

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
      'user_id', 'year', 'month',
  ];

  protected $appends = [
    'last_input_day', 
    'employee_code',
    'total_working_minutes',
    'total_late_night_over_minutes',
    'weekday_working_days',
    'halfday_working_days',
    'total_holiday_working_minutes',
    'total_holiday_working_count',
    'total_toil_holiday_minutes',
    'total_sunday_working_count',
    'total_sunday_working_minutes',
    'total_company_holiday_working_count',
    'total_company_holiday_working_minutes'
    
    // 'total_sunday_working_minutes'
  ];

  // 独自定義プロパティ
  public function getLastInputDayAttribute()
  {
    $dailyReport = $this->hasMany('App\DailyReport')
      ->where(function($q) {
        $q->whereNotNull('start_time')
          ->orWhereNotNull('paid_holiday_class')
          ->orWhereNotNull('toil_holiday_class')
          ->orWhereNotNull('special_holiday_class')
          ->orWhereNotNull('condolence_holiday_class')
          ->orWhereNotNull('absence_holiday_class');
      })->orderBy('day', 'desc')
      ->first();

    if (!isset($dailyReport)) {
      return null;
    }

    return $dailyReport->day;
  }

  public function getEmployeeCodeAttribute() {
    return $this->user->employee_code;
  }

  // メソッド

  public function getLastApprovalUser() {
    if (isset($this->approval1_user_id)) {
      return '[承認] '.$this->approval1User->nickname;
    } else if (isset($this->approval2_user_id)) {
      return '[経営企画] '.$this->approval2User->nickname;
    } else if (isset($this->approval3_user_id)) {
      return '[経営企画] '.$this->approval3User->nickname;
    } else if (isset($this->approval6_user_id)) {
      return '[管理] '.$this->approval6User->nickname;
    } else if (isset($this->approval4_user_id)) {
      return '[部長] '.$this->approval4User->nickname;
    } else if (isset($this->approval5_user_id)) {
      return '[上司] '.$this->approval5User->nickname;
    } else {
      return 'ー';
    }
  }

  // 労働時間合計
  public function getTotalWorkingMinutesAttribute() {
    $totalWorkingMinutes = $this->hasMany('App\DailyReport')->sum('working_minutes');
    return $totalWorkingMinutes;
  }
  
  // 深夜残業時間合計
  public function getTotalLateNightOverMinutesAttribute() {
    $totalLateNightOverMinutes = $this->hasMany('App\DailyReport')->sum('late_night_over_minutes');
    return $totalLateNightOverMinutes;
  }

  // 休日労働時間合計
  public function getTotalHolidayWorkingMinutesAttribute()
  {
    $holidays = Yasumi::create('Japan', $this->year, 'ja_JP');
    $totalHolidayWorkingMinutes = 0;

    foreach ($this->dailyReports as $dailyReport) {
      $targetDate =  Carbon::createFromDate($this->year, $this->month, $dailyReport->day);
      if (!$targetDate->IsWeekDay() || $holidays->isHoliday($targetDate) || Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->exists()) {
        $totalHolidayWorkingMinutes += $dailyReport->working_minutes;
      }
    }

    return $totalHolidayWorkingMinutes;
    }

  // 休日出勤回数（土日祝会社休業日）
  public function getTotalHolidayWorkingCountAttribute()
  {
    $holidays = Yasumi::create('Japan', $this->year, 'ja_JP');
    $totalHolidayWorkingCount = 0;

    foreach ($this->dailyReports as $dailyReport) {
      $targetDate =  Carbon::createFromDate($this->year, $this->month, $dailyReport->day);
      if (!$targetDate->IsWeekDay() || $holidays->isHoliday($targetDate) || Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->exists()) {
        if ($dailyReport->working_minutes>0 ) {
          $totalHolidayWorkingCount++;
        }
      }
    }

    return $totalHolidayWorkingMinutes;
    }

  // 平日労働日数
  public function getWeekdayWorkingDaysAttribute() {
    $weekdayWorkingDays = 0;
    $holidays = Yasumi::create('Japan', $this->year, 'ja_JP');

    foreach ($this->dailyReports as $dailyReport) {
      $targetDate =  Carbon::createFromDate($this->year, $this->month, $dailyReport->day);
      if ($targetDate->IsWeekDay() && !$holidays->isHoliday($targetDate) && Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->doesntExist()) {
        if ($dailyReport->working_minutes>0 ) {
          $weekdayWorkingDays++;
        }
      }
    }
    return $weekdayWorkingDays;
  }

  // 半休労働日数
  public function getHalfdayWorkingDaysAttribute() {
    $halfdayWorkingDays = 0;

    // 半休のみを取った日数
    $halfdayWorkingDays = $this->hasMany('App\DailyReport')
      ->where(function($q) {
        $q->where(function($q) {
          $q->where('paid_holiday_class', 2)
            ->whereNull('toil_holiday_class');
        })->orWhere(function($q) {
          $q->where('paid_holiday_class', 3)
            ->whereNull('toil_holiday_class');
        })->orWhere(function($q) {
          $q->whereNull('paid_holiday_class')
            ->where('toil_holiday_class', 2);
        })->orWhere(function($q) {
          $q->whereNull('paid_holiday_class')
            ->where('toil_holiday_class', 3);
        });
      })->count();

    return $halfdayWorkingDays;
  }
  
  // 日曜（法定休日）出勤時間合計
  public function getTotalSundayWorkingMinutesAttribute()
  {
    $totalSundayWorkingMinutes = 0;

    foreach ($this->dailyReports as $dailyReport) {
      $targetDate =  Carbon::createFromDate($this->year, $this->month, $dailyReport->day);
      if ($targetDate->isSunday()) {
        $totalSundayWorkingMinutes += $dailyReport->working_minutes;
      }
    }
    
    return $totalSundayWorkingMinutes;
  }

  // 日曜（法定休日）出勤回数
  public function getTotalSundayWorkingCountAttribute()
  {
    $totalSundayWorkingCount = 0;

    foreach ($this->dailyReports as $dailyReport) {
      $targetDate =  Carbon::createFromDate($this->year, $this->month, $dailyReport->day);
      if ($targetDate->isSunday()&&$dailyReport->working_minutes>0) {
        $totalSundayWorkingCount++;
      }
    }
    
    return $totalSundayWorkingCount;
    }

  // 会社休業日出勤時間合計
  public function getTotalCompanyHolidayWorkingMinutesAttribute()
  {
    $totalCompanyHolidayWorkingMinutes = 0;

    foreach ($this->dailyReports as $dailyReport) {
      $targetDate =  Carbon::createFromDate($this->year, $this->month, $dailyReport->day);
      if ($targetDate->IsWeekDay() && Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->doesntExist()) {
        $totalCompanyHolidayWorkingMinutes += $dailyReport->working_minutes;
      }
    }
    
    return $totalCompanyHolidayWorkingMinutes;
  }

  // 会社休業日出勤回数
  public function getTotalCompanyHolidayWorkingCountAttribute()
  {
    $totalCompanyHolidayWorkingCount = 0;

    foreach ($this->dailyReports as $dailyReport) {
      $targetDate =  Carbon::createFromDate($this->year, $this->month, $dailyReport->day);
      if ($targetDate->IsWeekDay() && Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->doesntExist()) {
        if ($dailyReport->working_minutes>0) {
        $totalCompanyHolidayWorkingCount++;
        }
      }
    }
    
    return $totalCompanyHolidayWorkingCount;
  }

    // 振替時間合計
  public function getTotalToilHolidayMinutesAttribute()
  {
    $totalToilHolidayMinutes = 0;

    foreach ($this->dailyReports as $dailyReport) {

      if (!is_null($dailyReport->toil_holiday_class)) {
        // 1 private function getBaseBreakTimeMins($dailyReport) {
        $breakTimes = [];
        for($i=1; $i<=6; $i++) {
          $breakTime = [
            'start' => $dailyReport['base_break_start_time'.$i.'_min'],
            'end' => $dailyReport['base_break_end_time'.$i.'_min'],
          ];
          $breakTimes[] = $breakTime;
        }
        $breakTimeMins = $breakTimes;

        // 2 private function calcBreakTimeMin($startMin, $endMin, $breakTimeMins) {
        $result = 0;
        foreach($breakTimeMins as $breakTimeMin) {
          if ($dailyReport->base_start_time_min <= $breakTimeMin['end'] && $breakTimeMin['start'] <= $dailyReport->base_am_end_time_min) {
            $overlapMin = 0;
            // 期間に重なりがあるか判定
            if ($breakTimeMin['start'] <= $dailyReport->base_am_end_time_min && $dailyReport->base_start_time_min <= $breakTimeMin['end']) {
              // 開始時間1と開始時間2で、遅い時間の方を休憩時間算出の起点に設定
              $tempStartMin = ($dailyReport->base_start_time_min > $breakTimeMin['start']) ? $dailyReport->base_start_time_min : $breakTimeMin['start'];
              // 終了時間1と終了時間2で、早い時間の方を休憩時間算出の終点に設定
              $tempEndMin = ($dailyReport->base_am_end_time_min < $breakTimeMin['end']) ? $dailyReport->base_am_end_time_min : $breakTimeMin['end'];
              // 休憩時間を算出
              $overlapMin = $tempEndMin - $tempStartMin;
            }
            $result += $overlapMin;      
          }
        }
        $halfAmBreakMin = $result;

  
        $result = 0;
        foreach($breakTimeMins as $breakTimeMin) {
          if ($dailyReport->base_pm_start_time_min <= $breakTimeMin['end'] && $breakTimeMin['start'] <= $dailyReport->base_end_time_min) {
            $overlapMin = 0;
            // 期間に重なりがあるか判定$halfPmBreakMin
            if ($breakTimeMin['start'] <= $dailyReport->base_end_time_min && $dailyReport->base_pm_start_time_min <= $breakTimeMin['end']) {
              // 開始時間1と開始時間2で、遅い時間の方を休憩時間算出の起点に設定
              $tempStartMin = ($dailyReport->base_pm_start_time_min > $breakTimeMin['start']) ? $dailyReport->base_pm_start_time_min : $breakTimeMin['start'];
              // 終了時間1と終了時間2で、早い時間の方を休憩時間算出の終点に設定
              $tempEndMin = ($dailyReport->base_end_time_min < $breakTimeMin['end']) ? $dailyReport->base_end_time_min : $breakTimeMin['end'];
              // 休憩時間を算出
              $overlapMin = $tempEndMin - $tempStartMin;
            }
            $result += $overlapMin;      
          }
        }
        $halfPmBreakMin = $result;

        $halfHolidayAmMin = $dailyReport->base_am_end_time_min - $dailyReport->base_start_time_min - $halfAmBreakMin;
        $halfHolidayPmMin = $dailyReport->base_end_time_min - $dailyReport->base_pm_start_time_min - $halfPmBreakMin;

        if ($dailyReport->toil_holiday_class == 1) {
          $totalToilHolidayMinutes = $halfHolidayAmMin + $halfHolidayPmMin;
        }
        else if ($dailyReport->toil_holiday_class == 2) {
          $totalToilHolidayMinutes = $halfHolidayAmMin;
        }
        else if ($dailyReport->toil_holiday_class == 3) {
          $totalToilHolidayMinutes = $halfHolidayPmMin;
        }
      }
    }
    
    return $totalToilHolidayMinutes;
  }
  // リレーション

  public function user() {
    return $this->belongsTo('App\User')->withTrashed()->withDefault();
  }

  public function dailyReports() {
    return $this->hasMany('App\DailyReport');
  }

  public function approval1User() {
    return $this->belongsTo('App\User', 'approval1_user_id')->withTrashed()->withDefault();
  }

  public function approval2User() {
    return $this->belongsTo('App\User', 'approval2_user_id')->withTrashed()->withDefault();
  }

  public function approval3User() {
    return $this->belongsTo('App\User', 'approval3_user_id')->withTrashed()->withDefault();
  }

  public function approval4User() {
    return $this->belongsTo('App\User', 'approval4_user_id')->withTrashed()->withDefault();
  }

  public function approval5User() {
    return $this->belongsTo('App\User', 'approval5_user_id')->withTrashed()->withDefault();
  }
  
  public function approval6User() {
    return $this->belongsTo('App\User', 'approval6_user_id')->withTrashed()->withDefault();
  }

}

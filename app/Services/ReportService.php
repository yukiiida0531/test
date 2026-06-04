<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Border;

use PhpOffice\PhpSpreadsheet\Style;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\ConditionalOperator;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;
use Yasumi\Yasumi;
use App\Mail\Report\DailyReportChecked;
use App\Mail\Report\OvertimeChecked;
use App\BaseTime;
use App\MonthlyReport;
use App\DailyReport;
use App\ProjectWorkingTime;
use App\ProjectDetail;
use App\Holiday;
use App\Dept;
use App\User;
use UserService;

class ReportService
{
  private $holidaysDataset = [];

  /**
   * 指定日間の基準時間を取得
   * @param  [type] $userId   [description]
   * @param  [type] $year     [description]
   * @param  [type] $month    [description]
   * @param  [type] $firstDay [description]
   * @param  [type] $lastDay  [description]
   * @return [type]           [description]
   */
  public function getDailyBaseTimes($userId, $year, $month, $firstDay, $lastDay) {
    $firstDate = Carbon::createFromDate($year, $month, $firstDay);
    $lastDate = Carbon::createFromDate($year, $month, $lastDay);
    $baseTimes = BaseTime::where('user_id', $userId)
      ->whereDate('started_date', '<=', $lastDate)
      ->whereDate('ended_date', '>=', $firstDate)
      ->orderBy('started_date', 'desc')
      ->get();

    $dailyBaseTimes = [];
    for($i=$firstDay; $i<=$lastDay; $i++) {
      $date = Carbon::createFromDate($year, $month, $i)->setTime(0,0,0);
      foreach($baseTimes as $baseTime) {
        $baseTimeEndDate = (new Carbon($baseTime->ended_date))->addDay(1);
        if ($date->gte($baseTime->started_date) && $date->lt($baseTimeEndDate)) {
          $dailyBaseTimes[$i] = $baseTime;
        }
      }
    }
    return $dailyBaseTimes;
  }

  /**
   * 勤務報告書検索
   * @param  [type]  $data     [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function searchReports($data, $pageSize=0) {

    $model = MonthlyReport::where('year', $data['year'])
      ->where('month', $data['month']);
    if(isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data) {
        $q->where('dept_id', intVal($data['dept']));
      });
    }
    if(isset($data['employee'])) $model = $model->where('user_id', $data['employee']);

    if(isset($data['approval'])) {
      $user = Auth::user();
      $model = $model->whereIn('user_id', $user->getAllSubordinateIds());
      $key = 'approval'.$user->approval_rank.'_user_id';
      if ($data['approval'] == '1') {
        $model = $model->where($key, $user->id);
      } else {
        $model = $model->whereNull($key);
      }
    }

    // if(isset($data['approval_keiei'])) {
    //   $user = Auth::user();
    //   if (in_array($user->approval_rank,[2,3,6])) {
    //     $key = 'approval'.$user->approval_rank.'_user_id';
    //     if ($data['approval_keiei'] == '1') {
    //       $model = $model->where($key, $user->id);
    //     } else {
    //       $model = $model->whereNull($key);
    //     }    
    //   }
    // }

    if(isset($data['approval_keiei1'])) {
      if ($data['approval_keiei1'] == '1') {
        $model = $model->whereNotNull('approval2_user_id');
      } else {
        $model = $model->whereNull('approval2_user_id');
      }    
    }
    if(isset($data['approval_keiei2'])) {
      if ($data['approval_keiei2'] == '1') {
        $model = $model->whereNotNull('approval3_user_id');
      } else {
        $model = $model->whereNull('approval3_user_id');
      }    
    }

    if(isset($data['approval_keiei3'])) {
      if ($data['approval_keiei3'] == '1') {
        $model = $model->whereNotNull('approval6_user_id');
      } else {
        $model = $model->whereNull('approval6_user_id');
      }    
    }

    $model->select('monthly_reports.*', DB::raw('(select employee_code from users where user_id = users.id) as employee_code'));
    $model->orderBy('employee_code', 'asc');

    $reports = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $reports;
  }

  /**
   * 承認ユーザの承認ランクを取得
   * @param  [type] $approvalUser [description]
   * @param  [type] $targetUser   [description]
   * @return [type]               [description]
   */
  public function getApprovalRank($approvalUser, $targetUser) {
    if (config('common.approval_rank')[$approvalUser->approval_rank]['all']) {
      return $approvalUser->approval_rank;
    }

    $allSubordinates = $approvalUser->getAllSubordinates();
    foreach($allSubordinates as $subordinate) {
      if($subordinate->id == $targetUser->id) {
        return $approvalUser->approval_rank;
      }
    }

    return null;
  }

  /**
   * 勤務報告書取得
   * @param  [type] $userId [description]
   * @param  [type] $year   [description]
   * @param  [type] $month  [description]
   * @return [type]         [description]
   */
  public function getMonthlyReport($userId, $year, $month) {
    $monthlyReport = MonthlyReport::where('user_id', $userId)
      ->where('year', $year)
      ->where('month', $month)
      ->with(['user', 'approval1User', 'approval2User', 'approval3User', 'approval4User', 'approval5User', 'approval6User'])
      ->first();
    return $monthlyReport;
  }

  /**
   * 指定日間の日報データ取得
   * @param  [type] $userId    [description]
   * @param  [type] $startDate [description]
   * @param  [type] $endDate   [description]
   * @return [type]            [description]
   */
  public function getDailyReports($userId, $startDate, $endDate) {
    if ($startDate->year != $endDate->year || $startDate->month != $endDate->month) {
      return null;
    }

    $monthlyReport = $this->getMonthlyReport($userId, $startDate->year, $startDate->month);
    if (!isset($monthlyReport)) {
      return null;
    }

    $dailyReports = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->where('day', '>=', $startDate->day)
      ->where('day', '<=', $endDate->day)
      ->orderBy('day', 'asc')
      ->with('monthlyReport')
      ->get();

    $reports = [];
    for($i=$startDate->day; $i<=$endDate->day; $i++) {
      $reports[$i] = [];
    }

    foreach($dailyReports as $dailyReport) {
      $dailyReport = $this->calcHolidayTime($dailyReport);
      $reports[$dailyReport->day] = $dailyReport;
    }

    return $reports;
  }

  /**
   * 指定日間のタスク作業時間取得
   * @param  [type] $userId    [description]
   * @param  [type] $startDate [description]
   * @param  [type] $endDate   [description]
   * @return [type]            [description]
   */
  public function getDailyWorkingTimes($userId, $startDate, $endDate) {
    $workingTimes = ProjectWorkingTime::select(DB::raw('sum(working_time) as subtotal, worked_date'))
      ->whereHas('projectTask', function($q) use($userId) {
        $q->where('user_id', $userId);
      })->whereDate('worked_date', '>=', $startDate)
        ->whereDate('worked_date', '<=', $endDate)
        ->groupBy('worked_date')
        ->get();

    $data = [];
    for($i=$startDate->day; $i<=$endDate->day; $i++) {
      $data[$i] = null;
    }

    foreach($workingTimes as $workingTime) {
      $day = (new Carbon($workingTime['worked_date']))->day;
      $data[$day] = $this->m2h($workingTime['subtotal']);
    }

    return $data;
  }

  /**
   * 日報データの休暇時間算出
   * @param  [type] $dailyReport [description]
   * @return [type]              [description]
   */
  private function calcHolidayTime($dailyReport) {
    $breakTimeMins = $this->getBaseBreakTimeMins($dailyReport);

    $halfAmBreakMin = $this->calcBreakTimeMin($dailyReport->base_start_time_min, $dailyReport->base_am_end_time_min, $breakTimeMins);
    $halfPmBreakMin = $this->calcBreakTimeMin($dailyReport->base_pm_start_time_min, $dailyReport->base_end_time_min, $breakTimeMins);

    $halfHolidayAmMin = $dailyReport->base_am_end_time_min - $dailyReport->base_start_time_min - $halfAmBreakMin;
    $halfHolidayPmMin = $dailyReport->base_end_time_min - $dailyReport->base_pm_start_time_min - $halfPmBreakMin;

    if ($dailyReport->paid_holiday_class == 1) {
      $dailyReport->paid_holiday_min = $halfHolidayAmMin + $halfHolidayPmMin;
      $dailyReport->paid_holiday_time = $this->m2h($halfHolidayAmMin + $halfHolidayPmMin);
    }
    else if ($dailyReport->paid_holiday_class == 2) {
      $dailyReport->paid_holiday_min = $halfHolidayAmMin;
      $dailyReport->paid_holiday_time = $this->m2h($halfHolidayAmMin);
    }
    else if ($dailyReport->paid_holiday_class == 3) {
      $dailyReport->paid_holiday_min = $halfHolidayPmMin;
      $dailyReport->paid_holiday_time = $this->m2h($halfHolidayPmMin);
    }

    if ($dailyReport->toil_holiday_class == 1) {
      $dailyReport->toil_holiday_min = $halfHolidayAmMin + $halfHolidayPmMin;
      $dailyReport->toil_holiday_time = $this->m2h($halfHolidayAmMin + $halfHolidayPmMin);
    }
    else if ($dailyReport->toil_holiday_class == 2) {
      $dailyReport->toil_holiday_min = $halfHolidayAmMin;
      $dailyReport->toil_holiday_time = $this->m2h($halfHolidayAmMin);
    }
    else if ($dailyReport->toil_holiday_class == 3) {
      $dailyReport->toil_holiday_min = $halfHolidayPmMin;
      $dailyReport->toil_holiday_time = $this->m2h($halfHolidayPmMin);
    }

    if ($dailyReport->special_holiday_class == 1) {
      $dailyReport->special_holiday_min = $halfHolidayAmMin + $halfHolidayPmMin;
      $dailyReport->special_holiday_time = $this->m2h($halfHolidayAmMin + $halfHolidayPmMin);
    }

    if ($dailyReport->condolence_holiday_class == 1) {
      $dailyReport->condolence_holiday_min = $halfHolidayAmMin + $halfHolidayPmMin;
      $dailyReport->condolence_holiday_time = $this->m2h($halfHolidayAmMin + $halfHolidayPmMin);
    }

    if ($dailyReport->absence_holiday_class == 1) {
      $dailyReport->absence_holiday_min = $halfHolidayAmMin + $halfHolidayPmMin;
      $dailyReport->absence_holiday_time = $this->m2h($halfHolidayAmMin + $halfHolidayPmMin);
    }

    return $dailyReport;
  }

  /**
   * 所定労働時間算出
   * @param  [type] $baseTime [description]
   * @return [type]              [description]
   */
  public function getSubscribedTimes($baseTime) {
    $breakTimeMins = $this->getBaseTimeBreakTimeMins($baseTime);

    $halfAmBreakMin = $this->calcBreakTimeMin($baseTime->start_time_min, $baseTime->am_end_time_min, $breakTimeMins);
    $halfPmBreakMin = $this->calcBreakTimeMin($baseTime->pm_start_time_min, $baseTime->end_time_min, $breakTimeMins);

    $halfSubscribedAmMin = $baseTime->am_end_time_min - $baseTime->start_time_min - $halfAmBreakMin;
    $halfSubscribedPmMin = $baseTime->end_time_min - $baseTime->pm_start_time_min - $halfPmBreakMin;

    $subscribedTimes = $this->m2h($halfSubscribedAmMin + $halfSubscribedPmMin);
    return $subscribedTimes;
  }

  /**
   * 勤務報告書データ集計
   * @param  [type] $userId [description]
   * @param  [type] $year   [description]
   * @param  [type] $month  [description]
   * @return [type]         [description]
   */
  public function aggregateMonthlyReport($userId, $year, $month) {
    $monthlyReport = $this->getMonthlyReport($userId, $year, $month);
    if (!isset($monthlyReport)) {
      return null;
    }

    // 出勤日数
    $workedDays = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->whereNotNull('working_minutes')
      ->count();

    // 労働時間
    $workedMinuesSum = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->sum('working_minutes');

    // 遅刻・早退時間
    $tardyMinutesSum = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->sum('tardy_minutes');

    $leaveMinutesSum = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->sum('leave_minutes');

    $leaveEarlyMinutesSum = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->sum('leave_early_minutes');

    $tardyAndOtherMinutes = $tardyMinutesSum + $leaveMinutesSum + $leaveEarlyMinutesSum;

    // 日別の残業時間
    $overMinutesSumFromDay = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->sum('over_minutes');

    // 深夜残業時間
    $lateNightOverMinutesSum = DailyReport::where('monthly_report_id', $monthlyReport->id)
      ->sum('late_night_over_minutes');

    // 休暇
    $paidDays = ['all' => 0, 'half' => 0];
    $toilDays = ['all' => 0, 'half' => 0];
    $specialDays = ['all' => 0, 'half' => 0];
    $condolenceDays = ['all' => 0, 'half' => 0];
    $absenceDays = ['all' => 0, 'half' => 0];

    $paidHolidayMinSum = 0;
    $toilHolidayMinSum = 0;
    $specialHolidayMinSum = 0;
    $condolenceHolidayMinSum = 0;
    $absenceHolidayMinSum = 0;
    $holidayWorkingMinSum = 0;

    $holidayWorkingDays = 0;

    $holidays = Yasumi::create('Japan', $year, 'ja_JP');

    foreach($monthlyReport->dailyReports as $dailyReport) {
      if ($dailyReport->paid_holiday_class == 1) {
        $paidDays['all']++;
      } else if (in_array($dailyReport->paid_holiday_class, [2,3])) {
        $paidDays['half']++;
      }

      if ($dailyReport->toil_holiday_class == 1) {
        $toilDays['all']++;
      } else if (in_array($dailyReport->toil_holiday_class, [2,3])) {
        $toilDays['half']++;
      }

      if ($dailyReport->special_holiday_class == 1) {
        $specialDays['all']++;
      } else if (in_array($dailyReport->special_holiday_class, [2,3])) {
        $specialDays['half']++;
      }

      if ($dailyReport->condolence_holiday_class == 1) {
        $condolenceDays['all']++;
      } else if (in_array($dailyReport->condolence_holiday_class, [2,3])) {
        $condolenceDays['half']++;
      }

      if ($dailyReport->absence_holiday_class == 1) {
        $absenceDays['all']++;
      } else if (in_array($dailyReport->absence_holiday_class, [2,3])) {
        $absenceDays['half']++;
      }

      $targetDate =  Carbon::createFromDate($year, $month, $dailyReport->day);

      if (!$targetDate->IsWeekDay() || $holidays->isHoliday($targetDate) || $this->isHoliday($targetDate)) {
        // 休出時間加算
        if (isset($dailyReport->working_minutes)&&$dailyReport->working_minutes>0) {
          $holidayWorkingMinSum += $dailyReport->working_minutes;
          $holidayWorkingDays++;
        }
      }

      $dailyReport = $this->calcHolidayTime($dailyReport);
      if (isset($dailyReport->paid_holiday_min)) $paidHolidayMinSum += $dailyReport->paid_holiday_min;
      if (isset($dailyReport->toil_holiday_min)) $toilHolidayMinSum += $dailyReport->toil_holiday_min;
      if (isset($dailyReport->special_holiday_min)) $specialHolidayMinSum += $dailyReport->special_holiday_min;
      if (isset($dailyReport->condolence_holiday_min)) $condolenceHolidayMinSum += $dailyReport->condolence_holiday_min;
      if (isset($dailyReport->absence_holiday_min)) $absenceHolidayMinSum += $dailyReport->absence_holiday_min;
    }

    $paidDaySum = $paidDays['all'] + $paidDays['half'] * 0.5;
    $toilDaySum = $toilDays['all'] + $toilDays['half'] * 0.5;
    $specialDaySum = $specialDays['all'] + $specialDays['half'] * 0.5;
    $condolenceDaySum = $condolenceDays['all'] + $condolenceDays['half'] * 0.5;
    $absenceDaySum = $absenceDays['all'] + $absenceDays['half'] * 0.5;

    // 半休のみを取った日数
    $halfDays = DailyReport::where('monthly_report_id', $monthlyReport->id)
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

    // 残業時間
    $overMinutesSum =  $workedMinuesSum - $holidayWorkingMinSum - (($workedDays- $holidayWorkingDays) * 8 * 60 - $halfDays * 4 * 60);
    if ($overMinutesSum < 0) $overMinutesSum = 0;
    // タスク作業時間
    $firstDate = Carbon::createFromDate($year, $month, 1);
    $lastDate = $firstDate->clone()->endOfMonth();
    $workingTimesMinutesSum = ProjectWorkingTime::whereHas('projectTask', function($q) use($userId) {
      $q->where('user_id', $userId);
    })->whereDate('worked_date', '>=', $firstDate)
      ->whereDate('worked_date', '<=', $lastDate)
      ->sum('working_time');

    $aggregation = [
      'workedDays' => $workedDays,
      'workedHours' => $this->m2h($workedMinuesSum),
      'tardyAndOtherHours' => $this->m2h($tardyAndOtherMinutes),
      'overHoursFromDay' => $this->m2h($overMinutesSumFromDay),
      'overHours' => $this->m2h($overMinutesSum),
      'lateNightOverHours' => $this->m2h($lateNightOverMinutesSum),
      'paidHolidayHours' => $this->m2h($paidHolidayMinSum),
      'paidHolidayDays' => $this->d2d($paidDaySum),
      'toilHours' => $this->m2h($toilHolidayMinSum),
      'toilDays' => $this->d2d($toilDaySum),
      'specialHolidayHours' => $this->m2h($specialHolidayMinSum),
      'specialHolidayDays' => $this->d2d($specialDaySum),
      'condolenceHolidayHours' => $this->m2h($condolenceHolidayMinSum),
      'condolenceHolidayDays' => $this->d2d($condolenceDaySum),
      'absenceHours' => $this->m2h($absenceHolidayMinSum),
      'absenceDays' => $this->d2d($absenceDaySum),
      'workingTimes' => $this->m2h($workingTimesMinutesSum),
      'holidayWorkingHours' => $this->m2h($holidayWorkingMinSum)
    ];

    return $aggregation;
  }

  /**
   * 休日区分取得
   * @param  [type] $dailyData [description]
   * @return [type]            [description]
   */
  private function getHolidayClass($dailyData) {
    $holiday = ['am' => 0, 'pm' => 0];
    $dataset = [$dailyData['paid_holiday_class'], $dailyData['toil_holiday_class'],
      $dailyData['special_holiday_class'], $dailyData['condolence_holiday_class'],
      $dailyData['absence_holiday_class']];

    foreach($dataset as $holidayClass) {
      if (isset($holidayClass)) {
        if ($holidayClass == 1) {
          $holiday['am']++;
          $holiday['pm']++;
        } else if ($holidayClass == 2) {
          $holiday['am']++;
        } else if ($holidayClass == 3) {
          $holiday['pm']++;
        }
      }
    }

    if ($holiday['am'] > 1 || $holiday['pm'] > 1) {
      return false;
    }

    $result = 0;
    if ($holiday['am'] == 1) {
      $result = 2;
    }
    if ($holiday['pm'] == 1) {
      if ($result == 2) {
        $result = 1;
      } else {
        $result = 3;
      }
    }

    return $result;
  }

  /**
   * 基準時間更新チェック
   *
   * @param string $employeeCode
   * @param string $number
   * @param array $data
   */
  public function updateDailyReportsCheck($data) {
    foreach($data['day'] as $day) {
      $startTime1 = $data['custom_start_time_h'][$day] * 60 + $data['custom_start_time_m'][$day];
      $endTime1 = $data['custom_end_time_h'][$day] * 60 + $data['custom_end_time_m'][$day];
      // 開始終了が同時刻かつ開始時間の方が遅い場合0
      if ($startTime1 >= $endTime1) {
        return ['code' => 'R_UDR_BT0', 'day' => $day];
      }

      $breakStartTime1 = $breakEndTime1 = null;
      if (!empty($data['custom_break_start_time1_h'][$day])) {
        $breakStartTime1 = $data['custom_break_start_time1_h'][$day] * 60 + $data['custom_break_start_time1_m'][$day];
        $breakEndTime1 = $data['custom_break_end_time1_h'][$day] * 60 + $data['custom_break_end_time1_m'][$day];
        // 開始終了が同時刻かつ開始時間の方が遅い場合0
        if ($breakStartTime1 >= $breakEndTime1) {
          return ['code' => 'R_UDR_BT1_1', 'day' => $day];
        }
      }

      $breakStartTime2 = $breakEndTime2 = null;
      if (!empty($data['custom_break_start_time2_h'][$day])) {
        $breakStartTime2 = $data['custom_break_start_time2_h'][$day] * 60 + $data['custom_break_start_time2_m'][$day];
        $breakEndTime2 = $data['custom_break_end_time2_h'][$day] * 60 + $data['custom_break_end_time2_m'][$day];
        // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
        if (!isset($breakStartTime1) || !isset($breakEndTime1)) {
          return ['code' => 'R_UDR_BT1_2', 'day' => $day];
        } else if ($breakEndTime1 >= $breakStartTime2) {
          return ['code' => 'R_UDR_BT2_1', 'day' => $day];
        } else if ($breakStartTime2 >= $breakEndTime2) {
          return ['code' => 'R_UDR_BT2_2', 'day' => $day];
        }
      }

      $breakStartTime3 = $breakEndTime3 = null;
      if (!empty($data['custom_break_start_time3_h'][$day])) {
        $breakStartTime3 = $data['custom_break_start_time3_h'][$day] * 60 + $data['custom_break_start_time3_m'][$day];
        $breakEndTime3 = $data['custom_break_end_time3_h'][$day] * 60 + $data['custom_break_end_time3_m'][$day];
        // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
        if (!isset($breakStartTime2) || !isset($breakEndTime2)) {
          return ['code' => 'R_UDR_BT2_3', 'day' => $day];
        } else if ($breakEndTime2 >= $breakStartTime3) {
          return ['code' => 'R_UDR_BT3_1', 'day' => $day];
        } else if ($breakStartTime3 >= $breakEndTime3) {
          return ['code' => 'R_UDR_BT3_2', 'day' => $day];
        }
      }

      $breakStartTime4 = $breakEndTime4 = null;
      if (!empty($data['custom_break_start_time4_h'][$day])) {
        $breakStartTime4 = $data['custom_break_start_time4_h'][$day] * 60 + $data['custom_break_start_time4_m'][$day];
        $breakEndTime4 = $data['custom_break_end_time4_h'][$day] * 60 + $data['custom_break_end_time4_m'][$day];
        // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
        if (!isset($breakStartTime3) || !isset($breakEndTime3)) {
          return ['code' => 'R_UDR_BT3_3', 'day' => $day];
        } else if ($breakEndTime3 >= $breakStartTime4) {
          return ['code' => 'R_UDR_BT4_1', 'day' => $day];
        } else if ($breakStartTime4 >= $breakEndTime4) {
          return ['code' => 'R_UDR_BT4_2', 'day' => $day];
        }
      }

      $breakStartTime5 = $breakEndTime5 = null;
      if (!empty($data['custom_break_start_time5_h'][$day])) {
        $breakStartTime5 = $data['custom_break_start_time5_h'][$day] * 60 + $data['custom_break_start_time5_m'][$day];
        $breakEndTime5 = $data['custom_break_end_time5_h'][$day] * 60 + $data['custom_break_end_time5_m'][$day];
        // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
        if (!isset($breakStartTime4) || !isset($breakEndTime4)) {
          return ['code' => 'R_UDR_BT4_3', 'day' => $day];
        } else if ($breakEndTime4 >= $breakStartTime5) {
          return ['code' => 'R_UDR_BT5_1', 'day' => $day];
        } else if ($breakStartTime5 >= $breakEndTime5) {
          return ['code' => 'R_UDR_BT5_2', 'day' => $day];
        }
      }

      $breakStartTime6 = $breakEndTime6 = null;
      if (!empty($data['custom_break_start_time6_h'][$day])) {
        $breakStartTime6 = $data['custom_break_start_time6_h'][$day] * 60 + $data['custom_break_start_time6_m'][$day];
        $breakEndTime6 = $data['custom_break_end_time6_h'][$day] * 60 + $data['custom_break_end_time6_m'][$day];
        // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
        if (!isset($breakStartTime5) || !isset($breakEndTime5)) {
          return ['code' => 'R_UDR_BT5_3', 'day' => $day];
        } else if ($breakEndTime5 >= $breakStartTime6) {
          return ['code' => 'R_UDR_BT6_1', 'day' => $day];
        } else if ($breakStartTime6 >= $breakEndTime6) {
          return ['code' => 'R_UDR_BT6_2', 'day' => $day];
        }
      }
    }

    return true;
  }

  /**
   * 日報データ更新
   * @param  [type] $userId [description]
   * @param  [type] $data   [description]
   * @return [type]         [description]
   */
  public function updateDailyReports($userId,  $data) {
    $errors = [];
    $days = array_values($data['day']);
    $dailyDataList = $this->convertToDailyReportData($data);

    foreach($dailyDataList as $day => $dailyData) {
      $date = Carbon::createFromDate($data['year'], $data['month'], $day)->setTime(0,0,0);
      $today = Carbon::today()->setTime(0,0,0);
      $baseTime = BaseTime::where('user_id', $userId)
        ->where('started_date', '<=', $date)
        ->where('ended_date', '>=', $date)
        ->first();

      if (!isset($baseTime)) {
        return ['code' => 'R_UDR1', 'day' => $day];
      }

      // 基準時間が変更あり
      if ($dailyData['custom']) {
        // 基準時間を変更後のものに更新
        $baseTime->start_time = $this->m2h($dailyData['custom_base_start_time_min']);
        $baseTime->end_time = $this->m2h($dailyData['custom_base_end_time_min']);
        $baseTime->pm_start_time = $this->m2h($dailyData['custom_base_pm_start_time_min']);
        $baseTime->am_end_time = $this->m2h($dailyData['custom_base_am_end_time_min']);
        $baseTime->break_start_time1 = $this->m2h($dailyData['custom_base_break_start_time1_min']);
        $baseTime->break_end_time1 = $this->m2h($dailyData['custom_base_break_end_time1_min']);
        $baseTime->break_start_time2 = $this->m2h($dailyData['custom_base_break_start_time2_min']);
        $baseTime->break_end_time2 = $this->m2h($dailyData['custom_base_break_end_time2_min']);
        $baseTime->break_start_time3 = $this->m2h($dailyData['custom_base_break_start_time3_min']);
        $baseTime->break_end_time3 = $this->m2h($dailyData['custom_base_break_end_time3_min']);
        $baseTime->break_start_time4 = $this->m2h($dailyData['custom_base_break_start_time4_min']);
        $baseTime->break_end_time4 = $this->m2h($dailyData['custom_base_break_end_time4_min']);
        $baseTime->break_start_time5 = $this->m2h($dailyData['custom_base_break_start_time5_min']);
        $baseTime->break_end_time5 = $this->m2h($dailyData['custom_base_break_end_time5_min']);
        $baseTime->break_start_time6 = $this->m2h($dailyData['custom_base_break_start_time6_min']);
        $baseTime->break_end_time6 = $this->m2h($dailyData['custom_base_break_end_time6_min']);
      }

      $breakTimeMins = $this->getBreakTimeMins($baseTime);

      // 休暇区分
      $holidayClass = $this->getHolidayClass($dailyData);
      if ($holidayClass === false) {
        return ['code' => 'R_UDR2', 'day' => $day];
      }

      // 半休の場合は、半休用の始業・就業時間を設定
      $baseStartMin = $holidayClass == 2 ? $baseTime->pm_start_time_min : $baseTime->start_time_min;
      $baseEndMin = $holidayClass == 3 ? $baseTime->am_end_time_min : $baseTime->end_time_min;

      $result = $this->dailyDataCheck($holidayClass, $baseStartMin, $baseEndMin, $day, $dailyData, $date, $today);

      if ($result['code'] != 'OK') {
        return $result;
      }

      if (!$dailyData['is_none']) {
        // 日報データ解析
        $user = UserService::getUser($userId);
        $resultData = $this->getAnalyzedData($user->working_style,$baseStartMin, $baseEndMin, $dailyData, $breakTimeMins);

        if ($user->working_style!=1) {
          $result = $this->analyzedDataCheck($holidayClass, $resultData, $day);
          if ($result['code'] != 'OK') {
            return $result;
          }
        }
      }

      $monthlyReport = MonthlyReport::firstOrNew([
        'user_id' => $userId,
        'year' => $data['year'],
        'month' => $data['month'],
      ]);
      $monthlyReport = $this->storeMonthlyReport($monthlyReport);

      $dailyReport = DailyReport::firstOrNew([
        'monthly_report_id' => $monthlyReport->id,
        'day' => $day
      ]);

      if (!$dailyData['is_none']) {
        $this->storeDailyReport($dailyReport, $baseTime, $resultData);
      } else {
        $dailyReport->delete();
      }
    }

    return true;
  }


  /** 2022-04 add
   * 日報データ更新(Web申請時)　
   * @param  [type] $dailyReport [collection]
   * @return [type]         [description]
   */
  public function updateDailyReportsByWebRequest($userId,$dailyReport) {

    if (empty($dailyReport->start_time) && empty($dailyReport->end_time)&& empty($dailyReport->out_time)&& empty($dailyReport->in_time)&& empty($dailyReport->note)) {
      // 就業時間の入力がない場合
      $dailyData['is_none'] = true;
      return  true;
    } else {
      // 就業時間、休暇等の入力がある場合
      $dailyData['is_none'] = false;
    }

    $dailyData['start_min'] = $this->t2m($dailyReport->start_time);
    $dailyData['end_min'] = $this->t2m($dailyReport->end_time);
    $dailyData['out_min'] = $this->t2m($dailyReport->out_time);
    $dailyData['in_min'] = $this->t2m($dailyReport->in_time);
    $dailyData['paid_holiday_class'] = $dailyReport->paid_holiday_class;
    $dailyData['toil_holiday_class'] = $dailyReport->toil_holiday_class;
    $dailyData['special_holiday_class'] = $dailyReport->special_holiday_class;
    $dailyData['condolence_holiday_class'] = $dailyReport->condolence_holiday_class;
    $dailyData['absence_holiday_class'] = $dailyReport->absence_holiday_class;
    $dailyData['custom'] = $dailyReport->custom;
    $dailyData['note'] = $dailyReport->note;

    $day = $dailyReport->day;

    $baseTime = new BaseTime;
    $baseTime->start_time = $dailyReport->base_start_time;
    $baseTime->end_time = $dailyReport->base_end_time;
    $baseTime->pm_start_time = $dailyReport->base_pm_start_time;
    $baseTime->am_end_time = $dailyReport->base_am_end_time;
    $baseTime->break_start_time1 = $dailyReport->base_break_start_time1;
    $baseTime->break_end_time1 = $dailyReport->base_break_end_time1;
    $baseTime->break_start_time2 = $dailyReport->base_break_start_time2;
    $baseTime->break_end_time2 = $dailyReport->base_break_end_time2;
    $baseTime->break_start_time3 = $dailyReport->base_break_start_time3;
    $baseTime->break_end_time3 = $dailyReport->base_break_end_time3;
    $baseTime->break_start_time4 = $dailyReport->base_break_start_time4;
    $baseTime->break_end_time4 = $dailyReport->base_break_end_time4;
    $baseTime->break_start_time5 = $dailyReport->base_break_start_time5;
    $baseTime->break_end_time5 = $dailyReport->base_break_end_time5;
    $baseTime->break_start_time6 = $dailyReport->base_break_start_time6;
    $baseTime->break_end_time6 = $dailyReport->base_break_end_time6;

    $breakTimeMins = $this->getBreakTimeMins($baseTime);

    // 休暇区分
    $holidayClass = $this->getHolidayClass($dailyData);
    if ($holidayClass === false) {
      return ['code' => 'R_UDR2', 'day' => $day];
    }

    // 半休の場合は、半休用の始業・就業時間を設定
    $baseStartMin = $holidayClass == 2 ? $baseTime->pm_start_time_min : $baseTime->start_time_min;
    $baseEndMin = $holidayClass == 3 ? $baseTime->am_end_time_min : $baseTime->end_time_min;

    $date = $today = Carbon::today()->setTime(0,0,0);


    $result = $this->dailyDataCheck($holidayClass, $baseStartMin, $baseEndMin, $day, $dailyData,$date,$today);

    if ($result['code'] != 'OK') {
      return $result;
    }

    if (!$dailyData['is_none']) {
      // 日報データ解析
      $user = UserService::getUser($userId);
      $resultData = $this->getAnalyzedData($user->working_style,$baseStartMin, $baseEndMin, $dailyData, $breakTimeMins);

      if ($user->working_style!=1) {
        $result = $this->analyzedDataCheck($holidayClass, $resultData, $day);
        if ($result['code'] != 'OK') {
          return $result;
        }
      }
    }

    $this->storeDailyReport($dailyReport, $baseTime, $resultData);

    return true;
  }
  // 2022-04 add 時刻を分に変換（time to minutes）
  private function t2m($time) {
    if (strpos($time, ':') === false)
      return null;

    $data = explode(':', $time);
    return $data[0] * 60 + $data[1];
  }
  /** 
   * 月報データ更新(追加項目)　
   * @param  [type] $monthlyReport [collection]
   * @return [type]         [description]
   */
  public function updateMonthlyReport($userId,$year,$month) {
    $monthlyReport = MonthlyReport::where('user_id','=',$userId)
                                  ->where('year','=',$year)
                                  ->where('month','=',$month)
                                  ->first();
    if($monthlyReport) {
      $totalWorkingMinutes = 0; // 労働時間合計
      $totalLateNightOverMinutes = 0; // 深夜残業時間合計
      $totalHolidayWorkingMinutes = 0; // 休日労働時間合計
      $totalHolidayWorkingCounts = 0; // 休日出勤回数（土日祝日会社休業日）
      $weekdayWorkingDays = 0; // 平日労働日数
      $halfdayWorkingDays = 0; // 半休労働日数
  
      $totalSundayWorkingMinutes = 0; // 日曜（法定休日）出勤時間合計
      $totalSundayWorkingCounts = 0; // 日曜（法定休日）出勤回数
      $totalCompanyHolidayWorkingMinutes = 0;// 会社休業日出勤時間合計
      $totalCompanyHolidayWorkingCounts = 0;// 会社休業日出勤回数
      $totalToilHolidayMinutes = 0; // 振替時間合計
  
      $weekdayWorkingMinutes = 0; // 平日労働時間
      $legalWorkingMinutes =0; // 法定労働時間
      $monthlyOverMinutes = 0; // 月間残業時間 	
  
      $holidays = Yasumi::create('Japan', $year, 'ja_JP');
  
      foreach ($monthlyReport->dailyReports as $dailyReport) {
        $targetDate =  Carbon::createFromDate($year, $month, $dailyReport->day);

        // 労働時間合計
        $totalWorkingMinutes += $dailyReport->working_minutes;
        // 深夜残業時間合計
        $totalLateNightOverMinutes += $dailyReport->late_night_over_minutes;
        // 休日労働時間合計（土日祝会社休業日）／休日出勤回数
        if (!$targetDate->IsWeekDay() || $holidays->isHoliday($targetDate)|| Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->exists()) {
          if ($dailyReport->working_minutes>0) {
            $totalHolidayWorkingMinutes += $dailyReport->working_minutes;
            $totalHolidayWorkingCounts++;
          }
        }
        // 平日労働日数
        if ($targetDate->IsWeekDay() && !$holidays->isHoliday($targetDate) && Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->doesntExist()) {
          if ($dailyReport->working_minutes>0 ) {
            $weekdayWorkingDays++;
          }
        }
        // 半休労働日数
        if ( ($dailyReport->paid_holiday_class == 2 && is_null($dailyReport->toil_holiday_class)) 
          || ($dailyReport->paid_holiday_class == 3 && is_null($dailyReport->toil_holiday_class))
          || (is_null($dailyReport->paid_holiday_class) && $dailyReport->toil_holiday_class == 2 )
          || (is_null($dailyReport->paid_holiday_class) && $dailyReport->toil_holiday_class == 3 )) {
          if ($dailyReport->working_minutes>0 ) {
            $halfdayWorkingDays++;
          }
        }
        // 日曜（法定休日）出勤時間合計/回数
        if ($targetDate->isSunday()&&$dailyReport->working_minutes>0) {
          $totalSundayWorkingMinutes += $dailyReport->working_minutes;
          $totalSundayWorkingCounts++;
        }
        // 会社休業日出勤時間合計/回数
        if ($targetDate->IsWeekDay() && Holiday::whereDate('date', $targetDate)->where('is_weekday', true)->exists()) {
          if ($dailyReport->working_minutes>0 ) {
            $totalCompanyHolidayWorkingMinutes += $dailyReport->working_minutes;
            $totalCompanyHolidayWorkingCounts++;
          }
        }
  
        // 振替時間合計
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

      $weekdayWorkingMinutes = $totalWorkingMinutes - $totalHolidayWorkingMinutes;
      $legalWorkingMinutes = $weekdayWorkingDays * 8 * 60 - $halfdayWorkingDays * 4 * 60;
      $monthlyOverMinutes = $weekdayWorkingMinutes - $legalWorkingMinutes + $totalHolidayWorkingMinutes - $totalToilHolidayMinutes;

      if ($weekdayWorkingMinutes<0) $weekdayWorkingMinutes = 0;
      if ($legalWorkingMinutes<0) $legalWorkingMinutes = 0;
      if ($monthlyOverMinutes<0) $monthlyOverMinutes = 0;
      
      $monthlyReport->total_working_minutes = $totalWorkingMinutes; // 労働時間合計
      $monthlyReport->total_late_night_over_minutes = $totalLateNightOverMinutes; // 深夜残業時間合計
      $monthlyReport->total_holiday_working_minutes = $totalHolidayWorkingMinutes; // 休日労働時間合計
      $monthlyReport->total_holiday_working_counts = $totalHolidayWorkingCounts; // 休日出勤回数（土日祝日会社休業日）
      $monthlyReport->weekday_working_days = $weekdayWorkingDays; // 平日労働日数
      $monthlyReport->halfday_working_days = $halfdayWorkingDays; // 半休労働日数
  
      $monthlyReport->total_sunday_working_minutes = $totalSundayWorkingMinutes; // 日曜（法定休日）出勤時間合計
      $monthlyReport->total_sunday_working_counts = $totalSundayWorkingCounts; // 日曜（法定休日）出勤回数
      $monthlyReport->total_company_holiday_working_minutes = $totalCompanyHolidayWorkingMinutes;// 会社休業日出勤時間合計
      $monthlyReport->total_company_holiday_working_counts = $totalCompanyHolidayWorkingCounts;// 会社休業日出勤回数
      $monthlyReport->total_toil_holiday_minutes = $totalToilHolidayMinutes; // 振替時間合計
  
      $monthlyReport->weekday_working_minutes = $weekdayWorkingMinutes; // 平日労働時間
      $monthlyReport->legal_working_minutes = $legalWorkingMinutes; // 法定労働時間
      $monthlyReport->monthly_over_minutes = $monthlyOverMinutes; // 月間残業時間 	
      
      $monthlyReport->save();
      return true;
    }
  }
    
  /**
   * 勤務報告書承認
   * @param  [type] $userId [description]
   * @param  [type] $data   [description]
   * @return [type]         [description]
   */
  public function approval($userId, $data) {
    $monthlyReport = MonthlyReport::find($data['report_id']);
    $approvalUser = User::find($userId);

    $approvalRank = $this->getApprovalRank($approvalUser, $monthlyReport->user);
    $approvalDate = Carbon::today();

    $monthlyReport = $this->storeApprovalData($monthlyReport, $userId, $approvalRank, $approvalDate);

    $data = [
      'date' => $approvalDate->format('Y-m-d'),
      'rank' => $approvalRank,
    ];

    return $data;
  }

  public function getYm() {
    $yms = [];
    $today = Carbon::today();
    $baseDate = Carbon::createFromDate($today->year, $today->month, 1);
    $currentYear = $today->year;

    // 前年の1月から表示可能とする
    while ($baseDate->year >= $currentYear - 1) {
      $yms[$baseDate->format('Ym')] = $baseDate->format('Y年m月');
      $baseDate->subMonthsNoOverflow(1);
    }

    return $yms;
  }

  // private function calcTimeWithoutBreakTime($startTime, $endTime, $breakTimes) {
  //   $tempTime = $endTime->timestamp - $startTime->timestamp;
  //   $breakMinInLeaveMin = $this->calcBreakMin($startTime, $endTime, $breakTimes);
  //   $leaveMin = $tempLeaveMin - $breakMinInLeaveMin;
  // }

  // private function getHolidayType($report) {
  //   if (isset($report['paid_holiday_class'])) return $report['paid_holiday_class'];
  //   if (isset($report['toil_holiday_class'])) return $report['toil_holiday_class'];
  //   if (isset($report['special_holiday_class'])) return $report['special_holiday_class'];
  //   if (isset($report['condolence_holiday_class'])) return $report['condolence_holiday_class'];
  //   if (isset($report['absence_holiday_class'])) return $report['absence_holiday_class'];
  // }

  // private function s2h($seconds) {
  //  	$hours = floor($seconds / 3600);
  //  	$minutes = floor(($seconds / 60) % 60);
  //  	$hm = sprintf("%02d:%02d", $hours, $minutes);
  //  	return $hm;
  // }

  // private function s2m($seconds) {
  //   return $seconds / 60;
  // }

  private function m2h($minutes) {
    if (!isset($minutes)) return null;
    $hours = floor($minutes / 60);
   	$minutes = $minutes % 60;
   	$hm = sprintf("%02d:%02d", $hours, $minutes);
   	return $hm;
  }

  // private function m2d($minutes) {
  //   $days = $minutes / 60 / 8;
  //  	$d = sprintf("%.1f", $days);
  //  	return $d;
  // }

  // private function d2h($days) {
  //   $hm = sprintf("%02d:00", $days * 8);
  //   return $hm;
  // }

  private function d2d($days) {
    $d = sprintf("%.1f", $days);
   	return $d;
  }


  private function getBreakTimeMins($baseTime) {
    $breakTimes = [];
    for($i=1; $i<=6; $i++) {
      $breakTime = [
        'start' => $baseTime['break_start_time'.$i.'_min'],
        'end' => $baseTime['break_end_time'.$i.'_min'],
      ];
      $breakTimes[] = $breakTime;
    }
    return $breakTimes;
  }

  private function getBaseBreakTimeMins($dailyReport) {
    $breakTimes = [];
    for($i=1; $i<=6; $i++) {
      $breakTime = [
        'start' => $dailyReport['base_break_start_time'.$i.'_min'],
        'end' => $dailyReport['base_break_end_time'.$i.'_min'],
      ];
      $breakTimes[] = $breakTime;
    }
    return $breakTimes;
  }

  private function getBaseTimeBreakTimeMins($baseTime) {
    $breakTimes = [];
    for($i=1; $i<=6; $i++) {
      $breakTime = [
        'start' => $baseTime['break_start_time'.$i.'_min'],
        'end' => $baseTime['break_end_time'.$i.'_min'],
      ];
      $breakTimes[] = $breakTime;
    }
    return $breakTimes;
  }

  private function getLateNightOverTimeMins() {
    $startTime = explode(':', config('time.late_night_over_time')['start']);
    $endTime = explode(':', config('time.late_night_over_time')['end']);

    $data = [
      'start' => $startTime[0] * 60 + $startTime[1],
      'end' => $endTime[0] * 60 + $endTime[1],
    ];

    return $data;
  }

  private function getLateNightOverTimeMins2() {
    $startTime = explode(':', config('time.late_night_over_time2')['start']);
    $endTime = explode(':', config('time.late_night_over_time2')['end']);

    $data = [
      'start' => $startTime[0] * 60 + $startTime[1],
      'end' => $endTime[0] * 60 + $endTime[1],
    ];

    return $data;
  }

  private function calcBreakTimeMin($startMin, $endMin, $breakTimeMins) {
    $result = 0;
    foreach($breakTimeMins as $breakTimeMin) {
      if ($startMin <= $breakTimeMin['end'] && $breakTimeMin['start'] <= $endMin) {
        $result += $this->calcOverlapMin($startMin, $endMin, $breakTimeMin['start'], $breakTimeMin['end']);
      }
    }
    return $result;
  }

  private function calcOverlapMin($startMin1, $endMin1, $startMin2, $endMin2) {
    $overlapMin = 0;
    // 期間に重なりがあるか判定
    if ($startMin2 <= $endMin1 && $startMin1 <= $endMin2) {
      // 開始時間1と開始時間2で、遅い時間の方を休憩時間算出の起点に設定
      $tempStartMin = ($startMin1 > $startMin2) ? $startMin1 : $startMin2;
      // 終了時間1と終了時間2で、早い時間の方を休憩時間算出の終点に設定
      $tempEndMin = ($endMin1 < $endMin2) ? $endMin1 : $endMin2;
      // 休憩時間を算出
      $overlapMin = $tempEndMin - $tempStartMin;
    }
    return $overlapMin;
  }

  /**
   * 日報データ解析
   * @param  [type] $baseStartMin  [description]
   * @param  [type] $baseEndMin    [description]
   * @param  [type] $dailyData     [description]
   * @param  [type] $breakTimeMins [description]
   * @return [type]                [description]
   */
  private function getAnalyzedData($workingStyle, $baseStartMin, $baseEndMin, $dailyData, $breakTimeMins) {
    $data = [
      'start' => $this->m2h($dailyData['start_min']),
      'end' => $this->m2h($dailyData['end_min']),
      'out' => $this->m2h($dailyData['out_min']),
      'in' => $this->m2h($dailyData['in_min']),
      'paid' => $dailyData['paid_holiday_class'],
      'toil' => $dailyData['toil_holiday_class'],
      'special' => $dailyData['special_holiday_class'],
      'condolence' => $dailyData['condolence_holiday_class'],
      'absence' => $dailyData['absence_holiday_class'],
      'base_working' => 0,
      'working' => 0,
      'tardy_temp' => 0,
      'leave_temp' => 0,
      'leave_early_temp' => 0,
      'early_over' => 0,
      'over_temp' => 0,
      'late_over' => 0,
      'break' => 0,
      'custom' => $dailyData['custom'],
      'note' => $dailyData['note'],
    ];

    if ($dailyData['start_min'] > 0) {
      $startDiff = $dailyData['start_min'] - $baseStartMin;
      if ($startDiff < 0) {
//        $data['over_temp'] += abs($startDiff);
        $data['early_over'] += abs($startDiff);
        $diffOverBreak = $this->calcBreakTimeMin($dailyData['start_min'], $baseStartMin, $breakTimeMins);
//        $data['over_temp'] -= $diffOverBreak;
        $data['early_over'] -= $diffOverBreak;
      } else if ($startDiff > 0 && $workingStyle!=1) {
          $data['tardy_temp'] += $startDiff;
          $diffTardyBreak = $this->calcBreakTimeMin($baseStartMin, $dailyData['start_min'], $breakTimeMins);
          $data['tardy_temp'] -= $diffTardyBreak;
      }
    }

    if ($dailyData['end_min'] > 0) {
      $endDiff = $dailyData['end_min'] - $baseEndMin;
      if ($endDiff > 0) {
        //        $data['over_temp'] += $endDiff;
      } else if ($endDiff < 0 && $workingStyle!=1) {
        $data['leave_early_temp'] += abs($endDiff);
        $diffLeaveEarlyBreak = $this->calcBreakTimeMin($dailyData['end_min'], $baseEndMin, $breakTimeMins);
        $data['leave_early_temp'] -= $diffLeaveEarlyBreak;
      }
      // 深夜残業 深夜
      $lateOverMin = $this->getLateNightOverTimeMins();
      $lateOverDiff = $this->calcOverlapMin($dailyData['start_min'], $dailyData['end_min'], $lateOverMin['start'], $lateOverMin['end']);
      $data['late_over'] += $lateOverDiff;
      if ($lateOverDiff > 0) {
        $lateStart = $lateOverMin['start'] > $dailyData['start_min'] ? $lateOverMin['start'] : $dailyData['start_min'];
        $lateEnd = $lateOverMin['end'] < $dailyData['end_min'] ? $lateOverMin['end'] : $dailyData['end_min'];
        $diffLateOverBreak = $this->calcBreakTimeMin($lateStart, $lateEnd, $breakTimeMins);
        $data['late_over'] -= $diffLateOverBreak;
      }

      // 深夜残業 早朝
      $lateOverMin2 = $this->getLateNightOverTimeMins2();
      $lateOverDiff2 = $this->calcOverlapMin($dailyData['start_min'], $dailyData['end_min'], $lateOverMin2['start'], $lateOverMin2['end']);
      $data['late_over'] += $lateOverDiff2;
      if ($lateOverDiff2 > 0) {
        $lateStart2 = $lateOverMin2['start'] > $dailyData['start_min'] ? $lateOverMin2['start'] : $dailyData['start_min'];
        $lateEnd2 = $lateOverMin2['end'] < $dailyData['end_min'] ? $lateOverMin2['end'] : $dailyData['end_min'];
        $diffLateOverBreak = $this->calcBreakTimeMin($lateStart2, $lateEnd2, $breakTimeMins);
        $data['late_over'] -= $diffLateOverBreak;
      }
    }

    // 外出時間
    $outAllMin = 0;
    if ($dailyData['in_min'] > 0 && $dailyData['out_min'] > 0) {
      // 基準時間の終業時間より早い場合のみ算出
      if ($dailyData['out_min'] < $baseEndMin) {
        // 外出時間として扱う時間算出 入室時間が基準時間の終業時間より後なら、入室時間を終業時間にする
        $outEndMin = ($dailyData['in_min'] < $baseEndMin) ? $dailyData['in_min'] : $baseEndMin;
        $outDiff =  $outEndMin - $dailyData['out_min'];
        $data['leave_temp'] += $outDiff;
        $diffOutBreak = $this->calcBreakTimeMin($dailyData['out_min'], $outEndMin, $breakTimeMins);
        $data['leave_temp'] -= $diffOutBreak;
      }
      // 外出していた時間
      $outDiff =   $dailyData['in_min'] - $dailyData['out_min'];
      $outAllMin += $outDiff;
      $diffOutBreak = $this->calcBreakTimeMin($dailyData['out_min'], $dailyData['in_min'], $breakTimeMins);
      $outAllMin -= $diffOutBreak;
    }

    if ($dailyData['start_min'] >= 0 && $dailyData['end_min'] > 0) {
      $workDiff = $dailyData['end_min'] - $dailyData['start_min'];
      $data['working'] += $workDiff;
      $data['working'] -= $outAllMin;
      $diffWorkingBreak = $this->calcBreakTimeMin($dailyData['start_min'], $dailyData['end_min'], $breakTimeMins);
      $data['working'] -= $diffWorkingBreak;
      $data['break'] += $diffWorkingBreak;

//      if ($endDiff > 0) {
//        $diffEndBreak = $this->calcBreakTimeMin($baseEndMin, $dailyData['end_min'], $breakTimeMins);
//        $data['over_temp'] -= $diffEndBreak;
//      }
    }

    $baseWorkDiff = $baseEndMin - $baseStartMin;
    $data['base_working'] += $baseWorkDiff;
    $diffWorkingBreak = $this->calcBreakTimeMin($baseStartMin, $baseEndMin, $breakTimeMins);
    $data['base_working'] -= $diffWorkingBreak;

    // 残業時間(仮)の算出
    if ($data['paid'] == 2 || $data['paid'] == 3 || $data['toil'] == 2 || $data['toil'] == 3) {
      if (isset($data['working']) && $data['working'] > 4*60) {
        $data['over_temp'] = $data['working'] - 4*60;
      }
    } else {
      if (isset($data['working']) && $data['working'] > 8*60) {
        $data['over_temp'] = $data['working'] - 8*60;
      }
    }

    return $data;
  }

  private function convertToDailyReportData($data) {
    $dailyReportDataList = [];
    foreach($data['day'] as $day) {
      $dailyReportData = [];
      if (is_null($data['start_time_h'][$day]) && empty($data['end_time_h'][$day]) && empty($data['out_time_h'][$day])
        && empty($data['in_time_h'][$day]) && empty($data['paid_holiday_class'][$day]) && empty($data['toil_holiday_class'][$day])
        && empty($data['special_holiday_class'][$day]) && empty($data['condolence_holiday_class'][$day])
        && empty($data['absence_holiday_class'][$day]) && empty($data['note'][$day]) && is_null($data['remote']))
         {
        // 就業時間、休暇等の入力がない場合
        $dailyReportData['is_none'] = true;
        $dailyReportData['start_min'] = null;
        $dailyReportData['end_min'] = null;
        $dailyReportData['out_min'] = null;
        $dailyReportData['in_min'] = null;
        $dailyReportData['paid_holiday_class'] = null;
        $dailyReportData['toil_holiday_class'] = null;
        $dailyReportData['special_holiday_class'] = null;
        $dailyReportData['condolence_holiday_class'] = null;
        $dailyReportData['absence_holiday_class'] = null;
      } else {
        // 就業時間、休暇等の入力がある場合
        $dailyReportData['is_none'] = false;
        $dailyReportData['start_min'] = !is_null($data['start_time_h'][$day]) ? $data['start_time_h'][$day] * 60 + $data['start_time_m'][$day] : null;
        $dailyReportData['end_min'] = !empty($data['end_time_h'][$day]) ? $data['end_time_h'][$day] * 60 + $data['end_time_m'][$day] : null;
        $dailyReportData['out_min'] = !empty($data['out_time_h'][$day]) ? $data['out_time_h'][$day] * 60 + $data['out_time_m'][$day] : null;
        $dailyReportData['in_min'] = !empty($data['in_time_h'][$day]) ? $data['in_time_h'][$day] * 60 + $data['in_time_m'][$day] : null;
        $dailyReportData['paid_holiday_class'] = $data['paid_holiday_class'][$day];
        $dailyReportData['toil_holiday_class'] = $data['toil_holiday_class'][$day];
        $dailyReportData['special_holiday_class'] = $data['special_holiday_class'][$day];
        $dailyReportData['condolence_holiday_class'] = $data['condolence_holiday_class'][$day];
        $dailyReportData['absence_holiday_class'] = $data['absence_holiday_class'][$day];
      }

      $dailyReportData['note'] = $data['note'][$day];
      $dailyReportData['custom'] = ($data['custom'][$day] == 1);
      if ($dailyReportData['custom']) {
        // 基準時間に変更あり
        $dailyReportData['is_none'] = false;
        $dailyReportData['custom_base_start_time_min'] = !is_null($data['custom_start_time_h'][$day]) ? $data['custom_start_time_h'][$day] * 60 + $data['custom_start_time_m'][$day] : null;
        $dailyReportData['custom_base_end_time_min'] = !empty($data['custom_end_time_h'][$day]) ? $data['custom_end_time_h'][$day] * 60 + $data['custom_end_time_m'][$day] : null;
        $dailyReportData['custom_base_pm_start_time_min'] = !empty($data['custom_pm_start_time_h'][$day]) ? $data['custom_pm_start_time_h'][$day] * 60 + $data['custom_pm_start_time_m'][$day] : null;
        $dailyReportData['custom_base_am_end_time_min'] = !empty($data['custom_am_end_time_h'][$day]) ? $data['custom_am_end_time_h'][$day] * 60 + $data['custom_am_end_time_m'][$day] : null;
        $dailyReportData['custom_base_break_start_time1_min'] = !empty($data['custom_break_start_time1_h'][$day]) ? $data['custom_break_start_time1_h'][$day] * 60 + $data['custom_break_start_time1_m'][$day] : null;
        $dailyReportData['custom_base_break_end_time1_min'] = !empty($data['custom_break_end_time1_h'][$day]) ? $data['custom_break_end_time1_h'][$day] * 60 + $data['custom_break_end_time1_m'][$day] : null;
        $dailyReportData['custom_base_break_start_time2_min'] = !empty($data['custom_break_start_time2_h'][$day]) ? $data['custom_break_start_time2_h'][$day] * 60 + $data['custom_break_start_time2_m'][$day] : null;
        $dailyReportData['custom_base_break_end_time2_min'] = !empty($data['custom_break_end_time2_h'][$day]) ? $data['custom_break_end_time2_h'][$day] * 60 + $data['custom_break_end_time2_m'][$day] : null;
        $dailyReportData['custom_base_break_start_time3_min'] = !empty($data['custom_break_start_time3_h'][$day]) ? $data['custom_break_start_time3_h'][$day] * 60 + $data['custom_break_start_time3_m'][$day] : null;
        $dailyReportData['custom_base_break_end_time3_min'] = !empty($data['custom_break_end_time3_h'][$day]) ? $data['custom_break_end_time3_h'][$day] * 60 + $data['custom_break_end_time3_m'][$day] : null;
        $dailyReportData['custom_base_break_start_time4_min'] = !empty($data['custom_break_start_time4_h'][$day]) ? $data['custom_break_start_time4_h'][$day] * 60 + $data['custom_break_start_time4_m'][$day] : null;
        $dailyReportData['custom_base_break_end_time4_min'] = !empty($data['custom_break_end_time4_h'][$day]) ? $data['custom_break_end_time4_h'][$day] * 60 + $data['custom_break_end_time4_m'][$day] : null;
        $dailyReportData['custom_base_break_start_time5_min'] = !empty($data['custom_break_start_time5_h'][$day]) ? $data['custom_break_start_time5_h'][$day] * 60 + $data['custom_break_start_time5_m'][$day] : null;
        $dailyReportData['custom_base_break_end_time5_min'] = !empty($data['custom_break_end_time5_h'][$day]) ? $data['custom_break_end_time5_h'][$day] * 60 + $data['custom_break_end_time5_m'][$day] : null;
        $dailyReportData['custom_base_break_start_time6_min'] = !empty($data['custom_break_start_time6_h'][$day]) ? $data['custom_break_start_time6_h'][$day] * 60 + $data['custom_break_start_time6_m'][$day] : null;
        $dailyReportData['custom_base_break_end_time6_min'] = !empty($data['custom_break_end_time6_h'][$day]) ? $data['custom_break_end_time6_h'][$day] * 60 + $data['custom_break_end_time6_m'][$day] : null;
      }
      $dailyReportDataList[$day] = $dailyReportData;
    }
    return $dailyReportDataList;
  }

  private function dailyDataCheck($holidayClass, $startMin, $endMin, $day, $dailyData,$date,$today) {
    if ($holidayClass == 1) {
      // 全休
      if ($dailyData['start_min']!=0 || $dailyData['end_min']!=0 || $dailyData['out_min']!=0 || $dailyData['in_min']!=0) {
        return ['code' =>'R_DD11', 'day' => $day];
      }

    } else if ($holidayClass == 2) {
      // 午前半休   (未来日は半休時の時間未入力時、チェックは行わない)
      if (empty($dailyData['start_min'])&&($date>$today)) {
      } else if ($dailyData['start_min'] < $startMin) {
        return ['code' =>'R_DD21', 'day' => $day];
      }
 
    } else if ($holidayClass == 3) {
      // 午後半休
      if (empty($dailyData['end_min'])&&($date>$today)) {
       } else if ($dailyData['end_min'] > $endMin) {
        return ['code' =>'R_DD31', 'day' => $day];
      }
    }
    return ['code' =>'OK', 'day' => $day];
  }

  private function analyzedDataCheck($holidayClass, $data, $day) {

    if ($data['early_over'] % 30 != 0) {
      return ['code' =>'R_AD1', 'day' => $day];
    }
    if ($data['tardy_temp'] % 30 != 0) {
      return ['code' =>'R_AD2', 'day' => $day];
    }
    if ($data['leave_temp'] % 30 != 0) {
      return ['code' =>'R_AD3', 'day' => $day];
    }

    $intervals = $data['base_working'] % 30 == 0 ? 30 : 15 ;

    if (($data['working'] != $data['base_working']) && ($data['working'] != 8*60) && (($data['working']-8*60) % $intervals != 0)) {
      return ['code' =>'R_AD4', 'day' => $day];
    }

    if ($data['leave_early_temp'] % 30 != 0) {
      return ['code' =>'R_AD5', 'day' => $day];
    }

    return ['code' =>'OK', 'day' => $day];
  }

  private function storeMonthlyReport(MonthlyReport $report) {
    $report->save();
    return $report;
  }

  private function storeDailyReport(DailyReport $report, BaseTime $baseTime, $data) {
    // $report->start_time = $data['start'] != 0 ? $data['start'] : null;
    $report->start_time = $data['start'];
    $report->end_time = $data['end'] != 0 ? $data['end'] : null;
    $report->out_time = $data['out'] != 0 ? $data['out'] : null;
    $report->in_time = $data['in'] != 0 ? $data['in'] : null;
    $report->paid_holiday_class = $data['paid'];
    $report->toil_holiday_class = $data['toil'];
    $report->special_holiday_class = $data['special'];
    $report->condolence_holiday_class = $data['condolence'];
    $report->absence_holiday_class = $data['absence'];
    $report->break_minutes = $data['break'] != 0 ? $data['break'] : null;
    $report->tardy_minutes = $data['tardy_temp'] != 0 ? $data['tardy_temp'] : null;
    $report->leave_minutes = $data['leave_temp'] != 0 ? $data['leave_temp'] : null;
    $report->leave_early_minutes = $data['leave_early_temp'] != 0 ? $data['leave_early_temp'] : null;
    $report->working_minutes = $data['working'] != 0 ? $data['working'] : null;
    $report->over_minutes = $data['over_temp'] != 0 ? $data['over_temp'] : null;
    $report->late_night_over_minutes = $data['late_over'] != 0 ? $data['late_over'] : null;
    $report->custom = $data['custom'];

    $report->base_start_time = $baseTime->start_time;
    $report->base_am_end_time = $baseTime->am_end_time;
    $report->base_pm_start_time = $baseTime->pm_start_time;
    $report->base_end_time = $baseTime->end_time;
    $report->base_break_start_time1 = $baseTime->break_start_time1;
    $report->base_break_end_time1 = $baseTime->break_end_time1;
    $report->base_break_start_time2 = $baseTime->break_start_time2;
    $report->base_break_end_time2 = $baseTime->break_end_time2;
    $report->base_break_start_time3 = $baseTime->break_start_time3;
    $report->base_break_end_time3 = $baseTime->break_end_time3;
    $report->base_break_start_time4 = $baseTime->break_start_time4;
    $report->base_break_end_time4 = $baseTime->break_end_time4;
    $report->base_break_start_time5 = $baseTime->break_start_time5;
    $report->base_break_end_time5 = $baseTime->break_end_time5;
    $report->base_break_start_time6 = $baseTime->break_start_time6;
    $report->base_break_end_time6 = $baseTime->break_end_time6;

    $report->note = $data['note'];

    $report->save();
    return $report;
  }

  private function storeApprovalData(MonthlyReport $report, $userId, $approvalRank, $approvalDate) {
    $prefix = "approval".$approvalRank;
    $keyUser = $prefix."_user_id";
    $keyDate = $prefix."_date";

    $report[$keyUser] = $userId;
    $report[$keyDate] = $approvalDate;
    $report->save();

    return $report;
  }

  /**
   * Excel複数シート出力
   * @param  [type] $data [description]
   * @return [type]       [description]
   */
  public function exportMultiple($data) {
    $reports = $this->searchReports($data);

    if (count($reports) == 0) return false;
    // 月報のテンプレ取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/monthlyreport.xlsx'));
    $baseSheet = $spreadsheet->getSheetByName("月報");

    foreach($reports as $index => $report) {
      $sheet = clone $baseSheet;
      $sheet->setTitle($report->user->name);
      $spreadsheet->addSheet($sheet, $index+1);
      $this->exportExcelSheet($sheet, $report);
    }

    $dept = $employee = 'ALL';
    if (isset($data['dept'])) {
      $dept = Dept::find($data['dept'])->name;
    }
    if (isset($data['employee'])) {
      $employee = User::find($data['employee'])->nickname;
    }

    $fileName = sprintf(config('common.file.monthly_report_multiple.name'),
      $data['year'], $data['month'], $dept, $employee);

    $spreadsheet->removeSheetByIndex(0);

    // ダウンロード
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'.$fileName.'"');
    header('Cache-Control: max-age=0');
    header('Cache-Control: max-age=1');
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Cache-Control: cache, must-revalidate');
    header('Pragma: public');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');

    return true;
  }

  /**
   * Excel出力
   *
   * @param string $userId
   * @param string $year
   * @param string $month
   */
  public function export($userId, $year, $month) {
    // 月報モデル取得
    $report = MonthlyReport::where('user_id', $userId)
      ->where('year', $year)
      ->where('month', $month)
      ->with('dailyReports')
      ->first();

    // 月報のテンプレ取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/monthlyreport.xlsx'));
    $sheet = $spreadsheet->getSheetByName("月報");

    $this->exportExcelSheet($sheet, $report);

    $fileName = sprintf(config('common.file.monthly_report.name'),
      $year, sprintf('%02d',$month), $report->user->employee_code, $report->user->name);

    // ダウンロード
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'.$fileName.'"');
    header('Cache-Control: max-age=0');
    header('Cache-Control: max-age=1');
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Cache-Control: cache, must-revalidate');
    header('Pragma: public');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
  }

  private function exportExcelSheet($sheet, MonthlyReport $report) {

    $dailyReports = [];
    foreach($report->dailyReports as $dailyReport) {
      $dailyReports[$dailyReport->day] = $dailyReport;
    }

    $lastDay = Carbon::createFromDate($report->year, $report->month, 1)->endOfMonth()->day;
    $dayOfWeek = $this->getDayOfWeek($report->year, $report->month);

    // シート共通部
    $sheet->setCellValue('A1', $report->year.'年');
    $sheet->setCellValue('C1', $report->month.'月');
    $sheet->setCellValue('J1', $report->user->employee_code);
    $sheet->setCellValue('K1', $report->user->name);

    // 月報
    for($i=1; $i<=$lastDay; $i++) {
      $row = 2 + $i;
      $sheet->setCellValue('A'.$row, $i);
      $sheet->setCellValue('B'.$row, $dayOfWeek[$i]);

      if (isset($dailyReports[$i])) {
        $daily = $this->calcHolidayTime($dailyReports[$i]);
        $sheet->setCellValue('C'.$row, $daily->start_time);
        $sheet->setCellValue('D'.$row, $daily->end_time);
        $sheet->setCellValue('E'.$row, $daily->break_time);
        $sheet->setCellValue('F'.$row, $daily->tardy_and_others_time);
        $sheet->setCellValue('G'.$row, $daily->working_time);
        $sheet->setCellValue('H'.$row, $daily->over_time);
        $sheet->setCellValue('I'.$row, $daily->late_night_over_time);
        $sheet->setCellValue('J'.$row, $daily->paid_holiday_time);
        $sheet->setCellValue('K'.$row, $daily->toil_holiday_time);
        $sheet->setCellValue('L'.$row, $daily->special_holiday_time);
        $sheet->setCellValue('M'.$row, $daily->condolence_holiday_time);
        $sheet->setCellValue('N'.$row, $daily->absence_holiday_time);
        $note = isset($daily->remote) ? config('common.remote_note').$daily->note : $daily->note;
        $sheet->setCellValue('O'.$row, $note);
      }
    }

    // 集計結果
    $aggregation = $this->aggregateMonthlyReport($report->user_id, $report->year, $report->month);

    $sheet->setCellValue('F34', $aggregation['tardyAndOtherHours']);
    $sheet->setCellValue('G34', $aggregation['workedHours']);
    $sheet->setCellValue('H34', $aggregation['overHoursFromDay']);
    $sheet->setCellValue('I34', $aggregation['lateNightOverHours']);
    $sheet->setCellValue('J34', $aggregation['paidHolidayHours']);
    $sheet->setCellValue('K34', $aggregation['toilHours']);
    $sheet->setCellValue('L34', $aggregation['specialHolidayHours']);
    $sheet->setCellValue('M34', $aggregation['condolenceHolidayHours']);
    $sheet->setCellValue('N34', $aggregation['absenceHours']);

    // $sheet->setCellValue('H36', $aggregation['workedDays'].'日');
    // $sheet->setCellValue('H37', $aggregation['workedHours']);
    // $sheet->setCellValue('H38', $aggregation['overHours']);
    // $sheet->setCellValue('H39', $aggregation['lateNightOverHours']);
    // $sheet->setCellValue('J36', $aggregation['paidHolidayHours']);
    // $sheet->setCellValue('J37', $aggregation['toilHours']);
    // $sheet->setCellValue('J38', $aggregation['specialHolidayHours']);
    // $sheet->setCellValue('J39', $aggregation['condolenceHolidayHours']);
    // $sheet->setCellValue('M36', $aggregation['absenceHours']);
    // $sheet->setCellValue('K36', $aggregation['paidHolidayDays'].'日');
    // $sheet->setCellValue('K37', $aggregation['toilDays'].'日');
    // $sheet->setCellValue('K38', $aggregation['specialHolidayDays'].'日');
    // $sheet->setCellValue('K39', $aggregation['condolenceHolidayDays'].'日');
    // $sheet->setCellValue('N36', $aggregation['absenceDays'].'日');
    // プロジェクト集計
    $firstDate = Carbon::createFromDate($report->year, $report->month, 1);
    $lastDate = Carbon::createFromDate($report->year, $report->month, 1)->endOfMonth();

    $tasks = ProjectWorkingTime::select(DB::raw('sum(working_time) as subtotal, project_task_id'))
      ->whereHas('projectTask', function($q) use($report) {
        $q->where('user_id', $report->user_id);
      })->whereDate('worked_date', '>=', $firstDate)
        ->whereDate('worked_date', '<=', $lastDate)
        ->groupBy('project_task_id')
        ->with('projectTask')
        ->get(31);

    $total = 0;
    $taskDataList = [];
    foreach($tasks as $task) {
      $projectDetail = $task->projectTask->projectDetail;
      if (array_key_exists($projectDetail->full_id, $taskDataList)) {
        $taskDataList[$projectDetail->full_id]['subtotal'] += $task->subtotal;
      } else {
        $taskData = [];
        $taskData['id'] = $projectDetail->full_id;
        $taskData['subject'] = $projectDetail->subject;
        $taskData['subtotal'] = $task->subtotal;
        $taskDataList[$projectDetail->full_id] = $taskData;
      }
    }

    $index = 0;
    foreach($taskDataList as $taskData) {
      if ($index == 99) break;
      $row = 3 + $index++;
      $sheet->setCellValue('Q'.$row, $taskData['id']);
      $sheet->setCellValue('R'.$row, $taskData['subject']);
      $sheet->setCellValue('V'.$row, $this->m2h($taskData['subtotal']));
      $total += $taskData['subtotal'];
    }

    if ($index<=31) {
      $totalRows = 34;
    }else {
      $totalRows = $index + 3;
      $lastRows = $index+2;
      // 罫線のスタイル設定（プロジェクト情報）
      $styleArray = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000'],
            ],
        ],
      ];
      $vrange = 'V'.$lastRows;
      // 指定範囲に罫線を適用
      $sheet->getStyle('Q34:'.$vrange)->applyFromArray($styleArray);
    }

    // 背景色のスタイル設定（プロジェクト合計時間）
    $styleArray = [
      'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
        ],
    ],
    'fill' => [
          'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
          'startColor' => [
              'argb' => 'FFF0F0F0', // 青色
          ],
      ],
    ];

    // プロジェクト合計時間セルに背景色を適用
    $sheet->getStyle('V'.$totalRows)->applyFromArray($styleArray);

    $sheet->setCellValue('V'.$totalRows, $this->m2h($total));

    $fileName = sprintf(config('common.file.monthly_report.name'),
      $report->year, $report->month, $report->user->employee_code, $report->user->name);

    // 承認者
    $sheet->setCellValue('Q105', $report->approval1_date);
    $sheet->setCellValue('Q106', $report->approval1User->nickname);
    $sheet->setCellValue('R105', $report->approval2_date);
    $sheet->setCellValue('R106', $report->approval2User->nickname);
    $sheet->setCellValue('S105', $report->approval3_date);
    $sheet->setCellValue('S106', $report->approval3User->nickname);
    $sheet->setCellValue('T105', $report->approval4_date);
    $sheet->setCellValue('T106', $report->approval4User->nickname);
    $sheet->setCellValue('U105', $report->approval6_date);
    $sheet->setCellValue('U106', $report->approval6User->nickname);
    $sheet->setCellValue('V105', $report->approval5_date);
    $sheet->setCellValue('V106', $report->approval5User->nickname);

    if ($totalRows < 102) {
      for($i=$totalRows+2;$i<=103;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }

  }

  public function getDayOfWeek($year, $month, $days=null) {
    $baseDate = Carbon::createFromDate($year, $month, 1);
    if ($days==null) {
      $firstDay = 1;
      $lastDay = $baseDate->clone()->endOfMonth()->day;
    } else {
      $firstDay = $days[0];
      $lastDay = $days[count($days)-1];
    }

    $holidays = Yasumi::create('Japan', $year, 'ja_JP');

    $dayOfWeek = [];
    for($i=$firstDay; $i<=$lastDay; $i++) {
      $date = Carbon::createFromDate($year, $month, $i);

      if ($holidays->isHoliday($date)) {
        $dayOfWeek[$i] = '祝';
      } else if ($this->isHoliday($date)) {
        $dayOfWeek[$i] = '休';
      } else {
        $dayOfWeek[$i] = $date->isoFormat('ddd');
      }
    }

    return $dayOfWeek;
  }

  private function isHoliday($date) {
    $exists = Holiday::whereDate('date', $date)
      ->where('is_weekday', true)
      ->exists();

    return $exists;
  }

  private function getHolidays($year) {
    if (isset($this->holidaysDataset[$year])) {
      return $this->holidaysDataset[$year];
    } else {
      $holidays = Yasumi::create('Japan', $year, 'ja_JP');
      $this->holidaysDataset[$year] = $holidays;
      return $holidays;
    }
  }

  public function sendDailyReportMail() {

    $days = $this->getBusinessDays();

    $model = DailyReport::orderBy('id');
    
    foreach($days as $day) {
      $model->orWhere(function($q) use($day) {
        $q->whereHas('monthlyReport', function($q) use($day) {
          $q->where('year', $day['year'])
            ->where('month', $day['month']);
        });
        $q->where('day', $day['day']);
      });
    }
    $reports = $model->with('monthlyReport')->get();

    // 入力済みの日報
    $inputtedReports = [];
    foreach($reports as $report) {
      $inputtedReport = [
        'year' => $report->monthlyReport->year,
        'month' => $report->monthlyReport->month,
        'day' => $report->day,
        'user_id' => $report->monthlyReport->user_id,
      ];
      $inputtedReports[] = $inputtedReport;
    }

    $nonInputs = [];

    $users = User::all();

    foreach($users as $user) {
      // if (!($user->work_place == 1&&$user->attendance_registration==1)) continue;
      if (!($user->daily_report_check==1)) continue;
      foreach($days as $day) {
        $targetReport = $day;
        $targetReport['user_id'] = $user->id;

        if (!in_array($targetReport, $inputtedReports)) {
          if (!isset($nonInputs[$targetReport['user_id']])) {
            $targetReport['email'] = $user->email;
            $targetReport['name'] = $user->name;
            $targetReport['work_place'] = $user->work_place;
            $nonInputs[$targetReport['user_id']] = $targetReport;
          }
        }
      }
    }

    foreach($reports as $report) {
      if ((isset($report->start_time) && !isset($report->end_time)) || 
        (!isset($report->start_time) && isset($report->end_time))) {
          if (!isset($nonInputs[$report->monthlyReport->user_id])) {
            $user = $report->monthlyReport->user;
            $targetReport = [
              'year' => $report->monthlyReport->year,
              'month' => $report->monthlyReport->month,
              'day' => $report->day,
              'user_id' => $report->monthlyReport->user_id,
              'email' => $user->email,
              'name' => $user->name,
              'work_place' => $user->work_place,
            ];
            $nonInputs[$report->monthlyReport->user_id] = $targetReport;
          }
      }
    }
    foreach($nonInputs as $nonInput) {
      Mail::to($nonInput['email'])->send(new DailyReportChecked($nonInput));
    }
  }

  public function sendOvertimeReportMail() {

    $now = Carbon::now();

    $holidays = Yasumi::create('Japan', $now->year, 'ja_JP');

    // 今月の月報取得
    $monthlyReports = MonthlyReport::where('year', $now->year)
      ->where('month', $now->month)
      ->get();

    $overtimeReports = [];

    foreach($monthlyReports as $monthlyReport) {

      $overtimeMinutes = 0;
      $holidayWorkingMinutes = 0;
      $overtimeReport = [];

      // 日報ごとにまわす
      foreach($monthlyReport->dailyReports as $dailyReport) {

        $date = Carbon::createFromDate($monthlyReport->year, $monthlyReport->month, $dailyReport->day);

        if (!$date->IsWeekDay() || $holidays->isHoliday($date) || $this->isHoliday($date)) {
          // 休出時間加算
          $holidayWorkingMinutes += $dailyReport->working_minutes;
        }

        $overtimeMinutes += $dailyReport->over_minutes;
      }

      // 残業時間と休出時間から時間外勤務時間を算出
      $totalOverHours = ($overtimeMinutes + $holidayWorkingMinutes) / 60;

      if ($totalOverHours >= config('common.over_time_limit')) {
        $user = $monthlyReport->user;
        $allBosses = $user->getAllBosses();
        $cc = $this->createMailAddress($allBosses);
        $toPresident = $this->getPresident();
        $cc = array_merge($cc, $toPresident);
        $overtimeReport['email'] = $user->email;
        // $overtimeReport['bosses'] = $this->createMailAddress($allBosses);
        $overtimeReport['bosses'] = $cc;
        $overtimeReport['name'] = $user->name;
        $overtimeReport['type'] = 'level1';
        $overtimeReport['year'] = $monthlyReport->year;
        $overtimeReport['month'] = $monthlyReport->month;
        $overtimeReport['over_time'] = $overtimeMinutes / 60;
        $overtimeReport['holiday_working'] = $holidayWorkingMinutes / 60;
        $overtimeReport['total_over_time'] = $totalOverHours;
        $overtimeReports[$monthlyReport->user_id] = $overtimeReport;
      }
    }

    foreach($overtimeReports as $overtimeReport) {
      Mail::to($overtimeReport['email'])->cc($overtimeReport['bosses'])->send(new OvertimeChecked($overtimeReport));
    }
  }

  private function createMailAddress($users) {
    $addresses = [];
    foreach($users as $user) {
      $addresses[] = ['name' => $user->name, 'email' => $user->email];
    }
    return $addresses;
  }

  private function getPresident() {
    // $president[] = User::where('flow_rank','=',3)->first();
    $president[] = User::where('id','=',7)->first(); // ★海津社長固定であることに注意
    $mailTo = $this->createMailAddress($president);
    return $mailTo;
  }

  private function getBusinessDays() {
    $date = Carbon::yesterday();

    $businessDays = [];

    do {
      if (count($businessDays) == 3) break;

      // 祝日取得
      $holidays = $this->getHolidays($date->year);
      // 平日と休日の予定出来高を設定
      if ($date->IsWeekDay() && !$holidays->isHoliday($date) && !$this->isHoliday($date)) {
        // 平日
        $businessDay = ['year' => $date->year, 'month' => $date->month, 'day' => $date->day];
        $businessDays[] = $businessDay;
      }
      // 前日へ
      $date = $date->subDay();
    } while(true);

    return $businessDays;
  }
  // MonthlyReportsバッチ
  /**
   * コマンド「PatchMonthlyReport」より呼び出し
   * motnthlyReports の追加項目の初期値を設定するパッチ
   */
  public function patchMonthlyReport() {
    $i = 0;
    $monthlyReports = MonthlyReport::get();
    foreach($monthlyReports as $monthlyReport) {
      $i++;
      $this->updateMonthlyReport($monthlyReport->user_id,$monthlyReport->year,$monthlyReport->month);
      if ($i%100==0) {
        Log::debug('patchMonthlyReport:', ['counter:' => $i,'id' => $monthlyReport->id]);
      }
    }
    Log::debug('patchMonthlyReport: finished!! ', ['counter:' => $i]);
  }
}

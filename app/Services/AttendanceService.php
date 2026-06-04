<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Yasumi\Yasumi;
use App\Attendance;
use App\Dept;
use App\Holiday;
use App\BaseTime;
use App\RemoteWebreq;
use WebRequestService;

class AttendanceService
{
    private $holidaysDataset = [];

  /**
   * 出勤情報検索
   *
   * @param array $param
   * @param int $pageSize
   */
  public function searchAttendances($param, $pageSize=0) {
    $model = Attendance::where('date', $param['date']);
    if (isset($param['dept_id'])) {
      $model = $model->whereHas('User', function($q) use($param) {
        $q->where('dept_id', $param['dept_id']);
      });
    }
    $model = $model->join('users', 'users.id', '=', 'attendances.user_id')
      ->orderBy('users.employee_code', 'asc');
    $attendances = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $attendances;
  }

  /**
   * 本日の出退勤情報取得
   *
   * @param string $userId
   */
  public function getAttendanceByUserId($userId, $now) {
    $attendance = Attendance::where('user_id', $userId)
      ->where('date', $now->format('Y-m-d'))
      ->first();

    $next = $this->getNextWorkingDay($now);
    $nextAttendance = Attendance::where('user_id', $userId)
      ->where('date', $next->format('Y-m-d'))
      ->first();

    if($nextAttendance) $attendance->next_start_time = $nextAttendance->start_time;

    return $attendance;
  }

  /**
   * 明日の出退勤情報取得
   *
   * @param string $userId
   */
  public function getNextAttendanceByUserId($userId, $now) {
    $date = $this->getNextWorkingDay($now);

    $attendance = Attendance::where('user_id', $userId)
      ->where('date', $date->format('Y-m-d'))
      ->first();
    return $attendance;
  }

  /**
   * 部署ごとの出退勤情報取得
   *
   * @param string $deptId
   * @param date $date
   * @param int $pageSize
   */
  public function getAttendancesByDeptId($deptId, $date, $pageSize=0) {
    $model = Dept::join('users', 'users.dept_id', '=', 'depts.id')
    ->leftJoin(DB::raw('(select * from attendances where date = "'.$date.'") as at'), 'at.user_id', '=', 'users.id')
    ->leftJoin(DB::raw('(select id as remote_id,user_id from remote_requests where remote_date = "'.$date.'" and deleted_at is null) as rm'), 'rm.user_id', '=', 'users.id');

    if (isset($deptId)) {
      $model = $model->where('depts.id', $deptId);
    }
    $model = $model->orderBy('users.employee_code', 'asc')
      ->select('at.id as attendance_id', 'rm.remote_id','users.id as user_id', DB::raw('CONCAT(users.last_name, " ", users.first_name) as user_name'),
        'users.employee_code','users.remote', 'at.start_time', 'at.start_time_updater', 'at.end_time', 'at.end_time_updater',
        'at.out_time', 'at.out_time_updater', 'at.in_time', 'at.in_time_updater', 'at.note')
      ->whereNull('users.deleted_at');

    $attendances = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $attendances;
  }

  /**
   * 出勤時間登録
   *
   * @param string $userId
   * @param string $updater
   */
  public function registerStartTime($userId, $now, $updater) {
    $attendance = Attendance::firstOrNew([
      'user_id' => $userId,
      'date' => $now->format('Y-m-d')
    ]);

    $attendance = $this->storeAttendance($attendance, ['start_time' => $now->format('H:i')], false, $updater);
    return $attendance;
  }

  /**
   * 出勤時間登録チェック
   *
   * @param string $userId
   * @param string $updater
   */
  public function registerStartTimeCheck($userId, $now) {
    $attendance = Attendance::where('user_id', $userId)
      ->whereDate('date', $now->format('Y-m-d'))
      ->first();

    // すでに登録されていたら無視
    if (isset($attendance->start_time)) {
      return 'A_RST1';
    }

    return 'OK';
  }

  /**
   * 出勤時間登録 次営業日
   *
   * @param string $userId
   * @param string $updater
   * @param bool $isDirect
   */
  public function registerNextStartTime($userId, $now, $updater) {
    $date = $this->getNextWorkingDay($now);
    $nextAttendance = Attendance::firstOrNew([
      'user_id' => $userId,
      'date' => $date->format('Y-m-d')
    ]);

    $baseTime = BaseTime::where('user_id', $userId)
      ->whereDate('started_date', '<=', $date)
      ->whereDate('ended_date', '>=', $date)
      ->first();

    $nextAttendance = $this->storeAttendance($nextAttendance, ['start_time' => $baseTime->start_time], false, $updater, true);

    $attendance = Attendance::firstOrNew([
      'user_id' => $userId,
      'date' => $now->format('Y-m-d'),
    ]);

    $attendance->next_start_time = $nextAttendance->start_time;

    return $attendance;
  }

  /**
   * 出勤時間登録チェック
   *
   * @param string $userId
   * @param string $updater
   */
  public function registerNextStartTimeCheck($userId, $now) {
    $nextDate = $this->getNextWorkingDay($now);

    $nextAttendance = Attendance::where('user_id', $userId)
      ->whereDate('date', $nextDate->format('Y-m-d'))
      ->first();

    // すでに登録されていたら無視
    if (isset($nextAttendance->start_time)) {
      return 'A_RNST1';
    }

    $attendance = Attendance::where('user_id', $userId)
      ->whereDate('date', $now->format('Y-m-d'))
      ->first();

    if (!isset($attendance->start_time)) {
      return 'A_RNST2';

    } else if(!isset($attendance->end_time)) {
      return 'A_RNST3';
    }

    return 'OK';
  }

  /**
   * 退勤時間登録チェック
   *
   * @param string $userId
   * @param date $now
   */
  public function registerEndTimeCheck($userId, $now) {
    $attendance = Attendance::where('user_id', $userId)
      ->whereDate('date', $now->format('Y-m-d'))
      ->first();

    // すでに登録されていたら無視
    if (isset($attendance->end_time)) {
      return 'A_RET1';
    }

    // 出勤時間が登録されていなかった場合
    if (!isset($attendance->start_time)) {
      // 昨日
      $yesterday = $now->subDay(1);
      $yesterdayAttendance = Attendance::where('user_id', $userId)
        ->whereDate('date', $yesterday->format('Y-m-d'))
        ->first();

      $baseTime = BaseTime::where('user_id', $userId)
        ->whereDate('started_date', '>=', $now->format('Y-m-d'))
        ->whereDate('ended_date', '<=', $now->format('Y-m-d'))
        ->first();

      $nowMinutes = $now->hour*60 + $now->minute;
      $baseStartTime = explode(':', $baseTime->start_time);
      $baseStartMinutes = $baseStartTime[0]* 60 + $baseStartTime[1];

      // 始業時間前かつ昨日の退勤時間が登録されていない
      if($nowMinutes < $baseStartMinutes && !isset($yesterdayAttendance->end_time)) {
        return 'YESTERDAY';
      }

      return 'A_RET2';
    }

    // 外出時間が登録されている かつ 入室時間が登録されていない
    if (isset($attendance->out_time) && !isset($attendance->in_time)) {
      return 'A_RET3';
    }

    return 'OK';
  }

  /**
   * 直帰時間登録チェック
   *
   * @param string $userId
   * @param date $now
   */
  public function registerDirectEndTimeCheck($userId, $now) {
    $attendance = Attendance::where('user_id', $userId)
      ->whereDate('date', $now->format('Y-m-d'))
      ->first();

    // すでに登録されていたら無視
    if (isset($attendance->end_time)) {
      return 'A_RDET1';
    }

    // 出勤時間が登録されていなかった場合
    if (!isset($attendance->start_time)) {
      return 'A_RDET2';
    }

    // 外出時間が登録されている かつ 入室時間が登録されていない
    if (isset($attendance->out_time) && !isset($attendance->in_time)) {
      return 'A_RDET3';
    }

    return 'OK';
  }

  /**
   * 退勤時間登録
   *
   * @param string $userId
   * @param string $updater
   */
  public function registerEndTime($userId, $now, $updater, $isYesterday=false, $isDirect=false) {
    $attendance = Attendance::firstOrNew([
      'user_id' => $userId,
      'date' => $now->format('Y-m-d'),
    ]);

    $baseTime = BaseTime::where('user_id', $userId)
      ->whereDate('started_date', '<=', $now)
      ->whereDate('ended_date', '>=', $now)
      ->first();

    if ($isYesterday) {
      $attendance = Attendance::firstOrNew([
        'user_id' => $userId,
        'date' => $now->clone()->subDay(1)->format('Y-m-d'),
      ]);
    }

    $endTime = $isDirect ? $baseTime->end_time : $now->format('H:i');

    $attendance = $this->storeAttendance($attendance, ['end_time' => $endTime], false, $updater, $isDirect);
    return $attendance;
  }

  /**
   * 外出時間登録チェック
   *
   * @param string $userId
   * @param date $now
   */
  public function registerOutTimeCheck($userId, $now) {
    $attendance = Attendance::where('user_id', $userId)
      ->whereDate('date', $now->format('Y-m-d'))
      ->first();

    // すでに登録されていたら無視
    if (isset($attendance->out_time)) {
      return 'A_ROT1';
    }
    // 出勤時間が登録されていなかったら無視
    else if (!isset($attendance->start_time)) {
      return 'A_ROT2';
    }

    return 'OK';
  }

  /**
   * 外出時間登録
   *
   * @param string $userId
   * @param string $updater
   */
  public function registerOutTime($userId, $now, $updater) {
    $attendance = Attendance::firstOrNew([
      'user_id' => $userId,
      'date' => $now->format('Y-m-d'),
    ]);

    $attendance = $this->storeAttendance($attendance, ['out_time' => $now->format('H:i')], false, $updater);
    return $attendance;
  }

  /**
   * 入室時間登録チェック
   *
   * @param string $userId
   * @param date $now
   */
  public function registerInTimeCheck($userId, $now) {
    $attendance = Attendance::where('user_id', $userId)
      ->whereDate('date', $now->format('Y-m-d'))
      ->first();

    // すでに登録されていたら無視
    if (isset($attendance->in_time)) {
      return 'A_RIT1';
    }
    // 出勤時間が登録されていなかったら無視
    else if (!isset($attendance->start_time)) {
      return 'A_RIT2';
    }
    // 外出時間が登録されていなかったら無視
    else if (!isset($attendance->out_time)) {
      return 'A_RIT3';
    }

    return 'OK';
  }

  /**
   * 入出時間登録
   *
   * @param string $userId
   * @param string $updater
   */
  public function registerInTime($userId, $now, $updater) {
    $attendance = Attendance::firstOrNew([
      'user_id' => $userId,
      'date' => $now->format('Y-m-d'),
    ]);

    $attendance = $this->storeAttendance($attendance, ['in_time' => $now->format('H:i')], false, $updater);
    return $attendance;
  }

  /**
   * 出退勤情報更新
   *
   * @param string $userId
   * @param string $updater
   */
  public function updateAttendance($data, $updater) {
    $attendance = Attendance::firstOrNew([
      'user_id' => $data['user_id'],
      'date' => $data['date'],
    ]);
    $attendance = $this->storeAttendance($attendance, $data, true, $updater);

    $webReq = RemoteWebreq::where('user_id',$data['user_id'])
    ->where('remote_date',$data['date'])
    ->first();

    if(isset($data['is_remote'])&&$data['is_remote']==1) {
      $param = [
        'request_type' => 2,
        'remote_date' => $data['date'],
        'note' => $data['note']
      ];

      if (!isset($webReq)) {
        WebRequestService::registerRemoteWebreq($data['user_id'],$param);
      }
    } else {
        if (isset($webReq)) {
          WebRequestService::deleteRemoteWebreq($webReq->id,0);
        }
    }
    return $attendance;
  }
  

  /**
   * 出退勤情報取得
   * @param  [type] $userId    [description]
   * @param  [type] $startDate [description]
   * @param  [type] $endDate   [description]
   * @return [type]            [description]
   */
  public function getAttendances($userId, $startDate, $endDate) {
    if ($startDate->year != $endDate->year || $startDate->month != $endDate->month) {
      return null;
    }

    $attendances = Attendance::where('user_id', $userId)
      ->whereDate('date', '>=', $startDate)
      ->whereDate('date', '<=', $endDate)
      ->orderBy('date', 'asc')
      ->get();

    $result = [];
    for($i=$startDate->day; $i<=$endDate->day; $i++) {
      $result[$i] = [];
    }

    foreach($attendances as $attendance) {
      $date = new Carbon($attendance->date);
      $result[$date->day] = $attendance;
    }

    return $result;
  }


  private function storeAttendance(Attendance $attendance, $data, $all, $updater, $isDirect=false) {
    if ($all ||(isset($data['start_time']) && $data['start_time'] != $attendance->start_time)) {
      $attendance->start_time = $data['start_time'];
      $attendance->start_time_updater = $updater;
      $attendance->is_direct_start = $isDirect;
    }
    if ($all ||(isset($data['end_time']) && $data['end_time'] != $attendance->end_time)) {
      $attendance->end_time = $data['end_time'];
      $attendance->end_time_updater = $updater;
      $attendance->is_direct_end = $isDirect;
    }
    if ($all ||(isset($data['out_time']) && $data['out_time'] != $attendance->out_time)) {
      $attendance->out_time = $data['out_time'];
      $attendance->out_time_updater = $updater;
    }
    if ($all ||(isset($data['in_time']) && $data['in_time'] != $attendance->in_time)) {
      $attendance->in_time = $data['in_time'];
      $attendance->in_time_updater = $updater;
    }
    if ($all || isset($data['note'])) {
      $attendance->note = isset($data['note']) ? $data['note'] : null;
    }
    $attendance->save();
    return $attendance;
  }

  // TODO: 祝日関係の制御は別クラスがよさそう
  private function getNextWorkingDay($date) {
    $date = $date->clone();
    $holidays = $this->getHolidays($date->year);
    do {
      $date->addDay(1);
    } while(!($date->IsWeekDay() && !$holidays->isHoliday($date) && !$this->isHoliday($date)));

    return $date;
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
}

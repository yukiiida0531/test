<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Yasumi\Yasumi;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Border;
use App\Mail\Webreq\WebreqCardRequested;
use App\Mail\Webreq\WebreqHolidayRequested;
use App\Mail\Webreq\WebreqHolidayDeleted;
use App\Mail\Webreq\WebreqTardyRequested;
use App\Mail\Webreq\WebreqTardyDeleted;
use App\Mail\Webreq\WebreqTravelRequested;
use App\Mail\Webreq\WebreqTravelDeleted;
use App\Mail\Webreq\WebreqRemoteRequested;
use App\Mail\Webreq\WebreqRemoteDeleted;
use App\HolidayWebreq;
use App\TardyWebreq;
use App\CardWebreq;
use App\TravelWebreq;
use App\RemoteWebreq;
use App\Leave;
use App\User;
use App\Holiday;
use App\BaseTime;
use App\MonthlyReport;
use App\DailyReport;
use ReportService;

class WebRequestService
{
  private $holidaysDataset = [];

  /**
   * ユーザの部下の本日のWeb申請を取得
   * @param  [type] $userId [description]
   * @param  [type] $role   [description]
   * @return [type]         [description]
   */
  public function getWebreqOfToday($userId, $role) {
    Log::debug('getWebreqOfToday:', ['$userId' => $userId, '$role' => $role]);

    $user = User::find($userId);
    $userIds = $user->getAllSubordinateIds();
    $userIds[] = $userId;

    $today = Carbon::today()->format('Y-m-d');

    $holidayWebreqs = HolidayWebreq::whereDate('start_date', '<=', $today)
      ->whereDate('end_date', '>=', $today);
    if ($role!='system') {
      $holidayWebreqs = $holidayWebreqs->where(function($q) use($userIds, $user) {
        $q->whereIn('user_id', $userIds);

        if ($user->work_place == 1) {
          $q->orWhereHas('user', function($q) {
            $q->where('work_place', '1');
          });
        }
      });
    }
    $holidayWebreqs = $holidayWebreqs->with('user')
    ->get();

    $tardyWebreqs = TardyWebreq::whereDate('date', $today);
    if ($role!='system') {
      $tardyWebreqs = $tardyWebreqs->where(function($q) use($userIds, $user) {
        $q->whereIn('user_id', $userIds);
        if ($user->work_place == 1) {
          $q->orWhereHas('user', function($q) {
            $q->where('work_place', '1');
          });
        }
      });
    }
    $tardyWebreqs = $tardyWebreqs->with('user')
      ->get();

    $travelWebreqs = TravelWebreq::whereDate('start_date', '<=', $today)
      ->whereDate('end_date', '>=', $today);
    if ($role!='system') {
      $travelWebreqs = $travelWebreqs->where(function($q) use($userIds, $user) {
        $q->whereIn('user_id', $userIds);
        if ($user->work_place == 1) {
          $q->orWhereHas('user', function($q) {
            $q->where('work_place', '1');
          });
        }
      });
    }
    $travelWebreqs = $travelWebreqs->with('user')
      ->get();

    $remoteWebreqs = RemoteWebreq::whereDate('remote_date', '=', $today);
    if ($role!='system') {
      $remoteWebreqs = $remoteWebreqs->where(function($q) use($userIds, $user) {
        $q->whereIn('user_id', $userIds);

        if ($user->work_place == 1) {
          $q->orWhereHas('user', function($q) {
            $q->where('work_place', '1');
          });
        }
      });
    }
    $remoteWebreqs = $remoteWebreqs->with('user')
    ->get();



    $holidayWebreqData = [];
    foreach($holidayWebreqs as $webreq) {
      $holidayWebreq = [];
      $holidayWebreq['type'] = config('common.holiday_type')[$webreq->type]['name'];
      $holidayWebreq['name'] = $webreq->user->name;
      $holidayWebreq['note'] = config('common.holiday_class')[$webreq->class] .' ';
      if (in_array($webreq->user_id, $userIds)) {
        $holidayWebreq['note'] .= $webreq->note;
      }
      $holidayWebreqData[] = $holidayWebreq;
    }

    $tardyWebreqData = [];
    foreach($tardyWebreqs as $webreq) {
      $tardyWebreq = [];
      $tardyWebreq['type'] = config('common.tardy_type')[$webreq->type];
      $tardyWebreq['name'] = $webreq->user->name;
      $tardyWebreq['note'] = $webreq->start_time.'～'.$webreq->end_time.' ';
      if (in_array($webreq->user_id, $userIds)) {
        $tardyWebreq['note'] .= $webreq->note;
      }
      $tardyWebreqData[] = $tardyWebreq;
    }

    $travelWebreqData = [];
    foreach($travelWebreqs as $webreq) {
      $travelWebreq = [];
      $travelWebreq['type'] = '出張';
      $travelWebreq['name'] = $webreq->user->name;
      $travelWebreq['note'] = $webreq->destination.' ('.config('pref')[$webreq->prefecture].')';
      $travelWebreqData[] = $travelWebreq;
    }

    $remoteWebreqData = [];
    foreach($remoteWebreqs as $webreq) {
      $remoteWebreq = [];
      $remoteWebreq['type'] = '在宅勤務';
      $remoteWebreq['name'] = $webreq->user->name;
      $remoteWebreq['note'] = '';
      if (in_array($webreq->user_id, $userIds)) {
        $remoteWebreq['note'] .= $webreq->note;
      }
      $remoteWebreqData[] = $remoteWebreq;
    }

    $dataset = [
      'holiday' => $holidayWebreqData,
      'tardy' => $tardyWebreqData,
      'travel' => $travelWebreqData,
      'remote' => $remoteWebreqData,
    ];

    return $dataset;
  }

  public function getHolidayWebreq($id) {
    $webreq = HolidayWebreq::find($id);
    return $webreq;
  }

  public function getTardyWebreq($id) {
    $webreq = TardyWebreq::find($id);
    return $webreq;
  }

  public function getCardWebreq($id) {
    $webreq = CardWebreq::find($id);
    return $webreq;
  }

  public function getTravelWebreq($id) {
    $webreq = TravelWebreq::find($id);
    return $webreq;
  }

  public function getRemoteWebreq($id) {
    $webreq = RemoteWebreq::find($id);
    return $webreq;
  }

  /**
   * 休暇申請一覧取得
   * @param  [type]  $data     [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function getHolidayWebreqs($data, $pageSize=0) {
    $model = HolidayWebreq::withTrashed();
    if (isset($data['date1'])) {
      $model = $model->whereDate('end_date', '>=', $data['date1']);
    }
    if (isset($data['date2'])) {
      $model = $model->whereDate('start_date', '<=', $data['date2']);
    }
    if (isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data) {
        $q->where('dept_id', $data['dept']);
      });
    }
    if (isset($data['employee'])) {
      $model = $model->where('user_id', $data['employee']);
    }
    if (isset($data['type'])) {
      $model = $model->where('type', $data['type']);
    }
    $model = $model->with('user');
    $model = $model->orderBy('code', 'desc');
    $webreqs = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $webreqs;
  }

    /**
   * 休暇申請一覧Export
   *
   * @param array $param
   */
  public function exportHolidayWebrequest($webreqs) {
    

    // テンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/holidaywebrequest.xlsx'));
    $sheet = $spreadsheet->getSheetByName("休暇申請");
    $baseSheet = clone $sheet;
    $startRow = $currentRow = 2;

    foreach($webreqs as $request) {
      $isDeleted =  ($request->is_deleted)  ? '取消' : '有効';
      $user = $request->user;
      $startTime = $endTime = '';
      if ($request->class == 2 ||$request->class == 3) {
        $startTime = ' '.$request->start_time;
        $endTime = ' '.$request->end_time;
      }
      $type = config('common.holiday_type')[$request->type]['name'];
      if ($type == '欠勤') $type = '欠勤届';
      $userName = $user->group_company_id.' '.$user->employee_code.' '.$user->last_name.'　'.$user->first_name;
      $acquisitionPeriod = $request->start_date.$startTime.' ～ '.$request->end_date.$endTime;
      if($request->type==2&&isset($request->substitute_holiday_work)) {
        $edit = '振替日:'.substr($request->substitute_holiday_work,5,2).'/'.substr($request->substitute_holiday_work,8,2).' ';
      } else {
        $edit = '';
      }
      $note = str_replace(PHP_EOL,' ',$request->note); // 改行除去
      
      $currentColumn=1; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $isDeleted); // 状態
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $request->code); // 管理コード
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $userName); // 社員名
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $type); // 申請内容
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $acquisitionPeriod); // 取得期間
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $edit.$note); // 事由
      //　行番号加算
      $currentRow++;
    }
    $currentRow--;
    // 罫線設定
    $sheet->getStyle('A'.$startRow.':F'.$currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN); 

    // ダウンロードファイル名
    $fileName = config('common.file.holidaywebrequest.name');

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





  /**
   * 休暇申請一覧取得（帳票出力用）
   * 休暇の開始時間と終了時間を付与する
   * @param  [type] $data [description]
   * @return [type]       [description]
   */
  public function getHolidayWebreqsWithTimes($data) {
    $webreqs = $this->getHolidayWebreqs($data);

    foreach($webreqs as $webreq) {
      if ($webreq->class == 2 || $webreq->class == 3) {
        $baseTime = BaseTime::where('user_id', $webreq->user_id)
          ->whereDate('started_date', '<=', $webreq->start_date)
          ->whereDate('ended_date', '>=', $webreq->end_date)
          ->first();

        if ($webreq->class == 2) {
          $webreq->start_time = $baseTime->start_time;
          $webreq->end_time = $baseTime->am_end_time;
        } else {
          $webreq->start_time = $baseTime->pm_start_time;
          $webreq->end_time = $baseTime->end_time;
        }
      }
    }
    return $webreqs;
  }

  /**
   * 遅刻・早退申請一覧取得
   * @param  [type]  $data     [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function getTardyWebreqs($data, $pageSize=0) {
    $model = TardyWebreq::withTrashed();
    if (isset($data['date1'])) {
      $model = $model->whereDate('date', '>=', $data['date1']);
    }
    if (isset($data['date2'])) {
      $model = $model->whereDate('date', '<=', $data['date2']);
    }
    if (isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data) {
        $q->where('dept_id', $data['dept']);
      });
    }
    if (isset($data['employee'])) {
      $model = $model->where('user_id', $data['employee']);
    }
    if (isset($data['type'])) {
      $model = $model->where('type', $data['type']);
    }
    $model = $model->with('user');
    $model = $model->orderBy('code', 'desc');
    $webreqs = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $webreqs;
  }

  public function getCardWebreqs($data, $pageSize=0) {
    $model = CardWebreq::withTrashed();
    if (isset($data['receipt_date1'])) {
      $model = $model->whereDate('receipt_date', '>=', $data['receipt_date1']);
    }
    if (isset($data['receipt_date2'])) {
      $model = $model->whereDate('receipt_date', '<=', $data['receipt_date2']);
    }
    if (isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data) {
        $q->where('dept_id', $data['dept']);
      });
    }
    if (isset($data['employee'])) {
      $model = $model->where('user_id', $data['employee']);
    }
    $model = $model->with('user');
    $model = $model->orderBy('code', 'desc');
    $webreqs = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $webreqs;
  }

  public function getTravelWebreqs($data, $pageSize=0) {
    $model = TravelWebreq::withTrashed();
    if (isset($data['start_date1'])) {
      $model = $model->whereDate('start_date', '>=', $data['start_date1']);
    }
    if (isset($data['start_date2'])) {
      $model = $model->whereDate('start_date', '<=', $data['start_date2']);
    }
    if (isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data) {
        $q->where('dept_id', $data['dept']);
      });
    }
    if (isset($data['employee'])) {
      $model = $model->where('user_id', $data['employee']);
    }
    if (isset($data['type'])) {
      $model = $model->where('type', $data['type']);
    }
    $model = $model->with('user');
    $model = $model->orderBy('code', 'desc');
    $webreqs = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $webreqs;
  }

    /**
   * 在宅勤務申請一覧取得
   * @param  [type]  $data     [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function getRemoteWebreqs($data, $pageSize=0) {
    $model = RemoteWebreq::withTrashed();
    if (isset($data['date1'])) {
      $model = $model->whereDate('remote_date', '>=', $data['date1']);
    }
    if (isset($data['date2'])) {
      $model = $model->whereDate('remote_date', '<=', $data['date2']);
    }
    if (isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data) {
        $q->where('dept_id', $data['dept']);
      });
    }
    if (isset($data['employee'])) {
      $model = $model->where('user_id', $data['employee']);
    }
    $model = $model->with('user');
    $model = $model->orderBy('code', 'desc');
    $webreqs = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $webreqs;
  }

  public function getHolidayWebreqsByUserId($userId) {
    $webreqs = HolidayWebreq::withTrashed()
      ->where('user_id', $userId)
      ->with('user')
      ->orderBy('code', 'desc')
      ->paginate(config('common.pageSize'));
    return $webreqs;
  }

  public function getTardyWebreqsByUserId($userId) {
    $webreqs = TardyWebreq::withTrashed()
      ->where('user_id', $userId)
      ->with('user')
      ->orderBy('code', 'desc')
      ->paginate(config('common.pageSize'));
    return $webreqs;
  }

  public function getCardWebreqsByUserId($userId) {
    $webreqs = CardWebreq::where('user_id', $userId)
      ->with('user')
      ->orderBy('code', 'desc')
      ->paginate(config('common.pageSize'));
    return $webreqs;
  }

  public function getTravelWebreqsByUserId($userId) {
    $webreqs = TravelWebreq::withTrashed()
      ->where('user_id', $userId)
      ->with('user')
      ->orderBy('code', 'desc')
      ->paginate(config('common.pageSize'));
    return $webreqs;
  }

  public function getRemoteWebreqsByUserId($userId) {
    $webreqs = RemoteWebreq::withTrashed()
      ->where('user_id', $userId)
      ->with('user')
      ->orderBy('code', 'desc')
      ->paginate(config('common.pageSize'));
    return $webreqs;
  }

  public function registerHolidayWebreqCheck($userId, $data) {
    $startDate = new Carbon($data['start_date']);
    if (is_null($data['end_date'])) {
      $endDate = $startDate; 
    } else {
      $endDate = new Carbon($data['end_date']);
    } 

    if ($this->existsHoliday($startDate, $endDate)) {
      return 'WR_RHW1';
    }

    if ($data['holiday_class'] != 1) {
      if ($data['start_date'] != $data['end_date']) {
        return 'WR_RHW2';
      }
    }

    if ($data['holiday_type'] == 2) {
      $substituteDate = new Carbon($data['substitute_holiday_work']);
      if (!$this->existsHoliday($substituteDate, $substituteDate)) {
        return 'WR_RHW6';
      }
    }

    if ($data['holiday_type']==4) {
      if ($this->checkAvailableDays($startDate, $endDate, $data['max_days'])) {
        return 'WR_RHW4';
      }
    }

    if ($this->checkMonth($startDate, $endDate)) {
      return 'WR_RHW3';
    }

    if ($this->checkDuplicated($userId, $startDate, $endDate,$data['holiday_type'],$data['holiday_class'])) {
      return 'WR_RHW5';
    }

    if ($this->existsLeaveCheck($userId,$data['start_date'],$data['end_date'])) {
      return 'PH_0050';
    } 

    return 'OK';
  }

  private function getNumberOfDays($startDate, $endDate) {
    $years = [];
    for($i = $startDate->year; $i<=$endDate->year; $i++) {
      if (!in_array($i, $years)) {
        $years[] = $i;
      }
    }
  }

  public function registerHolidayWebreq($userId, $data) {
    $today = Carbon::today()->format('Y-m-d');

    $startDate = new Carbon($data['start_date']);
    if (is_null($data['end_date'])) {
      $endDate = $startDate; 
    } else {
      $endDate = new Carbon($data['end_date']);
    } 

    if ($data['holiday_class'] == 1) {
      $numberOfDays = $startDate->diffInDays($endDate) + 1;
    } else {
      $numberOfDays = 0.5;
    }

    $webreq = new HolidayWebreq;
    $webreq->code = $this->createHolidayNumber($today);
    $webreq->user_id = $userId;
    $webreq->request_date = $today;
    $webreq = $this->storeHolidayWebreq($webreq, $data, $numberOfDays);
    return $webreq;
  }
    
  // 2022-01 add start 休暇申請を日報に反映する
  public function registerHolidayWebreqToDailyReport($userId, $data) {

    $startDate = new Carbon($data['start_date']);
    $endDate = new Carbon($data['end_date']);

    $numberOfHolidays = $startDate->diffInDays($endDate) + 1;
    $targetDate = new Carbon($data['start_date']);

    for($i=1; $i<=$numberOfHolidays; $i++) {
      $monthlyReport = $this->getOrCreateMonthlyReport($userId, $targetDate);
      $dailyReport = $this->storeDailyReport($monthlyReport->id, $userId, $targetDate, $data);
      $targetDate = $targetDate->addDay();
    }
  }

  // 2024/12/10 振替休暇の振替元の休日出勤日を日報に反映する
  public function registerSubstituteWebreqToDailyReport($userId, $data) {
    $targetDate = new Carbon($data['substitute_holiday_work']);
    $monthlyReport = $this->getOrCreateMonthlyReport($userId, $targetDate);
    $isSubstitute = 1; // 振替元の判定用フラグ
    $dailyReport = $this->storeDailyReport($monthlyReport->id, $userId, $targetDate, $data, $isSubstitute);
  }
  // 2024/03/21 在宅勤務申請を日報に反映する
  public function registerRemoteWebreqToDailyReport($userId, $remoteDate, $data) {
    $targetDate = new Carbon($remoteDate);
    $monthlyReport = $this->getOrCreateMonthlyReport($userId, $targetDate);
    $dailyReport = $this->storeDailyReport($monthlyReport->id, $userId, $targetDate, $data);
  }

  // 2024/10/01 休業休職申請を日報に反映する
  public function registerLeaveToDailyReport($data) {
    $userId = $data['user_id'];
    $targetDate = new Carbon($data['start_date']);
    $endDate = new Carbon($data['end_date']);
    $prevMonth = 0;

    while ($targetDate <= $endDate ) {
      if ($targetDate->month!=$prevMonth) {
        $monthlyReport = $this->getOrCreateMonthlyReport($userId, $targetDate);
        $prevMonth = $targetDate->month;
      }
      $dailyReport = $this->storeDailyReport($monthlyReport->id, $userId, $targetDate, $data);
      $targetDate = $targetDate->addDay();
    }
  }

  // 2024/10/01 休業休職申請の変更を日報に反映する
  public function updateLeaveToDailyReport($id,$beforeLeave,$data) {
    $userId = $data['user_id'];

    $beforeStartDate = new Carbon($beforeLeave->start_date);
    $beforeEndDate = new Carbon($beforeLeave->end_date);

    $currentStartDate = new Carbon($data['start_date']);
    $currentEndDate = new Carbon($data['end_date']);


    if ($currentStartDate>$beforeEndDate||$currentEndDate<$beforeStartDate) {
      // 旧データ削除
      $this->removeLeavefromDailyReport($userId,$beforeStartDate,$beforeEndDate);
    } else {
      if ($currentStartDate>$beforeStartDate) {
        $this->removeLeavefromDailyReport($userId,$beforeStartDate,$currentStartDate->addDays(-1));
      }
      if ($currentEndDate<$beforeEndDate) {
        $this->removeLeavefromDailyReport($userId,$currentEndDate->addDays(1),$beforeEndDate);
      }
    }

    $this->registerLeaveToDailyReport($data);
  }

  // 2024/10/01 日報データの休業区分をクリアする（変更時）
  public function removeLeaveFromDailyReport($userId,$startDate, $endDate) {
    Log::debug('mng.leaves.removeLeaveFromDailyReport', ['startDate' => $startDate, 'endDate' => $endDate]);
    $prevMonth = 0;
    $targetDate = $startDate;

    while ($targetDate <= $endDate ) {
      if ($targetDate->month!=$prevMonth) {
        $monthlyReport = $this->getMonthlyReport($userId, $targetDate);
        $prevMonth = $targetDate->month;
      }
      
      $dailyReport = DailyReport::where('monthly_report_id',$monthlyReport->id)
        ->where('day',$targetDate->day)
        ->first();
      if ($dailyReport) {
        $dailyReport->leave_type = null;
        $dailyReport->save();  
      }
      $targetDate = $targetDate->addDay();
    }
  }

  // 2022-01 add 月報取得（未登録時はCreate）
  private function getOrCreateMonthlyReport($userId, $targetDate) {
    $monthlyReport = MonthlyReport::firstOrCreate([
      'user_id' => $userId,
      'year' => $targetDate->year,
      'month' => $targetDate->month,
    ]);
    return $monthlyReport;
  }

  // 2022-01 add 日報登録
  private function storeDailyReport($id, $userId, $targetDate, $data, $isSubstitute=0) {
    $dailyReport = DailyReport::firstOrNew([
      'monthly_report_id' => $id,
      'day' => $targetDate->day
    ]);

    if (!$dailyReport->exists) {
      $baseTime = BaseTime::where('user_id', $userId)
      ->where('started_date', '<=', $targetDate)
      ->where('ended_date', '>=', $targetDate)
      ->first();
  
      if (isset($baseTime)) {
        $dailyReport->base_start_time = $baseTime->start_time;
        $dailyReport->base_am_end_time = $baseTime->am_end_time;
        $dailyReport->base_pm_start_time = $baseTime->pm_start_time;
        $dailyReport->base_end_time = $baseTime->end_time;
        $dailyReport->base_break_start_time1 = $baseTime->break_start_time1;
        $dailyReport->base_break_end_time1 = $baseTime->break_end_time1;
        $dailyReport->base_break_start_time2 = $baseTime->break_start_time2;
        $dailyReport->base_break_end_time2 = $baseTime->break_end_time2;
        $dailyReport->base_break_start_time3 = $baseTime->break_start_time3;
        $dailyReport->base_break_end_time3 = $baseTime->break_end_time3;
        $dailyReport->base_break_start_time4 = $baseTime->break_start_time4;
        $dailyReport->base_break_end_time4 = $baseTime->break_end_time4;
        $dailyReport->base_break_start_time5 = $baseTime->break_start_time5;
        $dailyReport->base_break_end_time5 = $baseTime->break_end_time5;
        $dailyReport->base_break_start_time6 = $baseTime->break_start_time6;
        $dailyReport->base_break_end_time6 = $baseTime->break_end_time6;
      } else {
        // baseTime未登録時は、初期値を設定
        $base = config('common.default_base_time');
        
        $dailyReport->base_start_time = $base['start_time'];
        $dailyReport->base_am_end_time = $base['am_end_time'];
        $dailyReport->base_pm_start_time = $base['pm_start_time'];
        $dailyReport->base_end_time = $base['end_time'];
        if (!empty($base['break_start_time1_h'])) {
          $dailyReport->base_break_start_time1 =  $base['break_start_time1_h'].':'.$base['break_start_time1_m'];
          $dailyReport->base_break_end_time1 = $base['break_end_time1_h'].':'.$base['break_end_time1_m'];
        } else {
          $dailyReport->base_break_start_time1 = $dailyReport->base_break_end_time1 = null;
        }
        if (!empty($base['break_start_time2_h'])) {
          $dailyReport->base_break_start_time2 = $base['break_start_time2_h'].':'.$base['break_start_time2_m'];
          $dailyReport->base_break_end_time2 = $base['break_end_time2_h'].':'.$base['break_end_time2_m'];
        } else {
          $dailyReport->base_break_start_time2 = $dailyReport->base_break_end_time2 = null;
        }
        if (!empty($base['break_start_time3_h'])) {
          $dailyReport->base_break_start_time3 = $base['break_start_time3_h'].':'.$base['break_start_time3_m'];
          $dailyReport->base_break_end_time3 = $base['break_end_time3_h'].':'.$base['break_end_time3_m'];
        } else {
          $dailyReport->base_break_start_time3 = $dailyReport->base_break_end_time3 = null;
        }
        if (!empty($base['break_start_time4_h'])) {
          $dailyReport->base_break_start_time4 = $base['break_start_time4_h'].':'.$base['break_start_time4_m'];
          $dailyReport->base_break_end_time4 = $base['break_end_time4_h'].':'.$base['break_end_time4_m'];
        } else {
          $dailyReport->base_break_start_time4 = $dailyReport->base_break_end_time4 = null;
        }
        if (!empty($base['break_start_time5_h'])) {
          $dailyReport->base_break_start_time5 = $base['break_start_time5_h'].':'.$base['break_start_time5_m'];
          $dailyReport->base_break_end_time5 = $base['break_end_time5_h'].':'.$base['break_end_time5_m'];
        } else {
          $dailyReport->base_break_start_time5 = $dailyReport->base_break_end_time5 = null;
        }
        if (!empty($base['break_start_time6_h'])) {
          $dailyReport->base_break_start_time6 = $base['break_start_time6_h'].':'.$base['break_start_time6_m'];
          $dailyReport->base_break_end_time6 = $base['break_end_time6_h'].':'.$base['break_end_time6_m'];
        } else {
          $dailyReport->base_break_start_time6 = $dailyReport->base_break_end_time6 = null;
        }
      }
    }

    if (isset($data['holiday_type'])) {
      if ($isSubstitute==0) {
        // 休暇申請時
        switch($data['holiday_type']) {
          case 1 :  // 有給休暇
            $dailyReport->paid_holiday_class = $data['holiday_class'];
            break;
          case 2 :  // 振替休暇
            $dailyReport->toil_holiday_class = $data['holiday_class'];
            break;
          case 3 :  // 特別休暇
            $dailyReport->special_holiday_class = $data['holiday_class'];
            break;
          case 4 :  // 慶弔休暇
            $dailyReport->condolence_holiday_class = $data['holiday_class'];
            break;
          case 9 :  // 欠勤
            $dailyReport->absence_holiday_class = $data['holiday_class'];
            break;
          default:
        }
      } else {
        // 振替休暇の振替元休日出勤日
        if ($isSubstitute==1&&$data['holiday_type']==2) {
          $dailyReport->exists_substitute = 1;
        }
      }
    } else {
      // 在宅勤務申請時
      if (isset($data['request_type'])) {
        $dailyReport->remote = $data['request_type'];
      } else {
        // 休業申請時
        if (isset($data['leave_type'])) {
          $dailyReport->leave_type = $data['leave_type'];
        }
      }
    }

    if (!$dailyReport->exists) {
      $dailyReport->save();
    } else {
      $dailyReport->save();
      // 日報が存在する時、時間を再計算する
      $dailyReport = ReportService::updateDailyReportsByWebRequest($userId,$dailyReport);
    }
    return $dailyReport;
  }

  // 2022-01 add start 休暇申請を日報に反映する
  public function deleteHolidayWebreqFromDailyReport($webReq) {

    $startDate = new Carbon($webReq->start_date);
    $endDate = new Carbon($webReq->end_date);

    $numberOfHolidays = $startDate->diffInDays($endDate) + 1;
    $targetDate = new Carbon($webReq->start_date);
    $userId = $webReq->user_id;

    for($i=1; $i<=$numberOfHolidays; $i++) {
      $monthlyReport = $this->getMonthlyReport($userId, $targetDate);
      if (isset($monthlyReport)) {
          $dailyReport = $this->updateDailyReport($monthlyReport->id, $userId, $targetDate, $webReq);
          $targetDate = $targetDate->addDay();
      }
    }
  }

  // 2022-01 add 月報取得
  private function getMonthlyReport($userId, $targetDate) {
    $monthlyReport = MonthlyReport::where('user_id', $userId)
    ->where('year', $targetDate->year)
    ->where('month', $targetDate->month)
    ->first();

    return $monthlyReport;
  }

  // 2022-01 add 日報登録
  private function updateDailyReport($id, $userId, $targetDate, $webReq) {
    $dailyReport = DailyReport::where('monthly_report_id',$id)
      ->where('day',$targetDate->day)
      ->first();

    if (isset($dailyReport)) {
      switch($webReq->type) {
        case 1 :  // 有給休暇
          $dailyReport->paid_holiday_class = null;
          break;
        case 2 :  // 振替休暇
          $dailyReport->toil_holiday_class = null;
          break;
        case 3 :  // 特別休暇
          $dailyReport->special_holiday_class = null;
          break;
        case 4 :  // 慶弔休暇
          $dailyReport->condolence_holiday_class = null;
          break;
        case 9 :  // 欠勤
          $dailyReport->absence_holiday_class = null;
          break;
        default:
      }

      $dailyReport->save();

      if (empty($dailyReport->start_time) && empty($dailyReport->end_time)&& empty($dailyReport->out_time)&& empty($dailyReport->in_time)) {
        return $dailyReport;
      } else {
        // 始業時間、終業時間、外出時間、入出時間がある場合に時刻再計算する
        $dailyReport = ReportService::updateDailyReportsByWebRequest($userId,$dailyReport);
        return $dailyReport;
      }
    }
  }
  // 2024-12 add start 振替休暇の振替元休日出勤日の日報の振替有無をクリアする
  public function deleteSubstituteWebreqFromDailyReport($userId,$substituteDate) {

    $targetDate = new Carbon($substituteDate);
    $monthlyReport = $this->getMonthlyReport($userId, $targetDate);
    if (isset($monthlyReport)) {
      $dailyReport = DailyReport::where('monthly_report_id',$monthlyReport->id)
      ->where('day',$targetDate->day)
      ->first();
      if (isset($dailyReport)) {
        $dailyReport->exists_substitute = null;
        $dailyReport->save();
      }
    }
  }

  // 2022-01 add start 在宅勤務申請休暇申請を日報に反映する
  public function deleteRemoteWebreqFromDailyReport($userId,$remoteDate) {

    $targetDate = new Carbon($remoteDate);
    $monthlyReport = $this->getMonthlyReport($userId, $targetDate);
    if (isset($monthlyReport)) {
      $dailyReport = DailyReport::where('monthly_report_id',$monthlyReport->id)
      ->where('day',$targetDate->day)
      ->first();
      if (isset($dailyReport)) {
        $dailyReport->remote = null;
        $dailyReport->save();
      }
    }
  }

  public function registerTardyWebreq($userId, $data) {
    $today = Carbon::today()->format('Y-m-d');

    $webreq = new TardyWebreq;
    $webreq->code = $this->createTardyNumber($today);
    $webreq->user_id = $userId;
    $webreq->request_date = $today;
    $webreq = $this->storeTardyWebreq($webreq, $data);
    return $webreq;
  }

  public function registerCardWebreq($userId, $data) {
    $today = Carbon::today()->format('Y-m-d');

    $webreq = new CardWebreq;
    $webreq->code = $this->createCardNumber($today);
    $webreq->user_id = $userId;
    $webreq->request_date = $today;
    $webreq = $this->storeCardWebreq($webreq, $data);
    return $webreq;
  }

  public function registerTravelWebreq($userId, $projectDetailId, $data) {
    $today = Carbon::today()->format('Y-m-d');

    $webreq = new TravelWebreq;
    $webreq->code = $this->createTravelNumber($today);
    $webreq->user_id = $userId;
    $webreq->request_date = $today;
    $webreq->project_detail_id = $projectDetailId;
    $webreq = $this->storeTravelWebreq($webreq, $data);
    return $webreq;
  }
  public function registerRemoteWebreqCheck($userId, $data) {
    $remoteDate = Carbon::parse($data['remote_date']);
    // 二重申請チェック
    if ($this->existRemoteRequest($userId, $remoteDate)) {
      return 'WR_RRW6';
    }
    // 締切時刻
    if ($this->checkDeadlineTime($remoteDate)) {
      return 'WR_RRW1';
    }
    // 締切時刻
    if ($this->checkClosingDay($remoteDate)) {
      return 'WR_RRW7';
    }

    // 休日チェック
    // if ($this->existsHoliday($remoteDate, $remoteDate)) {
    //   return 'WR_RRW2';
    // }
    // 休日申請チェック
    // if ($this->existHolidayRequest($userId, $remoteDate)) {
    //   return 'WR_RRW5';
    // }
    // ２営業日連続チェック
    // if ($this->checkConsecutive($userId, $remoteDate)) {
    //   return 'WR_RRW3';
    // }

    // 週取得日数チェック
    // if ($this->checkWeeklyRemoteRequests($userId, $remoteDate)) {
    //   return 'WR_RRW8';
    // }

    return 'OK';
  }

  public function getWorkingDay($date,$addDay=1) {
    return  $this->getNextWorkingDay($date,$addDay);

  }
  public function registerRemoteWebreq($userId, $data) {
    $today = Carbon::today()->format('Y-m-d');

    $webreq = new RemoteWebreq;
    $webreq->code = $this->createRemoteNumber($today);
    $webreq->user_id = $userId;
    $webreq->request_date = $today;
    $webreq = $this->storeRemoteWebreq($webreq, $data);
    return $webreq;
  }

  public function deleteHolidayWebreq($id) {
    $webreq = $this->getHolidayWebreq($id);
    $webreq->delete();
    return $webreq;
  }

  public function deleteTardyWebreq($id) {
    $webreq = $this->getTardyWebreq($id);
    $webreq->delete();
    return $webreq;
  }

  public function deleteTravelWebreq($id) {
    $webreq = $this->getTravelWebreq($id);
    $webreq->delete();
    return $webreq;
  }
  public function deleteRemoteWebreq($id,$requestType=0) {

    if($requestType==1) {
      $webreq = $this->getRemoteWebreq($id);
      $webReq->request_type = 1;
      $webReq->save();
    }
    $webreq = $this->getRemoteWebreq($id);
    $webreq->delete();
    return $webreq;
  }

  /**
   * 月次Web申請リスト取得
   *
   * @param array $userId
   * @param string $startDate
   * @param string $endDate
   */
  public function getMonthlyWebreq($userId, $startDate, $endDate) {
    $date = $startDate->clone();

    $data = [];
    do {
      $dataset = [];
      $holidayWebreqs = HolidayWebreq::where('user_id', $userId)
        ->whereDate('start_date', '<=', $date)
        ->whereDate('end_date', '>=', $date)
        ->get();

      foreach($holidayWebreqs as $request) {
        $holidayData['class'] = $request->class;
        $holidayData['note'] = $request->note;
        $holidayData['substitute_holiday_work'] = $request->substitute_holiday_work;
        $dataset['holiday'][$request->type] = $holidayData;
      }

      $tardyWebreqs = TardyWebreq::where('user_id', $userId)
        ->whereDate('date', $date)
        ->get();

      $tardyData = [];
      foreach($tardyWebreqs as $request) {
        $tardyData['start_time'] = $request->start_time;
        $tardyData['end_time'] = $request->end_time;
        $tardyData['note'] = $request->note;
        $dataset['tardy'][$request->type] = $tardyData;
      }

      $data[$date->day] = $dataset;

      if ($date->diffInDays($endDate)==0) break;
      $date->addDay();
    } while(true);
    return $data;
  }


  private function createMailAddress($users) {
    $addresses = [];
    foreach($users as $user) {
      $addresses[] = ['name' => $user->name, 'email' => $user->email];
    }
    return $addresses;
  }

  /**
   * 名刺申請メール送信
   * @param  CardWebreq $webreq [description]
   * @return [type]             [description]
   */
  public function sendWebreqCardRequestedMail(CardWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');

    $to = array_merge($to, $toPresident, $toWebreq, $toSystem);
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];

    // 名刺申請管理者にメール送信
    if (null != config('common.webreq_card_mail_address')) {
      $cc = array_merge($cc, config('common.webreq_card_mail_address'));
    }

    Mail::to($to)->cc($cc)->send(new WebreqCardRequested($webreq));
  }

  /**
   * 休暇申請メール送信
   * @param  HolidayWebreq $webreq [description]
   * @return [type]                [description]
   */
  public function sendWebreqHolidayRequestedMail(HolidayWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    Mail::to($to)->cc($cc)->send(new WebreqHolidayRequested($webreq));
  }

  /**
   * 休暇申請取消メール送信
   * @param  HolidayWebreq $webreq [description]
   * @return [type]                [description]
   */
  public function sendWebreqHolidayDeletedMail(HolidayWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    $bcc = config('common.system_mail_address');
    Mail::to($to)->cc($cc)->send(new WebreqHolidayDeleted($webreq));
  }

  /**
   * 遅刻・早退申請メール送信
   * @param  TardyWebreq $webreq [description]
   * @return [type]              [description]
   */
  public function sendWebreqTardyRequestedMail(TardyWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    Mail::to($to)->cc($cc)->send(new WebreqTardyRequested($webreq));
  }

  /**
   * 遅刻・早退申請取消メール送信
   * @param  TardyWebreq $webreq [description]
   * @return [type]              [description]
   */
  public function sendWebreqTardyDeletedMail(TardyWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    Mail::to($to)->cc($cc)->send(new WebreqTardyDeleted($webreq));
  }

  /**
   * 旅費・仮払申請メール送信
   * @param  TravelWebreq $webreq [description]
   * @return [type]               [description]
   */
  public function sendWebreqTravelRequestedMail(TravelWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    Mail::to($to)->cc($cc)->send(new WebreqTravelRequested($webreq));
  }

  /**
   * 旅費・仮払申請取消メール送信
   * @param  TravelWebreq $webreq [description]
   * @return [type]               [description]
   */
  public function sendWebreqTravelDeletedMail(TravelWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    Mail::to($to)->cc($cc)->send(new WebreqTravelDeleted($webreq));
  }

  /**
   * 在宅勤務申請メール送信
   * @param  RemoteWebreq $webreq [description]
   * @return [type]                [description]
   */
  public function sendWebreqRemoteRequestedMail(RemoteWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    Mail::to($to)->cc($cc)->send(new WebreqRemoteRequested($webreq));
  }

  /**
   * 在宅勤務申請取消メール送信
   * @param  RemoteWebreq $webreq [description]
   * @return [type]                [description]
   */
  public function sendWebreqRemoteDeletedMail(RemoteWebreq $webreq) {
    $allBosses = $webreq->user->getAllBosses();
    $to = $this->createMailAddress($allBosses);
    $toPresident = $this->getPresident();
    $toWebreq = config('common.webreq_mail_address');
    $toSystem = config('common.system_mail_address');
    $to = array_merge($to, $toPresident, $toSystem, $toWebreq );
    $cc = [['name' => $webreq->user->name, 'email' => $webreq->user->email]];
    Mail::to($to)->cc($cc)->send(new WebreqRemoteDeleted($webreq));
  }

  private function getPresident() {
    // return []; // 何もせず空を返却
    // $president[] = User::where('flow_rank','=',3)->first();
    $president[] = User::where('id','=',7)->first(); // ★海津社長固定であることに注意
    $mailTo = $this->createMailAddress($president);
    return $mailTo;
  }
  private function storeHolidayWebreq(HolidayWebreq $webreq, $data, $numberOfDays) {
    $webreq->type = $data['holiday_type'];
    $webreq->class = ($data['holiday_type'] == 1 || $data['holiday_type'] == 2) ? $data['holiday_class'] : 1;
    $webreq->start_date = $data['start_date'];
    $webreq->end_date = isset($data['end_date']) ? $data['end_date'] : $data['start_date'];
    $webreq->number_of_days = $numberOfDays;
    $webreq->note = $data['note'];
    if ($data['holiday_type']==2) {
      $webreq->substitute_holiday_work =  $data['substitute_holiday_work'];
    }
    if ($data['holiday_type']==4) {
      $webreq->request_class =  $data['request_class'];
      $webreq->date_of_occurence =  $data['date_of_occurence'];
      $webreq->relationship =  $data['relationship'];
    }
    $webreq->save();
    return $webreq;
  }

  private function storeTardyWebreq(TardyWebreq $webreq, $data) {
    $webreq->public_type = $data['public_type'];
    $webreq->type = $data['tardy_type'];
    $webreq->date = $data['date'];
    $webreq->start_time = $data['start_time'];
    $webreq->end_time = $data['end_time'];
    $webreq->note = $data['note'];
    $webreq->save();
    return $webreq;
  }

  private function storeCardWebreq(CardWebreq $webreq, $data) {
    $webreq->number_of_cards = $data['number_of_cards'];
    $webreq->receipt_date = $data['receipt_date'];
    $webreq->note = $data['note'];
    $webreq->group_company_id = $data['group_company_id'];
    $webreq->email = $data['email'];
    $webreq->position = $data['position'];
    $webreq->occupation = $data['occupation'];
    $webreq->save();
    return $webreq;
  }

  private function storeTravelWebreq(TravelWebreq $webreq, $data) {
    $webreq->prefecture = $data['prefecture'];
    $webreq->destination = $data['destination'];
    $webreq->purpose = $data['purpose'];
    $webreq->start_date = $data['start_date'];
    $webreq->end_date = $data['end_date'];
    $webreq->settlement_datetime = $data['settlement_date'].' '.$data['settlement_time'];
    $webreq->note = $data['note'];
    $is_temp_payment = ($data['is_temp_payment'] == 'true');
    $webreq->is_temp_payment = $is_temp_payment;
    if ($is_temp_payment) {
      $webreq->receipt_datetime = $data['receipt_date'].' '.$data['receipt_time'];
      $webreq->temp_payment_price = $data['temp_payment_price'];
    } else {
      $webreq->receipt_datetime = null;
      $webreq->temp_payment_price = null;
    }

    $webreq->save();
    return $webreq;
  }

  private function storeRemoteWebreq(RemoteWebreq $webreq, $data) {
    // $webreq->remote_type = $data['remote_type'];
    $webreq->remote_date = $data['remote_date'];
    $webreq->note = $data['note'];
    if (isset($data['request_type'])) {
      $webreq->request_type = $data['request_type'];
    }
    $webreq->save();
    return $webreq;
  }

  private function createHolidayNumber($targetDate) {
    $date = new Carbon($targetDate);
    $prefix = substr(strval($date->year),2);

    $latestWebreq = HolidayWebreq::withTrashed()
      ->where('code', 'like', "{$prefix}%")
      ->orderBy('code', 'desc')
      ->first();

    $nextNumber = ($latestWebreq == null) ? 1 : intval(substr($latestWebreq->code, 2, 4))+1;

    return $prefix.sprintf('%04d', $nextNumber);
  }

  private function createTardyNumber($targetDate) {
    $date = new Carbon($targetDate);
    $prefix = substr(strval($date->year),2);

    $latestWebreq = TardyWebreq::withTrashed()
      ->where('code', 'like', "{$prefix}%")
      ->orderBy('code', 'desc')
      ->first();

    $nextNumber = ($latestWebreq == null) ? 1 : intval(substr($latestWebreq->code, 2, 4))+1;

    return $prefix.sprintf('%04d', $nextNumber);
  }

  private function createCardNumber($targetDate) {
    $date = new Carbon($targetDate);
    $prefix = substr(strval($date->year),2);

    $latestWebreq = CardWebreq::withTrashed()
      ->where('code', 'like', "{$prefix}%")
      ->orderBy('code', 'desc')
      ->first();

    $nextNumber = ($latestWebreq == null) ? 1 : intval(substr($latestWebreq->code, 2, 4))+1;

    return $prefix.sprintf('%04d', $nextNumber);
  }

  private function createTravelNumber($targetDate) {
    $date = new Carbon($targetDate);
    $prefix = substr(strval($date->year),2);

    $latestWebreq = TravelWebreq::withTrashed()
      ->where('code', 'like', "{$prefix}%")
      ->orderBy('code', 'desc')
      ->first();

    $nextNumber = ($latestWebreq == null) ? 1 : intval(substr($latestWebreq->code, 2, 4))+1;

    return $prefix.sprintf('%04d', $nextNumber);
  }

  private function createRemoteNumber($targetDate) {
    $date = new Carbon($targetDate);
    $prefix = substr(strval($date->year),2);

    $latestWebreq = RemoteWebreq::withTrashed()
      ->where('code', 'like', "{$prefix}%")
      ->orderBy('code', 'desc')
      ->first();

    $nextNumber = ($latestWebreq == null) ? 1 : intval(substr($latestWebreq->code, 2, 4))+1;

    return $prefix.sprintf('%04d', $nextNumber);
  }


  private function checkMonth($date1, $date2) {
    if (($date1->year!=$date2->year)||($date1->month!=$date2->month)) {
      return true;
    }
    return false;
  }

  private function checkAvailableDays($date1, $date2, $days) {
    if (($date1->diffInDays($date2)+1) > $days) {
      return true;
    }
    return false;
  }

  private function checkDuplicated($userId, $date1, $date2, $holidayType,$holidayClass) {
    // 全日の場合
    if ($holidayClass==1) {
      $exists = HolidayWebreq::where('user_id',$userId)
      ->where('start_date','<=',$date2)
      ->where('end_date','>=',$date1)
      ->exists();

    } else {
      // 半休の場合（半休の場合、日ごとで申請する）
      $exists = HolidayWebreq::where('user_id',$userId)
        ->where('start_date','<=',$date2)
        ->where('end_date','>=',$date1)
        ->whereIn('class',[1,$holidayClass])
        ->exists();
    }
    if ($exists) {
      return true;
    }
    return false;
  }

  private function checkMourning($date0,$date1) {
    if ($date0>$date1) { 
      return true;
    }
    return false;

  }
  // 申請日が翌営業日の場合、１５時以降の申請はエラー
  private function checkDeadlineTime($targetDate) {
    $today = Carbon::today();
    $time = Carbon::now()->format('Hi');
    $nextWorkingDate = $this->getNextWorkingDay($today);

    $holidays = $this->getHolidays($today->year);

    if ($targetDate==$nextWorkingDate) {
        if ($time>=config('common.remote_deadline_time')) {
          return true;
        } else {
          if ($today->IsWeekEnd() || $holidays->isHoliday($today) || $this->isHoliday($today)) {
            return true;
          }
        }
    }
    return false;

  }
  // 翌営業日以前の申請はエラー（15時以降は、翌々営業日以前）
  private function checkClosingDay($targetDate) {
    $targetDate = $targetDate->format('Y-m-d');

    $today = Carbon::today();
    $time = Carbon::now()->format('Hi');
    $nextWorkingDate = $this->getNextWorkingDay($today);
    if ($time>=config('common.remote_deadline_time')) {
      $nextWorkingDate = $this->getNextWorkingDay($nextWorkingDate);
    }
    $nextWorkingDate = $nextWorkingDate->format('Y-m-d');

    if ($targetDate<$nextWorkingDate) {
        return true;
    }
    return false;
  }

  // 前後営業日の在宅勤務申請チェック
  private function checkConsecutive($userId,$targetDate) {
    $prevWorkingDate = $this->getNextWorkingDay($targetDate,-1);
    $nextWorkingDate = $this->getNextWorkingDay($targetDate);
    $exists = RemoteWebreq::where('user_id',$userId)
    ->whereIn('remote_date',[$prevWorkingDate,$nextWorkingDate])
    ->exists();

    if ($exists) {
        return true;
    }
    return false;

  }

  // 休暇申請チェック
  private function existHolidayRequest($userId,$targetDate) {
    $exists = HolidayWebreq::where('user_id',$userId)
    ->where('start_date','>=',$targetDate)
    ->where('end_date','<=',$targetDate)
    ->exists();

    if ($exists) {
        return true;
    }
    return false;

  }

  // 在宅勤務申請チェック
  private function existRemoteRequest($userId,$targetDate) {
    $exists = RemoteWebreq::where('user_id',$userId)
    ->where('remote_date','=',$targetDate)
    ->exists();

    if ($exists) {
        return true;
    }
    return false;

  }

  // 週合計の在宅勤務申請日数をチェック
  private function checkWeeklyRemoteRequests($userId,$targetDate) {
    $currentDay = Carbon::parse($targetDate);
    $currentDay->startOfWeek();//週の開始日（月曜日）取得
    $startDay = Carbon::parse($currentDay); 
    $currentDay->addDays(6);  //週の終わり（日曜日）取得
    $endDay = $currentDay;

    $startDay = $startDay->format('Y-m-d');
    $endDay = $endDay->format('Y-m-d');

    $requestCounts = RemoteWebreq::where('user_id',$userId)
      ->where('remote_date','>=',$startDay)
      ->where('remote_date','<=',$endDay)
      ->count();

    if ($requestCounts>=2) {
        return true;
    }
    return false;
  }

  // 休業休職登録チェック
  private function existsLeaveCheck($userId,$startDate,$endDate) {

    $model = Leave::where('user_id',$userId);
    $model = $model->where(function($q) use ($startDate,$endDate) {
      $q->where(function($q) use ($startDate) {
        $q->where('start_date','<=',$startDate)
          ->where('end_date','>=',$startDate);
      })->orWhere(function($q) use ($endDate) {
        $q->where('start_date','<=',$endDate)
          ->where('end_date','>=',$endDate);
      });
    });
      Log::debug('existsLeaveCheck', ['sql' => $model->toSql()]);
    $exists = $model->exists();
    return $exists;
  }    

  private function existsHoliday($date1, $date2) {
    if($date1->year != $date2->year) {
      Log::warning('services.webrequest.existsHoliday: year not matched ');
      return true;
    }

    $holidays = $this->getHolidays($date1->year);

    // 祝日判定
    $holidaysInBetweenDays = $holidays->between(
      \DateTime::createFromFormat('m/d/Y', $date1->format('m/d/Y')),
      \DateTime::createFromFormat('m/d/Y', $date2->format('m/d/Y'))
    );

    if (count($holidaysInBetweenDays) > 0) {
      Log::warning('services.webrequest.existsHoliday: holiday exists (Yasumi)');
      return true;
    }

    // 休業日判定
    $exists = Holiday::whereDate('date', '>=', $date1)
      ->whereDate('date', '<=', $date2)
      ->exists();

    if ($exists) {
      Log::warning('services.webrequest.existsHoliday: holiday exists (Holiday)');
      return true;
    }

    //土日判定
    $date = $date1->clone();
    do {
      if (!$date->IsWeekDay()) {
        Log::warning('services.webrequest.existsHoliday: holiday exists (Weedend)');
        return true;
      }

      // 土日なら処理を抜ける
      if ($date->diffInDays($date2)==0) break;

      // 翌日へ
      $date = $date->addDay();
    } while(true);

    return false;
  }


  /**
   * 指定日数の営業日を取得する
   * @param  [date] $targetDate 基準日
   * @param  [string] $term   日数
   * @return [date] $targetDate 
   */
  public function getBusinessDate($targetDate,$term) {
    $startYear = $targetDate->year;
    $holidays = Yasumi::create('Japan', $startYear, 'ja_JP');
    $i=1;
    while ($i <= $term) {
      $targetDate = $targetDate->addDay();
      if ($targetDate->year>$startYear) {
        $holidays = Yasumi::create('Japan', $targetDate->year, 'ja_JP');
      }
      if (!$targetDate->isWeekDay()) continue;
      if ($holidays->isHoliday($targetDate)) continue;
      if ($this->isHoliday($targetDate)) continue;
      $i++;
    }
    return $targetDate;
  }

  // 在宅勤務申請画面の在宅勤務日初期値取得
  public function getDefaultWorkingDay() {
    $today = Carbon::today();
    $holidays = $this->getHolidays($today->year);

    if ($today->IsWeekDay() && !$holidays->isHoliday($today) && !$this->isHoliday($today)){
      $date1 = $this->getNextWorkingDay($today);
      $date2 = $this->getNextWorkingDay($date1);
    } else {
      $date1 = $this->getNextWorkingDay($today);
      $date1 = $this->getNextWorkingDay($date1);
      $date2 = $date1->clone();
    }
    $time = Carbon::now()->format('Hi');

    if ($time>=config('common.remote_deadline_time')) {
      return $date2;
    } else {
      return $date1;
    }
  }

  // TODO: 祝日関係の制御は別クラスがよさそう
  private function getNextWorkingDay($date,$addDay=1) {
    $date = $date->clone();
    $year = $date->year;
    $holidays = $this->getHolidays($date->year);

    do {
      $date->addDay($addDay);
      if($date->year!=$year) {
        $holidays = $this->getHolidays($date->year);
      }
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

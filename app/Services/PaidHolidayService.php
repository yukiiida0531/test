<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;
use Yasumi\Yasumi;
use App\Mail\Paidholiday\Taken5daysChecked;
use App\GroupCompany;
use App\Holiday;
use App\MonthlyReport;
use App\DailyReport;
use App\PaidHoliday;
use App\User;
use App\GrantedDay;
use App\HolidayWebreq;

use App\Dept;

class PaidHolidayService
{
  public function getEmptyPaidHoliday() {
    return new PaidHoliday;
  }

  public function getPaidHoliday($id) {
    $paidholiday = PaidHoliday::find($id);
    return $paidholiday;
  }

  // 有給休暇管理台帳取得（対象社員のすべて）
  public function getPaidHolidayByUserId($id) {
    $paidholidays = PaidHoliday::where('user_id','=',$id)->orderBy('granted_date','desc');
    
    $paidholidays = $paidholidays->get();
    return $paidholidays;
  }

  // 有給休暇管理台帳取得（指定日が適用期間）
  public function getPaidHolidayOfEffectiveDate($userId,$date) {
    $paidholiday = PaidHoliday::where('user_id','=',$userId)
                                ->where('effective_start_date','<=',$date)
                                ->where('effective_end_date','>=',$date)
                                ->first();
    return $paidholiday;
  }
  // 有給休暇管理台帳取得（指定日以降すべて）
  public function getPaidHolidaysAfterStartDate($userId,$date) {
    $paidholidays = PaidHoliday::where('user_id','=',$userId)
                                ->where('effective_end_date','>=',$date)
                                ->orderBy('granted_date','asc')
                                ->get();
    return $paidholidays;
  }
  // 有給休暇管理台帳取得（１件取得）
  public function getPaidHolidaysFirstStartDate($userId,$date) {
    $paidholidays = PaidHoliday::where('user_id','=',$userId)
                                ->where('effective_end_date','>=',$date)
                                ->orderBy('granted_date','asc')
                                ->first();
    return $paidholidays;
  }
  // 有給休暇管理台帳取得（付与日）
  public function getPaidHolidayByGrantedDate($userId,$date) {
    $paidholiday = PaidHoliday::where('user_id','=',$userId)
                                ->where('granted_date','=',$date)
                                ->first();
    return $paidholiday;
  }
  /**
   * 有給休暇管理台帳更新チェック
   *
   * @param array $data
   */
  public function updatePaidHolidayCheck($id) {
    if($this->getPaidHoliday($id)) {
      return "OK";
    }
  }

  /**
   * 有給休暇管理台帳更新
   *
   * @param string $id (user_id)
   * @param array $data
   */
  public function updatePaidHoliday($id,$data) {

    $paidHoliday = $this->getPaidHoliday($id);
    $userId = $paidHoliday->user_id;
    $effectiveEndDate = new Carbon($paidHoliday->effective_end_date);
    $nextStartDate = $effectiveEndDate->addDay();

    $paidHoliday->granted_days = $data['granted_days']; // 付与日数
    $paidHoliday->carryover_days = $data['carryover_days']; // 繰越日数
    $paidHoliday->beginning_days = $data['granted_days'] + $data['carryover_days']; // 期首日数
    $paidHoliday->used_days = $data['used_days']; // 繰越日数
    $paidHoliday->left_days = $paidHoliday->beginning_days - $paidHoliday->used_days; // 期末日数

    if ($paidHoliday->left_days>$paidHoliday->granted_days) {
      $paidHoliday->lost_days = $paidHoliday->left_days - $paidHoliday->granted_days; // 時効予定
      $paidHoliday->next_carryover_days = $paidHoliday->granted_days; // 繰越予定
    } else {
      $paidHoliday->lost_days = 0;  // 時効予定
      $paidHoliday->next_carryover_days = $paidHoliday->left_days; // 繰越予定
    }

    $nextCarryoverDays = $paidHoliday->next_carryover_days;
    $paidHoliday->note = $data['note'];
    
    $paidHoliday->save();

    $this->updatePaidHolidaysForCarryover($userId,$nextStartDate,$nextCarryoverDays);
  }

  /**
   * 有給休暇管理台帳更新（出勤率）
   *
   * @param string $id (user_id)
   * @param array $data
   */
  public function updatePaidHolidayOfAttendanceRate($id,$data) {

    $paidHoliday = $this->getPaidHoliday($id);
    $paidHoliday->total_working_days = $data['total_working_days'];
    $paidHoliday->attendance_days = $data['attendance_days'];    
    if (isset($data['note'])) { 
      $paidHoliday->note = $data['note'];
    }
    $paidHoliday->save();

  }

  /**
   * 有給休暇管理台帳確定（出勤率手動確定）
   *
   * @param string $id (user_id)
   * @param array $data
   */
  public function confirmedPaidHolidayByManual($id,$data) {

    $paidHoliday = $this->getPaidHoliday($id);
    //　手動確定（確定区分＝4）
    $grantedPaidHoliday = $this->grantPaidHoliday($paidHoliday,1);
    $paidHoliday->confirmed_class = 4;
    $paidHoliday->is_created = 1;
    $paidHoliday->save();
  }

  // 有給休暇管理台帳更新（指定日以降の繰越を変更し、再計算する）
  private function updatePaidHolidaysForCarryover($userId,$startDate,$nextCarryoverDays) {

    $paidHolidays = $this->getPaidHolidaysAfterStartDate($userId,$startDate);

    foreach($paidHolidays as $paidHoliday) {
      // 繰越日数
      $paidHoliday->carryover_days = $nextCarryoverDays;
      // 期首日数（付与日数＋繰越日数）
      $paidHoliday->beginning_days = $paidHoliday->granted_days + $paidHoliday->carryover_days;
      // 残り日数（期首日数－消化日数）
      $paidHoliday->left_days = $paidHoliday->beginning_days - $paidHoliday->used_days;
      // 消滅日数
      if ( $paidHoliday->left_days>$paidHoliday->granted_days) {
        $paidHoliday->lost_days = $paidHoliday->left_days - $paidHoliday->granted_days;
      } else {
        $paidHoliday->lost_days = 0;
      }
      // 次期繰越日数
      $paidHoliday->next_carryover_days = $paidHoliday->left_days - $paidHoliday->lost_days;
      $nextCarryoverDays = $paidHoliday->next_carryover_days;
      // 更新
      $paidHoliday->save();
    }
  }

  // 有給休暇管理台帳再計算処理
  private function convertPaidHoliday($data) {

    (int)$grantedDays = isset($data['granted_days']) ? $data['granted_days'] : 0;
    (int)$carryoverDays = isset($data['carryover_days']) ? $data['carryover_days'] : 0;
    (int)$usedDays = isset($data['used_days']) ? $data['used_days'] : 0;

    $beginningDays = $grantedDays + $carryoverDays; // 期首日数
    $leftDays = $beginningDays - $usedDays; // 期末日数

    if ($leftDays > $grantedDays) {
      $lostDays = $leftDays - $grantedDays; // 時効予定
      $nextCarryoverDays = $grantedDays; // 繰越予定
    } else {
      $lostDays = 0; // 時効予定
      $nextCarryoverDays = $leftDays; // 繰越予定
    }

    $data = [];
    $data['granted_days'] = $grantedDays; // 付与日数
    $data['carryover_days'] = $carryoverDays; // 繰越日数
    $data['beginning_days'] = $beginningDays; // 期首日数
    $data['used_days'] = $usedDays; // 消化日数
    $data['left_days'] = $leftDays; // 期末日数
    $data['lost_days'] = $lostDays; // 時効日数
    $data['next_carryover_days'] = $nextCarryoverDays; // 次期繰越日数
    return $data;
  }

  /**
   * 有給休暇管理台帳一覧取得
   * @param  [type]  $data     [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function getPaidHolidays($data=null, $pageSize=0) {

    $baseDate = isset($data['base_date']) ? new Carbon($data['base_date']) : new Carbon(now());
    $baseDate = $baseDate->format('Y-m-d');

    $model = PaidHoliday::select('paid_holidays.*')
      ->join('users','paid_holidays.user_id','=','users.id')
      ->where('effective_start_date','<=',$baseDate)
      ->where('effective_end_date','>=',$baseDate)
      ->whereHas('User',function ($q) use ($baseDate){
            $q->whereNull('assumed_date')
              ->orWhere('assumed_date','>',$baseDate);
            });

    // 所属会社
    if (isset($data['group_company_id'])) {
      $model = $model->whereHas('User', function($q) use($data){
      $q->where('group_company_id',$data['group_company_id']);
      });
    }
    
    // 部署
    if (isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data){
        $q->where('dept_id',(int)$data['dept']);
      });
    }

    if (isset($data['employee'])) {
      $model = $model->where('user_id', $data['employee']);
    } else {
      $model = $model->whereHas('User',function ($q) use ($baseDate){
        $q->whereNull('deleted_at')
          ->orWhere('deleted_at','>',$baseDate);
      });
    }
    // 消化日数
    if (isset($data['used_days1'])) {
      $model = $model->where('used_days','>=', $data['used_days1']);
    }
    if (isset($data['used_days2'])) {
      $model = $model->where('used_days','<=', $data['used_days2']);
    }
    // 残り日数
    if (isset($data['left_days1'])) {
      $model = $model->where('left_days','>=', $data['left_days1']);
    }
    if (isset($data['left_days2'])) {
      $model = $model->where('left_days','<=', $data['left_days2']);
    }

    // // 確定区分
    // if (isset($data['confirmed_class'])) {
    //   $model = $model->where('confirmed_class','=', $data['confirmed_class']);
    // }

    $model = $model->orderBy('employee_code','asc')->with('user');
    $paidHolidays = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $paidHolidays;
  }
  /**
   * 有給休暇管理台帳Excel出力
   *
   * @param string $id
   */
  public function exportList($id) {
    // 有給休暇管理台帳取得
    $paidHoliday = $this->getPaidHoliday($id);
    $paidHolidays = $this->getPaidHolidayByUserId($paidHoliday->user_id);

    // 稟議書のテンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/paidholiday.xlsx'));
    $sheet = $spreadsheet->getSheetByName("有給休暇管理台帳");
    $baseSheet = clone $sheet;

    $today = new Carbon();
    $sheet->setCellValue('M1','作成日：'.$today->format('Y年n月j日')); // 現在の日付

    $sheet->setCellValue('A4',sprintf('%04d',$paidHoliday->user->employee_code)); // 社員コード
    $sheet->setCellValue('B4',$paidHoliday->user->name); // 社員名
    $sheet->setCellValue('D4',$paidHoliday->user->dept->name); // 所属
    $sheet->setCellValue('F4',$paidHoliday->user->groupCompany->name); // 所属
    $sheet->setCellValue('H4',config('common.employee_statuses')[$paidHoliday->user->status]); // 雇用形態
    $sheet->setCellValue('A6',date('Y年n月j日',strtotime($paidHoliday->user->hire_date)));  // 入社日
    $sheet->setCellValue('B6',$paidHoliday->months); // 勤続月数

    $year  = floor($paidHoliday->months / 12);
    $month = $paidHoliday->months % 12;
    $workingYearMonth = $year.'年'.$month.'ヶ月';
    $sheet->setCellValue('D6',$workingYearMonth); // 勤続月数
    $sheet->setCellValue('F6',date('Y年n月j日',strtotime($paidHoliday->granted_date)));
    $sheet->setCellValue('H6',$paidHoliday->used_days); // 消化日数
    $sheet->setCellValue('J6',$paidHoliday->left_days); // 残日数

    // 明細
    $startRow = $row = 9;
    foreach($paidHolidays as $detail) {
      $sheet->setCellValue('A'.$row, date('Y年n月j日',strtotime($detail->granted_date)));
      $sheet->setCellValue('B'.$row, $detail->months); // 勤続月数
      $sheet->setCellValue('C'.$row, $detail->granted_days); // 付与日数
      $sheet->setCellValue('D'.$row, $detail->carryover_days); // 前期繰越
      $sheet->setCellValue('E'.$row, $detail->beginning_days); // 期首日数
      $sheet->setCellValue('F'.$row, $detail->used_days); // 消化日数
      $sheet->setCellValue('G'.$row, $detail->left_days); // 期末日数
      $sheet->setCellValue('H'.$row, $detail->lost_days); // 時効消滅
      $sheet->setCellValue('I'.$row, $detail->next_carryover_days); // 次期繰越
      $sheet->setCellValue('J'.$row, $detail->total_working_days); // 全労働日数
      $sheet->setCellValue('K'.$row, $detail->attendance_days); // 勤務日数
      $sheet->setCellValue('L'.$row, $detail->attendance_rate); // 出勤率
      $sheet->setCellValue('M'.$row, $detail->note); // 備考
      $row ++;
    }

    for($i=$row;$i<=60;$i++) {
      $sheet->getRowDimension($i)->setVisible(false); // 非表示
    }

    // ダウンロードファイル名
    $fileName = '有給休暇管理台帳_('.sprintf('%04d', $paidHoliday->user->employee_code).')'.$paidHoliday->user->name.'.xlsx';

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
   * 有給申請時の有給残チェック
   *
   * @param string $userId
   */
  public function registerHolidayWebreqCheck($user, $data) {
    // 変数定義
    $userId = $user->id;
    $holidayType = $data['holiday_type'];
    $holidayClass = $data['holiday_class'];
    $startDate = new Carbon($data['start_date']);
    $endDate = new Carbon($data['end_date']);
    $numberOfDays = $startDate->diffInDays($endDate)+1;
    $today = Carbon::today();
    $hireDate = new Carbon($user->hire_date);

    $after3Months = $hireDate->copy()->addMonths(3);
    Log::debug('registerHolidayWebreqCheck', ['hireDate' => $hireDate,'$after3Months' => $after3Months]);

    if($user->status==1&&$today<$after3Months)  {
      return 'PH_0060';
    }



    $todayPaidHoliday = $this->getPaidHolidayOfEffectiveDate($userId,$today);

    // 取得開始日の有給休暇管理台帳取得
    $startPaidHoliday = $this->getPaidHolidayOfEffectiveDate($userId,$startDate);

    // 有休付与前での申請チェック
    if (!$todayPaidHoliday&&!$startPaidHoliday) {
      $firstPaidHoliday = $this->getPaidHolidaysFirstStartDate($userId,$startDate);
      if($firstPaidHoliday&&$firstPaidHoliday->is_advance==1) {
        return 'PH_0040';
      }
    }
    
    if (!$startPaidHoliday) {
      return 'PH_0010';
    }

    if($todayPaidHoliday&&$todayPaidHoliday->granted_date<$startPaidHoliday->granted_date) {
      if($todayPaidHoliday->attendance_rate<80) {
        return 'PH_0030';
      }
    }

    // 有給休暇管理台帳なし
    if (!$startPaidHoliday) return 'PH_0010';

    // 半休取得チェック
    if ($startPaidHoliday->is_advance==0||$startPaidHoliday->user->status==2) {
      if (in_array($holidayClass,[2,3])) {
        if ($startPaidHoliday->left_days>= 0.5) {
          return 'OK';
        } else {
          return 'PH_0020';
        }
      }
 
    } else {
      if (in_array($holidayClass,[2,3])) {
        if ($startPaidHoliday->used_days<= 1.5) {
          return 'OK';
        } else {
          return 'PH_0020';
        }
      }
    }

    // 取得終了日≦適用終了日【期をまたがない場合】
    $startEffectiveEndDate = new Carbon($startPaidHoliday->effective_end_date);

    if ($endDate<=$startEffectiveEndDate) {
      if ($startPaidHoliday->is_advance==0||$startPaidHoliday->user->status==2) {
        if ($startPaidHoliday->left_days >= $numberOfDays) {
          return 'OK';
        } else {
          return 'PH_0020';
        }
      } else {
        if ((2-$startPaidHoliday->used_days) >= $numberOfDays) {
          return 'OK';
        } else {
          return 'PH_0020';
        }
      }
    }

    // 取得終了日の有給休暇管理台帳取得【期を跨ぐ場合】
    $endPaidHoliday = $this->getPaidHolidayOfEffectiveDate($userId,$endDate);

    // 有給休暇管理台帳なし
    if (!$endPaidHoliday) return 'PH_0010';

    $targetDate = $startDate;
    $startLeftDays = $startPaidHoliday->left_days;
    $endLeftDays = $endPaidHoliday->left_days;

    $endEffectiveStartDate = new Carbon($endPaidHoliday->effective_start_date);

    // 取得開始日から取得終了日まで繰り返す
    while ($targetDate <= $endDate) {
      if ($targetDate<=$startEffectiveEndDate) {
          $startLeftDays--;
          if ($startPaidHoliday->is_advance==0&&$startLeftDays<0) return 'PH_0020';
          if ($startPaidHoliday->user->status==2&&$startLeftDays<0) return 'PH_0020';
          if ($startPaidHoliday->is_advance==1&&$startLeftDays<-2) return 'PH_0020';//2日前借り可能
      } else {
        if ($targetDate>=$endEffectiveStartDate) {
          $endLeftDays--;
          if ($endLeftDays<0) return 'PH_0020';
        }
      }

      $targetDate = $targetDate->addDay();
    }
    return 'OK';
  }



/**
   * 有給休暇管理台帳に１１月以降の有給申請をを更新する   *
   * @param string $userId
   */
  public function addHolidayRequests() {
    // 変数定義
    $webReqs = HolidayWebreq::where('start_date','>=','2024-11-01')
                            ->where('type','=',1)
                            ->get();

    foreach($webReqs as $webReq) {
      $userId = $webReq->user_id;
      $data = [];
      $data['holiday_type'] = $webReq->type;
      $data['holiday_class'] = $webReq->class;
      $data['start_date'] = $webReq->start_date;
      $data['end_date'] = $webReq->end_date;
      Log::debug('addHolidayRequests', ['userId' => $userId,'data' => $data]);
      $this->updateHolidayWebreqToPaidHoliday($userId, $data);
    }
  }

  /**
   * 有給申請時に有給休暇管理台帳を更新する   *
   * @param string $userId
   */
  public function updateHolidayWebreqToPaidHoliday($userId, $data, $mode=null) {
    // 変数定義
    $holidayType = $data['holiday_type'];
    $holidayClass = $data['holiday_class'];
    $startDate = new Carbon($data['start_date']);
    $endDate = new Carbon($data['end_date']);
    $numberOfDays = $startDate->diffInDays($endDate)+1;

    // 取得開始日の有給休暇管理台帳取得
    $startPaidHoliday = $this->getPaidHolidayOfEffectiveDate($userId,$startDate);
    $startEffectiveEndDate = new Carbon($startPaidHoliday->effective_end_date);
    $nextEffectiveDate = $startEffectiveEndDate->copy()->addDay();
    $userId = $startPaidHoliday->user_id;
    // 半休取得
    if (in_array($holidayClass,[2,3])) {
      $usedDays1 = 0.5;
      $usedDays2 = 0;
    } else {
      // 現在の有給休暇管理台帳の適用期間内
      if ($endDate<=$startEffectiveEndDate) {
        $usedDays1 = $numberOfDays;
        $usedDays2 = 0;
      } else {
        $usedDays1 = $startDate->diffInDays($startEffectiveEndDate)+1;
        $usedDays2 = $numberOfDays - $usedDays1;
      }
    }

    // 削除時はマイナス値に変換
    if ($mode=='DELETE') {
      $usedDays1 = $usedDays1 * (-1);
      $usedDays2 = $usedDays2 * (-1);
    }

    // 有給取得開始日以降の有給休暇管理台帳を取得
    $paidHolidays = $this->getPaidHolidaysAfterStartDate($userId,$startDate);
    $loopCount = 0;
    $prevLeftDays = 0;

    foreach($paidHolidays as $paidHoliday) {
      $loopCount++;
      // 1回目　当年度の消化数をセット
      if ($loopCount==1) {
        $paidHoliday->used_days += $usedDays1;
      } else {
      // 2回目　次年度の消化数をセット
        if ($loopCount==2) {
          $paidHoliday->used_days += $usedDays2;
        }
      }
      if ($loopCount>1) {
        $paidHoliday->carryover_days = $prevLeftDays;
      }
      // 期首日数＝付与日数＋繰越日数
      $paidHoliday->beginning_days = $paidHoliday->granted_days + $paidHoliday->carryover_days;
      // 期末日数＝期首日数＋消化日数
      $paidHoliday->left_days = $paidHoliday->beginning_days - $paidHoliday->used_days;
      // 時効消滅
      if ( $paidHoliday->left_days>$paidHoliday->granted_days) {
        $paidHoliday->lost_days = $paidHoliday->left_days - $paidHoliday->granted_days;
      } else {
        $paidHoliday->lost_days = 0;
      }
      // 次期繰越日数
      $paidHoliday->next_carryover_days = $paidHoliday->left_days - $paidHoliday->lost_days;
      $prevLeftDays = $paidHoliday->next_carryover_days;
      $paidHoliday->save();
    }  
  }

  // 【日次バッチ】出勤率計算
  public function dailyUpdateAttendanceRate($baseDate,$userId='null') {
    // 有給休暇管理台帳取得
    $paidHolidays = PaidHoliday::select('paid_holidays.*')
      ->join('users','paid_holidays.user_id','=','users.id')
      ->where('effective_start_date','<=',$baseDate)
      ->where('effective_end_date','>=',$baseDate)
      ->whereHas('User',function ($q) use ($baseDate){
          $q->whereNull('assumed_date')
            ->orWhere('assumed_date','>',$baseDate);
      });

    if ($userId!='null') {
      $paidHolidays = $paidHolidays->where('user_id','=',$userId);
    }

    $paidHolidays = $paidHolidays->get();

    foreach($paidHolidays as $paidHoliday) {
      $result = $this->calculateAttendanceRate($paidHoliday);
      $paidHoliday->total_working_days = $result['total_working_days'];
      $paidHoliday->attendance_days = $result['attendance_days'];

      if ($paidHoliday->effective_end_date==$baseDate) {
        $paidHoliday->confirmed_class=2; // 仮確定
      }
      $paidHoliday->save();      
    }
  }

  /**
   * 【月次バッチ】出勤率自動確定
   *
   * @param array $date
   */
  public function monthlyUpdateAttendanceRate($date) {
    // 基準日設定
    $baseDate = new Carbon($date);
    $lastStartDate = $baseDate->copy()->addMonthsNoOverflow(-1)->startOfMonth();
    $lastEndDate = $lastStartDate->copy()->endOfMonth();
    Log::debug('monthlyUpdateAttendanceRate', ['baseDate' => $baseDate,'lastStartDate' => $lastStartDate,'lastEndDate' => $lastEndDate]);

    // 有給休暇管理台帳付与データ作成対象データ抽出
    $paidHolidays = PaidHoliday::select('paid_holidays.*')
                                ->join('users','paid_holidays.user_id','=','users.id')
                                ->where('effective_end_date','>=',$lastStartDate)
                                ->where('effective_end_date','<=',$lastEndDate)
                                ->whereHas('User',function ($q) use ($lastStartDate){
                                  $q->whereNull('assumed_date')
                                    ->orWhere('assumed_date','>',$lastStartDate);
                                  })
                                ->orderBy('user_id','asc')
                                ->orderBy('granted_date','asc')
                                ->get();

    foreach($paidHolidays as $paidHoliday) {
      Log::debug('monthlyUpdateAttendanceRate', ['userId' => $paidHoliday->user_id,'granted_date' => $paidHoliday->granted_date]);

      // 自動計算以外は処理を抜ける
      if ($paidHoliday->user->attendance_calculation!=1) continue; 

      // 有給休暇管理台帳付与処理（自動確定＝3）
      $userId = $paidHoliday->user_id;
      $nextStartDate = $lastEndDate->copy()->addDay();
      $nextCarryoverDays = $paidHoliday->next_carryover_days;

      $result = $this->calculateAttendanceRate($paidHoliday);
      
      $paidHoliday->total_working_days = $result['total_working_days'];
      $paidHoliday->attendance_days = $result['attendance_days'];
      $paidHoliday->confirmed_class = 3;
      $paidHoliday->save();
      // 更新対象データの以降のデータを再計算する
      $this->updatePaidHolidaysForCarryover($userId,$nextStartDate,$nextCarryoverDays);
    }
  }
  /**
   * 全労働日数、出勤日を集計し、集計結果を返却する   *
   * @param model $paidHoliday
   * return $result
   */
  private function calculateAttendanceRate($paidHoliday) {
    // 前借りデータは、開始日＝入社日に設定
    if ($paidHoliday->is_advance==1) {
      $startDate = $paidHoliday->user->hire_date;
    } else {
    // 通常データは、開始日=付与日に設定
      $startDate = $paidHoliday->granted_date;
    }

    $endDate = $paidHoliday->effective_end_date;
    // 全労働日をカウント
    $workingDays = 0;
    $startDate = new Carbon($startDate);
    $endDate = new Carbon($endDate);
    
    $holidayYear = '';
    $currentDate = clone $startDate;
    for ($currentDate=$currentDate;$currentDate<=$endDate;$currentDate->addDay()) {
      if ($holidayYear<>$currentDate->year) {
        $holidays = $this->getHolidays($currentDate->year);
        $holidayYear = $currentDate->year;
      }
      // 平日勤務カウント
      if (($currentDate->IsWeekDay() && !$holidays->isHoliday($currentDate) && !$this->isHoliday($currentDate))) {
        $workingDays++;
      }
    }
    
    // 出勤日をカウント
    $startYear = $startDate->year;
    $startMonth = $startDate->month;
    $endYear = $endDate->year;

    $endMonth = $endDate->month;

    // データ取得
    $model = DailyReport::select('daily_reports.*')
                        ->join('monthly_reports','monthly_reports.id','=','daily_reports.monthly_report_id')
                        ->where('monthly_reports.user_id','=',$paidHoliday->user_id)
                        ->orderBy('monthly_reports.user_id','asc')
                        ->orderBy('monthly_reports.year','asc')
                        ->orderBy('monthly_reports.month','asc')
                        ->orderBy('daily_reports.day','asc');

    if ($startYear==$endYear) {
      $model->whereHas('monthlyReport', function ($q) use ($startYear, $startMonth, $endYear,$endMonth) {
          $q->where(function ($q) use ($startYear, $startMonth) {
              $q->where('year', '=', $startYear)
                ->where('month','>=', $startMonth);
              })
            ->where(function ($q) use ($endYear, $endMonth) {
              $q->where('year', '=', $endYear)
                ->Where('month','<=', $endMonth);
              });
          });
    } else {
        $model->whereHas('monthlyReport', function ($q) use ($startYear, $startMonth, $endYear,$endMonth) {
          $q->where(function ($q) use ($startYear, $startMonth) {
              $q->where('year', '=', $startYear)
                ->where('month','>=', $startMonth);
              })
            ->orWhere(function ($q) use ($endYear, $endMonth) {
              $q->where('year', '=', $endYear)
                ->Where('month','<=', $endMonth);
              });
          });
    }

    $dailyReports = $model->get();

    // 勤務日をカウント
    $holidayYear = '';
    $attendanceDays = 0;
    foreach($dailyReports as $dailyReport) {

      $year = $dailyReport->monthlyReport->year;
      $month = $dailyReport->monthlyReport->month;
      $day  = $dailyReport->day;

      // 祝日カレンダー読み込み
      if ($holidayYear<>$year) {
        $holidays = $this->getHolidays($year);
        $holidayYear = $year;
      }

      $currentDate = Carbon::createMidnightDate($year,$month,$day);
      if ($currentDate>=$startDate&&$currentDate<=$endDate) {
        if (($currentDate->IsWeekDay() && !$holidays->isHoliday($currentDate) && !$this->isHoliday($currentDate))) {
          // 労働時間＞０　or 有休区分≠NULL or 特休区分≠NULL
          if($dailyReport->working_minutes>0||isset($dailyReport->paid_holiday_class)||isset($dailyReport->special_holiday_class)) {
            $attendanceDays++;
          } else {
            //休業休職の出勤カウント
            if (isset($dailyReport->leave_type)) {
                if (config('common.leave_type')[$dailyReport->leave_type]['attendance']=='1') {
                  $attendanceDays++;
                }
            }
            // 振替休日（全日）
            if(isset($dailyReport->toil_holiday_class)) {
              if ($dailyReport->toil_holiday_class==1) {
                $workingDays--;     // 全労働日マイナス１日
              } else {
                $workingDays = $workingDays - 0.5;   // 全労働日マイナス0.5日
              }
            }

          }
        } else {
          // 振替ありの休出は全労働日、出勤日数に加算
          if(isset($dailyReport->exists_substitute)) {
            $workingDays++;     // 全労働日
            $attendanceDays++;  // 出勤日数
          }
        }
      }
    }
    Log::debug('calculateAttendanceRate', ['社員CD' => $paidHoliday->user->employee_code, '全労働日' => $workingDays,'出勤日' => $attendanceDays]);

    $result = [];
    $result['total_working_days'] = $workingDays;
    $result['attendance_days'] = $attendanceDays;
    return $result;
  }
  
  /**
   * 【社員マスタ新規登録時】有給休暇管理台帳（前借データ作成） *
   * @param string $date
   */
  public function registerAdvancePaidHoliday($userId,$date) {
    $hireDate = new Carbon($date);
    $grantedDate = $hireDate->copy()->addMonthsNoOverflow(3);
    $effectiveEndDate = $grantedDate->copy()->addMonthsNoOverflow(3)->addDays(-1);
    $grantedDate->format('Y-m-d');
    $effectiveEndDate->format('Y-m-d');

    $paidHoliday = new PaidHoliday();
    $paidHoliday->user_id = $userId;
    $paidHoliday->effective_start_date = $grantedDate;
    $paidHoliday->effective_end_date = $effectiveEndDate;
    $paidHoliday->granted_date = $grantedDate;
    $paidHoliday->months = 3;
    $paidHoliday->granted_days = 0;
    $paidHoliday->carryover_days = 0;
    $paidHoliday->beginning_days = 0;
    $paidHoliday->used_days = 0;
    $paidHoliday->left_days = 0;
    $paidHoliday->lost_days = 0;
    $paidHoliday->next_carryover_days = 0;
    $paidHoliday->is_advance = 1; // 前借りデータ
    $paidHoliday->save();

  }

  /**
   * 【日次バッチ】次回付与データ作成   *
   * @param string $date
   */
  public function dailyUpdateNextGranted($date=null) {
    Log::debug('dailyUpdateNextGranted', ['date' => $date]);

    // 基準日設定
    if ($date!='null') {
      $baseDate = new Carbon($date);
    } else {
      $baseDate = Carbon::now()->addDays(-1);
    }
    $lastDate = $baseDate->copy()->addDays(-1);
    $baseDate = $baseDate->format('Y-m-d');

    // 有給休暇管理台帳付与データ作成対象データ抽出
    //
    $paidHolidays = PaidHoliday::select('paid_holidays.*')
                                ->join('users','paid_holidays.user_id','=','users.id')
                                ->where('granted_date','<=',$baseDate)
                                ->where('is_created','=',0)
                                ->whereHas('User',function ($q) use ($baseDate){
                                  $q->whereNull('assumed_date')
                                    ->orWhere('assumed_date','>',$baseDate);
                                  })
                                ->orderBy('user_id','asc')
                                ->orderBy('granted_date','asc');

    $paidHolidays = $paidHolidays->get();

    foreach($paidHolidays as $paidHoliday) {
      Log::debug('dailyUpdateNextGranted', ['社員CD' => $paidHoliday->user->employee_code,'付与日' => $paidHoliday->granted_date]);

      // 自動計算以外は処理を抜ける
      if ($paidHoliday->user->attendance_calculation!=1) continue; 

      if ($paidHoliday->is_advance==0) {
        $lastPaidHoliday = $this->getPaidHolidayOfEffectiveDate($paidHoliday->user_id,$lastDate);
        // 前期の出勤率を判定し、当期の付与日数を決定し、台帳を更新する
        $nextPaidHoliday = $this->grantPaidHoliday($lastPaidHoliday,2);  
      }

      // 次期の有給休暇管理台帳付与処理
      $grantedPaidHoliday = $this->grantPaidHoliday($paidHoliday,0);
      $paidHoliday->is_created = 1;
      $paidHoliday->save();
    }
  }

  // 有給休暇管理台帳付与処理
  private function grantPaidHoliday($paidHoliday,$isManual) {

    // 次回付与日数の確定
    $userId = $paidHoliday->user_id;
    $employmentClass = $paidHoliday->user->employment_class;
    $currentGrantedDate = new Carbon($paidHoliday->granted_date);
    $addMonths = ($paidHoliday->is_advance==0) ? 12 : 3 ;

    $nextMonths = $paidHoliday->months + $addMonths;
    $nextGrantedDate = $currentGrantedDate->copy()->addMonthsNoOverflow($addMonths);

    // // 次回付与日が１年後以降の場合、付与はしないで処理を抜ける
    // $deadline = Carbon::today()->addMonthsNoOverflow(12);
    // if ($nextGrantedDate>=$deadline) {
    //   return;
    // }

    $nextEffectiveDate = $nextGrantedDate->copy()->addMonthsNoOverflow(12)->addDays(-1);
    $nextPaidHoliday = $this->getPaidHolidayOfEffectiveDate($userId,$nextGrantedDate);

    if ($paidHoliday->attendance_rate < 80&&$isManual!=0) {
      $grantedDays = 0;
    } else {
      $grantedDays = $this->getGrantedDay($nextGrantedDate,$employmentClass,$nextMonths);
    }

    $data = [];
    $data['granted_days'] = $grantedDays;
    $data['carryover_days'] = $paidHoliday->next_carryover_days;
    $data['used_days'] = ($nextPaidHoliday) ? $nextPaidHoliday->used_days : 0;
    $data = $this->convertPaidHoliday($data);

    if (!$nextPaidHoliday) {
      $nextPaidHoliday = new PaidHoliday();
    }

    $nextPaidHoliday->user_id = $paidHoliday->user_id;
    $nextPaidHoliday->granted_date = $nextGrantedDate;
    $nextPaidHoliday->effective_start_date = $nextGrantedDate;
    $nextPaidHoliday->effective_end_date = $nextEffectiveDate;
    $nextPaidHoliday->months = $nextMonths;
    
    $nextPaidHoliday->granted_days = $data['granted_days'];
    $nextPaidHoliday->carryover_days = $data['carryover_days'];
    $nextPaidHoliday->beginning_days = $data['beginning_days'];
    $nextPaidHoliday->used_days = $data['used_days'];
    $nextPaidHoliday->left_days = $data['left_days'];
    $nextPaidHoliday->lost_days = $data['lost_days'];
    $nextPaidHoliday->next_carryover_days = $data['next_carryover_days'];

    $nextCarryoverDays = $data['next_carryover_days'];
    // 付与データ作成
    $nextPaidHoliday->is_advance = 0;
    $nextPaidHoliday->is_created = 0;
    $nextPaidHoliday->confirmed_class = 1; //未確定
    $nextPaidHoliday->save();
    Log::debug('dailyUpdateNextGranted', ['社員CD' => $nextPaidHoliday->user->employee_code,'付与日' => $nextPaidHoliday->granted_date,'付与日数' => $nextPaidHoliday->granted_days]);

    return $nextPaidHoliday;
  }
 
  private function getGrantedDay($targetDate,$employmentClass,$months) {
    $targetDate =$targetDate->copy()->format('Y-m-d');
    // 該当月数のデータを取得
    $grantedDay = GrantedDay::where('effective_start_date','<=',$targetDate)
                                ->where('effective_end_date','>=',$targetDate)
                                ->where('employment_class','=',$employmentClass)
                                ->where('months','=',$months)
                                ->first();
    // 該当月数のデータが存在しない
    if (!$grantedDay) {
      $grantedDay = GrantedDay::where('effective_start_date','<=',$targetDate)
                                ->where('effective_end_date','>=',$targetDate)
                                ->where('employment_class','=',$employmentClass)
                                ->orderBy('months','desc')
                                ->first();
    }
    if($grantedDay) {
      return $grantedDay->granted_days;
    } else {
      return 0;
    }                   
  }
  // TODO: 祝日関係の制御は別クラスがよさそう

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
  /**
   * 有給休暇年5日取得チェックメール送信
   * 1:  30日前＝＞消化5日未満
   * 2:  60日前＝＞消化4日未満
   * 3:  90日前＝＞消化3日未満
   * 4: 120日前＝＞消化2日未満
   * 5: 150日前＝＞消化1日未満
   * 
   * @param string $month 月数
   */
  public function sendTaken5daysCheckedMail($months,$date) { 
    Log::debug('sendTaken5daysCheckedMail', ['months' => $months,'date' => $date]);
    $date = new Carbon($date);

    $targetDate = $date->copy()->addDays((int)$months*(30))->format('Y-m-d');
    $usedDays = 5 - (int)$months;

    // 対象となる有給休暇管理台帳を取得
    $paidHolidays = PaidHoliday::where('effective_end_date','=',$targetDate)
                              ->where('granted_days','>=',10)
                              ->where('used_days','<=',$usedDays)
                              ->where('is_advance','=',0)
                              ->whereHas('user', function($q){
                                  $q->whereNull('deleted_at');
                              })
                              ->get();
    Log::debug('sendTaken5daysCheckedMail', ['targetDay' => $targetDate]);
    foreach($paidHolidays as $paidHoliday) {
      Log::debug('sendTaken5daysCheckedMail', ['userId' => $paidHoliday->user_id,'granted_date' => $paidHoliday->granted_date,'used_days' => $paidHoliday->used_days]);
      $deadline = New Carbon($paidHoliday->effective_end_date);

      $data = [];
      $data['employee_code'] = $paidHoliday->user->employee_code;
      $data['name'] = $paidHoliday->user->name;
      $data['granted_date'] = $paidHoliday->granted_date;
      $data['granted_days'] = $paidHoliday->granted_days;
      $data['used_days'] = $paidHoliday->used_days;
      $data['left_days'] = 5 - $paidHoliday->used_days;
      $data['deadline'] = $deadline->format('Y-m-d');
      $data['months'] = $months;
      // $employee = User::find($paidHoliday->user_id);
      // if ($employee) {
      //   $toEmployee = $this->convertMailAddress($employee);
      //   array_push($to, $toEmployee);
      // }
 
      $allBosses = $paidHoliday->user->getAllBossesToOfficer();
      $to = $this->createMailAddress($allBosses);
      $cc = config('common.system_mail_address');

      // $ccPresident = $this->getPresident();
      // $cc = array_merge($cc, $ccPresident);

      Mail::to($to)->cc($cc)->send(new Taken5daysChecked($data));
    }
  }

  private function convertMailAddress($user) {
    $address = ['name' => $user->name, 'email' => $user->email];
    return $address;
  }

  private function createMailAddress($users) {
    $addresses = [];
    foreach($users as $user) {
      $addresses[] = ['name' => $user->name, 'email' => $user->email];
    }
    return $addresses;
  }
  private function getPresident() {
    $president[] = User::where('flow_rank','=',3)->first();
    $mailTo = $this->createMailAddress($president);
    return $mailTo;
  }
}
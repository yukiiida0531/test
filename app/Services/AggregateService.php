<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
use App\ProjectTask;
use App\ProjectDetail;
use App\Project;
use App\MonthlyReport;
use App\DailyReport;
use App\Holiday;
use App\User;
use App\GroupCompany;

class AggregateService
{
  /**
   * 作業タスク検索
   *
   * @param array $param
   */
  public function searchProjectTasks($params) {
    // 年月
    $startDate = Carbon::createFromFormat('Ymd', $params['start_year'].$params['start_month'].'01')->startOfMonth();
    $endDate = Carbon::createFromFormat('Ymd', $params['end_year'].$params['end_month'].'01')->endOfMonth();

    // Log::debug('★★exportWorkingReport:', ['startDate' => $startDate,'endDate' => $endDate]);



    $model = ProjectTask::whereDate('started_date', '<=', $endDate)
      ->whereDate('ended_date', '>=', $startDate);

    if (isset($params['group_company'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('group_company_id', $params['group_company']);
      });
    }

    if (isset($params['dept'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('dept_id', $params['dept']);
      });
    }

    if (isset($params['pic'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('id', $params['pic']);
      });
    }

    if (isset($params['project_id'])) {
      $model->whereHas('projectDetail', function($q) use($params) {
        $q->where('project_id', $params['project_id']);
      });
    }

    $tasks = $model->get();
  
    if (!$aggregateMonths = $this->getAggregateMonths($params)) {
      return false;
    }

    return ['tasks' => $tasks, 'months' => $aggregateMonths];
  }

  /**
   * 作業タスク検索(月次)
   *
   * @param array $param
   */
  public function searchMonthlyTasks($params) {

    $data = [];
    $data['start_year'] = $params['monthly_start_year'];
    $data['start_month'] = $params['monthly_start_month'];
    $data['end_year'] = $params['monthly_end_year'];
    $data['end_month'] = $params['monthly_end_month'];
    $data['group_company'] = $params['monthly_group_company'];
    $data['dept'] = $params['monthly_dept'];
    $data['pic'] = $params['monthly_pic'];
    $data['project_id'] = $params['monthly_project_id'];

    if (!$data = $this->searchProjectTasks($data)) {
      return false;
    }

    return $data;
  }

  /**
   * 原価検索
   *
   * @param array $param
   */
  public function searchProjectDetailsForCost($params) {

    $data = [];
    $data['start_year'] = $params['cost_start_year'];
    $data['start_month'] = $params['cost_start_month'];
    $data['end_year'] = $params['cost_end_year'];
    $data['end_month'] = $params['cost_end_month'];
    $data['group_company'] = $params['cost_group_company'];
    $data['dept'] = $params['cost_dept'];
    $data['project_id'] = $params['cost_project_id'];
   
    if (!$aggregateMonths = $this->getAggregateMonths($data)) {
      return false;
    }

    return ['projectDetails' => $this->searchProjectDetials($data), 'months' => $aggregateMonths];
  }

  /**
   * 原価検索(プロジェクト)
   *
   * @param array $param
   */
  public function searchProjectDetailsForProjectCost($params) {

    $data = [];
    $data['start_year'] = $params['project_start_year'];
    $data['start_month'] = $params['project_start_month'];
    $data['end_year'] = $params['project_end_year'];
    $data['end_month'] = $params['project_end_month'];
    $data['company_id'] = $params['project_company_id'];
    $data['company_name'] = $params['project_company_name'];
    $data['project_id'] = $params['project_project_id'];

    if (!$aggregateMonths = $this->getAggregateMonths($data)) {
      return false;
    }

    return ['projects' => $this->searchProjects($data), 'months' => $aggregateMonths];
  }

  private function getAggregateMonths($params) {
    $months = [];

    $startYear = $params['start_year'];
    $startMonth = $params['start_month'];
    $endYear = $params['end_year'];
    $endMonth = $params['end_month'];

    $startDate = Carbon::createFromFormat('Ymd', $startYear.$startMonth.'01')->startOfMonth();
    $endDate = Carbon::createFromFormat('Ymd', $endYear.$endMonth.'01')->startOfMonth();

    if ($startDate->gt($endDate)) {
      return false;
    }

    do {
      $month = ['year' => $startDate->year, 'month' => $startDate->month];
      $months[] = $month;
      $startDate->addMonth();
    } while($startDate->lte($endDate));

    return $months;
  }

  /**
   * プロジェクト詳細検索
   *
   * @param [type] $params
   * @return void
   */
  private function searchProjectDetials($params) {
    // 年月
    // $startDate = Carbon::createFromFormat('Ym', $params['start_year'].$params['start_month'])->startOfMonth();
    // $endDate = Carbon::createFromFormat('Ym', $params['end_year'].$params['end_month'])->endOfMonth();

    // $model = ProjectDetail::whereDate('acceptance_date', '>=', $startDate)
    //           ->whereDate('acceptance_date', '<=', $endDate);
    $startDate = Carbon::createFromDate($params['start_year'], $params['start_month'], 1);
    $endDate = Carbon::createFromDate($params['end_year'], $params['end_month'], 1)->endOfMonth();
    $model = ProjectDetail::whereNull('parent_id');

    $model = $model->where(function($q) use($startDate, $endDate) {
        $q->where(function($q) use($startDate, $endDate) {
          $q->whereDate('started_date', '<=', $endDate)
          ->whereDate('acceptance_date', '>=', $startDate);
        })->orWhere(function($q) use($startDate, $endDate) {
          $toDate = $startDate->clone()->subYear();
          $q->whereNull('acceptance_date')
            ->whereDate('started_date', '<=', $endDate)
            ->whereDate('started_date', '>=', $toDate);
        });
    });

    if (isset($params['group_company'])) {
      $model = $model->whereHas('project', function($q) use($params) {
        $q->where('group_company_id', $params['group_company']);
      });
    }

    if (isset($params['dept'])) {
      // $model = $model->whereHas('representative', function($q) use($params) {
      //   $q->whereHas('dept', function($q) use($params) {
      //     $q->where('dept_id', $params['dept']);
      //   });
      // });
      $model = $model->where('dept_id', $params['dept']);
    }

    if (isset($params['project_id'])) {
      $model = $model->where('project_id', $params['project_id']);
    }

    $projectDetails = $model->orderBy('project_id')->orderBy('detail_number')
      ->with(['project', 'projectBill'])
      ->get();

    return $projectDetails; 

  }

  /**
   * プロジェクト検索
   *
   * @param [type] $params
   * @return void
   */
  private function searchProjects($params) {
    $model = Project::whereHas('projectDetails', function($q) use($params) {
      $startDate = Carbon::createFromDate($params['start_year'], $params['start_month'], 1);
      $endDate = Carbon::createFromDate($params['end_year'], $params['end_month'], 1)->endOfMonth();

      $q->where(function($q) use($startDate, $endDate) {
        $q->where(function($q) use($startDate, $endDate) {
          $q->whereDate('started_date', '<=', $endDate)
          ->whereDate('acceptance_date', '>=', $startDate);
        })->orWhere(function($q) use($startDate, $endDate) {
          $toDate = $startDate->clone()->subYear();
          $q->whereNull('acceptance_date')
            ->whereDate('started_date', '<=', $endDate)
            ->whereDate('started_date', '>=', $toDate);
        });
      });
    });

    if (isset($params['company_id'])) {
      $companyIds = explode(',', $params['company_id']);
      $model->whereIn('company_id', $companyIds);
    }

    if (isset($params['company_name'])) {
      $companyNames = explode(',', $params['company_name']);
      $model->whereHas('company', function($q) use($companyNames) {
      $searchChar = '^';
      $count = count($companyNames);
        foreach($companyNames as $index => $companyName) {
          // $companyName = trim($companyName);
          // if ($index==0) {
          //   $q->where('name', 'like', "%{$companyName}%");
          // } else {
          //   $q->orWhere('name', 'like', "%{$companyName}%");
          // }
          // $q->orWhere('abbreviation', 'like', "%{$companyName}%")
          //   ->orWhere('kana', 'like', "%{$companyName}%");
          $searchChar = $searchChar.str_replace(['*','＊'],'.*',trim($companyName));
          if ( $index + 1 < $count ) {
            $searchChar =  $searchChar.'|';
          }
        }
        $q->whereRaw("name regexp '$searchChar'")
          ->orWhereRaw("abbreviation regexp '$searchChar'")
          ->orWhereRaw("kana regexp '$searchChar'");
      });
    }

    if (isset($params['project_id'])) {
      $projectIds = explode(',', $params['project_id']);
      $searchChar = '^';
      $count = count($projectIds);
      foreach ($projectIds as $index => $value) {
        $searchChar = $searchChar.str_replace('*','.*',$value);
        if ( $index + 1 < $count ) {
          $searchChar =  $searchChar.'|';
        }
      }
      // $model->where('id', $projectIds);
      $model->whereRaw("id regexp '$searchChar'");
    }
    
    $model = $model->with('projectSuppliers');

    $projects = $model->get();

    return $projects;
  }
  /**
   * 社員別労働時間一覧表
   *
   * @param array $param
   */
  public function exportWorkingReport($params) {
    $startYear = $params['report_start_year'];
    $startMonth = $params['report_start_month'];
    $endYear = $params['report_end_year'];
    $endMonth = $params['report_end_month'];
    // Log::debug('★★exportWorkingReport:', ['startYear' => $startYear,'startMonth' => $startMonth, 'endYear' => $endYear,'endMonth' => $endMonth]);


    // データ取得
    $model = MonthlyReport::select('monthly_reports.*')
      ->join('users','monthly_reports.user_id','=','users.id')
      ->orderBy('dept_id','asc')
      ->orderBy('employee_code','asc')
      ->orderBy('year','asc')
      ->orderBy('month','asc');

      if ($startYear==$endYear) {
      $model->where(function ($q) use ($startYear, $startMonth, $endYear,$endMonth) {
        $q->where(function ($q) use ($startYear, $startMonth) {
            $q->where('year', '=', $startYear)
              ->where('month','>=', $startMonth);
            })
          ->Where(function ($q) use ($endYear, $endMonth) {
            $q->where('year', '=', $endYear)
              ->Where('month','<=', $endMonth);
            });
        });
    } else {
      $model->where(function ($q) use ($startYear, $startMonth, $endYear,$endMonth) {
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
    // 所属会社
    if (isset($params['report_group_company'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('group_company_id', $params['report_group_company']);
      });
    }
    // 所属部署
    if (isset($params['report_dept'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('dept_id', $params['report_dept']);
      });
    }
    
  //  Log::debug('★★exportWorkingReport:', ['tosql' => $model->toSql()]);
    $reports = $model->get();
      

    // テンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/aggregateworkingreport.xlsx'));
    $sheet = $spreadsheet->getSheetByName("社員別労働時間一覧表");
    $baseSheet = clone $sheet;

    $currentYear = $startYear;
    $currentMonth = $startMonth;
    $arrayYM = [];
    // 年月
    $currentDate = Carbon::createFromFormat('Ymd', $startYear.$startMonth.'01')->startOfMonth();
    $endDate = Carbon::createFromFormat('Ymd', $endYear.$endMonth.'01')->startOfMonth();

    // Log::debug('★★exportWorkingReport:', ['currentDate' => $currentDate,'endDate' => $endDate]);

    while($currentDate <= $endDate) {
      $arrayYM[] = $currentDate->year.sprintf( '%02d', $currentDate->month);
      $currentDate->addMonth();
    }
    // 帳票初期設定
    $oldEmployeeCode = '';
    $currentRow = $startRow = 4;
    $colCount = 0;  //　有効列数（０時間は除く）
    $defaultRow = 200;

    // ヘッダ設定
    $sheet->setCellValue('A1', $startYear.'年度 社員別労働時間一覧表'); // 帳票タイトル
    $currentMonth = intval($startMonth);
    for($i=1;$i<=12;$i++) {
      if($i<=count($arrayYM)) {
        $sheet->setCellValueByColumnAndRow($i*3+1,2,$currentMonth);     // 月度
      } else {
        $sheet->setCellValueByColumnAndRow($i*3+1,2,' ');     // 月度
      }
      $currentMonth = $currentMonth == 12 ? 1 : $currentMonth + 1;
    }
    foreach($reports as $report) {
      // if ($report->total_working_minutes>0) {
        $oldEmployeeCode = $oldEmployeeCode == '' ? $report->employee_code : $oldEmployeeCode ;
        if ($oldEmployeeCode!=$report->employee_code) {
          if($colCount>0) {
            $sheet->setCellValue('AQ'.$currentRow, '=AN'.$currentRow.'/'.$colCount); // 平均労働時間
            $sheet->setCellValue('AR'.$currentRow, '=AO'.$currentRow.'/'.$colCount); // 平均残業時間
            $sheet->setCellValue('AS'.$currentRow, '=AP'.$currentRow.'/'.$colCount); // 平均日曜出勤
          }
  
          $currentRow++;
          $oldEmployeeCode = $report->employee_code;
          $colCount = 0;
        }
        $sheet->setCellValue('A'.$currentRow, $report->user->dept->name); // 部署名
        $sheet->setCellValue('B'.$currentRow, $report->user->employee_code); // 社員コード
        $sheet->setCellValue('C'.$currentRow, $report->user->name);  //社員名
        $currentYM = $report->year.sprintf( '%02d', $report->month);
        $currentKey = array_search($currentYM , $arrayYM) + 1;

        if ($report->total_working_minutes>0) {
          $weekdayWorkingMinutes = $report->total_working_minutes - $report->total_holiday_working_minutes;
          $legalWorkingMinutes = ($report->weekday_working_days * 8 * 60) - ($report->halfday_working_days * 4 * 60);
          // $overMinutes = ($weekdayWorkingMinutes - $legalWorkingMinutes + $report->total_holiday_working_minutes + $report->total_late_night_over_minutes - $report->total_toil_holiday_minutes)/60; 
          $overMinutes = ($weekdayWorkingMinutes - $legalWorkingMinutes + $report->total_holiday_working_minutes - $report->total_toil_holiday_minutes)/60; 
    
          if ($overMinutes<0) $overMinutes = 0 ;
          $sheet->setCellValueByColumnAndRow($currentKey*3+1,$currentRow,$report->total_working_minutes/60);
          $sheet->setCellValueByColumnAndRow($currentKey*3+2,$currentRow,$overMinutes);
          $sheet->setCellValueByColumnAndRow($currentKey*3+3,$currentRow,$report->total_sunday_working_count);
        }
        if ($report->total_working_minutes>0) $colCount++;
      // }
    }

    if($colCount>0) {
      $sheet->setCellValue('AQ'.$currentRow, '=AN'.$currentRow.'/'.$colCount); // 平均労働時間
      $sheet->setCellValue('AR'.$currentRow, '=AO'.$currentRow.'/'.$colCount); // 平均残業時間
      $sheet->setCellValue('AS'.$currentRow, '=AP'.$currentRow.'/'.$colCount); // 平均日曜出勤
    }
    // 合計欄計算式編集
    for($i=$startRow;$i<=$currentRow;$i++) {
      $formulaSumWorkingTime = '=D'.$i.'+G'.$i.'+J'.$i.'+M'.$i.'+P'.$i.'+S'.$i.'+V'.$i.'+Y'.$i.'+AB'.$i.'+AE'.$i.'+AH'.$i.'+AK'.$i;
      $formulaSumOverTime = '=E'.$i.'+H'.$i.'+K'.$i.'+N'.$i.'+Q'.$i.'+T'.$i.'+W'.$i.'+Z'.$i.'+AC'.$i.'+AF'.$i.'+AI'.$i.'+AL'.$i;
      $formulaSumHolidayWork = '=F'.$i.'+I'.$i.'+L'.$i.'+O'.$i.'+R'.$i.'+U'.$i.'+X'.$i.'+AA'.$i.'+AD'.$i.'+AG'.$i.'+AJ'.$i.'+AM'.$i;
      $sheet->setCellValue('AN'.$i, $formulaSumWorkingTime); // 合計労働時間
      $sheet->setCellValue('AO'.$i, $formulaSumOverTime); // 合計残業時間
      $sheet->setCellValue('AP'.$i, $formulaSumHolidayWork); // 合計日曜出勤
    }
    // 最終行の下線設定
    $borders = $sheet->getStyle('A'.$currentRow.':AS'.$currentRow)->getBorders();
    $borders->getBottom()->setBorderStyle('thin');   // 細線

    // 条件付き書式設定
    $arrColumns = ['E','H','K','N','Q','T','W','Z','AC','AF','AI','AL','AO'];
    for($i=0;$i<13;$i++) {
      // 設定セル範囲
      $range = $arrColumns[$i].$startRow.':'.$arrColumns[$i].$currentRow;
      // 条件付き書式オブジェクト生成
      $objConditional = new Conditional();
      // 条件タイプ:「指定の値を含む」
      $objConditional->setConditionType(Conditional::CONDITION_CELLIS);
      // 比較演算タイプ:「指定の値より大きい」
      $objConditional->setOperatorType(Conditional::OPERATOR_GREATERTHAN);
      // 指定値:「0」⇒ (指定値 ＜ 0)
      if($i<12) {
        $overtimeLimit = config('common.overtime_limit_monthly');
      } else {
        $overtimeLimit = config('common.overtime_limit_annual');
      }
      $objConditional->addCondition($overtimeLimit);
      
      // フォント色:「黒」
      $objConditional->getStyle()->getFont()->getColor()->setARGB(Color::COLOR_BLACK);
      // 背景色:「赤」
      $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(Color::COLOR_RED);
      $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB(Color::COLOR_RED);
      // フォーマット
      $objConditional->getStyle()->getNumberFormat()->setFormatCode('0.0 ');
    
      // セルの既存のスタイルの取得（結果は array で返る）
      $arrConditionalStyles = $sheet->getStyle($range)->getConditionalStyles();
      // 条件付き書式オブジェクト array追加
      array_push($arrConditionalStyles, $objConditional);
      // セル範囲にスタイルの設定
      $sheet->getStyle($range)->setConditionalStyles($arrConditionalStyles);
    }

    // 不要行削除するとデータが消えるので（本番環境のバージョン）、罫線消去に変更
    // $sheet->removeRow($currentRow+1,$defaultRow-$currentRow);
    $currentRow++;
    if ($currentRow<$defaultRow) {
      $borders = $sheet->getStyle('A'.$currentRow.':AS'.$defaultRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_NONE); 
    }
    $sheet->unFreezePane('A1');
    $sheet->freezePane('D4');
    $borders = $sheet->getStyle('A1')->getBorders();  //ダミー
    // ダウンロードファイル名
    $fileName = $startYear.config('common.file.aggregate_working_report.name');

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
   * 社員別勤怠申請集計表
   *
   * @param array $params
   */
  public function exportAttendanceSummary_($params) {
    $startYear = $params['summary_start_year'];
    $startMonth = $params['summary_start_month'];
    $endYear = $params['summary_end_year'];
    $endMonth = $params['summary_end_month'];
    Log::debug('★★check01:', ['startYear' => $startYear,'startMonth' => $startMonth, 'endYear' => $endYear,'endMonth' => $endMonth]);

    $startDate = Carbon::createFromFormat('Ymd', $startYear.sprintf('%02d',$startMonth).'01')->startOfMonth()->format('Y-m-d');
    $endDate = Carbon::createFromFormat('Ymd', $endYear.sprintf('%02d',$endMonth).'01')->endOfMonth()->format('Y-m-d');
    Log::debug('★★check02:', ['startDate' => $startDate,'endDate' => $endDate]);

    // データ取得【欠勤日数】
    $absence = DB::table('holiday_requests')
            ->select(DB::raw('2 as kbn,user_id,left(start_date,7) as ym,0 as paid, sum(number_of_days) as absence,0 as tardy,0 as goout , 0 as early'))
            ->join('users', 'holiday_requests.user_id', '=', 'users.id')
            ->where('start_date','>=',$startDate)
            ->where('end_date','<=',$endDate)
            ->where('type','=',9)
            ->whereNull('holiday_requests.deleted_at')
            ->groupBy('user_id')
            ->groupBy('ym');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $absence = $absence->where('users.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $absence = $absence->where('users.dept_id', $params['summary_dept']);
    }

    // データ取得【遅刻回数】
    $tardy = DB::table('tardy_requests')
            ->select(DB::raw('3 as kbn, user_id, left(date,7) as ym,0 as paid,0 as absence, count(tardy_requests.id) as tardy,0 as goout , 0 as early'))
            ->join('users', 'tardy_requests.user_id', '=', 'users.id')
            ->where('date','>=',$startDate)
            ->where('date','<=',$endDate)
            ->where('public_type','=',2)
            ->where('type','=',1)
            ->whereNull('tardy_requests.deleted_at')
            ->groupBy('user_id')
            ->groupBy('ym');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $tardy = $tardy->where('users.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $tardy = $tardy->where('users.dept_id', $params['summary_dept']);
    }
    // データ取得【外出回数】
    $goout = DB::table('tardy_requests')
            ->select(DB::raw('4 as kbn, user_id, left(date,7) as ym,0 as paid,0 as absence, 0 as tardy, count(tardy_requests.id) as goout, 0 as early'))
            ->join('users', 'tardy_requests.user_id', '=', 'users.id')
            ->where('date','>=',$startDate)
            ->where('date','<=',$endDate)
            ->where('public_type','=',2)
            ->where('type','=',3)
            ->whereNull('tardy_requests.deleted_at')
            ->groupBy('user_id')
            ->groupBy('ym');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $goout = $goout->where('users.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $goout = $goout->where('users.dept_id', $params['summary_dept']);
    }
    // データ取得【早退回数】
    $early = DB::table('tardy_requests')
            ->select(DB::raw('5 as kbn,user_id, left(date,7) as ym,0 as paid,0 as absence, 0 as tardy, 0 as goout, count(tardy_requests.id) as early'))
            ->join('users', 'tardy_requests.user_id', '=', 'users.id')
            ->where('date','>=',$startDate)
            ->where('date','<=',$endDate)
            ->where('public_type','=',2)
            ->where('type','=',2)
            ->whereNull('tardy_requests.deleted_at')
            ->groupBy('user_id')
            ->groupBy('ym');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $early = $early->where('users.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $early = $early->where('users.dept_id', $params['summary_dept']);
    }
    // データ取得【有休日数＋union all】
    $summary = DB::table('holiday_requests')
            ->select(DB::raw('1 as kbn, user_id, left(start_date,7) as ym,sum(number_of_days) as paid,0 as absence,0 as tardy,0 as goout , 0 as early'))
            ->join('users', 'holiday_requests.user_id', '=', 'users.id')
            ->where('start_date','>=',$startDate)
            ->where('end_date','<=',$endDate)
            ->where('type','=',1)
            ->whereNull('holiday_requests.deleted_at')
            ->groupBy('user_id')
            ->groupBy('ym')
            ->unionAll($absence)
            ->unionAll($tardy)
            ->unionAll($goout)
            ->unionAll($early)
      ->orderBy('user_id','asc')
      ->orderBy('ym','asc')
      ->orderBy('kbn','asc');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $summary = $summary->where('users.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $summary = $summary->where('users.dept_id', $params['summary_dept']);
    }

    $model = User::withTrashed()->orderBy('dept_id','asc')->orderBy('employee_code','asc')
             ->leftJoinSub($summary,'summary', function($q) {
              $q->on('users.id', '=', 'summary.user_id');
            })
            ->orderBy('ym','asc')->orderBy('kbn','asc');

    $model = $model->where(function($q) {
      $q->where(function($q) {
        $q->where('users.report_entry','=',1)
          ->whereNull('users.deleted_at');
        })->orWhere(function($q) {
        $q->WhereNotNull('summary.user_id');
      });
    });

    // 所属会社
    if (isset($params['summary_group_company'])) {
      $model = $model->where('users.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $model = $model->where('users.dept_id', $params['summary_dept']);
    }
    Log::debug('★★exportAttendanceSummary:', ['to_sql' => $model->toSql()]);
    $reports = $model->get();
    // dd($reports);
      
    // テンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/aggregateattendancesummary.xlsx'));
    $sheet = $spreadsheet->getSheetByName("社員別勤怠申請集計表");
    $baseSheet = clone $sheet;

    $currentYear = $startYear;
    $currentMonth = $startMonth;
    $arrayYM = [];

    // 年月
    $currentDate = Carbon::createFromFormat('Ymd', $startYear.sprintf('%02d',$startMonth).'01')->startOfMonth();
    $endDate = Carbon::createFromFormat('Ymd', $endYear.sprintf('%02d',$endMonth).'01')->endOfMonth();

    while($currentDate <= $endDate) {
      $arrayYM[] = $currentDate->year.'-'.sprintf( '%02d', $currentDate->month);
      $currentDate->addMonth();
    }
    // 帳票初期設定
    $oldEmployeeCode = '';
    $currentRow = $startRow = 4;
    $colCount = 0;  //　有効列数（０時間は除く）
    $defaultRow = 200;
    $totalStartCol = 4; //合計開始列
    $detailStartCol = 9; //合計開始列

    // ヘッダ設定
    $sheet->setCellValue('A1', $startYear.'年度 社員別勤怠申請集計表'); // 帳票タイトル
    $currentMonth = intval($startMonth);
    for($i=1;$i<=12;$i++) {
      if($i<=count($arrayYM)) {
        if ($i<7) {
          $sheet->setCellValueByColumnAndRow($i*5+4,2,$currentMonth);     // 月度
        } else {
          $sheet->setCellValueByColumnAndRow($i*5+4+5,2,$currentMonth);     // 月度 上期計スキップ
        }
      } else {
        if ($i<7) {
          $sheet->setCellValueByColumnAndRow($i*5+4,2,' ');     // 月度
        } else {
          $sheet->setCellValueByColumnAndRow($i*5+4+5,2,' ');     // 月度　上期計スキップ
        }
      }
      $currentMonth = $currentMonth == 12 ? 1 : $currentMonth + 1;
    }
    foreach($reports as $report) {
        $oldEmployeeCode = $oldEmployeeCode == '' ? $report->employee_code : $oldEmployeeCode ;
        if ($oldEmployeeCode!=$report->employee_code) {
          $currentRow++;
          $oldEmployeeCode = $report->employee_code;
          $colCount = 0;
        }
        $sheet->setCellValue('A'.$currentRow, $report->dept->name); // 部署名
        $sheet->setCellValue('B'.$currentRow, $report->employee_code); // 社員コード
        $sheet->setCellValue('C'.$currentRow, $report->name);  //社員名

        $currentYM = $report->ym;
        $currentKey = array_search($currentYM , $arrayYM) + 1;
        if ($currentKey<7) {
          $currentColumn = $currentKey*5+3;
        } else {
          $currentColumn = $currentKey*5+3+5; // 上期計列加算
        }

        if($report->paid!=0) {
          $sheet->setCellValueByColumnAndRow($currentColumn+1,$currentRow,$report->paid);
          // if ($report->paid>5) {
          //   $sheet->getStyleByColumnAndRow($currentColumn+1,$currentRow)
          //         ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFCCCC');
          //   $sheet->getStyleByColumnAndRow($currentColumn+1,$currentRow)
          //         ->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('FFFFCCCC');
          // }
        }

        if($report->absence!=0) {
          $sheet->setCellValueByColumnAndRow($currentColumn+2,$currentRow,$report->absence);
        }

        if($report->tardy!=0) {
          $sheet->setCellValueByColumnAndRow($currentColumn+3,$currentRow,$report->tardy);
        }
        if($report->early!=0) {
          $sheet->setCellValueByColumnAndRow($currentColumn+4,$currentRow,$report->early);
        }

        if($report->goout!=0) {
          $sheet->setCellValueByColumnAndRow($currentColumn+5,$currentRow,$report->goout);
        }
    }
    $lastRow = $currentRow;
    // 最終行の下線設定
    $borders = $sheet->getStyle('A'.$currentRow.':BZ'.$currentRow)->getBorders();
    $borders->getBottom()->setBorderStyle('thin');   // 細線

    // // 条件付き書式設定(月別明細)
    // // 設定セル範囲
    // $range1 = 'I'.$startRow.':'.'AL'.$lastRow;
    // $range2 = 'AR'.$startRow.':'.'BU'.$lastRow;
    // // 条件付き書式オブジェクト生成
    // $objConditional = new Conditional();
    // // 条件タイプ:「指定の値を含む」
    // $objConditional->setConditionType(Conditional::CONDITION_CELLIS);
    // // 比較演算タイプ:「指定の値より大きい」
    // $objConditional->setOperatorType(Conditional::OPERATOR_GREATERTHAN);
    // // 指定値:「0」⇒ (指定値 ＜ 0)
    // $mod5 = $i % 5;
    // switch($mod5) {
    //   case 0:
    //     $overtimeLimit = 5;
    //     break;
    //   case 1:
    //     $overtimeLimit = 5;
    //       break;
    //   case 2:
    //     $overtimeLimit = 5;
    //     break;
    //   case 3:
    //     $overtimeLimit = 5;
    //     break;
    //   case 4:
    //     $overtimeLimit = 5;
    //     break;
    // }
    // $objConditional->addCondition($overtimeLimit);

    // // 背景色:「赤」
    // $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFCCCC');
    // $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('FFFFCCCC');

    // // セルの既存のスタイルの取得（結果は array で返る）
    // $arrConditionalStyles = $sheet->getStyle($range1)->getConditionalStyles();
    // // 条件付き書式オブジェクト array追加
    // array_push($arrConditionalStyles, $objConditional);
    // // セル範囲にスタイルの設定
    // $sheet->getStyle($range1)->setConditionalStyles($arrConditionalStyles);

    // // セルの既存のスタイルの取得（結果は array で返る）
    // $arrConditionalStyles = $sheet->getStyle($range2)->getConditionalStyles();
    // // 条件付き書式オブジェクト array追加
    // array_push($arrConditionalStyles, $objConditional);
    // // セル範囲にスタイルの設定
    // $sheet->getStyle($range2)->setConditionalStyles($arrConditionalStyles);

    // // 条件付き書式設定１（合計）
    // $arrColumns = ['D','E','F','G','H'];
    // for($i=0;$i<5;$i++) {
    //   // 設定セル範囲
    //   $range = $arrColumns[$i].$startRow.':'.$arrColumns[$i].$currentRow;
    //   // 条件付き書式オブジェクト生成
    //   $objConditional = new Conditional();
    //   // 条件タイプ:「指定の値を含む」
    //   $objConditional->setConditionType(Conditional::CONDITION_CELLIS);
    //   // 比較演算タイプ:「指定の値より大きい」
    //   $objConditional->setOperatorType(Conditional::OPERATOR_GREATERTHAN);
    //   // 指定値:「0」⇒ (指定値 ＜ 0)

    //   switch ($i) {
    //     case 0:
    //       $overtimeLimit = 20;
    //       break;
    //     case 1:
    //       $overtimeLimit = 20;
    //         break;
    //     case 2:
    //       $overtimeLimit = 20;
    //       break;
    //     case 3:
    //       $overtimeLimit = 20;
    //       break;
    //     case 4:
    //       $overtimeLimit = 20;
    //       break;
    //   }
    //   $objConditional->addCondition($overtimeLimit);
    //   // 背景色:「赤」
    //   $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFCCCC');
    //   $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('FFFFCCCC');
    //   // セルの既存のスタイルの取得（結果は array で返る）
    //   $arrConditionalStyles = $sheet->getStyle($range)->getConditionalStyles();
    //   // 条件付き書式オブジェクト array追加
    //   array_push($arrConditionalStyles, $objConditional);
    //   // セル範囲にスタイルの設定
    //   $sheet->getStyle($range)->setConditionalStyles($arrConditionalStyles);
    // }
    $currentRow++;

    if (count($arrayYM) <7 ) {
      // 対象期間が6ヶ月以下の場合、下期の列を非表示に設定する
      for($i=44;$i<44+5*7;$i++) {
        $sheet->getColumnDimensionByColumn($i)->setVisible(false);
      }
    }

    // 余った行の計算式をクリアする
    if ($currentRow<$defaultRow) {
      for($i=$currentRow;$i<=$defaultRow;$i++) {
        $sheet->setCellValue('D'.$i,"");
        $sheet->setCellValue('E'.$i,"");
        $sheet->setCellValue('F'.$i,"");
        $sheet->setCellValue('G'.$i,"");
        $sheet->setCellValue('H'.$i,"");
        $sheet->setCellValue('AM'.$i,"");
        $sheet->setCellValue('AN'.$i,"");
        $sheet->setCellValue('AO'.$i,"");
        $sheet->setCellValue('AP'.$i,"");
        $sheet->setCellValue('AQ'.$i,"");
        $sheet->setCellValue('BV'.$i,"");
        $sheet->setCellValue('BW'.$i,"");
        $sheet->setCellValue('BX'.$i,"");
        $sheet->setCellValue('BY'.$i,"");
        $sheet->setCellValue('BZ'.$i,"");
      } 
      $borders = $sheet->getStyle('A'.$currentRow.':BZ'.$defaultRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_NONE); 
    }

    // // １行置きに行の背景色を変える条件付き書式を設定（startColorとendColorを設定しないと設定されない？
    // $condition = new Conditional();
    // // StartColorとEndColorが同じ場合は、設定しなくても結果は同じのでコメントアウト。但しEndColorを設定しないと設定されない
    // // $condition->setConditionType(Conditional::CONDITION_EXPRESSION)
    // //   ->addCondition('=MOD(ROW(), 2) = 1')
    // //   ->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('fff0f8ff');
    // $condition->setConditionType(Conditional::CONDITION_EXPRESSION)
    //   ->addCondition('=MOD(ROW(), 2) = 1')
    //   ->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('fff0f8ff');
    // $sheet->getStyle("A4:BZ{$lastRow}")->setConditionalStyles([$condition]);

    $sheet->unFreezePane('A1');
    $sheet->freezePane('D4');
    $borders = $sheet->getStyle('A1')->getBorders();  //ダミー
    // ダウンロードファイル名
    $fileName = $startYear.config('common.file.aggregate_attendance_summary.name');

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
   * 社員別労働時間一覧表２
   *
   * @param array $params
   */
  public function exportAttendanceSummary($params) {
    $startYear = $params['summary_start_year'];
    $startMonth = $params['summary_start_month'];
    $endYear = $params['summary_end_year'];
    $endMonth = $params['summary_end_month'];
    $startYM = $startYear.'-'.$startMonth;
    $endYM = $endYear.'-'.$endMonth;
    $quote = "'";
    $strStartYM = $quote.$startYM.$quote;
    $strEndYM = $quote.$endYM.$quote;

    $startDate = Carbon::createFromFormat('Ymd', $startYear.sprintf('%02d',$startMonth).'01')->startOfMonth()->format('Y-m-d');
    $endDate = Carbon::createFromFormat('Ymd', $endYear.sprintf('%02d',$endMonth).'01')->endOfMonth()->format('Y-m-d');

    // データ取得【労働時間】
    $kbn = '1 as kbn,m.user_id,';
    $thisWH = 'SUM(CASE WHEN m.year = '.$endYear.' AND m.month = '.$endMonth.' THEN m.total_working_minutes ELSE 0 END ) /60 AS this_working,';
    $thisOH = 'SUM(CASE WHEN m.year = '.$endYear.' AND m.month = '.$endMonth.' THEN m.monthly_over_minutes ELSE 0 END ) /60 AS this_over,';
    $thisHC = 'SUM(CASE WHEN m.year = '.$endYear.' AND m.month = '.$endMonth.' THEN m.total_holiday_working_counts - m.total_company_holiday_working_counts ELSE 0 END ) AS this_holiday_working_counts,';
    $thisHH = 'SUM(CASE WHEN m.year = '.$endYear.' AND m.month = '.$endMonth.' THEN m.total_holiday_working_minutes - m.total_company_holiday_working_minutes ELSE 0 END ) /60 AS this_holiday_working_hours,';
    
    $thisSH  = '0 as this_sales,';
    $thisEH  = '0 as this_expenses,';
    $thisPaid = '0 as this_paid,';
    $thisAbsence = '0 as this_absence,';
    $thisTardy = '0 as this_tardy,';
    $thisOut = '0 as this_out,';
    $thisEarly = '0 as this_early,';

    $totalWH = 'SUM(m.total_working_minutes) /60 AS total_working,';
    $totalOH = 'SUM(m.monthly_over_minutes) /60 AS total_over,';
    $totalHC = 'SUM(m.total_holiday_working_counts - m.total_company_holiday_working_counts) AS total_holiday_working_counts,';
    $totalHH = 'SUM(m.total_holiday_working_minutes- m.total_company_holiday_working_minutes) /60 AS total_holiday_working_hours,';
    $totalSH  = '0 as total_sales,';
    $totalEH  = '0 as total_expenses,';
    $totalPaid = '0 as total_paid,';
    $totalAbsence = '0 as total_absence,';
    $totalTardy = '0 as total_tardy,';
    $totalOut = '0 as total_out,';
    $totalEarly = '0 as total_early';

    $dbRawStr =  $kbn.$thisWH.$thisOH.$thisHC.$thisHH.$thisSH.$thisEH.$thisPaid.$thisAbsence.$thisTardy.$thisOut.$thisEarly.$totalWH.$totalOH.$totalHC.$totalHH.$totalSH.$totalEH.$totalPaid.$totalAbsence.$totalTardy.$totalOut.$totalEarly;
    $bindings = [$endYear,$endMonth,$endYear,$endMonth,$endYear,$endMonth,$endYear,$endMonth];
    // Log::debug('★★★:', ['dbRawStr' => $dbRawStr,'bind' => $bindings]);

    $working = DB::table('monthly_reports as m')
    ->select(DB::raw($dbRawStr))
    ->join('users as u', 'm.user_id', '=', 'u.id');

    if ($startYear == $endYear) {
      $working = $working->where('m.year','=',$startYear)
                    ->where('m.month','>=',$startMonth)
                    ->where('m.month','<=',$endMonth);
    } else {
      $working = $working->where(function($q) use($startYear,$startMonth,$endYear,$endMonth) {
                $q->where(function($q)  use($startYear,$startMonth) {
                    $q->where('m.year','=',$startYear)
                      ->where('m.month','>=',$startMonth);
                    })->orWhere(function($q)  use($endYear,$endMonth) {
                    $q->where('m.year','=',$endYear)
                      ->where('m.month','<=',$endMonth);
                    });
                });
    }
    $working = $working->groupBy('m.user_id');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $working = $working->where('u.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $working = $working->where('u.dept_id', $params['summary_dept']);
    }
    //  Log::debug('★★★:', ['$working->toSql()' => $working->toSql()]);

    // データ取得【プロジェクト時間】
    $kbn = '2 as kbn,t.user_id,';
    $thisWH = '0 AS this_working,';
    $thisOH = '0 AS this_over,';
    $thisHC = '0 AS this_holiday_working_counts,';
    $thisHH = '0 AS this_holiday_working_hours,';
    
    $thisSH  = 'sum(case when left(w.worked_date,7) = '.$strEndYM.' and p.bill_type = 0 then 0 ';
    $thisSH  .='         when left(w.worked_date,7) = '.$strEndYM.' and p.bill_type <> 0 then w.working_time end ';
    $thisSH  .=') /60 as this_sales,';
    $thisEH  = 'sum(case when left(w.worked_date,7) = '.$strEndYM.' and p.bill_type = 0 then w.working_time ';
    $thisEH  .='         when left(w.worked_date,7) = '.$strEndYM.' and p.bill_type <> 0 then 0 end ';
    $thisEH  .=') / 60 as this_expenses,';

    $thisPaid = '0 as this_paid,';
    $thisAbsence = '0 as this_absence,';
    $thisTardy = '0 as this_tardy,';
    $thisOut = '0 as this_out,';
    $thisEarly = '0 as this_early,';

    $totalWH = '0 AS total_working,';
    $totalOH = '0 AS total_over,';
    $totalHC = '0 AS total_holiday_working_counts,';
    $totalHH = '0 AS total_holiday_working_hours,';

    $totalSH  = 'sum(case when  p.bill_type = 0 then 0 else w.working_time end) / 60 as total_sales,';
    $totalEH  = 'sum(case when  p.bill_type = 0 then w.working_time else 0 end) / 60 as total_expenses,';

    $totalPaid = '0 as total_paid,';
    $totalAbsence = '0 as total_absence,';
    $totalTardy = '0 as total_tardy,';
    $totalOut = '0 as total_out,';
    $totalEarly = '0 as total_early';

    $dbRawStr =  $kbn.$thisWH.$thisOH.$thisHC.$thisHH.$thisSH.$thisEH.$thisPaid.$thisAbsence.$thisTardy.$thisOut.$thisEarly.$totalWH.$totalOH.$totalHC.$totalHH.$totalSH.$totalEH.$totalPaid.$totalAbsence.$totalTardy.$totalOut.$totalEarly;
    $bindings = [$endYM,$endYM,$endYM,$endYM];
    // Log::debug('★★★:', ['dbRawStr' => $dbRawStr,'bind' => $bindings]);

    $sales = DB::table('project_working_times as w')
            ->select(DB::raw($dbRawStr))
            ->join('project_tasks as t', 'w.project_task_id', '=', 't.id')
            ->join('project_details as d', 't.project_detail_id', '=', 'd.id')
            ->join('projects as p', 'd.project_id', '=', 'p.id')
            ->join('users as u', 't.user_id', '=', 'u.id')

            ->where('w.worked_date','>=',$startDate)
            ->where('w.worked_date','<=',$endDate)
            ->whereNull('t.deleted_at')
            ->whereNull('d.deleted_at')
            ->whereNull('p.deleted_at')
            ->groupBy('t.user_id');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $sales = $sales->where('u.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $sales = $sales->where('u.dept_id', $params['summary_dept']);
    }
    // Log::debug('★★★:', ['sales->toSql()' => $sales->toSql()]);

    // データ取得【有休・欠勤】
    $kbn = '3 as kbn,h.user_id,';
    $thisWH = '0 AS this_working,';
    $thisOH = '0 AS this_over,';
    $thisHC = '0 AS this_holiday_working_counts,';
    $thisHH = '0 AS this_holiday_working_hours,';    
    $thisSH = '0 as this_sales,';
    $thisEH = '0 as this_expenses,';

    $thisPaid  = 'sum(case when h.type = 1 and left(h.start_date,7) = '.$strEndYM.' then h.number_of_days else 0 end ) as this_paid,';
    $thisAbsence  = 'sum(case when h.type = 9 and left(h.start_date,7) = '.$strEndYM.' then h.number_of_days else 0 end ) as this_absence,';
    $thisTardy = '0 as this_tardy,';
    $thisOut = '0 as this_out,';
    $thisEarly = '0 as this_early,';

    $totalWH = '0 AS total_working,';
    $totalOH = '0 AS total_over,';
    $totalHC = '0 AS total_holiday_working_counts,';
    $totalHH = '0 AS total_holiday_working_hours,';

    $totalSH  = '0 as total_sales,';
    $totalEH  = '0 as total_expenses,';

    $totalPaid     = 'sum(case when h.type = 1 then h.number_of_days else 0 end) as total_paid,';
    $totalAbsence  = 'sum(case when h.type = 9 then h.number_of_days else 0 end) as total_absence,';
    $totalTardy = '0 as total_tardy,';
    $totalOut = '0 as total_out,';
    $totalEarly = '0 as total_early';

    $dbRawStr =  $kbn.$thisWH.$thisOH.$thisHC.$thisHH.$thisSH.$thisEH.$thisPaid.$thisAbsence.$thisTardy.$thisOut.$thisEarly.$totalWH.$totalOH.$totalHC.$totalHH.$totalSH.$totalEH.$totalPaid.$totalAbsence.$totalTardy.$totalOut.$totalEarly;
    $bindings = [$startYM,$startYM];
    // Log::debug('★★★:', ['dbRawStrAbsence' => $dbRawStr,'bind' => $bindings]);

    $holiday = DB::table('holiday_requests as h')
            ->select(DB::raw($dbRawStr))
            ->join('users as u', 'h.user_id', '=', 'u.id')
            ->where('h.start_date','>=',$startDate)
            ->where('h.start_date','<=',$endDate)
            ->whereIn('h.type',[1,9])
            ->whereNull('h.deleted_at')
            ->groupBy('h.user_id');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $holiday = $holiday->where('u.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $holiday = $holiday->where('u.dept_id', $params['summary_dept']);
    }
    // Log::debug('★★★:', ['holiday->toSql()' => $holiday->toSql()]);

    // データ取得【遅刻・外出・早退回数】
    $kbn = '4 as kbn,t.user_id,';
    $thisWH = '0 AS this_working,';
    $thisOH = '0 AS this_over,';
    $thisHC = '0 AS this_holiday_working_counts,';
    $thisHH = '0 AS this_holiday_working_hours,';    
    $thisSH = '0 as this_sales,';
    $thisEH = '0 as this_expenses,';

    $thisPaid = '0 as this_paid,';
    $thisAbsence  = '0 as this_absence,';
    $thisTardy  = 'sum(case when t.type = 1 and left(t.date,7) = '.$strEndYM.' then 1 else 0 end ) as this_tardy,';
    $thisOut = 'sum(case when t.type = 3 and left(t.date,7) = '.$strEndYM.' then 1 else 0 end ) as this_out,';
    $thisEarly = 'sum(case when t.type = 2 and left(t.date,7) = '.$strEndYM.' then 1 else 0 end ) as this_early,';

    $totalWH = '0 AS total_working,';
    $totalOH = '0 AS total_over,';
    $totalHC = '0 AS total_holiday_working_counts,';
    $totalHH = '0 AS total_holiday_working_hours,';

    $totalSH  = '0 as total_sales,';
    $totalEH  = '0 as total_expenses,';

    $totalPaid = '0 as total_paid,';
    $totalAbsence  = '0 as total_absence,';
    $totalTardy = 'sum(case when t.type = 1 then 1 else 0 end) as total_tardy,';
    $totalOut = 'sum(case when t.type = 3 then 1 else 0 end) as total_out,';
    $totalEarly = 'sum(case when t.type = 2 then 1 else 0 end) as total_early';

    $dbRawStr =  $kbn.$thisWH.$thisOH.$thisHC.$thisHH.$thisSH.$thisEH.$thisPaid.$thisAbsence.$thisTardy.$thisOut.$thisEarly.$totalWH.$totalOH.$totalHC.$totalHH.$totalSH.$totalEH.$totalPaid.$totalAbsence.$totalTardy.$totalOut.$totalEarly;
    // $bindings = [$startYM,$startYM,$startYM];

    $bindings = [$startYM,$startYM,$startYM,$endYear,$endMonth,$endYear,$endMonth,$endYear,$endMonth,$endYear,$endMonth,$endYM,$endYM,$endYM,$endYM,$startYM,$startYM,$startYM,$startYM,$startYM];
    // Log::debug('★★★:', ['dbRawStrTardy' => $dbRawStr,'bind' => $bindings]);

    $summary = DB::table('tardy_requests as t')
            ->select(DB::raw($dbRawStr))
            ->join('users as u', 't.user_id', '=', 'u.id')
            ->where('t.date','>=',$startDate)
            ->where('t.date','<=',$endDate)
            ->where('t.public_type','=',2)
            ->whereNull('t.deleted_at')
            ->groupBy('t.user_id')
            ->unionAll($working)
            ->unionAll($sales)
            ->unionAll($holiday)
            ->orderBy('user_id','asc')
            ->orderBy('kbn','asc');
    // 所属会社
    if (isset($params['summary_group_company'])) {
      $summary = $summary->where('u.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $summary = $summary->where('u.dept_id', $params['summary_dept']);
    }
    // Log::debug('★★★:', ['summary->toSql()' => $summary->toSql()]);

    $model = User::withTrashed()->orderBy('dept_id','asc')->orderBy('employee_code','asc')
             ->leftJoinSub($summary,'summary', function($q) {
              $q->on('users.id', '=', 'summary.user_id');
            })
            ->orderBy('kbn','asc');
    $model = $model->where(function($q) {
      $q->where(function($q) {
        $q->where('users.report_entry','=',1)
          ->whereNull('users.deleted_at');
        })->orWhere(function($q) {
        $q->WhereNotNull('summary.user_id');
      });
    });

    // 所属会社
    if (isset($params['summary_group_company'])) {
      $model = $model->where('users.group_company_id', $params['summary_group_company']);
    }
    // 所属部署
    if (isset($params['summary_dept'])) {
      $model = $model->where('users.dept_id', $params['summary_dept']);
    }
    // Log::debug('★★exportAttendanceSummary:', ['to_sql' => $model->toSql()]);
    $reports = $model->get();
    // dd($reports);
      
    // テンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/aggregateattendancesummary.xlsx'));
    $sheet = $spreadsheet->getSheetByName("社員別労働時間一覧表②");
    $baseSheet = clone $sheet;

    // 帳票初期設定
    $oldEmployeeCode = '';
    $currentRow = $startRow = 4;
    $colCount = 0;  //　有効列数（０時間は除く）
    $defaultRow = 200;
    $baseColumn = 3; //当月開始列－１
    $totalColumn = 14; //合計開始列－１
    $maxColumn = 25; // 最終列番号
    $first = true;

    // ヘッダ設定
    $sheet->setCellValue('A1', $startYear.'年度 社員別労働時間一覧表②'); // 帳票タイトル
    $sheet->setCellValue('Y1', '期間：'.$startYear.'年'.intval($startMonth).'月~'.$endYear.'年'.intval($endMonth).'月'); // 帳票タイトル
    
    $sheet->setCellValue('D2', intval($endMonth)); // 当月見出し

    foreach($reports as $report) {
        
      if (!isset($report->kbn)) continue;
        
      $oldEmployeeCode = $oldEmployeeCode == '' ? $report->employee_code : $oldEmployeeCode ;

      if ($oldEmployeeCode!=$report->employee_code) {
        $currentRow++;
        $oldEmployeeCode = $report->employee_code;
        $colCount = 0;
        $first = true;
      }

      if ($first) {
        $sheet->setCellValue('A'.$currentRow, $report->dept->name); // 部署名
        $sheet->setCellValue('B'.$currentRow, $report->employee_code); // 社員コード
        $sheet->setCellValue('C'.$currentRow, $report->name);  //社員名

        // 累計初期値0設定
        for($i=1;$i<=11;$i++) {
          $sheet->setCellValueByColumnAndRow($totalColumn+$i,$currentRow,0);
        }
        $first = false;
      }
      switch ($report->kbn) {
        case 1 :
          $sheet->setCellValueByColumnAndRow($baseColumn+1,$currentRow,$report->this_working>0?$report->this_working:"");
          $sheet->setCellValueByColumnAndRow($baseColumn+2,$currentRow,$report->this_over>0?$report->this_over:"");
          $sheet->setCellValueByColumnAndRow($baseColumn+3,$currentRow,$report->this_holiday_working_counts>0?$report->this_holiday_working_counts:"");
          $sheet->setCellValueByColumnAndRow($baseColumn+4,$currentRow,$report->this_holiday_working_hours>0?$report->this_holiday_working_hours:"");
          $sheet->setCellValueByColumnAndRow($totalColumn+1,$currentRow,$report->total_working);
          $sheet->setCellValueByColumnAndRow($totalColumn+2,$currentRow,$report->total_over);
          $sheet->setCellValueByColumnAndRow($totalColumn+3,$currentRow,$report->total_holiday_working_counts);
          $sheet->setCellValueByColumnAndRow($totalColumn+4,$currentRow,$report->total_holiday_working_hours);
          break;
        case 2 :
          $sheet->setCellValueByColumnAndRow($baseColumn+5,$currentRow,$report->this_sales>0?$report->this_sales:"");
          $sheet->setCellValueByColumnAndRow($baseColumn+6,$currentRow,$report->this_expenses>0?$report->this_expenses:"");
          $sheet->setCellValueByColumnAndRow($totalColumn+5,$currentRow,$report->total_sales);
          $sheet->setCellValueByColumnAndRow($totalColumn+6,$currentRow,$report->total_expenses);
          break;
        case 3:
          $sheet->setCellValueByColumnAndRow($baseColumn+7,$currentRow,$report->this_paid>0?$report->this_paid:"");
          $sheet->setCellValueByColumnAndRow($baseColumn+8,$currentRow,$report->this_absence>0?$report->this_absence:"");
          $sheet->setCellValueByColumnAndRow($totalColumn+7,$currentRow,$report->total_paid);
          $sheet->setCellValueByColumnAndRow($totalColumn+8,$currentRow,$report->total_absence);
          break;
        case 4:
          $sheet->setCellValueByColumnAndRow($baseColumn+9,$currentRow,$report->this_tardy>0?$report->this_tardy:"");
          $sheet->setCellValueByColumnAndRow($baseColumn+10,$currentRow,$report->this_out>0?$report->this_out:"");
          $sheet->setCellValueByColumnAndRow($baseColumn+11,$currentRow,$report->this_early>0?$report->this_early:"");
          $sheet->setCellValueByColumnAndRow($totalColumn+9,$currentRow,$report->total_tardy>0?$report->total_tardy:0);
          $sheet->setCellValueByColumnAndRow($totalColumn+10,$currentRow,$report->total_out>0?$report->total_out:0);
          $sheet->setCellValueByColumnAndRow($totalColumn+11,$currentRow,$report->total_early>0?$report->total_early:0);
          break;
      }
    }
    $lastRow = $currentRow;
    // 最終行の下線設定
    $borders = $sheet->getStyle('A'.$currentRow.':Y'.$currentRow)->getBorders();
    $borders->getBottom()->setBorderStyle('thin');   // 細線

    $currentRow++;
    $suffix = ')';
    $lastRow = $currentRow - 1;
    // 合計行編集
    $sheet->setCellValueByColumnAndRow($baseColumn,$currentRow,'合計');
    $sheet->setCellValueByColumnAndRow($baseColumn+1,$currentRow,'=SUM(D4:D'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+2,$currentRow,'=SUM(E4:E'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+3,$currentRow,'=SUM(F4:F'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+4,$currentRow,'=SUM(G4:G'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+5,$currentRow,'=SUM(H4:H'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+6,$currentRow,'=SUM(I4:I'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+7,$currentRow,'=SUM(J4:J'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+8,$currentRow,'=SUM(K4:K'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+9,$currentRow,'=SUM(L4:L'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+10,$currentRow,'=SUM(M4:M'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+11,$currentRow,'=SUM(N4:N'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+12,$currentRow,'=SUM(O4:O'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+13,$currentRow,'=SUM(P4:P'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+14,$currentRow,'=SUM(Q4:Q'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+15,$currentRow,'=SUM(R4:R'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+16,$currentRow,'=SUM(S4:S'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+17,$currentRow,'=SUM(T4:T'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+18,$currentRow,'=SUM(U4:U'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+19,$currentRow,'=SUM(V4:V'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+20,$currentRow,'=SUM(W4:W'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+21,$currentRow,'=SUM(X4:X'.$lastRow.')');
    $sheet->setCellValueByColumnAndRow($baseColumn+22,$currentRow,'=SUM(Y4:Y'.$lastRow.')');

    $borders = $sheet->getStyle('A'.$currentRow.':B'.$currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_NONE);
    $borders = $sheet->getStyle('C'.$currentRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

    $borders = $sheet->getStyle('D'.$currentRow.':Y'.$currentRow)->applyFromArray([
      'borders' => [
          'top' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
          ],
          'bottom' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
          ],
          'right' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
          ],
          'left' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
          ],
          'middle' => [
            'borderStyle' => Border::BORDER_THICK,
          'color' => ['argb' => 'FF000000'],
          ],
      ],
    ]);
  
    $currentRow++;
    // 余った行の罫線をクリアする
    if ($currentRow<$defaultRow) {
      $borders = $sheet->getStyle('A'.$currentRow.':Y'.$defaultRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_NONE); 
      for ($i=$currentRow;$i<=$defaultRow;$i++) {
        for ($j=1;$j<=$maxColumn;$j++) {
          $sheet->setCellValueByColumnAndRow($j,$i,'');
        }
      }
    }
    $sheet->setCellValueByColumnAndRow(1,$currentRow,'＊売上P時間はプロジェクト管理の「請求種別 = 通常請求 or 定期請求」のプロジェクトの集計時間');
    $sheet->setCellValueByColumnAndRow(1,$currentRow+1,'＊社内P時間はプロジェクト管理の「請求種別 = 請求なし」のプロジェクトの集計時間');

    // 書式設定の「縮小して全体を表示する」を解除する
    $sheet->getStyle('A'.$currentRow)->getAlignment()->setShrinkToFit(false);
    $sheet->getStyle('A'.($currentRow+1))->getAlignment()->setShrinkToFit(false);


    // 条件付き書式設定(月別明細)
    // 設定セル範囲
    $range1 = 'E'.$startRow.':'.'E'.$lastRow;
    $range2 = 'F'.$startRow.':'.'F'.$lastRow;
    $range3 = 'K'.$startRow.':'.'K'.$lastRow;
    $range4 = 'L'.$startRow.':'.'L'.$lastRow;

    // 条件付き書式１（残業時間）
    // 条件付き書式オブジェクト生成
    $objConditional = new Conditional();
    // // 条件タイプ:「指定の値を含む」
    $objConditional->setConditionType(Conditional::CONDITION_CELLIS);
    // // 比較演算タイプ:「指定の値より大きい」
    $objConditional->setOperatorType(Conditional::OPERATOR_GREATERTHANOREQUAL);
    $overtimeLimit = config('common.working_report_alert')['overtimes'];
    $objConditional->addCondition($overtimeLimit);
    // 背景色:「黄色」
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00');
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('FFFFFF00');
    // セルの既存のスタイルの取得（結果は array で返る）
    $arrConditionalStyles = $sheet->getStyle($range1)->getConditionalStyles();
    // 条件付き書式オブジェクト array追加
    array_push($arrConditionalStyles, $objConditional);
    // セル範囲にスタイルの設定
    $sheet->getStyle($range1)->setConditionalStyles($arrConditionalStyles);

    // 条件付き書式２（休出回数）
    // 条件付き書式オブジェクト生成
    $objConditional = new Conditional();
    $objConditional->setConditionType(Conditional::CONDITION_CELLIS);
    $objConditional->setOperatorType(Conditional::OPERATOR_GREATERTHANOREQUAL);
    $overtimeLimit = config('common.working_report_alert')['holidayworks'];
    $objConditional->addCondition($overtimeLimit);
    // 背景色:「黄色」
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00');
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('FFFFFF00');
    $arrConditionalStyles = $sheet->getStyle($range2)->getConditionalStyles();
    array_push($arrConditionalStyles, $objConditional);
    $sheet->getStyle($range2)->setConditionalStyles($arrConditionalStyles);

    // 条件付き書式３（欠勤日数）
    // 条件付き書式オブジェクト生成
    $objConditional = new Conditional();
    $objConditional->setConditionType(Conditional::CONDITION_CELLIS);
    $objConditional->setOperatorType(Conditional::OPERATOR_GREATERTHANOREQUAL);
    $overtimeLimit = config('common.working_report_alert')['absences'];
    $objConditional->addCondition($overtimeLimit);
    // 背景色:「黄色」
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00');
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('FFFFFF00');
    $arrConditionalStyles = $sheet->getStyle($range3)->getConditionalStyles();
    array_push($arrConditionalStyles, $objConditional);
    $sheet->getStyle($range3)->setConditionalStyles($arrConditionalStyles);

    // 条件付き書式４（遅刻回数）
    // 条件付き書式オブジェクト生成
    $objConditional = new Conditional();
    $objConditional->setConditionType(Conditional::CONDITION_CELLIS);
    $objConditional->setOperatorType(Conditional::OPERATOR_GREATERTHANOREQUAL);
    $overtimeLimit = config('common.working_report_alert')['tardies'];
    $objConditional->addCondition($overtimeLimit);
    // 背景色:「黄色」
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00');
    $objConditional->getStyle()->getFill()->setFillType(Fill::FILL_SOLID)->getEndColor()->setARGB('FFFFFF00');
    $arrConditionalStyles = $sheet->getStyle($range4)->getConditionalStyles();
    array_push($arrConditionalStyles, $objConditional);
    $sheet->getStyle($range4)->setConditionalStyles($arrConditionalStyles);

    $sheet->unFreezePane('A1');
    $sheet->freezePane('D4');
    $borders = $sheet->getStyle('A1')->getBorders();  //ダミー
    // ダウンロードファイル名
    $fileName = $startYear.config('common.file.aggregate_attendance_summary.name');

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
   * 出勤簿ダウンロード
   *
   * @param array $param
   */
  public function exportAttendanceBook($params) {
    $year = $params['book_year'];

    // データ取得
    $model = MonthlyReport::select('monthly_reports.*')
      ->join('users','monthly_reports.user_id','=','users.id')
      ->where('year', '=', $year)
      ->orderBy('employee_code','asc')
      ->orderBy('year','asc')
      ->orderBy('month','asc')
      ->with('dailyReports');

    // 所属会社
    if (isset($params['book_group_company'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('group_company_id', $params['book_group_company']);
      });
    }
    // 所属部署
    if (isset($params['book_dept'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('dept_id', $params['book_dept']);
      });
    }
    // 社員
    if (isset($params['book_pic'])) {
      $model->whereHas('user', function($q) use($params) {
        $q->where('id', $params['book_pic']);
      });
    }
    
    $reports = $model->get();
      
    // テンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/aggregateattendancebook.xlsx'));
    $baseSheet = $spreadsheet->getSheetByName("出勤簿");
    $baseSheet->setCellValue('A1', $year);

    // 変数初期化
    $dateStartColumn = 2;
    $monthRowsSet = 4;
    $dateStartColumn = 1;
    $oldEmployeeCode = '';
    $holidayBgColor = 'FFBFBFBF';
    
    // 曜日設定
    for($m=1;$m<=12;$m++) {
      for($d=1;$d<=31;$d++) {
        $targetDate = Carbon::createFromDate($year, $m, $d);
        $currentRow = $m * $monthRowsSet + 1;
        $currentColumn = $d + $dateStartColumn;

        if ($targetDate->format('m') == $m) {
          $dayOfWeek = $targetDate->isoFormat('ddd');
          $baseSheet->setCellValueByColumnAndRow($currentColumn,$currentRow,$dayOfWeek);
          //　休日背景色編集
          if (!$targetDate->IsWeekDay()) {
            $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow)
              ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
            $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+1)
              ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
            $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+2)
              ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
            $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow)
              ->getFont()->setBold(true);
          }
        } else {
          //　カレンダー外背景色編集
          $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow)
            ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF808080');
          $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+1)
            ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF808080');
          $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+2)
            ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF808080');
        }
      }
    }
    // 会社休日設定
    $companyHolidays = Holiday::where('year', '=', $year)
      ->where('is_weekday', true)
      ->get();

    foreach($companyHolidays as $companyHoliday){
      $targetDate = new Carbon($companyHoliday->date);
      $m = $targetDate->format('m');
      $d = $targetDate->format('d');
      $currentRow = $m * $monthRowsSet + 1;
      $currentColumn = $d + $dateStartColumn;
      $dayOfWeek = '休';
      $baseSheet->setCellValueByColumnAndRow($currentColumn,$currentRow-1,'＊');
      $baseSheet->setCellValueByColumnAndRow($currentColumn,$currentRow,$dayOfWeek);
      //　休日背景色編集
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+1)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+2)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow)
        ->getFont()->setBold(true);
     }

    // 祝日設定
    $holidays = Yasumi::create('Japan', $year, 'ja_JP');
    foreach($holidays as $holiday){
      $m = $holiday->format('m');
      $d = $holiday->format('d');
      $currentRow = $m * $monthRowsSet + 1;
      $currentColumn = $d + $dateStartColumn;
      $dayOfWeek = '休';
      $baseSheet->setCellValueByColumnAndRow($currentColumn,$currentRow-1,'＊');
      $baseSheet->setCellValueByColumnAndRow($currentColumn,$currentRow,$dayOfWeek);
      //　休日背景色編集
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+1)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow+2)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($holidayBgColor);
      $baseSheet->getStyleByColumnAndRow($currentColumn,$currentRow)
        ->getFont()->setBold(true);
    }
    $baseSheet->setSelectedCells('A1'); // シートの初期選択セル設定

    // 月報ループ処理
    foreach ($reports as $report) {
      $month = $report->month;
      $employeeCode = $report->employee_code;
      // 社員コードブレイク処理
      if ($employeeCode != $oldEmployeeCode) {
        if ($oldEmployeeCode != '') $sheet->setSelectedCells('A1'); // シートの初期選択セル設定
        
        $name = $report->user->name;
        $companyName = $this->getGroupCompanyName($report->user->id);
        $sheet = clone $baseSheet;
        $sheet->setTitle($name);
        $spreadsheet->addSheet($sheet);
        $sheet->setCellValue('D1', $employeeCode.'　　'.$name);
        $sheet->setCellValue('AF1', $companyName);
        $oldEmployeeCode = $employeeCode; // キー退避
      }
      // 日別処理
      foreach ($report->dailyReports as $dailyReport) {
        $day = $dailyReport->day;
        $content1 = $content2 = '';
        if (isset($dailyReport->working_minutes)&&$dailyReport->working_minutes>0) {
          $content1 = '出勤';
        } else if ($dailyReport->paid_holiday_class==1) {
            $content1 = '有給休暇';
        } else if ($dailyReport->toil_holiday_class==1) {
            $content1 = '振替休暇';
        } else if ($dailyReport->special_holiday_class==1) {
          $content1 = '特別休暇';
        } else if ($dailyReport->condolence_holiday_class==1) {
          $content1 = '慶弔休暇';
        } else if ($dailyReport->absence_holiday_class==1) {
          $content1 = '欠勤';
        } else if ($dailyReport->paid_holiday_class==2&&$dailyReport->toil_holiday_class==3) {
          $content1 = '有休(午前)' ; $content2 = '振替(午後)';
        } else if ($dailyReport->paid_holiday_class==3&&$dailyReport->toil_holiday_class==2) {
          $content1 = '振替(午前)' ; $content2 = '有休(午後)';
        } else if (isset($dailyReport->leave_type)) {
          $content1 = config('common.leave_type')[$dailyReport->leave_type]['name'];
        }   
        $currentRow = $month * $monthRowsSet + 2;
        $currentColumn = $day + $dateStartColumn;
        $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow,$content1);
        $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow+1,$content2);
      }
    }

    //　テンプレート削除 ⇒　削除しない
    // if (isset($report)) $spreadsheet->removeSheetByIndex(0);

    // ダウンロードファイル名
    $fileName = $year.config('common.file.aggregate_attendance_book.name');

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
  // ユーザの会社名を取得する
  private function getGroupCompanyName($userId) {
    $model = User::withTrashed()->with('groupCompany')->find($userId);
    return $model->groupCompany->name;
  }
}

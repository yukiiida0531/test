<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Mail\BillRequested;
use App\ProjectDetail;
use App\ProjectBill;
use App\ProjectBillDetail;
use App\ProjectTotalBill;
use App\ProjectQuotation;
use App\ProjectQuotationDetail;
use App\User;
use ProjectService;

class ProjectBillService
{
  /**
   * スタータス別請求情報取得（検収予定日基準）
   *
   * @param string $userId
   */
  public function getProjectBillsByAcceptanceDate($userId) {
    $dataset = [];

    $today = Carbon::today();

    // 先月請求済
    $lastMonthDay = $today->clone()->subMonthsNoOverflow(1);
    $firstDate = $lastMonthDay->clone()->firstOfMonth();
    $lastDate = $lastMonthDay->clone()->lastOfMonth();

    $user = User::find($userId);
    $userIds = $user->getAllSubordinateIds();
    array_push($userIds, $userId);

    $model = ProjectDetail::where('progress', 9)
      ->whereIn('bill_status', [2,3,21,31])
      ->whereDate('acceptance_date', '>=', $firstDate)
      ->whereDate('acceptance_date', '<=', $lastDate)
      ->whereNull('parent_id')
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereHas('projectTasks', function($q) use($userIds){
            $q->whereIn('user_id', $userIds);
          });
      });

    $dataset['lastMonthCompleted'] = $model->count();

    // 今月請求済
    $firstDate = $today->clone()->firstOfMonth();
    $lastDate = $today->clone()->lastOfMonth();

    $model = ProjectDetail::where('progress', 9)
      ->whereIn('bill_status', [2,3,21,31])
      ->whereDate('acceptance_date', '>=', $firstDate)
      ->whereDate('acceptance_date', '<=', $lastDate)
      ->whereNull('parent_id')
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereHas('projectTasks', function($q) use($userIds){
            $q->whereIn('user_id', $userIds);
          });
      });

    $dataset['thisMonthCompleted'] = $model->count();

    return $dataset;
  }

  /**
   * スタータス別請求情報取得（請求日基準）
   *
   * @param string $userId
   */
  public function getProjectBillsByBillingDate($userId,$targetDate) {
    $dataset = [];
    $today = Carbon::today();

    $firstDate = $today->clone()->firstOfMonth();
    $lastDate = $today->clone()->lastOfMonth();

    $user = User::find($userId);
    $userIds = $user->getAllSubordinateIds();
    array_push($userIds, $userId);

    // 今月請求済
    $firstDate = $today->clone()->firstOfMonth();
    $lastDate = $today->clone()->lastOfMonth();

    // 請求　未請求
    $dataset['incomplete'] = $this->getIncomplete($targetDate,$userIds);
    // 請求　今月請求予定
    $dataset['thisMonthToBeCompleted'] = $this->getToBeCompleted($firstDate,$lastDate,$userIds);
    // 請求　今月未請求
    $dataset['thisMonthIncompleted'] = $this->getIncompleted($firstDate,$lastDate,$userIds);
    // 請求　今月請求済
    $dataset['thisMonthCompleted'] = $this->getCompleted($firstDate,$lastDate,$userIds);

      // 先月完了
    $lastMonthDay = $today->clone()->subMonthsNoOverflow(1);
    $firstDate = $lastMonthDay->clone()->firstOfMonth();
    $lastDate = $lastMonthDay->clone()->lastOfMonth();

    // 請求　先月請求予定
    $dataset['lastMonthToBeCompleted'] = $this->getToBeCompleted($firstDate,$lastDate,$userIds);
    // 請求　先月未請求
    $dataset['lastMonthIncompleted'] = $this->getIncompleted($firstDate,$lastDate,$userIds);
    // 請求　先月請求済
    $dataset['lastMonthCompleted'] = $this->getCompleted($firstDate,$lastDate,$userIds);

    return $dataset;
  }

  // 請求未請求
  private function getIncomplete($targetDate,$userIds) {

    $model = ProjectDetail::where('progress','<>',4)
      ->where('bill_status',"=",'1')
      ->whereNull('parent_id')
      ->where(function($q) use($targetDate){
        $q->whereDate('acceptance_date','<=', $targetDate)
          ->orWhereDate('billing_date', '<=', $targetDate);
      })
      ->whereHas('Project', function($q){
        $q->whereIn('bill_type', [1,2]);
      })
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });

      return $model->count();
  }
  // 請求予定
  private function getToBeCompleted($firstDate,$lastDate,$userIds) {

    $model = ProjectDetail::where('progress','<>',4)
      ->whereDate('billing_date', '>=', $firstDate)
      ->whereDate('billing_date', '<=', $lastDate)
      ->where('bill_status','<>','19')
      ->whereNull('parent_id')
      ->whereHas('Project', function($q){
        $q->whereIn('bill_type', [1,2]);
      })
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });

      return $model->count();
  }
  
  // 請求未請求
  private function getIncompleted($firstDate,$lastDate,$userIds) {
    $model = ProjectDetail::where('progress','<>',4)
      ->where('bill_status',"=",'1')
      ->whereDate('billing_date', '>=', $firstDate)
      ->whereDate('billing_date', '<=', $lastDate)
      ->whereNull('parent_id')
      ->whereHas('Project', function($q){
        $q->whereIn('bill_type', [1,2]);
      })
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });
    return $model->count();
  }

  // 請求　請求済
  private function getCompleted($firstDate,$lastDate,$userIds) {
    $model = ProjectDetail::where('progress','<>',4)
      ->whereIn('bill_status',[2,21,3,31])
      ->whereDate('billing_date', '>=', $firstDate)
      ->whereDate('billing_date', '<=', $lastDate)
      ->whereNull('parent_id')
      ->whereHas('Project', function($q){
        $q->whereIn('bill_type', [1,2]);
      })
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });
    return $model->count();
  }


  /**
   * 請求書追加
   *
   * @param string $projectDetailId
   * @param array $data
   */
  public function addBill($projectDetailId, $data) {
    // 請求
    $newNumber = $this->getNextBillNumber($projectDetailId);
    $bill = new ProjectBill;
    $bill->project_detail_id = $projectDetailId;
    $bill = $this->storeBill($bill, $data);

    $projectDetail = ProjectDetail::find($projectDetailId);
    if (!isset($projectDetail->planned_deposit_date)) {
      $data['planned_deposit_date'] = $this->calcPlannedDepositDate($projectDetail, $data['billing_date']);
    }
    $this->storeProjectDetail($projectDetail, $data);

    $billDataList = [];
    if (isset($data['name'])) {
      $billDataList = $this->convertToBillData($data);
    }
    // 請求明細
    foreach($billDataList as $number => $billData) {
      $detail = new ProjectBillDetail;
      $detail->project_bill_id = $bill->id;
      $detail->detail_number = $number;
      $detail = $this->storeBillDetail($detail, $billData);
    }
    return $bill;
  }

  /**
   * 請求書更新
   *
   * @param string $projectDetailId
   * @param array $data
   */
  public function updateBill($projectDetailId, $data) {
    // プロジェクト
    $bill = ProjectBill::where('project_detail_id', $projectDetailId)
      ->first();
    if (!isset($bill)) {
      $bill = new ProjectBill;
      $bill->project_detail_id = $projectDetailId;

    }
    $this->storeBill($bill, $data);

    $projectDetail = ProjectDetail::find($projectDetailId);
    if (!isset($projectDetail->planned_deposit_date)) {
      $data['planned_deposit_date'] = $this->calcPlannedDepositDate($projectDetail, $data['billing_date']);
    }
    $this->storeProjectDetail($projectDetail, $data);

    $details = ProjectBillDetail::where('project_bill_id', $bill->id)
      ->get();

    foreach($details as $detail) {
      // 完全削除
      $detail->forceDelete();
    }

    $billDataList = [];
    if (isset($data['number'])) {
      $billDataList = $this->convertToBillData($data);
    }
    // 見積り明細
    foreach($billDataList as $number => $billData) {
      $detail = new ProjectBillDetail;
      $detail->project_bill_id = $bill->id;
      $detail->detail_number = $number;
      $detail = $this->storeBillDetail($detail, $billData);
    }

    return $bill;
  }

  /**
   * 請求書検索
   *
   * @param array $params
   * @param int $pageSize
   */
  public function searchProjectBills($params, $pageSize=0) {
    $model = ProjectBill::where('project_bills.id', '>', '0');
    $model = $model->whereHas('ProjectDetail', function($q){
        $q->whereNull('parent_id');
    });
    // 売上会社
    if (isset($params['group_company'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params) {
          $q->where('group_company_id', $params['group_company']);
        });
      });
    }
    // プロジェクトコード
    if (isset($params['project_id'])) {
      $temp = explode('-', $params['project_id']);
      if (isset($temp[0])) {
        $projectId = $temp[0];
        $model = $model->whereHas('ProjectDetail', function($q) use($projectId){
          $q->where('project_id', 'like', "%{$projectId}%");
        });
      }
      if (isset($temp[1])) {
        $detailNumber = $temp[1];
        $model = $model->whereHas('ProjectDetail', function($q) use($detailNumber){
          $q->where('detail_number', $detailNumber);
        });
      }
    }
    // 請求コード
    if (isset($params['billing_number'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->where('billing_number', 'like', "%{$params['billing_number']}%");
      });
    }
    // 取引先名
    if (isset($params['company_name'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params){
          $q->whereHas('Company', function($q) use($params){
            $q->where('name', 'like', "%{$params['company_name']}%")
              ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
          });
        });
      });
    }
    // 件名
    if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");
    // 部門  2021-04 add 
    if (isset($params['dept_id'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('dept_id', $params['dept_id']);
      });
    }
    // 責任者
    if (isset($params['representative_id'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('representative_id', $params['representative_id']);
      });
    }
    // 請求担当者
    if (isset($params['billing_pic'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('billing_pic', $params['billing_pic']);
      });
    }
    // 担当者
    if (isset($params['pic'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params){
        $q->whereHas('ProjectTasks', function($q) use($params){
          $q->where('user_id', $params['pic']);
        });
      });
    }
    // 進捗
    if (isset($params['progress'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->whereIn('progress', $params['progress']);
      });
    }
    if (isset($params['me'])) {
      $user = User::find($params['me']);
      if (isset($user)) {
        $userIds = $user->getAllSubordinateIds();
        array_push($userIds, $params['me']);

        $model = $model->whereHas('ProjectDetail', function($q) use($userIds){
          $q->where(function($q) use($userIds){
            $q->whereIn('representative_id', $userIds)
            ->orWhereIn('billing_pic', $userIds);
              // ->orWhereHas('projectTasks', function($q) use($userIds){
              //   $q->whereIn('user_id', $userIds);
              // });
          });
        });
      }
    }
    // 請求状態
    if (isset($params['bill_status'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->whereIn('bill_status', $params['bill_status']);
      });
    }
    // 請求日
    if (isset($params['billing_date1'])) $model=$model->whereDate('project_bills.billing_date', '>=', $params['billing_date1']);
    if (isset($params['billing_date2'])) $model=$model->whereDate('project_bills.billing_date', '<=', $params['billing_date2']);
    // 請求金額
    if (isset($params['billing_price1'])) $model=$model->where('billing_price', '>=', $params['billing_price1']);
    if (isset($params['billing_price2'])) $model=$model->where('billing_price', '<=', $params['billing_price2']);
    // 検収予定日
    if (isset($params['acceptance_date1'])) $model=$model->whereDate('project_details.acceptance_date', '>=', $params['acceptance_date1']);
    if (isset($params['acceptance_date2'])) $model=$model->whereDate('project_details.acceptance_date', '<=', $params['acceptance_date2']);
    // 備考
    if (isset($params['note'])) $model=$model->where('project_bills.note', 'like', "%{$params['note']}%");

    $model = $model->join('project_details', 'project_details.id', '=', 'project_bills.project_detail_id')
      ->select('project_bills.*')
      ->orderBy('project_bills.created_at', 'desc');
      // ->orderBy('project_details.project_id', 'desc')
      // ->orderBy('project_details.detail_number', 'desc');

    $model = $model->with('projectDetail');

    $bills = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $bills;
  }

  public function getProjectBill($projectDetailId) {
    $bill = ProjectBill::where('project_detail_id', $projectDetailId)
      ->with(['projectDetail'])
      ->first();

    return $bill;
  }

    /**
   * 請求書発送日入力検索
   *
   * @param array $params
   * @param int $pageSize
   */
  public function searchProjectBillsShipping($params, $pageSize=0) {
    $model = ProjectBill::where('project_bills.id', '>', '0');
    $model = $model->whereHas('ProjectDetail', function($q){
        $q->whereNull('parent_id')->whereNotNull('billing_date');
    });
    // 売上会社
    if (isset($params['group_company'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params) {
          $q->where('group_company_id', $params['group_company']);
        });
      });
    }
    // セグメント
    if (isset($params['segment'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params) {
          $q->where('segment_id', $params['segment']);
        });
      });
    }
    // 部門  2021-04 add 
    if (isset($params['dept_id'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('dept_id', $params['dept_id']);
      });
    }

    // プロジェクトコード
    if (isset($params['project_id'])) {
      $temp = explode('-', $params['project_id']);
      if (isset($temp[0])) {
        $projectId = $temp[0];
        $model = $model->whereHas('ProjectDetail', function($q) use($projectId){
          $q->where('project_id', 'like', "%{$projectId}%");
        });
      }
      if (isset($temp[1])) {
        $detailNumber = $temp[1];
        $model = $model->whereHas('ProjectDetail', function($q) use($detailNumber){
          $q->where('detail_number', $detailNumber);
        });
      }
    }
    // 請求コード
    // 3桁目が「G」の場合は、合計請求書を検索する
    if (isset($params['billing_number'])) {
        $char = $params['billing_number'];
        if ((strlen($params['billing_number']) >= 3)&&($char[2]=="G")) {
          $model = $model->whereHas('projectTotalBill', function($q) use($params) {
            $q->where('total_bill_code', 'like', "%{$params['billing_number']}%");
          });
        } else {
          $model = $model->whereHas('projectDetail', function($q) use($params) {
            $q->where('billing_number', 'like', "%{$params['billing_number']}%");
          });
        }
    }
    // 取引先名
    if (isset($params['company_name'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params){
          $q->whereHas('Company', function($q) use($params){
            $q->where('name', 'like', "%{$params['company_name']}%")
              ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
          });
        });
      });
    }
    // 件名
    if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");
    // 進捗
    if (isset($params['progress'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->whereIn('progress', $params['progress']);
      });
    }
    // 請求状態
    if (isset($params['bill_status'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->whereIn('bill_status', $params['bill_status']);
      });
    }
    // 請求書発送日
    if (isset($params['search_bill_sent_date'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->where('bill_sent_date', '=', $params['search_bill_sent_date']);
      });
    }
    // 責任者
    if (isset($params['representative_id'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('representative_id', $params['representative_id']);
      });
    }
    // 請求担当者
    if (isset($params['billing_pic'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('billing_pic', $params['billing_pic']);
      });
    }
    // 担当者
    if (isset($params['pic'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params){
        $q->whereHas('ProjectTasks', function($q) use($params){
          $q->where('user_id', $params['pic']);
        });
      });
    }
    if (isset($params['me'])) {
      $user = User::find($params['me']);
      if (isset($user)) {
        $userIds = $user->getAllSubordinateIds();
        array_push($userIds, $params['me']);

        $model = $model->whereHas('ProjectDetail', function($q) use($userIds){
          $q->where(function($q) use($userIds){
            $q->whereIn('representative_id', $userIds)
            ->orWhereIn('billing_pic', $userIds);
          });
        });
      }
    }
    // 請求日
    if (isset($params['billing_date1'])) {
        $model = $model->whereHas('ProjectDetail', function($q) use($params){
            $q->where('billing_date', '>=', $params['billing_date1'])
              ->Where('billing_date', '<=', $params['billing_date2']);
          });
    }      

    // 請求書発送日未入力
    if ((isset($params['not_entered']))&&($params['not_entered']==1)) {
        $model = $model->whereHas('ProjectDetail', function($q){
          $q->whereNull('bill_sent_date');
        });
    }

    $model = $model->join('project_details', 'project_details.id', '=', 'project_bills.project_detail_id')
                   ->join('projects', 'project_details.project_id', '=', 'projects.id')
                   ->join('companies', 'projects.company_id', '=', 'companies.id')
                   ->select(
                        'project_bills.*',
                        'project_details.project_id',
                        'companies.name',
                        'companies.abbreviation',
                        'companies.kana'
                   );
      if (isset($params['result_order'])) {
        if ($params['result_order']==1) {
          $model = $model->orderBy('updated_at','desc');
        } else {
          if ($params['result_order']==2) {
            $model = $model->orderBy('updated_at','asc');
          } else {
            if ($params['result_order']==3) {
              $model = $model->orderBy('companies.name', 'asc')
                             ->orderBy('project_details.project_id', 'asc')
                             ->orderBy('project_details.detail_number', 'asc');
            } 
          }
        }
      }

    $model = $model->with('projectDetail');

    $bills = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $bills;
  }
  /**
   * プロジェクト詳細更新（請求状態、請求書発送日）
   *
   * @param string $projectDetailId
   * @param array $data
   */
  public function updateBillsShipping($data,$user) {
    $count = count($data['id']);  //IDの件数（配列の数を取得）
    $updateCount = 0;
    $salesDomains = ProjectService::getSalesDomains();

    for ($i = 0; $i < $count; $i++) {
      if ($data['row_check'][$i]=='1') {
        $detail = ProjectDetail::find($data['id'][$i]);
        $detailBefore = clone $detail;
        $projectBefore = clone $detail->project;
        $lastBillStatus = $detail->bill_status; // 更新前請求状態

        // 請求書発送日
        $detail->bill_sent_date = $data['bill_sent_date'][$i];
        // 請求状態
        if (isset($data['bill_sent_date'][$i]))  {
          // 1：未請求　⇒　2:請求済
          if ($detail->bill_status=='1') {
                $detail->bill_status = '2';
              }
          } else {
              // 2：請求済　⇒　1:未請求
              if ($detail->bill_status=='2') {
                $detail->bill_status = '1';
              }
          }
          $detail->save();

          ProjectService::sendProjectUpdatedMail($detail, $detailBefore, $projectBefore, $user, $salesDomains);

          $updateCount++;
        }
    }
    if ($updateCount > 0) {
      return 'OK';
    } else {
      return 'P_BS_00';
    }
  }

  /**
   * 請求書更新チェック（繰越データは請求金額の変更不可）
   *
   * @param string $id
   * @param array $data
   */
  public function updateProjectBillCheck($id,$data)
  {
    $projectBill = ProjectBill::where('project_detail_id',$id)
      ->first();

    if ($projectBill->billing_price+$projectBill->tax != $data['total']) return 'PB_DPB2';

    return 'OK';
  }
  public function deleteProjectBillCheck($projectDetailId)
  {
    $projectDetail = ProjectDetail::find($projectDetailId);

    if (substr($projectDetail->bill_status,0,1) > 1) return 'PB_DPB1';

    return 'OK';
  }

  public function deleteProjectBill($projectDetailId) {
    $bill = $this->getProjectBill($projectDetailId);
    $bill->delete();

    foreach($bill->projectBillDetails as $detail) {
      $detail->delete();
    }
  }

  public function updateBillsShippingCheck($data)
  {

    return 'OK';
  }
  /**
   * Excel出力
   *
   * @param string $projectDetailId
   */
  public function export($projectDetailId,$invoice=0) {
    // 請求モデル取得
    $bill = ProjectBill::where('project_detail_id', $projectDetailId)
      ->with(['projectDetail', 'projectBillDetails'])
      ->first();

    $invoiceStartDate = new Carbon(config('common.invoice_start_date'));

    // 請求書のテンプレ取得
    if ($invoice==0&&$bill->billing_date<$invoiceStartDate->format('Y-m-d')) {
      $isInvoice = false;
      $spreadsheet = IOFactory::load(resource_path('templates/excel/projectbill.xlsx'));
    } else {
      $isInvoice = true;
      $spreadsheet = IOFactory::load(resource_path('templates/excel/projectbillinvoice.xlsx'));
    }
    $sheet = $spreadsheet->getSheetByName("請求書");
    $baseSheet = clone $sheet;

    // 請求明細の連想配列を生成
    $detailDataset = [];
    foreach($bill->projectBillDetails as $detail) {
      $detailDataset[$detail->detail_number] = $detail;
    }

    // Excelシートの明細行のサイズ取得
    $detailSize = config('common.file.bill.detailSize');

    // Excelのシート数を算出
    $sheetCount = floor(end($detailDataset)->detail_number / $detailSize);
    if((end($detailDataset)->detail_number % $detailSize) > 0) $sheetCount++;

    // シート分繰り返す
    for($sheetNumber=0; $sheetNumber<$sheetCount; $sheetNumber++) {
      // シート共通部
      $sheet->setCellValue('AZ2', (new Carbon($bill->billing_date))->format('Y年m月d日'));
      $sheet->setCellValue('A5', $bill->projectDetail->project->company->name);
//      $sheet->setCellValue('AW5', $bill->projectDetail->full_id);
      $billingNumber = $sheetNumber>0 ? $bill->projectDetail->full_id.'-'.($sheetNumber+1) : $bill->projectDetail->full_id.'-01';
      $sheet->setCellValue('AZ3', $billingNumber);
      $groupCompany = $bill->projectDetail->project->groupCompany;
      $sheet->setCellValue('AK7', $groupCompany->full_name);
      $sheet->setCellValue('AK8', '〒'.$groupCompany->postal_code);
      $sheet->setCellValue('AK9', $groupCompany->address1.' '.$groupCompany->address2);
      $sheet->setCellValue('AK10', 'TEL '.$groupCompany->tel.'  FAX '.$groupCompany->fax);
      $sheet->setCellValue('H13', $bill->projectDetail->subject);
      if ($isInvoice) {
        $sheet->setCellValue('AK11', '登録番号：T'.$groupCompany->corporate_number);
      }

      // 画像設定
      $imagePath = resource_path('templates/img/'.$groupCompany->image);
      (new Drawing())
        ->setPath($imagePath)
        ->setWorksheet($sheet)
        ->setResizeProportional(false)
        ->setCoordinates('AK5');

      $imagePath = resource_path('templates/img/'.$groupCompany->seal_image);
      (new Drawing())
        ->setPath($imagePath)
        ->setWorksheet($sheet)
        ->setResizeProportional(false)
        ->setWidth(115)
        ->setHeight(115)
        ->setCoordinates('AU4');

      for($i=1; $i<=$detailSize; $i++) {
        $index = $sheetNumber * $detailSize + $i;
        if (!isset($detailDataset[$index])) continue;
        $detail = $detailDataset[$index];
        $row = $i + 18;
        $sheet->setCellValue('D'.$row, $detail->name);
        $sheet->setCellValue('AD'.$row, $detail->quantity);
        $sheet->setCellValue('AL'.$row, $detail->unit);
        $sheet->setCellValue('AQ'.$row, $detail->unit_price);
        $sheet->setCellValue('AY'.$row, $detail->price);
      }

      // シート一枚目の処理
      if ($sheetNumber==0) {
        // 件名
        $sheet->setCellValue('H14', $bill->total);

        // 注文書番号
        $orderNumber = isset($bill->projectDetail->order_number) ?
          sprintf('注文書番号：%s', $bill->projectDetail->order_number) : "";
        $sheet->setCellValue('A41', $orderNumber);

        // 振込先
        $transferTos = explode(',', $bill->projectDetail->transfer_to);
        $infos = [];
        foreach($transferTos as $transferTo) {
          $type = config('common.transfer_to')[$transferTo]['type'];
          if ($type == '3') {
            $infos = [];
            $infos[] = config('common.transfer_to')[$transferTo]['info'][$bill->projectDetail->project->group_company_id]['info1'];
            $infos[] = config('common.transfer_to')[$transferTo]['info'][$bill->projectDetail->project->group_company_id]['info2'];
            $sheet->setCellValue('A16', '');
          } else {
            $prefix = empty($infos) ? '振込先：' : '　　　　';
            $infos[] = $prefix.config('common.transfer_to')[$transferTo]['info'][$bill->projectDetail->project->group_company_id]['info1'];
          }
        }
        foreach($infos as $index => $info) {
          $row = $index + 48;
          $sheet->setCellValue('A'.$row, $info);
        }

        $note = $bill->note;
        if ($sheetCount > 1) {
          $note .= "\n[請求書：1/".$sheetCount."枚目]";
          if (!$isInvoice) {
            $sheet->setCellValue('AY39', '－');
            $sheet->setCellValue('AY40', '－');
            $sheet->setCellValue('AY41', '－');
          } else {
            $sheet->setCellValue('AI39', '－');
            $sheet->setCellValue('AY39', '－');
            $sheet->setCellValue('AI40', '－');
            $sheet->setCellValue('AY40', '－');
          }
        }
        $sheet->getStyle('A42')->getAlignment()->setWrapText(true);
        $sheet->setCellValue('A42', trim($note));
      } else {
        $sheet->setCellValue('K18', "");
        $sheet->setCellValue('A42', '[請求書：'.($sheetNumber+1).'/'.$sheetCount.'枚目]');
      }

      if ($bill->total > 50000) {
        $sheet->setCellValue('A16', '');
      }

      // 最終シートの処理
      if ($sheetNumber == $sheetCount-1) {
        if (!$isInvoice) {
          $sheet->setCellValue('AY39', $bill->billing_price);
          $sheet->setCellValue('AY40', $bill->tax);
          $sheet->setCellValue('AY41', $bill->total);
        } else {
          $sheet->setCellValue('AI39', $bill->billing_price);
          $sheet->setCellValue('AY39', $bill->tax);
          $sheet->setCellValue('AI40', $bill->billing_price);
          $sheet->setCellValue('AY40', $bill->tax);     
        }
      } else {
        $sheet = clone $baseSheet;
        $sheet->setTitle('請求書_'.($sheetNumber+2));
        $spreadsheet->addSheet($sheet, $sheetNumber+1);
      }
    }

    $sheet = $spreadsheet->getSheetByName("納品書");
    $baseSheet = clone $sheet;
    $insertSheetIndex = $spreadsheet->getIndex($sheet) + 1;

    // シート分繰り返す
    for($sheetNumber=0; $sheetNumber<$sheetCount; $sheetNumber++) {
      // シート共通部
      $sheet->setCellValue('AZ2', (new Carbon($bill->billing_date))->format('Y年m月d日'));
      $sheet->setCellValue('A5', $bill->projectDetail->project->company->name);
//      $sheet->setCellValue('AW5', $bill->projectDetail->full_id);
      $billingNumber = $sheetNumber>0 ? $bill->projectDetail->full_id.'-'.($sheetNumber+1) : $bill->projectDetail->full_id.'-01';
      $sheet->setCellValue('AZ3', $billingNumber);
      $groupCompany = $bill->projectDetail->project->groupCompany;
      $sheet->setCellValue('AK7', $groupCompany->full_name);
      $sheet->setCellValue('AK8', '〒'.$groupCompany->postal_code);
      $sheet->setCellValue('AK9', $groupCompany->address1.' '.$groupCompany->address2);
      $sheet->setCellValue('AK10', 'TEL '.$groupCompany->tel.'  FAX '.$groupCompany->fax);
      $sheet->setCellValue('H13', $bill->projectDetail->subject);
      if ($isInvoice) {
        $sheet->setCellValue('AK11', '登録番号：T'.$groupCompany->corporate_number);
      }

      // 画像設定
      $imagePath = resource_path('templates/img/'.$groupCompany->image);
      (new Drawing())
        ->setPath($imagePath)
        ->setWorksheet($sheet)
        ->setResizeProportional(false)
        ->setCoordinates('AK5');

      $imagePath = resource_path('templates/img/'.$groupCompany->seal_image);
      (new Drawing())
        ->setPath($imagePath)
        ->setWorksheet($sheet)
        ->setResizeProportional(false)
        ->setWidth(115)
        ->setHeight(115)
        ->setCoordinates('AU4');

      for($i=1; $i<=$detailSize; $i++) {
        $index = $sheetNumber * $detailSize + $i;
        if (!isset($detailDataset[$index])) continue;
        $detail = $detailDataset[$index];
        $row = $i + 18;
        $sheet->setCellValue('D'.$row, $detail->name);
        $sheet->setCellValue('AD'.$row, $detail->quantity);
        $sheet->setCellValue('AL'.$row, $detail->unit);
        $sheet->setCellValue('AQ'.$row, $detail->unit_price);
        $sheet->setCellValue('AY'.$row, $detail->price);
      }

      // シート一枚目の処理
      if ($sheetNumber==0) {
        $sheet->setCellValue('H14', $bill->total);

        $note = $bill->note;
        // 複数シートあり
        if ($sheetCount > 1) {
          $note .= "\n[納品書：1/".$sheetCount."枚目]";
          if (!$isInvoice) {
            $sheet->setCellValue('AY39', '－');
            $sheet->setCellValue('AY40', '－');
            $sheet->setCellValue('AY41', '－');
          } else {
            $sheet->setCellValue('AI39', '－');
            $sheet->setCellValue('AY39', '－');
            $sheet->setCellValue('AI40', '－');
            $sheet->setCellValue('AY40', '－');
          }
        }
        $sheet->getStyle('A42')->getAlignment()->setWrapText(true);
        $sheet->setCellValue('A42', trim($note));
      } else {
        $sheet->setCellValue('K18', "");
        $sheet->setCellValue('A42', '[納品書：'.($sheetNumber+1).'/'.$sheetCount.'枚目]');
      }

      // 最終シートの処理
      if ($sheetNumber == $sheetCount-1) {
        if (!$isInvoice) {
          $sheet->setCellValue('AY39', $bill->billing_price);
          $sheet->setCellValue('AY40', $bill->tax);
          $sheet->setCellValue('AY41', $bill->total);
        } else {
          $sheet->setCellValue('AI39', $bill->billing_price);
          $sheet->setCellValue('AY39', $bill->tax);
          $sheet->setCellValue('AI40', $bill->billing_price);
          $sheet->setCellValue('AY40', $bill->tax);     
        }
      } else {
        $sheet = clone $baseSheet;
        $sheet->setTitle('納品書_'.($sheetNumber+2));
        $spreadsheet->addSheet($sheet, $insertSheetIndex++);
      }
    }

    $spreadsheet->setActiveSheetIndexByName('請求書');

    $fileName = sprintf(config('common.file.bill.name'), $bill->projectDetail->full_id);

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

  private function convertToBillData($data) {
    $billDataList = [];
    for($i=0; $i<count($data['number']); $i++) {
      if (empty($data['name'][$i]) && empty($data['quantity'][$i]) && empty($data['unit'][$i])
      && empty($data['unit_price'][$i]) && empty($data['price'][$i])) {
          continue;
      }
      $billData = [];
      $billData['name'] = $data['name'][$i];
      $billData['quantity'] = $data['quantity'][$i];
      $billData['unit'] = $data['unit'][$i];
      $billData['unit_price'] = $data['unit_price'][$i];
      $billData['price'] = $data['price'][$i];
      $billDataList[$data['number'][$i]] = $billData;
    }
    return $billDataList;
  }

  private function calcPlannedDepositDate(ProjectDetail $projectDetail, $billingDate) {
    $client = $projectDetail->project->company->client;
    $billingDate = new Carbon($billingDate);
    $plannedDepositDate = $billingDate->clone();
    if ($client->payment_day == 0) {

      $cutOffDay = 31;
      $paymentTerm = 1;
      $paymentDay = 31;
    } else {
      $cutOffDay = $client->cut_off_day;
      $paymentTerm = $client->payment_term;
      $paymentDay = $client->payment_day;
    }
    if ($billingDate->day > $cutOffDay) $paymentTerm++;
    // 入金月
    $plannedDepositDate->day = 1;
    $plannedDepositDate->addMonths($paymentTerm);
    // 末尾チェック
    $endOfMonthDay = $plannedDepositDate->clone()->endOfMonth()->day;
    if($endOfMonthDay < $paymentDay) {
      $paymentDay = $endOfMonthDay;
    }
    // 入金日
    $plannedDepositDate->day = $paymentDay;

    return $plannedDepositDate->format('Y-m-d');
  }

  private function storeBill(ProjectBill $bill, $data) {
    $bill->billing_date = $data['billing_date'];
    $bill->billing_price = $data['billing_price'];
    $bill->tax = $data['tax'];
    $bill->note = $data['note'];
    $bill->save();
    return $bill;
  }

  private function storeBillDetail(ProjectBillDetail $detail, $data) {
    $detail->name = $data['name'];
    $detail->quantity = $data['quantity'];
    $detail->unit = $data['unit'];
    $detail->unit_price = $data['unit_price'];
    $detail->price = $data['price'];
    $detail->save();
    return $detail;
  }

  private function storeProjectDetail(ProjectDetail $projectDetail, $data) {
    if (isset($data['billing_date'])) {
      $projectDetail->billing_date = $data['billing_date'];
    }
    if (isset($data['planned_deposit_date'])) {
      $projectDetail->planned_deposit_date = $data['planned_deposit_date'];
    }
    $projectDetail->save();
    return $projectDetail;
  }

  private function getNextBillNumber($projectDetailId) {
    return 1;
  }
}

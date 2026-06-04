<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Carbon\Carbon;
use App\Mail\TotalBillRequested;
use App\ProjectTotalBill;
use App\ProjectTotalBillDetail;
use App\ProjectBill;
use App\ProjectDetail;
use App\GroupCompany;
use App\Client;

class ProjectTotalBillService
{
  public function mergeProjectBillDetailsCheck($data) {
    $projectBills = ProjectBill::whereIn('id', $data['project_bill_id'])
      ->get();

    if (!$this->isSameClient($projectBills)) return "PTB_MPBD1";
    if (!$this->isSameGroupCompany($projectBills)) return "PTB_MPBD2";

    return "OK";
  }

  public function mergeProjectBillDetails($data) {
    $projectBillIds = $data['project_bill_id'];
    $mergeType = $data['merge_type'];
    $projectBills = ProjectBill::whereIn('id', $projectBillIds)
      ->orderBy('id', 'asc')
      ->get();

    if (!$this->isSameClient($projectBills)) return false;
    if (!$this->isSameGroupCompany($projectBills)) return false;

    $details = [];
    $orderNumbers = "";
    $index = 1;
    foreach($projectBills as $projectBill) {
      // 注文番号
      $orderNumber = $projectBill->projectDetail->order_number;
      if (isset($orderNumber)) $orderNumbers .= $orderNumber . ', ';

      // マージ種別毎に分岐
      if ($mergeType == 1) {
        // 案件名を明細にする(消費税もとの請求書のまま)
        $detail = [];
        $detail['name'] = $projectBill->projectDetail->subject;
        $detail['price'] = $projectBill->billing_price;
        $detail['quantity'] = $detail['unit'] = $detail['unit_price'] = "";
        $detail['detail_type'] = 1;
        $details[$index++] = $detail;

        $detail = [];
        $detail['price'] = $projectBill->tax;
        $detail['name'] = $detail['quantity'] = $detail['unit'] = $detail['unit_price'] = "";
        $detail['detail_type'] = 2;
        $details[$index++] = $detail;

      } elseif ($mergeType == 2) {
        // 案件名を明細にする(消費税再計算)
        $detail = [];
        $detail['name'] = $projectBill->projectDetail->subject;
        $detail['price'] = $projectBill->billing_price;
        $detail['quantity'] = $detail['unit'] = $detail['unit_price'] = "";
        $detail['detail_type'] = 1;
        $details[$index++] = $detail;

      } elseif ($mergeType == 3) {
        // 請求書の明細を引き継ぐ(消費税再計算)
        $detail = [];
        $detail['name'] = $projectBill->projectDetail->subject;
        $detail['quantity'] = $detail['unit'] = $detail['unit_price'] = $detail['price'] = "";
        $detail['detail_type'] = 1;
        $details[$index++] = $detail;

        foreach($projectBill->projectBillDetails as $billDetail) {
          $detail = [];
          $detail['name'] = $billDetail->name;
          $detail['quantity'] = $billDetail->quantity;
          $detail['unit'] = $billDetail->unit;
          $detail['unit_price'] = $billDetail->unit_price;
          $detail['price'] = $billDetail->price;
          $detail['detail_type'] = 3;
          $details[$index++] = $detail;
        }
      }
      //$details[$index++] = ['name' => "", 'price' => "", 'quantity' => "", 'unit' => "", 'unit_price' => "", 'is_tax' => false];
    }
    //array_pop($details);
    $orderNumbers = rtrim($orderNumbers, ', ');

    $maxDetailNumber = count($details) > 12 ? count($details) : 12;

    $data = [
      'groupCompany' => $projectBills[0]->projectDetail->project->groupCompany,
      'company' => $projectBills[0]->projectDetail->project->company,
      'mergeType' => $mergeType,
      'details' => $details,
      'maxDetailNumber' => $maxDetailNumber,
      'projectBillIds' => implode(',', $projectBillIds),
      'orderNumbers' => $orderNumbers,
    ];

    return $data;
  }


  public function addTotalBill($data) {
    // 請求チェック

    // 売上会社取得
    $groupCompanyId = $this->getGroupCompanyId($data);
    if (!isset($groupCompanyId)) {
      // 売上会社が共通でない
      return false;
    }

    // 合計請求
    $newNumber = $this->createTotalBillNumber($groupCompanyId);
    $totalBill = new ProjectTotalBill;
    $totalBill->group_company_id = $groupCompanyId;
    $totalBill->total_bill_code = $newNumber;
    $totalBill = $this->storeTotalBill($totalBill, $data);

    $totalBillDataList = [];
    if (isset($data['name'])) {
      $totalBillDataList = $this->convertToTotalBillData($data);
    }
    // 合計請求明細
    foreach($totalBillDataList as $number => $totalBillData) {
      $detail = new ProjectTotalBillDetail;
      $detail->project_total_bill_id = $totalBill->id;
      $detail->detail_number = $number;
      $detail = $this->storeTotalBillDetail($detail, $totalBillData);
    }

    // 入金予定日計算
    $data['planned_deposit_date'] = null;

    // 請求書
    $projectBillIds = explode(',', $data['project_bill_id']);
    foreach($projectBillIds as $projectBillId) {
      $bill = ProjectBill::find($projectBillId);
      $billData = ['total_bill_id' => $totalBill->id, 'billing_date' => $data['billing_date']];
      $this->storeProjectBill($bill, $billData);

      // プロジェクト詳細 請求日のみ更新
      $projectDetail = $bill->projectDetail;
      if (!isset($data['planned_deposit_date'])) {
        $data['planned_deposit_date'] = $this->calcPlannedDepositDate($projectDetail->project->company->client, $data['billing_date']);
      }
      $this->storeProjectDetailBillingDate($projectDetail, $data);
    }

    return $totalBill;
  }

  public function updateTotalBill($projectTotalBillId, $data) {
    // プロジェクト
    $totalBill = ProjectTotalBill::find($projectTotalBillId);
    $totalBill = $this->storeTotalBill($totalBill, $data);

    $details = ProjectTotalBillDetail::where('project_total_bill_id', $projectTotalBillId)
      ->get();

    foreach($details as $detail) {
      // 完全削除
      $detail->forceDelete();
    }

    $totalBillDataList = [];
    if (isset($data['number'])) {
      $totalBillDataList = $this->convertToTotalBillData($data);
    }
    // 見積り明細
    foreach($totalBillDataList as $number => $totalBillData) {
      $detail = new ProjectTotalBillDetail;
      $detail->project_total_bill_id = $totalBill->id;
      $detail->detail_number = $number;
      $detail = $this->storeTotalBillDetail($detail, $totalBillData);
    }

    // 請求書
    // 入金予定日計算
    $data['planned_deposit_date'] = null;

    foreach($totalBill->projectBills as $childBill) {
      $this->storeProjectBill($childBill, $data);
      // プロジェクト詳細 請求日のみ更新
      $projectDetail = $childBill->projectDetail;
      if (!isset($data['planned_deposit_date'])) {
        $data['planned_deposit_date'] = $this->calcPlannedDepositDate($projectDetail->project->company->client, $data['billing_date']);
      }
      $this->storeProjectDetailBillingDate($projectDetail, $data);
    }

    return $totalBill;
  }

  public function updateBillInfoCheck($data) {

    if (isset($data['bill_status'])) {
      if ($data['bill_status'] == 2) {
        // 請求済
        if (!isset($data['bill_sent_date'])) return 'PTB_UBI1';
        if (!isset($data['planned_deposit_date'])) return 'PTB_UBI2';
      }
    }

    return 'OK';
  }

  public function updateBillInfo($projectTotalBillId, $data) {
    $totalBill = ProjectTotalBill::find($projectTotalBillId);
    $this->storeTotalBillInfo($totalBill, $data);

    foreach($totalBill->projectBills as $projectBill) {
      $this->storeProjectBill($projectBill, $data);

      $projectDetail = $projectBill->projectDetail;
      $this->storeProjectDetail($projectDetail, $data);
    }
  }

  public function searchProjectTotalBills($params, $pageSize=0) {
    $model = ProjectTotalBill::where('project_total_bills.id', '>', '0')
            ->orderBy('total_bill_code','desc');
    // 売上会社
    if (isset($params['group_company'])) {
      $model = $model->whereHas('ProjectBills', function($q) use($params){
        $q = $q->whereHas('ProjectDetail', function($q) use($params){
          $q->whereHas('Project', function($q) use($params) {
            $q->where('group_company_id', $params['group_company']);
          });
        });
      });
    }
    // 請求コード
    if (isset($params['total_bill_code'])) $model = $model->where('total_bill_code', 'like', "%{$params['total_bill_code']}%");
    // 取引先名
    if (isset($params['company_name'])) {
      $model = $model->whereHas('ProjectBills', function($q) use($params){
        $q = $q->whereHas('ProjectDetail', function($q) use($params){
          $q->whereHas('Project', function($q) use($params){
            $q->whereHas('Company', function($q) use($params){
              $q->where('name', 'like', "%{$params['company_name']}%")
                ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
            });
          });
        });
      });
    }
    // 件名
    if (isset($params['title'])) $model=$model->where('title', 'like', "%{$params['title']}%");
    // 部門  2021-04 add 
    if (isset($params['dept_id'])) {
      $model = $model->whereHas('ProjectBills', function($q) use($params){
        $q = $q->whereHas('ProjectDetail', function($q) use($params){
          $q->where('dept_id', $params['dept_id']);
        });
      });
    }
    // 請求状態
    if (isset($params['bill_status'])) $model = $model->where('bill_status', $params['bill_status']);
    // 請求日
    if (isset($params['billing_date1'])) $model=$model->whereDate('billing_date', '>=', $params['billing_date1']);
    if (isset($params['billing_date2'])) $model=$model->whereDate('billing_date', '<=', $params['billing_date2']);
    // 請求金額
    if (isset($params['billing_price1'])) $model=$model->where('billing_price', '>=', $params['billing_price1']);
    if (isset($params['billing_price2'])) $model=$model->where('billing_price', '<=', $params['billing_price2']);
    // 備考
    if (isset($params['note'])) $model=$model->where('note', 'like', "%{$params['note']}%");
    // $model = $model->join('project_details', 'project_details.id', '=', 'project_bills.project_detail_id')
    //   ->select('project_bills.*')
    //   ->orderBy('project_bills.created_at');
      // ->orderBy('project_details.project_id', 'desc')
      // ->orderBy('project_details.detail_number', 'desc');

    $model = $model->with(['projectBills']);

    $bills = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $bills;
  }

  public function getProjectTotalBill($totalBillId) {
    $bill = ProjectTotalBill::find($totalBillId);
    return $bill;
  }

  public function deleteProjectTotalBill($totalBillId) {
    $bill = $this->getProjectTotalBill($totalBillId);

    foreach($bill->projectBills as $childBill) {
      $this->storeProjectBill($childBill, ['total_bill_id' => null]);
    }
    $bill->delete();

    foreach($bill->projectTotalBillDetails as $detail) {
      $detail->delete();
    }
  }

  /**
   * Excel出力
   *
   * @param string $total_bill_id
   */
  public function export($total_bill_id,$invoice=0) {
    // 合計請求書モデル取得
    $totalBill = ProjectTotalBill::with(['projectBills', 'projectTotalBillDetails'])
      ->find($total_bill_id);

    $invoiceStartDate = new Carbon(config('common.invoice_start_date'));

    // 合計請求書のテンプレ取得
    if ($invoice==0&&$totalBill->billing_date<$invoiceStartDate->format('Y-m-d')) {
      $isInvoice = false;
      $spreadsheet = IOFactory::load(resource_path('templates/excel/projecttotalbill.xlsx'));
    } else {
      $isInvoice = true;
      $spreadsheet = IOFactory::load(resource_path('templates/excel/projecttotalbillinvoice.xlsx'));
    }

    $sheet = $spreadsheet->getSheetByName("請求書");
    $baseSheet = clone $sheet;

    // 合計請求明細の連想配列を生成
    $detailDataset = [];
    foreach($totalBill->projectTotalBillDetails as $detail) {
      $detailDataset[$detail->detail_number] = $detail;
    }

    // Excelシートの明細行のサイズ取得
    $detailSize = config('common.file.totalbill.detailSize');

    // Excelのシート数を算出
    $sheetCount = floor(end($detailDataset)->detail_number / $detailSize);
    if((end($detailDataset)->detail_number % $detailSize) > 0) $sheetCount++;

    // シート分繰り返す
    for($sheetNumber=0; $sheetNumber<$sheetCount; $sheetNumber++) {
      // シート共通部
      $sheet->setCellValue('AZ2', (new Carbon($totalBill->billing_date))->format('Y年m月d日'));
      $sheet->setCellValue('A5', $totalBill->projectBills[0]->projectDetail->project->company->name);
//      $sheet->setCellValue('AW5', $totalBill->projectDetail->full_id);
      $billingNumber = $sheetNumber>0 ? $totalBill->total_bill_code.'-'.($sheetNumber+1) : $totalBill->total_bill_code;
      $sheet->setCellValue('AZ3', $billingNumber);
      $groupCompany = $totalBill->projectBills[0]->projectDetail->project->groupCompany;
      $sheet->setCellValue('AK7', $groupCompany->full_name);
      $sheet->setCellValue('AK8', '〒'.$groupCompany->postal_code);
      $sheet->setCellValue('AK9', $groupCompany->address1.' '.$groupCompany->address2);
      $sheet->setCellValue('AK10', 'TEL '.$groupCompany->tel.'  FAX '.$groupCompany->fax);
      $sheet->setCellValue('H13', $totalBill->title);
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
        $name = $detail->detail_type==3 ? '    '.$detail->name : $detail->name;
        $sheet->setCellValue('D'.$row, $name);
        $sheet->setCellValue('AD'.$row, $detail->quantity);
        $sheet->setCellValue('AL'.$row, $detail->unit);
        $unitPrice = $detail->detail_type==2 ? '(消費税)' : $detail->unit_price;
        $sheet->setCellValue('AQ'.$row, $unitPrice);
        $sheet->setCellValue('AY'.$row, $detail->price);
      }

      // シート一枚目の処理
      if ($sheetNumber==0) {
        // 件名
        $sheet->setCellValue('H14', $totalBill->total);

        // 注文書番号
        $orderNumber = isset($totalBill->orderNumbers) ?
          sprintf('注文書番号: %s', $totalBill->orderNumbers) : "";
        $sheet->setCellValue('A41', $orderNumber);

        // 振込先
        $transferTos = explode(',', $totalBill->projectBills[0]->projectDetail->transfer_to);
        $infos = [];
        foreach($transferTos as $transferTo) {
          $type = config('common.transfer_to')[$transferTo]['type'];
          if ($type == '3') {
            $infos = [];
            $infos[] = config('common.transfer_to')[$transferTo]['info'][$totalBill->projectBills[0]->projectDetail->project->group_company_id]['info1'];
            $infos[] = config('common.transfer_to')[$transferTo]['info'][$totalBill->projectBills[0]->projectDetail->project->group_company_id]['info2'];
            $sheet->setCellValue('A16', '');
          } else {
            $prefix = empty($infos) ? '振込先：' : '　　　　';
            $infos[] = $prefix.config('common.transfer_to')[$transferTo]['info'][$totalBill->projectBills[0]->projectDetail->project->group_company_id]['info1'];
          }
        }
        foreach($infos as $index => $info) {
          $row = $index + 48;
          $sheet->setCellValue('A'.$row, $info);
        }

        $note = $totalBill->note;
        // 複数シートあり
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

      if ($totalBill->total > 50000) {
        $sheet->setCellValue('A16', '');
      }

      // 最終シートの処理
      if ($sheetNumber == $sheetCount-1) {
        if (!$isInvoice) {
          $sheet->setCellValue('AY39', $totalBill->billing_price);
          $sheet->setCellValue('AY40', $totalBill->tax);
          $sheet->setCellValue('AY41', $totalBill->total);
        } else {
          $sheet->setCellValue('AI39', $totalBill->billing_price);
          $sheet->setCellValue('AY39', $totalBill->tax);
          $sheet->setCellValue('AI40', $totalBill->billing_price);
          $sheet->setCellValue('AY40', $totalBill->tax);     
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
      $sheet->setCellValue('AZ2', (new Carbon($totalBill->billing_date))->format('Y年m月d日'));
      $sheet->setCellValue('A5', $totalBill->projectBills[0]->projectDetail->project->company->name);
//      $sheet->setCellValue('AW5', $totalBill->projectDetail->full_id);
      $billingNumber = $sheetNumber>0 ? $totalBill->total_bill_code.'-'.($sheetNumber+1) : $totalBill->total_bill_code;
      $sheet->setCellValue('AZ3', $billingNumber);
      $groupCompany = $totalBill->projectBills[0]->projectDetail->project->groupCompany;
      $sheet->setCellValue('AK7', $groupCompany->full_name);
      $sheet->setCellValue('AK8', '〒'.$groupCompany->postal_code);
      $sheet->setCellValue('AK9', $groupCompany->address1.' '.$groupCompany->address2);
      $sheet->setCellValue('AK10', 'TEL '.$groupCompany->tel.'  FAX '.$groupCompany->fax);
      $sheet->setCellValue('H13', $totalBill->title);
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
        $name = $detail->detail_type==3 ? '    '.$detail->name : $detail->name;
        $sheet->setCellValue('D'.$row, $name);
        $sheet->setCellValue('AD'.$row, $detail->quantity);
        $sheet->setCellValue('AL'.$row, $detail->unit);
        $unitPrice = $detail->detail_type==2 ? '(消費税)' : $detail->unit_price;
        $sheet->setCellValue('AQ'.$row, $unitPrice);
        $sheet->setCellValue('AY'.$row, $detail->price);
      }

      // シート一枚目の処理
      if ($sheetNumber==0) {
        $sheet->setCellValue('H14', $totalBill->total);

        $note = $totalBill->note;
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
          $sheet->setCellValue('AY39', $totalBill->billing_price);
          $sheet->setCellValue('AY40', $totalBill->tax);
          $sheet->setCellValue('AY41', $totalBill->total);
        } else {
          $sheet->setCellValue('AI39', $totalBill->billing_price);
          $sheet->setCellValue('AY39', $totalBill->tax);
          $sheet->setCellValue('AI40', $totalBill->billing_price);
          $sheet->setCellValue('AY40', $totalBill->tax);     
        }
      } else {
        $sheet = clone $baseSheet;
        $sheet->setTitle('納品書_'.($sheetNumber+2));
        $spreadsheet->addSheet($sheet, $insertSheetIndex++);
      }
    }

    $spreadsheet->setActiveSheetIndexByName('請求書');

    $fileName = sprintf(config('common.file.bill.name'), $totalBill->total_bill_code);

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

  private function getGroupCompanyId($data) {
    $groupCompanyId = null;
    $projectBillIds = explode(',', $data['project_bill_id']);
    foreach($projectBillIds as $projectBillId) {
      $projectBill = ProjectBill::find($projectBillId);
      $tempGroupCompanyId = $projectBill->projectDetail->project->group_company_id;
      if (!isset($groupCompanyId)) {
        $groupCompanyId = $tempGroupCompanyId;
      } else {
        if ($groupCompanyId != $tempGroupCompanyId) return null;
      }
    }
    return $groupCompanyId;
  }

  private function convertToTotalBillData($data) {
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
      $billData['detail_type'] = $data['detail_type'][$i];
      $billDataList[$data['number'][$i]] = $billData;
    }
    return $billDataList;
  }

  private function storeTotalBill(ProjectTotalBill $totalBill, $data) {
    $totalBill->title = $data['title'];
    $totalBill->billing_date = $data['billing_date'];
    $totalBill->billing_price = $data['billing_price'];
    $totalBill->tax = $data['tax'];
    $totalBill->note = $data['note'];
    $totalBill->merge_type = $data['merge_type'];
    $totalBill->save();
    return $totalBill;
  }

  private function storeTotalBillInfo(ProjectTotalBill $totalBill, $data) {
    $totalBill->billing_date = $data['billing_date'];
    $totalBill->bill_status = $data['bill_status'];
    $totalBill->save();
    return $totalBill;
  }

  private function storeTotalBillDetail(ProjectTotalBillDetail $detail, $data) {
    $detail->name = $data['name'];
    $detail->quantity = $data['quantity'];
    $detail->unit = $data['unit'];
    $detail->unit_price = $data['unit_price'];
    $detail->price = $data['price'];
    $detail->detail_type = $data['detail_type'];
    $detail->save();
    return $detail;
  }

  private function storeProjectBill(ProjectBill $bill, $data) {
    if (isset($data['total_bill_id'])) $bill->project_total_bill_id = $data['total_bill_id'];
    if (isset($data['billing_date'])) $bill->billing_date = $data['billing_date'];
    $bill->save();
    return $bill;
  }

  private function storeProjectDetail(ProjectDetail $detail, $data) {
    if (isset($data['bill_status'])) $detail->bill_status = $data['bill_status'];
    if (isset($data['billing_date'])) $detail->billing_date = $data['billing_date'];
    $detail->bill_sent_date = isset($data['bill_sent_date']) ? $data['bill_sent_date'] : null;
    $detail->planned_deposit_date = isset($data['planned_deposit_date']) ? $data['planned_deposit_date'] : null;
    $detail->save();
    return $detail;
  }

  private function storeProjectDetailBillingDate(ProjectDetail $detail, $data) {
    $detail->billing_date = $data['billing_date'];
    if (isset($data['planned_deposit_date'])) $detail->planned_deposit_date = $data['planned_deposit_date'];
    $detail->save();
    return $detail;
  }

  private function createTotalBillNumber($groupCompanyId) {
    $groupCompany = GroupCompany::where('id', '=', $groupCompanyId)->first();
    $date = Carbon::today();

    $year = ($groupCompany->starting_month <= $date->month) ? $date->year : $date->year-1;
    $prefix = substr(strval($year),2).'G'.$groupCompanyId;

    $latestTotalBill = ProjectTotalBill::withTrashed()
      ->where('total_bill_code', 'like', "{$prefix}%")
      ->orderBy('total_bill_code', 'desc')
      ->first();

    $nextNumber = ($latestTotalBill == null) ? 1 : intval(substr($latestTotalBill->total_bill_code, 4, 4))+1;

    $totalBill = ProjectTotalBill::where('group_company_id', $groupCompanyId)
      ->orderBy('total_bill_code', 'desc')->first();

    return $prefix.sprintf('%04d', $nextNumber);
  }

  private function isSameGroupCompany($projectBills) {
    $groupCompanyId = null;
    foreach($projectBills as $projectBill) {
      if(isset($groupCompanyId) && $projectBill->projectDetail->project->group_company_id != $groupCompanyId) {
        return false;
      }
      $groupCompanyId = $projectBill->projectDetail->project->group_company_id;
    }
    return true;
  }

  private function isSameClient($projectBills) {
    $companyId = null;
    foreach($projectBills as $projectBill) {
      if(isset($companyId) && $projectBill->projectDetail->project->company_id != $companyId) {
        return false;
      }
      $companyId = $projectBill->projectDetail->project->company_id;
    }
    return true;
  }

  private function calcPlannedDepositDate(Client $client, $billingDate) {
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
    if ($billingDate->day > $client->cut_off_day) $paymentTerm++;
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
}

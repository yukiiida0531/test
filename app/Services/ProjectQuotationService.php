<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Carbon\Carbon;
use App\ProjectDetail;
use App\ProjectQuotation;
use App\ProjectQuotationDetail;
use App\ProjectBill;
use App\ProjectBillDetail;

class ProjectQuotationService
{
  public function addQuotation($projectDetailId, $data) {
    // 見積り
    $newNumber = $this->getNextQuotationNumber($projectDetailId);
    $quotation = new ProjectQuotation;
    $quotation->project_detail_id = $projectDetailId;
    $quotation->quotation_number = $newNumber;
    $quotation = $this->storeQuotation($quotation, $data);

    $quotationDataList = [];
    if (isset($data['name'])) {
      $quotationDataList = $this->convertToQuotationData($data);
    }
    // 見積り明細
    foreach($quotationDataList as $number => $quotationData) {
      $detail = new ProjectQuotationDetail;
      $detail->project_quotation_id = $quotation->id;
      $detail->detail_number = $number;
      $detail = $this->storeQuotationDetail($detail, $quotationData);
    }

    // 確定見積番号の設定/解除
    $projectDetail = ProjectDetail::find($projectDetailId);
    if (isset($data['confirm']) && $data['confirm'] == 'on') {
      $this->setProjectDetailConfirmQuotationNumber($projectDetail, $quotation->id);

      // 請求種別が定期種別なら請求書作成
      if ($projectDetail->project->bill_type == 2) {

        $numberOfDetails = $projectDetail->project->projectDetails()->count();
        $diff = config('common.bill_display_month')[$projectDetail->project->bill_display_month]['value'];

        $projectDetails = $projectDetail->project->projectDetails;

        $isHalf = false;
        $halfTypes = [];
        foreach($projectDetails as $index => $detail) {

          $startDate = new Carbon($detail->started_date);
          $startDate->day = 1;

          $halfType = 0;

          // 前が存在するか
          if (isset($projectDetails[$index-1])) {
            $prevDetail = $projectDetails[$index-1];
            $prevStartDate = new Carbon($prevDetail->started_date);
            $prevEndDate = new Carbon($prevDetail->acceptance_date);
            if ($startDate->year == $prevStartDate->year && $startDate->month == $prevStartDate->month) {
              $halfType = 2;
              $isHalf = true;
            }
          }

          // 後が存在するか
          if (isset($projectDetails[$index+1])) {
            $nextDetail = $projectDetails[$index+1];
            $nextStartDate = new Carbon($nextDetail->started_date);
            $nextEndDate = new Carbon($nextDetail->acceptance_date);
            if ($startDate->year == $nextStartDate->year && $startDate->month == $nextStartDate->month) {
              $halfType = 1;
              $isHalf = true;
            }
          }
          $halfTypes[] = $halfType;
        }

        // 請求書作成
        foreach($projectDetails as $index => $detail) {
          $bill = $detail->projectBill;
          if (isset($bill)) $bill->delete();

          $startDate = new Carbon($detail->started_date);
          $startDate->day = 1;
          $endDate = new Carbon($detail->acceptance_date);
          $endDate->day = 1;
          $diffYear = $endDate->year - $startDate->year;
          $numberOfMonths = $endDate->month+$diffYear*12 - $startDate->month + 1;

          $data = [
            'numberOfMonths' => $numberOfMonths,
            'startMonth' => $startDate->addMonth($diff)->format('Y年m月'),
            'endMonth' => $endDate->addMonth($diff)->format('Y年m月'),
            'billingPrice' => $quotation->quoted_price / $numberOfDetails,
            'tax' => $quotation->tax / $numberOfDetails,
            'subject' => $detail->subject,
            'isHalf' => $isHalf,
            'halfType' => $halfTypes[$index],
          ];

          $this->createProjectBillForRegularlyBilling($detail->id, $data);
        }
      }

    } else if (!isset($data['confirm']) && $projectDetail->confirmedQuotation->quotation_number == $number) {
      $this->removeProjectDetailConfirmQuotationNumber($projectDetail);
    }
    return $quotation;
  }

  public function updateQuotation($projectDetailId, $number, $data) {
    // プロジェクト
    $quotation = ProjectQuotation::where('project_detail_id', $projectDetailId)
      ->where('quotation_number', $number)->first();
    $this->storeQuotation($quotation, $data);

    $quotationDetails = ProjectQuotationDetail::where('project_quotation_id', $quotation->id)
      ->get();

    foreach($quotationDetails as $quotationDetail) {
      // 完全削除
      $quotationDetail->forceDelete();
    }

    $quotationDataList = [];
    if (isset($data['number'])) {
      $quotationDataList = $this->convertToQuotationData($data);
    }
    // 見積り明細
    foreach($quotationDataList as $detailNumber => $quotationData) {
      $quotationDetail = new ProjectQuotationDetail;
      $quotationDetail->project_quotation_id = $quotation->id;
      $quotationDetail->detail_number = $detailNumber;
      $quotationDetail = $this->storeQuotationDetail($quotationDetail, $quotationData);
    }

    // 確定見積番号の設定/解除
    $projectDetail = ProjectDetail::find($projectDetailId);
    if (isset($data['confirm']) && $data['confirm'] == 'on') {
      $this->setProjectDetailConfirmQuotationNumber($projectDetail, $quotation->id);

      // 請求種別が定期種別なら請求書作成
      if ($projectDetail->project->bill_type == 2) {

        $numberOfDetails = $projectDetail->project->projectDetails()->count();
        $diff = config('common.bill_display_month')[$projectDetail->project->bill_display_month]['value'];

        $projectDetails = $projectDetail->project->projectDetails;

        $isHalf = false;
        $halfTypes = [];
        foreach($projectDetails as $index => $detail) {

          $startDate = new Carbon($detail->started_date);
          $startDate->day = 1;

          $halfType = 0;

          // 前が存在するか
          if (isset($projectDetails[$index-1])) {
            $prevDetail = $projectDetails[$index-1];
            $prevStartDate = new Carbon($prevDetail->started_date);
            $prevEndDate = new Carbon($prevDetail->acceptance_date);
            if ($startDate->year == $prevStartDate->year && $startDate->month == $prevStartDate->month) {
              $halfType = 2;
              $isHalf = true;
            }
          }

          // 後が存在するか
          if (isset($projectDetails[$index+1])) {
            $nextDetail = $projectDetails[$index+1];
            $nextStartDate = new Carbon($nextDetail->started_date);
            $nextEndDate = new Carbon($nextDetail->acceptance_date);
            if ($startDate->year == $nextStartDate->year && $startDate->month == $nextStartDate->month) {
              $halfType = 1;
              $isHalf = true;
            }
          }
          $halfTypes[] = $halfType;
        }

        // 請求書作成
        foreach($projectDetails as $index => $detail) {
          $bill = $detail->projectBill;
          if (isset($bill)) {
            if (substr($detail->bill_status,0,1) >= 2) {
              continue;
            }
            $bill->delete();
          }

          $startDate = new Carbon($detail->started_date);
          $startDate->day = 1;
          $endDate = new Carbon($detail->acceptance_date);
          $endDate->day = 1;
          $diffYear = $endDate->year - $startDate->year;
          $numberOfMonths = $endDate->month+$diffYear*12 - $startDate->month + 1;

          $data = [
            'numberOfMonths' => $numberOfMonths,
            'startMonth' => $startDate->addMonth($diff)->format('Y年m月'),
            'endMonth' => $endDate->addMonth($diff)->format('Y年m月'),
            'billingPrice' => $quotation->quoted_price / $numberOfDetails,
            'tax' => $quotation->tax / $numberOfDetails,
            'subject' => $detail->subject,
            'isHalf' => $isHalf,
            'halfType' => $halfTypes[$index],
          ];

          $this->createProjectBillForRegularlyBilling($detail->id, $data);
        }
      }

    } else if (!isset($data['confirm']) && $projectDetail->confirmedQuotation->quotation_number == $number) {
      $this->removeProjectDetailConfirmQuotationNumber($projectDetail);
    }


    return $quotation;
  }

  private function createProjectBillForRegularlyBilling($projectDetailId, $data) {
    $bill = new ProjectBill;
    $bill->project_detail_id = $projectDetailId;
    $bill->billing_date = Carbon::now()->format('Y-m-d');
    $bill->billing_price = $data['billingPrice'];
    $bill->tax = $data['tax'];
    $bill->save();

    $detail = new ProjectBillDetail;
    $detail->project_bill_id = $bill->id;
    $detail->detail_number = 1;
    $detail->name = $data['subject'];
    $detail->quantity = $data['isHalf'] ? '1' : $data['numberOfMonths'];
    $detail->unit = $data['isHalf'] ? '半月' : '月';
    $detail->unit_price = $data['isHalf'] ? null : $data['billingPrice'] / $data['numberOfMonths'];
    $detail->price = $data['billingPrice'];
    $detail->save();

    $detail = new ProjectBillDetail;
    $detail->project_bill_id = $bill->id;
    $detail->detail_number = 2;
    $name = '  '.$data['startMonth'];
    if (!$data['isHalf']) {
      if ($data['startMonth']!=$data['endMonth']) $name .= '～'.$data['endMonth'];
    } else {
      if ($data['halfType'] == 1) $name .= '(前期)';
      else if ($data['halfType'] == 2) $name .= '(後期)';
    }
    $name .= '分';
    $detail->name = $name;
    $detail->save();
  }

  public function searchProjectQuotations($params, $pageSize=0) {
    $model = ProjectQuotation::where('project_quotations.id', '>', '0');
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
    // 見積コード
    if (isset($params['full_quotation_number'])) {
      $temp = explode('-', $params['full_quotation_number']);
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
      if (isset($temp[2])) {
        $quotationNumber = $temp[2];
        $model=$model->where('quotation_number', $quotationNumber);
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
    // 部門 2021-04 add
    if (isset($params['dept_id'])) {
      $model = $model->whereHas('ProjectDetail', function ($q) use ($params) {
        $q->where('dept_id', $params['dept_id']);
      });
    }
    // 責任者
    if (isset($params['representative_id'])) {
      $model = $model->whereHas('ProjectDetail', function ($q) use ($params) {
        $q->where('representative_id', $params['representative_id']);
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
    // 見積日
    if (isset($params['quoted_date1'])) $model=$model->whereDate('quoted_date', '>=', $params['quoted_date1']);
    if (isset($params['quoted_date2'])) $model=$model->whereDate('quoted_date', '<=', $params['quoted_date2']);
    // 見積金額
    if (isset($params['quoted_price1'])) $model=$model->where('quoted_price', '>=', $params['quoted_price1']);
    if (isset($params['quoted_price2'])) $model=$model->where('quoted_price', '<=', $params['quoted_price2']);
    // 備考
    if (isset($params['note'])) $model=$model->where('project_quotations.note', 'like', "%{$params['note']}%");

    $model = $model->join('project_details', 'project_details.id', '=', 'project_quotations.project_detail_id')
      ->select('project_quotations.*')
      ->orderBy('project_quotations.created_at', 'desc');
      // ->orderBy('project_details.project_id', 'desc')
      // ->orderBy('project_details.detail_number', 'desc')
      // ->orderBy('project_quotations.quotation_number', 'desc');

    $model = $model->with('projectDetail');

    $quotations = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $quotations;
  }

  public function getEmptyProjectQuotation($projectDetailId) {
    $quotation = new ProjectQuotation;
    $quotation->project_detail_id = $projectDetailId;
    return $quotation;
  }

  public function getProjectQuotation($projectDetailId, $number) {
    $quotation = ProjectQuotation::where('project_detail_id', $projectDetailId)
      ->where('quotation_number', $number)
      ->with(['projectDetail', 'projectQuotationDetails'])
      ->first();

    return $quotation;
  }

  public function deleteProjectQuotation($projectDetailId, $number) {
    $projectDetail = ProjectDetail::find($projectDetailId);

    if ($projectDetail->confirmedQuotation->quotation_number == $number) {
      $this->setProjectDetailConfirmQuotationNumber($projectDetail, null);
    }

    $quotation = $this->getProjectQuotation($projectDetailId, $number);
    $quotation->delete();

    foreach($quotation->projectQuotationDetails as $detail) {
      $detail->delete();
    }
  }

  /**
   * Excel出力
   *
   * @param string $projectDetailId
   * @param string $number
   */
  public function export($projectDetailId, $number,$pattern=null) {
    // 見積モデル取得
    $quotation = ProjectQuotation::where('project_detail_id', $projectDetailId)
      ->where('quotation_number', $number)
      ->with(['projectDetail', 'projectQuotationDetails'])
      ->first();

    // 見積書のテンプレ取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/projectquotation.xlsx'));
    $sheet = $spreadsheet->getSheetByName("見積書");
    $baseSheet = clone $sheet;

    // 見積明細の連想配列を生成
    $detailDataset = [];
    foreach($quotation->projectQuotationDetails as $detail) {
      $detailDataset[$detail->detail_number] = $detail;
    }

    // Excelシートの明細行のサイズ取得
    $detailSize = config('common.file.quotation.detailSize');

    // Excelのシート数を算出
    $sheetCount = floor(end($detailDataset)->detail_number / $detailSize);
    if((end($detailDataset)->detail_number % $detailSize) > 0) $sheetCount++;

    // シート分繰り返す
    for($sheetNumber=0; $sheetNumber<$sheetCount; $sheetNumber++) {
      // シート共通部
      $sheet->setCellValue('AZ2', (new Carbon($quotation->quoted_date))->format('Y年m月d日'));
      if (!empty($quotation->quoted_limit_date)) {
        $sheet->setCellValue('AZ4', (new Carbon($quotation->quoted_limit_date))->format('Y年m月d日'));
      } else {
        $sheet->setCellValue('AT4', '');

      }
      $sheet->setCellValue('A5', $quotation->projectDetail->project->company->name);
//      $sheet->setCellValue('AW5', $quotation->projectDetail->full_id);
      $quotationNumber = $sheetNumber>0 ? $quotation->full_quotation_number.'-'.($sheetNumber+1) : $quotation->full_quotation_number;
      $sheet->setCellValue('AZ3', $quotationNumber);
      $groupCompany = $quotation->projectDetail->project->groupCompany;
      $sheet->setCellValue('AK7', $groupCompany->full_name);
      $sheet->setCellValue('AK8', '〒'.$groupCompany->postal_code);
      $sheet->setCellValue('AK9', $groupCompany->address1.' '.$groupCompany->address2);
      $sheet->setCellValue('AK10', 'TEL '.$groupCompany->tel.'  FAX '.$groupCompany->fax);
      $sheet->setCellValue('H13', $quotation->projectDetail->subject);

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
          ->setOffsetY(10)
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
        $sheet->setCellValue('H14', $quotation->total);

        $note = $quotation->note;
        // 複数シートあり
        if ($sheetCount > 1) {
          $note .= "\n[見積書：1/".$sheetCount."枚目]";
          $sheet->setCellValue('AY39', '－');
          $sheet->setCellValue('AY40', '－');
          $sheet->setCellValue('AY41', '－');
        }
        $sheet->getStyle('A42')->getAlignment()->setWrapText(true);
        $sheet->setCellValue('A42', trim($note));
      } else {
        $sheet->setCellValue('K18', "");
        $sheet->setCellValue('A42', '[見積書：'.($sheetNumber+1).'/'.$sheetCount.'枚目]');
      }

      // 最終シートの処理
      if ($sheetNumber == $sheetCount-1) {
        $sheet->setCellValue('AY39', $quotation->quoted_price);
        $sheet->setCellValue('AY40', $quotation->tax);
        $sheet->setCellValue('AY41', $quotation->total);
      } else {
        $sheet = clone $baseSheet;
        $sheet->setTitle('見積書_'.($sheetNumber+2));
        $spreadsheet->addSheet($sheet, $sheetNumber+1);
      }
    }
    if ($pattern==1) {
      $fileName = "御見積書_".$quotation->projectDetail->subject."_".$quotation->full_quotation_number.".xlsx";

    } else {
      $fileName = sprintf(config('common.file.quotation.name'), $quotation->full_quotation_number);
      // $fileName = "御見積書_".$quotation->projectDetail->subject."_".$quotation->full_quotation_number;
    }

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

  private function setProjectDetailConfirmQuotationNumber(ProjectDetail $projectDetail, $quotationId) {
    $projectDetail->confirmed_quotation_id = $quotationId;
    $projectDetail->save();
  }

  private function removeProjectDetailConfirmQuotationNumber(ProjectDetail $projectDetail) {
    $projectDetail->confirmed_quotation_id = null;
    $projectDetail->save();
  }

  private function convertToQuotationData($data) {
    $quotationDataList = [];
    for($i=0; $i<count($data['number']); $i++) {
      if (empty($data['name'][$i]) && empty($data['quantity'][$i]) && empty($data['unit'][$i])
      && empty($data['unit_price'][$i]) && empty($data['price'][$i])) {
          continue;
      }
      $quotationData = [];
      $quotationData['name'] = $data['name'][$i];
      $quotationData['quantity'] = $data['quantity'][$i];
      $quotationData['unit'] = $data['unit'][$i];
      $quotationData['unit_price'] = $data['unit_price'][$i];
      $quotationData['price'] = $data['price'][$i];
      $quotationDataList[$data['number'][$i]] = $quotationData;
    }
    return $quotationDataList;
  }


  private function storeQuotation(ProjectQuotation $quotation, $data) {
    $quotation->quoted_date = $data['quoted_date'];
    $quotation->quoted_limit_date = $data['quoted_limit_date'];
    $quotation->quoted_price = $data['quoted_price'];
    $quotation->tax = $data['tax'];
    //$quotation->expiration_date = $data['expiration_date'];
    $quotation->note = $data['note'];
    $quotation->save();
    return $quotation;
  }

  private function storeQuotationDetail(ProjectQuotationDetail $detail, $data) {
    $detail->name = $data['name'];
    $detail->quantity = $data['quantity'];
    $detail->unit = $data['unit'];
    $detail->unit_price = $data['unit_price'];
    $detail->price = $data['price'];
    $detail->save();
    return $detail;
  }

  private function getNextQuotationNumber($projectDetailId) {
    $quotation = ProjectQuotation::where('project_detail_id', $projectDetailId)
      ->orderBy('quotation_number', 'desc')->first();

    $nextQuotationNumber = empty($quotation) ? 1 : $quotation->quotation_number+1;

    return $nextQuotationNumber;
  }
}

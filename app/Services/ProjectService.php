<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yasumi\Yasumi;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Mail\Project\ProjectCreated;
use App\Mail\Project\ProjectUpdated;
use App\Mail\Project\ProjectDeleted;
// use App\Mail\Project\BillRequested;
use App\Project;
use App\ProjectDetail;
use App\ProjectSupplier;
use App\ProjectQuotation;
use App\ProjectQuotationDetail;
use App\ProjectBill;
use App\ProjectBillDetail;
use App\GroupCompany;
use App\SalesDomain;
use App\SalesDivision;
use App\Dept;
use App\GroupMember;
use App\Client;
use App\Task;
use App\Order;
use App\User;
use App\ProjectTask;
use App\Holiday;
use App\DeptSegment;
use App\Segment;
use ProjectTaskService;
$currentRow = 0;

class ProjectService
{
  /**
   * 進捗別プロジェクト情報取得
   *
   * @param string $userId
   */
  public function getProjectsByProgress($userId) {
    // $dataset = [];

    // $today = Carbon::today();

    // // 先月完了
    // $lastMonthDay = $today->clone()->subMonths(1);
    // $firstDate = $lastMonthDay->clone()->firstOfMonth();
    // $lastDate = $lastMonthDay->clone()->lastOfMonth();

    // $user = User::find($userId);
    // $userIds = $user->getAllSubordinateIds();
    // array_push($userIds, $userId);

    // $model = ProjectDetail::where('progress', 9)
    //   ->whereDate('acceptance_date', '>=', $firstDate)
    //   ->whereDate('acceptance_date', '<=', $lastDate)
    //   ->whereNull('parent_id')
    //   ->where(function($q) use($userIds){
    //     $q->whereIn('representative_id', $userIds)
    //       ->orWhereHas('projectTasks', function($q) use($userIds){
    //         $q->whereIn('user_id', $userIds);
    //       });
    //   });

    // $dataset['lastMonthCompleted'] = $model->count();

    // // 今月完了
    // $firstDate = $today->clone()->firstOfMonth();
    // $lastDate = $today->clone()->lastOfMonth();

    // $model = ProjectDetail::where('progress', 9)
    //   ->whereDate('acceptance_date', '>=', $firstDate)
    //   ->whereDate('acceptance_date', '<=', $lastDate)
    //   ->whereNull('parent_id')
    //   ->where(function($q) use($userIds){
    //     $q->whereIn('representative_id', $userIds)
    //       ->orWhereHas('projectTasks', function($q) use($userIds){
    //         $q->whereIn('user_id', $userIds);
    //       });
    //   });

    // $dataset['thisMonthCompleted'] = $model->count();

    // // 完了予定
    // $model = ProjectDetail::whereIn('progress', [1,2,8])
    //   ->whereDate('acceptance_date', '>=', $firstDate)
    //   ->whereDate('acceptance_date', '<=', $lastDate)
    //   ->whereNull('parent_id')
    //   ->where(function($q) use($userIds){
    //     $q->whereIn('representative_id', $userIds)
    //       ->orWhereHas('projectTasks', function($q) use($userIds){
    //         $q->whereIn('user_id', $userIds);
    //       });
    //   });

    // $dataset['thisMonthToBecompleted'] = $model->count();

    // // 未完了
    // $model = ProjectDetail::whereIn('progress', [1,2,8])
    //   ->whereDate('acceptance_date', '<', $today)
    //   ->whereNull('parent_id')
    //   ->where(function($q) use($userIds){
    //     $q->whereIn('representative_id', $userIds)
    //       ->orWhereHas('projectTasks', function($q) use($userIds){
    //         $q->whereIn('user_id', $userIds);
    //       });
    //   });

    // $dataset['incomplete'] = $model->count();

    // 稼働日数計算　今日の稼働日数/当月の営業日数
    $dataset = [];
    $today = Carbon::today();

    $firstDate = $today->clone()->firstOfMonth();
    $lastDate = $today->clone()->lastOfMonth();

    $currentBusinessDays = $monthlyBusinessDays = 0;
    $holidays = Yasumi::create('Japan', $today->year, 'ja_JP');
    $targetDate = $firstDate;

    while($targetDate<=$lastDate) {
      if ($targetDate->IsWeekDay() && !$holidays->isHoliday($targetDate) && !$this->isHoliday($targetDate)) {
        if($targetDate<=$today) {
          $currentBusinessDays ++;
        }
        $monthlyBusinessDays ++;
      } 
      $targetDate = $targetDate->addDays(1);
    }

    $targetDate = ($currentBusinessDays == $monthlyBusinessDays) ? $lastDate : $today;

    $dataset['currentBusinessDays'] = $currentBusinessDays; // 当日迄の営業日数
    $dataset['monthlyBusinessDays'] = $monthlyBusinessDays; // 当月の営業日数
    $dataset['targetDate'] = $targetDate->format('Y-m-d');       // 今日の日付

    $user = User::find($userId);
    $userIds = $user->getAllSubordinateIds();
    array_push($userIds, $userId);

    $firstDate = $today->clone()->firstOfMonth();
    $lastDate = $today->clone()->lastOfMonth();

    // プロジェクト未完了
    $dataset['incomplete'] = $this->getIncomplete($targetDate,$userIds);
    // プロジェクト今月完了予定
    $dataset['thisMonthToBeCompleted'] = $this->getToBeCompleted($firstDate,$lastDate,$userIds);
    // プロジェクト今月未完了
    $dataset['thisMonthIncompleted'] = $this->getIncompleted($firstDate,$lastDate,$userIds);
    // プロジェクト今月完了
    $dataset['thisMonthCompleted'] = $this->getCompleted($firstDate,$lastDate,$userIds);

      // 先月完了
    $lastMonthDay = $today->clone()->subMonthsNoOverflow(1);
    $firstDate = $lastMonthDay->clone()->firstOfMonth();
    $lastDate = $lastMonthDay->clone()->lastOfMonth();

    // プロジェクト今月完了予定
    $dataset['lastMonthToBeCompleted'] = $this->getToBeCompleted($firstDate,$lastDate,$userIds);
    // プロジェクト今月未完了
    $dataset['lastMonthIncompleted'] = $this->getIncompleted($firstDate,$lastDate,$userIds);
    // プロジェクト今月完了
    $dataset['lastMonthCompleted'] = $this->getCompleted($firstDate,$lastDate,$userIds);

    return $dataset;
  }

  // プロジェクト未完了
  private function getIncomplete($targetDate,$userIds) {

    $model = ProjectDetail::whereIn('progress', [1,2,8])
      ->whereDate('acceptance_date', '<=', $targetDate)
      ->whereNull('parent_id')
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });

      return $model->count();
  }
  // プロジェクト完了予定
  private function getToBeCompleted($firstDate,$lastDate,$userIds) {

    $model = ProjectDetail::where('progress','<>',4)
      ->whereDate('acceptance_date', '>=', $firstDate)
      ->whereDate('acceptance_date', '<=', $lastDate)
      ->whereNull('parent_id')
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });

      return $model->count();
  }
  
  // プロジェクト未完了
  private function getIncompleted($firstDate,$lastDate,$userIds) {
    $model = ProjectDetail::where('progress','<>',4)
      ->where('progress','<>',9)
      ->whereDate('acceptance_date', '>=', $firstDate)
      ->whereDate('acceptance_date', '<=', $lastDate)
      ->whereNull('parent_id')
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });
    return $model->count();
  }

  // プロジェクト完了
  private function getCompleted($firstDate,$lastDate,$userIds) {
    $model = ProjectDetail::where('progress','=',9)
      ->whereDate('acceptance_date', '>=', $firstDate)
      ->whereDate('acceptance_date', '<=', $lastDate)
      ->whereNull('parent_id')
      ->where(function($q) use($userIds){
        $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
      });
    return $model->count();
  }

  /**
   * プロジェクト詳細存在確認
   *
   * @param string $projectId
   * @param string $detailNumber
   */
  public function existsProjectDetail($projectId, $detailNumber) {
    return ProjectDetail::where('project_id', $projectId)
      ->where('detail_number', $detailNumber)
      ->exists();
  }


  public function addProjectCheck($data) {
    // 売上会社＝受注先　かつ　請求種別≠0（請求なし）以外は
    $groupCompanyId = $data['group_company'];
    $groupCompany = GroupCompany::where('id', '=', $groupCompanyId)->first();
    if ($groupCompany->company_id==$data['company_id']&&$data['bill_type']!=0) {
      return 'P_AP3';
    }
    // 定期請求
    if ($data['bill_type'] == 2) {
      // 商談、見積のみ
      if (!in_array($data['progress'], [1,2])) {
        return "P_AP2";
      }

      $startDate = new Carbon($data['contract_period1']);
      $endDate = new Carbon($data['contract_period2']);
      $numberOfMonths = $startDate->diffInMonths($endDate) + 1;
      if ($data['bill_interval'] != 90) {
        if ($numberOfMonths % $data['bill_interval'] > 0) {
          return "P_AP1";
        }
      }
    }


    if ($data['progress'] == 8) {
      // 受注
      if (!isset($data['order_date'])) return 'P_UP_P81';
      if ($data['bill_type'] == 1) {
        if (!isset($data['budget'])) return 'P_AP_P81';
      }

    } else if($data['progress'] == 9) {
      // 完了
      if (!isset($data['order_date'])) return 'P_UP_P91';
      if ($data['bill_type'] == 1) {
        if (!isset($data['budget'])) return 'P_AP_P91';
        if (!isset($data['billing_date'])) return 'P_UP_P93';
      }
    }

    return "OK";
  }

  /**
   * プロジェクト追加
   *
   * @param array $data
   */
  public function addProject($data) {
    // プロジェクトID生成
    $projectId = $this->createProjectId($data['group_company'], $data['started_date'],$data['company_id'],$data['dept_id']);
    // プロジェクトモデル作成
    $project = new Project;
    $project->id = $projectId;
    $project = $this->storeProject($project, $data);

    // 取引先IDから受注先モデル取得
    $client = Client::whereHas('Company', function($q) use($data){
      $q->where('id', $data['company_id']);
    })->first();

    if ($data['bill_type'] == '2') {
      $interval = $data['bill_interval'];
      $startDate = new Carbon($data['contract_period1']);
      $endDate = new Carbon($data['contract_period2']);

      $diffYear = $endDate->year - $startDate->year;
      $numberOfMonths = $endDate->month+$diffYear*12 - $startDate->month + 1;

      // 半月ごとか
      $isHalfMonth = ($interval == 90);

      if ($isHalfMonth) {

        // 半月ごと
        $numberOfDetails = $numberOfMonths * 2;

        if ($startDate->day > 15) $numberOfDetails --;
        if ($endDate->day < 16) $numberOfDetails--;

      } else {
        // 半月以外
        $numberOfDetails = $numberOfMonths / $interval;
      }

      $firstDetail = null;

      // 初日が月前半か
      $firstHalfStart = ($startDate->day <= 15);

      // プロジェクト詳細の数分繰り返す
      for($i=0; $i<$numberOfDetails; $i++) {

        // 半月
        if ($isHalfMonth) {
          $isEven = ($i % 2 == 0);

          $addNumber = $firstHalfStart ? $i/2 : ($i+1)/2;

          $targetStartDate = $startDate->clone()->addMonth($addNumber);
          $targetEndDate = $startDate->clone()->addMonth($addNumber);

          // 前半スタートかつ偶数番目、または後半スタートかつ奇数番目
          if (($firstHalfStart && $isEven) || (!$firstHalfStart && !$isEven)) {
            if ($i != 0) {
              $targetStartDate->day = 1;
            }
            if ($i == $numberOfDetails-1) {
              $targetEndDate->day = $endDate->day;
            } else {
              $targetEndDate->day = 15;
            }

          } else {
            if ($i != 0) {
              $targetStartDate->day = 16;
            }
            if ($i == $numberOfDetails-1) {
              $targetEndDate->day = $endDate->day;
            } else {
              $targetEndDate->endOfMonth();
            }
          }

        } else {
          $targetStartDate = $startDate->clone()->addMonth($i*$interval);
          $targetEndDate = $startDate->clone()->addMonth(($i+1)*$interval-1);

          if ($i != 0) {
            $targetStartDate->day = 1;
          }
          if ($i == $numberOfDetails-1) {
            $targetEndDate->day = $endDate->day;
          } else {
            $targetEndDate->endOfMonth();
          }
        }

        // プロジェクト詳細作成
        $detail = new ProjectDetail;
        $detail->project_id = $projectId;
        $detail->detail_number = $i+1;
        $cloneData = $data;
        $cloneData['started_date'] = $targetStartDate->format('Y-m-d');
        $cloneData['acceptance_date'] = $targetEndDate->format('Y-m-d');
        $detail = $this->storeProjectDetail($detail, $cloneData, $client);

        if ($i==0) {
          $firstDetail = $detail;
        }
      }
      // 見積書作成
      $this->createProjectQuotationForRegularlyBilling($firstDetail->id, $data, $numberOfMonths);

    } else {
      // プロジェクト詳細作成
      $detail = new ProjectDetail;
      $detail->project_id = $projectId;
      $detail->detail_number = 1;
      $detail = $this->storeProjectDetail($detail, $data, $client);

      $firstDetail = $detail;
    }

    return $firstDetail;
  }

  public function updateProjectCheck($projectId, $number, $data) {

    $projectDetail = $this->getProjectDetail($projectId, $number);

    if ($data['progress'] == 8) {
      // 受注
      if ($projectDetail->project->bill_type == 1) {
        if (!isset($data['budget']) && !$projectDetail->confirmedQuotation->exists) return 'P_UP_P83';
      } else if ($projectDetail->project->bill_type == 2) {
        if (!isset($data['budget']) && !$projectDetail->project->projectDetails[0]->confirmedQuotation->exists) return 'P_UP_P84';
      }
      if (!isset($data['order_date'])) return 'P_UP_P81';

    } else if($data['progress'] == 9) {
      // 完了
      if ($projectDetail->project->bill_type == 1) {
        if (!isset($data['budget']) && !$projectDetail->confirmedQuotation->exists) return 'P_UP_P94';
      } else if ($projectDetail->project->bill_type == 2) {
        if (!isset($data['budget']) && !$projectDetail->project->projectDetails[0]->confirmedQuotation->exists) return 'P_UP_P95';
      }
      if (!isset($data['order_date'])) return 'P_UP_P91';
      if ($projectDetail->project->bill_type != 0) {
        if (!isset($data['billing_date'])) return 'P_UP_P93';
      }
    }

    if (isset($data['bill_status'])) {
      if (substr($data['bill_status'],0,1)== 2) {
        // 請求済
        if (!isset($data['bill_needless']) || (isset($data['bill_needless']) && $data['bill_needless'] != 1)) {
          if (!$projectDetail->projectBill->exists) return 'P_UP_B21';
        }
        if (!isset($data['bill_sent_date'])) return 'P_UP_B22';
        if (!isset($data['planned_deposit_date'])) return 'P_UP_B23';

      } else if (substr($data['bill_status'],0,1) == 3) {
        // 入金済
        if (!isset($data['bill_needless']) || (isset($data['bill_needless']) && $data['bill_needless'] != 1)) {
          if (!$projectDetail->projectBill->exists) return 'P_UP_B31';
        }
        if (!isset($data['bill_sent_date'])) return 'P_UP_B32';
        if (!isset($data['planned_deposit_date'])) return 'P_UP_B33';
        // if (!isset($data['deposit_date'])) return 'P_UP_B34';
        // if (!isset($data['deposit_price'])) return 'P_UP_B35';
        // if (!isset($data['handling_fee'])) return 'P_UP_B36';  // 2021-04 add
        // if (!isset($data['actual_transfer_to'])) return 'P_UP_B37';  // 2021-04 add
      } else if ($data['bill_status']==1 && in_array($projectDetail->bill_status,[2,21,3,31])) {
        // 未請求←請求済に変更する時
          if (isset($data['bill_sent_date'])) return 'P_UP_B24';
      }
      if (isset($data['bill_sent_date']) && !isset($data['planned_deposit_date'])) return 'P_UP_B40'; // 2021-07 add
    }

    // 請求書発行なし
    if (isset($data['bill_needless']) && $data['bill_needless']) {
      // 請求日がない場合エラー
      if (!isset($data['billing_date'])) return 'P_UP_BN1';
      // 請求金額がない場合エラー
      if (!isset($data['billing_price'])) return 'P_UP_BN2';
      if (!isset($data['tax'])) return 'P_UP_BN3';
      if (!isset($data['billing_total'])) return 'P_UP_BN4';
    }

    // 2024/07/22 add 請求日、請求書発送日、入金予定日が入力されていて請求書未作成はエラー
    if (!isset($data['bill_needless']) || (isset($data['bill_needless']) && $data['bill_needless'] != 1)) {
      if (isset($data['billing_date'])&&isset($data['bill_sent_date'])&&isset($data['planned_deposit_date'])) {
        if (!$projectDetail->projectBill->exists) return 'P_UP_B41';
      }
    }

    return 'OK';
  }

  /**
   * プロジェクト更新
   *
   * @param string $projectId
   * @param string $number
   * @param array $data
   */
  public function updateProject($projectId, $number, $data) {
    // プロジェクトモデル更新
    $project = Project::find($projectId);
    $project = $this->storeProject($project, $data);

    // プロジェクト詳細モデル更新
    $detail = ProjectDetail::where('project_id', $projectId)
      ->where('detail_number', $number)->first();

    $billNeedless = $detail->bill_needless;

    $client = null;
    if ($detail->company_id !=$data['company_id']) {
      // 取引先IDから受注先モデル取得
      $client = Client::whereHas('Company', function($q) use($data){
        $q->where('id', $data['company_id']);
      })->first();
    }
    $detail = $this->storeProjectDetail($detail, $data, $client);

    if (isset($data['bill_needless']) && $data['bill_needless'] == 1) {
      // 請求書の発行なし → 隠し請求書
      if ($billNeedless == 1) {
        // すでに隠し請求あり
        $this->updateHiddenBill($detail->projectBill, $detail->subject, $data);
      } else {
        // 隠し請求はなし
        if ($detail->projectBill->exists) {
          // 請求書はあり → 削除
          $this->deleteProjectBill($detail->projectBill);
        }
        $this->createHiddenBill($detail->id, $detail->subject, $data);
      }
    } else {
      // 請求状態＝請求なし
      if ($detail->bill_status==19) {
        $detail->projectBill->delete();
      } else {
      // 請求書の発行あり
        if ($detail->projectBill->exists) {
          $this->storeProjectBill($detail->projectBill, $data);
        }
      }

    }
    return $detail;
  }

  /**
   * プロジェクト詳細取得
   *
   * @param array $params
   * @param int $pageSize
   */
  public function searchProjectDetails($params, $pageSize=0) {
    $model = ProjectDetail::orderBy('project_id', 'desc')
      ->whereNull('parent_id')
      ->orderBy('detail_number', 'desc');

    if (isset($params['group_company'])) {
      $model = $model->whereHas('Project', function($q) use($params){
        $q->where('group_company_id', $params['group_company']);
      });
    }
    if (isset($params['segment'])) {
      $model = $model->whereHas('Project', function($q) use($params){
        $q->where('segment_id', $params['segment']);
      });
    }
    if (isset($params['sales_domain'])) {
    $model = $model->whereHas('Project', function($q) use($params){
      $q->where('sales_domain_id', $params['sales_domain']);
      if (isset($params['sales_division'])) {
        $q->where('sales_division_id', $params['sales_division']);
      }
    });
    }

    if (isset($params['contract_type'])) {
      $model = $model->whereHas('Project', function($q) use($params){
        $q->where('contract_type', $params['contract_type']);
      });
    }
    if (isset($params['project_id'])) {
      $temp = explode('-', $params['project_id']);
      if (isset($temp[0])) {
        $projectId = $temp[0];
        $model = $model->where('project_id', 'like', "%{$projectId}%");
      }
      if (isset($temp[1])) {
        $detailNumber = $temp[1];
        $model = $model->where('detail_number', $detailNumber);
      }
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('Project', function($q) use($params){
        $q->whereHas('Company', function($q) use($params){
          $q->where('name', 'like', "%{$params['company_name']}%")
            ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
        });
      });
    }
    if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");
    if (isset($params['progress'])) $model=$model->whereIn('progress', $params['progress']);
    if (isset($params['representative_id'])) $model=$model->where('representative_id', $params['representative_id']);
    if (isset($params['billing_pic'])) $model=$model->where('billing_pic', $params['billing_pic']);
    if (isset($params['dept_id'])) $model=$model->where('dept_id', $params['dept_id']);  // 2021-04 add
    if (isset($params['pic'])) {
      $model = $model->whereHas('projectTasks', function($q) use($params){
        $q->where('user_id', $params['pic']);
      });
    }

    if (isset($params['me'])) {
      $user = User::find($params['me']);
      
      if (isset($user)) {
        $userIds = $user->getAllSubordinateIds();
        array_push($userIds, $params['me']);

        $model = $model->where(function($q) use($userIds){
          $q->whereIn('representative_id', $userIds)
          ->orWhereIn('billing_pic', $userIds);
            // ->orWhereHas('projectTasks', function($q) use($userIds){
            //   $q->whereIn('user_id', $userIds);
            });
      }
    }

    $bd1 = isset($params['billing_date1']) ? $params['billing_date1'] : null ; //請求日（開始）
    $bd2 = isset($params['billing_date2']) ? $params['billing_date2'] : null ; //請求日（終了）
    $dd1 = isset($params['acceptance_date1']) ? $params['acceptance_date1'] : null ; //検収予定日（開始）
    $dd2 = isset($params['acceptance_date2']) ? $params['acceptance_date2'] : null ; //検収予定日（終了）

    if (isset($params['bill_condition'])&&$params['bill_condition']==1&&(isset($bd1)||isset($bd2))&&(isset($dd1)||isset($dd2))) {
      // 請求日と検収予定日の抽出条件は　OR条件
      // 請求日１、請求日２、検収予定日１、検収予定日２
      if(isset($bd1)&&isset($bd2)&&isset($dd1)&&isset($dd2)) {
        $model = $model->where(function($q) use ($bd1,$bd2,$dd1,$dd2) {
          $q->where(function($q) use ($bd1,$bd2) {
            $q->where('billing_date','>=',$bd1)
              ->where('billing_date','<=',$bd2);
          })->orWhere(function($q) use ($dd1,$dd2) {
            $q->where('acceptance_date','>=',$dd1)
              ->where('acceptance_date','<=',$dd2);
          });
        });
          // 請求日１、請求日２、検収予定日１
      } else if(isset($bd1)&&isset($bd2)&&isset($dd1)&&!isset($dd2)) {
          $model = $model->where(function($q) use ($bd1,$bd2,$dd1) {
            $q->where(function($q) use ($bd1,$bd2) {
              $q->where('billing_date','>=',$bd1)
              ->where('billing_date','<=',$bd2);
            })->orWhere(function($q) use ($dd1) {
              $q->where('acceptance_date','>=',$dd1);
            });
          });
          // 請求日１、請求日２、検収予定日２
      } else if(isset($bd1)&&isset($bd2)&&!isset($dd1)&&isset($dd2)) {
        $model = $model->where(function($q) use ($bd1,$bd2,$dd2) {
          $q->where(function($q) use ($bd1,$bd2) {
            $q->where('billing_date','>=',$bd1)
            ->where('billing_date','<=',$bd2);
          })->orWhere(function($q) use ($dd2) {
            $q->where('acceptance_date','<=',$dd2);
          });
        });
      // 請求日１、検収予定日１、検収予定日２
      } else if(isset($bd1)&&!isset($bd2)&&isset($dd1)&&isset($dd2)) {
        $model = $model->where(function($q) use ($bd1,$dd1,$dd2) {
          $q->where(function($q) use ($bd1) {
            $q->where('billing_date','>=',$bd1);
          })->orWhere(function($q) use ($dd1,$dd2) {
            $q->where('acceptance_date','>=',$dd1)
              ->where('acceptance_date','<=',$dd2);
          });
        });
      // 請求日１、検収予定日１
      } else if(isset($bd1)&&!isset($bd2)&&isset($dd1)&&!isset($dd2)) {
        $model = $model->where(function($q) use ($bd1,$dd1) {
          $q->orWhere('billing_date','>=',$bd1)
            ->orWhere('acceptance_date','>=',$dd1);
        });
      // 請求日１、検収予定日２
      } else if(isset($bd1)&&!isset($bd2)&&!isset($dd1)&&isset($dd2)) {
          $model = $model->where(function($q) use ($bd1,$dd2) {
            $q->orWhere('billing_date','>=',$bd1)
              ->orWhere('acceptance_date','<=',$dd2);
          });
      // 請求日２、検収予定日１、検収予定日２
      } else if(!isset($bd1)&&isset($bd2)&&isset($dd1)&&isset($dd2)) {
        $model = $model->where(function($q) use ($bd2,$dd1,$dd2) {
          $q->where(function($q) use ($bd2) {
            $q->where('billing_date','<=',$bd2);
        })->orWhere(function($q) use ($dd1,$dd2) {
          $q->where('acceptance_date','>=',$dd1)
            ->where('acceptance_date','<=',$dd2);
          });
        });
      // 請求日２、検収予定日１
      } else if(!isset($bd1)&&isset($bd2)&&isset($dd1)&&!isset($dd2)) {
        $model = $model->where(function($q) use ($bd2,$dd1) {
          $q->orWhere('billing_date','<=',$bd2)
            ->orWhere('acceptance_date','>=',$dd1);
        });
      // 請求日２、検収予定日
      } else if(!isset($bd1)&&isset($bd2)&&!isset($dd1)&&isset($dd2)) {
        $model = $model->where(function($q) use ($bd2,$dd2) {
          $q->orWhere('billing_date','<=',$bd2)
            ->orWhere('acceptance_date','<=',$dd2);
        });
      }
    } else {
      // 請求日と検収予定日の抽出条件は　AND条件
      // 請求日
      if (isset($params['billing_date1'])) $model=$model->whereDate('billing_date', '>=', $params['billing_date1']);
      if (isset($params['billing_date2'])) $model=$model->whereDate('billing_date', '<=', $params['billing_date2']);
      // 検収予定日
      if (isset($params['acceptance_date1'])) $model=$model->whereDate('acceptance_date', '>=', $params['acceptance_date1']);
      if (isset($params['acceptance_date2'])) $model=$model->whereDate('acceptance_date', '<=', $params['acceptance_date2']);
    }

    if (isset($params['started_date1'])) $model=$model->whereDate('started_date', '>=', $params['started_date1']);
    if (isset($params['started_date2'])) $model=$model->whereDate('started_date', '<=', $params['started_date2']);
    // if (isset($params['acceptance_date1'])) $model=$model->whereDate('acceptance_date', '>=', $params['acceptance_date1']);
    // if (isset($params['acceptance_date2'])) $model=$model->whereDate('acceptance_date', '<=', $params['acceptance_date2']);
    if (isset($params['order_number'])) $model=$model->where('order_number', $params['order_number']);
    if (isset($params['note'])) $model=$model->where('note', 'like', "%{$params['note']}%");
    if (isset($params['supplier_name'])) {
      $model = $model->whereHas('projectSuppliers', function($q) use($params){
        $q->whereHas('Company', function($q) use($params) {
          $q->where('name', 'like', "%{$params['supplier_name']}%");
        });
      });
    }
    // if (isset($params['billing_date1'])) $model=$model->whereDate('billing_date', '>=', $params['billing_date1']);
    // if (isset($params['billing_date2'])) $model=$model->whereDate('billing_date', '<=', $params['billing_date2']);
    if (isset($params['planned_deposit_date1'])) $model=$model->whereDate('planned_deposit_date', '>=', $params['planned_deposit_date1']);
    if (isset($params['planned_deposit_date2'])) $model=$model->whereDate('planned_deposit_date', '<=', $params['planned_deposit_date2']);
    // 入金日
    if (isset($params['deposit_date1'])) $model=$model->whereDate('deposit_date', '>=', $params['deposit_date1']);
    if (isset($params['deposit_date2'])) $model=$model->whereDate('deposit_date', '<=', $params['deposit_date2']);
    // 振込先 2021-04 add
    if (isset($params['transfer_to'])) $model=$model->where('transfer_to', 'like', "%{$params['transfer_to']}%");

    if (isset($params['billing_number'])) $model=$model->where('billing_number', $params['billing_number']);
    if (isset($params['bill_status'])) $model=$model->whereIn('bill_status', $params['bill_status']);
    if (isset($params['bill_status'])) {
       $model=$model->whereHas('Project',function ($q) {
        $q->where('bill_type', '>', 0);
       });
      }
    // 請求種別
    if (isset($params['bill_type'])){
      $model=$model->whereHas('Project',function ($q) use($params){
        $q->whereIn('bill_type', $params['bill_type']);
      });
    }
    // 請求状態
    if (isset($params['bill_status'])) $model = $model->whereIn('bill_status', $params['bill_status']);

    // 書類授受方法
    if (isset($params['delivery_method'])) {
      $model=$model->Where(function($q) use($params){
        $i=0;
        foreach($params['delivery_method'] as $key) {
          $where = (!$i) ? 'Where' : 'orWhere';
          $i++;
          $q->$where('delivery_method', 'like', "%{$key}%");
        }
     });
    }

    if (isset($params['quoted_price1'])) {
      $model = $model->whereHas('confirmedQuotation', function($q) use($params){
        $q->where('quoted_price', '>=', $params['quoted_price1']);
      });
    }
    if (isset($params['quoted_price2'])) {
      $model = $model->whereHas('confirmedQuotation', function($q) use($params){
        $q->where('quoted_price', '<=', $params['quoted_price2']);
      });
    }
    if (isset($params['billing_price1'])) {
      $model = $model->whereHas('projectBill', function($q) use($params){
        $q->where('billing_price', '>=', $params['billing_price1']);
      });
    }
    if (isset($params['billing_price2'])) {
      $model = $model->whereHas('projectBill', function($q) use($params){
        $q->where('billing_price', '<=', $params['billing_price2']);
      });
    }
    $model = $model->with(['project', 'projectBill','confirmedQuotation','dept']);  // 2021-04 add
    $details = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $details;
  }

    /**
   * プロジェクト詳細取得
   *
   * @param array $params
   * @param int $pageSize
   */
  public function searchProjectLists($params, $pageSize=0) {
    $model = ProjectDetail::orderBy('project_id', 'desc')
      ->whereNull('parent_id')
      ->orderBy('detail_number', 'desc');

    if (isset($params['project_id'])) {
      $temp = explode('-', $params['project_id']);
      if (isset($temp[0])) {
        $projectId = $temp[0];
        $model = $model->where('project_id', 'like', "%{$projectId}%");
      }
      if (isset($temp[1])) {
        $detailNumber = $temp[1];
        $model = $model->where('detail_number', $detailNumber);
      }
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('Project', function($q) use($params){
        $q->whereHas('Company', function($q) use($params){
          $q->where('name', 'like', "%{$params['company_name']}%")
            ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
        });
      });
    }
    if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");

    $model = $model->with(['project','dept']);  // 2021-04 add

    $details = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $details;
  }

  public function createBranchesCheck($projectId, $data) {
    foreach($data['detail_number'] as $detailNumber) {
      if ($this->existsProjectDetail($projectId, $detailNumber)) {
        return "P_CB1";
      }
    }
    return "OK";
  }

  public function createBranches($projectId, $data) {
    $firstDetail = ProjectDetail::where('project_id', $projectId)
      ->where('detail_number', 1)
      ->first();

    $details = [];
    foreach($data['detail_number'] as $detailNumber) {
      $number = intval($detailNumber);
      $detail = new ProjectDetail;
      $detail->project_id = $projectId;
      $detail->detail_number = $number;
      $deliveryMethod = isset($firstDetail->delivery_method) ? explode(',', $firstDetail->delivery_method) : null;
      $dataset = [
        'billing_number' => sprintf('%s-%02d-01', $detail->project_id, $detail->detail_number),
        'started_date' => $data['started_date'][$number],
        'order_date' => $data['order_date'][$number],
        'acceptance_date' => $data['acceptance_date'][$number],
        'budget' => $data['budget'][$number],
        'progress' => 1,
        'subject' => $firstDetail->subject,
        'representative_id' => $firstDetail->representative_id,
        'billing_pic' => $firstDetail->billing_pic,
        'dept_id' => $firstDetail->dept_id,                             // 2021-04 add
        'transfer_to' => explode(',', $firstDetail->transfer_to),
        'delivery_method' => $deliveryMethod,
        'client_pic' => $firstDetail->client_pic,
        'work_description' => $firstDetail->work_description,
        'bill_display_month' => $firstDetail->bill_display_month,
      ];
      $detail = $this->storeProjectDetail($detail, $dataset, $firstDetail->project->company->client);
      $details[] = $detail;

      // タスク複写
      if ($data['task_parent_number'][$number]>0) {
        $taskParentNumber = $data['task_parent_number'][$number];
        $parentDetail = ProjectDetail::where('project_id', $projectId)
        ->where('detail_number', $taskParentNumber)
        ->first();

        $parentTasks = ProjectTask::where('project_detail_id', $parentDetail->id)
        ->get();

        foreach($parentTasks as $parentTask) {

          $user = User::find($parentTask->user_id);
          if (isset($user)) {
            $task = new ProjectTask;
            $task->project_detail_id = $detail->id;
            $task->task_number = $parentTask->task_number;
            $task->user_id = $parentTask->user_id;
            $task->task_id = $parentTask->task_id;
            $task->started_date = $data['started_date'][$number];
            $task->ended_date = $data['acceptance_date'][$number];
            $task->cost = $user->cost;
            $task->target_price = $user->target_price;
            $task->unit_price = $parentTask->unit_price;
            $task->quoted_man_days_cost = $parentTask->quoted_man_days_cost;
            $task->save();  
            ProjectTaskService::sendTaskAssignedMail($task, Auth::user());
          }
        }
  
      }
    }

    return $details;
  }

  public function getEmptyProjectDetail() {
    return new ProjectDetail;
  }


  public function getProjectDetail($projectId, $number) {
    $detail = ProjectDetail::where('project_id', $projectId)
      ->where('detail_number', $number)
      ->with(['project', 'projectBill', 'confirmedQuotation', 'representative','dept'])   // 2021-04 dept add
      ->first();
    return $detail;
  }
// 2021-04 add 
  public function getProjectDetailbyId($id)
  {
    $detail = ProjectDetail::find($id);
    return $detail;
  }

  /**
   * プロジェクト削除チェック処理
   * @param  [type] $projectId [description]
   * @param  [type] $number    [description]
   * @param  [type] $isBranch  [description] 1:枝番削除/0：全削除
   * @return [type]            [description]
   */
  public function deleteProjectDetailCheck($projectId, $number, $isBranch=0) {
    $projectDetail = $this->getProjectDetail($projectId, $number);

    // 定期請求なら全消し
    if ($isBranch == 0 && $projectDetail->project->bill_type == 2) {
        $details = $projectDetail->project->projectDetails;
    } else {
      $details[] = $projectDetail;
    }

    foreach($details as $detail) {

      // 請求書に合計請求書IDが設定されているか判定
      if ($detail->projectBill->projectTotalBill->exists) {
          return 'P_DPD_1';
      }

      foreach($detail->projectTasks as $projectTask) {
        if (count($projectTask->projectWorkingTimes) > 0) {
          return 'P_DPD_2';
        }
      }
    }

    return 'OK';
  }

  /**
   * プロジェクト削除
   * @param  [type] $projectId [description]
   * @param  [type] $number    [description]
   * @param  [type] $isBranch  [description] 1:枝番削除/0：全削除
   * @return [type]            [description]
   */
  public function deleteProjectDetail($projectId, $number, $isBranch=0) {
    $projectDetail = $this->getProjectDetail($projectId, $number);

    // 定期請求なら全消し
    if ($isBranch == 0 && $projectDetail->project->bill_type == 2) {
      $details = $projectDetail->project->projectDetails;
    } else {
      $details[] = $projectDetail;
    }

    foreach($details as $detail) {
      // 発注先
      foreach($detail->projectSuppliers as $projectSupplier) {
        $projectSupplier->delete();
      }

      // タスク
      foreach($detail->projectTasks as $projectTask) {
        $projectTask->delete();
      }

      // 見積書
      foreach($detail->projectQuotations as $projectQuotation) {
        $projectQuotation->delete();
      }

      // 請求書
      $detail->projectBill->delete();

      // プロジェクト
      $detail->delete();
    }

    return $detail;
  }
  // 見積書複製
  public function copyProjectQuotation($originalProjectDetailId,$newProjectDetailId) {
    $today = Carbon::today()->format('Y-m-d');
    $originalDetail = $this->getProjectDetailById($originalProjectDetailId);
    $originalQuotationId = $originalDetail->confirmed_quotation_id;

    // 見積データ取得（コピー元）
    $originalQuotation = projectQuotation::find($originalQuotationId);

    $copyQuotation = $originalQuotation->replicate();
    $copyQuotation->fill([
      'project_detail_id' => $newProjectDetailId,
      'quotation_number' => 1,
      'quoted_date' => $today,
      'quoted_limit_date' => $this->getNextMonthDate($today)
    ]);

    $copyQuotation->save();

    $originalQuotationDetails = projectQuotationDetail::where('project_quotation_id','=',$originalQuotationId)
                                ->orderBy('detail_number','asc')
                                ->get();

    foreach($originalQuotationDetails as $quotationDetail) {
      $copyQuotationDetail = $quotationDetail->replicate();
      $copyQuotationDetail->fill([
        'project_quotation_id' => $copyQuotation->id
      ]);
      $copyQuotationDetail->save();
    }
  }

Private function getNextMonthDate($date)
  {
      $base = Carbon::parse($date);
      // 翌月へ移動（同日がなければ自動で月末に補正される）
      $next = $base->copy()->addMonthNoOverflow();
      return $next->format('Y-m-d');
  }

  public function storeSupplier(ProjectSupplier $supplier, $data) {
      $supplier->company_id = $data['company_id'];
      $supplier->order_price = $data['order_price'];
      $supplier->payment_date = $data['payment_date'];
      $supplier->is_paid = $data['is_paid'];
      $supplier->note = $data['note'];
      $supplier->save();
  }

  public function getGroupCompanies() {
    $groupCompanies = GroupCompany::orderBy('sort_number', 'asc')
      ->get();
    return $groupCompanies;
  }

  public function getSalesDomains() {
    $dataset = [];
    $salesDomains = SalesDomain::all();
    foreach($salesDomains as $domain) {
      $data['domain_id'] = $domain->id;
      $data['domain_name'] = $domain->name;
      $subDatas = [];
      foreach($domain->salesDivisions as $division) {
        $subData['division_id'] = $division->id;
        $subData['division_name'] = $division->name;
        $subDatas[] = $subData;
      }
      $data['divisions'] = $subDatas;
      $dataset[$domain->id] = $data;
    }
    return $dataset;
  }

  public function getDept($id) {
    $dept = Dept::find($id);
    return $dept;
  }

  public function getDepts($level=0,$level2=0) {
    if ($level2==0) {
      $depts = Dept::where('dept_level','<=',$level)->orderBy('sort_number')->get();
    } else {
      $depts = Dept::where('dept_level','<=',$level)->orWhere('dept_level','=',$level2)->orderBy('sort_number')->get();
    }
    return $depts;
  }

  public function getDeptsOfSegment() {
    $depts = Dept::where('dept_level','<',9)->where('id','<>',90)->orderBy('sort_number')->get();
    return $depts;
  }

  public function getGroupDeptIds($user) {
    $deptArray = [];
    $deptArray[] = $user->dept_id;
    $groupDepts = GroupMember::where('user_id','=',$user->id)->get();

    foreach ($groupDepts as $groupDept) {
      $deptArray[] = $groupDept->dept_id;
    }
    return $deptArray;
  }

  public function getGroupDepts($groupDeptIds) {
    $depts = Dept::whereIn('id',$groupDeptIds)->orderBy('sort_number','asc')->orderBy('id','asc')->get();
    return $depts;
  }

  public function getGroupUsers($user,$groupDeptIds) {
    $groupMemberIds = GroupMember::select('user_id')->whereIn('dept_id',$groupDeptIds);
    $groupMembers = GroupMember::whereIn('dept_id',$groupDeptIds)->where('user_id','<>',$user->id)->orderBy('id','asc')->with('user','dept')->get();
    
    $userAttrs = [];
    $format = '(%s) %s';
    $order = 0; 

    foreach($groupMembers as $member) {
      $order++;
      $name = sprintf($format, $member->user->employee_code, $member->user->name);
      $userAttrs[$order] = ["id" => $member->user_id, "name" => $name, "dept_id" => $member->dept_id];
    }

    $users = User::where('dept_id','=',$user->dept_id)->orderBy('employee_code','asc')->get();//所属部署のユーザー
    foreach($users as $user) {
      $order++;
      $name = sprintf($format, $user->employee_code, $user->name);
      $userAttrs[$order] = ["id" => $user->id, "name" => $name, "dept_id" => $user->dept_id];
    }

    return $userAttrs;

  }


  public function getTasks() {
    $tasks = Task::orderBy('sort_number', 'asc')
      ->get();
    return $tasks;
  }

  public function getTasksWithProgress() {
    $tasks = Task::orderBy('sort_number', 'asc')
      ->get();

    $data = [];
    foreach($tasks as $task) {
      $data[$task->id] = ['name' => $task->name, 'progress' => $task->progress];
    }
    return $data;
  }

  public function getOrders() {
    $orders = Order::orderBy('sort_number', 'asc')
      ->get();
    return $orders;
  }

  public function getOrdersWithIndex() {
    $orders = Order::orderBy('sort_number', 'asc')
      ->get();

    $data = [];
    foreach($orders as $order) {
      $data[$order->id] = ['name' => $order->name, 'renew' => $order->renew, 'items' => $order->items];
    }
    return $data;
  }

  public function searchDepts($data, $pageSize=0) {
    $model = Dept::orderBy('id', 'asc');
    if (isset($data['dept_id'])) {
      $model = $model->where('id', $data['dept_id']);
    }
    $depts = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $depts;
  }

  /**
   * 部署追加チェック
   *
   * @param array $data
   */
  public function addDeptCheck($data) {
    $dept = Dept::find($data['dept_id']);

    // 部署IDが登録済みか判定
    if (isset($dept)) {
      return 'P_AD1';
    }

    return 'OK';
  }


  public function addDept($data) {
    $dept = new Dept;
    $dept->id = $data['dept_id'];
    $dept = $this->storeDept($dept, $data);
    return $dept;
  }

  public function updateDept($id, $data) {
    $dept = $this->getDept($id);
    $dept = $this->storeDept($dept, $data);
    return $dept;
  }

  public  function deleteDept($id) {
    $dept = $this->getDept($id);
    $dept->delete();
  }

  private function createMailAddress($users) {
    $addresses = [];
    foreach($users as $user) {
      $addresses[] = ['name' => $user->name, 'email' => $user->email];
    }
    return $addresses;
  }
  public function convertMyAddress($user) {
      $myAddress = ['name' => $user->name, 'email' => $user->email];
    return $myAddress;
  }

  public function sendProjectCreatedMail(ProjectDetail $projectDetail, User $user, $domains) {
    $to = config('common.system_mail_address');
    $myAddress = $this->convertMyAddress($user);
    array_push($to, $myAddress);
    $allBosses = $user->getAllBosses();
    $cc = $this->createMailAddress($allBosses);
    $ccPresident = $this->getPresident();
    $cc = array_merge($cc, $ccPresident);

    Mail::to($to)->cc($cc)->send(new ProjectCreated($projectDetail, $user, $domains));
  }

  public function sendProjectUpdatedMail(ProjectDetail $after, ProjectDetail $before, Project $beforeProject, User $user, $domains) {
    $to = config('common.system_mail_address');
    $myAddress = $this->convertMyAddress($user);
    array_push($to, $myAddress);
    $allBosses = $user->getAllBosses();
    $cc = $this->createMailAddress($allBosses);
    $ccPresident = $this->getPresident();
    $cc = array_merge($cc, $ccPresident);
    Mail::to($to)->cc($cc)->send(new ProjectUpdated($after, $before, $beforeProject, $user, $domains));
    // 請求依頼メール
    // if ($before->progress != 9 && $after->progress == 9 && in_array($after->project->bill_type, [1,2])) {
    //   Mail::to($to)->cc($cc)->send(new BillRequested($after, $user));
    // }
  }

  public function sendProjectDeletedMail(ProjectDetail $projectDetail, User $user, $domains) {
    $to = config('common.system_mail_address');
    $myAddress = $this->convertMyAddress($user);
    array_push($to, $myAddress);
    $allBosses = $user->getAllBosses();
    $cc = $this->createMailAddress($allBosses);
    $ccPresident = $this->getPresident();
    $cc = array_merge($cc, $ccPresident);
    Mail::to($to)->cc($cc)->send(new ProjectDeleted($projectDetail, $user, $domains));
  }

  private function getPresident() {
    // $president[] = User::where('flow_rank','=',3)->first();
    $president[] = User::where('id','=',7)->first(); // ★海津社長固定であることに注意
    $mailTo = $this->createMailAddress($president);
    return $mailTo;
  }

  private function convertToSupplierData($data) {
    $supplierDataList = [];
    if (isset($data['supplier_number'])) {
      for($i=0; $i<count($data['supplier_number']); $i++) {
          $supplierData = [];
          $supplierData['supplier_number'] = $data['supplier_number'][$i];
          $supplierData['company_id'] = $data['supplier_company_id'][$i];
          $supplierData['order_price'] = $data['supplier_order_price'][$i];
          $supplierData['payment_date'] = $data['supplier_payment_date'][$i];
          $supplierData['is_paid'] = $data['supplier_is_paid'][$i];
          $supplierData['note'] = $data['supplier_note'][$i];
          $supplierDataList[] = $supplierData;
      }
    }
    return $supplierDataList;
  }

  private function storeDept(Dept $dept, $data) {
    $dept->name = $data['dept_name'];
    $dept->color = $data['color'];
    $dept->dept_level = $data['dept_level'];
    $dept->start_number = $data['start_number'];
    $dept->sort_number = $data['sort_number'];
    $dept->save();
    return $dept;
  }

  private function createProjectId($groupCompanyId, $startedDate,$companyId,$deptId) {
    $groupCompany = GroupCompany::where('id', '=', $groupCompanyId)->first();
    $date = new Carbon($startedDate);

    $year = ($groupCompany->starting_month <= $date->month) ? $date->year : $date->year-1;
    $prefix = substr(strval($year),2).$groupCompanyId;

    if ($companyId==$groupCompany->company_id) {
      $dept = Dept::where('id', '=', $deptId)->first();
      $startNumber = $dept->start_number;
      $prefix2 = substr(strval($startNumber),0,2);
      $latestProject = Project::where('id', 'like', "{$prefix}{$prefix2}%")->orderBy('id', 'desc')->first();
    } else {
      $startNumber = 1;
      $latestProject = Project::where('id', 'like', "{$prefix}%")->where('id', 'not like', "{$prefix}9%")
      ->orderBy('id', 'desc')->first();
    }

    $nextNumber = ($latestProject == null) ? $startNumber : intval(substr($latestProject->id, 3, 4))+1;

    return $prefix.sprintf('%04d', $nextNumber);
  }

  private function storeProject(Project $project, $data) {

    $project->group_company_id = $data['group_company'];
    $project->segment_id = isset($data['segment']) ? $data['segment'] : null;
    $project->sales_domain_id = $data['sales_domain'];
    $project->sales_division_id = $data['sales_division'];
    $project->contract_type = isset($data['contract_type']) ? $data['contract_type'] : null;
    $project->company_id = $data['company_id'];
    if (isset($data['bill_type'])) $project->bill_type = $data['bill_type'];
    if (isset($data['bill_display_month'])) $project->bill_display_month = $data['bill_display_month'];
    $project->save();
    return $project;
  }

  private function storeProjectDetail(ProjectDetail $detail, $data, Client $client=null) {
    $detail->started_date = $data['started_date'];
    $detail->budget = $data['budget'];
    $detail->note = isset($data['note']) ? $data['note'] : '';
    $detail->client_pic = $data['client_pic'];
    $detail->representative_id = $data['representative_id'];
    $detail->billing_pic = $data['billing_pic'];
    $detail->dept_id = $data['dept_id'];  // 2021-04 add 
    $detail->transfer_to = implode(",", $data['transfer_to']);
    $detail->delivery_method = isset($data['delivery_method']) ? implode(",", $data['delivery_method']) : null;
    $detail->subject = $data['subject'];
    $detail->work_description = $data['work_description'];
    $detail->progress = $data['progress'];
    if(isset($data['bill_status'])) $detail->bill_status = $data['bill_status'];
    $detail->order_date = $data['order_date'];
    $detail->order_number = isset($data['order_number']) ? $data['order_number'] : null;
    $detail->acceptance_date = !empty($data['acceptance_date']) ?  $data['acceptance_date'] : null;
    $detail->billing_date = isset($data['billing_date']) ? $data['billing_date'] : null;
    $detail->bill_sent_date = isset($data['bill_sent_date']) ? $data['bill_sent_date'] : null;
    $detail->planned_deposit_date = isset($data['planned_deposit_date']) ? $data['planned_deposit_date'] : null;
    // $detail->deposit_date = isset($data['deposit_date']) ? $data['deposit_date'] : null;
    // $detail->deposit_price = isset($data['deposit_price']) ? $data['deposit_price'] : null;
    // $detail->handling_fee = isset($data['handling_fee']) ? $data['handling_fee'] : null;
    // $detail->actual_transfer_to = isset($data['actual_transfer_to']) ? $data['actual_transfer_to'] : null;
    $detail->deposit_date = $detail->deposit_date;
    $detail->deposit_price = $detail->deposit_price;
    $detail->handling_fee = $detail->handling_fee;
    $detail->actual_transfer_to = $detail->actual_transfer_to;
    $detail->deposit_note = $detail->deposit_note;
    
    $detail->billing_number = isset($data['billing_number']) ? $data['billing_number'] : $detail->project_id.'-'.sprintf('%02d', $detail->detail_number).'-01';
    if(isset($data['bill_display_month'])) $detail->bill_display_month = $data['bill_display_month'];
    $detail->bill_needless = (isset($data['bill_needless']) && $data['bill_needless'] == 1);
    if (isset($data['c_cut_off_day'])) {
      $detail->cut_off_day = $data['c_cut_off_day'];
      $detail->payment_term = $data['c_payment_term'];
      $detail->payment_day = $data['c_payment_day'];
    } else {
      $detail->cut_off_day = $client->cut_off_day;
      $detail->payment_term = $client->payment_term;
      $detail->payment_day = $client->payment_day;
    }
    // 2021-07 修正 else時、null → 0(デフォルト値「未計上」)
    $detail->accounted_status = isset($data['accounted_status']) ? $data['accounted_status'] : 0; 
    // 2021-07 add 請求状態が未請求で請求日＆請求書発送日＆入金予定日がセットされている場合、請求状態＝「請求済」をセット
    if(isset($data['bill_status']) && isset($data['billing_date']) && isset($data['bill_sent_date']) && isset($data['planned_deposit_date'])) {
      if($data['bill_status'] == 1 ) {
        $detail->bill_status = 2;
      }
    }
    // 未請求、請求なし⇒入金コメントクリア
    if (in_array($detail->bill_status,[1,19])) { 
      $detail->deposit_note = null;
    }

    $detail->save();
    return $detail;
  }

  private function storeProjectBill(ProjectBill $bill, $data) {
    if (!isset($bill)) return;
    if (!isset($data['billing_date'])) return;
    $bill->billing_date = $data['billing_date'];
    $bill->save();
    return $bill;
  }

  private function createProjectQuotationForRegularlyBilling($projectDetailId, $data, $numberOfMonths) {
    $quotation = new ProjectQuotation;
    $quotation->project_detail_id = $projectDetailId;
    $quotation->quotation_number = 1;
    $quotation->quoted_date = Carbon::now()->format('Y-m-d');
    $quotation->save();

    $detail = new ProjectQuotationDetail;
    $detail->project_quotation_id = $quotation->id;
    $detail->detail_number = 1;
    $detail->name = $data['subject'];
    $detail->quantity = $numberOfMonths;
    $detail->unit = '月';
    $detail->save();
  }

  private function createHiddenBill($projectDetailId, $subject, $data) {
    $bill = new ProjectBill;
    $bill->project_detail_id = $projectDetailId;
    $bill->billing_date = $data['billing_date'];
    $bill->billing_price = $data['billing_price'];
    $bill->tax = $data['tax'];
    $bill->save();

    $detail = new ProjectBillDetail;
    $detail->project_bill_id = $bill->id;
    $detail->detail_number = 1;
    $detail->name = $subject;
    $detail->price = $data['billing_price'];
    $detail->save();
  }

  private function updateHiddenBill(ProjectBill $bill, $subject, $data) {
    $bill->billing_date = $data['billing_date'];
    $bill->billing_price = $data['billing_price'];
    $bill->tax = $data['tax'];
    $bill->save();

    $detail = $bill->projectBillDetails[0];
    $detail->name = $subject;
    $detail->price = $data['billing_price'];
    $detail->save();
  }

  private function deleteProjectBill(ProjectBill $projectBill) {
    $projectBill->delete();
  }
  /**
   * 入金予定一覧更新チェック
   *
   * @param array $data
   */
  public function updateDepositListCheck($data) {
    isset($data['id']) ? $count = count($data['id']) : $count = 0;
    for($i=0;$i<$count;$i++){
      $detail = ProjectDetail::find($data['id'][$i]);
      if (isset($data['deposit_date'][$i])) {
        if (is_null($data['deposit_price'][$i])||is_null($data['deposit_price'][$i])||is_null($data['handling_fee'][$i]||is_null($data['actual_transfer_to'][$i]))) {
          return 'P_DL_01';
        }
      } 
    }
    return 'OK';
  }
  /**
   * プロジェクト詳細（入金情報）更新
   *
   * @param array $input
   */
  public function updateDepositList($data) {

    isset($data['id']) ? $count = count($data['id']) : $count = 0;
    $updateCount = 0;

    for($i=0;$i<$count;$i++){
      $id = $data['id'][$i];
  
      $detail = ProjectDetail::find($data['id'][$i]);
      $lastBillStatus = $detail->bill_status; // 更新前請求状態

      // 入金予定日
      $plannedDepositDate = isset($data['planned_deposit_date'][$i]) ? $data['planned_deposit_date'][$i] : null;

      if (isset($data['deposit_date'][$i])==true) {      
        // 入金日
        $depositDate = isset($data['deposit_date'][$i]) ? $data['deposit_date'][$i] : null;
        // 入金額入金日
        $depositPrice = isset($data['deposit_price'][$i]) ? $this->removeComma($data['deposit_price'][$i]) : null;
        // 手数料
        $handlingFee = isset($data['handling_fee'][$i]) ? $this->removeComma($data['handling_fee'][$i]) : null;
        // 振込先
        $actualTransferTo =  isset($data['actual_transfer_to'][$i]) ? $data['actual_transfer_to'][$i] : $detail->actual_transfer_to;
      }  else {
        // 入金日
        $depositDate = null;
        // 入金額
        $depositPrice =  null;
        // 手数料
        $handlingFee =  null;
        // 振込先
        $actualTransferTo =  null;
      }
      // 入金備考
      $depositNote =  isset($data['deposit_note'][$i]) ? $data['deposit_note'][$i] : null;


      // 登録済データと同じ場合は、スキップ
      if (($detail->deposit_date == $depositDate)
        &&($detail->deposit_price == $depositPrice)
        &&($detail->handling_fee == $handlingFee)
        &&($detail->actual_transfer_to == $actualTransferTo)
        &&($detail->deposit_note == $depositNote)) {
            if (is_null($detail->parent_id)) {
              continue;
          } else  {
            if ($detail->planned_deposit_date==$plannedDepositDate){
              continue;
            }
          }
      }

      $detail->planned_deposit_date = $plannedDepositDate;     // 入金予定日
      $detail->deposit_date = $depositDate;     // 入金日
      $detail->deposit_price = $depositPrice;   // 入金額
      $detail->handling_fee = $handlingFee;     // 手数料
      $detail->actual_transfer_to =  $actualTransferTo;      // 振込先（実績）
      $detail->deposit_note =  $depositNote;    // 入金備考

      // 請求状態
      if (isset($depositDate)&&isset($depositPrice)&&isset($handlingFee)) {
        if (!in_array($detail->bill_status,[3,31])) {
          $detail->bill_status =  '3'; // 入金済
        }
      } elseif (is_null($depositDate)&&is_null($depositPrice)&&is_null($handlingFee)) {
        if (!in_array($detail->bill_status,[2,21])) {
          if (is_null($detail->parent_id)) {
            $detail->bill_status =  '21'; // 売上報告済
          } else {
            $detail->bill_status =  '2'; // 請求済
          }
        }
      }

      $detail = $this->setClientName($lastBillStatus,$detail);

      $detail->save();
      $updateCount++;

    }
    if ($updateCount > 0) {
      return 'OK';
    } else {
      return 'P_DL_00';
    }
  }

  /**
   * プロジェクト詳細（入金情報）請求状態更新
   *
   * @param array $data
   */
  public function updateBatchDepositList($data) {
    $count = count($data['id']);  //IDの件数（配列の数を取得）
    $updateCount = 0;
    for ($i = 0; $i < $count; $i++) {
      $detail = ProjectDetail::find($data['id'][$i]);
      $lastBillStatus = $detail->bill_status; // 更新前請求状態
      // 振込先
      if ($data['condition_check_val'][$i]=='on') {
        $statusId = substr($data['select_status'],0,1);
        $newStatus = substr($data['select_status'],1);
        if ($statusId == "B") {
          $detail->bill_status = $newStatus;
        } elseif ($statusId == "A") {
          $detail->accounted_status = $newStatus;
        }

        // 売上時受注先名称保存
        $detail = $this->setClientName($lastBillStatus,$detail);

        $detail->save();
        $updateCount++;
      }
    }
    if ($updateCount > 0) {
      return 'OK';
    } else {
      return 'P_DL_00';
    }
  }

  // 売上時受注先名更新
  private function setClientName($lastBillStatus,$detail) {
    if(!isset($detail->parent_id)) {
      if(in_array($lastBillStatus,[1,2,19])) {
        if(in_array($detail->bill_status,[21,3,31])) {
          if (isset($detail->project->company->name)) {
            $detail->client_name = $detail->project->company->name;
            $detail->client_abbreviation = $detail->project->company->abbreviation;
          }
        }
      } else if(in_array($detail->bill_status,[1,2,19])) {
        $detail->client_name = null;
        $detail->client_abbreviation = null;
      }
    }
    return $detail;
  }
  /**
   * プロジェクト詳細（入金予定一覧）繰越データ作成
   *
   * @param array $data
   */
  public function createCarryOverDepositList($data) {
    $count = count($data['id']);  //IDの件数（配列の数を取得）
    $updateCount = 0;

    for($i=0;$i<$count;$i++){
      if ($data['condition_check_val'][$i] == 'on') {
        $id = $data['id'][$i];
        $detail = ProjectDetail::find($data['id'][$i]);

        $billTotal = $detail->projectBill->billing_price + $detail->projectBill->tax;
        $depositPrice = $detail->deposit_price;
        $handlingFee = $detail->handling_fee;
        // 口座振替で手数料のみ入力されている場合、消込は行わない
        if($detail->actual_transfer_to == '30'&&$depositPrice==0&&$handlingFee>0) {
          $notDeposited = $billTotal;
        } else {
          $notDeposited = $billTotal - ($depositPrice + $handlingFee);
        }

        if ($notDeposited != 0 && is_null($detail->child_id)) {
        // 複製処理を行う
        // プロジェクト詳細作成          
          $maxDetail = ProjectDetail::where('project_id',$detail->project_id)
            ->orderBy('detail_number','desc')
            ->first();

          $dupeDetail = $detail->replicate();
          $dupeBill = $detail->projectBill->replicate();
        // プロジェクト詳細複製
        if ($dupeDetail->actual_transfer_to == '30') {
          $depositNote = substr($dupeDetail->deposit_date,5,2).'/'.substr($dupeDetail->deposit_date,8,2).' 振替不能分';
        } else if (substr($dupeDetail->actual_transfer_to,0,1)=='1') {
          $depositNote = $dupeDetail->billing_number.' の残り'.number_format($notDeposited).'円';
        }

        $dupeDetail->detail_number = $maxDetail->detail_number + 1;
          $dupeDetail->billing_number = $dupeDetail->project_id.'-'.sprintf('%02d',$dupeDetail->detail_number).'-01';
          $dupeDetail->order_number = null;
          $dupeDetail->budget = null;
          $dupeDetail->bill_status = 2; // 請求済
          $dupeDetail->deposit_date = null;
          $dupeDetail->deposit_price = null;
          $dupeDetail->handling_fee = null;
          $dupeDetail->actual_transfer_to = null;
          $dupeDetail->deposit_note = null;
          $dupeDetail->parent_id = $id;
          $dupeDetail->child_id = null;
          $dupeDetail->confirmed_quotation_id = null;
          $dupeDetail->subject = '【繰越分】'. $dupeDetail->subject;
          $dupeDetail->deposit_note = $depositNote;
          
          $dupeDetail->save();

          $detail->child_id = $dupeDetail->id;
          // プロジェクト請求作成
          $dupeBill->project_detail_id = $dupeDetail->id;
          $dupeBill->billing_price =  $notDeposited;
          $dupeBill->tax = 0;
          $dupeBill->save();
          // プロジェクト請求明細作成
          $newBillDetail = new projectBillDetail;
          $newBillDetail->project_bill_id = $dupeBill->id;
          $newBillDetail->detail_number = 1;
          $newBillDetail->name = $dupeDetail->billing_date.'請求（請'.$detail->billing_number.'）の繰越分';
          $newBillDetail->price = $notDeposited;
          
          $newBillDetail->save();

        } else if ($notDeposited == 0 && !is_null($detail->child_id)) {
          $delDetail = ProjectDetail::find($detail->child_id);
          $delDetail->delete();
          $detail->child_id = null;
        }
        $detail->save();
        $updateCount++;
      }

    }
    if ($updateCount > 0) {
      return 'OK';
    } else {
      return 'P_DL_00';
    }
  }
  /**
   * プロジェクト詳細（入金予定一覧）繰越データ削除
   *
   * @param array $data
   */
  public function deleteCarryOverDepositList($data)
  {
    $count = count($data['id']);  //IDの件数（配列の数を取得）
    $updateCount = 0;
    for ($i = 0; $i < $count; $i++) {
      if ($data['condition_check_val'][$i] == 'on') {
        $id = $data['id'][$i];
        $detail = ProjectDetail::find($id);
        // 子プロジェクトIDがNULL以外
        if (!is_null($detail->child_id)) {
          return 'P_DL_02';
        }
        // 入金日がNULL以外
        if (!is_null($detail->deposit_date)) {
          return 'P_DL_03';
        }

        $parentDetail = ProjectDetail::find($detail->parent_id);
        $parentDetail->child_id = null;
        $bill = ProjectBill::where('project_detail_id',$detail->id)->first();
        $billDetail = ProjectBilldetail::where('project_bill_id', $bill->id)->first();
        $billDetail->delete();
        $bill->delete();
        $detail->delete();
        $parentDetail->save();
        $updateCount++;
      }
    }
    if ($updateCount>0) {
      return 'OK';
    } else{
      return 'P_DL_00';
    }
  }
    /**
     * プロジェクト詳細（入金予定一覧）取得
     *
     * @param array $params
     * @param int $pageSize
     */
    public function searchProjectDepositList($params, $pageSize=0) {
  
      $model = ProjectDetail::query()->select('project_details.*',
              DB::raw('(select group_company_id from projects where project_id = projects.id) as group_company_id'), 
              DB::raw('(select company_id from projects where project_id = projects.id) as company_id'))
            ->orderBy('group_company_id', 'asc')
            ->orderBy('company_id','asc')
            ->orderBy('project_id', 'asc')
            ->orderBy('detail_number', 'asc');       
      // 売上会社
      if (isset($params['group_company'])) {
        $model = $model->whereHas('Project', function($q) use($params){
          $q->where('group_company_id', $params['group_company']);
        });
      }
      // プロジェクトコード
      if (isset($params['project_id'])) {
        $temp = explode('-', $params['project_id']);
        if (isset($temp[0])) {
          $projectId = $temp[0];
          $model = $model->where('project_id', 'like', "%{$projectId}%");
        }
        if (isset($temp[1])) {
          $detailNumber = $temp[1];
          $model = $model->where('detail_number', $detailNumber);
        }
      }
      // 取引先名
      // if (isset($params['company_name'])) {
      //   $model = $model->whereHas('Project', function($q) use($params){
      //     $q->whereHas('Company', function($q) use($params){
      //       $q->where('name', 'like', "%{$params['company_name']}%")
      //         ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
      //     });
      //   });
      // }

      if (isset($params['company_name'])) {
        $model = $model->where(function($q) use ($params) {
          $q->where(function($q) use ($params) {
            $q->where('client_name','like',"%{$params['company_name']}%")
            ->orWhere('client_abbreviation', 'like', "%{$params['company_name']}%");   
        })->orWhereHas('Project', function($q) use($params){
          $q->whereHas('Company', function($q) use($params){
            $q->where('name', 'like', "%{$params['company_name']}%")
              ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
            });
          });
        });
      }

      // 入金予定日
      if (isset($params['planned_deposit_date1'])) $model=$model->whereDate('planned_deposit_date', '>=', $params['planned_deposit_date1']);
      if (isset($params['planned_deposit_date2'])) $model=$model->whereDate('planned_deposit_date', '<=', $params['planned_deposit_date2']);
      // 振込先（予定）
      if (isset($params['transfer_to'])) $model=$model->where('transfer_to', 'like', "%{$params['transfer_to']}%");
      // 振込先（実績）
      if (isset($params['actual_transfer_to'])) $model=$model->where('actual_transfer_to', $params['actual_transfer_to']); 
      // 請求状態
      if (isset($params['bill_status'])) $model = $model->whereIn('bill_status', $params['bill_status']);
      // 計上済
      if (isset($params['accounted_status'])) $model = $model->where('accounted_status','=', $params['accounted_status']);
      
      $bd1 = isset($params['billing_date1']) ? $params['billing_date1'] : null ; //請求日（開始）
      $bd2 = isset($params['billing_date2']) ? $params['billing_date2'] : null ; //請求日（終了）
      $dd1 = isset($params['deposit_date1']) ? $params['deposit_date1'] : null ; //入金日（開始）
      $dd2 = isset($params['deposit_date2']) ? $params['deposit_date2'] : null ; //入金日（終了）

      if ($params['deposit_condition']==1&&(isset($bd1)||isset($bd2))&&(isset($dd1)||isset($dd2))) {
        // 請求日と入金日の抽出条件は　OR条件
        // 請求日１、請求日２、入金日１、入金日２
        if(isset($bd1)&&isset($bd2)&&isset($dd1)&&isset($dd2)) {
          $model = $model->where(function($q) use ($bd1,$bd2,$dd1,$dd2) {
            $q->where(function($q) use ($bd1,$bd2) {
              $q->where('billing_date','>=',$bd1)
                ->where('billing_date','<=',$bd2);
            })->orWhere(function($q) use ($dd1,$dd2) {
              $q->where('deposit_date','>=',$dd1)
                ->where('deposit_date','<=',$dd2);
            });
          });
            // 請求日１、請求日２、入金日１
        } else if(isset($bd1)&&isset($bd2)&&isset($dd1)&&!isset($dd2)) {
            $model = $model->where(function($q) use ($bd1,$bd2,$dd1) {
              $q->where(function($q) use ($bd1,$bd2) {
                $q->where('billing_date','>=',$bd1)
                ->where('billing_date','<=',$bd2);
              })->orWhere(function($q) use ($dd1) {
                $q->where('deposit_date','>=',$dd1);
              });
            });
            // 請求日１、請求日２、入金日２
        } else if(isset($bd1)&&isset($bd2)&&!isset($dd1)&&isset($dd2)) {
          $model = $model->where(function($q) use ($bd1,$bd2,$dd2) {
            $q->where(function($q) use ($bd1,$bd2) {
              $q->where('billing_date','>=',$bd1)
              ->where('billing_date','<=',$bd2);
            })->orWhere(function($q) use ($dd2) {
              $q->where('deposit_date','<=',$dd2);
            });
          });
        // 請求日１、入金日１、入金日２
        } else if(isset($bd1)&&!isset($bd2)&&isset($dd1)&&isset($dd2)) {
          $model = $model->where(function($q) use ($bd1,$dd1,$dd2) {
            $q->where(function($q) use ($bd1) {
              $q->where('billing_date','>=',$bd1);
            })->orWhere(function($q) use ($dd1,$dd2) {
              $q->where('deposit_date','>=',$dd1)
                ->where('deposit_date','<=',$dd2);
            });
          });
        // 請求日１、入金日１
        } else if(isset($bd1)&&!isset($bd2)&&isset($dd1)&&!isset($dd2)) {
          $model = $model->where(function($q) use ($bd1,$dd1) {
            $q->orWhere('billing_date','>=',$bd1)
              ->orWhere('deposit_date','>=',$dd1);
          });
        // 請求日１、入金日２
        } else if(isset($bd1)&&!isset($bd2)&&!isset($dd1)&&isset($dd2)) {
            $model = $model->where(function($q) use ($bd1,$dd2) {
              $q->orWhere('billing_date','>=',$bd1)
                ->orWhere('deposit_date','<=',$dd2);
            });
        // 請求日２、入金日１、入金日２
        } else if(!isset($bd1)&&isset($bd2)&&isset($dd1)&&isset($dd2)) {
          $model = $model->where(function($q) use ($bd2,$dd1,$dd2) {
            $q->where(function($q) use ($bd2) {
              $q->where('billing_date','<=',$bd2);
          })->orWhere(function($q) use ($dd1,$dd2) {
            $q->where('deposit_date','>=',$dd1)
              ->where('deposit_date','<=',$dd2);
            });
          });
        // 請求日２、入金日１
        } else if(!isset($bd1)&&isset($bd2)&&isset($dd1)&&!isset($dd2)) {
          $model = $model->where(function($q) use ($bd2,$dd1) {
            $q->orWhere('billing_date','<=',$bd2)
              ->orWhere('deposit_date','>=',$dd1);
          });
        // 請求日２、入金日
        } else if(!isset($bd1)&&isset($bd2)&&!isset($dd1)&&isset($dd2)) {
          $model = $model->where(function($q) use ($bd2,$dd2) {
            $q->orWhere('billing_date','<=',$bd2)
              ->orWhere('deposit_date','<=',$dd2);
          });
        }
      } else {
        // 請求日と入金日の抽出条件は　AND条件
        // 請求日
        if (isset($params['billing_date1'])) $model=$model->whereDate('billing_date', '>=', $params['billing_date1']);
        if (isset($params['billing_date2'])) $model=$model->whereDate('billing_date', '<=', $params['billing_date2']);
        // 入金日
        if (isset($params['deposit_date1'])) $model=$model->whereDate('deposit_date', '>=', $params['deposit_date1']);
        if (isset($params['deposit_date2'])) $model=$model->whereDate('deposit_date', '<=', $params['deposit_date2']);
      }
      // 請求金額
      if (isset($params['billing_price1'])) {
        $model = $model->whereHas('projectBill', function($q) use($params){
          $q->whereRaw('billing_price + tax >= ?', $params['billing_price1']);
        });
      }
      if (isset($params['billing_price2'])) {
        $model = $model->whereHas('projectBill', function($q) use($params){
          $q->whereRaw('billing_price + tax <= ?', $params['billing_price2']);
        });
      }
      // 部門
      if (isset($params['dept_id'])) $model=$model->where('dept_id', $params['dept_id']);  // 2021-04 add
      // 件名
      if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");
      // 請求コード
      if (isset($params['billing_number'])) $model=$model->where('billing_number', 'like', "%{$params['billing_number']}%");
      // 責任者
      if (isset($params['representative_id'])) $model=$model->where('representative_id', $params['representative_id']);
      // 請求担当者
      if (isset($params['billing_pic'])) $model=$model->where('billing_pic', $params['billing_pic']);
      // 担当者
      if (isset($params['pic'])) {
        $model = $model->whereHas('projectTasks', function($q) use($params){
          $q->where('user_id', $params['pic']);
        });
      }
      if (isset($params['me'])) {
        $user = User::find($params['me']);
        
        if (isset($user)) {
          $userIds = $user->getAllSubordinateIds();
          array_push($userIds, $params['me']);
  
          $model = $model->where(function($q) use($userIds){
            $q->whereIn('representative_id', $userIds)
              ->orWhereHas('projectTasks', function($q) use($userIds){
                $q->whereIn('user_id', $userIds);
              });
          });
        }
      }
      // コメント
      if (isset($params['deposit_note'])) $model=$model->where('deposit_note', 'like', "%{$params['deposit_note']}%");
      // 備考
      if (isset($params['note'])) $model=$model->where('note', 'like', "%{$params['note']}%");

      $model = $model->with(['project', 'projectBill', 'confirmedQuotation','dept']);

      $details = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
      return $details;
    }

        /**
     * プロジェクト詳細（経理バンク送付用入金予定一覧）取得
     *
     * @param array $params
     * @param int $pageSize
     */
    public function searchProjectKeiriBankList($startingDate, $endingDate, $params, $range=0, $pageSize=0) {

      $taikoBankCode = config('common.taiko_bank_code');

      $model = ProjectDetail::query()->select('project_details.*',
          DB::raw('(select group_company_id from projects where project_id = projects.id) as group_company_id'), 
          DB::raw('(select company_id from projects where project_id = projects.id) as company_id'));
        
      // 売上会社
      $model = $model->whereHas('Project', function($q) use($params){
        $q->where('group_company_id', $params['group_company']);
      });

      // 請求状態（21：売上報告済、3：入金済、31：入金報告済み）
      $model = $model->whereIn('bill_status',[21,3,31]);

      // 請求日と入金日の条件
      if ($range==0) {
        // 当期分
        $model = $model->where(function($q) use ($startingDate,$endingDate) {
          $q->where(function($q) use ($startingDate,$endingDate) {
            $q->where('billing_date','>=',$startingDate)
              ->where('billing_date','<=',$endingDate)
              ->whereNull('parent_id');
          })->orWhere(function($q) use ($startingDate,$endingDate) {
            $q->where('deposit_date','>=',$startingDate)
              ->where('deposit_date','<=',$endingDate)
              ->where('billing_date','>=',$startingDate);
            });
          });
        } else {
        // 前期分
        $model = $model->whereDate('billing_date', '<', $startingDate)
          ->whereDate('deposit_date','>=',$startingDate)
          ->whereDate('deposit_date','<=',$endingDate);
        }

      // 振込先
      // $model = $model->where(function($q) use ($taikoBankCode) {
      //   $q->orWhere('actual_transfer_to','<>',$taikoBankCode)
      //     ->orWhereNull('actual_transfer_to');
      // });
      $model = $model->orderBy('group_company_id', 'asc')
                    ->orderBy('planned_deposit_date', 'asc')
                    ->orderBy('company_id','asc')
                    ->orderBy('billing_date','asc')
                    ->orderBy('project_id', 'asc')
                    ->orderBy('detail_number', 'asc');       

      $model = $model->with(['project', 'projectBill', 'confirmedQuotation','dept']);

      $details = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
      return $details;
    }

    // カンマ削除		
    private	function removeComma($val){
      return str_replace(',','',$val);
    }

    public function getBaseYm($m=25) {
      $yms = [];
      $today = Carbon::today();
      $baseDate = Carbon::createFromDate($today->year, $today->month, 1);
  
      for($i=0; $i<$m; $i++) {
        $yms[$baseDate->format('Ym')] = $baseDate->format('Y年m月');
        $baseDate->subMonthsNoOverflow(1);
      }
  
      return $yms;
    }
  
    // 基準年月の期首日を求める
    public function getStartEndDate($baseYm,$groupCompanyId) {
      $baseYear = intval(substr($baseYm,0,4));
      $baseMonth = intval(substr($baseYm,4,2));
      
      $baseStartDate = Carbon::createFromDate($baseYear, $baseMonth, 1)->startOfMonth()->format('Y-m-d');
      $baseEndDate = Carbon::createFromDate($baseYear, $baseMonth, 1)->endOfMonth()->format('Y-m-d');
      
      $groupCompany = GroupCompany::find($groupCompanyId);

      $startingMonth = $groupCompany->starting_month;
      $startingYear = ($startingMonth>$baseMonth) ? $baseYear - 1 : $baseYear;

      $startingDate = Carbon::createFromDate($startingYear, $startingMonth, 1)->startOfMonth()->format('Y-m-d');

      return [
        'start_date' => $startingDate,
        'end_date'   => $baseEndDate
      ];
    }
  // 期首日から前期末日を求める
  private function getLastDate($startingDate) {
    $year = intval(substr($startingDate,0,4));
    $month = intval(substr($startingDate,5,2));
    
    $lastDate = Carbon::createFromDate($year, $month, 1)->addDays(-1)->format('Y-m-d');
    
    return $lastDate;
  }
/**
   * 経理バンク送付用データ作成
   *
   * @param array $param
   */

  public function exportKeiriBankList($previousDetails,$details,$startingDate,$baseYm,$groupCompanyId) {

    $lastDate = $this->getLastDate($startingDate);

    $startYm =  Carbon::createFromDate(substr($startingDate,0,4) ,substr($startingDate,5,2) ,1)->format('Y年m月');
    $lastYm =  Carbon::createFromDate(substr($lastDate,0,4),substr($lastDate,5,2),1)->format('Y年m月');
    $closingYmd =  Carbon::createFromDate(substr($lastDate,0,4),substr($lastDate,5,2),1)->addYears(1)->format('Ymd');
    $closingYear =  Carbon::createFromDate(substr($lastDate,0,4),substr($lastDate,5,2),1)->addYears(1)->format('Y');
    $closingMonth =  Carbon::createFromDate(substr($lastDate,0,4),substr($lastDate,5,2),1)->addYears(1)->format('m');
    $baseM =  Carbon::createFromDate(substr($baseYm,0,4),substr($baseYm,4,2),1)->format('Y年m月');
    //$baseM = 0;

    $warekiYear = $this->getWarekiYear($closingYmd);

    // テンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/keiribanklist.xlsx'));
    $sheet = $spreadsheet->getSheetByName("データ");
    $groupCompanyAbbreviation = isset(config('common.group_company_abbreviation')[$groupCompanyId])
                              ? config('common.group_company_abbreviation')[$groupCompanyId]
                              : '入金一覧';
    $sheet->setTitle($groupCompanyAbbreviation);

    $baseSheet = clone $sheet;
    $startRow = 1;
    global $currentRow;
    $currentRow = $startRow;

    if (isset($previousDetails)) {
      $subTitle = '請求日 '.$lastYm.'以前 / 入金日 '.$startYm.'以降';

      $currentColumn=1; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $subTitle); // 大区分
      $currentRow =3;

      $this->setKeiriBankDetail($sheet,$previousDetails,$baseYm);

      //　行番号加算
      $currentRow++;
    }

    $subTitle = '請求日 '.$startYm.'～'.$baseM;
    $currentColumn=1; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $subTitle); 
    $sheet->getRowDimension($currentRow)->setRowHeight(21.0);

    if($currentRow>2) {
      $copyTo = 'A'.$currentRow;
      $sheet->duplicateStyle( $sheet->getStyle("A1"), $copyTo);
    }

    $currentRow++;

    if ($currentRow>2) {
      $titleRange = $sheet->rangeToArray("A2:Q2");
      $copyTo = 'A'.$currentRow;
      $sheet->fromarray($titleRange,null,$copyTo);

      $sheet->duplicateStyle( $sheet->getStyle("A2"), 'A'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("B2"), 'B'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("C2"), 'C'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("D2"), 'D'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("E2"), 'E'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("F2"), 'F'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("G2"), 'G'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("H2"), 'H'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("I2"), 'I'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("J2"), 'J'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("K2"), 'K'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("L2"), 'L'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("M2"), 'M'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("N2"), 'N'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("O2"), 'O'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("P2"), 'P'.$currentRow );
      $sheet->duplicateStyle( $sheet->getStyle("Q2"), 'Q'.$currentRow );
    }

    //　行番号加算
    $currentRow++;

    $this->setKeiriBankDetail($sheet,$details,$baseYm);
    $sheet->setSelectedCells('A1'); // シートの初期選択セル設定

    // ダウンロードファイル名
    $fileName = sprintf(config('common.file.keiribank_list.name'),$groupCompanyAbbreviation,$closingYear.$warekiYear.$closingMonth,$baseYm);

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

  private function setKeiriBankDetail($sheet,$details,$baseYm) {
    global $currentRow;
    $setStartRow = $currentRow;
    foreach($details as $detail) {
      $currentColumn=1; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->project->salesDomain->name); // 大区分
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->project->salesDivision->name); // 小区分
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->getParentBillingNumber()); // 請求項番
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, trim(mb_convert_kana($detail->subject,'s'))); // 件名
      $clientName = isset($detail->client_name) ? $detail->client_name : $detail->project->company->name ;
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, trim(mb_convert_kana($clientName,'s'))); // 受注先
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->started_date); // 開始日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->acceptance_date); // 検収予定日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->projectBill->billing_date); // 請求日
      if(isset($detail->parent_id)) {
        $billingPrice = $tax = $total = 0;
      } else {
        $billingPrice = $detail->projectBill->billing_price;
        $tax = $detail->projectBill->tax;
        $total = $detail->projectBill->total;
      }

      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $billingPrice); // 請求金額
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $tax); // 消費税
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $total); // 請求合計
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->planned_deposit_date); // 入金予定日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->deposit_date); // 入金日
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->deposit_price); // 入金額
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->handling_fee); // 手数料
      // 振込先編集
      $bindName = "";$comma="";
      if (in_array($detail->bill_status,[3,31])) {
        foreach (config('common.transfer_to') as $index =>$value) {
          if ($index==$detail->actual_transfer_to) {
            $bindName = $value['bind_name'];
          }
        }
      } else {
        $transferTo = explode(",",$detail->transfer_to);
        foreach ($transferTo as $value) {
          $bindName = $bindName.$comma.config('common.transfer_to')[$value]['bind_name'];
          $comma=",";
        }
      }

      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $bindName); // 振込先
      $currentColumn++; $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow, $detail->deposit_note); // コメント

      // 繰越データ文字色編集
      if (isset($detail->parent_id)) {
        $selRange = 'A'.$currentRow.':'.'P'.$currentRow;
        $sheet->getStyle($selRange)->getFont()->getColor()->setARGB('FFFF0000');// 赤色
      }
 
      // 口座引落背景色編集
      if ($detail->actual_transfer_to=='30'&&$detail->deposit_date) {
        $selRange = 'A'.$currentRow.':'.'P'.$currentRow;
        $sheet->getStyle($selRange)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFDE9D9');//ピンク色

        $selRange = 'P'.$currentRow;
        $sheet->setCellValue($selRange,'北越 NBｾﾝﾀｰ');
      }

      // 基準年月の入金日、入金額の背景色設定
      $depositYm = substr($detail->deposit_date,0,4).substr($detail->deposit_date,5,2);
      if ($depositYm==$baseYm) {
        $selRange = 'M'.$currentRow.':'.'N'.$currentRow;
        $sheet->getStyle($selRange)
        ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFC000');//オレンジ色
      }

      //　行番号加算
      $currentRow++;
    }
    // 明細罫線設定
    $lastRow = $currentRow-1;
    $targetRange = 'A'.$setStartRow.':Q'.$lastRow;
    $sheet->getStyle($targetRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
  }
  
  // 日付から和暦元号年を返却する
  // 例）20221231　⇒　R04
  private function getWarekiYear($ymd) {
    $y = substr($ymd,0,4);
    $m = substr($ymd,4,2);
    $d = substr($ymd,6,2);
    
    if ( $ymd >= 20190501 ) {
      $era = "R"; // 令和
      $y -= 2018;
    } elseif ( $ymd >= 19890108 ) {
      $era = "H"; // 平成
      $y -= 1988;
    } elseif ( $ymd >= 19261225 ) {
      $era= "S"; // 昭和
      $y -= 1925;
    } elseif ( $ymd >= 19120730 ) {
      $era = "T"; // 大正
      $y -= 1911;
    } elseif ( $ymd >= 18680125 ) {
      $era = "M"; // 明治
      $y -= 1867;
    }
    $warekiYear = $era.sprintf('%02d',$y);
    return $warekiYear;
  }

  private function isHoliday($date) {
    $exists = Holiday::whereDate('date', $date)
      ->where('is_weekday', true)
      ->exists();

    return $exists;
  }

}

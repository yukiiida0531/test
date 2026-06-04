<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Carbon\Carbon;
use App\Mail\Project\ApprovalDecided;
use App\Mail\Project\ApprovalCancelDecided;
use App\Mail\Project\ApprovalRejected;
use App\Mail\Project\ApprovalRemanded;
use App\Mail\Project\ApprovalRegained;
use App\Mail\Project\ApprovalShared;
use App\Mail\Project\ApprovalCommented;
use App\Mail\Project\ApprovalForward;
use App\Mail\Project\ApprovalServerUpdate;
use App\Approval;
use App\ApprovalSupplier;
use App\ApprovalSuppliers;
use App\ApprovalPayment;
use App\ApprovalClient;
use App\ApprovalDeposit;
use App\ApprovalState;
use App\ApprovalFlow;
use App\ApprovalServerInfo;
use App\FlowCategory;
use App\FlowRoute;
use App\Project;
use App\ProjectDetail;
use App\ProjectSupplier;
use App\GroupCompany;
use App\Attachment;
use App\ApprovalCompany;
use App\Company;

use App\Dept;
use App\Client;
use App\Supplier;
use App\User;
use TaxService;

class ApprovalService
{

  public function getEmptyApproval() {
    return new Approval;
  }

  public function getApproval($id) {
    $approval = Approval::where('id',$id)
      ->first();
    return $approval;
  }
  public function getApprovalByNumber($year,$number,$type=0) {
    $approval = Approval::where('year',$year)
    ->where('approval_type',$type)
    ->where('approval_number',$number)
    ->first();
    return $approval;
  }
  
  public function getApprovalDetail($id) {
    $detail = Approval::where('id',$id)
      ->with(['approvalSuppliers','projectDetail','approvalFlows','approvalCompany'])
      ->first();
    return $detail;
  }

  public function getApprovalDetailByNumber($year, $number,$type=0) {
    $detail = Approval::where('year',$year)
      ->where('approval_type',$type)
      ->where('approval_number',$number)
      ->with(['approvalSuppliers','projectDetail','approvalFlows','attachments'])
      ->first();
    return $detail;
  }

  public function getApprovalOutsourceByNumber($year, $number,$type=0) {
    $detail = Approval::where('year',$year)
      ->where('approval_type',$type)
      ->where('approval_number',$number)
      ->with(['approvalSupplier','approvalClient'])
      ->first();
    return $detail;
  }

  public function getApprovalCompanyByNumber($year, $number,$type=0) {
    $detail = Approval::where('year',$year)
      ->where('approval_type',$type)
      ->where('approval_number',$number)
      ->with(['approvalCompany','approvalFlows','attachments'])
      ->first();
    return $detail;
  }
  public function getApprovalCompany($id) {
    $detail = ApprovalCompany::where('approval_id','=',$id)
      ->first();
    return $detail;
  }

  public function getProjectDetail($id) {
    $projectDetail = ProjectDetail::find($id);
    return $projectDetail;
  }

  public function getUser($id,$isTrashed=0) {
    if ($isTrashed==1) {
      $user = User::withTrashed()->find($id);
    } else {
      $user = User::find($id);
    }
    return $user;
  }
  public function getSharer($id) {
    $sharer = User::find($id);
    return $sharer;
  }
  public function getAllSharers($arraySharers) {
    $allSharers = User::whereIn('id',$arraySharers)->get();
    return $allSharers;
  }

  public function getGeneralManager($deptId) {
    $boss = User::where('dept_id','=',$deptId)
                ->where('approval_rank','=',4)
                ->orderBy('flow_rank','asc')
                ->first();
    return $boss;
  }

  public function getApprovalSuppliers($id) {
    $approvalSuppliers = ApprovalSupplier::where('approval_id','=',$id)
      ->orderBy('detail_number','asc')
      ->get();
    return $approvalSuppliers;
  }

  public function getApprovalSuppliersCount($id) {
    $approvalSuppliersCount = ApprovalSupplier::where('approval_id','=',$id)
      ->count();
    return $approvalSuppliersCount;
  }

  public function getApprovalSuppliersByNumber($id,$number) {
    $approvalSupplier = ApprovalSupplier::where('approval_id','=',$id)->where('detail_number','=',$number)
      ->first();
    return $approvalSupplier;
  }

  public function getApprovalPayments($id) {
    $approvalPayments = ApprovalPayment::where('approval_suppliers_id','=',$id)
      ->orderBy('detail_number','asc')
      ->get();
    return $approvalPayments;
  }

  public function getApprovalPaymentByNumber($id,$number) {
    $approvalPayment = ApprovalPayment::where('approval_suppliers_id','=',$id)
      ->where('detail_number','=',$number)
      ->first();
    return $approvalPayment;
  }

  public function getApprovalDeposits($id) {
    $approvalDeposits = ApprovalDeposit::where('approval_clients_id','=',$id)
      ->orderBy('detail_number','asc')
      ->get();
    return $approvalDeposits;
  }

  public function getApprovalDepositByNumber($id,$number) {
    $approvalDeposit = ApprovalDeposit::where('approval_clients_id','=',$id)
    ->where('detail_number','=',$number)
    ->first();
  return $approvalDeposit;
  }

  public function addApprovalCheck($data,$user) {
    // 稟議書番号登録チェック
    if (isset($data['approval_number'])) {
      if (isset($data['application_registry'])&&$data['application_registry'] == 2) {
        $date = new Carbon($data['modification_date']);
      } else {
        $date = new Carbon($data['drafting_date']);
      }
      $result = $this->getApprovalByNumber($date->year,$data['approval_number']);
      if (isset($result)) {
        return "A_C02";
      }  
    }

    return "OK";
  }

  public function getFlowCategory($category,$amount) {
      $flowCategory = FlowCategory::where('category',$category)
      ->where('min_amount','<=',$amount)
      ->where('max_amount','>=',$amount)
      ->first();
    return $flowCategory;
  }

  public function getFlowRoutes($categoryId,$flowRank) {
    $flowRoutes = FlowRoute::where('flow_category_id',$categoryId)
      ->where('flow_rank',$flowRank)
      ->orderBy('approval_level','asc')
      ->get();
    return $flowRoutes;
  }

  public function getAttachmentbyName($approvalId,$fileName) {
    $attachment = Attachment::where('approval_id',$approvalId)
    ->where('file_name',$fileName)
    ->first();
    return $attachment;
  }

  public function getAttachments($approvalId) {
    $attachments = Attachment::where('approval_id',$approvalId)
    ->orderBy('id','asc')
    ->get();
    return $attachments;
  }

  public function getApprovalState($approvalId) {
    $approvalState = ApprovalState::where('approval_id',$approvalId)
      ->first();
    return $approvalState;
  }

  // 商品開発部マネージャ＆担当部長
  public function getProductManagers($deptId) {
    $users = User::where('dept_id',$deptId)
      ->whereIn( 'approval_rank', [5, 6] )
      ->get();
    return $users;
  }

// 共有しているか判定
  public function getShareState($approvalId,$user) {
    $shareState = 0;

    $approvalState = ApprovalState::where('approval_id',$approvalId)
      ->first();

    $arraySharers = explode(',',$approvalState->route_sharers);
  
    $arrayStatus = [];
    $arrayStatus[] = config('const.approval.status.decision');  // 決裁
    $arrayStatus[] = config('const.approval.status.share');  // 共有

    $statusRegain = config('const.approval.status.regain');  // 取戻
    $statusRemand = config('const.approval.status.remand');  // 差戻
    $statusShare = config('const.approval.status.share');  // 共有

    if (in_array($approvalState->current_status,$arrayStatus)&&in_array($user->id,$arraySharers)) {
      $isShared = ApprovalFlow::where('approval_id','=',$approvalId)
        ->where('user_id','=',$user->id)
        ->where('flow_status','=',$statusShare)
        ->count();

      if ($isShared==0) {
        $shareState = 1;
      }
    }
    return $shareState;
  }

  public function convertToFlowRouteData($flowRoutes) {
    $flowRoutesData = [];
    foreach($flowRoutes as $route) {
      $flowRoute = [];
      $flowRoute['category'] = $route->flow_category_id;
      $flowRoute['level'] = $route->approval_level;
      $flowRoute['rank'] = $route->approval_rank;
      $flowRoute['status'] = $route->approval_status;
      $flowRoute['user_id'] = $route->approval_user_id;
      $flowRoutesData[] = $flowRoute;
    }
    return $flowRoutesData;
  }

  public function getBoss($bossId) {
    $boss = User::where('id',$bossId)
      ->get();
    return $boss;
  }

  /**
   * 申請状況取得（ホーム画面）
   *
   * @param $userId
   */
  public function getApprovalStatus($userId) {

    $dataSet = [];

    // 起案中
    $arrayStatus = [];
    $arrayStatus[] = config('const.approval.status.register'); // 新規
    $arrayStatus[] = config('const.approval.status.update');  // 更新
    $arrayStatus[] = config('const.approval.status.regain');  // 取戻
    $arrayStatus[] = config('const.approval.status.remand');  // 差戻

    $model = Approval::where('voter_id',$userId)
      ->whereHas('ApprovalState', function($q) use($arrayStatus){
          $q->whereIn('current_status', $arrayStatus);
        });
    $dataset['draftingCounts'] = $model->count();
    $totalCounts = $model->count();

    // 申請中
    $arrayStatus = [];
    $arrayStatus[] = config('const.approval.status.apply'); // 申請
    $arrayStatus[] = config('const.approval.status.modify'); // 修正申請
    $arrayStatus[] = config('const.approval.status.approve');  // 承認
    $arrayStatus[] = config('const.approval.status.credit');  // 与信

    $model = Approval::where('voter_id',$userId)
            ->whereHas('ApprovalState', function($q) use($arrayStatus){
              $q->whereIn('current_status', $arrayStatus)
                ->where('confirmed',0);  // 確認済みは除外
            });
    $dataset['applyCounts'] = $model->count();
    $totalCounts += $model->count();

    // 決裁済
    $arrayStatus = [];
    $arrayStatus[] = config('const.approval.status.decision');  // 決裁
    $arrayStatus[] = config('const.approval.status.reject');  // 却下
    $arrayStatus[] = config('const.approval.status.share');  // 共有

    $model = Approval::where('voter_id',$userId)
            ->whereHas('ApprovalState', function($q) use($arrayStatus){
              $q->whereIn('current_status', $arrayStatus)
                ->where('confirmed',0);  // 確認済みは除外
            });
    $dataset['decidedCounts'] = $model->count();
    $totalCounts += $model->count();
    
    // 承認待ち
    $targetStatus = config('const.approval.status.approve');  // 承認
    $model = Approval::whereHas('ApprovalState', function($q) use($targetStatus,$userId){
              $q->where('next_status', $targetStatus)
                ->where('next_user_id',$userId);
              });
    $dataset['approvalCounts'] = $model->count();
    $totalCounts += $model->count();

    // 決裁待ち
    $targetStatus = config('const.approval.status.decision');  // 決裁
    $model = Approval::whereHas('ApprovalState', function($q) use($targetStatus,$userId){
              $q->where('next_status', $targetStatus)
                ->where('next_user_id',$userId);
              });

    $dataset['decisionCounts'] = $model->count();
    $totalCounts += $model->count();

    // 与信審査待ち
    $targetStatus = config('const.approval.status.credit');  // 与信
    $model = Approval::whereHas('ApprovalState', function($q) use($targetStatus,$userId){
              $q->where('next_status', $targetStatus)
                ->where('next_user_id',$userId);
              });

    $dataset['creditCounts'] = $model->count();
    $totalCounts += $model->count();

    // 共有待ち抽出（現在ステータス＝決裁、共有　かつ　フロー履歴にログインユーザの共有なし
    $shareStatus = [];
    $shareStatus[] = config('const.approval.status.decision');  // 決裁
    $shareStatus[] = config('const.approval.status.share');  // 共有
    $targetStatus = config('const.approval.status.share');  // 共有

    $model = Approval::whereHas('ApprovalState', function($q) use($shareStatus,$userId){
              $q->whereIn('current_status', $shareStatus)
                ->whereRaw('FIND_IN_SET(?,route_sharers)', [$userId]);
              });
    $model = $model->whereDoesntHave('ApprovalFlows', function($q) use($userId,$targetStatus){
      $q->where('user_id', $userId)
        ->where('flow_status','=',$targetStatus);
      });
        
    $dataset['shareCounts'] = $model->count();
    $totalCounts += $model->count();
    $dataset['totalCounts'] = $totalCounts;
    return $dataset;
  }
  /**
   * 稟議書追加
   *
   * @param array $data
   */
  public function addApproval($data, $user,$type=0) {

    // ここから旧稟議書番号の採番のため、そのまま
    // 稟議書番号採番
    if (isset($data['application_registry'])&&$data['application_registry'] == 2) {
      $date = new Carbon($data['modification_date']);
    } else {
      $date = new Carbon($data['drafting_date']);
    }

    $year = $date->year;

    if (isset($data['approval_number'])) {
      $nextApprovalNumber = $data['approval_number'];
    } else {
      $nextApprovalNumber = $this->getNextApprovalNumber($year,$type);
    }

    // 稟議書番号採番
    if (isset($data['application_registry'])&&$data['application_registry'] == 2) {
      $date = new Carbon($data['modification_date']);
    } else {
      $date = new Carbon($data['drafting_date']);
    }

    if (isset($data['approval_number'])) {
      $nextApprovalNumber = $data['approval_number'];
    } else {
      $nextApprovalNumber = $this->getNextApprovalNumber($year,$type);
    }
    // ここまで旧稟議書番号の採番のため、そのまま

    // 過去日の場合、今日の日付に補正
    $today = Carbon::today();
    $date1 = ($date->lt($today)) ? $today : $date;

    $groupCompanyId = $data['group_company_id'];
    $nextApprovalCode = $this->getNextApprovalCode($groupCompanyId,$date1);
    $nextGroupNumber = (int)substr($nextApprovalCode,-4);

    // 稟議書モデル作成
    $approval = new Approval;
    $approval->year = $year;
    $approval->approval_type = $type;
    $approval->approval_number = $nextApprovalNumber;
    $approval->approval_code = $nextApprovalCode;
    $approval->group_number = $nextGroupNumber;

    $approval = $this->storeApproval($approval, $data ,$type);

    $approvalState = $this->storeApprovalState($approval, $user, $data);
    $approvalFlow = $this->storeApprovalFlow($approval, $user, $data);
    $attachment = $this->storeAttachment($approval,$data);
    
    // 稟議修正の場合、修正元情報を削除・更新
    if (isset($approval->child_approval_id)) {
      $approvalChild = $this->updateApprovalChild($approval);
      $approvalChildId = $approval->child_approval_id;
      if ($approval->application_type!=5) {
        // プロジェクト発注削除
        $result = $this->deleteProjectSuppliers($approvalChildId);
        // 購入先情報削除
        $result = $this->removeApprovalSuppliersOrder($approvalChildId);
        // レンタルサーバー関連の場合、更新情報削除
        if ($approval->application_type==4) {
          $result = $this->deleteApprovalServerInfo($approvalChildId);
        }
      } else {

        $result = $this->deleteCompany($approvalChild->approvalCompany->company_id);
      }
      // 稟議書ステータス更新
      $result = $this->cancelApprovalDesicion($approvalChildId,$user);
    }

    return $approval;
  }

    /**
   * 稟議書購入先追加
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addSupplier($approvalId, $data) {
    // 購入先
    $newNumber = $this->getNextApprovalSupplierNumber($approvalId);
    $approvalSupplier = new ApprovalSupplier;

    $supplierDataList = [];
    if (isset($data['supplier_number'])) {
      $supplierDataList = $this->convertToSupplierData($data);
    }
    // 稟議書購入先情報
    foreach($supplierDataList as $number => $supplierData) {
      $detail = new ApprovalSupplier;
      $detail->approval_id = $approvalId;
      $detail->detail_number = $number;
      $detail = $this->storeApprovalSupplier($detail, $supplierData);

    }
    return true;
  }
      /**
   * 稟議書（外注）発注先追加
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addSupplierOfOutsource($approvalId, $taxRate, $data) {
    // 発注先
    $newNumber = $this->getNextApprovalSupplierNumber($approvalId);

    $supplierData = $this->convertToOutsourceSupplierData($data,$taxRate);
    $approvalSupplier = new ApprovalSupplier;
    $approvalSupplier->approval_id = $approvalId;
    $approvalSupplier->detail_number = 1;
    if(isset($data['deliverables'])) $approvalSupplier->deliverables = $data['deliverables'];
    $approvalSupplier = $this->storeApprovalSupplier($approvalSupplier, $supplierData);
    // 支払予定
    $paymentDataList = $this->convertToPaymentData($data);
    foreach($paymentDataList as $number => $paymentData) {
      $approvalPayment = new ApprovalPayment;
      $approvalPayment->approval_suppliers_id = $approvalSupplier->id;
      $approvalPayment->detail_number = $number +1;
      $approvalPayment = $this->storeApprovalPayment($approvalPayment, $paymentData);
    }

    // 受注先
    $clientData = $this->convertToOutsourceClientData($data);
    $approvalClient = new ApprovalClient;
    $approvalClient->approval_id = $approvalId;
    $approvalClient->detail_number = 1;
    $approvalClient = $this->storeApprovalClient($approvalClient, $clientData);
    // 入金予定
    $depositDataList = $this->convertToDepositData($data);
    foreach($depositDataList as $number => $depositData) {
      $approvalDeposit = new ApprovalDeposit;
      $approvalDeposit->approval_clients_id = $approvalClient->id;
      $approvalDeposit->detail_number = $number + 1;
      $approvalDeposit = $this->storeApprovalDeposit($approvalDeposit, $depositData);
    }
    
    return true;
  }
      /**
   * 稟議書（サーバー関連）受注先付加情報追加
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addClientOfServer($approvalId, $data) {
    // 受注先
    $clientData = $this->convertToClientOfServer($data);
    $approvalClient = new ApprovalClient;
    $approvalClient->approval_id = $approvalId;
    $approvalClient->detail_number = 1;
    $approvalClient = $this->storeApprovalClientOfServer($approvalClient, $clientData);
    
    return true;
  }
      /**
   * 稟議書（サーバー関連）受注先付加情報追加
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateClientOfServer($approvalId, $data) {

    // 受注先
    $approvalClient = ApprovalClient::where('approval_id', $approvalId)
      ->first();
    $clientData = $this->convertToClientOfServer($data);
    $approvalClient = $this->storeApprovalClientOfServer($approvalClient, $clientData);
    
    return true;
  }

  /**
   * 稟議書（サーバー関連）管理会社情報追加
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addSupplierOfServer($approvalId, $data) {
    // 発注先
    $newNumber = $this->getNextApprovalSupplierNumber($approvalId);

    $supplierDataList = $this->convertToSuppliersOfServer($data);
    // 稟議書購入先情報
    foreach($supplierDataList as $number => $supplierData) {
      $detail = new ApprovalSupplier;
      $detail->approval_id = $approvalId;
      $detail->detail_number = $number;
      $detail = $this->storeApprovalSupplierOfServer($detail, $supplierData);
    }
    return true;
  }
  /**
   * 稟議書（サーバー関連）管理会社情報更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateSupplierOfServer($approvalId, $data) {

    $supplierDataList = $this->convertToSuppliersOfServer($data);
    // 稟議書購入先情報
    $updateCount = 0;
    foreach($supplierDataList as $number => $supplierData) {
      $approvalSupplier = $this->getApprovalSuppliersByNumber($approvalId,$supplierData['detail_number']);
      if (!isset($approvalSupplier)) {
        $approvalSupplier = new ApprovalSupplier;
        $approvalSupplier->approval_id = $approvalId;
        // $approvalSupplier->detail_number = $supplierData['detail_number'];
      } 
      // // 稟議修正の場合、発注情報をクリア
      // if (isset($data['registryType'])&&$data['registryType']==2) {
      //   $approvalSupplier->ordered = 0;
      //   $approvalSupplier->project_supplier_id = null;
      // }
      $approvalSupplier->detail_number = $number;
      $approvalSupplier = $this->storeApprovalSupplierOfServer($approvalSupplier, $supplierData);
      $updateCount++;
    }
    
    $deleteDetails = ApprovalSupplier::where('approval_id','=',$approvalId)
      ->where('detail_number','>',$updateCount)
      ->get();

      if (isset($deleteDetails)) {
      foreach($deleteDetails as $deleteDetail) {
        // 完全削除
        $deleteDetail->forceDelete();
      }
    }

    return true;
  }
    /**
   * レンタルサーバー関連更新情報
   *
   * @param string $approval
   */
  public function addApprovalServerInfo($approval) {
    // レンタルサーバー関連更新情報
    $approvalServerInfo = new ApprovalServerInfo;
    $approvalServerInfo->approval_id = $approval->id;
    $approvalServerInfo->next_representative_id = isset($approval->projectDetail->representative_id) 
                        ? $approval->projectDetail->representative_id : $approval->voter_id;
    $approvalServerInfo->next_dept_id = $approval->dept_id;
    $approvalServerInfo->next_voter_id = $approval->voter_id;
    $approvalServerInfo->prev_2M = 1;
    $approvalServerInfo->prev_1M = 1;
    $approvalServerInfo->prev_2W = 1;
    $approvalServerInfo->save();

    return true;
  }

      /**
   * 稟議書（外注）発注先情報更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateSupplierOfOutsource($approvalId,$taxRate, $data) {
    // 稟議書発注先情報更新
    $approvalSupplier = ApprovalSupplier::where('approval_id', $approvalId)
      ->first();

    $supplierId = $approvalSupplier->id;
    $supplierData = $this->convertToOutsourceSupplierData($data,$taxRate);
    $approvalSupplier = $this->storeApprovalSupplier($approvalSupplier, $supplierData);

    // 支払予定更新
    $paymentDataList = $this->convertToPaymentData($data);
    $updateCount = 0;

    foreach($paymentDataList as $number => $paymentData) {
      $approvalPayment = $this->getApprovalPaymentByNumber($supplierId,$number+1);
      if (!isset($approvalPayment)) {
        $approvalPayment = new ApprovalPayment;
        $approvalPayment->approval_suppliers_id = $supplierId;
        // $approvalSupplier->detail_number = $supplierData['detail_number'];
      } 
      $approvalPayment->detail_number = $number +1;
      $approvalPayment = $this->storeApprovalPayment($approvalPayment, $paymentData);
      $updateCount++;
    }

    $deleteDetails = ApprovalPayment::where('approval_suppliers_id','=',$supplierId)
      ->where('detail_number','>',$updateCount)
      ->get();

    if (isset($deleteDetails)) {
      foreach($deleteDetails as $deleteDetail) {
        // 完全削除
        $deleteDetail->forceDelete();
      }
    }
    
    return true;
  }
      /**
   * 稟議書（外注）受注先情報更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateClientOfOutsource($approvalId, $data) {

    // 稟議書受注先更新
    $approvalClient = ApprovalClient::where('approval_id', $approvalId)
      ->first();
    $clientId = $approvalClient->id;
    $clientData = $this->convertToOutsourceClientData($data);
    $approvalClient = $this->storeApprovalClient($approvalClient, $clientData);

    // 入金予定更新
    $depositDataList = $this->convertToDepositData($data);
    $updateCount = 0;

    foreach($depositDataList as $number => $depositData) {
      $approvalDeposit = $this->getApprovalDepositByNumber($clientId,$number+1);
      if (!isset($approvalDeposit)) {
        $approvalDeposit = new ApprovalDeposit;
        $approvalDeposit->approval_clients_id = $clientId;
      } 
      $approvalDeposit->detail_number = $number +1;
      $approvalDeposit = $this->storeApprovalDeposit($approvalDeposit, $depositData);
      $updateCount++;
    }

    $deleteDetails = ApprovalDeposit::where('approval_clients_id','=',$clientId)
      ->where('detail_number','>',$updateCount)
      ->get();

    if (isset($deleteDetails)) {
      foreach($deleteDetails as $deleteDetail) {
        // 完全削除
        $deleteDetail->forceDelete();
      }
    }
    
    return true;
  }
    /**
   * 稟議書（新規取引口座）追加
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addApprovalCompany($approvalId, $data, $user) {
    // 購入先
    $approvalCompany = new ApprovalCompany;
    $approvalCompany->approval_id = $approvalId;
    $approvalCompany = $this->storeApprovalCompany($approvalCompany, $user, $data);

    return true;
  }

  /**
   * 稟議書（新規取引口座）更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateApprovalCompany($approvalId, $user, $data) {
    // プロジェクトモデル更新
    $approvalCompany = ApprovalCompany::where('approval_id',$approvalId)->first();
    $approvalCompany = $this->storeApprovalCompany($approvalCompany, $user, $data);

    return true;
  }
  /**
   * 稟議書（新規取引口座）与信情報更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateApprovalCompanyCredit($approvalId, $user, $data) {

    // 新規取引口座モデル更新
    $approvalCompany = ApprovalCompany::where('approval_id',$approvalId)->first();
    $approvalCompany = $this->storeApprovalCompanyCredit($approvalCompany, $user, $data);

    $company = Company::where('approval_id','=',$approvalId)->first();

    if (isset($company)) {
      $company = $this->storeCompanyCredit($company, $user,$data);

    }
    return true;
  }
    /**
   * 稟議書現在フロー登録
   *
   * @param string $approvalId
   * @param array $data
   */
  public function storeApprovalState($approval,$user,$data) {
    $flowStatus = $data['flow_status'];

    $approvalState = new ApprovalState;
    $approvalState->approval_id = $approval->id;
    $approvalState->flow_category_id = 0;
    $approvalState->start_level = 0;
    $approvalState->current_level = 0;
    $approvalState->current_status = $flowStatus;
    $approvalState->current_user_id = $user->id;

    $approvalState->next_level =  0;
    $approvalState->next_status =  0;
    $approvalState->next_flow_rank = 0;
    $approvalState->next_user_id =  0;
    $approvalState->route_bosses = null;
    $approvalState->applied = 0;
    $approvalState->confirmed = 0;
    $approvalState->save();

    return true;
  }

    /**
   * 稟議書現在フロー更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateApprovalState($approvalId,$user,$voter, $data) {
    //
    $flowStatus = $data['flow_status'];
    $approval = $this->getApproval($approvalId);
    $approvalState = $this->getApprovalState($approvalId);
    if (!isset($approvalState)) {
      $approvalState = new ApprovalState;
    }

    // 稟議書現在フローモデル作成
    $category = 1; // 暫定固定
    $nextData = [];
    $index = false;
    $routeBosses = '';
    $routeSharers = '';
    $arraySharers = [];

    if ($approval->application_type==5) {
      $category = 2;
    } else {
      $category = 1;
    }

    $flowCategory = $this->getFlowCategory($category,$approval->total_price_without_tax);
    $flowRoutes = $this->getFlowRoutes($flowCategory->flow_number,$voter->flow_rank);
    $flowRoutesData = $this->convertToFlowRouteData($flowRoutes);

    $flowRoutesCount = count($flowRoutesData);
    $arrayStatus = [];
    $arrayStatus[] = config('const.approval.status.register'); // 新規登録
    $arrayStatus[] = config('const.approval.status.update');  // 更新
    $arrayStatus[] = config('const.approval.status.regain');  // 取戻
    $arrayStatus[] = config('const.approval.status.cancel');  // 取消
    $arrayStatus[] = config('const.approval.status.delete');  // 削除
    $arrayStatus[] = config('const.approval.status.remand');  // 差戻
    $arrayStatus[] = config('const.approval.status.reject');  // 却下
    $arrayStatus[] = config('const.approval.status.share');   // 共有
    $arrayStatus[] = config('const.approval.status.canceldecision');   // 決裁取消
    $statusApprove = config('const.approval.status.approve');// 承認
    $statusShare = config('const.approval.status.share');   // 共有
    $statusCredit = config('const.approval.status.credit');   // 与信登録

    $arrayNotNull = [];
    $arrayNotNull[] = config('const.approval.status.canceldecision');
    $arrayNotNull[] = config('const.approval.status.share');   // 共有

    $arrayRank = [];
    $arrayRank[] = config('const.approval.flow_rank.member'); // メンバ

    $arrayApply = [];
    $arrayApply[] = config('const.approval.status.apply');    // 申請
    $arrayApply[] = config('const.approval.status.modify');   // 修正申請

    if (in_array($flowStatus,$arrayStatus)) {
      $nextData = [];
      if (!in_array($flowStatus,$arrayNotNull)) {
        $approvalState->route_bosses = null;
        $approvalState->route_sharers = null; 
        $approvalState->shared_count = null;
      }
    } else {
      if (in_array($flowStatus,$arrayApply)) {
        $allBosses = $voter->getAllBosses(); // 起票者の上司取得

        // 起票者が管理職以上の時、上司の先頭に追加する（起票者が承認・決裁者の場合、起票者が承認・決裁する対応）
        if (!in_array($voter->flow_rank,$arrayRank)) {
          array_unshift($allBosses, $voter);
        }
        $searchLevel = 1;
      } else {
        if ($flowStatus==$statusCredit) {
          $allBosses = $voter->getAllBosses(); // 起案者の上司取得
        } else {
          $allBosses = $user->getAllBosses(); // ユーザーの上司取得
        }
        $searchLevel = isset($approvalState->next_level) ? $approvalState->next_level + 1 : 1 ;
      }

      // 上司をルートに設定
      foreach($allBosses as $boss) {
        $index = false;
        $index = array_search( $boss->flow_rank, array_column( $flowRoutesData, 'rank'));  
        if($index !== false) {
          if (empty($flowRoutesData[$index]['user_id'])) {
            $flowRoutesData[$index]['user_id'] =  $boss->id;
          }
        }
      }

      // 次のレベル検索
      for($i=$searchLevel-1;$i<$flowRoutesCount;$i++) {
        $index = false;
        $index = array_search( $i + 1, array_column( $flowRoutesData, 'level'));  
        if($index !== false && !empty($flowRoutesData[$i]['user_id'])) {
          // 申請または承認後、次のステータスが共有の場合、次のステータス＝決裁に変更

          if (((in_array($flowStatus,$arrayApply) || $flowStatus == $statusApprove)) && $flowRoutesData[$i]['status']>=config('const.approval.status.share')) {
            $nextData['status']= config('const.approval.status.decision');
          } else {    
            $nextData['status']= $flowRoutesData[$i]['status'];
          }
          $nextData['level'] = $flowRoutesData[$i]['level'];
          $nextData['rank'] = $flowRoutesData[$i]['rank'];
          $nextData['user_id'] = $flowRoutesData[$i]['user_id'];
          break;
        }
      }
      // ルートの上司、共有者設定
      for($i=$searchLevel-1;$i<$flowRoutesCount;$i++) {
        if(!empty($flowRoutesData[$i]['user_id'])) {
          $routeBosses = empty($routeBosses) ? $flowRoutesData[$i]['user_id'] : $routeBosses.','.$flowRoutesData[$i]['user_id'] ; 
          if ($flowRoutesData[$i]['status']==config('const.approval.status.share')) {
            if (!in_array($flowRoutesData[$i]['user_id'],$arraySharers)) {
              $arraySharers[] = $flowRoutesData[$i]['user_id'];
            }
          }         
        }
      }
      // 役員共有設定
      $officers = [];
      $officerRank = config('const.approval.flow_rank.officer');
      // $officersList = User::where('flow_rank',$officerRank)->orderBy('id','asc')->get(); //2025/11/13 
      $officersList = User::where('flow_rank',"<=",$officerRank)->orderBy('id','asc')->get();
      foreach($officersList as $officer) {
        $officers[] = (string)$officer->id;
      }

      $arrayBosses = explode(',',$routeBosses);

      foreach($officers as $officer) {
        if (!in_array($officer,$arrayBosses)) {
          $arraySharers[] = $officer;
        }
      }
      $routeSharers = implode(',',$arraySharers);
    }
    
    $approvalState->approval_id = $approval->id;
    $approvalState->flow_category_id = $flowCategory->id;
    if (in_array($flowStatus,$arrayApply)) {
      $approvalState->start_level = isset($nextData['level']) ? $nextData['level'] : 0;
      $approvalState->current_level = 0;
      $approvalState->route_bosses = $routeBosses;  
      $approvalState->route_sharers = $routeSharers;  
      $approvalState->shared_count = 0;  
    }

    $approvalState->current_status = $flowStatus;
    $approvalState->current_user_id = $user->id;
    $approvalState->next_level = isset($nextData['level']) ? $nextData['level'] : 0;
    $approvalState->next_status = isset($nextData['status']) ? $nextData['status'] : 0;
    $approvalState->next_flow_rank = isset($nextData['rank']) ? $nextData['rank'] : 0;
    $approvalState->next_user_id = isset($nextData['user_id']) ? $nextData['user_id'] : 0;


    // 決裁時、決裁者が共有に含まれている時、共有から決裁者を削除する
    if ($flowStatus==config('const.approval.status.decision')) {
      $arraySharers = explode(',',$approvalState->route_sharers);

      if (in_array($user->id,$arraySharers)) {
        $index = array_search($user->id, $arraySharers);
        array_splice($arraySharers, $index,1);
        $routeSharers = implode(',',$arraySharers);
        $approvalState->route_sharers = $routeSharers;  
      }
    }
    // 共有時、共有件数カウント
    if ($flowStatus==config('const.approval.status.share')) {
      $arraySharers = explode(',',$approvalState->route_sharers);
      $sharersNumber = count($arraySharers);
      $sharedCount  = $approvalState->shared_count += 1;
      if ($sharersNumber==$sharedCount) {
        $approvalState->shared_count = 99; // 共有件数
      } else {
        $approvalState->shared_count = $sharedCount; // 共有件数
        $approvalState->next_status = config('const.approval.status.share');
      }
    }
    // 申請時、申請済み更新
    if (in_array($flowStatus,$arrayApply)&&$approvalState->applied == 0) {
      $approvalState->applied = 1;
    }

    $approvalState->save();

    // 決裁時、稟議書の決裁情報更新
    if ($flowStatus==config('const.approval.status.decision')) {
      $decidedDate = new Carbon();
      $approval->decided_date = $decidedDate;
      $approval->decided_user_id = $user->id;
      $approval->save();
    }

    // 取消時
    if ($flowStatus==config('const.approval.status.cancel')) {
      // レンタルサーバー関連の場合、更新情報削除
      if ($approval->application_type==4) {
        $result = $this->removeNextApprovalServerInfo($approvalId);
      }
    }

    // 決裁取消時、稟議書の決裁情報クリア
    if ($flowStatus==config('const.approval.status.canceldecision')) {
      if ($approval->application_type!=5) {
        // プロジェクト発注削除
        $result = $this->deleteProjectSuppliers($approvalId);
        // 購入先情報削除
        $result = $this->removeApprovalSuppliersOrder($approvalId);
        // レンタルサーバー関連の場合、更新情報削除
        if ($approval->application_type==4) {
          $result = $this->deleteApprovalServerInfo($approvalId);
          $result = $this->removeNextApprovalServerInfo($approvalId);
        }
      } else {

        // 取引先マスタ削除
        $result = $this->deleteCompany($approval->approvalCompany->company_id);

        // 稟議書取引先コードクリア
        // $approvalCompany = ApprovalCompany::where('approval_id','=',$approval->id)->first();
        // $approvalCompany->company_id = null;
        // $approvalCompany->save();

      }
      // 稟議書情報更新
      $approval->decided_date = null; // 決裁日
      $approval->decided_user_id = null;  // 決裁者
      $approval->ordered = 0; // 未発注
      $approval->save();
    }

    return $approvalState;
  }
    /**
   * 稟議書確認済更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function confirmApprovalState($approvalId) {
    $approvalState = $this->getApprovalState($approvalId);
    $approvalState->confirmed = 1 ;
    $approvalState->save();

    return $approvalState;
  }

    /**
   * 稟議書フロー追加
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addApprovalFlow($approvalId, $user, $data) {
    // 稟議書更新(共有以外)
    $approval = $this->getApproval($approvalId);
    if ($data['flow_status']!=config('const.approval.status.share')) {
      $approval->process_status = $data['flow_status'];
      $approval->save();
    };

    // 稟議書フロー追加
    $approvalFlow = $this->storeApprovalFlow($approval, $user, $data);

    return $approvalFlow;
  }
  /**
   * 発注登録チェック
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addProjectSupplierCheck($approval) {
    return "OK";
  }

  /**
   * 発注登録
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addProjectSuppliers($approval) {
    $approvalId = $approval->id;
    $projectDetailId = $approval->project_detail_id;

    $approvalSuppliers = ApprovalSupplier::where('approval_id',$approvalId)
    ->orderBy('detail_number','asc')
    ->get();

    $orderedCount = 0;
    $projectSupplier = new ProjectSupplier;
    $approvalPayment = [];
    foreach($approvalSuppliers as $approvalSupplier) {
      if ($approvalSupplier->ordered==0) {
        // 発注先番号を取得
        $newNumber = $this->getNextProjectSupplierNumber($projectDetailId);
        // 発注先モデル生成
        $projectSupplier = new ProjectSupplier;
        $projectSupplier->project_detail_id = $projectDetailId;
        $projectSupplier->supplier_number = $newNumber;
        $projectSupplier = $this->storeProjectSupplier($projectSupplier, $approvalSupplier, $approvalPayment,$approval);
        // 稟議書発注先情報更新
        $approvalSupplier->ordered=1; //発注済み
        $approvalSupplier->project_supplier_id = $projectSupplier->id;
        $approvalSupplier->save();
        $orderedCount++;
      }
    }

    if ($orderedCount>0) {
        $approval->ordered=1; // 発注済み
        $approval->save();
    }

    return $projectSupplier;
  }
  /**
   * 発注登録
   *
   * @param string $approvalId
   * @param array $data
   */
  public function addProjectSuppliersOfOutsource($approval) {
    $approvalId = $approval->id;
    $projectDetailId = $approval->project_detail_id;

    $approvalSupplier = ApprovalSupplier::withTrashed()
    ->where('approval_id',$approvalId)
    ->orderBy('detail_number','asc')
    ->first();

    $approvalPayments = ApprovalPayment::where('approval_suppliers_id',$approvalSupplier->id)
    ->orderBy('detail_number','asc')
    ->get();

    $orderedCount = 0;
    $projectSupplier = new ProjectSupplier;
    if ($approvalSupplier->ordered==0) {
      foreach($approvalPayments as $approvalPayment) {
        // 発注先番号を取得
        $newNumber = $this->getNextProjectSupplierNumber($projectDetailId);
        // 発注先モデル生成
        $projectSupplier = new ProjectSupplier;
        $projectSupplier->project_detail_id = $projectDetailId;
        $projectSupplier->supplier_number = $newNumber;
        $projectSupplier = $this->storeProjectSupplier($projectSupplier, $approvalSupplier,$approvalPayment,$approval);
      }
      // 稟議書発注先情報更新
      $approvalSupplier->ordered=1; //発注済み
      $approvalSupplier->project_supplier_id = $projectSupplier->id;
      $approvalSupplier->save();
      $orderedCount++;
    }
    if ($orderedCount>0) {
        $approval->ordered=1; // 発注済み
        $approval->save();
    }

    return $projectSupplier;
  }

  /**
   * 稟議書複製
   *
   * @param array $approval
   */
  public function setDuplicateApproval($approval,$update=0) {
    $approval->drafting_date = null;
    $approval->application_registry = 1; //新規
    $approval->modification_date = null;  // 修正日
    $approval->decided_date = null; // 決裁日
    $approval->decided_user_id = null;  // 決裁者
    $approval->ordered = 0; // 未発注
    $approval->parent_approval_id = null; //
    $approval->child_approval_id = null; //
    $approval->attachments = []; //
    if ($update==1) {
      $approval->project_detail_id = null; //
    } 

    return $approval;
  }

  /**
   * 稟議書購入先複製
   *
   * @param array $suppliers
   */
  public function setDuplicateApprovalSuppliers($suppliers,$update=0) {
    foreach($suppliers as $supplier) {
      if ($update==0) {
        $supplier->payment_date = null;
        $supplier->planned_deposit_date = null;
        $supplier->term_start_date = null;
        $supplier->term_end_date = null;
      } else if ($update==1) {
        $nextPaymentDate = new Carbon($supplier->payment_date);
        $nextPlannedDepositDate = new Carbon($supplier->planned_deposit_date);
        $nextTermStartDate = new Carbon($supplier->term_start_date);
        $nextTermEndDate = new Carbon($supplier->term_end_date);

        $nextPaymentDate = $nextPaymentDate->addYears(1)->format('Y-m-d');
        $nextPlannedDepositDate = $nextPlannedDepositDate->addYears(1)->format('Y-m-d');
        $nextTermStartDate = $nextTermStartDate->addYears(1)->format('Y-m-d');
        $nextTermEndDate = $nextTermEndDate->addYears(1)->format('Y-m-d');

        $supplier->payment_date = $nextPaymentDate;
        $supplier->planned_deposit_date = $nextPlannedDepositDate;
        $supplier->term_start_date = $nextTermStartDate;
        $supplier->term_end_date = $nextTermEndDate;
      }
      $supplier->ordered = 0;
      $supplier->project_supplier_id = null;
  }
    return $suppliers;
  }
  /**
   * 稟議書複製
   *
   * @param array $approval
   */
  public function setDuplicateCompany($approval) {
    $approval->approvalCompany->credit_rank = null;
    $approval->approvalCompany->credit_sign = null;

    return $approval;
  }

  /**
   * 稟議書（稟議修正）データ補正
   *
   * @param array $approval
   */
  public function setModifyApproval($approval) {
    $approval->application_registry = 2;
    $approval->modification_date = null;  // 修正日
    $approval->decided_date = null; // 決裁日
    $approval->decided_user_id = null;  // 決裁者
    $approval->ordered = 0; // 未発注
    $approval->child_approval_id = $approval->id;
    return $approval;
  }
  /**
   * 稟議書購入先（稟議修正）データ補正
   *
   * @param array $suppliers
   */
  public function setModifyApprovalSuppliers($suppliers) {
    foreach($suppliers as $supplier) {
      $supplier->ordered = 0;
      $supplier->project_supplier_id = null;
    }
    return $suppliers;
  }

  private function storeProjectSupplier(ProjectSupplier $projectSupplier, $approvalSupplier, $approvalPayment, $approval) {
    $projectSupplier->company_id = $approvalSupplier->company_id;
    if ($approvalSupplier->company_id === intval(config('common.sundry_company_id'))) {
      $projectSupplier->sundry_company_name = $approvalSupplier->supplier_name;
    }
    // $projectSupplier->order_id = 99; // 暫定固定値
    $projectSupplier->order_id = $approval->application_type; 
    if (isset($approvalPayment->payment_amount)) {
      $projectSupplier->order_price = $approvalPayment->payment_amount;
      $projectSupplier->payment_date = $approvalPayment->payment_date;
    } else {
      $projectSupplier->order_price = $approvalSupplier->price_without_tax;
      $projectSupplier->payment_date = $approvalSupplier->payment_date;
    }
    $projectSupplier->payment_status = 0; // 暫定固定値（未払い）
    $projectSupplier->user_id = $approval->voter_id; // 起票者
    $projectSupplier->approval_number = $approval->approval_number;
    $projectSupplier->approval_code = $approval->approval_code;
    $noteData = '※稟議書連携データ';
    // レンタルサーバー関連
    if ($approval->application_type == 4) {
      $noteData = $noteData."\n・ドメイン:".$approval->approvalClient->domain;
      $noteData = $noteData."\n・サービス:".config('common.service_class')[$approvalSupplier->service_class];
      if($approvalSupplier->service_class==9){
        $noteData = $noteData.$approvalSupplier->service_class_others;
      }
      $noteData = $noteData."\n・契約期間:".$approvalSupplier->term_start_date.'～'.$approvalSupplier->term_end_date;
    }
    $projectSupplier->note = $noteData;
    $projectSupplier->started_date = $approvalSupplier->term_start_date;
    $projectSupplier->ended_date = $approvalSupplier->term_end_date;
    $projectSupplier->domain = $approval->approvalClient->domain;
    $projectSupplier->service_class = $approvalSupplier->service_class;
    $projectSupplier->renewal_date = null;
    $projectSupplier->original = null;
    $projectSupplier->approval_id = $approval->id;
    $projectSupplier->save();
    return $projectSupplier;
  }

  public function updateApprovalCheck($approval, $data, $serverList=0) {
    $result = $this->exclusiveCheck($approval, $data, $serverList);
    return $result;
  }

  public function updateFlowCheck($approval, $data) {
    $result = $this->exclusiveCheck($approval, $data);
    return $result;
  }

  public function deleteApprovalCheck($approval, $data) {
    $result = $this->exclusiveCheck($approval, $data);
    return $result;
  }

  public function confirmApprovalCheck($approval, $data) {
    $result = $this->exclusiveCheck($approval, $data);
    return $result;
  }

  //　排他チェック（削除日時、更新日時）
  private function exclusiveCheck($approval, $data, $serverList=0) {
    $approvalUpdatedAt = Carbon::parse($approval->updated_at);
    if ($serverList==0) {
      if (isset($approval->deleted_at) || $approvalUpdatedAt->format('Y-m-d H:i:s') != $data['updated_at']) {
        return 'A_C01';
      }
  
    } else {
      if (isset($approval->approval->deleted_at) || $approvalUpdatedAt->format('Y-m-d H:i:s') != $data['updated_at']) {
        return 'A_C01';
      }

    }

    return 'OK';
  }

  /**
   * 稟議書更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateApproval($approvalId, $user, $data, $type=0) {
    // プロジェクトモデル更新
    $approval = Approval::find($approvalId);

    $approval = $this->storeApproval($approval, $data, $type);
    $approvalFlow = $this->storeApprovalFlow($approval,$user,$data);
    $attachment = $this->storeAttachment($approval,$data);

    return $approval;
  }
  /**
   * 稟議書購入先更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateSupplier($approvalId, $data) {

    $supplierDataList = $this->convertToSupplierData($data);
    // 稟議書購入先情報
    $updateCount = 0;
    foreach($supplierDataList as $number => $supplierData) {
      $approvalSupplier = $this->getApprovalSuppliersByNumber($approvalId,$supplierData['detail_number']);
      if (!isset($approvalSupplier)) {
        $approvalSupplier = new ApprovalSupplier;
        $approvalSupplier->approval_id = $approvalId;
      } 
      // // 稟議修正の場合、発注情報をクリア
      // if (isset($data['registryType'])&&$data['registryType']==2) {
      //   $approvalSupplier->ordered = 0;
      //   $approvalSupplier->project_supplier_id = null;
      // }
      $approvalSupplier->detail_number = $number;
      $approvalSupplier = $this->storeApprovalSupplier($approvalSupplier, $supplierData);
      $updateCount++;
    }
    
    $deleteDetails = ApprovalSupplier::where('approval_id','=',$approvalId)
      ->where('detail_number','>',$updateCount)
      ->get();

      if (isset($deleteDetails)) {
      foreach($deleteDetails as $deleteDetail) {
        // 完全削除
        $deleteDetail->forceDelete();
      }
    }
    return true;
  }

  /**
   * 稟議書更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateApprovalServerInfo($approvalId, $user, $data) {
    // プロジェクトモデル更新
    $approvalServerInfo = ApprovalServerInfo::where('approval_id',$approvalId)->first();

    $approvalServerInfo = $this->storeApprovalServerInfo($approvalServerInfo, $data);

    return $approvalServerInfo;
  }

  /**
   * 稟議書（レンタルサーバー関連）更新情報更新
   *
   * @param string $approvalId
   * @param array $data
   */
  public function updateApprovalServerInfoNext($parentId, $approvalId) {
    $approvalServerInfo = ApprovalServerInfo::where('approval_id',$parentId)->first();
    $approvalServerInfo->next_approval_id  = $approvalId;
    $approvalServerInfo->save();
    return $approvalServerInfo;
  }

  /**
   * 稟議書削除
   *
   * @param string $approvalId
   */
  public function deleteApproval($approvalId) {
    // 稟議書取得
    $approval = Approval::find($approvalId);

    // 購入先情報削除
    foreach($approval->approvalSuppliers as $approvalSupplier) {
      $approvalSupplier->delete();
    }

    // 添付ファイル情報削除
    foreach($approval->attachments as $attachment) {
      $attachment->delete();
    }
    // 添付ファイルディレクトリ削除
    $result = $this->deleteAttachmentsDir($approvalId);

    // 稟議書フロー削除
    foreach($approval->approvalFlows as $approvalFlow) {
      $approvalFlow->delete();
    }
    // 稟議書状態削除
    $approvalState = $approval->approvalState->delete();

    // サーバー関連更新情報の次回稟議書ID初期化
    if ($approval->application_type==4) {
      $this->removeNextApprovalServerInfo($approvalId);
    }

    // 稟議書削除
    $approval = $approval->delete();

    return $approval;
  }

  /**
   * 稟議書一覧詳細取得
   *
   * @param array $params
   * @param int $pageSize
   */
  public function searchApprovals($params, $user, $order=0,$pageSize=0) {
    // $model = Approval::orderBy('id', 'desc');
    $userId = $user->id;
    $roleArray = [];
    foreach($user->roles as $role) {
      $roleArray[] = $role->id;
    }

    $model = Approval::query()->select('approvals.*',
    DB::raw('(select sum(price_without_tax) from approval_suppliers where approval_id = approvals.id)'));
    // 並び順
    if ($order==0) {
      // $model = $model->orderBy('id','desc');
      // $model = $model->orderBy('year','desc')->orderBy('approval_code','desc');
      $model = $model->orderBy('drafting_date','desc')
                     ->orderBy('created_at','desc')
                     ->orderBy('approval_code','desc');
    } else {
      // $model = $model->orderBy('year','asc')->orderBy('approval_code','asc');
      $model = $model->orderBy('approval_code','asc');
    }
    // システム管理者以外の条件
    if (!in_array(1,$roleArray)) {
        // 申請済みまたは起案者がログインユーザー    
        $model = $model->where(function($q) use($userId) {
              $q->where('voter_id',$userId)
                ->orWhereHas('ApprovalState',function($q) {
                  $q->where('applied',1);
                });
              });
    }
    $applyingList = [];
    // 起案中ステータス
    if (isset($params['status_drafting'])) {
      $applyingList[] = config('const.approval.status.register');
      $applyingList[] = config('const.approval.status.update');
      $applyingList[] = config('const.approval.status.regain');
      $applyingList[] = config('const.approval.status.remand'); // 差戻
    }
    // 申請中ステータス
    if (isset($params['status_apply'])) {
      $applyingList[] = config('const.approval.status.apply');  // 申請
      $applyingList[] = config('const.approval.status.modify'); // 修正申請
      $applyingList[] = config('const.approval.status.approve');// 承認
      $applyingList[] = config('const.approval.status.credit');// 与信
    }
    // 決裁済ステータス
    if (isset($params['status_decided'])) {
      $applyingList[] = config('const.approval.status.decision'); // 決裁
      $applyingList[] = config('const.approval.status.share');    // 共有
      $applyingList[] = config('const.approval.status.reject'); // 却下
    }
    // 承認待ち・決裁待ち・共有
    $statusList = [];
    if (isset($params['status_approval'])) {
      $statusList[] = config('const.approval.status.approve');
    }
    if (isset($params['status_decision'])) {
      $statusList[] = config('const.approval.status.decision');
    }
    if (isset($params['status_credit'])) {
      $statusList[] = config('const.approval.status.credit');
    }

    $shareList = [];
    $shareStatus = config('const.approval.status.share');
    if (isset($params['status_share'])) {
      $shareList = [];
      $shareList[] = config('const.approval.status.decision');
      $shareList[] = config('const.approval.status.share');
    }

    // 申請中ステータス
    if (isset($params['status_drafting'])||isset($params['status_apply'])||isset($params['status_decided'])) {
      $model = $model->where('voter_id', $user->id);
      $model = $model->whereHas('ApprovalState', function($q) use($applyingList){
        $q->whereIn('current_status',$applyingList)
          ->where('confirmed',0);
      });
      if (!empty($statusList)) {
        $model = $model->orWhereHas('ApprovalState', function($q) use($user,$statusList){
          $q->where('next_user_id', $user->id)
            ->whereIn('next_status', $statusList);
        });
      }

      if (isset($params['status_share'])) {
        $model = $model->orWhereHas('ApprovalState', function($q) use($shareList,$userId,$shareStatus){
          $q->whereIn('current_status', $shareList)
            ->whereRaw('FIND_IN_SET(?,route_sharers)', [$userId]);
          });
      }
    } else if (!empty($statusList)) {
      $model = $model->whereHas('ApprovalState', function($q) use($user,$statusList){
        $q->where('next_user_id', $user->id)
          ->whereIn('next_status', $statusList);
      });
      if (isset($params['status_share'])) {
        $model = $model->orWhereHas('ApprovalState', function($q) use($shareList,$userId,$shareStatus){
          $q->whereIn('current_status', $shareList)
            ->whereRaw('FIND_IN_SET(?,route_sharers)', [$userId]);
          });
      }
    } else {
      if (isset($params['status_share'])) {
        $model = $model->whereHas('ApprovalState', function($q) use($shareList,$userId,$shareStatus){
          $q->whereIn('current_status', $shareList)
            ->whereRaw('FIND_IN_SET(?,route_sharers)', [$userId]);
          });
      }
    }
    if (isset($params['status_share'])) {
      $model = $model->whereDoesntHave('ApprovalFlows', function($q) use($userId,$shareStatus){
        $q->where('user_id', $userId)
          ->where('flow_status','=',$shareStatus);
        });
    }

    if (isset($params['application_type'])) $model=$model->where('application_type', $params['application_type']);
    if (isset($params['application_class'])) $model=$model->where('application_class', $params['application_class']);
    if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");
    if (isset($params['dept_id'])) $model=$model->where('dept_id', $params['dept_id']);
    if (isset($params['voter_id'])) $model=$model->where('voter_id', $params['voter_id']);
    if (isset($params['decided_user_id'])) $model=$model->where('decided_user_id', $params['decided_user_id']);
    if (isset($params['drafting_date1'])) $model=$model->whereDate('drafting_date', '>=', $params['drafting_date1']);
    if (isset($params['drafting_date2'])) $model=$model->whereDate('drafting_date', '<=', $params['drafting_date2']);
    if (isset($params['decided_date1'])) $model=$model->whereDate('decided_date', '>=', $params['decided_date1']);
    if (isset($params['decided_date2'])) $model=$model->whereDate('decided_date', '<=', $params['decided_date2']);
    if (isset($params['group_company'])) $model = $model->where('group_company_id', $params['group_company']);
    if (isset($params['year'])) $model=$model->where('year', $params['year']);
    if (isset($params['approval_code'])) $model=$model->where('approval_code','like', "%{$params['approval_code']}%");
    // 申請金額
    if (isset($params['order_price1'])) {
      $model = $model->whereHas('ApprovalSuppliers', function($q) use($params){
        $q->havingRaw('sum(price_without_tax) >= ?',[$params['order_price1']]);
      });
    }
    if (isset($params['order_price2'])) {
      $model = $model->whereHas('ApprovalSuppliers', function($q) use($params){
        $q->havingRaw('sum(price_without_tax) <= ?',[$params['order_price2']]);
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
    // 受注先名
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
    // 購入先名
    if (isset($params['supplier_name'])) {
      $model = $model->whereHas('ApprovalSuppliers', function($q) use($params){
        $q->whereHas('Company', function($q) use($params){
          $q->where('name', 'like', "%{$params['supplier_name']}%")
            ->orWhere('abbreviation', 'like', "%{$params['supplier_name']}%");
        });
        $q->orWhere('supplier_name', 'like', "%{$params['supplier_name']}%");
        
      });
    }
    // ドメイン
    if (isset($params['domain'])) {
      $model = $model->whereHas('ApprovalClient', function($q) use($params){
        $q->where('domain', 'like', "%{$params['domain']}%");
      });
    }
    // 現在ステータス
    if (isset($params['flow_status'])) {
      $model = $model->whereHas('ApprovalState', function($q) use($params){
        $q->where('current_status', $params['flow_status']);
      });
    }
    // 現在ユーザ
    if (isset($params['current_user_id'])) {
      $model = $model->whereHas('ApprovalState', function($q) use($params){
        $q->where('current_user_id', $params['current_user_id']);
      });
    }

    // 次のステータス
    if (isset($params['next_status'])) {
      $model = $model->whereHas('ApprovalState', function($q) use($params){
        $q->where('next_status', $params['next_status']);
      });
    }
    // 次のユーザ
    if (isset($params['next_user_id'])) {
      $model = $model->whereHas('ApprovalState', function($q) use($params){
        $q->where('next_user_id', $params['next_user_id']);
      });
    }

    $model = $model->with(['dept']);
    $details = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $details;

  }

  /**
   * 稟議書明細一覧（レンタルサーバー関連）取得
   *
   * @param array $params
   * @param array $user
   * @param int $order
   * @param int $pageSize
   */
  public function searchApprovalServerList($params, $user, $order=0,$pageSize=0) {
    // $model = Approval::orderBy('id', 'desc');
    $userId = $user->id;
    $model = ApprovalSupplier::query()->select('approval_suppliers.*')->orderby('approval_id','desc')->orderBy('detail_number','asc');

    //稟議書単位
    if(isset($params['detail_unit'])) {
      if ($params['detail_unit'] == '1') {
        //契約終了日
        $minApprovalSuppliers = DB::table('approval_suppliers')
          ->select(DB::raw('MIN(approval_suppliers.approval_id) As approval_id,
                            MIN(approval_suppliers.term_end_date) As min_date'));
        $minApprovalSuppliers = $minApprovalSuppliers->whereNull('approval_suppliers.deleted_at')
          ->groupBy('approval_suppliers.approval_id');

        if (isset($params['term_end_date1'])||isset($params['term_end_date2'])) {
          $model = $model->joinSub($minApprovalSuppliers,'minApprovalSupplier', function($q) {
            $q->on('approval_suppliers.approval_id', '=', 'minApprovalSupplier.approval_id');
          });  
          if (isset($params['term_end_date1'])) {
            $model = $model->whereDate('min_date', '>=', $params['term_end_date1']);
          }
          if (isset($params['term_end_date2'])) {
            $model = $model->whereDate('min_date', '<=', $params['term_end_date2']);
          }
        } 

        if (isset($params['payment_date1'])||isset($params['payment_date2'])||
            isset($params['service_class'])||isset($params['supplier_name'])) {

          $suppliers = ApprovalSupplier::query()->select('approval_suppliers.*')
          ->select(DB::raw('MIN(approval_suppliers.approval_id) As approval_id'));

          //支払予定日
          if (isset($params['payment_date1'])) {
            $suppliers = $suppliers->whereDate('payment_date', '>=', $params['payment_date1']);
          }
          if (isset($params['payment_date2'])) {
            $suppliers = $suppliers->whereDate('payment_date', '<=', $params['payment_date2']);
          }
          //サービス種類
          if (isset($params['service_class'])) {
            $suppliers = $suppliers->where('service_class', '=', $params['service_class']);
          }
          // 購入先名
          if (isset($params['supplier_name'])) {
            $suppliers = $suppliers->where(function($q) use($params){
              $q->whereHas('Company', function($q) use($params){
                $q->where('name', 'like', "%{$params['supplier_name']}%")
                  ->orWhere('abbreviation', 'like', "%{$params['supplier_name']}%");
              });
              $q->orWhere('supplier_name', 'like', "%{$params['supplier_name']}%");
            });
          }

          $suppliers = $suppliers->groupBy('approval_suppliers.approval_id');
          $model = $model->joinSub($suppliers,'supplier', function($q) {
            $q->on('approval_suppliers.approval_id', '=', 'supplier.approval_id');
          });  
        }
      } else if ($params['detail_unit'] == '2') {
        if (isset($params['term_end_date1'])) {
          $model = $model->whereDate('term_end_date', '>=', $params['term_end_date1']);
        }
        if (isset($params['term_end_date2'])) {
          $model = $model->whereDate('term_end_date', '<=', $params['term_end_date2']);
        }

        if (isset($params['payment_date1'])) {
          $model = $model->whereDate('payment_date', '>=', $params['payment_date1']);
        }
        if (isset($params['payment_date2'])) {
          $model = $model->whereDate('payment_date', '<=', $params['payment_date2']);
        }
        if (isset($params['service_class'])) {
          $model = $model->where('service_class', '=', $params['service_class']);
        }
        // 購入先名
        if (isset($params['supplier_name'])) {
          $model = $model->where(function($q) use($params){
            $q->whereHas('Company', function($q) use($params){
              $q->where('name', 'like', "%{$params['supplier_name']}%")
                ->orWhere('abbreviation', 'like', "%{$params['supplier_name']}%");
            });
            $q->orWhere('supplier_name', 'like', "%{$params['supplier_name']}%");
          });
        }
      }
    }

    $model = $model->whereHas('Approval', function($q) use($params){
      $q->where('application_type', '=', '4');
      $q->whereNotNull('decided_date');

      if (isset($params['subject'])) {
        $q->where('subject', 'like', "%{$params['subject']}%");
      }
      if (isset($params['dept_id'])) {
        $q->where('dept_id', '=', $params['dept_id']);
      }
      if (isset($params['voter_id'])) {
        $q->where('voter_id', '=', $params['voter_id']);
      }
      if (isset($params['group_company'])) {
        $q->where('group_company_id', $params['group_company']);
      }
      if (isset($params['year'])) {
        $q->where('year', $params['year']);
      }
      if (isset($params['approval_code'])) {
        $q->where('approval_code', 'like',"%{$params['approval_code']}%");
      }

      // 受注先名
      if (isset($params['company_name'])) {
      	$q->where(function($q) use($params){
          $q->whereHas('ApprovalClient', function($q) use($params){
              $q->where('client_name', 'like', "%{$params['company_name']}%");
          });
          $q->orWhereHas('ProjectDetail', function($q) use($params){
            $q->whereHas('Project', function($q) use($params){
              $q->whereHas('Company', function($q) use($params){
                $q->where('name', 'like', "%{$params['company_name']}%")
                  ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
              });
            });
          });
        });
      }
      // エンドユーザー
      if (isset($params['customer_name'])) {
        $q->whereHas('ApprovalClient', function($q) use($params){
          $q->where('customer_name', 'like', "%{$params['customer_name']}%");
        });
      }
      // ドメイン
      if (isset($params['domain'])) {
        $q->whereHas('ApprovalClient', function($q) use($params){
          $q->where('domain', 'like', "%{$params['domain']}%");
        });
      }
      // 更新状況
      if (isset($params['update_status'])) {
        if ($params['update_status']==0) {
          $q->whereHas('ApprovalServerInfo', function($q){
            $q->whereNull('next_approval_id');
          });
        } else if ($params['update_status']==1) {
          $q->whereHas('ApprovalServerInfo', function($q){
            $q->whereNotNull('next_approval_id');
          });

        } else if ($params['update_status']==2) {
          $q->whereHas('ApprovalServerInfo', function($q){
            $q->where('stop_update','=','1');
          });

        }
      }
      // 次回責任者
      if (isset($params['next_representative_id'])) {
        $q->whereHas('ApprovalServerInfo', function($q) use($params){
          $q->where('next_representative_id', '=', $params['next_representative_id']);
        });
      }
      // 次回部門
      if (isset($params['next_dept_id'])) {
        $q->whereHas('ApprovalServerInfo', function($q) use($params){
          $q->where('next_dept_id', '=', $params['next_dept_id']);
        });
      }
      // 次回更新者
      if (isset($params['next_voter_id'])) {
        $q->whereHas('ApprovalServerInfo', function($q) use($params){
          $q->where('next_voter_id', '=', $params['next_voter_id']);
        });
      }
    });
    $model = $model->with(['approval']);
    $details = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $details;
  }

    /**
   * レンタルサーバー更新お知らせメール送信対象取得
   *
   * @param int $numberOfDays 更新前日数
   */
  public function searchApprovalServerUpdate($numberOfDays) {

    $now = $targetDate = Carbon::now();
    $targetDate = new Carbon($now->addDays($numberOfDays));
    $targetDate = $targetDate->format('Y-m-d');

    $model = Approval::query()->select('approvals.*')->orderby('year','asc')->orderby('approval_number','asc');

    $minApprovalSuppliers = DB::table('approval_suppliers')
      ->select(DB::raw('MIN(approval_suppliers.approval_id) As approval_id,
                        MIN(approval_suppliers.term_end_date) As min_date'))
      ->whereNull('approval_suppliers.deleted_at')
      ->groupBy('approval_suppliers.approval_id');

    $model = $model->joinSub($minApprovalSuppliers,'minApprovalSupplier', function($q) {
      $q->on('approvals.id', '=', 'minApprovalSupplier.approval_id');
    });  
    $model = $model->where('min_date','=', $targetDate);
    $model = $model->wherehas('ApprovalServerInfo', function($q) {
      $q->whereNull('next_approval_id');
        // ->where('stop_update','=',0);
    });

    $model = $model->whereNotNull('decided_date');

    if (in_array($numberOfDays,[0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,30,60])) {
      $model = $model->wherehas('ApprovalServerInfo', function($q) use($numberOfDays){
        if ($numberOfDays==30) {
          $q->where('prev_1M','=',1);
        } else if ($numberOfDays==60) {
          $q->where('prev_2M','=',1);
        } else if ($numberOfDays>=0&&$numberOfDays<=14) {
          $q->where('prev_2W','=',1);
        }
      });
    }
    $approvals = $model->get();
    return $approvals;
  }

  /**
   * 稟議書（一般）Excel出力
   *
   * @param string $id
   */
  public function export($id) {
    // 稟議書取得
    $approval = $this->getApprovalDetail($id);

    // 稟議書のテンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/approvalgeneral.xlsx'));
    $sheet = $spreadsheet->getSheetByName("稟議書（一般）");
    $baseSheet = clone $sheet;

    if ($approval->tax_type==0) {
      $totalPrice = $approval->total_price_without_tax;
      $taxLabel = '（税抜）';
      $priceLabel = '金額（税抜）';
    } else {
      $totalPrice = $approval->total_price_with_tax;
      $taxLabel = '（税込）';
      $priceLabel = '金額（税込）';
    }
    $title = $approval->application_registry===1 ? '稟議書' : '稟議書（修正）';
    $sheet->setCellValue('Q1',$title); // 稟議書タイトル
    // $sheet->setCellValue('BA1',substr($approval->year,2,2).'-'); // 西暦年度
    $sheet->setCellValue('BA1',$approval->approval_code); // 稟議番号
    $sheet->setCellValue('BA2',$approval->drafting_date); // 起案日
    if ($approval->application_registry===2) {
      if (isset($approval->child_approval_id)) {
        $childNumber = $approval->approvalChild->approval_code;
      } else {
        $childNumber = '';
      }
      $sheet->setCellValue('BA3',$approval->modification_date); // 修正日
      $sheet->setCellValue('AU6','修正元稟議番号：'.$childNumber); // 修正元稟議NO
    }
    $sheet->setCellValue('G1',$approval->groupCompany->name); // 会社名
    $sheet->setCellValue('K5',$approval->dept->name); // 部署名
    $sheet->setCellValue('S5',$approval->voter->name); // 起案者
    $sheet->setCellValue('AZ5',config('common.application_class')[$approval->application_class]);
    $sheet->setCellValue('AZ6',$approval->application_class_others); // その他内容
    $sheet->setCellValue('K8',$approval->subject); // 件名
    $sheet->setCellValue('K9',$totalPrice); // 予算
    $sheet->setCellValue('K11',$approval->projectDetail->project->company->name); // 顧客名
    $sheet->setCellValue('K12',isset($approval->project_detail_id) ? $approval->projectDetail->full_id : ''); // プロジェクトID
    $sheet->setCellValue('U12',$approval->projectDetail->subject); // プロジェクト件名
    $sheet->setCellValue('AH9',$taxLabel); // 予算税表示
    $sheet->setCellValue('AL14',$priceLabel); // 金額税表示
    
    // 内訳（購入先）
    $startRow = $row = 15;
    foreach($approval->approval_suppliers_with_index as $supplier) {
      $price = $supplier->tax_type==0 ? $supplier->price_without_tax : $supplier->price_with_tax;
      $sheet->setCellValue('K'.$row, $supplier->item_name); // 品名
      if ($supplier->company_id == config('common.sundry_company_id')) {
        $company_name = config('common.sundry_prefix').$supplier->supplier_name;
      } else {
        $company_name = $supplier->supplier_name;
      }
      $sheet->setCellValue('U'.$row, $company_name); // 購入先名
      $sheet->setCellValue('AL'.$row, $price);  //金額
      $sheet->setCellValue('AT'.$row, config('common.payment_method')[$supplier->payment_method]);  // 支払方法
      $sheet->setCellValue('BB'.$row, $supplier->payment_date);  //支払予定日
      $row ++;
    }
    
    $sheet->setCellValue('K115',$approval->draft_reason); // 起案理由
    if ($approval->application_class < 20) {
      $sheet->setCellValue('K122',$approval->purchases_price); // 仕入
      $sheet->setCellValue('W122',$approval->sales_price); // 売上
      $grossProfit = $approval->sales_price - $approval->purchases_price; // 粗利
      if ($approval->sales_price!=0) {
        $profitMargin = $grossProfit / $approval->sales_price;
      } else {
        $profitMargin = 0.00;
      }
      $sheet->setCellValue('AI122',$grossProfit); // 粗利
      $sheet->setCellValue('AU122',$profitMargin); // 粗利率
    } else {
      $sheet->getRowDimension('121')->setVisible(false); // 非表示
      $sheet->getRowDimension('122')->setVisible(false); // 非表示
      $sheet->setCellValue('A123',$sheet->getCell('A121')->getValue()); // 備考  
      
    }
    $sheet->setCellValue('K123',$approval->results_forecast); // 成果予測
    $sheet->setCellValue('K129',$approval->attachment);  // 添付資料

    for($i=$row;$i<=113;$i++) {
      $sheet->getRowDimension($i)->setVisible(false); // 非表示

    }

    // アップロードファイル
    $totalCount = count($approval->attachments);
    $lineCount = ceil($totalCount / 2);
    $fileColumnArray = [11,37];
    $startRow = $currentRow = 132;
    $outputCount = 0;
    $switch = true;

    $currentColumn = $fileColumnArray[0];
  
    foreach($approval->attachments as $attachment) {
      $outputCount++;
      if ($switch && $outputCount > $lineCount) {
        $currentRow = $startRow;
        $currentColumn = $fileColumnArray[1];
        $switch = false;
      }
      $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow,$attachment->file_name);
      $currentRow++;
    }
    if ($lineCount < 5) {
      for($i=$startRow+$lineCount;$i<=$startRow+5-1;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }
    
    // ダウンロードファイル名
    $fileName = sprintf(config('common.file.approval_general.name'),$approval->approval_code);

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
   * 稟議書（外注）Excel出力
   *
   * @param string $id
   * @param collection $payments
   * @param collection $deposits
   */
  public function exportOutsource($id,$payments,$deposits) {
    // 稟議書取得
    $approval = $this->getApprovalDetail($id);

    // 稟議書のテンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/approvaloutsource.xlsx'));
    $sheet = $spreadsheet->getSheetByName("稟議書（外注）");
    $baseSheet = clone $sheet;

    $title = $approval->application_registry===1 ? '稟議書' : '稟議書（修正）';
    $sheet->setCellValue('Q1',$title); // 稟議書タイトル
    // $sheet->setCellValue('BA1',substr($approval->year,2,2).'-'); // 西暦年度
    $sheet->setCellValue('BA1',$approval->approval_code); // 稟議番号
    $sheet->setCellValue('BA2',$approval->drafting_date); // 起案日
    if ($approval->application_registry===2) {
      if (isset($approval->child_approval_id)) {
        $childNumber = $approval->approvalChild->approval_code;
      } else {
        $childNumber = '';
      }
      $sheet->setCellValue('BA3',$approval->modification_date); // 修正日
      $sheet->setCellValue('AU6','修正元稟議番号：'.$childNumber); // 修正元稟議NO
    }
    $sheet->setCellValue('G1',$approval->groupCompany->name); // 会社名
    $sheet->setCellValue('K5',$approval->dept->name); // 部署名
    $sheet->setCellValue('S5',$approval->voter->name); // 起案者
    $sheet->setCellValue('AZ5',config('common.application_class')[$approval->application_class]);
    $sheet->setCellValue('K8',$approval->subject); // 件名
    $sheet->setCellValue('K10',$approval->draft_reason); // 起案理由
    $sheet->setCellValue('K14',isset($approval->project_detail_id) ? $approval->projectDetail->full_id : ''); // プロジェクトID
    $sheet->setCellValue('T14',$approval->projectDetail->subject); // プロジェクト件名
    $sheet->setCellValue('P16',$approval->approvalSupplier->supplier_name); // 発注先名
    $sheet->setCellValue('K16',$approval->approvalSupplier->company_id); // 発注先コード
    if ($approval->approvalSupplier->registry_type == 1) {
      $sheet->setCellValue('AU16','■新規　□既存');
    } else {
      $sheet->setCellValue('AU16','□新規　■既存');
    }
    $sheet->setCellValue('K17',$approval->approvalSupplier->pic); // 発注先担当者
    $sheet->setCellValue('K18',$approval->approvalSupplier->price_without_tax); // 発注金額
    $sheet->setCellValue('BA18',config('common.contract_class')[$approval->approvalSupplier->contract_class]); // 契約区分

    $startDate = new Carbon($approval->approvalSupplier->start_date);
    $endDate = new Carbon($approval->approvalSupplier->end_date);

    $sheet->setCellValue('K20',$startDate->format('Y年n月j日')); // 作業開始
    $sheet->setCellValue('W20',$endDate->format('Y年n月j日')); // 作業終了

    $sheet->setCellValue('P36',$approval->approvalClient->client_name); // 受注先名
    $sheet->setCellValue('K36',$approval->approvalClient->client_id); // 発注先コード
    if ($approval->approvalClient->registry_type == 1) {
      $sheet->setCellValue('AU36','■新規　□既存');
    } else {
      $sheet->setCellValue('AU36','□新規　■既存');
    }
    $sheet->setCellValue('K37',$approval->approvalClient->pic); // 受注先担当者
    $sheet->setCellValue('K38',$approval->approvalClient->relevant_amount); // 外注依頼箇所の受注額
    $sheet->setCellValue('AO38',$approval->approvalClient->total_amount); // 外注依頼箇所の受注額
    $startDate = new Carbon($approval->approvalClient->start_date);
    $endDate = new Carbon($approval->approvalClient->end_date);
    $sheet->setCellValue('K40',$startDate->format('Y年n月j日')); // 作業開始
    $sheet->setCellValue('W40',$endDate->format('Y年n月j日')); // 作業終了

    $sheet->setCellValue('K56',$approval->purchases_price); // 仕入
    $sheet->setCellValue('X56',$approval->sales_price); // 売上
    $grossProfit = $approval->sales_price - $approval->purchases_price; // 粗利
    if ($approval->sales_price!=0) {
      $profitMargin = $grossProfit / $approval->sales_price;
    } else {
      $profitMargin = 0.00;

    }
    $sheet->setCellValue('AK56',$grossProfit); // 粗利
    $sheet->setCellValue('AX56',$profitMargin); // 粗利率
    $sheet->setCellValue('K58',$approval->results_forecast); // 補足説明
    $sheet->setCellValue('K63',$approval->attachment);  // 添付資料
    // 支払予定
    $totalCount = count($payments);
    $lineCount = ceil($totalCount / 2);
    $numberColumnArray = [11,37]; //回数列
    $dateColumnArray = [16,42];   //支払予定日列
    $amountColumnArray = [26,52]; //支払金額列
    $startRow = $currentRow = 22; //開始行
    $outputCount = 0;             //出力件数
    $switch = true;               //左右切替スイッチ

    $currentNumberColumn = $numberColumnArray[0];
    $currentDateColumn = $dateColumnArray[0];
    $currentAmountColumn = $amountColumnArray[0];
  
    foreach($payments as $payment) {
      $outputCount++;
      if ($switch && $outputCount > $lineCount) {
        $currentRow = $startRow;
        $currentNumberColumn = $numberColumnArray[1];
        $currentDateColumn = $dateColumnArray[1];
        $currentAmountColumn = $amountColumnArray[1];
        $switch = false;
      }
      $paymentDate = new Carbon($payment->payment_date);
      $sheet->setCellValueByColumnAndRow($currentNumberColumn,$currentRow,$outputCount);
      $sheet->setCellValueByColumnAndRow($currentDateColumn,$currentRow,$paymentDate->format('Y年n月j日'));
      $sheet->setCellValueByColumnAndRow($currentAmountColumn,$currentRow,$payment->payment_amount);
      $currentRow++;
    }
    if ($lineCount < 12) {
      for($i=$startRow+$lineCount;$i<=$startRow+12-1;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }

    // 入金予定
    $totalCount = count($deposits);
    $lineCount = ceil($totalCount / 2);
    $numberColumnArray = [11,37];
    $dateColumnArray = [16,42];
    $amountColumnArray = [26,52];
    $startRow = $currentRow = 42;
    $outputCount = 0;
    $switch = true;

    $currentNumberColumn = $numberColumnArray[0];
    $currentDateColumn = $dateColumnArray[0];
    $currentAmountColumn = $amountColumnArray[0];
  
    foreach($deposits as $deposit) {
      $outputCount++;
      if ($switch && $outputCount > $lineCount) {
        $currentRow = $startRow;
        $currentNumberColumn = $numberColumnArray[1];
        $currentDateColumn = $dateColumnArray[1];
        $currentAmountColumn = $amountColumnArray[1];
        $switch = false;
      }
      $depositDate = new Carbon($deposit->planned_deposit_date);
      $sheet->setCellValueByColumnAndRow($currentNumberColumn,$currentRow,$outputCount);
      $sheet->setCellValueByColumnAndRow($currentDateColumn,$currentRow,$depositDate->format('Y年n月j日'));
      $sheet->setCellValueByColumnAndRow($currentAmountColumn,$currentRow,$deposit->deposit_amount);
      $currentRow++;
    }
    if ($lineCount < 12) {
      for($i=$startRow+$lineCount;$i<=$startRow+12-1;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }

    // アップロードファイル
    $totalCount = count($approval->attachments);
    $lineCount = ceil($totalCount / 2);
    $fileColumnArray = [11,37];
    $startRow = $currentRow = 66;
    $outputCount = 0;
    $switch = true;

    $currentColumn = $fileColumnArray[0];
  
    foreach($approval->attachments as $attachment) {
      $outputCount++;
      if ($switch && $outputCount > $lineCount) {
        $currentRow = $startRow;
        $currentColumn = $fileColumnArray[1];
        $switch = false;
      }
      $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow,$attachment->file_name);
      $currentRow++;
    }
    if ($lineCount < 5) {
      for($i=$startRow+$lineCount;$i<=$startRow+5-1;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }

    // ダウンロードファイル名
    $fileName = sprintf(config('common.file.approval_outsource.name'),$approval->approval_code);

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
   * 注文書（外注）Excel出力
   *
   * @param string $id
   * @param collection $payments
   */
  public function exportOrderOfOutsource($id, $formno, $payments) {
    // 稟議書取得
    $approval = $this->getApprovalDetail($id);

    // 稟議書のテンプレート取得
    if ($formno==0) {
      $spreadsheet = IOFactory::load(resource_path('templates/excel/orderofoutsource.xlsx'));
    } else {
      $spreadsheet = IOFactory::load(resource_path('templates/excel/orderofoutsource1.xlsx'));
    }
      $sheet = $spreadsheet->getSheetByName("注文書");
    $baseSheet = clone $sheet;

    $today = new Carbon();
    $sheet->setCellValue('AW1',$today->format('Y年n月j日')); // 現在の日付
    if (false !== strpos($approval->approvalSupplier->supplier_name,$approval->approvalSupplier->pic)) {
      $sheet->setCellValue('A5',$approval->approvalSupplier->supplier_name.'　様'); // 発注先名

    } else {
      $sheet->setCellValue('A5',$approval->approvalSupplier->supplier_name.'　'.$approval->approvalSupplier->pic.'　様'); // 発注先名
    }

    $groupCompany = $approval->groupCompany;
    $sheet->setCellValue('AJ4', '〒'.$groupCompany->postal_code);
    $sheet->setCellValue('AJ5', $groupCompany->address1.' '.$groupCompany->address2);
    $sheet->setCellValue('AJ6', $groupCompany->full_name);

    $imagePath = resource_path('templates/img/'.$groupCompany->seal_image);
    (new Drawing())
      ->setPath($imagePath)
      ->setWorksheet($sheet)
      ->setResizeProportional(false)
      ->setWidth(115)
      ->setHeight(115)
      ->setCoordinates('AV6');

    $sheet->setCellValue('L11',$approval->projectDetail->full_id); // プロジェクトID
    $sheet->setCellValue('L12',$approval->approvalClient->client_name.' / '.$approval->projectDetail->subject); // プロジェクト件名
 
    $startDate = new Carbon($approval->approvalSupplier->start_date);
    $endDate = new Carbon($approval->approvalSupplier->end_date);

    $sheet->setCellValue('L13',$startDate->format('Y年n月j日').'　～　'.$endDate->format('Y年n月j日')); // 作業開始
    $sheet->setCellValue('L15', $groupCompany->full_name);
    $sheet->setCellValue('L16',$approval->approvalSupplier->price_without_tax); // 発注金額
    $sheet->setCellValue('L17',$approval->subject); // 件名
    $sheet->setCellValue('L19',$endDate->format('Y年n月j日')); // 検収予定日
    $sheet->setCellValue('L28',$approval->approvalSupplier->deliverables); // 納品物


    // 支払予定
    $paymentStartRow = 19;
    $outputRows = 0;
    foreach($payments as $payment) {
      $outputRows++;
      $paymentDate = new Carbon($payment->payment_date);
      $sheet->setCellValueByColumnAndRow(12,$paymentStartRow+$outputRows,$paymentDate->format('Y年n月j日')); // 支払予定日（１）
      $sheet->setCellValueByColumnAndRow(45,$paymentStartRow+$outputRows,$payment->payment_amount);
      if ($outputRows>=6) break;
    }

    if ($outputRows < 6) {
      for($i=$paymentStartRow+$outputRows+1;$i<=25;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }

    // ダウンロードファイル名
    $fileName = sprintf(config('common.file.order_of_outsource.name'),$approval->projectDetail->full_id);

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
   * 稟議書（レンタルサーバー関連）Excel出力
   *
   * @param string $id
   * @param collection $suppliers
   */
  public function exportServer($id,$suppliers) {
    // 稟議書取得
    $approval = $this->getApprovalDetail($id);

    // 稟議書のテンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/approvalserver.xlsx'));
    $sheet = $spreadsheet->getSheetByName("稟議書（レンタルサーバー関連）");
    $baseSheet = clone $sheet;

    $title = $approval->application_registry===1 ? '稟議書（新規）' : '稟議書（修正）';
    $contractRegistry = ($approval->contract_registry == 1) ? '■新規　□更新' : '□新規　■更新';
    $registryType = ($approval->approvalClient->registry_type == 1) ? '■新規　□既存' : '□新規　■既存';
    $domainConfirmed = ($approval->approvalClient->domain_confirmed == 1) ? '■確定　□暫定' : '□確定　■暫定';

    $sheet->setCellValue('Q1',$title); // 稟議書タイトル
    // $sheet->setCellValue('BA1',substr($approval->year,2,2).'-'); // 西暦年度
    $sheet->setCellValue('BA1',$approval->approval_code); // 稟議番号

    $sheet->setCellValue('BA2',$approval->drafting_date); // 起案日
    if ($approval->application_registry===2) {
      if (isset($approval->child_approval_id)) {
        $childNumber = $approval->approvalChild->approval_code;
      } else {
        $childNumber = '';
      }
      $sheet->setCellValue('BA3',$approval->modification_date); // 修正日
      $sheet->setCellValue('AU6','修正元稟議番号：'.$childNumber); // 修正元稟議NO
    }
    $sheet->setCellValue('AZ5',config('common.application_class')[$approval->application_class]); // 申請区分
    $sheet->setCellValue('G1',$approval->groupCompany->name); // 会社名
    $sheet->setCellValue('K5',$approval->dept->name); // 部署名
    $sheet->setCellValue('S5',$approval->voter->name); // 起案者

    $sheet->setCellValue('K9',$approval->subject); // 件名
    $sheet->setCellValue('K8',isset($approval->project_detail_id) ? $approval->projectDetail->full_id : ''); // プロジェクトID
    $sheet->setCellValue('S8',$approval->projectDetail->subject); // プロジェクト件名
    $sheet->setCellValue('AV9',$contractRegistry);
    if ($approval->application_class==10) {
      $sheet->setCellValue('K12',$approval->projectDetail->project->company->id); // 受注先コード
      $sheet->setCellValue('P12',$approval->projectDetail->project->company->name); // 受注先名
      $sheet->setCellValue('AV12',$registryType);
      $sheet->setCellValue('K13',$approval->approvalClient->pic); // 受注先担当者
      $sheet->setCellValue('K14',$approval->approvalClient->customer_name); // エンドユーザー名
  
    } else {
      $sheet->setCellValue('K12',''); // 受注先コード
      $sheet->setCellValue('P12',''); // 受注先名
      $sheet->setCellValue('AV12','');
      $sheet->setCellValue('K13',''); // 受注先担当者
      $sheet->setCellValue('K14',''); // エンドユーザー名
    }
    $sheet->setCellValue('K15',$approval->approvalClient->domain); // ドメイン
    $sheet->setCellValue('AV15',$domainConfirmed);
    $sheet->setCellValue('K67',$approval->purchases_price); // 仕入
    $sheet->setCellValue('W67',$approval->sales_price); // 売上

    $grossProfit = $approval->sales_price - $approval->purchases_price; // 粗利
    if ($approval->sales_price!=0) {
      $profitMargin = $grossProfit / $approval->sales_price;
    } else {
      $profitMargin = 0.00;
    }

    $sheet->setCellValue('AI67',$grossProfit); // 粗利
    $sheet->setCellValue('AU67',$profitMargin); // 粗利率
    $sheet->setCellValue('K69',$approval->results_forecast); // 補足説明
    $sheet->setCellValue('K75',$approval->attachment);  // 添付資料

    // サービス
    $startRow = 17;
    $endRow = 64;
    $itemRow = 6;
    $loopCount = 0;
    $loopMax = 8;

    $startRow = $currentRow = 17; //開始行
    $outputCount = 0;             //出力件数
    $currentItemRowCount = 0;
  
    foreach($suppliers as $supplier) {
      $loopCount++; 
      $currentRow = $startRow + $itemRow*($loopCount-1);
      $serviceConfirmed = ($supplier->service_confirmed == 1) ? '■確定　□暫定' : '□確定　■暫定';

      $sheet->setCellValueByColumnAndRow(11,$currentRow,$serviceConfirmed);
      $serviceClass = config('common.service_class')[$supplier->service_class];
      if ($supplier->service_class===9) {
        $serviceClass = $serviceClass.'（'.$supplier->service_class_others.'）';
      }
      $sheet->setCellValueByColumnAndRow(33,$currentRow,$serviceClass);
      $sheet->setCellValueByColumnAndRow(54,$currentRow,config('common.payment_method_simple')[$supplier->payment_method]);
      
      $currentRow++;

      $sheet->setCellValueByColumnAndRow(18,$currentRow,$supplier->company_id);
      $sheet->setCellValueByColumnAndRow(23,$currentRow,$supplier->supplier_name);

      $currentRow = $currentRow + 3;

      $sheet->setCellValueByColumnAndRow(11,$currentRow,$supplier->price_without_tax);

      if (isset($supplier->payment_date)) {
        $paymentDate = new Carbon($supplier->payment_date);
        $sheet->setCellValueByColumnAndRow(19,$currentRow,$paymentDate->format('Y年n月j日'));
      } else {
        $sheet->setCellValueByColumnAndRow(19,$currentRow,'');
      }
      
      if (isset($supplier->sales_amount)) {
        $sheet->setCellValueByColumnAndRow(27,$currentRow,$supplier->sales_amount);
      } else {
        $sheet->setCellValueByColumnAndRow(27,$currentRow,'-');
      }

      if (isset($supplier->planned_deposit_date)) {
        $plannedDepositDate = new Carbon($supplier->planned_deposit_date);
        $sheet->setCellValueByColumnAndRow(35,$currentRow,$plannedDepositDate->format('Y年n月j日'));
      } else {
        $sheet->setCellValueByColumnAndRow(35,$currentRow,'-');
      }

      if (isset($supplier->term_start_date)) {
        $termStartDate = new Carbon($supplier->term_start_date);
        $sheet->setCellValueByColumnAndRow(43,$currentRow,$termStartDate->format('Y年n月j日'));
      } else {
        $sheet->setCellValueByColumnAndRow(43,'');
      }
      if (isset($supplier->term_end_date)) {
        $termEndDate = new Carbon($supplier->term_end_date);
        $sheet->setCellValueByColumnAndRow(53,$currentRow,$termEndDate->format('Y年n月j日'));
      } else{
        $sheet->setCellValueByColumnAndRow(53,'');
      }
      $currentRow++;
    }

    if ($loopCount < $loopMax) {
      for($i=$currentRow+1;$i<=$endRow;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }

    // アップロードファイル
    $totalCount = count($approval->attachments);
    $lineCount = ceil($totalCount / 2);
    $fileColumnArray = [11,37];
    $startRow = $currentRow = 78;
    $outputCount = 0;
    $switch = true;

    $currentColumn = $fileColumnArray[0];
  
    foreach($approval->attachments as $attachment) {
      $outputCount++;
      if ($switch && $outputCount > $lineCount) {
        $currentRow = $startRow;
        $currentColumn = $fileColumnArray[1];
        $switch = false;
      }
      $sheet->setCellValueByColumnAndRow($currentColumn,$currentRow,$attachment->file_name);
      $currentRow++;
    }
    if ($lineCount < 5) {
      for($i=$startRow+$lineCount;$i<=$startRow+5-1;$i++) {
        $sheet->getRowDimension($i)->setVisible(false); // 非表示
      }
    }

    // ダウンロードファイル名
    $fileName = sprintf(config('common.file.approval_server.name'),$approval->approval_code);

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
   * 稟議書（新規取引口座開設）Excel出力
   *
   * @param string $id
   */
  public function exportCompany($id) {
    // 稟議書取得
    $approval = $this->getApprovalDetail($id);

    // 稟議書のテンプレート取得
    $spreadsheet = IOFactory::load(resource_path('templates/excel/approvalcompany.xlsx'));
    $sheet = $spreadsheet->getSheetByName("稟議書（新規取引口座開設）");
    $baseSheet = clone $sheet;

    $title = $approval->application_registry===1 ? '稟議書' : '稟議書（修正）';
    $sheet->setCellValue('S1',$title); // 稟議書タイトル
    // $sheet->setCellValue('BC1',substr($approval->year,2,2).'-'); // 西暦年度
    $sheet->setCellValue('BC1',$approval->approval_code); // 稟議番号

    $sheet->setCellValue('BC2',$approval->drafting_date); // 起案日
    if ($approval->application_registry===2) {
      if (isset($approval->child_approval_id)) {
        $childNumber = $approval->approvalChild->approval_code;
      } else {
        $childNumber = '';
      }
      $sheet->setCellValue('BC3',$approval->modification_date); // 修正日
      $sheet->setCellValue('AW5','修正元稟議番号：'.$childNumber); // 修正元稟議NO
    }
    $sheet->setCellValue('I1',$approval->groupCompany->name); // 会社名
    $sheet->setCellValue('K5',$approval->dept->name); // 部署名
    $sheet->setCellValue('S5',$approval->voter->name); // 起案者

    $clientFlag = $approval->approvalCompany->client_flag == 1 ? '■' : '□';
    $supplierFlag = $approval->approvalCompany->supplier_flag == 1 ? '■' : '□';
    $soloProprietorship = $approval->approvalCompany->solo_proprietorship == 1 ? '■' : '□';
    
    $qualifiedInvoice = (isset($approval->approvalCompany->qualified_invoice)) 
                    ? config('common.qualified_invoice')[$approval->approvalCompany->qualified_invoice]
                    : '';

    $registrationTitle = isset($approval->approvalCompany->registration_number) ? '登録番号' :  '適格請求書発行事業者';

    $registrationNumber = isset($approval->approvalCompany->registration_number) ? 'T'.$approval->approvalCompany->registration_number : $qualifiedInvoice;
    
    $sheet->setCellValue('AT6',$supplierFlag); // 発注フラグ
    $sheet->setCellValue('BC6',$clientFlag); // 受注フラグ
    $sheet->setCellValue('AT7',$soloProprietorship); // 個人事業主

    $sheet->setCellValue('L8',$approval->approvalCompany->company_kana); // 会社名カナ
    $sheet->setCellValue('L9',$approval->approvalCompany->company_name); // 会社名
    $sheet->setCellValue('BB8',$approval->approvalCompany->corporate_number); // 法人番号


    $sheet->setCellValue('AR9',$registrationTitle); // 可変見出し
    $sheet->setCellValue('BB9',$registrationNumber); // 登録番号

    $zipCode = substr($approval->approvalCompany->trading_office_zip_code,0,3).'-'.substr($approval->approvalCompany->trading_office_zip_code,3,4);
    $sheet->setCellValue('N10',$zipCode);
    $fullAddress = config('pref')[$approval->approvalCompany->trading_office_prefecture].$approval->approvalCompany->trading_office_city.$approval->approvalCompany->trading_office_address;
    $sheet->setCellValue('L11',$fullAddress); // 住所
    $sheet->setCellValue('AR11',$approval->approvalCompany->trading_office_tel); // 電話番号
    $sheet->setCellValue('BB11',$approval->approvalCompany->trading_office_fax); // FAX番号

    if ($approval->approvalCompany->same_as==1) {
      $sheet->setCellValue('N12',''); // 本社所在地郵便番号
      $sheet->setCellValue('L13','　　　　　（取引事業所と同じ）'); // 取引事業所住所
      $sheet->setCellValue('AR13',''); // 電話番号
      $sheet->setCellValue('BB13',''); // FAX番号

    } else {
      $zipCode = substr($approval->approvalCompany->head_office_zip_code,0,3).'-'.substr($approval->approvalCompany->head_office_zip_code,3,4);
      $sheet->setCellValue('N12',$zipCode); // 郵便番号
      $fullAddress = config('pref')[$approval->approvalCompany->head_office_prefecture].$approval->approvalCompany->head_office_city.$approval->approvalCompany->head_office_address;
      $sheet->setCellValue('L13',$fullAddress); // 住所
      $sheet->setCellValue('AR13',$approval->approvalCompany->head_office_tel); // 電話番号
      $sheet->setCellValue('BB13',$approval->approvalCompany->head_office_fax); // FAX番号
    }
    $sheet->setCellValue('Q14',$approval->approvalCompany->company_url); // URL

    $sheet->setCellValue('T15',$approval->approvalCompany->representative_position); // 代表者役職
    $sheet->setCellValue('L16',$approval->approvalCompany->representative_name); // 代表者氏名
    $sheet->setCellValue('Q17',$approval->approvalCompany->representative_email); // 代表者メールアドレス
    $sheet->setCellValue('AZ15',$approval->approvalCompany->sales_dept.' '.$approval->approvalCompany->sales_position); // 代表者役職
    $sheet->setCellValue('AR16',$approval->approvalCompany->sales_pic); // 営業担当氏名
    $sheet->setCellValue('AW17',$approval->approvalCompany->sales_email); // 営業担当メールアドレス

    $year = isset($approval->approvalCompany->est_year) ? $approval->approvalCompany->est_year.'年' : ''; 
    $month = isset($approval->approvalCompany->est_month) ? $approval->approvalCompany->est_month.'月' : ''; 
    $day = isset($approval->approvalCompany->est_day) ? $approval->approvalCompany->est_day.'日' : ''; 

    $sheet->setCellValue('L18',$year.$month.$day); // 設立年月日
    $sheet->setCellValue('L19',$approval->approvalCompany->capital); // 資本金
    $sheet->setCellValue('L20',$approval->approvalCompany->industry); // 業種
    $sheet->setCellValue('L21',$approval->approvalCompany->number_of_employees); // 社員数
    $sheet->setCellValue('L22',$approval->approvalCompany->closing_month); // 決算月

    $sheet->setCellValue('AT18',$approval->approvalCompany->business_item1); // 営業品目１
    $sheet->setCellValue('AT19',$approval->approvalCompany->business_item2); // 営業品目２
    $sheet->setCellValue('AT20',$approval->approvalCompany->business_item3); // 営業品目３
    $sheet->setCellValue('AT21',$approval->approvalCompany->business_item4); // 営業品目４
    $sheet->setCellValue('AT22',$approval->approvalCompany->business_item5); // 営業品目５

    // 受注先情報
    $sheet->setCellValue('S24',$approval->approvalCompany->client_dept.' '.$approval->approvalCompany->client_position); // 受注担当者所属・役職
    $sheet->setCellValue('AI24',$approval->approvalCompany->client_pic); // 受注担当者名
    $sheet->setCellValue('AW24',$approval->approvalCompany->client_email); // 受注担当者メールアドレス

    if (isset($approval->approvalCompany->client_cut_off_day)) {
      if ($approval->approvalCompany->client_cut_off_day==31) {
        $cutOff = '月末締　';
      } else {
        $cutOff = $approval->approvalCompany->client_cut_off_day.'日締';
      }
      switch ($approval->approvalCompany->client_payment_term) {
        case 0 : $payMonth = '当月　'; break;
        case 1 : $payMonth = '翌月　'; break;
        case 2 : $payMonth = '翌々月　'; break;
        default : $payMonth = $approval->approvalCompany->client_payment_term.'ヶ月後　'; break;
      }
      if ($approval->approvalCompany->client_payment_day==31) {
        $payDay = '月末払';
      } else {
        $payDay = $approval->approvalCompany->client_payment_day.'日支払';
      }
      $sheet->setCellValue('L25',$cutOff.$payMonth.$payDay); // 受注支払条件
      $sheet->setCellValue('AR25',config('common.payment_type')[$approval->approvalCompany->client_payment_type]); // 支払種別
    } else {
      $sheet->setCellValue('L25',''); // 受注支払条件
      $sheet->setCellValue('AR25',''); // 支払種別
    }
    // 発注先情報

    $sheet->setCellValue('S27',$approval->approvalCompany->supplier_dept.' '.$approval->approvalCompany->supplier_position); // 受注担当者所属・役職
    $sheet->setCellValue('AI27',$approval->approvalCompany->supplier_pic); // 受注担当者名
    $sheet->setCellValue('AW27',$approval->approvalCompany->supplier_email); // 受注担当者メールアドレス

    $sheet->setCellValue('R28',$approval->approvalCompany->bank); // 振込先銀行名
    $sheet->setCellValue('R29',$approval->approvalCompany->branch); // 振込先支店名
    if (isset($approval->approvalCompany->account_type)) {
      $sheet->setCellValue('AR28',config('common.account_type')[$approval->approvalCompany->account_type]); // 口座区分
    } else {
      $sheet->setCellValue('AR28',''); // 口座区分
    }
    $sheet->setCellValue('AR29',$approval->approvalCompany->account_number); // 口座番号
    $sheet->setCellValue('R30',$approval->approvalCompany->account_holder); // 口座名義人
    if (isset($approval->approvalCompany->supplier_cut_off_day)) {    
      if ($approval->approvalCompany->supplier_cut_off_day==31) {
        $cutOff = '月末締　';
      } else {
        $cutOff = $approval->approvalCompany->supplier_cut_off_day.'日締';
      }
      switch ($approval->approvalCompany->supplier_payment_term) {
        case 0 : $payMonth = '当月　'; break;
        case 1 : $payMonth = '翌月　'; break;
        case 2 : $payMonth = '翌々月　'; break;
        default : $payMonth = $approval->approvalCompany->supplier_payment_term.'ヶ月後　'; break;
      }
      if ($approval->approvalCompany->supplier_payment_day==31) {
        $payDay = '月末払';
      } else {
        $payDay = $approval->approvalCompany->supplier_payment_day.'日支払';
      }
      $sheet->setCellValue('L31',$cutOff.$payMonth.$payDay); // 発注支払条件
    } else {
      $sheet->setCellValue('L31',''); // 発注支払条件

    }

    $sheet->setCellValue('C33',$approval->approvalCompany->purpose); // 目的・効果・リスク
    $sheet->setCellValue('C39',$approval->approvalCompany->expected_first_order); // 初回受注予定
    $sheet->setCellValue('C43',$approval->approvalCompany->special_notes); // 特記事項
    if (isset($approval->approvalCompany->credit_rank)) {
      $credit = config('common.credit_rank')[$approval->approvalCompany->credit_rank];
    } else {
      $credit = '';
    }
    if (isset($approval->approvalCompany->credit_sign)) {
      $credit = $credit.config('common.credit_sign')[$approval->approvalCompany->credit_sign];
    }
    $sheet->setCellValue('BD43',$credit); // 与信情報
    // ダウンロードファイル名
    $fileName = sprintf(config('common.file.approval_company.name'),$approval->approval_code);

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

  private function storeApproval(Approval $approval, $data ,$type=0) {

    $approval->group_company_id = $data['group_company_id'];
    $approval->voter_id = $data['voter_id'];
    $approval->dept_id = $data['dept_id'];
    $approval->drafting_date = $data['drafting_date'];
    $approval->application_type = $data['application_type'];
    $approval->application_class = isset($data['application_class']) ? $data['application_class'] : '00';
    $approval->application_class_others = isset($data['application_class_others']) ? $data['application_class_others'] : null;
    $approval->application_registry = isset($data['application_registry']) ? $data['application_registry'] : 1; // 未入力時、新規
    if (isset($data['application_registry'])&&$data['application_registry']==2) {
      $approval->modification_date = $data['modification_date'];
    }
    if ($approval->application_type==5) {
      $approval->contract_registry =  null;
      $approval->tax_type = 0; 
      $approval->project_detail_id = null;
      $approval->subject = '【新規取引口座開設】';
      $approval->draft_reason = null ;
      $approval->sales_price = null;
      $approval->purchases_price = null;
      $approval->note = null;
      $approval->results_forecast = null;
      $approval->attachment = isset($data['attachment']) ? $data['attachment'] : null;
      $approval->ordered =0;
    } else {
      $approval->contract_registry = isset($data['contract_registry']) ? $data['contract_registry'] : null;
      $approval->tax_type = $approval->application_type == 4 ? 0 : $data['tax_type']; 
      $approval->project_detail_id = isset($data['project_detail_id']) ? $data['project_detail_id'] : null;
      $approval->subject = $data['subject'];
      $approval->draft_reason = isset($data['draft_reason']) ? $data['draft_reason'] : null ;
      $approval->sales_price = isset($data['sales_price']) ? $data['sales_price'] : null;
      $approval->purchases_price = isset($data['purchases_price']) ? $data['purchases_price'] : null;
      $approval->note = isset($data['note']) ? $data['note'] : null;
      $approval->results_forecast = isset($data['results_forecast']) ? $data['results_forecast'] : null;
      $approval->attachment = isset($data['attachment']) ? $data['attachment'] : null;
      $approval->ordered = isset($data['ordered']) ? $data['ordered'] : 0;
    }
    $approval->process_status = $data['flow_status'];
    $approval->child_approval_id = isset($data['child_approval_id']) ? $data['child_approval_id'] : null;
    $approval->save();
    return $approval;
  }

  private function createMailAddress($users) {
    $addresses = [];
    foreach($users as $user) {
      $addresses[] = ['name' => $user->name, 'email' => $user->email];
    }
    return $addresses;
  }
  private function convertMailAddress($user) {
    $address = ['name' => $user->name, 'email' => $user->email];
    return $address;
  }

  // 回送メール（申請、承認）
  public function sendApprovalForwardMail(Approval $approval, User $user) {
    
    $nextUser = $this->getUser($approval->approvalState->next_user_id);
    if ($nextUser->id==$user->id) return;// 次が自分の場合、メール送信しない

    $to[] = $this->convertMailAddress($nextUser);
    
    $cc = config('common.system_mail_address');
    
    $voter = $this->getUser($approval->voter_id);
    if ($voter) {
      $ccVoter = $this->convertMailAddress($voter);
      array_push($cc, $ccVoter);
    }

    Mail::to($to)->cc($cc)->send(new ApprovalForward($approval, $user));
  }
  // 決裁メール
  public function sendApprovalDecidedMail(Approval $approval, User $user,$arraySharers) {
    $to = config('common.system_mail_address');
    $toApproval = config('common.approval_mail_address');
    $toMe = $this->convertMailAddress($user);
    $to = array_merge($to, $toApproval);
    array_push($to, $toMe);

    $voter = $this->getUser($approval->voter_id);
    if ($voter) {
      $toVoter = $this->convertMailAddress($voter);
      array_push($to, $toVoter);
    }

    $allSharers = $this->getAllSharers($arraySharers);
    $toSharers = $this->createMailAddress($allSharers);
    $to = array_merge($to, $toSharers);

    // 商品開発部の稟議書の場合、マネージャと担当部長に決裁メールを送信する
    if ($approval->dept_id===5) {
      $productManagers = $this->getProductManagers($approval->dept_id);
      $toManagers = $this->createMailAddress($productManagers);
      $to = array_merge($to, $toManagers);
    }

    Mail::to($to)->send(new ApprovalDecided($approval, $user));
  }
  // 決裁取消メール
  public function sendApprovalCancelDecidedMail(Approval $approval, User $user,$arraySharers) {
    $to = config('common.system_mail_address');
    $toApproval = config('common.approval_mail_address');
    $toMe = $this->convertMailAddress($user);
    $to = array_merge($to, $toApproval);
    array_push($to, $toMe);

    $voter = $this->getUser($approval->voter_id);
    if ($voter) {  
      $toVoter = $this->convertMailAddress($voter);
      array_push($to, $toVoter);
    }

    $allSharers = $this->getAllSharers($arraySharers);
    $toSharers = $this->createMailAddress($allSharers);
    $to = array_merge($to, $toSharers);

    // 商品開発部の稟議書の場合、マネージャに決裁メールを送信する
    if ($approval->dept_id===5) {
      $productManagers = $this->getProductManagers($approval->dept_id);
      $toManagers = $this->createMailAddress($productManagers);
      $to = array_merge($to, $toManagers);
    }

    Mail::to($to)->send(new ApprovalCancelDecided($approval, $user));
  }
  // 取戻メール
  public function sendApprovalRegainedMail(Approval $approval, User $user , $nextUserId) {

    $nextUser = $this->getUser($nextUserId);
    $to[] = $this->convertMailAddress($nextUser);

    $cc = config('common.system_mail_address');
    $ccUser = $this->convertMailAddress($user);
    array_push($cc, $ccUser);

    Mail::to($to)->cc($cc)->send(new ApprovalRegained($approval, $user));

  }
  // 却下メール
  public function sendApprovalRejectedMail(Approval $approval, User $user) {

    $voter = $this->getUser($approval->voter_id);
    if ($voter) {  
      $to[] = $this->convertMailAddress($voter);
    }

    $cc = config('common.system_mail_address');
    $ccUser = $this->convertMailAddress($user);
    array_push($cc, $ccUser);
    if ($voter) {  
      Mail::to($to)->cc($cc)->send(new ApprovalRejected($approval, $user));
    } else {
      Mail::cc($cc)->send(new ApprovalRejected($approval, $user));
    }
  }
  // 差戻メール
  public function sendApprovalRemandedMail(Approval $approval, User $user) {

    $voter = $this->getUser($approval->voter_id);
    if ($voter) {  
      $to[] = $this->convertMailAddress($voter);
    }
    $cc = config('common.system_mail_address');
    $ccUser = $this->convertMailAddress($user);
    array_push($cc, $ccUser);
    if ($voter) {  
      Mail::to($to)->cc($cc)->send(new ApprovalRemanded($approval, $user));
    } else {
      Mail::cc($cc)->send(new ApprovalRemanded($approval, $user));
    }
  }

  // 共有完了メール
  public function sendApprovalSharedMail(Approval $approval, User $user) {
    $to = config('common.system_mail_address');
    array_push($to, $user->email);
    $voter = $this->getUser($approval->voter_id);
    if ($voter) {  
      $toVoter = $this->convertMailAddress($voter);
      array_push($to, $toVoter);
    }

    Mail::to($to)->send(new ApprovalShared($approval, $user));
  }

  // コメントメール
  public function sendApprovalCommentedMail(Approval $approval, User $user) {
    $to = config('common.system_mail_address');
    array_push($to, $user->email);
    
    $voter = $this->getUser($approval->voter_id);
    if ($voter) {
      $toVoter = $this->convertMailAddress($voter);
      array_push($to, $toVoter);
    }

    Mail::to($to)->send(new ApprovalCommented($approval, $user));
  }


  //サーバー更新お知らせメール
  public function sendApprovalServerUpdateMail($numberOfDays=90) {

    $now = Carbon::now();
    $targetDate = $now->addDays($numberOfDays)->format('Y-m-d');

    $approvals = $this->searchApprovalServerUpdate($numberOfDays);
    
    $approvalServerUpdates = [];

    foreach($approvals as $approval) {
      $approvalServerUpdate = [];
      $toUsers = [];
      $cc = config('common.system_mail_address');

      // 次回更新　責任者
      $nextRepresentativeId = $approval->approvalServerInfo->next_representative_id;
      $nextRepresentative = $this->getUser($nextRepresentativeId);

      if ($nextRepresentative) {
        $toUsers[] = $this->convertMailAddress($nextRepresentative);
      }
      // 次回更新　起案者
      $nextVoterId = $approval->approvalServerInfo->next_voter_id;
      $nextVoter = $this->getUser($nextVoterId);

      if ($nextVoter) {
        $toNextVoter = $this->convertMailAddress($nextVoter);
        array_push($toUsers, $toNextVoter);
      }
      // 担当部長（部長）
      $generalManager = $this->getGeneralManager($approval->approvalServerInfo->next_dept_id);
      if ($generalManager) {
        $toGeneralManager = $this->convertMailAddress($generalManager);
        array_push($toUsers, $toGeneralManager);  
      }

      if (isset($toUsers)) {
        Mail::to($toUsers)->cc($cc)->send(new ApprovalServerUpdate($approval,$numberOfDays));
      } else {
        Mail::cc($cc)->send(new ApprovalServerUpdate($approval,$numberOfDays));
      }
    }
 }

  private function convertToSupplierData($data) {
    $supplierDataList = [];

    for($i=0; $i<count($data['supplier_number']); $i++) {
      // if (empty($data['item_name'][$i]) && empty($data['supplier_id'][$i]) && empty($data['supplier_name'][$i])
      // && empty($data['price'][$i]) && empty($data['tax_class'][$i]) && empty($data['tax'][$i]) && empty($data['payment_method'][$i])) {
      //     continue;
      // }
      $supplierData = [];
      $supplierData['detail_number'] = $i + 1;
      $supplierData['item_name'] = isset($data['item_name'][$i]) ? $data['item_name'][$i] : null;
      $supplierData['company_id'] =  isset($data['supplier_id'][$i]) ? $data['supplier_id'][$i] : config('common.sundry_company_id'); 
      $supplierData['supplier_name'] = isset($data['supplier_name'][$i]) ? $data['supplier_name'][$i] : null;
      $supplierData['pic'] = isset($data['pic'][$i]) ? $data['pic'][$i] : null;
      if ($data['tax_type']==0) {
        $supplierData['price_with_tax'] = $data['price'][$i] + $data['tax'][$i];
        $supplierData['price_without_tax'] = $data['price'][$i];
      } else {
        $supplierData['price_with_tax'] = $data['price'][$i];
        $supplierData['price_without_tax'] = $data['price'][$i] - $data['tax'][$i];
      }
      $supplierData['tax_type'] = isset($data['tax_type']) ? $data['tax_type'] : null; //
      $supplierData['tax_class'] = isset($data['tax_class'][$i]) ? $data['tax_class'][$i] : null;
      $supplierData['tax_rate'] = isset($data['tax_rate'][$i]) ? $data['tax_rate'][$i] : null;
      $supplierData['tax'] = isset($data['tax'][$i]) ? $data['tax'][$i] : null;
      $supplierData['payment_method'] = isset($data['payment_method'][$i]) ? $data['payment_method'][$i] : null;
      $supplierData['payment_date'] = isset($data['payment_date'][$i]) ? $data['payment_date'][$i] : null;
      $supplierData['start_date'] = isset($data['supplier_start_date']) ? $data['supplier_start_date'][$i]: null ;
      $supplierData['end_date'] = isset($data['supplier_end_date']) ? $data['supplier_end_date'][$i]: null ;
      $supplierData['contract_class'] = isset($data['contract_class']) ? $data['contract_class'][$i]: null;
      $supplierData['registry_type'] = null;

      $supplierDataList[$data['supplier_number'][$i]] = $supplierData;
    }
    return $supplierDataList;
  }

  private function convertToOutsourceSupplierData($data,$taxRate) {

    $taxCalcData = [];
    $taxCalcData['price'] = $data['order_amount'];
    $taxCalcData['taxType'] = 0; //税別
    $taxCalcData['taxRate'] = $taxRate*100;

    $tax = $this->calcTax($taxCalcData);

    $supplierData = [];
    $supplierData['detail_number'] = 1;
    $supplierData['item_name'] = '外注申請';
    $supplierData['company_id'] =  $data['supplier_id'];
    $supplierData['supplier_name'] = $data['supplier_name'];
    $supplierData['pic'] = $data['supplier_pic'];
    $supplierData['price_with_tax'] = $data['order_amount'] + $tax;
    $supplierData['price_without_tax'] = $data['order_amount'];
    $supplierData['tax_type'] = 0;
    $supplierData['tax_class'] = null;
    $supplierData['tax_rate'] = $taxRate*100;
    $supplierData['tax'] = $tax;
    $supplierData['payment_method'] = null;
    $supplierData['payment_date'] = null;

    $supplierData['start_date'] = $data['supplier_start_date'];
    $supplierData['end_date'] = $data['supplier_end_date'];
    $supplierData['contract_class'] = $data['contract_class'];
    $supplierData['registry_type'] = $data['supplier_registry_type'];
    $supplierData['deliverables'] = isset($data['deliverables']) ? $data['deliverables'] : null ;

    return $supplierData;
  }

  private function convertToPaymentData($data) {
    $paymentDataList = [];

    for($i=0; $i<count($data['payment_date']); $i++) {
      $paymentData = [];
      $paymentData['detail_number'] = $i + 1;
      $paymentData['payment_method'] = isset($data['payment_method'][$i]) ? $data['payment_method'][$i] : null;
      $paymentData['payment_date'] = isset($data['payment_date'][$i]) ? $data['payment_date'][$i] : null;
      $paymentData['payment_amount'] = isset($data['payment_amount'][$i]) ? $data['payment_amount'][$i] : null;
      $paymentDataList[$i] = $paymentData;
    }
    return $paymentDataList;
  }
  private function convertToOutsourceClientData($data) {
    $clientData = [];
    $clientData['detail_number'] = 1;
    $clientData['client_id'] =  $data['client_id'];
    $clientData['client_name'] = $data['client_name'];
    $clientData['pic'] = $data['client_pic'];
    $clientData['relevant_amount'] = $data['relevant_amount'];
    $clientData['total_amount'] = $data['total_amount'];
    $clientData['start_date'] = $data['client_start_date'];
    $clientData['end_date'] = $data['client_end_date'];
    $clientData['registry_type'] = $data['client_registry_type'];
    return $clientData;
  }
  private function convertToDepositData($data) {
    $depositDataList = [];

    for($i=0; $i<count($data['planned_deposit_date']); $i++) {
      $depositData = [];
      $depositData['detail_number'] = $i + 1;
      $depositData['planned_deposit_date'] = isset($data['planned_deposit_date'][$i]) ? $data['planned_deposit_date'][$i] : null;
      $depositData['deposit_amount'] = isset($data['deposit_amount'][$i]) ? $data['deposit_amount'][$i] : null;
      $depositDataList[$i] = $depositData;
    }
    return $depositDataList;
  }
  // 消費税計算
  private function calcTax($taxCalcData) {
    if ($taxCalcData['taxType']==0) {
			  $tax = round($taxCalcData['price']*($taxCalcData['taxRate']/100));
		} else {
        $withoutTax = round( $taxCalcData['price'] / (1 + $taxCalcData['taxRate']/100));
        $tax = $taxCalcData['price'] - $withoutTax;
    }
    return $tax;
  }
  private function convertToSuppliersOfServer($data) {

    $supplierDataList = [];

    for($i=0; $i<count($data['supplier_id']); $i++) {

      $date = new Carbon($data['term_start_date'][$i]);
      $taxRate = TaxService::getTaxRate($date);

      $taxCalcData = [];
      $taxCalcData['price'] = $data['payment_amount'][$i];
      // $taxCalcData['taxType'] = 0; //税別
      // $taxCalcData['taxRate'] = $taxRate*100;
  
      // $tax = $this->calcTax($taxCalcData);
  
      $supplierData = [];
      $supplierData['detail_number'] = $i + 1;
      $supplierData['item_name'] =  'レンタルサーバー関連'; 
      $supplierData['company_id'] =  $data['supplier_id'][$i]; 
      $supplierData['supplier_name'] = isset($data['supplier_name'][$i]) ? $data['supplier_name'][$i] : null;
      // $supplierData['price_with_tax'] = $data['payment_amount'][$i] + $tax;
      $supplierData['price_with_tax'] = $data['payment_amount_with_tax'][$i];
      $supplierData['price_without_tax'] = $data['payment_amount'][$i];
      // $supplierData['tax_type'] = 0;
      $supplierData['tax_class'] = null;
      // $supplierData['tax_rate'] = $taxRate*100;
      // $supplierData['tax'] = $tax;
      $supplierData['tax_type'] = $data['tax_type'][$i];
      $supplierData['tax_rate'] = $data['tax_rate'][$i];
      $supplierData['tax'] = $data['payment_amount_with_tax'][$i] - $data['payment_amount'][$i];

      $supplierData['payment_method'] = $data['payment_method'][$i];
      $supplierData['payment_date'] = $data['payment_date'][$i];
      $supplierData['service_confirmed'] = $data['service_confirmed'][$i];
      $supplierData['service_class'] = $data['service_class'][$i];
      $supplierData['service_class_others'] = isset($data['service_class_others'][$i]) ? $data['service_class_others'][$i] : null ;
      $supplierData['sales_amount'] = $data['sales_amount'][$i];
      $supplierData['planned_deposit_date'] = $data['planned_deposit_date'][$i];
      $supplierData['term_start_date'] = $data['term_start_date'][$i];
      $supplierData['term_end_date'] = $data['term_end_date'][$i];

      $supplierDataList[$i] = $supplierData;
    }
  
    return $supplierDataList;
  }
  private function convertToClientOfServer($data) {
    $clientData = [];
    $clientData['detail_number'] = 1;
    $clientData['client_id'] =  $data['client_id'];
    $clientData['client_name'] = isset($data['client_name']) ? $data['client_name'] : null ;
    $clientData['pic'] = isset($data['client_pic']) ? $data['client_pic'] : null ;
    $clientData['customer_name'] = isset($data['customer_name']) ? $data['customer_name'] : null ;
    $clientData['domain'] = isset($data['domain']) ? $data['domain'] : null ;
    $clientData['domain_confirmed'] = isset($data['domain_confirmed']) ? $data['domain_confirmed'] : null ;
    $clientData['registry_type'] = isset($data['client_registry_type']) ? $data['client_registry_type'] : null ;

    return $clientData;
  }

  private function storeApprovalSupplier(ApprovalSupplier $approvalSupplier, $data) {

    $approvalSupplier->detail_number = $data['detail_number'];
    $approvalSupplier->item_name = $data['item_name'];
    $approvalSupplier->company_id = $data['company_id'];
    $approvalSupplier->supplier_name = $data['supplier_name'];
    $approvalSupplier->pic = $data['pic'];
    $approvalSupplier->price_with_tax = $data['price_with_tax'];
    $approvalSupplier->price_without_tax = $data['price_without_tax'];
    $approvalSupplier->tax_type = $data['tax_type'];
    $approvalSupplier->tax_class = $data['tax_class'];
    $approvalSupplier->tax_rate = $data['tax_rate'];
    $approvalSupplier->tax = $data['tax'];
    $approvalSupplier->payment_method = $data['payment_method'];
    $approvalSupplier->payment_date = $data['payment_date'];
    $approvalSupplier->start_date = $data['start_date'];
    $approvalSupplier->end_date = $data['end_date'];
    $approvalSupplier->contract_class = $data['contract_class'];
    $approvalSupplier->registry_type = $data['registry_type'];
    if(isset($data['deliverables'])) $approvalSupplier->deliverables = $data['deliverables'];
    $approvalSupplier->save();
    return $approvalSupplier;
  }
  private function storeApprovalSupplierOfServer(ApprovalSupplier $approvalSupplier, $data) {

    $approvalSupplier->detail_number = $data['detail_number'];
    $approvalSupplier->item_name = $data['item_name'];
    $approvalSupplier->company_id = $data['company_id'];
    $approvalSupplier->supplier_name = $data['supplier_name'];
    $approvalSupplier->price_without_tax = $data['price_without_tax'];
    $approvalSupplier->price_with_tax = $data['price_with_tax'];
    $approvalSupplier->tax_type = $data['tax_type'];
    $approvalSupplier->tax_class = $data['tax_class'];
    $approvalSupplier->tax_rate = $data['tax_rate'];
    $approvalSupplier->tax = $data['tax'];
    $approvalSupplier->payment_method = $data['payment_method'];
    $approvalSupplier->payment_date = $data['payment_date'];
    $approvalSupplier->service_confirmed = $data['service_confirmed'];
    $approvalSupplier->service_class = $data['service_class'];
    $approvalSupplier->service_class_others = $data['service_class_others'];
    $approvalSupplier->sales_amount = $data['sales_amount'];
    $approvalSupplier->planned_deposit_date = $data['planned_deposit_date'];
    $approvalSupplier->term_start_date = $data['term_start_date'];
    $approvalSupplier->term_end_date = $data['term_end_date'];
    $approvalSupplier->save();
    return $approvalSupplier;
  }
  private function storeApprovalPayment(ApprovalPayment $approvalPayment, $data) {

    $approvalPayment->payment_method = $data['payment_method'];
    $approvalPayment->payment_date = $data['payment_date'];
    $approvalPayment->payment_amount = $data['payment_amount'];
    $approvalPayment->save();
    return $approvalPayment;
  }

  private function storeApprovalClient(ApprovalClient $approvalClient, $data) {

    $approvalClient->detail_number = $data['detail_number'];
    $approvalClient->client_id = $data['client_id'];
    $approvalClient->client_name = $data['client_name'];
    $approvalClient->pic = $data['pic'];
    $approvalClient->relevant_amount = $data['relevant_amount'];
    $approvalClient->total_amount = $data['total_amount'];
    $approvalClient->start_date = $data['start_date'];
    $approvalClient->end_date = $data['end_date'];
    $approvalClient->registry_type = $data['registry_type'];
    $approvalClient->save();
    return $approvalClient;
  }
  private function storeApprovalClientOfServer(ApprovalClient $approvalClient, $data) {

    $approvalClient->detail_number = $data['detail_number'];
    $approvalClient->client_id = $data['client_id'];
    $approvalClient->client_name = $data['client_name'];
    $approvalClient->pic = $data['pic'];
    $approvalClient->customer_name = $data['customer_name'];
    $approvalClient->domain = $data['domain'];
    $approvalClient->domain_confirmed = $data['domain_confirmed'];
    $approvalClient->registry_type = $data['registry_type'];
    $approvalClient->save();
    return $approvalClient;
  }

  private function storeApprovalDeposit(ApprovalDeposit $approvalDeposit, $data) {
    $approvalDeposit->planned_deposit_date = $data['planned_deposit_date'];
    $approvalDeposit->deposit_amount = $data['deposit_amount'];
    $approvalDeposit->save();
    return $approvalDeposit;
  }

  private function storeApprovalFlow($approval, $user, $data) {
    $approvalFlow = new ApprovalFlow;
    $approvalFlow->approval_id = $approval->id;
    $approvalFlow->user_id = $user->id;
    $approvalFlow->flow_time = now();
    $approvalFlow->flow_status = $data['flow_status'];
    $approvalFlow->flow_comment = isset($data['flow_comment']) ? $data['flow_comment'] : null;
    $approvalFlow->save();
    return $approvalFlow;
  }

  private function storeApprovalServerInfo(ApprovalServerInfo $approvalServerInfo, $data) {
    $approvalServerInfo->next_representative_id = $data['next_representative_id'];
    $approvalServerInfo->next_dept_id = $data['next_dept_id'];
    $approvalServerInfo->next_voter_id = $data['next_voter_id'];
    $approvalServerInfo->prev_2M = $data['prev_2M'];
    $approvalServerInfo->prev_1M = $data['prev_1M'];
    $approvalServerInfo->prev_2W = $data['prev_2W'];
    $approvalServerInfo->no_required = $data['no_required'];
    $approvalServerInfo->stop_update = $data['stop_update'];
    $approvalServerInfo->special_notes = $data['special_notes'];
    $approvalServerInfo->save();
    return $approvalServerInfo;
  }

  // レンタルサーバー関連更新情報削除
  private function deleteApprovalServerInfo($approvalId) {
    ApprovalServerInfo::where('approval_id',$approvalId)->delete();
    return true;
  }

  // レンタルサーバー関連更新情報の次回稟議書ID初期化 
  private function removeNextApprovalServerInfo($approvalId) {
    $approvalServerInfo = ApprovalServerInfo::where('next_approval_id',$approvalId)->first();
    if ($approvalServerInfo) {
      $approvalServerInfo->next_approval_id = null;
      $approvalServerInfo->save();  
    }
    return true;
  }
  
  private function storeAttachment($approval, $data) {

    $disk = Storage::disk('public');
    if ($approval->application_type==5) {
      $path = config('common.upload_path')['company'].$approval->year.'\\'.$approval->approval_number.'\\';
    } else {
      $path = config('common.upload_path')['approval'].$approval->year.'\\'.$approval->approval_number.'\\';
    }
    $files = isset($data['files']) ? $data['files'] : '';
    $delete_files = isset($data['delete_files']) ? $data['delete_files'] : '' ;

    if (!empty($delete_files)) {
      foreach($delete_files as $file) {
        $this->deleteAttachmentsByName($approval->id,$file);
        $disk->delete($path.$file);
      }
      // ディレクトリ内ファイルが存在しない時、ディレクトリ削除
      $allFiles = $disk->allFiles($path);
      if (count($allFiles)===0) {
        $disk->deleteDirectory($path);
      }
    }

    $number = 0;
    if (!empty($files)) {
      $nextDetailNumber = $this->getNextAttachmentDetailNumber($approval->id);

      foreach($files as $file) {
        $number++;
        $file_name = $file->getClientOriginalName();
        $file_sie = $file->getClientSize();
   
        $attachment = $this->getAttachmentByName($approval->id,$file_name);
        if (empty($attachment)) {
          $attachment = new Attachment;
          $attachment->approval_id = $approval->id;
          $attachment->detail_number = $nextDetailNumber;
        }
        $attachment->model = 'Approval';
        $attachment->path = $path;
        $attachment->file_name = $file_name;
        $attachment->file_size = $file_sie;
        $attachment->save();

        $disk->putFileAs($path, $file , $file_name);
        $nextDetailNumber++;
      }
      return true;

    }

    return false;
  }

  private function deleteAttachmentsDir($approvalId) {
    $approval = $this->getApproval($approvalId);

    $disk = Storage::disk('public');
    if ($approval->application_type==5) {
      $path = config('common.upload_path')['company'].$approval->year.'\\'.$approval->approval_number.'\\';
    } else {
      $path = config('common.upload_path')['approval'].$approval->year.'\\'.$approval->approval_number.'\\';
    }

    $disk->deleteDirectory($path);
    return true;
  }

  public function deleteAttachmentsByName($approvalId,$fileName) {
    $attachments = Attachment::where('approval_id',$approvalId)
      ->where('file_name',$fileName)
      ->delete();
    return true;
  }

  private function getNextApprovalSupplierNumber($approvalId) {
    return 1;
  }
  private function getNextApprovalNumber($year,$type) {
    $nextApprovalNumber = Approval::where('year',$year)
      ->where('approval_type',$type)
      ->withTrashed()
      ->max('approval_number') + 1;
    return $nextApprovalNumber;
  }

private function getNextApprovalCode($groupCompanyId,$date) {
  $groupCompany = GroupCompany::find($groupCompanyId);
  $startingMonth = $groupCompany->starting_month;

  $year = $date->year;
  $month = $date->month;

  // 稟議書番号切替補正
  if ($year<=2026) {
    if ($groupCompanyId=='H') {
      if ($month<$startingMonth) {
        $year = 2025;
      } else {
        $year = 2026;
      }
    } else {
      $year = 2026;
    }
  } else {
    if ($month<$startingMonth) {
      $year--;
    }
  }

  $shortYear = substr($year,-2);
  $searchPrefix = $shortYear.$groupCompanyId;
  $lastApproval = Approval::withTrashed()
                          ->where('group_company_id','=',$groupCompanyId)
                          ->where('approval_code','like',$searchPrefix.'%')
                          ->orderBy('group_number','desc')
                          ->first();
  if ($lastApproval) {
    $newGroupNumber = $lastApproval->group_number + 1;
  } else {
    $newGroupNumber = 1;
  }
  $nextApprovalCode = $searchPrefix.'-'.str_pad($newGroupNumber,4,'0', STR_PAD_LEFT);
  return $nextApprovalCode;
}

  private function getNextProjectSupplierNumber($projectDetailId) {
    $projectSupplier = ProjectSupplier::where('project_detail_id', $projectDetailId)
      ->orderBy('supplier_number', 'desc')->first();

    $nextProjectSupplierNumber = empty($projectSupplier) ? 1 : $projectSupplier->supplier_number+1;

    return $nextProjectSupplierNumber;
  }
  private function getNextAttachmentDetailNumber($approvalId) {
    $nextDetailNumber = Attachment::where('approval_id',$approvalId)->max('detail_number') + 1;
    return $nextDetailNumber;
  }

  // 稟議書修正元更新
  private function updateApprovalChild($approval) {
    // プロジェクトモデル更新
    $approvalChild = Approval::find($approval->child_approval_id);
    $approvalChild->decided_date = null;
    $approvalChild->decided_user_id = null;
    $approvalChild->ordered = 0;
    $approvalChild->parent_approval_id = $approval->id;
    $approvalChild->process_status = config('const.approval.status.canceldecision');
    $approvalChild->save();
    // 
    // $approvalCompany = ApprovalCompany::where('approval_id','=',$approval->child_approval_id)->first();
    // $approvalCompany->company_id = null;
    // $approvalCompany->save();

    return $approvalChild;

  }
  // プロジェクト発注削除
  private function deleteProjectSuppliers($approvalChildId) {

    $projectSuppliers = ProjectSupplier::where('approval_id', $approvalChildId)->get();
    foreach($projectSuppliers as $projectSupplier) {
      $projectSupplier->forceDelete();  // 完全削除
    }
    return true;
  }
  // 稟議書購入先の発注情報クリア
  private function removeApprovalSuppliersOrder($approvalChildId) {
    $approvalSuppliers = $this->getApprovalSuppliers($approvalChildId);
    foreach($approvalSuppliers as $approvalSupplier) {
      $approvalSupplier->ordered = 0;
      $approvalSupplier->project_supplier_id = null;
      $approvalSupplier->save();
    }
    return true;
  }
  // 取引先マスタ情報削除
  private function deleteCompany($companyId) {
    // 発注先削除
    Supplier::where('company_id',$companyId)->delete();
    // 受注先削除    
    Client::where('company_id',$companyId)->delete();
    // 取引先削除
    Company::destroy($companyId);
    return true;
  }
  // 稟議書状態更新（修正元）
  private function cancelApprovalDesicion($approvalChildId,$user) {
    $approvalState = $this->getApprovalState($approvalChildId);
    $approvalState->current_status = config('const.approval.status.canceldecision');
    $approvalState->current_user_id = $user->id;
    $approvalState->next_level = 0;
    $approvalState->next_status = 0;
    $approvalState->next_flow_rank = 0;
    $approvalState->next_user_id = 0;
    $approvalState->save();

    $approvalFlow = new ApprovalFlow;
    $approvalFlow->approval_id = $approvalChildId;
    $approvalFlow->user_id = $user->id;
    $approvalFlow->flow_time = now();
    $approvalFlow->flow_status = config('const.approval.status.canceldecision');
    $approvalFlow->flow_comment = '修正稟議作成のため、決裁取消';
    $approvalFlow->save();

    return true;
  }
  
  private function storeApprovalCompany(ApprovalCompany $approvalCompany, $user, $data) {

    $approvalCompany->client_flag = isset($data['client_flag']) ? $data['client_flag'] : 0 ;
    $approvalCompany->supplier_flag = isset($data['supplier_flag']) ? $data['supplier_flag'] :0 ;
    $approvalCompany->company_name = $data['company_name'];
    $approvalCompany->company_kana = $data['company_kana'];
    $approvalCompany->company_abbreviation = isset($data['company_abbreviation']) ? $data['company_abbreviation'] : null;
    $approvalCompany->corporate_number = isset($data['corporate_number']) ? $data['corporate_number'] : null ;
    $approvalCompany->solo_proprietorship = isset($data['solo_proprietorship']) ? $data['solo_proprietorship'] : 0;
    $approvalCompany->qualified_invoice = isset($data['qualified_invoice']) ? $data['qualified_invoice'] : null ;
    $approvalCompany->registration_number = isset($data['registration_number']) ? $data['registration_number'] : null ;

    $approvalCompany->trading_office_zip_code = isset($data['trading_office_zip_code']) ? $data['trading_office_zip_code'] : null;
    $approvalCompany->trading_office_prefecture = isset($data['trading_office_prefecture']) ? $data['trading_office_prefecture'] : null;
    $approvalCompany->trading_office_city = isset($data['trading_office_city']) ? $data['trading_office_city'] : null;
    $approvalCompany->trading_office_address = isset($data['trading_office_address']) ? $data['trading_office_address'] : null;
    $approvalCompany->trading_office_tel = isset($data['trading_office_tel']) ? $data['trading_office_tel'] : null;
    $approvalCompany->trading_office_fax = isset($data['trading_office_fax']) ? $data['trading_office_fax'] : null;
    $approvalCompany->company_url = isset($data['company_url']) ? $data['company_url'] : null;
    $approvalCompany->same_as = isset($data['same_as']) ? $data['same_as'] : 0;

    if (isset($data['same_as']) && $data['same_as']=='1' ) {
      $approvalCompany->head_office_zip_code = $approvalCompany->trading_office_zip_code;
      $approvalCompany->head_office_prefecture = $approvalCompany->trading_office_prefecture;
      $approvalCompany->head_office_city = $approvalCompany->trading_office_city;
      $approvalCompany->head_office_address = $approvalCompany->trading_office_address; 
      $approvalCompany->head_office_tel = $approvalCompany->trading_office_tel;
      $approvalCompany->head_office_fax = $approvalCompany->trading_office_fax;
    }  else {
      $approvalCompany->head_office_zip_code = isset($data['head_office_zip_code']) ? $data['head_office_zip_code'] : null;
      $approvalCompany->head_office_prefecture = isset($data['head_office_prefecture']) ? $data['head_office_prefecture'] : null;
      $approvalCompany->head_office_city = isset($data['head_office_city']) ? $data['head_office_city'] : null;
      $approvalCompany->head_office_address = isset($data['head_office_address']) ? $data['head_office_address'] : null;
      $approvalCompany->head_office_tel = isset($data['head_office_tel']) ? $data['head_office_tel'] : null;
      $approvalCompany->head_office_fax = isset($data['head_office_fax']) ? $data['head_office_fax'] : null;
    }
    $approvalCompany->representative_position = isset($data['representative_position']) ? $data['representative_position'] : null;
    $approvalCompany->representative_name = isset($data['representative_name']) ? $data['representative_name'] : null;
    $approvalCompany->representative_email = isset($data['representative_email']) ? $data['representative_email'] : null;
    $approvalCompany->sales_dept = isset($data['sales_dept']) ? $data['sales_dept'] : null;
    $approvalCompany->sales_position = isset($data['sales_position']) ? $data['sales_position'] : null;
    $approvalCompany->sales_pic = isset($data['sales_pic']) ? $data['sales_pic'] : null;
    $approvalCompany->sales_email = isset($data['sales_email']) ? $data['sales_email'] : null;
    $approvalCompany->est_year = isset($data['est_year']) ? $data['est_year'] : null;
    $approvalCompany->est_month = isset($data['est_month']) ? $data['est_month'] : null;
    $approvalCompany->est_day = isset($data['est_day']) ? $data['est_day'] : null;
    $approvalCompany->capital = isset($data['capital']) ? $data['capital'] : null;
    $approvalCompany->industry = isset($data['industry']) ? $data['industry'] : null;
    $approvalCompany->number_of_employees = isset($data['number_of_employees']) ? $data['number_of_employees'] : null;
    $approvalCompany->closing_month = isset($data['closing_month']) ? $data['closing_month'] : null;
    $approvalCompany->business_item1 = isset($data['business_item1']) ? $data['business_item1'] : null;
    $approvalCompany->business_item2 = isset($data['business_item2']) ? $data['business_item2'] : null;
    $approvalCompany->business_item3 = isset($data['business_item3']) ? $data['business_item3'] : null;
    $approvalCompany->business_item4 = isset($data['business_item4']) ? $data['business_item4'] : null;
    $approvalCompany->business_item5 = isset($data['business_item5']) ? $data['business_item5'] : null;

    if (isset($data['client_flag']) && $data['client_flag'] == '1') {
      $approvalCompany->transfer_to = isset($data['transfer_to']) ? implode(",", $data['transfer_to']) : null; //$data['transfer_to'];
      $approvalCompany->client_dept = isset($data['client_dept']) ? $data['client_dept'] : null;
      $approvalCompany->client_position = isset($data['client_position']) ? $data['client_position'] : null;
      $approvalCompany->client_pic = isset($data['client_pic']) ? $data['client_pic'] : null;
      $approvalCompany->client_email = isset($data['client_email']) ? $data['client_email'] : null;
      $approvalCompany->client_cut_off_day = isset($data['client_cut_off_day']) ? $data['client_cut_off_day'] : null;
      $approvalCompany->client_payment_term = isset($data['client_payment_term']) ? $data['client_payment_term'] : null;
      $approvalCompany->client_payment_day = isset($data['client_payment_day']) ? $data['client_payment_day'] : null;
      $approvalCompany->client_payment_type = isset($data['client_payment_type']) ? $data['client_payment_type'] : null;
      $approvalCompany->client_delivery_method = isset($data['client_delivery_method']) ? implode(",", $data['client_delivery_method']) : null;
    } else {
      $approvalCompany->client_dept = null;
      $approvalCompany->client_position = null;
      $approvalCompany->client_pic = null;
      $approvalCompany->client_email = null;
      $approvalCompany->client_cut_off_day = null;
      $approvalCompany->client_payment_term = null;
      $approvalCompany->client_payment_day = null;
      $approvalCompany->client_payment_type = null;
      $approvalCompany->client_delivery_method = null;
  
    }
    if (isset($data['supplier_flag'])&& $data['supplier_flag'] == '1') {
      $approvalCompany->supplier_dept = isset($data['supplier_dept']) ? $data['supplier_dept'] : null;
      $approvalCompany->supplier_position = isset($data['supplier_position']) ? $data['supplier_position'] : null;
      $approvalCompany->supplier_pic = isset($data['supplier_pic']) ? $data['supplier_pic'] : null;
      $approvalCompany->supplier_email = isset($data['supplier_email']) ? $data['supplier_email'] : null;

      $approvalCompany->bank = isset($data['bank']) ? $data['bank'] : null;
      $approvalCompany->branch = isset($data['branch']) ? $data['branch'] : null;
      $approvalCompany->account_type = isset($data['account_type']) ? $data['account_type'] : null;
      $approvalCompany->account_number = isset($data['account_number']) ? $data['account_number'] : null;
      $approvalCompany->account_holder = isset($data['account_holder']) ? $data['account_holder'] : null;

      $approvalCompany->supplier_cut_off_day = isset($data['supplier_cut_off_day']) ? $data['supplier_cut_off_day'] : null;
      $approvalCompany->supplier_payment_term = isset($data['supplier_payment_term']) ? $data['supplier_payment_term'] : null;
      $approvalCompany->supplier_payment_day = isset($data['supplier_payment_day']) ? $data['supplier_payment_day'] : null;
      $approvalCompany->supplier_delivery_method = isset($data['supplier_delivery_method']) ? implode(",", $data['supplier_delivery_method']) : null;
      $approvalCompany->my_number_received = isset($data['my_number_received']) ? $data['my_number_received'] : null;
    } else {
      $approvalCompany->supplier_dept = null;
      $approvalCompany->supplier_position = null;
      $approvalCompany->supplier_pic = null;
      $approvalCompany->supplier_email = null;
      $approvalCompany->bank = null;
      $approvalCompany->branch = null;
      $approvalCompany->account_type = null;
      $approvalCompany->account_number = null;
      $approvalCompany->account_holder = null;
      $approvalCompany->supplier_cut_off_day = null;
      $approvalCompany->supplier_payment_term = null;
      $approvalCompany->supplier_payment_day = null;
      $approvalCompany->supplier_delivery_method = null;
      $approvalCompany->my_number_received = null;
    }

    $approvalCompany->purpose = isset($data['purpose']) ? $data['purpose'] : null;
    $approvalCompany->expected_first_order = isset($data['expected_first_order']) ? $data['expected_first_order'] : null;
    $approvalCompany->special_notes = isset($data['special_notes']) ? $data['special_notes'] : null;
    if ($this->isCreditUpdated($approvalCompany->credit_rank,$approvalCompany->credit_sign, $data)) {
      $approvalCompany->credit_rank = isset($data['credit_rank']) ? $data['credit_rank'] : null;
      $approvalCompany->credit_sign = isset($data['credit_sign']) ? $data['credit_sign'] : null;
      $approvalCompany->credit_update_user_id = $user->id;
      $approvalCompany->credit_updated_at = now();
    }
    $approvalCompany->save();

    return $approvalCompany;
  }

  private function storeApprovalCompanyCredit(ApprovalCompany $approvalCompany, $user, $data) {
    if ($this->isCreditUpdated($approvalCompany->credit_rank,$approvalCompany->credit_sign, $data)) {
      $approvalCompany->credit_rank = isset($data['credit_rank']) ? $data['credit_rank'] : null;
      $approvalCompany->credit_sign = isset($data['credit_sign']) ? $data['credit_sign'] : null;
      $approvalCompany->credit_update_user_id = $user->id;
      $approvalCompany->credit_updated_at = now();

      $approvalCompany->save();
    }
  }

  private function storeCompanyCredit(Company $company, $user, $data) {
    if ($this->isCreditUpdated($company->credit_rank,$company->credit_sign, $data)) {
      $company->credit_rank = isset($data['credit_rank']) ? $data['credit_rank'] : null;
      $company->credit_sign = isset($data['credit_sign']) ? $data['credit_sign'] : null;
      $company->credit_update_user_id = $user->id;
      $company->credit_updated_at = now();

      $company->save();
    }
  }

  private function isCreditUpdated($creditRank, $creditSign, $data) {
    $newRank = isset($data['credit_rank']) ? $data['credit_rank'] : null;
    $newSign = isset($data['credit_sign']) ? $data['credit_sign'] : null;
    if($creditRank!=$newRank||$creditSign!=$newSign) {
      return true;
    }
      return false;
  }

}

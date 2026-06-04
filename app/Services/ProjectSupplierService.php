<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Mail\ProjectCreated;
use App\Mail\ProjectUpdated;
use App\Mail\ProjectDeleted;
use App\Mail\BillRequested;
use App\Project;
use App\ProjectDetail;
use App\ProjectSupplier;
use App\GroupCompany;
use App\SalesDomain;
use App\SalesDivision;
use App\Dept;
use App\Client;
use App\Task;
use App\Order;

class ProjectSupplierService
{
  public function getProjectSuppliers($projectDetailId) {
    $suppliers = ProjectSupplier::where('project_detail_id', $projectDetailId)
      ->with('company')
      ->orderBy('supplier_number', 'asc')
      ->get();
    return $suppliers;
  }

  public function addSupplier($projectDetailId, $data) {
    $suppliers = ProjectSupplier::withTrashed()
      ->where('project_detail_id', $projectDetailId)
      ->orderBy('supplier_number', 'desc')
      ->get();

    // 発注先番号を取得
    $newNumber = $this->getNextSupplierNumber($projectDetailId);
    // 発注先モデル生成
    $supplier = new ProjectSupplier;
    $supplier->project_detail_id = $projectDetailId;
    $supplier->supplier_number = $newNumber;

    $order = Order::find($data['order_id']);
    $itemJson = [];
    if (isset($order->items)) {
      foreach(json_decode($order->items) as $key => $value) {
        $value = isset($data[$key]) ? $data[$key] : '';
        $itemJson[$key] = $value;
      }
    }
    $data['original'] = json_encode($itemJson);

    $supplier = $this->storeSupplier($supplier, $data);

    return $supplier;
  }

  public function updateSupplierCheck($projectDetailId, $data) {
    return "OK";
  }

  public function updateSupplier($projectDetailId, $data) {
    $supplier = ProjectSupplier::where('project_detail_id', $projectDetailId)
      ->where('supplier_number', $data['supplier_number'])
      ->first();

    $order = Order::find($data['order_id']);
    $itemJson = [];
    if (isset($order->items)) {
      foreach(json_decode($order->items) as $key => $value) {
        $value = isset($data[$key]) ? $data[$key] : '';
        $itemJson[$key] = $value;
      }
    }
    $data['original'] = json_encode($itemJson);

    $supplier = $this->storeSupplier($supplier, $data);

    return $supplier;
  }

  public function deleteSupplierCheck($projectDetailId, $data) {
    return "OK";
  }

  public function deleteSupplier($projectDetailId, $data) {
    $supplier = ProjectSupplier::where('project_detail_id', $projectDetailId)
      ->where('supplier_number', $data['supplier_number'])
      ->first();

    $supplier->delete();

    return $supplier;
  }

  public function searchProjectSuppliers($params, $pageSize=0) {
    $model = ProjectSupplier::where('project_suppliers.id', '>', '0');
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
    // 発注先名
    if (isset($params['company_name'])) {
      $model = $model->whereHas('Company', function($q) use($params){
        $q->where('name', 'like', "%{$params['company_name']}%")
          ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
      });
    }
    // 件名
    if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");
    // 発注種別
    if (isset($params['order_id'])) $model=$model->where('order_id', $params['order_id']);
    // 責任者
    if (isset($params['representative_id'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('representative_id', $params['representative_id']);
      });
    }
    // 部門 2021-04 add
    if (isset($params['dept_id'])) {
      $model = $model->whereHas('ProjectDetail', function ($q) use ($params) {
        $q->where('dept_id', $params['dept_id']);
      });
    }
    // 担当者
    if (isset($params['user_id'])) $model = $model->where('user_id', $params['user_id']);
    // 契約更新日
    if (isset($params['renewal_date1'])) $model=$model->whereDate('renewal_date', '>=', $params['renewal_date1']);
    if (isset($params['renewal_date2'])) $model=$model->whereDate('renewal_date', '<=', $params['renewal_date2']);
    // 支払予定日
    if (isset($params['payment_date1'])) $model=$model->whereDate('payment_date', '>=', $params['payment_date1']);
    if (isset($params['payment_date2'])) $model=$model->whereDate('payment_date', '<=', $params['payment_date2']);
    // 発注予算
    if (isset($params['order_price1'])) $model=$model->where('order_price', '>=', $params['order_price1']);
    if (isset($params['order_price2'])) $model=$model->where('order_price', '<=', $params['order_price2']);
    // 稟議書番号
    if (isset($params['approval_code'])) $model=$model->where('approval_code', 'like', "%{$params['approval_code']}%");
    // 支払種別
    if (isset($params['payment_status'])) $model=$model->where('payment_status', $params['payment_status']);
    // 備考
    if (isset($params['note'])) $model=$model->where('project_suppliers.note', 'like', "%{$params['note']}%");

    $model = $model->join('project_details', 'project_details.id', '=', 'project_suppliers.project_detail_id')
      ->select('project_suppliers.*')
      ->orderBy('project_suppliers.created_at', 'desc');
      // ->orderBy('project_details.project_id', 'desc')
      // ->orderBy('project_details.detail_number', 'desc')
      // ->orderBy('project_quotations.quotation_number', 'desc');

    $model = $model->with('projectDetail');

    $quotations = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $quotations;
  }

  private function storeSupplier(ProjectSupplier $supplier, $data) {
      $supplier->company_id = $data['company_id'];
      $supplier->sundry_company_name = $data['sundry_company_name'];
      $supplier->order_id = $data['order_id'];
      $supplier->order_price = $data['order_price'];
      $supplier->payment_date = $data['payment_date'];
      $supplier->payment_status = $data['payment_status'];
      $supplier->user_id = $data['user_id'];
      $supplier->approval_code = isset($data['approval_code']) ? $data['approval_code'] : '';
      $supplier->note = $data['note'];
      // $supplier->started_date = isset($data['started_date']) ? $data['started_date'] : null;
      // $supplier->ended_date = isset($data['ended_date']) ? $data['ended_date'] : null;
      // $supplier->renewal_date = isset($data['renewal_date']) ? $data['renewal_date'] : null;
      $supplier->started_date = isset($data['started_date']) ? $data['started_date'] : $supplier->started_date;
      $supplier->ended_date = isset($data['ended_date']) ? $data['ended_date'] : $supplier->ended_date;
      $supplier->renewal_date = isset($data['renewal_date']) ? $data['renewal_date'] : $supplier->renewal_date;
      $supplier->original = $data['original'];
      $supplier->save();
      return $supplier;
  }

  private function getNextSupplierNumber($projectDetailId) {
    $supplier = ProjectSupplier::where('project_detail_id', $projectDetailId)
      ->orderBy('supplier_number', 'desc')->first();

    $nextSupplierNumber = empty($supplier) ? 1 : $supplier->supplier_number+1;

    return $nextSupplierNumber;
  }

}

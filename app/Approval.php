<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Approval extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'approvals';
    
    protected $appends  = [
      'approval_suppliers_with_index',
      'first_approval_supplier',
      'min_term_end_date',
      'last_flow_detail',
      'approval_flow_detail',
      'total_price_with_tax',
      'total_price_without_tax',
      'total_tax'
    ];

    public function getApprovalSuppliersWithIndexAttribute() {
      $dataset = [];
      foreach($this->approvalSuppliers as $supplier) {
        $dataset[$supplier->detail_number] = $supplier;
      }
      return $dataset;
    }

    // 購入先の１件目
    public function getFirstApprovalSupplierAttribute()
    {
      $firstApprovalSupplier = $this->hasMany('App\ApprovalSupplier')->orderBy('detail_number','asc')->first();
      return $firstApprovalSupplier;
    }
    // 
    public function getMinTermEndDateAttribute()
    {
      $minTermEndDate = $this->hasMany('App\ApprovalSupplier')->orderBy('term_end_date','asc')->first();
      return $minTermEndDate->term_end_date;
    }

    // 最新のフローデータ取得
    public function getLastFlowDetailAttribute()
    {
      $lastFlowDetail = $this->hasMany('App\ApprovalFlow')->orderBy('id', 'desc')->first();
      return $lastFlowDetail;
    }

    // 稟議書購入先の税抜金額合計取得
    public function getTotalPriceWithoutTaxAttribute()
    {
      $totalPrice = $this->hasMany('App\ApprovalSupplier')->sum('price_without_tax');
      return $totalPrice;
      }
    // 稟議書購入先の税込金額合計取得
    public function getTotalPriceWithTaxAttribute()
    {
      $totalPrice = $this->hasMany('App\ApprovalSupplier')->sum('price_with_tax');
      return $totalPrice;
      }

    // 稟議書購入先の消費税合計取得
    public function getTotalTaxAttribute()
    {
      $totalTax = $this->hasMany('App\ApprovalSupplier')->sum('tax');
      return $totalTax;
    }


    public function approvalSuppliers() {
      return $this->hasMany('App\ApprovalSupplier');
    }

    public function approvalSupplier() {
      return $this->hasOne('App\ApprovalSupplier')->withDefault();
    }

    public function approvalClient() {
      return $this->hasOne('App\ApprovalClient')->withDefault();
    }

    public function approvalFlows() {
      return $this->hasMany('App\ApprovalFlow');
    }

    public function approvalState() {
      return $this->hasOne('App\ApprovalState')->withDefault();
    }

    public function approvalServerInfo() {
      return $this->hasOne('App\ApprovalServerInfo')->withDefault();
    }

    public function projectDetail() {
      return $this->belongsTo('App\ProjectDetail')->withTrashed()->withDefault();
    }

    public function groupCompany() {
      return $this->belongsTo('App\GroupCompany');
    }

    public function dept() {
      return $this->belongsTo('App\Dept')->withTrashed()->withDefault();
    }
      
    public function voter() {
      return $this->belongsTo('App\User', 'voter_id')->withTrashed()->withDefault();
    }

    public function decider() {
      return $this->belongsTo('App\User', 'decided_user_id')->withTrashed()->withDefault();
    }

    public function approvalParent() {
      return $this->hasOne('App\Approval','id','parent_approval_id')->withTrashed()->withDefault();
    }
    
    public function approvalChild() {
      return $this->hasOne('App\Approval','id','child_approval_id')->withTrashed()->withDefault();
    }
    
    public function approvalCompany() {
      return $this->hasOne('App\ApprovalCompany')->withDefault();
    }
    public function attachments() {
      return $this->hasMany('App\Attachment');
    }

  }

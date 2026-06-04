<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalSupplier extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'approval_suppliers';

    public function approval() {
      return $this->belongsTo('App\Approval')->withDefault();
    }
    public function approvalPayments() {
      return $this->hasMany('App\ApprovalPayment')->withDefault();
    }
    public function company() {
      return $this->belongsTo('App\Company');
    }

}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalPayment extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'approval_payments';

    public function approvalSuppliers() {
      return $this->belongTo('App\ApprovalSupplier')->withDefault();
    }
    
}

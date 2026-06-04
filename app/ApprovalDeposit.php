<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalDeposit extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'approval_deposits';

    public function approvalClients() {
      return $this->belongTo('App\ApprovalClient')->withDefault();
    }
    
}

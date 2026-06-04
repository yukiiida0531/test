<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalServerInfo extends Model
{
  use SoftDeletes;

  // テーブル名
    protected $table = 'approval_server_info';

    public function approvals() {
      return $this->belongsTo('App\Approval')->withDefault();
    }
    public function approvalNext() {
      return $this->belongsTo('App\Approval','next_approval_id')->withDefault();
    }
    
}

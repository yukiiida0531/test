<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalFlow extends Model
{
  use SoftDeletes;

  // テーブル名
    protected $table = 'approval_flows';
    protected $dates = [
      'flow_time',
    ];
    public function approvals() {
      return $this->belongsTo('App\Approval')->withDefault();
    }
    public function user() {
        return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }
    
}

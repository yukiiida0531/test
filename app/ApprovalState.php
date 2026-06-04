<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalState extends Model
{
  use SoftDeletes;

  // テーブル名
    protected $table = 'approval_state';

    public function approvals() {
      return $this->belongsTo('App\Approval')->withDefault();
    }
    
    public function currentUser() {
      return $this->belongsTo('App\User', 'current_user_id')->withTrashed()->withDefault();
    }
    public function nextUser() {
      return $this->belongsTo('App\User', 'next_user_id')->withTrashed()->withDefault();
    }
}

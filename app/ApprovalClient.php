<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalClient extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'approval_clients';

    public function approvals() {
      return $this->belongsTo('App\Approval')->withDefault();
    }
    public function approvalDeposits() {
      return $this->hasMany('App\ApprovalDepost')->withDefault();
    }
    public function clients() {
      return $this->belongsTo('App\Client')->withDefault();
    }

}

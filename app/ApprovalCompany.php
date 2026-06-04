<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class ApprovalCompany extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'approval_companies';

    protected $dates = ['credit_updated_at'];

    public function approvals() {
      return $this->belongsTo('App\Approval')->withDefault();
    }

}

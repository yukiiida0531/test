<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Attachment extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'attachments';
    
    public function approvals() {
      return $this->belongsTo('App\Approval')->withDefault();
    }

  }

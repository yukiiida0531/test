<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeptSegment extends Model
{
    use SoftDeletes;
    // テーブル名
    protected $table = 'dept_segments';

    protected $dates = ['deleted_at'];
  
    /**
     * セグメント
     */
    public function segment()
    {
        return $this->belongsTo('App\Segment');
    }
    /**
     * 部署
     */
    public function dept()
    {
        return $this->belongsTo('App\Dept');
    }

  }

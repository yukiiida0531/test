<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Segment extends Model
{
    use SoftDeletes;
    // テーブル名
    protected $table = 'segments';
    
    protected $dates = ['deleted_at'];

    protected $hidden = [
      'created_at',
      'updated_at',
      'deleted_at',
    ];

    protected $appends = ['is_deleted'];

    // 独自定義プロパティ
    public function getIsDeletedAttribute()
    {
      return isset($this->deleted_at);
    }
      
    /**
     * 部署
     */
    public function deptSegment()
    {
        return $this->hasMany('App\DeptSegment');
    }

  }

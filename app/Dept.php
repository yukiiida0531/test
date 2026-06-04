<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dept extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    /**
     * 部署に関連する社員レコードを取得
     */
    public function users()
    {
        return $this->hasMany('App\User');
    }

    public function notice() {
      return $this->hasOne('App\Notice');
    }
    /**
     * プロジェクト詳細  2021-04 add
     */
    public function projectDetails() 
    {
        return $this->hasMany('App\ProjectDetail');
    }
    public function approvals() 
    {
        return $this->hasMany('App\Approval');
    }
    public function groupMembers() {
        return $this->hasMany('App\GroupMember');
      }
      public function deptSegments() {
        return $this->hasMany('App\DeptSegment');
      }
  }

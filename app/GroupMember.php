<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupMember extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'group_members';
    protected $dates = ['deleted_at'];

    /**
     * 部署に関連する社員レコードを取得
     */
    public function dept() {
        return $this->belongsTo('App\Dept')->withTrashed()->withDefault();
    }
    /**
     * プロジェクト詳細  2021-04 add
     */
    public function user() {
        return $this->belongsTo('App\User')->withTrashed()->withDefault();
      }
    }

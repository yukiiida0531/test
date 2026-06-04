<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CardWebreq extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'card_requests';

    protected $dates = ['deleted_at'];

    protected $hidden = [
      'created_at',
      'updated_at',
      'deleted_at',
    ];

    // リレーション

    public function user() {
      return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }

    // 独自定義プロパティ
    protected $appends = ['is_deleted'];

    public function getIsDeletedAttribute()
    {
      return isset($this->deleted_at);
    }
    public function groupCompany() {
      return $this->belongsTo('App\GroupCompany');
    }
  
}

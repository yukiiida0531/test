<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HolidayWebreq extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'holiday_requests';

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

    public function user() {
      return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }
}

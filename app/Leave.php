<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Leave extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'leaves';

    protected $dates = ['deleted_at'];

    protected $hidden = [
      'created_at',
      'updated_at',
      'deleted_at',
    ];
    protected $appends = ['days'];

    // 独自定義プロパティ
    public function getDaysAttribute()
    {
      $endDate = new Carbon($this->end_date);
      $startDate = Carbon::parse($this->start_date)->format('Y-m-d');
      return $endDate->diffInDays($startDate)+1;
    }

    public function user() {
      return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }
}

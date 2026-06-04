<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
  use SoftDeletes;

  public function user() {
    return $this->belongsTo('App\User')->withTrashed()->withDefault();
  }

  public function dept() {
    return $this->belongsTo('App\Dept')->withDefault(['name' => '全体', 'color' => '#F0A30A']);
  }
}

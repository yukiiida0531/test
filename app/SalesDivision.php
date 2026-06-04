<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SalesDivision extends Model
{
    // テーブル名
    protected $table = 'sales_divisions';

    protected $hidden = [
      'created_at',
      'updated_at',
    ];

    public function salesDomain() {
      return $this->belongsTo('App\SalesDomain');
    }

    public function projects() {
      return $this->hasMany('App\Project');
    }
}

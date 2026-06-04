<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SalesDomain extends Model
{
    // テーブル名
    protected $table = 'sales_domains';

    protected $hidden = [
      'created_at',
      'updated_at',
    ];

    public function salesDivisions() {
      return $this->hasMany('App\SalesDivision')->orderBy('number');
    }

    public function projects() {
      return $this->hasMany('App\Project');
    }
}

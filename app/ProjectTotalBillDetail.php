<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTotalBillDetail extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'project_total_bill_details';

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
      'deleted_at',
      'created_at',
      'updated_at',
    ];

    public function projectTotalBill() {
      return $this->belongsTo('App\ProjectTotalBill');
    }
}

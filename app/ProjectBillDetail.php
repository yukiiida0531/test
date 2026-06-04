<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectBillDetail extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'project_bill_details';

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

    public function projectBill() {
      return $this->belongsTo('App\ProjectBill');
    }
}

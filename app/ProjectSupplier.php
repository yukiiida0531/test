<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectSupplier extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'project_suppliers';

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

    protected $appends = [
      'full_supplier_number',
    ];

    // 独自定義プロパティ
    public function getFullSupplierNumberAttribute()
    {
      return $this->projectDetail->full_id.'-'.sprintf('%02d', $this->supplier_number);
    }

    public function projectDetail()
    {
      return $this->belongsTo('App\ProjectDetail');
    }

    public function company()
    {
      return $this->belongsTo('App\Company');
    }

    public function order()
    {
      return $this->belongsTo('App\Order');
    }

    public function user()
    {
      return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }

}

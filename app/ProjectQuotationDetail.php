<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectQuotationDetail extends Model
{
  use SoftDeletes;

  protected $fillable = [
    'project_quotation_id'
  ];

  // テーブル名
  protected $table = 'project_quotation_details';

  public function projectQuotation() {
    return $this->belongsTo('App\ProjectQuotation');
  }
}

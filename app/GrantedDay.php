<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GrantedDay extends Model
{
  use SoftDeletes;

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

  protected $dates = ['deleted_at','credit_updated_at',];

}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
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
}

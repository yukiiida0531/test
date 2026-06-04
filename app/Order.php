<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
  protected $hidden = [
    'sort_number',
    'created_at',
    'updated_at',
  ];

  public function projectTasks()
  {
    return $this->hasMany('App\ProjectSupplier');
  }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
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

  protected $appends = ['pref_name', 'cs'];

  // 独自定義プロパティ
  public function getPrefNameAttribute()
  {
    return config('pref')[$this->prefecture];
  }

  public function getCsAttribute()
  {
    $cs = "";
    if ($this->client->exists) {
      $cs .= '受注・';
    }
    if ($this->supplier->exists) {
      $cs .= '発注';
    }
    return rtrim($cs, '・');;
  }

  public function projects()
  {
      return $this->hasMany('App\Project');
  }

  public function client()
  {
      return $this->hasOne('App\Client')->withDefault();
  }

  public function supplier()
  {
      return $this->hasOne('App\Supplier')->withDefault();
  }

  public function projectSuppliers()
  {
      return $this->hasMany('App\ProjectSupplier');
  }

  public function user()
  {
      return $this->belongsTo('App\User')->withDefault();
  }
}

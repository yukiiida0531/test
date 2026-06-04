<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
      'user_id', 'date',
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = [
      'created_at', 'updated_at',
  ];

  protected $appends = [
    'start_time_min',
    'end_time_min',
  ];

  // リレーション
  
  public function user() {
    return $this->belongsTo('App\User')->withDefault();
  }

  // 独自定義プロパティ
  public function getStartTimeMinAttribute()
  {
    if (strpos($this->start_time, ':') === false)
      return 0;

    $data = explode(':', $this->start_time);
    return $data[0] * 60 + $data[1];
  }
  
  public function getEndTimeMinAttribute()
  {
    if (strpos($this->end_time, ':') === false)
      return 0;

    $data = explode(':', $this->end_time);
    return $data[0] * 60 + $data[1];
  }
}

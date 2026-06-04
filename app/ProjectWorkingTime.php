<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProjectWorkingTime extends Model
{
    // テーブル名
    protected $table = 'project_working_times';

    public function projectTask()
    {
      return $this->belongsTo('App\ProjectTask');
    }

}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProjectTask extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'project_tasks';

    public function getLatestProjectWorkingTime() {
      return $this->projectWorkingTimes()->orderBy('worked_date', 'desc')->first();
    }

    // リレーション
    
    public function projectDetail()
    {
      return $this->belongsTo('App\ProjectDetail');
    }
    
    public function projectWorkingTimes() {
      return $this->hasMany('App\ProjectWorkingTime');
    }

    public function user()
    {
      return $this->belongsTo('App\User')->withTrashed()->withDefault();
    }
    
    public function task()
    {
      return $this->belongsTo('App\Task');
    }

    // メソッド

    public function isLate() {
      $latestProjectWorkingTime = $this->getLatestProjectWorkingTime();
      if (isset($latestProjectWorkingTime) && $latestProjectWorkingTime->progress_rate == 100) {
        return false;
      }
      if ($this->task->progress == 0) {
        return false;
      }
      $today = Carbon::today();
      $endDate = new Carbon($this->ended_date);
      return $today->gt($endDate);
    }

    public function getTotalWorkingTime() {
      $time = 0;
      foreach($this->projectWorkingTimes as $workingTime) {
        $time += $workingTime->working_time;
      }
      return $time;
    }

    public function getWorkingTimes($year, $month) {
      $workingTimes = $this->hasMany('App\ProjectWorkingTime')->whereYear('worked_date', '=', $year)->whereMonth('worked_date', '=', $month)->get();

      return $workingTimes;
    }

    public function getWorkingHourByMonth($year, $month) {
      $hour = 0;
      $workingTimes = $this->hasMany('App\ProjectWorkingTime')->whereYear('worked_date', '=', $year)->whereMonth('worked_date', '=', $month)->get();

      foreach($workingTimes as $workingTime) {
        $hour += $workingTime->working_time / 60;
      }

      return $hour;
    }
  }

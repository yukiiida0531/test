<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\ProjectWorkingTime;
use App\ProjectDetail;
use App\ProjectTask;

class ProjectWorkingTimeService
{
  public function getMonthlyWorkingTime($userId, $startDate, $endDate) {
    $workingTimes = ProjectWorkingTime::whereHas('ProjectTask', function($q) use($userId) {
      $q->where('user_id', $userId);
    })->whereDate('worked_date', '>=', $startDate->format('Y-m-d'))
      ->whereDate('worked_date', '<=', $endDate->format('Y-m-d'))
      ->orderBy('worked_date', 'asc')
      ->with('projectTask')
      ->get();
    $monthlyWorkingTime = [];
    foreach($workingTimes as $workingTime) {
      $date = new Carbon($workingTime->worked_date);
      $monthlyWorkingTime[$date->day][$workingTime->project_task_id] = ['time' => $workingTime->working_time, 'progress' => $workingTime->progress_rate];
    }
    return $monthlyWorkingTime;
  }

  public function getLastWorkingTime($userId, $startDate, $endDate) {
      $lastWorkingDate = DB::table('project_working_times')
          ->select(DB::raw('MAX(project_working_times.project_task_id) As project_task_id,
                            MAX(project_working_times.worked_date) As worked_date'))
          ->join('project_tasks', 'project_working_times.project_task_id', '=', 'project_tasks.id')
          ->whereDate('project_working_times.worked_date', '<', $endDate->format('Y-m-d'))
          ->where('project_working_times.progress_rate','>',0)
          ->where('project_tasks.user_id', $userId)
          ->groupBy('project_working_times.project_task_id');

      $workingTimes = ProjectWorkingTime::whereHas('ProjectTask', function($q) use($userId) {
          $q->where('user_id', $userId);
        })
        ->joinSub($lastWorkingDate,'lastWorkingDate', function($q) {
          $q->on('project_working_times.project_task_id', '=', 'lastWorkingDate.project_task_id')
            ->on('project_working_times.worked_date', '=', 'lastWorkingDate.worked_date');
        })
        ->with('projectTask')
        ->get();

    $lastProgress = [];
    $targetDay = $endDate->day;
    foreach($workingTimes as $workingTime) {
      if (!isset($lastProgress[$targetDay][$workingTime->project_task_id])) {
        $lastProgress[$targetDay][$workingTime->project_task_id] = ['progress' => $workingTime->progress_rate];
      }
    }
    return $lastProgress;
  }

  public function updateWorkingTimes($userId, $data) {
    $days = array_values($data['day']);
    // 扱いやすいデータ形式に変換
    $workingTimeDataList = $this->convertToProjectWorkingTimeData($days, $data);

    // 該当月の1日
    $date = Carbon::createFromDate($data['year'], $data['month'], 1);
    $ym = $data['year'].'-'.$data['month'].'-';

    // 更新する日分繰返す
    foreach($days as $day) {
      $ymd = $ym.$day;
      $workingTimeData = $workingTimeDataList[$day];

      // 日の作業時間データをタスク毎に回す
      foreach($workingTimeData as $taskId => $dataset) {

        // 作業時間モデルを取得
        $workingTime = ProjectWorkingTime::where('project_task_id', $taskId)
          ->whereDate('worked_date', $ymd)
          ->first();

        if (isset($dataset)) {
          if ($dataset['time'] != 0) {
            if (!isset($workingTime)) {
                $workingTime = new ProjectWorkingTime;
                $workingTime->project_task_id = $taskId;
                $workingTime->worked_date = $ymd;
            }

            if ($workingTime->projectTask->task->progress && $dataset['progress'] == 0) {
              return ['code' => 'PWT_UWT1', 'day' => $day, 'index' => $dataset['index']];
            }

            $this->storeProjectWorkingTime($workingTime, $dataset);
          } else {
            if (isset($workingTime)) {
              $this->deleteProjectWorkingTime($workingTime);
            }
          }
        }
      }
    }
    return true;
  }

  private function convertToProjectWorkingTimeData($days, $data) {
    $projectWorkingTimeDataList = [];
    foreach($days as $day) {
      $projectWorkingTimeData = [];

      if (isset($data['task_id'][$day])) {

        for($i=0; $i<count($data['task_id'][$day]); $i++) {

          $taskId = $data['task_id'][$day][$i];
          $taskTime = 0;
          if (isset($data['task_time_h'][$day][$i])) {
            $taskTime = $data['task_time_h'][$day][$i] * 60 + $data['task_time_m'][$day][$i];
          }
          $projectWorkingTimeData[$taskId]['time'] = $taskTime;

          $progress = 0;
          if (isset($data['task_progress'][$day][$i])) {
            $progress = $data['task_progress'][$day][$i];
          }
          $projectWorkingTimeData[$taskId]['progress'] = $progress;
          $projectWorkingTimeData[$taskId]['index'] = $i;
        }
      }
      if (isset($projectWorkingTimeData)) $projectWorkingTimeDataList[$day] = $projectWorkingTimeData;
    }
    return $projectWorkingTimeDataList;
  }

  private function storeProjectWorkingTime(ProjectWorkingTime $workingTime, $data) {
    $workingTime->working_time = 0;
    if (isset($data['time'])) $workingTime->working_time = $data['time'];
    if (isset($data['progress'])) $workingTime->progress_rate = $data['progress'];
    $workingTime->save();
    return $workingTime;
  }

  private function deleteProjectWorkingTime(ProjectWorkingTime $workingTime) {
    $workingTime->delete();
  }

  private function m2h($minutes) {
    $hours = floor($minutes / 60);
   	$minutes = $minutes % 60;
   	$hm = sprintf("%02d:%02d", $hours, $minutes);
   	return $hm;
  }
}

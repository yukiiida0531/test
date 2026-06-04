<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Mail\Project\ProjectTaskAssigned;
use App\ProjectDetail;
use App\ProjectTask;
use App\ProjectWorkingTime;
use App\Task;
use App\User;
use ProjectService;

class ProjectTaskService
{
  public function getMonthlyResults($userId) {
    $today = Carbon::today();

    $results = [];
    for($i=0; $i<5; $i++) {
      $firstDay = $today->clone()->subMonthNoOverflow($i);
      $firstDay->day = 1;
      $lastDay = $firstDay->clone()->endOfMonth();

      $budget = ProjectTask::whereHas('projectDetail', function($q) use($firstDay, $lastDay) {
        $q->whereDate('acceptance_date', '>=', $firstDay)
        ->whereDate('acceptance_date', '<=', $lastDay);
      })->where('user_id', $userId)
        ->sum(DB::raw('quoted_man_days_cost * unit_price'));

      $costsByTask = ProjectDetail::join('project_tasks', 'project_tasks.project_detail_id', '=', 'project_details.id')
        ->join('project_working_times', 'project_working_times.project_task_id', '=', 'project_tasks.id')
        ->groupBy('project_tasks.id')
        ->where('project_tasks.user_id', $userId)
        ->whereDate('project_details.acceptance_date', '>=', $firstDay)
        ->whereDate('project_details.acceptance_date', '<=', $lastDay)
        ->select(DB::raw('(sum(project_working_times.working_time) * max(project_tasks.unit_price) / 480) as cost'))
        ->get();

      $cost = 0;
      foreach($costsByTask as $costByTask) {
        $cost += $costByTask->cost;
      }

      $costRate = $budget != 0 ? round($cost * 100 / $budget) : 0;
      $results[] = ['month' => $firstDay->month, 'budget' => $budget, 'cost' => $cost, 'costRate' => $costRate];
    }

    return array_reverse($results);
  }

  /**
   * ToDo、Doing、Doneそれぞれのタスクを取得
   *
   * @param string $userId
   */
  public function searchDividedTasks($params=null) {
    $tasks = [];
    $tasks['todo'] = $this->getTodoTasks($params);
    $tasks['doing'] = $this->getDoingTasks($params);
    $tasks['done'] = $this->getDoneTasks($params);
    return $tasks;
  }

  /**
   * プロジェクトのタスクを取得
   *
   * @param string $projectDetailId
   */
  public function getTasks($projectDetailId) {
    $tasks = ProjectTask::where('project_detail_id', $projectDetailId)
      ->with('task')
      ->get();
    return $tasks;
  }

  /**
   * プロジェクトのタスクを取得
   *
   * @param string $projectDetailId
   */
  public function getMonthlyTasksByUserId($userId, $year, $month) {
    $firstDate = Carbon::createFromDate($year, $month, 1);
    $lastDate = $firstDate->clone()->endOfMonth();
    $tasks = ProjectTask::where('user_id', $userId)
      ->whereDate('started_date', '<=', $lastDate)
      ->whereDate('ended_date', '>=', $firstDate)
      ->with('task')
      ->get();


    return $tasks;
  }

  /**
   * ガントチャート作成用タスク取得
   *
   * @param string $userId
   */
  public function searchTasksForGantt($params=null) {
    $now = Carbon::now();
    
    if (isset($params['date1'])) {
      $fromDate = new Carbon($params['date1']);
    } else {
      $fromDate = $now->clone()->subMonthsNoOverflow()->startOfMonth();
    }
    if (isset($params['date2'])) {
      $toDate = new Carbon($params['date2']);
    } else {
      $toDate = $now->clone()->addMonthsNoOverflow()->endOfMonth();
    }

    $model = ProjectTask::whereDate('started_date', '<=', $toDate)
      ->whereDate('ended_date', '>=', $fromDate)
      ->whereHas('ProjectDetail', function($q) {
        $q->whereIn('progress', [1,2,8]);
      });

    if (isset($params['project_id'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->where('project_id', 'like', "%{$params['project_id']}%");
      });
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params){
          $q->whereHas('Company', function($q) use($params){
            $q->where('name', 'like', "%{$params['company_name']}%")
              ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
          });
        });
      });
    }
    if (isset($params['subject'])) $model=$model->where('subject', 'like', "%{$params['subject']}%");
    if (isset($params['task_id'])) $model=$model->where('task_id', $params['task_id']);
    if (isset($params['pic'])) $model = $model->where('user_id', $params['pic']);
    if (isset($params['progress_only']) && $params['progress_only']) {
      $model = $model->whereHas('Task', function($q){
        $q->where('progress', 1);
      });
    }

    $tasks = $model->with(['task', 'user', 'projectDetail'])
      ->get();

    $tasksForGantt = [];
    $swimlaneFormat = "[%s] %s";
    $nameFormat = "%s: %s";
    foreach($tasks as $task) {
      $taskForGantt['id'] = $task->projectDetail->full_id;
      $taskForGantt['name'] = sprintf($nameFormat, $task->user->name, $task->task->name);
      $taskForGantt['start'] = $task->started_date;
      $taskForGantt['end'] = $task->ended_date;
      $maxRate = ProjectWorkingTime::where('project_task_id', $task->id)
        ->selectRaw('max(progress_rate) as max_rate')
        ->first();
      $taskForGantt['hasProgress'] = $task->task->progress;
      $taskForGantt['progress'] = isset($maxRate['max_rate']) ? $maxRate['max_rate'] : 0;
      $taskForGantt['swimlane'] = sprintf($swimlaneFormat, $task->projectDetail->full_id, $task->projectDetail->subject);
      $taskForGantt['sub_swimlane'] = $task->task_number.'. '.$task->task->name;
      $taskForGantt['primary_color'] = $task->task->chart_color1;
      $taskForGantt['secondary_color'] = $task->task->chart_color2;
      $taskForGantt['text_color'] = $task->task->text_color;
      $taskForGantt['task'] = $task->task->name;
      $taskForGantt['user'] = $task->user->name;
      $taskForGantt['employee_code'] = $task->user->employee_code;
      $taskForGantt['project_id'] = $task->projectDetail->project_id;
      $taskForGantt['detail_number'] = $task->projectDetail->detail_number;
      $taskForGantt['subject'] = $task->projectDetail->subject;

      $tasksForGantt[] = $taskForGantt;
    }
    return $tasksForGantt;
  }


  public function addTaskCheck($projectDetailId, $data) {
    $projectDetail = ProjectDetail::find($projectDetailId);

    // 開始をプロジェクトの開始日より前にしていないかチェック
    $startDate = new Carbon($data['started_date']);
    $projectStartDate = new Carbon($projectDetail->started_date);
    if ($startDate->lt($projectStartDate)) {
      return 'PT_UT4';
    }

    $task = Task::find($data['task_id']);

    if (!isset($task)) {
      return 'PT_DEFAULT';
    }

    // 進捗ありの場合は、見積工数と単金が必要
    if ($task->progress) {
      if (!isset($data['unit_price']) || !isset($data['quoted_man_days_cost'])) {
        return 'PT_UT5';
      }
    }

    return "OK";
  }

  /**
   * タスクの追加
   *
   * @param string $projectDetailId
   * @param array $data
   */
  public function addTask($projectDetailId, $data) {

    if (!isset($data['cost'])) {
      $user = User::find($data['user_id']);
      $data['cost'] = $user->cost;
    }

    if (!isset($data['target_price'])) {
      $user = User::find($data['user_id']);
      $data['target_price'] = $user->target_price;
    }

    // 発注先番号を取得
    $newNumber = $this->getNextTaskNumber($projectDetailId);
    // 発注先モデル生成
    $task = new ProjectTask;
    $task->project_detail_id = $projectDetailId;
    $task->task_number = $newNumber;
    $task = $this->storeTask($task, $data);

    return $task;
  }
  public function bulkAddTaskCheck($projectDetailId, $data) {
    $projectDetail = ProjectDetail::find($projectDetailId);

    // 開始をプロジェクトの開始日より前にしていないかチェック
    $startDate = new Carbon($data['bulk_started_date']);
    $projectStartDate = new Carbon($projectDetail->started_date);
    if ($startDate->lt($projectStartDate)) {
      return 'PT_UT4B';
    }

    return "OK";
  }
  /**
   * タスク一括追加
   *
   * @param string $projectDetailId
   * @param array $details
   * @param array $user
   */
  public function bulkAddTask($projectDetailId, $details,$user) {
    $addCount=0;
    foreach($details as $detail) {
      $count = ProjectTask::where('project_detail_id','=',$projectDetailId)
                           ->where('user_id','=',$detail['id'])
                           ->where('task_id','=',$detail['task_id'])
                           ->count();
      if ($count>0) continue;

      $data[]='';
      $targetUser = User::find($detail['id']);
      $data['user_id'] = $targetUser->id;
      $data['task_id'] =$detail['task_id'];
      $data['cost'] = $targetUser->cost;
      $data['target_price'] = $targetUser->target_price;
      $data['unit_price'] = $targetUser->unit_price;
      $data['started_date'] = $detail['started_date'];
      $data['ended_date'] = $detail['ended_date'];
      $data['quoted_man_days_cost'] = isset($details['quoted_man_days_cost']) ? $details['quoted_man_days_cost'] : 0;
      // タスク番号を取得
      $newNumber = $this->getNextTaskNumber($projectDetailId);
      // タスクモデル生成
      $task = new ProjectTask;
      $task->project_detail_id = $projectDetailId;
      $task->task_number = $newNumber;
      $task = $this->storeTask($task, $data);
      $this->sendTaskAssignedMail($task, $user);
      $addCount++;
    }
    return $addCount;
  }

  public function updateTaskCheck($projectDetailId, $data) {
    $projectTask = ProjectTask::where('project_detail_id', $projectDetailId)
      ->where('task_number', $data['task_number'])
      ->with('projectDetail')
      ->first();

    // 担当者を変更する時は、作業時間が発生していないかチェック
    if ($projectTask->user_id != $data['user_id']) {
      $exists = ProjectWorkingTime::where('project_task_id', $projectTask->id)
        ->exists();
      if ($exists) return "PT_UT1";
    }

    // 開始日が遅くなる場合は、短くなった機関に作業が発生していないかチェック
    $startDate = new Carbon($projectTask->started_date);
    $newStartDate = new Carbon($data['started_date']);
    if ($newStartDate->gt($startDate)) {
      $exists = ProjectWorkingTime::where('project_task_id', $projectTask->id)
        ->whereDate('worked_date', '<', $newStartDate)
        ->exists();
      if ($exists) return "PT_UT2";
    }

    // 終了日が早くなる場合は、短くなった機関に作業が発生していないかチェック
    $endDate = new Carbon($projectTask->ended_date);
    $newEndDate = new Carbon($data['ended_date']);
    $endDate->endOfMonth();
    $newEndDate->endOfMonth();
    if ($newEndDate->lt($endDate)) {
      $exists = ProjectWorkingTime::where('project_task_id', $projectTask->id)
        ->whereDate('worked_date', '>', $newEndDate)
        ->exists();
      if ($exists) return "PT_UT3";
    }

    // 開始をプロジェクトの開始日より前にしていないかチェック
    $projectStartDate = new Carbon($projectTask->projectDetail->started_date);
    if ($newStartDate->lt($projectStartDate)) {
      Log::debug($newStartDate->format('Y-m-d'));
      Log::debug($projectStartDate->format('Y-m-d'));
      return 'PT_UT4';
    }


    $task = Task::find($data['task_id']);

    if (!isset($task)) {
      return 'PT_DEFAULT';
    }

    // 進捗ありの場合は、見積工数と単金が必要
    if ($task->progress) {
        if (!isset($data['unit_price']) || !isset($data['quoted_man_days_cost'])) {
          return 'PT_UT5';
        }
    }

    return "OK";
  }

  public function updateTask($projectDetailId, $data) {
    $task = ProjectTask::where('project_detail_id', $projectDetailId)
      ->where('task_number', $data['task_number'])
      ->first();

    if (!isset($data['cost'])) {
      $data['cost'] = $task->cost;
    }

    if (!isset($data['target_price'])) {
      $data['target_price'] = $task->target_price;
    }

    $task = $this->storeTask($task, $data);
    return $task;
  }

  public function deleteTaskCheck($projectDetailId, $data) {
    $task = ProjectTask::where('project_detail_id', $projectDetailId)
      ->where('task_number', $data['task_number'])
      ->first();

    // タスクを削除する時は、作業が発生していないかチェック
    $isExists = ProjectWorkingTime::where('project_task_id', $task->id)
      ->exists();
    if ($isExists) return 'PT_DT1';

    return "OK";
  }

  public function deleteTask($projectDetailId, $data) {
    $task = ProjectTask::where('project_detail_id', $projectDetailId)
      ->where('task_number', $data['task_number'])
      ->first();

    $task->delete();

    return $task;
  }

  public function sendTaskAssignedMail(ProjectTask $projectTask, User $user) {
    $to = config('common.system_mail_address');
    $myAddress = ProjectService::convertMyAddress($user);
    array_push($to, $myAddress);


    if ($user->email != $projectTask->user->email) {
      $myAddress = ProjectService::convertMyAddress($projectTask->user);
      array_push($to, $myAddress);
    }
    Mail::to($to)->send(new ProjectTaskAssigned($projectTask, $user));
  }

  /**
   * 予定・未着手タスク取得
   * @param  [type] $params [description]
   * @return [type]         [description]
   */
  private function getTodoTasks($params=null) {
    $now = Carbon::now();
    
    if (isset($params['date1'])) {
      $fromDate = new Carbon($params['date1']);
    } else {
      $fromDate = $now->clone()->startOfMonth();
    }
    if (isset($params['date2'])) {
      $toDate = new Carbon($params['date2']);
    } else {
      $toDate = $now->clone()->endOfMonth();
    }

    $model = ProjectTask::whereDate('started_date', '<=', $toDate)
      ->whereDate('ended_date', '>=', $fromDate)
      ->doesntHave('projectWorkingTimes');
      // ->whereHas('Task', function($q){
      //   $q->where('progress', 1);
      // });

    if (isset($params['progress_only']) && $params['progress_only']) {
      $model = $model->whereHas('Task', function($q){
        $q->where('progress', 1);
      });
    }

    if (isset($params['project_id'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->where('project_id', 'like', "%{$params['project_id']}%");
      });
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params){
          $q->whereHas('Company', function($q) use($params){
            $q->where('name', 'like', "%{$params['company_name']}%")
              ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
          });
        });
      });
    }
    if (isset($params['subject'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('subject', 'like', "%{$params['subject']}%");
      });
    }
    if (isset($params['task_id'])) $model=$model->where('task_id', $params['task_id']);
    if (isset($params['pic'])) $model = $model->where('user_id', $params['pic']);

    $model = $model->with(['projectDetail', 'task', 'user']);

    $tasks = $model->get();
    return $tasks;
  }

  /**
   * 進行中タスク取得
   * @param  [type] $params [description]
   * @return [type]         [description]
   */
  private function getDoingTasks($params=null) {
    $now = Carbon::now();

    if (isset($params['date1'])) {
      $fromDate = new Carbon($params['date1']);
    } else {
      $fromDate = $now->clone()->startOfMonth();
    }
    if (isset($params['date2'])) {
      $toDate = new Carbon($params['date2']);
    } else {
      $toDate = $now->clone()->endOfMonth();
    }

    $model = ProjectTask::whereDate('started_date', '<=', $toDate)
      ->whereDate('ended_date', '>=', $fromDate)
      ->whereHas('ProjectWorkingTimes', function($q) {
        $q->selectRaw('max(progress_rate) as max_rate')
          ->groupBy('project_task_id')
          ->having('max_rate', '!=', 100);
      });

    if (isset($params['progress_only']) && $params['progress_only']) {
      $model = $model->whereHas('Task', function($q){
        $q->where('progress', 1);
      });
    }

    if (isset($params['project_id'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->where('project_id', 'like', "%{$params['project_id']}%");
      });
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params){
          $q->whereHas('Company', function($q) use($params){
            $q->where('name', 'like', "%{$params['company_name']}%")
              ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
          });
        });
      });
    }
    if (isset($params['subject'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('subject', 'like', "%{$params['subject']}%");
      });
    }
    if (isset($params['task_id'])) $model=$model->where('task_id', $params['task_id']);
    if (isset($params['pic'])) $model = $model->where('user_id', $params['pic']);

    $model = $model->with(['projectDetail', 'task', 'user']);

    $tasks = $model->get();
    return $tasks;
  }

  /**
   * 完了タスク取得
   * @param  [type] $params [description]
   * @return [type]         [description]
   */
  private function getDoneTasks($params=null) {
    $now = Carbon::now();

    if (isset($params['date1'])) {
      $fromDate = new Carbon($params['date1']);
    } else {
      $fromDate = $now->clone()->startOfMonth();
    }
    if (isset($params['date2'])) {
      $toDate = new Carbon($params['date2']);
    } else {
      $toDate = $now->clone()->endOfMonth();
    }

    $model = ProjectTask::whereDate('started_date', '<=', $toDate)
      ->whereDate('ended_date', '>=', $fromDate)
      ->whereHas('ProjectWorkingTimes', function($q) {
        $q->selectRaw('max(progress_rate) as max_rate')
          ->groupBy('project_task_id')
          ->having('max_rate', 100);
      });

    if (isset($params['progress_only']) && $params['progress_only']) {
      $model = $model->whereHas('Task', function($q){
        $q->where('progress', 1);
      });
    }

    if (isset($params['project_id'])) {
      $model = $model->whereHas('projectDetail', function($q) use($params) {
        $q->where('project_id', 'like', "%{$params['project_id']}%");
      });
    }
    if (isset($params['company_name'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->whereHas('Project', function($q) use($params){
          $q->whereHas('Company', function($q) use($params){
            $q->where('name', 'like', "%{$params['company_name']}%")
              ->orWhere('abbreviation', 'like', "%{$params['company_name']}%");
          });
        });
      });
    }
    if (isset($params['subject'])) {
      $model = $model->whereHas('ProjectDetail', function($q) use($params){
        $q->where('subject', 'like', "%{$params['subject']}%");
      });
    }
    if (isset($params['task_id'])) $model=$model->where('task_id', $params['task_id']);
    if (isset($params['pic'])) $model = $model->where('user_id', $params['pic']);

    $model = $model->with(['projectDetail', 'task', 'user']);

    $tasks = $model->get();
    return $tasks;
  }

  private function storeTask(ProjectTask $task, $data) {
    $task->user_id = $data['user_id'];
    $task->task_id = $data['task_id'];
    $task->started_date = $data['started_date'];
    $task->ended_date = $data['ended_date'];
    $task->cost = $data['cost'];
    $task->target_price = $data['target_price'];
    $task->unit_price = $data['unit_price'];
    $task->quoted_man_days_cost = $data['quoted_man_days_cost'];
    $task->save();
    return $task;
  }

  private function getNextTaskNumber($projectDetailId) {
    $task = ProjectTask::where('project_detail_id', $projectDetailId)
      ->orderBy('task_number', 'desc')
      ->first();

    $nextTaskNumber = empty($task) ? 1 : $task->task_number+1;

    return $nextTaskNumber;
  }

}

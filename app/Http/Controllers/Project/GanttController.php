<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectTaskSearchRequest;
use Carbon\Carbon;

use ProjectService;
use ProjectTaskService;
use UserService;

class GanttController extends Controller
{
  /**
   * コンストラクタ
   *
   */
  public function __construct()
  {
      $this->middleware('auth');
  }

  /**
   * 一覧表示
   *
   * @param ProjectTaskSearchRequest $request
   */
  public function list(ProjectTaskSearchRequest $request) {
    Log::debug('project.gantt.list', ['request' => $request->all()]);

    $request->flash();

    $defaultParam = ['progress_only' => '1'];
    $params = empty($request->query()) ? $defaultParam : $request->all();
    $projectTasks = ProjectTaskService::searchTasksForGantt($params);

    $user = Auth::user();
    $users = UserService::getUserEmployeeCodeAndNames();
    $tasks = ProjectService::getTasks();

    // 検索条件をセッション登録
    $search = [
      'type' => 'projects',
      'sub_type' => 'tasks',
      'query' => http_build_query($request->query())
    ];
    $request->session()->put('search', $search);

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectTasks' => $projectTasks,
      'tasks' => $tasks,
      'users' => $users,
      'search' => $search,
    ];

    return view('proj.projects.tasks.gantt', $data);
  }
}

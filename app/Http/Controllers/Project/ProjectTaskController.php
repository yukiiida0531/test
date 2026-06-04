<?php

namespace App\Http\Controllers\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\ProjectTaskSearchRequest;
use ProjectService;
use ProjectTaskService;
use UserService;

class ProjectTaskController extends Controller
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
   * タスク一覧
   *
   * @param ProjectTaskSearchRequest $request
   */
  public function list(ProjectTaskSearchRequest $request) {
    Log::debug('project.task.list:', $request->all());

    $request->flash();

    $defaultParam = ['progress_only' => '1'];
    $params = empty($request->query()) ? $defaultParam : $request->all();
    $projectTasks = ProjectTaskService::searchDividedTasks($params);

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

    $data = [
      'user' => $user,
      'projectTasks' => $projectTasks,
      'tasks' => $tasks,
      'users' => $users
    ];

    return view('proj.projects.tasks.list', $data);
  }

  /**
   * 一覧表示
   *
  * @param string $id
  * @param string $number
   */
  public function index(Request $request, $id, $number) {
    Log::debug('project.tasks.index:', ['project_id' => $id, 'detail_number' => $number]);

    $user = Auth::user();
    // 選択項目データ
    $projectDetail = ProjectService::getProjectDetail($id, $number);
    if (!isset($projectDetail)) {
      $data = ['error' => "指定されたプロジェクトは存在しません。"];
      return view('errors.error', $data);
    }

    $projectTasks = ProjectTaskService::getTasks($projectDetail->id);
    $users = UserService::getUserEmployeeCodeAndNames();
    $costs = UserService::getUserCosts();
    $tasks = ProjectService::getTasksWithProgress();
    $employees = UserService::getUsersWithoutExecutive();
    $depts = ProjectService::getDepts();						// 2021/03 add

    // セッション取得
    $search = $request->session()->get('search');

    $data = [
      'user' => $user,
      'projectDetail' => $projectDetail,
      'projectTasks' => $projectTasks,
      'users' => $users,
      'costs' => $costs,
      'tasks' => $tasks,
      'search' => $search,
      'employees' => $employees,
      'depts' => $depts,
    ];

    return view('proj.projects.tasks.index', $data);
  }

}

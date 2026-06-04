<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProjectSupplierStoreRequest;
use App\Http\Requests\Api\ProjectSupplierDeleteRequest;
use App\Http\Requests\Api\ProjectTaskStoreRequest;
use App\Http\Requests\Api\ProjectTaskBulkStoreRequest;
use App\Http\Requests\Api\ProjectTaskDeleteRequest;
use App\Http\Requests\Api\ProjectBranchStoreRequest;
use App\Http\Requests\Api\ProjectSearchRequest;
use ProjectService;
use ProjectSupplierService;
use ProjectTaskService;

class ProjectController extends Controller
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
   * 発注先追加
   *
   * @param ProjectSupplierStoreRequest $request
   *
   */
  public function addSupplier(ProjectSupplierStoreRequest $request) {
    Log::debug('api.project.addSupplier', ['param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($request->project_id, $request->detail_number);
      $supplier = ProjectSupplierService::addSupplier($projectDetail->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.project.addSupplier: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    return $this->createSuccessResponse();
  }

  /**
   * 発注先更新
   *
   * @param ProjectSupplierStoreRequest $request
   *
   */
  public function updateSupplier(ProjectSupplierStoreRequest $request) {
    Log::debug('api.project.updateSupplier', ['param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($request->project_id, $request->detail_number);

      $result = ProjectSupplierService::updateSupplierCheck($projectDetail->id, $request->all());
      if (strcmp($result, "OK")!=0) {
        return $this->createErrorResponse($result);
      }

      $supplier = ProjectSupplierService::updateSupplier($projectDetail->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.project.updateSupplier: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    return $this->createSuccessResponse();
  }

  /**
   * 発注先削除
   *
   * @param ProjectSupplierDeleteRequest $request
   *
   */
  public function deleteSupplier(ProjectSupplierDeleteRequest $request) {
    Log::debug('api.project.deleteSupplier', ['param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($request->project_id, $request->detail_number);

      $result = ProjectSupplierService::deleteSupplierCheck($projectDetail->id, $request->all());
      if (strcmp($result, "OK")!=0) {
        return $this->createErrorResponse($result);
      }

      $supplier = ProjectSupplierService::deleteSupplier($projectDetail->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.project.deleteSupplier: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    return $this->createSuccessResponse();
  }

  /**
   * タスク追加
   *
   * @param ProjectTaskStoreRequest $request
   *
   */
  public function addTask(ProjectTaskStoreRequest $request) {
    Log::debug('api.project.addTask', ['param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($request->project_id, $request->detail_number);

      $result = ProjectTaskService::addTaskCheck($projectDetail->id, $request->all());
      if (strcmp($result, "OK")!=0) {
        return $this->createErrorResponse($result);
      }

      $task = ProjectTaskService::addTask($projectDetail->id, $request->all());
      ProjectTaskService::sendTaskAssignedMail($task, $user);
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.project.addTask: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }
    session()->flash('message', 'タスク情報を追加しました。');
    return $this->createSuccessResponse();
  }

  /**
   * タスク更新
   *
   * @param ProjectTaskStoreRequest $request
   *
   */
  public function updateTask(ProjectTaskStoreRequest $request) {
    Log::debug('api.project.updateTask', ['param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($request->project_id, $request->detail_number);

      $result = ProjectTaskService::updateTaskCheck($projectDetail->id, $request->all());
      if (strcmp($result, "OK")!=0) {
        return $this->createErrorResponse($result);
      }

      $task = ProjectTaskService::updateTask($projectDetail->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.project.updateTask: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    // session()->flash('message', 'タスク情報を更新しました。');
    return $this->createSuccessResponse();
  }

  /**
   * タスク削除
   *
   * @param ProjectTaskStoreRequest $request
   *
   */
  public function deleteTask(ProjectTaskDeleteRequest $request) {
    Log::debug('api.project.deleteTask', ['param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($request->project_id, $request->detail_number);

      $result = ProjectTaskService::deleteTaskCheck($projectDetail->id, $request->all());
      if (strcmp($result, "OK")!=0) {
        return $this->createErrorResponse($result);
      }

      $task = ProjectTaskService::deleteTask($projectDetail->id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.project.deleteTask: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    // session()->flash('message', 'タスク情報を削除しました。');
    return $this->createSuccessResponse();
  }

  /**
   * タスク一括追加
   *
   * @param ProjectTaskStoreRequest $request
   *
   */
  public function bulkAddTask(ProjectTaskBulkStoreRequest $request) {
    Log::debug('api.project.bulkAddTask', ['param' => $request->all()]);

    $user = Auth::user();

    DB::beginTransaction();
    try {
      $projectDetail = ProjectService::getProjectDetail($request->project_id, $request->detail_number);

      $result = ProjectTaskService::bulkAddTaskCheck($projectDetail->id, $request->all());
      
      if (strcmp($result, "OK")!=0) {
        return $this->createErrorResponse($result);
      }
      $details = $request['details'];
      if($details) {
        $addCount = ProjectTaskService::bulkAddTask($projectDetail->id, $details,$user);
        DB::commit();
      }

    } catch (\Exception $e) {
      Log::error('api.project.bulkAddTask: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }
    if ($addCount>0) {
      session()->flash('message', 'タスク情報を '.$addCount.' 件追加しました。');
    } else {
      session()->flash('message', 'タスク情報が既に登録されているため、追加しませんでした。');
    }
      return $this->createSuccessResponse();
  }
  /**
   * 枝番作成
   *
   * @param ProjectBranchStoreRequest $request
   *
   */
  public function createBranches(ProjectBranchStoreRequest $request) {
    Log::debug('api.project.createBranches:', ['request' => $request->all()]);

    DB::beginTransaction();
    try {
      $result = ProjectService::createBranchesCheck($request->project_id, $request->all());
      if (strcmp($result, "OK")!=0) {
        return $this->createErrorResponse($result);
      }

      $details = ProjectService::createBranches($request->project_id, $request->all());
      DB::commit();

    } catch (\Exception $e) {
      Log::error('api.project.createBranches: transaction error', [$e->__toString()]);

      DB::rollback();
      return $this->createResponse("failure", config('error.code.system_error'));
    }

    return $this->createSuccessResponse(null);
  }

  /**
   * 成功HTTPレスポンスを生成する。
   *
   * @param int $status
   * @param int $code
   * @param array $data
   * @return response
   */
  private function createSuccessResponse($data=null) {
    return $this->createResponse("success", config('error.code.success'), $data);
  }

  /**
   * エラーHTTPレスポンスを生成する。
   *
   * @param int $status
   * @param int $code
   * @param array $data
   * @return response
   */
  private function createErrorResponse($errorNumber) {
    $error = $this->getError($errorNumber);
    return $this->createResponse("failure", config('error.code')[$error['status']], $error['errors']);
  }

  /**
   * エラーステータスを取得する。
   *
   * @param string $errorNumber
   * @return array
   */
  private function getError($errorNumber) {
    switch($errorNumber) {
      case "P_CB1":
        $status = "invalid_param";
        $key = "all";
        $message = "すでに同じ枝番が登録されていたため、枝番の作成ができませんでした。";
        break;
      case "PT_UT1":
        $status = "invalid_param";
        $key = "user_id";
        $message = "担当者がすでに作業を開始しているため、担当者を変更できません。";
        break;
      case "PT_UT2":
        $status = "invalid_param";
        $key = "started_date";
        $message = "指定された作業開始予定日前にすでに作業が行われているため、変更できません。";
        break;
      case "PT_UT3":
        $status = "invalid_param";
        $key = "ended_date";
        $message = "指定された作業終了予定日後にすでに作業が行われているため、変更できません。";
        break;
      case "PT_UT4":
        $status = "invalid_param";
        $key = "started_date";
        $message = "作業開始日 は プロジェクトの開始日以前にすることはできません。";
        break;
      case "PT_UT4B":
        $status = "invalid_param";
        $key = "bulk_started_date";
        $message = "作業開始日 は プロジェクトの開始日以前にすることはできません。";
        break;
      case "PT_UT5":
        $status = "invalid_param";
        $key = "task_id";
        $message = "この作業内容は、予定工数 と 見積単価(人日) の入力が必要です。";
        break;
      case "PT_DT1":
        $status = "invalid_param";
        $key = "user_id";
        $message = "担当者がすでに作業を開始しているため、タスクを削除できません。";
        break;
      default:
        $status = "system_error";
        $key = "all";
        $message = "予期せぬエラーが発生しました。";
    }
    $errors = ['errors' => [$key => $message]];
    return ['status' => $status, 'errors' => $errors];
  }

  /**
   * HTTPレスポンスを生成する。
   *
   * @param int $status
   * @param int $code
   * @param array $data
   * @return response
   */
  private function createResponse($status, $code, $data=[]) {

      $response = [
          "header" => ["status" => $status, "code" => $code],
          "response" => $data
      ];

      return response($response)
          ->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'POST')
          ->header('Access-Control-Max-Age', '1000');
  }
  
  /**
   * プロジェクト取得
   *
   * @param ProjectSearchRequest $request
   */
  public function getProjects(ProjectSearchRequest $request) {
    Log::debug('api.project.getProjects', [$request->all()]);

    $details = ProjectService::searchProjectLists($request->all(), config('common.pageSize'));

    return view('proj.projects.searchlist', ['details' => $details]);
  }


}

<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

// 出退勤
Route::get('/attendance', 'Api\AttendanceController@getAttendance');
Route::get('/attendance/start', 'Api\AttendanceController@start');
Route::get('/attendance/end', 'Api\AttendanceController@end');
Route::get('/attendance/out', 'Api\AttendanceController@out');
Route::get('/attendance/in', 'Api\AttendanceController@in');
Route::get('/attendance/directstart', 'Api\AttendanceController@directStart');
Route::get('/attendance/directend', 'Api\AttendanceController@directEnd');
Route::post('/attendance', 'Api\AttendanceController@update');

// Web申請
Route::post('/webreq/holiday/delete', 'Api\HolidayWebreqController@delete');
Route::post('/webreq/tardy/delete', 'Api\TardyWebreqController@delete');
Route::post('/webreq/travel/delete', 'Api\TravelWebreqController@delete');
Route::post('/webreq/remote/delete', 'Api\RemoteWebreqController@delete');


// 社内からアクセス可能
Route::group(['middleware' => ['ip.companies']], function() {

  // 管理画面
  Route::group(['middleware' => ['role:system|officer|manager']], function () {
    // 勤務報告書 承認
    Route::post('/report/approval', 'Api\ReportController@approval');
  });

  Route::get('/user/users', 'Api\UserController@getUsers');

  // プロジェクト 受注先/発注先
  Route::get('/proj/clients', 'Api\CompanyController@getClients');
  Route::get('/proj/suppliers', 'Api\CompanyController@getSuppliers');
  // プロジェクト 
  Route::get('/proj/projects', 'Api\ProjectController@getProjects');

  // プロジェクト 発注先管理
  Route::group(['middleware' => ['permission:write']], function () {
    Route::post('/projects/suppliers/add', 'Api\ProjectController@addSupplier');
    Route::post('/projects/suppliers/update', 'Api\ProjectController@updateSupplier');
  });

  Route::group(['middleware' => ['permission:delete']], function () {
    Route::post('/projects/suppliers/delete', 'Api\ProjectController@deleteSupplier');
  });

  // プロジェクト タスク管理
  Route::group(['middleware' => ['permission:write']], function () {
    Route::post('/projects/tasks/add', 'Api\ProjectController@addTask');
    Route::post('/projects/tasks/update', 'Api\ProjectController@updateTask');
    Route::post('/projects/tasks/bulkadd', 'Api\ProjectController@bulkAddTask');
  });

  Route::group(['middleware' => ['permission:delete']], function () {
    Route::post('/projects/tasks/delete', 'Api\ProjectController@deleteTask');
  });

  // プロジェクト 枝番
  Route::group(['middleware' => ['permission:write']], function () {
    Route::post('/projects/branches/create', 'Api\ProjectController@createBranches');
  });

});

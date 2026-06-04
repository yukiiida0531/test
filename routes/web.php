<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

  Auth::routes(['register' => false]);
  //Auth::routes(['register' => false]);
  Route::get('/', 'HomeController@index')->name('home');
  Route::get('/home', 'HomeController@index')->name('home');

  // パスワード変更
  Route::get('/auth/password', 'HomeController@editPassword');
  Route::post('/auth/password', 'HomeController@updatePassword');

  // 休暇申請
  Route::get('/user/webreq/holiday', 'User\HolidayWebreqController@index');
  Route::get('/user/webreq/holiday/create', 'User\HolidayWebreqController@create');
  Route::post('/user/webreq/holiday', 'User\HolidayWebreqController@store');

  // 遅刻・早退申請
  Route::get('/user/webreq/tardy', 'User\TardyWebreqController@index');
  Route::get('/user/webreq/tardy/create', 'User\TardyWebreqController@create');
  Route::post('/user/webreq/tardy', 'User\TardyWebreqController@store');

  // 在宅勤務申請
  Route::get('/user/webreq/remote', 'User\RemoteWebreqController@index');
  Route::get('/user/webreq/remote/create', 'User\RemoteWebreqController@create');
  Route::post('/user/webreq/remote', 'User\RemoteWebreqController@store');

  // 旅費申請
  Route::get('/user/webreq/travel', 'User\TravelWebreqController@index');
  Route::get('/user/webreq/travel/create', 'User\TravelWebreqController@create');
  Route::post('/user/webreq/travel', 'User\TravelWebreqController@store');

  // 名刺申請
  Route::get('/user/webreq/card', 'User\CardWebreqController@index');
  Route::get('/user/webreq/card/create', 'User\CardWebreqController@create');
  Route::post('/user/webreq/card', 'User\CardWebreqController@store');

  // 勤務報告書
  Route::get('/user/reports', 'User\ReportController@index');
  Route::get('/user/reports/export', 'User\ReportController@export');
  Route::get('/user/reports/edit', 'User\ReportController@edit');
  Route::post('/user/reports/edit', 'User\ReportController@store');
  Route::get('/user/reports/{number}/edit', 'User\ReportController@edit');
  Route::post('/user/reports/{number}/edit', 'User\ReportController@store');

// 社内からアクセス可能
Route::group(['middleware' => ['ip.companies']], function() {

  // お知らせ
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/user/notice', 'User\NoticeController@index');
    Route::get('/user/notice/create', 'User\NoticeController@create');
    Route::post('/user/notice', 'User\NoticeController@store');
    Route::get('/user/notice/{id}/edit', 'User\NoticeController@edit');
    Route::put('/user/notice/{id}', 'User\NoticeController@update');
    Route::delete('/user/notice/{id}', 'User\NoticeController@delete');
  });

});


// 社内からアクセス可能
Route::group(['middleware' => ['ip.companies']], function() {

  // 取引先（参照）
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/companies', 'Project\CompanyController@list');
    Route::get('/proj/companies/export', 'Project\CompanyController@export');
    Route::get('/proj/companies/{id}/edit', 'Project\CompanyController@edit');
  });

  // 取引先(更新)
  Route::group(['middleware' => ['permission:write']], function () {
    Route::get('/proj/companies/create', 'Project\CompanyController@create');
    Route::post('/proj/companies', 'Project\CompanyController@store');
    Route::put('/proj/companies/{id}', 'Project\CompanyController@update');
  });

  // 取引先(削除)
  Route::group(['middleware' => ['permission:delete']], function () {
    Route::delete('/proj/companies/{id}', 'Project\CompanyController@delete');
  });

  // プロジェクト(参照)
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/projects', 'Project\ProjectController@list');
    Route::get('/proj/projects/export', 'Project\ProjectController@export');
    Route::get('/proj/projects/{id}/{number}/edit', 'Project\ProjectController@edit');
    Route::get('/proj/projects/{id}/{number}/export', 'Project\ProjectController@exportSlip');
  });

  // プロジェクト(更新)
  Route::group(['middleware' => ['permission:write']], function () {
    Route::get('/proj/projects/create', 'Project\ProjectController@create');
    Route::post('/proj/projects', 'Project\ProjectController@store');
    Route::get('/proj/projects/{id}/{number}/duplicate', 'Project\ProjectController@duplicate');
    Route::get('/proj/projects/{id}/{number}/duplicate/{mode}', 'Project\ProjectController@duplicate');
    Route::put('/proj/projects/{id}/{number}', 'Project\ProjectController@update');
  });

  // プロジェクト(削除)
  Route::group(['middleware' => ['permission:delete']], function () {
    Route::delete('/proj/projects/{id}/{number}', 'Project\ProjectController@delete');
    Route::delete('/proj/projects/{id}/{number}/branch/{isbranch}', 'Project\ProjectController@deletebranch');
    Route::delete('/proj/projects/{project_id}/{detail}/bill', 'Project\ProjectBillController@delete');
  });

  // 稟議書(参照)
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/approvals', 'Project\ApprovalController@list');
    Route::get('/proj/approvals/{year}/{number}/edit', 'Project\ApprovalController@edit');
    Route::get('/proj/approvals/{year}/{number}/editoutsource', 'Project\ApprovalController@editoutsource');
    Route::get('/proj/approvals/{year}/{number}/editserver', 'Project\ApprovalController@editserver');
    Route::get('/proj/approvals/server/{year}/{number}/serveredit', 'Project\ApprovalController@serveredit');
    Route::get('/proj/approvals/{year}/{number}/editcompany', 'Project\ApprovalController@editcompany');
    Route::get('/proj/approvals/{year}/{number}/export', 'Project\ApprovalController@export');
    Route::get('/proj/approvals/{year}/{number}/exportoutsource', 'Project\ApprovalController@exportoutsource');
    Route::get('/proj/approvals/{year}/{number}/{formno}/exportorderofoutsource', 'Project\ApprovalController@exportorderofoutsource');
    Route::get('/proj/approvals/{year}/{number}/exportserver', 'Project\ApprovalController@exportserver');
    Route::get('/proj/approvals/{year}/{number}/exportcompany', 'Project\ApprovalController@exportcompany');
    Route::get('/proj/approvals/export', 'Project\ApprovalController@exportList');
    Route::get('/download/{id}', 'DownloadController@index');
    Route::get('/download/{id}/{dl}', 'DownloadController@index');
  });

  // 稟議書(更新)
  Route::group(['middleware' => ['permission:write']], function () {
    Route::get('/proj/approvals/create', 'Project\ApprovalController@create');
    Route::post('/proj/approvals', 'Project\ApprovalController@store');
    Route::put('/proj/approvals/{year}/{number}', 'Project\ApprovalController@update');
    Route::get('/proj/approvals/{year}/{number}/duplicate', 'Project\ApprovalController@duplicate');
    Route::get('/proj/approvals/{year}/{number}/modify', 'Project\ApprovalController@modify');

    Route::delete('/proj/approvals/{year}/{number}', 'Project\ApprovalController@delete');
    Route::patch('/proj/approvals/flow', 'Project\ApprovalController@updateFlow');
    Route::patch('/proj/approvals/confirm', 'Project\ApprovalController@confirm');
    Route::get('/proj/approvals/{year}/{number}/order', 'Project\ApprovalController@order');
    
    Route::get('/proj/approvals/createoutsource', 'Project\ApprovalController@createoutsource');
    Route::post('/proj/approvals/storeoutsource', 'Project\ApprovalController@storeoutsource');
    Route::put('/proj/approvals/{year}/{number}/updateoutsource', 'Project\ApprovalController@updateoutsource');
    Route::get('/proj/approvals/{year}/{number}/duplicateoutsource', 'Project\ApprovalController@duplicateoutsource');
    Route::get('/proj/approvals/{year}/{number}/modifyoutsource', 'Project\ApprovalController@modifyoutsource');
    
    Route::get('/proj/approvals/createserver', 'Project\ApprovalController@createserver');
    Route::post('/proj/approvals/storeserver', 'Project\ApprovalController@storeserver');
    Route::put('/proj/approvals/{year}/{number}/updateserver', 'Project\ApprovalController@updateserver');
    Route::get('/proj/approvals/{year}/{number}/duplicateserver', 'Project\ApprovalController@duplicateserver');
    Route::get('/proj/approvals/{year}/{number}/modifyserver', 'Project\ApprovalController@modifyserver');

    Route::get('/proj/approvals/createcompany', 'Project\ApprovalController@createcompany');
    Route::post('/proj/approvals/storecompany', 'Project\ApprovalController@storecompany');
    Route::put('/proj/approvals/{year}/{number}/updatecompany', 'Project\ApprovalController@updatecompany');
    Route::get('/proj/approvals/{year}/{number}/duplicatecompany', 'Project\ApprovalController@duplicatecompany');
    Route::get('/proj/approvals/{year}/{number}/modifycompany', 'Project\ApprovalController@modifycompany');
    Route::delete('/proj/approvals/{year}/{number}/company', 'Project\ApprovalController@deletecompany');
    Route::patch('/proj/approvals/credit', 'Project\ApprovalController@updateCredit');


    Route::put('/proj/approvals/{year}/{number}/updateserverinfo', 'Project\ApprovalController@updateserverinfo');
    Route::get('/proj/approvals/{year}/{number}/duplicateserverupdate', 'Project\ApprovalController@duplicateserverupdate');

    Route::get('/pdf/申請区分.pdf?oct22')->name('application_class');
    Route::get('/pdf/RM格付.pdf')->name('riskmonster');
    Route::get('/pdf/segment.pdf')->name('segment');
  });

  // 契約一覧
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/approvals/server', 'Project\ApprovalController@serverlist');
    Route::get('/proj/approvals/server/export/', 'Project\ApprovalController@exportServerList');
  });

  // 発注先
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/suppliers', 'Project\ProjectSupplierController@list');
    Route::get('/proj/suppliers/export', 'Project\ProjectSupplierController@export');
    Route::get('/proj/projects/{id}/{number}/suppliers', 'Project\ProjectSupplierController@index');
  });

  // タスク
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/projects/{id}/{number}/tasks', 'Project\ProjectTaskController@index');
    Route::get('/proj/tasks', 'Project\ProjectTaskController@list');
  });

  // ガントチャート
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/gantt', 'Project\GanttController@list');
  });

  // コスト
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/projects/{id}/{number}/cost', 'Project\CostController@index');
    Route::get('/proj/projects/{id}/{number}/cost/cost', 'Project\CostController@cost');
  });

  // 見積書(参照)
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/quotations', 'Project\ProjectQuotationController@list');
    Route::get('/proj/projects/{id}/{number}/quotations', 'Project\ProjectQuotationController@index');
    Route::get('/proj/projects/{id}/{number}/quotations/{quotation_number}/export', 'Project\ProjectQuotationController@export');
    Route::get('/proj/projects/{id}/{number}/quotations/{quotation_number}/export/{pattern}', 'Project\ProjectQuotationController@export');
    Route::get('/proj/projects/{id}/{number}/quotations/{quotation_number}/edit', 'Project\ProjectQuotationController@edit');
  });

  // 見積書(更新)
  Route::group(['middleware' => ['permission:write']], function () {
    Route::get('/proj/projects/{id}/{number}/quotations/create', 'Project\ProjectQuotationController@create');
    Route::post('/proj/projects/{id}/{number}/quotations', 'Project\ProjectQuotationController@store');
    Route::get('/proj/projects/{id}/{number}/quotations/{quotation_number}/duplicate', 'Project\ProjectQuotationController@duplicate');
    Route::post('/proj/projects/{id}/{number}/quotations/{quotation_number}', 'Project\ProjectQuotationController@update');
  });

  // 見積書(削除)
  Route::group(['middleware' => ['permission:delete']], function () {
    Route::delete('/proj/projects/{id}/{number}/quotations/{quotation_number}', 'Project\ProjectQuotationController@delete');
  });

  // 請求書(参照)
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/bills', 'Project\ProjectBillController@list');
    Route::get('/proj/projects/{id}/{number}/bill', 'Project\ProjectBillController@index');
    Route::get('/proj/projects/{project_id}/{detail}/bill/export', 'Project\ProjectBillController@export');
    Route::get('/proj/projects/{project_id}/{detail}/bill/exportinvoice', 'Project\ProjectBillController@exportInvoice');
    Route::get('/proj/bills/shipping', 'Project\ProjectBillShippingController@list');
    Route::patch('/proj/bills/shipping', 'Project\ProjectBillShippingController@update');
  });

  // 請求書(更新)
  Route::group(['middleware' => ['permission:write']], function () {
    Route::post('/proj/projects/{project_id}/{detail}/bill', 'Project\ProjectBillController@store');
    Route::get('/proj/projects/{project_id}/{detail}/bill/create', 'Project\ProjectBillController@create');
    Route::get('/proj/projects/{project_id}/{detail}/bill/export', 'Project\ProjectBillController@export');
    Route::get('/proj/projects/{project_id}/{detail}/bill/exportinvoice', 'Project\ProjectBillController@exportinvoice');
    Route::put('/proj/projects/{project_id}/{detail}/bill', 'Project\ProjectBillController@update');
    Route::get('/proj/projects/{project_id}/{detail}/bill/copy', 'Project\ProjectBillController@copy');
  });

  // 請求書(削除)
  Route::group(['middleware' => ['permission:delete']], function () {
    Route::delete('/proj/projects/{project_id}/{detail}/bill', 'Project\ProjectBillController@delete');
  });

  // 納品書
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/projects/{id}/{number}/delivery', 'Project\ProjectBillController@showDelivery');
  });

  // 合計請求書(更新)
  Route::group(['middleware' => ['permission:write']], function () {
    Route::get('/proj/totalbills/create', 'Project\ProjectTotalBillController@create');
    Route::post('/proj/totalbills', 'Project\ProjectTotalBillController@store');
    Route::post('/proj/totalbills/{total_bill_id}', 'Project\ProjectTotalBillController@update');
    Route::post('/proj/totalbills/{total_bill_id}/info', 'Project\ProjectTotalBillController@updateInfo');
  });

  // 合計請求書(参照)
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/totalbills', 'Project\ProjectTotalBillController@list');
    Route::get('/proj/totalbills/{total_bill_id}', 'Project\ProjectTotalBillController@edit');
    Route::get('/proj/totalbills/{total_bill_id}/export', 'Project\ProjectTotalBillController@export');
    Route::get('/proj/totalbills/{total_bill_id}/exportinvoice', 'Project\ProjectTotalBillController@exportinvoice');
    Route::get('/proj/totalbills/{total_bill_id}/info', 'Project\ProjectTotalBillController@editInfo');
    Route::get('/proj/totalbills/{total_bill_id}/bills', 'Project\ProjectTotalBillController@showBills');
  });

  // 合計請求書(削除)
  Route::group(['middleware' => ['permission:delete']], function () {
    Route::delete('/proj/totalbills/{total_bill_id}', 'Project\ProjectTotalBillController@delete');
  });

  // 合計納品書
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/totalbills/{total_bill_id}/delivery', 'Project\ProjectTotalBillController@showDelivery');
  });

  // 入金予定（更新）
  Route::group(['middleware' => ['permission:write']], function () {
    Route::patch('/proj/depositlist', 'Project\ProjectController@updateDepositList');
  });
  
  // 入金予定（参照）
  Route::group(['middleware' => ['permission:read']], function () {
    Route::get('/proj/depositlist', 'Project\ProjectController@depositList');
    Route::get('/proj/depositlist/export', 'Project\ProjectController@exportDepositList');
    Route::get('/proj/depositlist/exportkeiribank', 'Project\ProjectController@exportKeiriBankList');
  });

  // ドメイン管理
  // Route::get('/proj/domains', 'Project\DomainController@list');  DomainController.php が存在していないためコメントアウト
  
  // 管理画面
  Route::group(['middleware' => ['role:system|officer|manager']], function () {
    // 休暇申請管理
    Route::get('/mng/holidayreq', 'Management\HolidayWebreqController@index');
    Route::get('/mng/holidayreq/export', 'Management\HolidayWebreqController@export');

    // 遅刻・早退申請管理
    Route::get('/mng/tardyreq', 'Management\TardyWebreqController@index');
    Route::get('/mng/tardyreq/export', 'Management\TardyWebreqController@export');

    // 旅費申請管理
    Route::get('/mng/travelreq', 'Management\TravelWebreqController@index');

    // 名刺申請管理
    Route::get('/mng/cardreq', 'Management\CardWebreqController@index');

    // 出退勤管理管理
    Route::get('/mng/attendance', 'Management\AttendanceController@index');

    // 在宅勤務申請管理
    Route::get('/mng/remotereq', 'Management\RemoteWebreqController@index');
    Route::get('/mng/remotereq/export', 'Management\RemoteWebreqController@export');
    // 有給休暇管理
    Route::get('/mng/paidholidays', 'Management\PaidHolidayController@index');
    Route::get('/mng/paidholidays/export', 'Management\PaidHolidayController@export');
    Route::get('/mng/paidholidays/{paidholiday_id}', 'Management\PaidHolidayController@list');
    Route::get('/mng/paidholidays/{paidholiday_id}/edit', 'Management\PaidHolidayController@edit');
    Route::post('/mng/paidholidays/{paydholiday_id}', 'Management\PaidHolidayController@update');
    Route::put('/mng/paidholidays/{paydholiday_id}/confirm', 'Management\PaidHolidayController@confirm');
    Route::put('/mng/paidholidays/{paydholiday_id}', 'Management\PaidHolidayController@updateAttendanceRate');
    Route::get('/mng/paidholidays/{id}/exportlist', 'Management\PaidHolidayController@exportlist');
    // 休業休職管理
    Route::get('/mng/leaves', 'Management\LeaveController@index');
    Route::get('/mng/leaves/create', 'Management\LeaveController@create');
    Route::post('/mng/leaves', 'Management\LeaveController@store');
    Route::get('/mng/leaves/{leave_id}/edit', 'Management\LeaveController@edit');
    Route::post('/mng/leaves/{leave_id}', 'Management\LeaveController@update');
    Route::delete('/mng/leaves/{leave_id}', 'Management\LeaveController@delete');
    Route::get('/mng/leaves/export', 'Management\LeaveController@export');

    // 集計
    Route::get('/mng/aggregate', 'Management\AggregateController@index');
    Route::get('/mng/aggregate/worktimes', 'Management\AggregateController@outputWorkTimes');
    Route::get('/mng/aggregate/monthlyworktimes', 'Management\AggregateController@outputMonthlyWorkTimes');
    Route::get('/mng/aggregate/costs', 'Management\AggregateController@outputCosts');
    Route::get('/mng/aggregate/projects', 'Management\AggregateController@outputCostsByProject');
    Route::get('/mng/aggregate/workingreport', 'Management\AggregateController@exportWorkingReport');
    Route::get('/mng/aggregate/attendancesummary', 'Management\AggregateController@exportAttendanceSummary');
    Route::get('/mng/aggregate/attendancebook', 'Management\AggregateController@exportAttendanceBook');

    // 勤務報告書
    Route::get('/mng/reports', 'Management\ReportController@index');
    Route::get('/mng/reports/export', 'Management\ReportController@exportMultiple');
    Route::get('/mng/reports/{employee_code}/{isModify}', 'Management\ReportController@show');
    Route::get('/mng/reports/{employee_code}/export', 'Management\ReportController@export');
    Route::get('/mng/reports/{employee_code}/{isModify}/export', 'Management\ReportController@export');
    Route::get('/mng/reports/{employee_code}/{isModify}/{number}/edit', 'Management\ReportController@edit');
    Route::post('/mng/reports/{employee_code}/{isModify}/{number}/edit', 'Management\ReportController@store'); // 20240808 add
  
    // 社員管理（基準時間変更）
    Route::get('/mng/employees/list', 'Management\EmployeeController@list');
    // 基準時間管理
    Route::get('/mng/basetimes/{employee_code}', 'Management\BaseTimeController@index');
    Route::get('/mng/basetimes/{employee_code}/register', 'Management\BaseTimeController@register');
    Route::post('/mng/basetimes/{employee_code}', 'Management\BaseTimeController@store');
    Route::get('/mng/basetimes/{employee_code}/{number}/edit', 'Management\BaseTimeController@edit');
    Route::post('/mng/basetimes/{employee_code}/{number}', 'Management\BaseTimeController@update');
    Route::delete('/mng/basetimes/{employee_code}/{number}', 'Management\BaseTimeController@delete');
  });

  // システム管理画面
  Route::group(['middleware' => ['role:system']], function () {
    // 社員管理
    Route::get('/mng/employees', 'Management\EmployeeController@index');
    Route::get('/mng/employees/register', 'Management\EmployeeController@register');
    Route::post('/mng/employees', 'Management\EmployeeController@store');
    Route::get('/mng/employees/{employee_code}/edit', 'Management\EmployeeController@edit');
    Route::post('/mng/employees/{employee_code}', 'Management\EmployeeController@update');
    Route::delete('/mng/employees/{employee_code}', 'Management\EmployeeController@delete');


    // 部署管理
    Route::get('/mng/depts', 'Management\DeptController@index');
    Route::get('/mng/depts/create', 'Management\DeptController@create');
    Route::post('/mng/depts', 'Management\DeptController@store');
    Route::get('/mng/depts/{id}/edit', 'Management\DeptController@edit');
    Route::post('/mng/depts/{id}', 'Management\DeptController@update');
    Route::delete('/mng/depts/{id}', 'Management\DeptController@delete');

    // 休業日管理
    Route::get('/mng/holidays', 'Management\HolidayController@index');
    Route::get('/mng/holidays/create', 'Management\HolidayController@create');
    Route::post('/mng/holidays', 'Management\HolidayController@store');
    Route::get('/mng/holidays/{year}/edit', 'Management\HolidayController@edit');
    Route::put('/mng/holidays/{year}', 'Management\HolidayController@update');

    // システム設定
    Route::get('/mng/settings', 'Management\SettingController@index');
    Route::get('/mng/settings/create', 'Management\SettingController@create');
    Route::post('/mng/settings', 'Management\SettingController@store');
    Route::get('/mng/settings/{id}/edit', 'Management\SettingController@edit');
    Route::post('/mng/settings/{id}', 'Management\SettingController@update');
    Route::delete('/mng/settings/{id}', 'Management\SettingController@delete');

    // セグメントマスタ
    Route::get('/mng/segments', 'Management\SegmentController@index');
    Route::get('/mng/segments/create', 'Management\SegmentController@create');
    Route::post('/mng/segments', 'Management\SegmentController@store');
    Route::get('/mng/segments/{id}/edit', 'Management\SegmentController@edit');
    Route::post('/mng/segments/{id}', 'Management\SegmentController@update');
    Route::delete('/mng/segments/{id}', 'Management\SegmentController@delete');

    // 部署別セグメントマスタ
    Route::get('/mng/deptsegments', 'Management\DeptSegmentController@index');
    Route::get('/mng/deptsegments/create', 'Management\DeptSegmentController@create');
    Route::post('/mng/deptsegments', 'Management\DeptSegmentController@store');
    Route::get('/mng/deptsegments/{id}/edit', 'Management\DeptSegmentController@edit');
    Route::post('/mng/deptsegments/{id}', 'Management\DeptSegmentController@update');
    Route::delete('/mng/deptsegments/{id}', 'Management\DeptSegmentController@delete');
    Route::patch('/mng/deptsegments/', 'Management\DeptSegmentController@updatelist');

  });
});

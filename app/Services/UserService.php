<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use App\User;
use App\BaseTime;
use PaidHolidayService;

class UserService
{
  public function getUsers($data=null, $pageSize=0) {
    $model = User::orderByRaw('deleted_at is null desc')->orderBy('employee_code', 'asc');
    if (isset($data['enrollment_type'])) {
        if ($data['enrollment_type'] == 1) {

        } else if ($data['enrollment_type'] == 2) {
          $model = $model->onlyTrashed();
        } else if ($data['enrollment_type'] == 3) {
          $model = $model->withTrashed();
        }
    }
    if (isset($data['search_dept_id'])) {
      $model = $model->where('dept_id', intVal($data['search_dept_id']));
    }
    if (isset($data['search_group_company_id'])) {
      $model = $model->where('group_company_id', $data['search_group_company_id']);
    }
    if (isset($data['search_user_id'])) {
      $model = $model->where('id', $data['search_user_id']);
    }
    $model = $model->with('groupCompany', 'dept', 'boss');
    $users = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $users;
  }

  public function getUserEmployeeCodeAndNames($data=null) {

    if (is_null($data)) {
      $data = [];
    }
    if (!array_key_exists('enrollment_type', $data)) {
      $data += array('enrollment_type' => 3);
    }

    $users = $this->getUsers($data);
    $userAttrs = [];
    $format = '(%s) %s';
    $order = 0; // order順でobject格納する 2022/09/06
    foreach($users as $user) {
      $order++;
      $name = sprintf($format, $user->employee_code, $user->name);
      $retired = isset($user->deleted_at) ? 1 : 0; 
      $userAttrs[$order] = ["id" => $user->id, "name" => $name, "dept_id" => $user->dept_id, "retired" => $retired]; // 2021-04 dept_id add
    }

    return $userAttrs;
  }

  public function getUserCosts() {
    $users = $this->getUsers();
    $userAttrs = [];
    foreach($users as $user) {
      $userAttrs[$user->id] = ["id" => $user->id, "cost" => $user->cost, "target_price" => $user->target_price];
    }
    return $userAttrs;
  }

  public function getUserByEmployeeCode($employeeCode) {
    $user = User::withTrashed()
      ->where('employee_code', $employeeCode)
      ->with('groupCompany', 'dept', 'boss')
      ->first();
    return $user;
  }

  public function getUsersWithoutExecutive() {
    $users = User::where('flow_rank', '>', 4)
      ->orderBy('employee_code','asc')
      ->get();
    return $users;
  }

  public function getUser($id) {
    $user = User::withTrashed()->find($id);
    return $user;
  }

  /**
   * ロール取得
   *
   * @return array
   */
  public function getRoles() {
    $roles = Role::orderBy('sort_number')->get();
    return $roles;
  }

  /**
   * ユーザ追加チェック
   *
   * @param array $data
   */
  public function addUserCheck($data) {
    $user =  User::where('employee_code', $data['employee_code'])
      ->first();

    // 社員番号が登録済みか判定
    if (isset($user)) {
      return 'U_AU1';
    }

    // パスワードが設定済みか判定
    if (!isset($data['password'])) {
      return 'U_AU2';
    }


    return 'OK';
  }

  /**
   * ユーザ追加
   *
   * @param array $data
   */
  public function addUser($data) {
    $user = new User;
    // パスワードのハッシュを設定
    $user->password = bcrypt($data['password']);
    // ユーザモデル保存
    $user = $this->storeUser($user, $data);

    // デフォルトの基準時間作成
    $baseTime = new BaseTime;
    $baseTime->user_id = $user->id;
    $baseTime->number = 1;
    // 基準時間モデル保存
    $baseTimeData = $this->createInitBaseTimeData();
    $this->storeBaseTime($baseTime, $baseTimeData);

    $this->addRole($user, $data['role']);
    // 有給休暇前借りデータ作成
    paidHolidayService::registerAdvancePaidHoliday($user->id,$user->hire_date);

  }

  /**
   * ユーザ更新チェック
   *
   * @param string $employeeCode
   */
  public function updateUserCheck($employeeCode,$data) {
    // 退職者も更新対象
    $user =  User::withTrashed()
      ->where('employee_code', $employeeCode)
      ->first();

    // 社員番号が登録済みか判定
    if (!isset($user)) {
      return 'U_UU1';
    }

    // // 役員就任日が設定されているか判定

    // if (!isset($data['assumed_date'])) {
    //   if (isset($data['attendance_calculation'])&&$data['attendance_calculation']=='9') {
    //     return 'U_CU1';
    //   } else {
    //     if (isset($data['employment_class'])&&$data['employment_class']=='9') {
    //       return 'U_CU2';
    //     }
    //   }

    // } else {

    //   if (isset($data['attendance_calculation'])&&$data['attendance_calculation']!='9') {
    //     return 'U_CU3';
    //   } else {
    //     if (isset($data['employment_class'])&&$data['employment_class']!='9') {
    //       return 'U_CU4';
    //     }
    //   }
    // }

    return 'OK';
  }

  /**
   * ユーザ更新
   *
   * @param string $employeeCode
   * @param array $data
   */
  public function updateUser($employeeCode, $data) {
    // 社員コードからユーザモデル取得
    $user = $this->getUserByEmployeeCode($employeeCode);

    // ユーザモデル保存
    $this->storeUser($user, $data);
    $this->updateRole($user, $data['role']);
  }

  /**
   * ユーザ削除チェック
   *
   * @param string $employeeCode
   */
  public function deleteUserCheck($employeeCode) {
    $user =  User::where('employee_code', $employeeCode)
      ->first();

    // 社員番号が登録済みか判定
    if (!isset($user)) {
      return 'U_DU1';
    }

    return 'OK';
  }

  /**
   * ユーザ削除
   *
   * @param string $employeeCode
   */
  public function deleteUser($employeeCode) {
    // 社員コードからユーザモデル取得
    $user = $this->getUserByEmployeeCode($employeeCode);
    // ユーザ削除
    $user->delete();
  }

  /**
   * パスワード変更チェック
   *
   * @param string $userId
   * @param array $data
   */
  public function changePasswordCheck($userId, $data) {
    return 'OK';
  }

  /**
   * パスワード変更
   *
   * @param string $userId
   * @param array $data
   */
  public function changePassword($userId, $data) {
    // ユーザモデル取得
    $user = User::find($userId);
    // ユーザモデル保存
    $this->storeUserForPassword($user, $data);
  }

  /**
   * 基準時間取得
   *
   * @param string $employeeCode
   */
  public function getBaseTimes($employeeCode) {
    // 社員コードから基準時間取得
    $baseTimes = BaseTime::whereHas('user', function($q) use($employeeCode) {
      $q->withTrashed()->where('employee_code', $employeeCode);
    })->get();

    return $baseTimes;
  }

  public function getBaseTimeByEmployeeCodeAndNumber($employeeCode, $number) {
    // 社員コード、基準時間番号から基準時間取得
    $baseTime = BaseTime::whereHas('user', function($q) use($employeeCode) {
      $q->where('employee_code', $employeeCode);
    })->where('number', $number)
      ->first();

    return $baseTime;
  }

  public function getBaseTimeByEmployeeCodeAndDate($employeeCode, $date) {
    // 社員コード、基準時間番号から基準時間取得
    $baseTime = BaseTime::whereHas('user', function($q) use($employeeCode) {
      $q->where('employee_code', $employeeCode);
    })->where('started_date', '<=', $date)
      ->where('ended_date', '>=', $date)
      ->first();

    return $baseTime;
  }

  /**
   * 基準時間追加チェック
   *
   * @param string $employeeCode
   * @param array $data
   */
  public function addBaseTimeCheck($employeeCode, $data) {
    $user =  User::where('employee_code', $employeeCode)
      ->first();

    // 社員番号が登録済みか判定
    if (!isset($user)) {
      return 'U_ABT1';
    }

    // 期間が重複していないか判定
    $existsDuplicatedBaseTime = BaseTime::where('user_id', $user->id)
      ->whereDate('started_date', '<=', $data['ended_date'])
      ->whereDate('ended_date', '>=', $data['started_date'])
      ->exists();

    if ($existsDuplicatedBaseTime) {
      return 'U_ABT2';
    }

    $startTime1 = $data['start_time_h'] * 60 + $data['start_time_m'];
    $endTime1 = $data['end_time_h'] * 60 + $data['end_time_m'];
    // 開始終了が同時刻かつ開始時間の方が遅い場合0
    if ($startTime1 >= $endTime1) {
      return 'U_ABT3';
    }

    $breakStartTime1 = $breakEndTime1 = null;
    if (!empty($data['break_start_time1_h'])) {
      $breakStartTime1 = $data['break_start_time1_h'] * 60 + $data['break_start_time1_m'];
      $breakEndTime1 = $data['break_end_time1_h'] * 60 + $data['break_end_time1_m'];
      // 開始終了が同時刻かつ開始時間の方が遅い場合0
      if ($breakStartTime1 >= $breakEndTime1) {
        return 'U_ABT_BT1_1';
      }
    }

    $breakStartTime2 = $breakEndTime2 = null;
    if (!empty($data['break_start_time2_h'])) {
      $breakStartTime2 = $data['break_start_time2_h'] * 60 + $data['break_start_time2_m'];
      $breakEndTime2 = $data['break_end_time2_h'] * 60 + $data['break_end_time2_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime1) || !isset($breakEndTime1)) {
        return 'U_ABT_BT1_2';
      } else if ($breakEndTime1 >= $breakStartTime2) {
        return 'U_ABT_BT2_1';
      } else if ($breakStartTime2 >= $breakEndTime2) {
        return 'U_ABT_BT2_2';
      }
    }

    $breakStartTime3 = $breakEndTime3 = null;
    if (!empty($data['break_start_time3_h'])) {
      $breakStartTime3 = $data['break_start_time3_h'] * 60 + $data['break_start_time3_m'];
      $breakEndTime3 = $data['break_end_time3_h'] * 60 + $data['break_end_time3_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime2) || !isset($breakEndTime2)) {
        return 'U_ABT_BT2_3';
      } else if ($breakEndTime2 >= $breakStartTime3) {
        return 'U_ABT_BT3_1';
      } else if ($breakStartTime3 >= $breakEndTime3) {
        return 'U_ABT_BT3_2';
      }
    }

    $breakStartTime4 = $breakEndTime4 = null;
    if (!empty($data['break_start_time4_h'])) {
      $breakStartTime4 = $data['break_start_time4_h'] * 60 + $data['break_start_time4_m'];
      $breakEndTime4 = $data['break_end_time4_h'] * 60 + $data['break_end_time4_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime3) || !isset($breakEndTime3)) {
        return 'U_ABT_BT3_3';
      } else if ($breakEndTime3 >= $breakStartTime4) {
        return 'U_ABT_BT4_1';
      } else if ($breakStartTime4 >= $breakEndTime4) {
        return 'U_ABT_BT4_2';
      }
    }

    $breakStartTime5 = $breakEndTime5 = null;
    if (!empty($data['break_start_time5_h'])) {
      $breakStartTime5 = $data['break_start_time5_h'] * 60 + $data['break_start_time5_m'];
      $breakEndTime5 = $data['break_end_time5_h'] * 60 + $data['break_end_time5_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime4) || !isset($breakEndTime4)) {
        return 'U_ABT_BT4_3';
      } else if ($breakEndTime4 >= $breakStartTime5) {
        return 'U_ABT_BT5_1';
      } else if ($breakStartTime5 >= $breakEndTime5) {
        return 'U_ABT_BT5_2';
      }
    }

    $breakStartTime6 = $breakEndTime6 = null;
    if (!empty($data['break_start_time6_h'])) {
      $breakStartTime6 = $data['break_start_time6_h'] * 60 + $data['break_start_time6_m'];
      $breakEndTime6 = $data['break_end_time6_h'] * 60 + $data['break_end_time6_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime5) || !isset($breakEndTime5)) {
        return 'U_ABT_BT5_3';
      } else if ($breakEndTime5 >= $breakStartTime6) {
        return 'U_ABT_BT6_1';
      } else if ($breakStartTime6 >= $breakEndTime6) {
        return 'U_ABT_BT6_2';
      }
    }

    return 'OK';
  }

  /**
   * 基準時間追加
   *
   * @param string $employeeCode
   * @param array $data
   */
  public function addBaseTime($employeeCode, $data) {

    $user =  User::where('employee_code', $employeeCode)
      ->first();

    $number = $this->getNextBaseTimeNumber($user->id);

    $baseTime = new BaseTime;
    $baseTime->user_id = $user->id;
    $baseTime->number = $number;

    // 基準時間モデル保存
    $this->storeBaseTime($baseTime, $data);
  }

  /**
   * 基準時間更新チェック
   *
   * @param string $employeeCode
   * @param string $number
   * @param array $data
   */
  public function updateBaseTimeCheck($employeeCode, $number, $data) {
    $user =  User::where('employee_code', $employeeCode)
      ->first();

    // 社員番号が登録済みか判定
    if (!isset($user)) {
      return 'U_UBT1';
    }

    $existsBaseTime = BaseTime::where('user_id', $user->id)
      ->where('number', $number)
      ->exists();

    // 基準時間が登録済みか判定
    if (!$existsBaseTime) {
      return 'U_UBT2';
    }

    // 期間が重複していないか判定
    $existsDuplicatedBaseTime = BaseTime::where('user_id', $user->id)
      ->where('number', '!=', $number)
      ->whereDate('started_date', '<=', $data['ended_date'])
      ->whereDate('ended_date', '>=', $data['started_date'])
      ->exists();

    if ($existsDuplicatedBaseTime) {
      // 重複期間あり
      return 'U_UBT3';
    }

    $startTime1 = $data['start_time_h'] * 60 + $data['start_time_m'];
    $endTime1 = $data['end_time_h'] * 60 + $data['end_time_m'];
    // 開始終了が同時刻かつ開始時間の方が遅い場合0
    if ($startTime1 >= $endTime1) {
      return 'U_UBT4';
    }

    $breakStartTime1 = $breakEndTime1 = null;
    if (!empty($data['break_start_time1_h'])) {
      $breakStartTime1 = $data['break_start_time1_h'] * 60 + $data['break_start_time1_m'];
      $breakEndTime1 = $data['break_end_time1_h'] * 60 + $data['break_end_time1_m'];
      // 開始終了が同時刻かつ開始時間の方が遅い場合0
      if ($breakStartTime1 >= $breakEndTime1) {
        return 'U_ABT_BT1_1';
      }
    }

    $breakStartTime2 = $breakEndTime2 = null;
    if (!empty($data['break_start_time2_h'])) {
      $breakStartTime2 = $data['break_start_time2_h'] * 60 + $data['break_start_time2_m'];
      $breakEndTime2 = $data['break_end_time2_h'] * 60 + $data['break_end_time2_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime1) || !isset($breakEndTime1)) {
        return 'U_ABT_BT1_2';
      } else if ($breakEndTime1 >= $breakStartTime2) {
        return 'U_ABT_BT2_1';
      } else if ($breakStartTime2 >= $breakEndTime2) {
        return 'U_ABT_BT2_2';
      }
    }

    $breakStartTime3 = $breakEndTime3 = null;
    if (!empty($data['break_start_time3_h'])) {
      $breakStartTime3 = $data['break_start_time3_h'] * 60 + $data['break_start_time3_m'];
      $breakEndTime3 = $data['break_end_time3_h'] * 60 + $data['break_end_time3_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime2) || !isset($breakEndTime2)) {
        return 'U_ABT_BT2_3';
      } else if ($breakEndTime2 >= $breakStartTime3) {
        return 'U_ABT_BT3_1';
      } else if ($breakStartTime3 >= $breakEndTime3) {
        return 'U_ABT_BT3_2';
      }
    }

    $breakStartTime4 = $breakEndTime4 = null;
    if (!empty($data['break_start_time4_h'])) {
      $breakStartTime4 = $data['break_start_time4_h'] * 60 + $data['break_start_time4_m'];
      $breakEndTime4 = $data['break_end_time4_h'] * 60 + $data['break_end_time4_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime3) || !isset($breakEndTime3)) {
        return 'U_ABT_BT3_3';
      } else if ($breakEndTime3 >= $breakStartTime4) {
        return 'U_ABT_BT4_1';
      } else if ($breakStartTime4 >= $breakEndTime4) {
        return 'U_ABT_BT4_2';
      }
    }

    $breakStartTime5 = $breakEndTime5 = null;
    if (!empty($data['break_start_time5_h'])) {
      $breakStartTime5 = $data['break_start_time5_h'] * 60 + $data['break_start_time5_m'];
      $breakEndTime5 = $data['break_end_time5_h'] * 60 + $data['break_end_time5_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime4) || !isset($breakEndTime4)) {
        return 'U_ABT_BT4_3';
      } else if ($breakEndTime4 >= $breakStartTime5) {
        return 'U_ABT_BT5_1';
      } else if ($breakStartTime5 >= $breakEndTime5) {
        return 'U_ABT_BT5_2';
      }
    }

    $breakStartTime6 = $breakEndTime6 = null;
    if (!empty($data['break_start_time6_h'])) {
      $breakStartTime6 = $data['break_start_time6_h'] * 60 + $data['break_start_time6_m'];
      $breakEndTime6 = $data['break_end_time6_h'] * 60 + $data['break_end_time6_m'];
      // 一つ前の終了と開始が同時刻かつ一つ前の終了時間の方が遅い場合
      if (!isset($breakStartTime5) || !isset($breakEndTime5)) {
        return 'U_ABT_BT5_3';
      } else if ($breakEndTime5 >= $breakStartTime6) {
        return 'U_ABT_BT6_1';
      } else if ($breakStartTime6 >= $breakEndTime6) {
        return 'U_ABT_BT6_2';
      }
    }

    return 'OK';
  }

  /**
   * 基準時間更新
   *
   * @param string $employeeCode
   * @param array $data
   */
  public function updateBaseTime($employeeCode, $number, $data) {
    // 社員コード、基準時間番号から基準時間モデル取得
    $baseTime = $this->getBaseTimeByEmployeeCodeAndNumber($employeeCode, $number);

    // ユーザモデル保存
    $this->storeBaseTime($baseTime, $data);
  }

  /**
   * 基準時間削除チェック
   *
   * @param string $employeeCode
   * @param string $number
   */
  public function deleteBaseTimeCheck($employeeCode, $number) {
    $user =  User::where('employee_code', $employeeCode)
      ->first();

    // 社員番号が登録済みか判定
    if (!isset($user)) {
      return 'U_DBT1';
    }

    $existsBaseTime = BaseTime::where('user_id', $user->id)
      ->where('number', $number)
      ->exists();

    // 基準時間が登録済みか判定
    if (!$existsBaseTime) {
      return 'U_DBT2';
    }

    return 'OK';
  }

  /**
   * 基準時間削除
   *
   * @param string $employeeCode
   * @param string $number
   */
  public function deleteBaseTime($employeeCode, $number) {
    // 社員コード、基準時間番号から基準時間モデル取得
    $baseTime = $this->getBaseTimeByEmployeeCodeAndNumber($employeeCode, $number);

    // 基準時間削除
    $baseTime->delete();
  }

  private function storeUser(User $user, $data) {
    if (isset($data['password'])) $user->password = bcrypt($data['password']);

    $user->employee_code = $data['employee_code'];
    $user->last_name = $data['last_name'];
    $user->first_name = $data['first_name'];
    $user->nickname = $data['nickname'];
    $user->email = $data['email'];
    $user->group_company_id = $data['group_company_id'];
    $user->dept_id = $data['dept_id'];
    $user->cost = $data['cost'];
    $user->target_price = $data['target_price'];
    $user->cost_rank = $data['cost_rank'];
    $user->work_place = $data['work_place'];
    $user->boss_id = $data['boss_id'];
    $user->approval_rank = $data['approval_rank'];
    $user->flow_rank = $data['flow_rank'];
    $user->status = $data['status'];
    $user->attendance_registration = $data['attendance_registration'];
    $user->report_entry = $data['report_entry'];
    $user->daily_report_check = $data['report_entry']==1 ? $data['daily_report_check'] : 0;
    $user->remote = $data['remote'];
    $user->web_payslip = $data['web_payslip']; // 2021-07 add
    $user->hire_date = $data['hire_date']; // 入社日
    
    
    if (isset($data['assumed_date'])) {
      $user->assumed_date = $data['assumed_date']; // 役員就任日
    }
    $user->attendance_calculation = isset($data['attendance_calculation']) ? $data['attendance_calculation'] : null; // 出勤率計算方法
    $user->employment_class = isset($data['employment_class']) ? $data['employment_class'] : null; // 就業区分
    $user->working_style = isset($data['working_style']) ? $data['working_style'] : 0; // 勤務形態区分
    $user->note = isset($data['note']) ? $data['note'] : null; // 備考
    
    $user->save();
    return $user;
  }

  private function storeUserForPassword(User $user, $data) {
    $user->password = bcrypt($data['password']);
    $user->save();
    return $user;
  }

  private function storeBaseTime(BaseTime $baseTime, $data) {
    $baseTime->started_date = $data['started_date'];
    $baseTime->ended_date = $data['ended_date'];
    $baseTime->start_time = $data['start_time'];
    $baseTime->am_end_time = $data['am_end_time'];
    $baseTime->pm_start_time = $data['pm_start_time'];
    $baseTime->end_time = $data['end_time'];
    if (!empty($data['break_start_time1_h'])) {
      $baseTime->break_start_time1 =  $data['break_start_time1_h'].':'.$data['break_start_time1_m'];
      $baseTime->break_end_time1 = $data['break_end_time1_h'].':'.$data['break_end_time1_m'];
    } else {
      $baseTime->break_start_time1 = $baseTime->break_end_time1 = null;
    }
    if (!empty($data['break_start_time2_h'])) {
      $baseTime->break_start_time2 = $data['break_start_time2_h'].':'.$data['break_start_time2_m'];
      $baseTime->break_end_time2 = $data['break_end_time2_h'].':'.$data['break_end_time2_m'];
    } else {
      $baseTime->break_start_time2 = $baseTime->break_end_time2 = null;
    }
    if (!empty($data['break_start_time3_h'])) {
      $baseTime->break_start_time3 = $data['break_start_time3_h'].':'.$data['break_start_time3_m'];
      $baseTime->break_end_time3 = $data['break_end_time3_h'].':'.$data['break_end_time3_m'];
    } else {
      $baseTime->break_start_time3 = $baseTime->break_end_time3 = null;
    }
    if (!empty($data['break_start_time4_h'])) {
      $baseTime->break_start_time4 = $data['break_start_time4_h'].':'.$data['break_start_time4_m'];
      $baseTime->break_end_time4 = $data['break_end_time4_h'].':'.$data['break_end_time4_m'];
    } else {
      $baseTime->break_start_time4 = $baseTime->break_end_time4 = null;
    }
    if (!empty($data['break_start_time5_h'])) {
      $baseTime->break_start_time5 = $data['break_start_time5_h'].':'.$data['break_start_time5_m'];
      $baseTime->break_end_time5 = $data['break_end_time5_h'].':'.$data['break_end_time5_m'];
    } else {
      $baseTime->break_start_time5 = $baseTime->break_end_time5 = null;
    }
    if (!empty($data['break_start_time6_h'])) {
      $baseTime->break_start_time6 = $data['break_start_time6_h'].':'.$data['break_start_time6_m'];
      $baseTime->break_end_time6 = $data['break_end_time6_h'].':'.$data['break_end_time6_m'];
    } else {
      $baseTime->break_start_time6 = $baseTime->break_end_time6 = null;
    }
    $baseTime->save();
    return $baseTime;
  }

  private function addRole(User $user, $roleId) {
    $role = Role::findById($roleId);
    $user->assignRole($role->name);
  }

  private function updateRole(User $user, $roleId) {
    $role = Role::findById($roleId);
    $user->syncRoles($role->name);
  }

  private function createInitBaseTimeData() {
    $data = config('common.default_base_time');
    return $data;
  }

  private function getNextBaseTimeNumber($userId) {
    $baseTime = BaseTime::where('user_id', $userId)
      ->orderBy('number', 'desc')
      ->first();

    $nextBaseTimeNumber = empty($baseTime) ? 1 : $baseTime->number+1;

    return $nextBaseTimeNumber;
  }

}

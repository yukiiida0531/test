<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Carbon\Carbon;
use App\GroupCompany;
use App\Leave;
use App\HolidayWebreq;
use App\User;
use App\Dept;
use WebRequestService;

class LeaveService
{
  public function getEmptyLeave() {
    return new Leave;
  }

  public function getLeave($id) {
    $leave = Leave::find($id);
    return $leave;
  }
  
  /**
   * 休業休職追加チェック
   *
   * @param array $data
   */
  public function addLeaveCheck($data) {
    $exists = $this->existsLeaveCheck($data);

    if ($exists) {
      return "L_001";
    }

    // 休暇申請登録チェック
    $exists = $this->existsHolidayWebReqCheck($data);

    if ($exists) {
      return "L_002";
    }

    return "OK";
  }
  /**
   * 休業休職更新チェック
   *
   * @param array $data
   */
  public function updateLeaveCheck($id,$data) {
    $exists = $this->existsLeaveCheck($data,$id);
    if ($exists) {
      return "L_001";
    }

    // 休暇申請登録チェック
    $exists = $this->existsHolidayWebReqCheck($data);
    if ($exists) {
      return "L_002";
    }

    return "OK";
  }
  public function deleteLeaveCheck($data) {
    return "OK";
  }
  
    // 休業申請期間重複チェック
    private function existsLeaveCheck($data,$id=null) {
    $startDate = $data['start_date'];
    $endDate = $data['end_date'];

    $model = Leave::where('user_id',$data['user_id']);
    if ($id) {
      $model = $model->where('id','<>',$id);
    }
    $model = $model->where(function($q) use ($startDate,$endDate) {
      $q->where(function($q) use ($startDate) {
        $q->where('start_date','<=',$startDate)
          ->where('end_date','>=',$startDate);
      })->orWhere(function($q) use ($endDate) {
        $q->where('start_date','<=',$endDate)
          ->where('end_date','>=',$endDate);
      });
    });
    $exists = $model->exists();
    return $exists;
  }

    // 休暇申請登録チェック
    private function existsHolidayWebReqCheck($data) {
    $startDate = $data['start_date'];
    $endDate = $data['end_date'];

    $exists = HolidayWebreq::where('user_id',$data['user_id'])
    ->where('start_date','<=',$endDate)
    ->where('end_date','>=',$startDate)
    ->exists();
    return $exists;
  }


  /**
   * 休業休職更新
   *
   * @param array $data
   */
  public function addLeave($data) {
    // モデル作成
    $leave = new Leave;
    $leave = $this->storeLeave($leave, $data);

    $result = WebRequestService::registerLeaveToDailyReport($data);

    return true;
  }
  public function updateLeave($id,$data) {
    // 
    $beforeLeave = $this->getLeave($id);
    $result = WebRequestService::updateLeaveToDailyReport($id,$beforeLeave,$data);

    $leave = $this->storeLeave($beforeLeave, $data);
    return $leave;
  }

  public function deleteLeave($id) {
    $leave = $this->getLeave($id);

    $startDate = new Carbon($leave->start_date);
    $endDate = new Carbon($leave->end_date);

    WebRequestService::removeLeaveFromDailyReport($leave->user_id,$startDate,$endDate);

    $leave->delete();
    return;
  }

  private function storeLeave(Leave $leave, $data) {
    $leave->user_id = $data['user_id'];
    $leave->leave_type = $data['leave_type'];
    $leave->start_date = $data['start_date'];
    $leave->end_date = $data['end_date'];
    $leave->start_date = $data['start_date'];
    $leave->note = $data['note'];
    $leave->save();
    return $leave;
  }

  /**
   * 休業休職一覧取得
   * @param  [type]  $data     [description]
   * @param  integer $pageSize [description]
   * @return [type]            [description]
   */
  public function getLeaves($data=null, $pageSize=0) {
    $model = Leave::orderBy('id','desc');

    if (isset($data['dept'])) {
      $model = $model->whereHas('User', function($q) use($data){
        $q->where('dept_id', (int)$data['dept']);
      });
    }
    
    if (isset($data['employee'])) {
      $model = $model->where('user_id', $data['employee']);
    }
    if (isset($data['leave_type'])) {
      $model = $model->where('leave_type', $data['leave_type']);
    }
    if (isset($data['date1'])) {
      $model = $model->whereDate('end_date', '>=', $data['date1']);
    }
    if (isset($data['date2'])) {
      $model = $model->whereDate('start_date', '<=', $data['date2']);
    }

    $model = $model->with('user');
    $leaves = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $leaves;
  }

}

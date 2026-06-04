<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Notifications\PasswordResetNotification;
use Carbon\Carbon;

class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'employee_code', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
      'password',
      'email_verified_at',
      'remember_token',
      'last_login_at',
      'deleted_at',
      'created_at',
      'updated_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

//    protected $primaryKey = 'id';
//    public $incrementing = false;
//    protected $keyType = 'string';

    protected $appends = ['name','is_remote'];

    // 独自定義プロパティ
    public function getNameAttribute()
    {
      return $this->last_name.' '.$this->first_name;
    }

    // 独自定義プロパティ
    public function getIsRemoteAttribute()
    {
      $today = Carbon::today()->format('Y-m-d');
      $isRemote = $this->hasMany('App\RemoteWebreq')
        ->where('user_id',$this->id)
        ->where('remote_date','=',$today)
        ->exists();
      return $isRemote;
    }

    // メソッド

    public function getAllSubordinates() {
      $allSubordinates = [];
      foreach($this->subordinates as $subordinate) {
        $allSubordinates[$subordinate->id] = $subordinate;
        $subSubOrdinates = $subordinate->getAllSubordinates();
        $allSubordinates += $subSubOrdinates;
      }
      return $allSubordinates;
    }

    public function getAllSubordinateIds() {
      $ids = [];
      $allSubordinates = $this->getAllSubordinates();
      foreach($allSubordinates as $subordinate) {
        $ids[] = $subordinate->id;
      }
      return $ids;
    }

    public function getAllBosses() {
      $allBosses = [];
      $user = $this;
      while(isset($user->boss_id)) {
        if (in_array($user->boss_id, array_keys($allBosses))) {
          break;
        }
        $allBosses[$user->boss_id] = $user->boss;
        $user = $user->boss;
      }
      return $allBosses;
    }

    public function getAllBossesToOfficer() {
      $allBossesToOfficer = [];
      $user = $this;
      while(isset($user->boss_id)) {
        if (in_array($user->boss_id, array_keys($allBossesToOfficer))) {
          break;
        }
        if ($user->flow_rank<=4) {
          break;
        }
        $allBossesToOfficer[$user->boss_id] = $user->boss;
        $user = $user->boss;
      }
      return $allBossesToOfficer;
    }

    public function baseTimes() {
      return $this->hasMany('App\BaseTime');
    }

    public function groupCompany() {
      return $this->belongsTo('App\GroupCompany');
    }

    public function dept() {
      return $this->belongsTo('App\Dept');
    }

    public function authority() {
      return $this->belongsTo('App\Authority');
    }

    public function companies() {
      return $this->hasMany('App\Company');
    }

    public function projectDetails() {
      return $this->hasMany('App\ProjectDetail', 'representative_id');
    }

    public function billingpics() {
      return $this->hasMany('App\ProjectDetail', 'billing_pic');
    }

    public function projectSupplier() {
      return $this->hasMany('App\ProjectSupplier');
    }

    public function projectTasks() {
      return $this->hasMany('App\ProjectTask');
    }

    public function subordinates() {
      return $this->hasMany('App\User', 'boss_id');
    }

    public function boss() {
      return $this->belongsTo('App\User', 'boss_id')->withTrashed()->withDefault();
    }

    public function holidayRequests() {
      return $this->hasMany('App\HolidayWebreq');
    }

    public function tardyRequests() {
      return $this->hasMany('App\TardyWebreq');
    }

    public function cardRequests() {
      return $this->hasMany('App\CardWebreq');
    }

    public function travelRequests() {
      return $this->hasMany('App\TravelWebreq');
    }

    public function remoteRequests() {
      return $this->hasMany('App\RemoteWebreq');
    }

    public function notices() {
      return $this->hasMany('App\Notice');
    }

    public function monthlyReports() {
      return $this->hasMany('App\MonthlyReport');
    }

    public function approved1monthlyReports() {
      return $this->hasMany('App\MonthlyReport', 'approval1_user_id');
    }

    public function approved2monthlyReports() {
      return $this->hasMany('App\MonthlyReport', 'approval2_user_id');
    }

    public function approved3monthlyReports() {
      return $this->hasMany('App\MonthlyReport', 'approval3_user_id');
    }

    public function approved4monthlyReports() {
      return $this->hasMany('App\MonthlyReport', 'approval4_user_id');
    }

    public function approved5monthlyReports() {
      return $this->hasMany('App\MonthlyReport', 'approval5_user_id');
    }

    public function attendances() {
      return $this->hasMany('App\Attendance');
    }

    public function approvalFlows() {
      return $this->hasMany('App\ApprovalFlow');
    }
    public function groupMembers() {
      return $this->hasMany('App\GroupMember');
    }
    public function leaves() {
      return $this->hasMany('App\Leave');
    }
    public function paidHolidays() {
      return $this->hasMany('App\PaidHoliday');
    }

    /**
     * パスワードリセット通知の送信をオーバーライド
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
      $this->notify(new PasswordResetNotification($this->name, $token));
    }
}

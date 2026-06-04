<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\User\PasswordStoreRequest;
use NoticeService;
use ProjectTaskService;
use ProjectService;
use ProjectBillService;
use WebRequestService;
use UserService;
use ApprovalService;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {
        Log::debug('home.index');

        $user = Auth::user();
        $role = $user->roles[0]->name;

        $notices = NoticeService::getCurrentNotices($user->id);
        $tasks = ProjectTaskService::searchDividedTasks(['pic' => $user->id]);
        $projects = ProjectService::getProjectsByProgress($user->id);
        $targetDate = $projects['targetDate'];
        $completeBills = ProjectBillService::getProjectBillsByAcceptanceDate($user->id);
        $bills = ProjectBillService::getProjectBillsByBillingDate($user->id,$targetDate);
        $webreqs = WebRequestService::getWebreqOfToday($user->id, $role);
        $results = ProjectTaskService::getMonthlyResults($user->id);
        $approvals = ApprovalService::getApprovalStatus($user->id);
        
        // セッションクリア
        $request->session()->forget('search');

        $data =  [
          'user' => $user,
          'notices' => $notices,
          'tasks' => $tasks,
          'projects' => $projects,
          'completeBills' => $completeBills,
          'bills' => $bills,
          'webreqs' => $webreqs,
          'results' => $results,
          'approvals' => $approvals,
        ];

        return view('home', $data);
    }

    /**
     * パスワード変更
     *
     * @return [type] [description]
     */
    public function editPassword() {
      Log::debug('home.editPassword');

      $user = Auth::user();

      $data = [
        'user' => $user,
      ];

      return view('auth.passwords.edit', $data);
    }

    /**
     * パスワード更新
     *
     * @param  PasswordStoreRequest $request [description]
     * @return [type]                        [description]
     */
    public function updatePassword(PasswordStoreRequest $request) {
      Log::debug('home.updatePassword');

      $user = Auth::user();

      DB::beginTransaction();
      try {
        $result = UserService::changePasswordCheck($user->id, $request->all());
        if (strcmp($result, "OK")!=0) {
          $error = $this->getError($result);
          return redirect()
            ->back()
            ->withErrors($error)
            ->withInput();
        }

        UserService::changePassword($user->id, $request->all());
        DB::commit();

      } catch (\Exception $e) {
        Log::error('home.updatePassword: transaction error', [$e->__toString()]);

        DB::rollback();
        return redirect()
          ->back()
          ->withErrors(__('messages.system_error'))
          ->withInput();
      }

      $request->session()->regenerateToken();

      $data = [
        'user' => $user,
      ];

      return view('auth.passwords.update', $data);
    }
}

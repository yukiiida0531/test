<?php

namespace App\Services;

use Carbon\Carbon;
use App\Notice;

class NoticeService
{
  public function getCurrentNotices($userId) {
    $today = Carbon::today()->format('Y-m-d');

    $notices = Notice::where(function ($q) use($today) {
          $q->where('started_date', '<=', $today)
              ->orWhereNull('started_date');
      })->where(function($q) use($today) {
          $q->where('ended_date', '>=', $today)
              ->orWhereNull('ended_date');
      })->where('is_stopped', false)
        ->where(function($q) use($userId) {
          $q->whereNull('dept_id')
            ->orWhereHas('dept', function($q) use($userId) {
              $q->whereHas('users', function($q) use($userId) {
                $q->where('id', $userId);
              });
            });
        })
        ->orderBy('started_date', 'desc')
        ->with(['user', 'dept'])
        ->get();

    return $notices;
  }

  public function getNotice($id) {
    $notice = Notice::with(['user', 'dept'])
      ->find($id);
    return $notice;
  }

  public function getNotices($userId, $pageSize=0) {
    $model = Notice::where('user_id', $userId)
      ->with(['user', 'dept']);
    $notices = $pageSize==0 ? $model->get() : $model->paginate($pageSize);
    return $notices;
  }

  public function addNotice($userId, $data) {
    $notice = new Notice;
    $notice->user_id = $userId;
    if ($data['dept'] == 'all') $data['dept'] = null;
    $this->storeNotice($notice, $data);
  }

  public function updateNotice($id, $data) {
    $notice = $this->getNotice($id);
    if ($data['dept'] == 'all') $data['dept'] = null;
    $this->storeNotice($notice, $data);
  }

  public function deleteNotice($id) {
    $notice = $this->getNotice($id);
    $notice->delete();
  }

  private function storeNotice(Notice $notice, $data) {
    $notice->dept_id = $data['dept'];
    $notice->title = $data['title'];
    $notice->text = $data['text'];
    $notice->started_date = $data['started_date'];
    $notice->ended_date = $data['ended_date'];
    $notice->is_stopped = isset($data['is_stopped']) && $data['is_stopped'];
    $notice->save();
    return $notice;
  }
}

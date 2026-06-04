<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Segment;
use App\DeptSegment;

class SegmentService
{

  public function getSegment($id) {
    $segment = Segment::find($id);
    return $segment;
  }

  public function getSegments() {
    $segments = Segment::orderBy('segment_order','asc')->orderBy('id','asc')->get();
    return $segments;
  }

  public function getSegmentsByDept($groupDeptIds,$segmentId=null) {
    $segmentIds = DeptSegment::whereIn('dept_id', $groupDeptIds)->pluck('segment_id');
    if ($segmentId) {
      $segments = Segment::whereIn('id',$segmentIds)->orWhere('id','=',$segmentId)->orderBy('deleted_at','asc')->orderBy('segment_order','asc')->orderBy('id','asc')->withTrashed()->get();
    } else {
      $segments = Segment::whereIn('id',$segmentIds)->orderBy('segment_order','asc')->orderBy('id','asc')->get();
    }
    return $segments;
  }
  
  public function getSegmentsList() {
    $segments = Segment::orderBy('deleted_at','asc')->orderBy('segment_order','asc')->orderBy('id','asc')->withTrashed()->get();
    return $segments;
  }

  public function searchSegments($data, $pageSize=0) {
    $model = Segment::orderBy('id', 'asc')->withTrashed();
    if (isset($data['segment_id'])) {
      $model = $model->where('id', $data['segment_id']);
    }

    if (isset($data['segment_name'])) {
      $segmentName = $data['segment_name'];
      $model = $model->where('segment_name','like',"%{$segmentName}%")
                     ->orWhere('segment_full_name','like',"%{$segmentName}%");
    }

    if ($data['is_enabled']==1) {
      $model = $model->whereNull('deleted_at');
    } else if ($data['is_enabled']==2) {
      $model = $model->whereNotNull('deleted_at');
    }

    $segments = $pageSize==0 ? $model->get() : $model->paginate($pageSize);

    return $segments;
  }

  /**
   * セグメント追加チェック
   *
   * @param array $data
   */
  public function addSegmentCheck($data) {
    $segmentId = $data['segment_id'];
    $segment = Segment::where('id','=',$segmentId)->withTrashed()->exists();

    // 部署IDが登録済みか判定
    if ($segment) {
      return 'P_AD1';
    }

    return 'OK';
  }


  public function addSegment($data) {
    $segment = new Segment;
    $segment->id = $data['segment_id'];
    $segment = $this->storeSegment($segment, $data);
    return $segment;
  }

  public function updateSegment($id, $data) {
    $segment = $this->getSegment($id);
    $segment = $this->storeSegment($segment, $data);
    return $segment;
  }

  public  function deleteSegment($id) {
    $segment = $this->getSegment($id);
    $segment->delete();
  }

  private function storeSegment(Segment $segment, $data) {
    $segment->segment_name = $data['segment_name'];
    $segment->segment_full_name = $data['segment_full_name'];
    $segment->segment_order = isset($data['segment_order']) ? $data['segment_order'] : $data['segment_id'];
    $segment->save();
    return $segment;
  }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Segment;
use App\DeptSegment;

class DeptSegmentService
{

  public function getDeptSegment($deptId,$segmentId) {
    $deptSegment = DeptSegment::where('segment_id','=',(int)$segmentId)
                              ->where('dept_id','=',$deptId)
                              ->first();
    return $deptSegment;
  }

  /*
  * 部署別セグメントの検索
  */
  public function searchDeptSegments($data, $pageSize=0) {
    $deptId= (int)$data['dept_id'];

    $model = Segment::leftJoin('dept_segments', function($q) use ($deptId) {
      $q->on('segments.id', '=', 'dept_segments.segment_id')
        ->where('dept_segments.dept_id', '=', $deptId);
      })
      ->select('segments.*','dept_segments.is_enabled')
      ->orderBy('segment_order','asc')
      ->orderBy('id','asc');

    $segments = $pageSize==0 ? $model->get() : $model->paginate($pageSize);

    return $segments;
  }

  /*
  * 部署別セグメントの更新
  */
  public function updateDeptSegmentList($data) {
    isset($data['segment_id']) ? $count = count($data['segment_id']) : $count = 0;

    $deptId = $data['dept_id'];

    for($i=0;$i<$count;$i++){
      $segmentId = $data['segment_id'][$i];
      $deptSegment = $this->getDeptSegment($deptId,$segmentId);
      $isEnabled = $data['isEnabled'][$i];

      if($isEnabled) {
        if (!$deptSegment) {
          $deptSegment = New DeptSegment;
          $deptSegment->segment_id = $segmentId;
          $deptSegment->dept_id = $deptId;
        }
        $deptSegment->is_enabled = 1;
        $deptSegment->save();
      } else {
        if ($deptSegment) {
          $deptSegment->forceDelete();
        }
      }
    }
  }
}

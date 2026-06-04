<table>
  <thead>
  <tr>
    <th width="10" style="border: 1px solid #000000;">年月</th>
    <th width="13" style="border: 1px solid #000000;">担当者</th>
    <th width="5" style="border: 1px solid #000000;">会社</th>
    <th width="12" style="border: 1px solid #000000;">コード</th>
    <th width="50" style="border: 1px solid #000000;">件名</th>
    <th width="9" style="border: 1px solid #000000;">集計CD</th>
    <th width="10" style="border: 1px solid #000000;">集計時間</th>
    <th width="25" style="border: 1px solid #000000;">取引先</th>
    <th width="10" style="border: 1px solid #000000;">請求種別</th>
  </tr>
  </thead>
  <tbody>
  @foreach($tasks as $task)
  @php
      $projectDetail = $task->projectDetail;
      $project = $projectDetail->project;
      $user = $task->user;
    @endphp
    @foreach($months as $month)
    @php
      $hour = $task->getWorkingHourByMonth($month['year'], $month['month']);
      if ($hour==0) continue;
    @endphp
    <tr>
      <td style="border: 1px solid #000000;">{{$month['year'].'/'.str_pad($month['month'], 2, 0, STR_PAD_LEFT)}}</td>
      <td style="border: 1px solid #000000;">{{$user->name}}</td>
      <td style="border: 1px solid #000000;">{{$project->group_company_id}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->full_id}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->subject}}</td>
      <td style="border: 1px solid #000000;">{{$project->id}}</td>
      <td style="border: 1px solid #000000;" data-format="#,##0.00">{{$hour}}</td>
      <td style="border: 1px solid #000000;">{{$project->company->abbreviation}}</td>
      <td style="border: 1px solid #000000;">{{config('common.bill_type')[$project->bill_type]}}</td>
    </tr>
    @endforeach
  @endforeach
  </tbody>
</table>

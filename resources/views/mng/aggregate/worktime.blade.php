<table>
  <thead>
  <tr>
    <th style="border: 1px solid #000000;">年月日</th>
    <th style="border: 1px solid #000000;">年月</th>
    <th style="border: 1px solid #000000;">所属会社</th>
    <th style="border: 1px solid #000000;">所属部署</th>
    <th style="border: 1px solid #000000;">社員番号</th>
    <th style="border: 1px solid #000000;">担当者</th>
    <th style="border: 1px solid #000000;">売上会社</th>
    <th style="border: 1px solid #000000;">売上区分</th>
    <th style="border: 1px solid #000000;">売上サブ区分</th>
    <th style="border: 1px solid #000000;">取引先ID</th>
    <th style="border: 1px solid #000000;">取引先</th>
    <th style="border: 1px solid #000000;">プロジェクトID</th>
    <th style="border: 1px solid #000000;">枝番</th>
    <th style="border: 1px solid #000000;">件名</th>
    <th style="border: 1px solid #000000;">作業内容</th>
    <th style="border: 1px solid #000000;">作業時間</th>
    <th style="border: 1px solid #000000;">進捗率</th>
    <th style="border: 1px solid #000000;">請求種別</th>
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
      $workTimes = $task->getWorkingTimes($month['year'], $month['month']);
    @endphp
    @foreach($workTimes as $workTime)
    @php
      $dateYYMM = (new Carbon\Carbon($workTime->worked_date))->format('ym');
    @endphp
    <tr>
      <td style="border: 1px solid #000000;">{{$workTime->worked_date}}</td>
      <td style="border: 1px solid #000000;">{{$dateYYMM}}</td>
      <td style="border: 1px solid #000000;">{{$user->groupCompany->name}}</td>
      <td style="border: 1px solid #000000;">{{$user->dept->name}}</td>
      <td style="border: 1px solid #000000;">{{$user->employee_code}}</td>
      <td style="border: 1px solid #000000;">{{$user->name}}</td>
      <td style="border: 1px solid #000000;">{{$project->groupCompany->name}}</td>
      <td style="border: 1px solid #000000;">{{$project->salesDomain->name}}</td>
      <td style="border: 1px solid #000000;">{{$project->salesDivision->name}}</td>
      <td style="border: 1px solid #000000;">{{$project->company_id}}</td>
      <td style="border: 1px solid #000000;">{{$project->company->name}}</td>
      <td style="border: 1px solid #000000;">{{$project->id}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->detail_number}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->subject}}</td>
      <td style="border: 1px solid #000000;">{{$task->task->name}}</td>
      <td style="border: 1px solid #000000;">{{$workTime->working_time}}</td>
      <td style="border: 1px solid #000000;">{{$workTime->progress_rate}}</td>
      <td style="border: 1px solid #000000;">{{config('common.bill_type')[$project->bill_type]}}</td>
    </tr>
    @endforeach
    @endforeach
  @endforeach
  </tbody>
</table>

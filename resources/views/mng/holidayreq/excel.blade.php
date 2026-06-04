<table>
  <thead>
  <tr>
    <th width="8" style="border: 1px solid #000000;">状態</th>
    <th width="12" style="border: 1px solid #000000;">管理コード</th>
    <th width="20" style="border: 1px solid #000000;">社員名</th>
    <th width="11" style="border: 1px solid #000000;">申請内容</th>
    <th width="35" style="border: 1px solid #000000;">取得期間</th>
    <th width="50" style="border: 1px solid #000000;">事由</th>
  </tr>
  </thead>
  <tbody>
  @foreach ($webreqs as $request)
    <tr>
      <td style="border: 1px solid #000000;">@if($request->is_deleted) 取消 @else 有効 @endif</td>
      <td style="border: 1px solid #000000;">{{$request->code}}</td>
      @php
        $user = $request->user;
        $startTime = $endTime = '';
        if ($request->class == 2 ||$request->class == 3) {
          $startTime = ' '.$request->start_time;
          $endTime = ' '.$request->end_time;
        }
        $type = config('common.holiday_type')[$request->type]['name'];
        if ($type == '欠勤') $type = '欠勤届';
        $userName = $user->last_name.'　'.$user->first_name;
      @endphp
      <td style="border: 1px solid #000000;">{{$user->group_company_id}} {{$user->employee_code}} {{$user->name}}</td>
      <td style="border: 1px solid #000000;">{{$type}}</td>
      <td style="border: 1px solid #000000;">{{$request->start_date}}{{$startTime}} ～ {{$request->end_date}}{{$endTime}}</td>
      <td style="border: 1px solid #000000;">{{$request->note}}</td>
    </tr>
  @endforeach
  </tbody>
</table>

<table>
  <thead>
  <tr>
    <th width="8" style="border: 1px solid #000000;">状態</th>
    <th width="12" style="border: 1px solid #000000;">管理コード</th>
    <th width="8" style="border: 1px solid #000000;">区分</th>
    <th width="11" style="border: 1px solid #000000;">申請日</th>
    <th width="20" style="border: 1px solid #000000;">社員名</th>
    <th width="11" style="border: 1px solid #000000;">勤務日</th>
    <th width="50" style="border: 1px solid #000000;">備考</th>
  </tr>
  </thead>
  <tbody>
  @foreach ($webreqs as $request)
    <tr>
      <td style="border: 1px solid #000000;">@if($request->is_deleted) 取消 @else 有効 @endif</td>
      <td style="border: 1px solid #000000;">{{$request->code}}</td>
      <td style="border: 1px solid #000000;">@if($request->request_type==1) 申請 @else 修正 @endif</td>
      <td style="border: 1px solid #000000;">{{$request->request_date}}</td>
      <td style="border: 1px solid #000000;">{{$request->user->group_company_id}} {{$request->user->employee_code}} {{$request->user->name}}</td>
      <td style="border: 1px solid #000000;">{{$request->remote_date}}</td>
      <td style="border: 1px solid #000000;">{{$request->note}}</td>
    </tr>
  @endforeach
  </tbody>
</table>

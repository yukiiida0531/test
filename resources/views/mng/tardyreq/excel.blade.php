<table>
  <thead>
  <tr>
    <th width="8" style="border: 1px solid #000000;">状態</th>
    <th width="12" style="border: 1px solid #000000;">管理コード</th>
    <th width="20" style="border: 1px solid #000000;">社員名</th>
    <th width="7" style="border: 1px solid #000000;">公私</th>
    <th width="10" style="border: 1px solid #000000;">申請内容</th>
    <th width="11" style="border: 1px solid #000000;">取得日</th>
    <th width="15" style="border: 1px solid #000000;">取得期間</th>
    <th width="50" style="border: 1px solid #000000;">事由</th>
  </tr>
  </thead>
  <tbody>
  @foreach ($webreqs as $request)
    <tr>
      <td style="border: 1px solid #000000;">@if($request->is_deleted) 取消 @else 有効 @endif</td>
      <td style="border: 1px solid #000000;">{{$request->code}}</td>
      <td style="border: 1px solid #000000;">{{$request->user->group_company_id}} {{$request->user->employee_code}} {{$request->user->name}}</td>
      <td style="border: 1px solid #000000;">{{config('common.public_and_private_type')[$request->public_type]}}</td>
      <td style="border: 1px solid #000000;">{{config('common.tardy_type')[$request->type]}}</td>
      <td style="border: 1px solid #000000;">{{$request->date}}</td>
      <td style="border: 1px solid #000000;">{{$request->start_time}} ～ {{$request->end_time}}</td>
      <td style="border: 1px solid #000000;">{{$request->note}}</td>
    </tr>
  @endforeach
  </tbody>
</table>

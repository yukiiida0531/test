<table>
  <thead>
  <tr style="background-color:#E7E6E6">
  <th width="10" style="border: 1px solid #000000;background-color:#E7E6E6">管理番号</th>
  <th width="10" style="border: 1px solid #000000;background-color:#E7E6E6">社員CD</th>
  <th width="20" style="border: 1px solid #000000;background-color:#E7E6E6">社員名</th>
    <th width="20" style="border: 1px solid #000000;background-color:#E7E6E6">所属部署</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">区分</th>
    <th width="13" style="border: 1px solid #000000;background-color:#E7E6E6">開始日</th>
    <th width="13" style="border: 1px solid #000000;background-color:#E7E6E6">終了日</th>
    <th width="10" style="border: 1px solid #000000;background-color:#E7E6E6">日数</th>
    <th width="50" style="border: 1px solid #000000;background-color:#E7E6E6">事由</th>
  </tr>
  </thead>
  <tbody>
  @foreach ($leaves as $leave)
  <tr>
    <td style="border: 1px solid #000000;">{{$leave->id}}</td>
    <td style="border: 1px solid #000000;">{{$leave->user->employee_code}}</td>
    <td style="border: 1px solid #000000;">{{$leave->user->name}}</td>
    <td style="border: 1px solid #000000;">{{$leave->user->dept->name}}</td>
    <td style="border: 1px solid #000000;">{{config('common.leave_type')[$leave->leave_type]['name']}}</td>
    <td style="border: 1px solid #000000;">{{$leave->start_date}}</td>
    <td style="border: 1px solid #000000;">{{$leave->end_date}}</td>
    <td style="border: 1px solid #000000;">{{$leave->days}}</td>
    <td style="border: 1px solid #000000;">{{$leave->note}}</td>
  </tr>
  @endforeach
  </tbody>
</table>

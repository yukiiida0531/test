<table>
  <thead>
  <tr style="background-color:#E7E6E6">
    <th width="10" style="border: 1px solid #000000;background-color:#E7E6E6">社員CD</th>
    <th width="20" style="border: 1px solid #000000;background-color:#E7E6E6">社員名</th>
    <th width="20" style="border: 1px solid #000000;background-color:#E7E6E6">所属部署</th>
    <th width="20" style="border: 1px solid #000000;background-color:#E7E6E6">所属会社</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">付与日</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">勤続月数</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">付与日数</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">前期繰越</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">期首日数</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">消化日数</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">残り日数</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">時効予定</th>
    <th width="15" style="border: 1px solid #000000;background-color:#E7E6E6">繰越予定</th>
  </tr>
  </thead>
  <tbody>
  @foreach ($paidHolidays as $paidHoliday)
  <tr>
    <td style="border: 1px solid #000000;">{{$paidHoliday->user->employee_code}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->user->name}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->user->dept->name}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->user->groupCompany->name}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->granted_date}}</td>
    <td style="border: 1px solid #000000;text-align:right">{{$paidHoliday->months}}ヶ月</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->granted_days}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->carryover_days}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->beginning_days}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->used_days}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->left_days}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->lost_days}}</td>
    <td style="border: 1px solid #000000;">{{$paidHoliday->next_carryover_days}}</td>
  </tr>
  @endforeach
  </tbody>
</table>

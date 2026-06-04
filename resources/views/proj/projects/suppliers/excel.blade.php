<table>
  <thead>
  <tr>
    <th width="9" style="border: 1px solid #000000;">コード</th>
    <th width="5" style="border: 1px solid #000000;">枝番</th>
    <th width="18" style="border: 1px solid #000000;">売上会社</th>
    <th width="18" style="border: 1px solid #000000;">部門</th>
    <th width="13" style="border: 1px solid #000000;">大区分</th>
    <th width="13" style="border: 1px solid #000000;">小区分</th>
    <th width="6" style="border: 1px solid #000000;">進捗</th>
    <th width="15" style="border: 1px solid #000000;">請求項番</th>
    <th width="30" style="border: 1px solid #000000;">件名</th>
    <th width="18" style="border: 1px solid #000000;">受注先</th>
    <th width="20" style="border: 1px solid #000000;">発注先</th>
    <th width="15" style="border: 1px solid #000000;">担当者</th>
    <th width="15" style="border: 1px solid #000000;">発注予算</th>
    <th width="11" style="border: 1px solid #000000;">支払予定日</th>
    <th width="15" style="border: 1px solid #000000;">支払状態</th>
  </tr>
  </thead>
  <tbody>
    @foreach ($projectSuppliers as $projectSupplier)
    @php
      $projectDetail = $projectSupplier->projectDetail;
    @endphp
    <tr>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->id}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->detail_number}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->groupCompany->name}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->representative->dept->name}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->salesDomain->name}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->salesDivision->name}}</td>
      <td style="border: 1px solid #000000; background-color:{{config('common.progress_color')[$projectDetail->progress]}};">{{config('common.progress')[$projectDetail->progress]}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->billing_number}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->subject}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->company->abbreviation}}</td>
      <td style="border: 1px solid #000000;">{{$projectSupplier->company->abbreviation}}</td>
      <td style="border: 1px solid #000000;">{{$projectSupplier->user->name}}</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectSupplier->order_price}}</td>
      <td style="border: 1px solid #000000;">{{$projectSupplier->payment_date}}</td>
      <td style="border: 1px solid #000000; background-color:{{config('common.payment_status_color')[$projectSupplier->payment_status]}};">{{config('common.paymentStatus')[$projectSupplier->payment_status]}}</td>
    </tr>
    @endforeach
    <tr>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td style="text-align: right;">計</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(M2:M{{count($projectSuppliers)+1}})</td>
      <td></td>
      <td></td>
    </tr>
  </tbody>
</table>

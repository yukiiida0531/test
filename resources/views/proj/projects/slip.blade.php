<table>
  <tr>
    <td width="20">■作業項番</td>
    <td width="20"></td>
    <td width="6"></td>
    <td width="20"></td>
    <td width="6"></td>
  </tr>""
  <tr>
    <td></td>
    <td>{{$projectDetail->full_id}}</td>
  </tr>
  <tr>
    <td>■請求項番</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->billing_number}}</td>
  </tr>
  <tr>
    <td>■売上会社</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->project->groupCompany->name}}</td>
  </tr>
  <tr>
    <td>■売上区分</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->project->salesDomain->name}}</td>
  </tr>
  <tr>
    <td>■売上サブ区分</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->project->salesDivision->name}}</td>
  </tr>
  <tr>
    <td>■件名</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->subject}}</td>
  </tr>
  <tr>
    <td>■期間</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->started_date}}</td>
    <td>～</td>
    <td>{{$projectDetail->acceptance_date}}</td>
  </tr>
  <tr>
    <td>■取引先情報</td>
  </tr>
  <tr>
    <td></td>
    <td>取引先名</td>
    <td>{{$projectDetail->project->company->name}}</td>
  </tr>
  <tr>
    <td></td>
    <td>受注先担当者</td>
    <td>{{$projectDetail->client_pic}}</td>
  </tr>
  <tr>
    <td></td>
    <td>支払条件</td>
    <td>{{$projectDetail->cut_off_day}}日締め/{{$projectDetail->payment_term}}ヵ月後 {{$projectDetail->payment_day}}日支払</td>
  </tr>
  <tr>
    <td>■責任者</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->representative->name}}</td>
  </tr>
  <tr>
    <td>■弊社担当者</td>
  </tr>
  @foreach($projectDetail->projectTasks as $task)
  <tr>
    <td></td>
    <td>{{$task->task->name}}</td>
    <td align="left">{{$task->user->employee_code}}</td>
    <td>{{$task->user->name}}</td>
  </tr>
  @endforeach
  <tr>
    <td></td>
  </tr>
  <tr>
    <td>■見積情報(税抜)</td>
  </tr>
  @php
    $quotationList = [];
    foreach($projectDetail->project->projectDetails as $detail) {
      foreach($detail->projectQuotations as $quotation) {
        $confirmed = $detail->confirmed_quotation_id == $quotation->id;
        $dataset = ['quotation' => $quotation, 'confirmed' => $confirmed];
        $quotationList[] = $dataset;
      }
    }
  @endphp
  @foreach($quotationList as $quotation)
  <tr>
    <td></td>
    <td>{{$quotation['quotation']->projectDetail->full_id}}</td>
    <td>-{{sprintf('%02d', $quotation['quotation']->quotation_number)}}</td>
    <td align="right">{{number_format($quotation['quotation']->quoted_price)}}</td>
    <td>円</td>
    <td>{{$quotation['confirmed'] ? '確定' : ''}}</td>
  </tr>
  @endforeach
  <tr>
    <td></td>
  </tr>
  <tr>
    <td>■請求情報</td>
  </tr>
  @foreach($projectDetail->project->projectDetails as $detail)
  @if ($detail->projectBill->exists)
  <tr>
    <td></td>
    <td>{{$detail->full_id}}</td>
    <td>-01</td>
    <td align="right">{{number_format($detail->projectBill->billing_price)}}</td>
    <td>円</td>
    <td>{{$detail->projectBill->billing_date}}作成{{$detail->parent_id!="" ? '（繰越分）' : ''}}</td>
  </tr>
  @endif
  @endforeach
  <tr>
    <td></td>
  </tr>
  <tr>
    <td>■請求金額</td>
  </tr>
  <tr>
    <td></td>
    <td align="right">{{$projectDetail->projectBill->exists ? number_format($projectDetail->projectBill->billing_price) : ''}}</td>
    <td>円</td>
  </tr>
  <tr>
    <td>■消費税</td>
  </tr>
  <tr>
    <td></td>
    <td align="right">{{$projectDetail->projectBill->exists ? number_format($projectDetail->projectBill->tax) : ''}}</td>
    <td>円</td>
  </tr>
  <tr>
    <td>■請求合計</td>
  </tr>
  <tr>
    <td></td>
    @php
      $total = $projectDetail->projectBill->exists ? number_format($projectDetail->projectBill->billing_price + $projectDetail->projectBill->tax) : '';
    @endphp
    <td align="right">{{$total}}</td>
    <td>円</td>
  </tr>
  <tr>
    <td>■粗利</td>
  </tr>
  <tr>
    <td></td>
    @php
      $orderTotal = 0;
      foreach($projectDetail->projectSuppliers as $supplier) {
        $orderTotal += $supplier->order_price;
      }
      $grossProfit = $projectDetail->projectBill->exists ? number_format($projectDetail->projectBill->billing_price - $orderTotal) : '';
    @endphp
    <td align="right">{{$grossProfit}}</td>
    <td>円</td>
  </tr>
  <tr>
    <td>■請求日</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->billing_date}}</td>
  </tr>
  <tr>
    <td>■入金予定日</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->planned_deposit_date}}</td>
  </tr>
  <tr>
    <td>■請求書発送日</td>
  </tr>
  <tr>
    <td></td>
    <td>{{$projectDetail->bill_sent_date}}</td>
  </tr>
  <tr>
    <td>■発注先</td>
  </tr>
  @foreach($projectDetail->projectSuppliers as $supplier)
  <tr>
    <td></td>
    <td>発注先名{{$supplier->supplier_number}}</td>
    <td>{{$supplier->company->name}}</td>
    <td></td>
  </tr>
  <tr>
    <td></td>
    <td>発注予算{{$supplier->supplier_number}}(税抜)</td>
    <td></td>
    <td align="right">{{isset($supplier->order_price) ? number_format($supplier->order_price) : ''}}</td>
    <td>円</td>
  </tr>
  <tr>
    <td></td>
    <td>発注備考{{$supplier->supplier_number}}</td>
    <td></td>
    <td></td>
  </tr>
  @endforeach
</table>

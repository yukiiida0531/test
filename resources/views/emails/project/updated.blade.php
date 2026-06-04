<html>
    <head>
        <title>プロジェクトが更新されました</title>
    </head>
    <body>
※社内申請システムから自動送信されたメールです。<br>
<br>
以下の内容のとおり、プロジェクト情報を更新致しました。<br>
<br>
<table>
  <tr>
    <td style="white-space:nowrap;width:110px">売上会社</td>
    <td>{{$current->project->groupCompany->name}}</td>
  </tr>
  <tr>
    <td>セグメント</td>
    <td>@isset($current->project->segment->segment_name){{$current->project->segment->segment_name}}@endisset @if($current->project->segment_id != $beforeProject->segment_id) ← @isset($beforeProject->segment->segment_name){{$beforeProject->segment->segment_name}}@endisset @endif</td>
  </tr>
  <tr>
    <td>売上区分</td>
    <td>{{$domains[$current->project->sales_domain_id]['domain_name']}} @if($current->project->sales_domain_id != $beforeProject->sales_domain_id) ← {{$domains[$beforeProject->sales_domain_id]['domain_name']}} @endif</td>
  </tr>
  <tr>
    <td style="white-space:nowrap">売上サブ区分</td>
    @php
      $beforeSub = $currentSub = '';
      foreach($domains[$beforeProject->sales_domain_id]['divisions'] as $division) {
        if ($beforeProject->sales_division_id == $division['division_id']) {
          $beforeSub = $division['division_name'];
          break;
        }
      }
      foreach($domains[$current->project->sales_domain_id]['divisions'] as $division) {
        if ($current->project->sales_division_id == $division['division_id']) {
          $currentSub = $division['division_name'];
          break;
        }
      }
    @endphp
    <td>{{$currentSub}} @if($currentSub != $beforeSub) ← {{$beforeSub}} @endif</td>
  </tr>
  <tr>
     <td>請区分</td>
     <td>{{isset($current->project->contract_type) ? config('common.contract_type')[$current->project->contract_type] : ''}} @if($current->project->contract_type != $beforeProject->contract_type) ← {{isset($beforeProject->contract_type) ? config('common.contract_type')[$beforeProject->contract_type] : ''}} @endif</td>
  </tr>
  <tr>
    <td>作業項番</td>
    <td>{{$current->full_id}}</td>
  </tr>
  <tr>
    <td>受注先</td>
    <td>{{sprintf('%05d', $current->project->company_id)}} {{$current->project->company->name}} @if($current->project->company_id != $before->project->company_id) ← {{$before->project->company_id}} {{$before->project->company->name}} @endif</td>
  </tr>
   <tr>
     <td>受注先担当者</td>
     <td>{{$current->client_pic}} @if($current->client_pic != $before->client_pic) ← {{$before->client_pic}} @endif</td>
  </tr>
   <tr>
     <td>件名</td>
     <td><a href="{{url('/proj/projects/'.$current->project->id.'/'.$current->detail_number.'/edit')}}">{{$current->subject}}</a> @if($current->subject != $before->subject) ← {{$before->subject}} @endif</td>
  </tr>
   <tr>
     <td>作業内容</td>
     <td>{{$current->work_description}} @if($current->work_description != $before->work_description) ← {{$before->work_description}} @endif</td>
  </tr>
   <tr>
     <td>注文書番号</td>
     <td>{{$current->order_number}}　@if($current->order_number != $before->order_number) ← {{$before->order_number}} @endif</td>
  </tr>
   <tr>
     <td>進捗</td>
     <td>{{config('common.progress')[$current->progress]}}　@if($current->progress != $before->progress) ← {{config('common.progress')[$before->progress]}} @endif</td>
  </tr>
   <tr>
     <td>請求状態</td>
     <td>{{config('common.billStatus')[$current->bill_status]}} @if($current->bill_status != $before->bill_status) ← {{config('common.billStatus')[$before->bill_status]}} @endif</td>
  </tr>
   <tr>
     <td>受注確定日</td>
     <td>{{$current->order_date}}　@if($current->order_date != $before->order_date) ← {{$before->order_date}} @endif</td>
  </tr>
   <tr>
     <td>責任者</td>
     <td>{{$current->representative->name}} @if($current->representative_id != $before->representative_id) ← {{$before->representative->name}} @endif</td>
  </tr>
   @foreach($current->projectTasks as $task)
   <tr>
     <td>弊社担当者{{$task->task_number}}</td>
     <td>{{$task->user->name}}</td>
  </tr>
   @endforeach
   <tr>
     <td>開始日</td>
     <td>{{$current->started_date}} @if($current->started_date != $before->started_date) ← {{$before->started_date}} @endif</td>
  </tr>
   <tr>
     <td>検収予定日</td>
     <td>{{$current->acceptance_date}}　@if($current->acceptance_date != $before->acceptance_date) ← {{$before->acceptance_date}} @endif</td>
  </tr>
   <tr>
     <td>見積金額</td>
     @php
      $currentQuotedPrice = (isset($current->confirmedQuotation)) ? number_format($current->confirmedQuotation->quoted_price) : '';
      $beforeQuotedPrice = (isset($before->confirmedQuotation)) ? number_format($before->confirmedQuotation->quoted_price) : '';
     @endphp`
     <td>{{$currentQuotedPrice}}円 @if($current->confirmedQuotation->quoted_price != $before->confirmedQuotation->quoted_price) ← {{$beforeQuotedPrice}}円 @endif</td>
  </tr>
   <tr>
     <td>請求金額</td>
     @php
      $currentBillingPrice = (isset($current->projectBill)) ? number_format($current->projectBill->billing_price) : '';
      $beforeBillingPrice = (isset($before->projectBill)) ? number_format($before->projectBill->billing_price) : '';
     @endphp`
     <td>{{$currentBillingPrice}}円 @if($current->projectBill->billing_price != $before->projectBill->billing_price) ← {{$beforeBillingPrice}}円 @endif</td>
  </tr>
   <tr>
     <td>消費税</td>
     @php
      $currentTax = (isset($current->projectBill)) ? number_format($current->projectBill->tax) : '';
      $beforeTax = (isset($before->projectBill)) ? number_format($before->projectBill->tax) : '';
     @endphp`
     <td>{{$currentTax}}円 @if($current->projectBill->tax != $before->projectBill->tax) ← {{$beforeTax}}円 @endif</td>
  </tr>
   <tr>
     <td>請求合計</td>
     @php
      $currentTotal = (isset($current->projectBill)) ? number_format($current->projectBill->total) : '';
      $beforeTotal = (isset($before->projectBill)) ? number_format($before->projectBill->total) : '';
     @endphp`
     <td>{{$currentTotal}}円 @if($current->projectBill->total != $before->projectBill->total) ← {{$beforeTotal}}円 @endif</td>
  </tr>
   @foreach($current->projectSuppliers as $supplier)
   <tr>
     <td>発注先{{$supplier->supplier_number}}</td>
     <td>{{$supplier->company->name}}</td>
  </tr>
   <tr>
     <td>発注予算{{$supplier->supplier_number}}</td>
     <td>{{number_format($supplier->order_price)}}円</td>
  </tr>
   <tr>
     <td>支払予定日{{$supplier->supplier_number}}</td>
     <td>{{$supplier->payment_date}}</td>
  </tr>
   <tr>
     <td>支払状態{{$supplier->supplier_number}}</td>
     <td>{{config('common.paymentStatus')[$supplier->payment_status]}}</td>
  </tr>
  @endforeach
   <tr>
     <td>請求日</td>
     <td>{{$current->billing_date}} @if($current->billing_date != $before->billing_date) ← {{$before->billing_date}} @endif</td>
  </tr>
  <tr>
    <td>請求書発送日</td>
    <td>{{$current->bill_sent_date}} @if($current->bill_sent_date != $before->bill_sent_date) ← {{$before->bill_sent_date}} @endif</td>
  </tr>
   <tr>
     <td>入金予定日</td>
     <td>{{$current->planned_deposit_date}} @if($current->planned_deposit_date != $before->planned_deposit_date) ← {{$before->planned_deposit_date}} @endif</td>
  </tr>
   <tr>
     <td>入金額</td>
     @php
      $currentDepositPrice = (isset($current->deposit_price)) ? number_format($current->deposit_price) : '';
      $beforeDepositPrice = (isset($before->deposit_price)) ? number_format($before->deposit_price) : '';
     @endphp`
     <td>{{$current->deposit_price}}円 @if($current->deposit_price != $before->deposit_price) ← {{$beforeDepositPrice}}円 @endif</td>
  </tr>
   <tr>
     <td>手数料</td>
     @php
      $currentHandlingFee = (isset($current->handling_fee)) ? number_format($current->handling_fee) : '';
      $beforeHandlingFee = (isset($before->handling_fee)) ? number_format($before->handling_fee) : '';
     @endphp`
     <td>{{$currentHandlingFee}}円 @if($current->handling_fee != $before->handling_fee) ← {{$beforeHandlingFee}}円 @endif</td>
  </tr>
   <tr>
     <td>請求項番</td>
     <td>{{$current->billing_number}} @if($current->billing_number != $before->billing_number) ← {{$before->billing_number}} @endif</td>
  </tr>
   <tr>
     <td>備考</td>
     <td>{{$current->note}} @if($current->note != $before->note) ← {{$before->note}} @endif</td>
  </tr>
</table>
<br>
以上、宜しくお願い致します。<br>
<br>
  </body>
</html>

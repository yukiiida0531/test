<table>
  <thead>
  <tr>
    <th width="9" style="border: 1px solid #000000;">コード</th>
    <th width="5" style="border: 1px solid #000000;">枝番</th>
    <th width="18" style="border: 1px solid #000000;">売上会社</th>
    <th width="18" style="border: 1px solid #000000;">部門</th>
    <th width="13" style="border: 1px solid #000000;">セグメント</th>
    <th width="13" style="border: 1px solid #000000;">大区分</th>
    <th width="13" style="border: 1px solid #000000;">小区分</th>
    <th width="10" style="border: 1px solid #000000;">請区分</th>
    <th width="10" style="border: 1px solid #000000;">請求種別</th>
    <th width="6" style="border: 1px solid #000000;">進捗</th>
    <th width="15" style="border: 1px solid #000000;">請求項番</th>
    <th width="30" style="border: 1px solid #000000;">件名</th>
    <th width="18" style="border: 1px solid #000000;">受注先</th>
    <th width="20" style="border: 1px solid #000000;">作業内容</th>
    <th width="15" style="border: 1px solid #000000;">責任者</th>
    <th width="15" style="border: 1px solid #000000;">請求担当者</th>
    <th width="25" style="border: 1px solid #000000;">担当者</th>
    <th width="11" style="border: 1px solid #000000;">開始日</th>
    <th width="11" style="border: 1px solid #000000;">検収予定日</th>
    <th width="6" style="border: 1px solid #000000;">検収予定日YYMM</th>
    <th width="10" style="border: 1px solid #000000;">見積金額</th>
    <th width="18" style="border: 1px solid #000000;">注文書番号</th>
    <th width="10" style="border: 1px solid #000000;">請求状態</th>
    <th width="11" style="border: 1px solid #000000;">請求日</th>
    <th width="6" style="border: 1px solid #000000;">請求日YYMM</th>
    <th width="11" style="border: 1px solid #000000;">請求書発送日</th>
    <th width="10" style="border: 1px solid #000000;">請求金額</th>
    <th width="10" style="border: 1px solid #000000;">消費税</th>
    <th width="10" style="border: 1px solid #000000;">請求合計</th>
    <th width="11" style="border: 1px solid #000000;">入金予定日</th>
    <th width="11" style="border: 1px solid #000000;">入金日</th>
    <th width="10" style="border: 1px solid #000000;">入金額</th>
    <th width="10" style="border: 1px solid #000000;">手数料</th>
    <th width="50" style="border: 1px solid #000000;">備考</th>
    <th width="10" style="border: 1px solid #000000;">合計請求書No</th>
    <th width="15" style="border: 1px solid #000000;">書類授受方法</th>
  </tr>
  </thead>
  <tbody>
    @foreach ($projectDetails as $projectDetail)
    <tr>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->id}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->detail_number}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->groupCompany->name}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->dept->name}}</td>
      <td style="border: 1px solid #000000;">{{isset($projectDetail->project->segment->segment_name) ? $projectDetail->project->segment->segment_name : ''}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->salesDomain->name}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->salesDivision->name}}</td>
      <td style="border: 1px solid #000000;">{{isset($projectDetail->project->contract_type) ? config('common.contract_type')[$projectDetail->project->contract_type] : ''}}</td>
      <td style="border: 1px solid #000000;">{{isset($projectDetail->project->bill_type) ? config('common.bill_type')[$projectDetail->project->bill_type] : ''}}</td>
      <td style="border: 1px solid #000000; background-color:{{config('common.progress_color')[$projectDetail->progress]}};">{{config('common.progress')[$projectDetail->progress]}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->billing_number}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->subject}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->project->company->abbreviation}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->work_description}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->representative->name}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->billingpic->name}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->getPics()}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->started_date}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->acceptance_date}}</td>
      @php
        $acceptanceDateYYMM = "";
        if (isset($projectDetail->acceptance_date)) {
          $acceptanceDateYYMM = (new Carbon\Carbon($projectDetail->acceptance_date))->format('ym');
        }
        $billingDateYYMM = "";
        if (isset($projectDetail->billing_date)) {
          $billingDateYYMM = (new Carbon\Carbon($projectDetail->billing_date))->format('ym');
        }
      
      @endphp
      <td style="border: 1px solid #000000;">{{$acceptanceDateYYMM}}</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->confirmedQuotation->quoted_price}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->order_number}}</td>
      <td style="border: 1px solid #000000; background-color:{{config('common.bill_status_color')[$projectDetail->bill_status]}};">{{config('common.billStatus')[$projectDetail->bill_status]}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->billing_date}}</td>
      <td style="border: 1px solid #000000;">{{$billingDateYYMM}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->bill_sent_date}}</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->projectBill->billing_price}}</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->projectBill->tax}}</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->projectBill->total}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->planned_deposit_date}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->deposit_date}}</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->deposit_price}}</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->handling_fee}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->note}}</td>
      <td style="border: 1px solid #000000;">{{$projectDetail->projectBill->projectTotalBill->total_bill_code}}</td>
      @php
        $bindName=$comma="";
        if (isset($projectDetail->delivery_method)) {
          $deliveryMethod = explode(",",$projectDetail->delivery_method);
          foreach ($deliveryMethod as $key) {
            if (isset(config('common.delivery_method')[$key])) {
              $bindName = $bindName.$comma.config('common.delivery_method')[$key];
              $comma=",";
            }
          }
        }
      @endphp
      <td style="border: 1px solid #000000;">{{$bindName}}</td>

    </tr>
    @endforeach
    @php
        $lastRow = count($projectDetails)+1;
    @endphp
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
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td>商談</td>
      <td></td>
      <td style="border: 1px solid #000000;">=SUMIF(J2:J{{$lastRow}}, "商談", U2:U{{$lastRow}})</td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td style="text-align: right;">計</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(AA2:AA{{$lastRow}})</td>
      <td style="text-align: right;">計</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(AC2:AC{{$lastRow}})</td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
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
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td>見積</td>
      <td></td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUMIF(J2:J{{$lastRow}}, "見積", U2:U{{$lastRow}})</td>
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
      <td></td>
      <td></td>
      <td></td>
      <td></td>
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
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td>受注</td>
      <td></td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUMIF(J2:J{{$lastRow}}, "受注", U2:U{{$lastRow}})</td>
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
      <td></td>
      <td></td>
      <td></td>
      <td></td>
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
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td>完了</td>
      <td></td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUMIF(J2:J{{$lastRow}}, "完了", U2:U{{$lastRow}})</td>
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
      <td></td>
      <td></td>
      <td></td>
      <td></td>
    </tr>
  </tbody>
</table>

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
    <th width="20" style="border: 1px solid #000000;">作業内容</th>
    <th width="15" style="border: 1px solid #000000;">責任者</th>
    <th width="25" style="border: 1px solid #000000;">担当者</th>
    <th width="11" style="border: 1px solid #000000;">開始日</th>
    <th width="11" style="border: 1px solid #000000;">検収予定日</th>
    <th width="6" style="border: 1px solid #000000;">検収予定日YYMM</th>
    <th width="10" style="border: 1px solid #000000;">見積金額</th>
    <th width="18" style="border: 1px solid #000000;">注文書番号</th>
    <th width="10" style="border: 1px solid #000000;">請求状態</th>
    <th width="11" style="border: 1px solid #000000;">請求日</th>
    <th width="11" style="border: 1px solid #000000;">請求書発送日</th>
    <th width="10" style="border: 1px solid #000000;">請求金額</th>
    <th width="10" style="border: 1px solid #000000;">消費税</th>
    <th width="10" style="border: 1px solid #000000;">請求合計</th>
    <th width="11" style="border: 1px solid #000000;">入金予定日</th>
    <th width="11" style="border: 1px solid #000000;">入金日</th>
    <th width="10" style="border: 1px solid #000000;">入金額</th>
    <th width="10" style="border: 1px solid #000000;">手数料</th>
    <th width="10" style="border: 1px solid #000000;">入金残</th>
    <th width="15" style="border: 1px solid #000000;">振込先</th>
    <th width="25" style="border: 1px solid #000000;">コメント</th>
    <th width="50" style="border: 1px solid #000000;">備考</th>
  </tr>
  </thead>
  <tbody>
    @foreach ($projectDetails as $projectDetail)
      @php
        if (!empty($projectDetail->parent_id)) {
           $fontColor = "color: #ff0000;";
        } else { 
           $fontColor = "";
        }
        $clientName = isset($projectDetail->client_name) ? $projectDetail->client_name : $projectDetail->project->company->name ;
      @endphp
    <tr>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->project->id}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->detail_number}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->project->groupCompany->name}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->dept->name}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->project->salesDomain->name}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->project->salesDivision->name}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}} background-color:{{config('common.progress_color')[$projectDetail->progress]}};">{{config('common.progress')[$projectDetail->progress]}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->billing_number}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->subject}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$clientName}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->work_description}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->representative->name}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->getPics()}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->started_date}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->acceptance_date}}</td>
      @php
        $acceptanceDateYYMM = "";
        if (isset($projectDetail->acceptance_date)) {
          $acceptanceDateYYMM = (new Carbon\Carbon($projectDetail->acceptance_date))->format('ym');
        }
      @endphp
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$acceptanceDateYYMM}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}" data-format="#,#0">{{$projectDetail->confirmedQuotation->quoted_price}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->order_number}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}} background-color:{{config('common.bill_status_color')[$projectDetail->bill_status]}};">{{config('common.billStatus')[$projectDetail->bill_status]}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->projectBill->billing_date}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->bill_sent_date}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}" data-format="#,#0">{{$projectDetail->parent_id!="" ? 0 : $projectDetail->projectBill->billing_price}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}" data-format="#,#0">{{$projectDetail->parent_id!="" ? 0 : $projectDetail->projectBill->tax}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}" data-format="#,#0">{{$projectDetail->parent_id!="" ? 0 : $projectDetail->projectBill->total}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->planned_deposit_date}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->deposit_date}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}" data-format="#,#0">{{$projectDetail->deposit_price}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}" data-format="#,#0">{{$projectDetail->handling_fee}}</td>
      @php $childDepositPrice = 0; $notDeposited = ''; @endphp
      @if ($projectDetail->child_id!="")
            @php $childId = $projectDetail->child_id; @endphp
            @while ($childId!="")
            @php
            $childDepositPrice += intval($projectDetail->getprojectdetail($childId)->deposit_price);
            $childId = $projectDetail->getprojectdetail($childId)->child_id;
            @endphp
            @endwhile
      @endif
      @if ($projectDetail->deposit_date!="")
        @if($projectDetail->actual_transfer_to=='30'&&$projectDetail->deposit_price==0&&$projectDetail->handling_fee>0)
          @php $notDeposited = $projectDetail->projectBill->total; @endphp
        @else
          @php $notDeposited = $projectDetail->projectBill->total-$projectDetail->deposit_price-$projectDetail->handling_fee-$childDepositPrice; @endphp 
        @endif
      @endif
      <td style="border: 1px solid #000000; {{$fontColor}}" data-format="#,#0">{{$notDeposited}}</td>
      @php
      $bindName = "";$comma="";
      if (in_array($projectDetail->bill_status,[3,31])) {
        foreach (config('common.transfer_to') as $index =>$value) {
          if ($index==$projectDetail->actual_transfer_to) {
            $bindName = $value['bind_name'];
          }
        }
      } else {
        $transferTo = explode(",",$projectDetail->transfer_to);
        foreach ($transferTo as $value) {
          $bindName = $bindName.$comma.config('common.transfer_to')[$value]['bind_name'];
          $comma=",";
        }
      }
      @endphp
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$bindName}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->deposit_note}}</td>
      <td style="border: 1px solid #000000; {{$fontColor}}">{{$projectDetail->note}}</td>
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
      <td></td>
      <td></td>
      <td></td>
      <td>商談</td>
      <td></td>
      <td style="border: 1px solid #000000;">=SUMIF(G2:G{{count($projectDetails)+1}}, "商談", Q2:Q64)</td>
      <td></td>
      <td></td>
      <td></td>
      <td style="text-align: right;">計</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(V2:V{{count($projectDetails)+1}})</td>
      <td style="text-align: right;">計</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(X2:X{{count($projectDetails)+1}})</td>
      <td></td>
      <td style="text-align: right;">計</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(AA2:AA{{count($projectDetails)+1}})</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(AB2:AB{{count($projectDetails)+1}})</td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUM(AC2:AC{{count($projectDetails)+1}})</td>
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
      <td>見積</td>
      <td></td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUMIF(G2:G{{count($projectDetails)+1}}, "見積", Q2:Q64)</td>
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
      <td>受注</td>
      <td></td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUMIF(G2:G{{count($projectDetails)+1}}, "受注", Q2:Q64)</td>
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
      <td>完了</td>
      <td></td>
      <td style="border: 1px solid #000000;" data-format="#,#0">=SUMIF(G2:G{{count($projectDetails)+1}}, "完了", Q2:Q64)</td>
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

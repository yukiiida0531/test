<table>
  <thead style="text-align:center">
  <tr>
    <th width="6" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">年</th>
    <th width="6" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">月</th>
    <th width="9" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">稟議No</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">起案日</th>
    <th width="6" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">会社</th>
    <th width="13" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">コード</th>
    <th width="17" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">部門</th>
    <th width="10" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">区分</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">起案者</th>
    <th width="30" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">受注先</th>
    <th width="30" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">件名</th>
    <th width="30" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">エンドユーザー</th>
    <th width="25" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">ドメイン</th>
    <th width="12" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">サービス種類</th>
    <th width="30" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">管理会社</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">契約開始</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">契約終了</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">税抜金額</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">消費税</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">税込金額</th>
    <th width="12" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">支払予定日</th>
    <th width="13" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">支払方法</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">売上金額</th>
    <th width="12" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">入金予定日</th>
    <th width="10" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">状況</th>
    <th width="50" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">備考</th>
  </tr>
  </thead>
  <tbody>
    @php $oldApprovalId = $bgColor = ''; @endphp
    @foreach ($suppliers as $supplier)
      @php
        if ($supplier->approval_id!=$oldApprovalId) {
            if ($bgColor == '') {
                $bgColor = 'background-color:#e5f2ff';
            } else {
                $bgColor='';
            }
            $oldApprovalId=$supplier->approval_id;
        }
      @endphp
    <tr>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->approval->year}}</td>
      @php
        $month = substr($supplier->approval->drafting_date,5,2);
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$month}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->approval->approval_code}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->approval->drafting_date}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->approval->group_company_id}}</td>
      @php
				$projectId = isset($supplier->approval->projectDetail->project_id) ? $supplier->approval->projectDetail->full_id : '' ;
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$projectId}}</td>
      <td style="border: 1px solid #000000;text-align:left;{{$bgColor}}">{{$supplier->approval->dept->name}}</td>
      @php
        $updateStatus = '';
        $applicationClass = isset(config('common.application_class')[$supplier->approval->application_class]) ? config('common.application_class')[$supplier->approval->application_class] : '';
        $serviceClass = isset(config('common.service_class')[$supplier->service_class]) ? config('common.service_class')[$supplier->service_class] : '';
        $serviceClass = isset($supplier->service_class_others) ? $serviceClass.'('.$supplier->service_class_others.')' : $serviceClass; 
        $paymentMethod = isset(config('common.payment_method')[$supplier->payment_method]) ? config('common.payment_method')[$supplier->payment_method] : '';

        $updateStatus = isset($supplier->approval->approvalServerInfo->next_approval_id) ? '済' : '' ;
        if ($updateStatus=='') {
          $updateStatus = $supplier->approval->approvalServerInfo->stop_update==1 ? 'なし' : '' ;
        } else {
          $updateStatus = $supplier->approval->approvalServerInfo->stop_update==1 ? $updateStatus.'/なし' : $updateStatus ;
        }
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$applicationClass}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->approval->voter->nickname}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$supplier->approval->projectDetail->project->company->name}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$supplier->approval->subject}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$supplier->approval->approvalClient->customer_name}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$supplier->approval->approvalClient->domain}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$serviceClass}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$supplier->supplier_name}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->term_start_date}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->term_end_date}}</td>
      <td style="border: 1px solid #000000;text-align:right;{{$bgColor}}" data-format="#,#0">{{$supplier->price_without_tax}}</td>
      <td style="border: 1px solid #000000;text-align:right;{{$bgColor}}" data-format="#,#0">{{$supplier->tax}}</td>
      <td style="border: 1px solid #000000;text-align:right;{{$bgColor}}" data-format="#,#0">{{$supplier->price_with_tax}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->payment_date}}</td>
      <td style="border: 1px solid #000000;text-align:left;{{$bgColor}}">{{$paymentMethod}}</td>
      <td style="border: 1px solid #000000;text-align:right;{{$bgColor}}" data-format="#,#0">{{$supplier->sales_amount}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$supplier->planned_deposit_date}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$updateStatus}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$supplier->approval->approvalServerInfo->special_notes}}</td>
    </tr>
    @endforeach
  </tbody>
</table>

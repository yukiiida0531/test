<table>
  <thead style="text-align:center">
  <tr>
    <th width="6" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">年</th>
    <th width="6" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">月</th>
    <th width="9" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">稟議No</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">起案日</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">修正日</th>
    <th width="6" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">会社</th>
    <th width="15" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">プロジェクト</th>
    <th width="17" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">部門</th>
    <th width="13" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">種類</th>
    <th width="15" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">区分</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">起案者</th>
    <th width="30" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">取引先</th>
    <th width="30" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">件名</th>
    <th width="20" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">ドメイン</th>
    <th width="12" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">金額(税別)</th>
    <th width="10" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">消費税</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">決裁日</th>
    <th width="11" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">決裁者</th>
    <th colspan="2" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">現在ステータス</th>
    <th colspan="2" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">次のステータス</th>
    <th width="6" style="border: 1px solid #000000;text-align:center;background-color:#ebf1de;">発注</th>
  </tr>
  </thead>
  <tbody>
    @foreach ($approvals as $approval)
    @php
    $bgColor = in_array($approval->approvalState->current_status,[19,39]) ? 'background-color:#e5e5e5' : '' ;
    @endphp
    <tr>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->year}}</td>
      @php

        $month = isset($approval->modification_date) ? substr($approval->modification_date,5,2) : substr($approval->drafting_date,5,2);
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$month}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->approval_code}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->drafting_date}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->modification_date}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->group_company_id}}</td>
      @php
				$projectId = isset($approval->projectDetail->project_id) ? $approval->projectDetail->full_id : '' ;
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$projectId}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->dept->name}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{config('common.application_type')[$approval->application_type]['name']}}</td>
      @php
        $applicationClass = isset(config('common.application_class')[$approval->application_class]) ? config('common.application_class')[$approval->application_class] : '';
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$applicationClass}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->voter->nickname}}</td>
      @php
      if ($approval->application_type == 5) {
        $supplierName = isset($approval->approvalCompany->company_name) ? $approval->approvalCompany->company_name : '';
				$totalPriceWithoutTax = '';
				$totalTax = '';
			} else {
        $totalPriceWithoutTax = $approval->total_price_without_tax;
				$totalTax = $approval->total_tax;

        if ($approval->application_type == 2) {
          $supplierName = isset($approval->firstApprovalSupplier->supplier_name) ? $approval->firstApprovalSupplier->supplier_name : '';
        } else if (isset(($approval->projectDetail->project->company->name))) {
          $supplierName = $approval->projectDetail->project->company->name;
        } else if ($approval->firstApprovalSupplier->company_id == config('common.sundry_company_id')) {
          $prefix = config('common.sundry_prefix');
          $supplierName = $prefix.$approval->firstApprovalSupplier->supplier_name;
        } else {
          $supplierName = $approval->firstApprovalSupplier->supplier_name;
        }
        if ($approval->application_type == 4&&$approval->application_class!=10) {
          $supplierName = '-';
        }
      }
			@endphp
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$supplierName}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$approval->subject}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}">{{$approval->approvalClient->domain}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}" data-format="#,#0">{{$totalPriceWithoutTax}}</td>
      <td style="border: 1px solid #000000;{{$bgColor}}" data-format="#,#0">{{$totalTax}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$approval->decided_date}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}" data-format="#,#0">{{$approval->decider->nickname}}</td>
      @php
        if (isset($approval->decided_date)) {
          $currentStatus = $currentUser = $nextStatus = $nextUser = '';
        } else {
          $currentStatus = config('common.flow_status')[$approval->approvalState->current_status];
          $currentUser = isset($approval->approvalState->currentUser->nickname) ? $approval->approvalState->currentUser->nickname : '';
          $nextStatus = ($approval->approvalState->next_status>0) ? config('common.flow_status')[$approval->approvalState->next_status] : '' ;
          $nextUser = isset($approval->approvalState->nextUser->nickname) ? $approval->approvalState->nextUser->nickname : '';
        }
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$currentStatus}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$currentUser}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$nextStatus}}</td>
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$nextUser}}</td>
      @php
        if ($approval->ordered===1) {
          $orderedText = '済';
        } else {
          $orderedText = '－';
        }
      @endphp
      <td style="border: 1px solid #000000;text-align:center;{{$bgColor}}">{{$orderedText}}</td>
    </tr>
    @endforeach
  </tbody>
</table>

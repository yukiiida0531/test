<table>
  <thead>
  <tr>
    <th width="5" style="border: 1px solid #000000;">会社</th>
    <th width="20" style="border: 1px solid #000000;">部門</th>
    <th width="30" style="border: 1px solid #000000;">取引先</th>
    <th width="12" style="border: 1px solid #000000;">PJ</th>
    <th width="6" style="border: 1px solid #000000;">枝番</th>
    <th width="10" style="border: 1px solid #000000;">開始年月</th>
    <th width="10" style="border: 1px solid #000000;">検収予定</th>
    <th width="10" style="border: 1px solid #000000;">請区分</th>
    <th width="6" style="border: 1px solid #000000;">合/明</th>
    <th width="10" style="border: 1px solid #000000;">見積金額</th>
    <th width="10" style="border: 1px solid #000000;">売上年月</th>
    <th width="10" style="border: 1px solid #000000;">請求金額</th>
    <th width="25" style="border: 1px solid #000000;">仕入先</th>
    <th width="10" style="border: 1px solid #000000;">仕入金額</th>
    <th width="15" style="border: 1px solid #000000;">個人</th>
    <th width="10" style="border: 1px solid #000000;">人件費</th>
    <th width="10" style="border: 1px solid #000000;">タスク</th>
    <th width="10" style="border: 1px solid #000000;">粗利</th>
    <th width="6" style="border: 1px solid #000000;">進捗</th>
  </tr>
  </thead>
  <tbody>
  @php  $rowNum = 1; @endphp
  @foreach($projectDetails as $projectDetail)
    @if ($projectDetail->parent_id == '')
      @php
        $groupCompany = $projectDetail->project->group_company_id;
        $dept = $projectDetail->dept->name;
        $company = $projectDetail->project->company->name;
        $projectId = $projectDetail->project_id;
        $detailNumber = $projectDetail->detail_number;
        $startedDate = isset($projectDetail->started_date) ? (new Carbon\Carbon($projectDetail->started_date))->format('y/m') : '';
        $acceptanceDate = isset($projectDetail->acceptance_date) ? (new Carbon\Carbon($projectDetail->acceptance_date))->format('y/m') : '';
        $quotedPrice = $projectDetail->confirmedQuotation->quoted_price;
        $billingDate = isset($projectDetail->billing_date) ? (new Carbon\Carbon($projectDetail->billing_date))->format('y/m') : '';
        $billingPrice = $projectDetail->projectBill->billing_price;
      
        $rowNum++;
      @endphp
      <tr>
        <td style="border: 1px solid #000000;">{{$groupCompany}}</td>
        <td style="border: 1px solid #000000;">{{$dept}}</td>
        <td style="border: 1px solid #000000;">{{$company}}</td>
        <td style="border: 1px solid #000000;">{{$projectId}}</td>
        <td style="border: 1px solid #000000;">{{$detailNumber}}</td>
        <td style="border: 1px solid #000000;">{{$startedDate}}</td>
        <td style="border: 1px solid #000000;">{{$acceptanceDate}}</td>
        <td style="border: 1px solid #000000;">{{isset($projectDetail->project->contract_type) ? config('common.contract_type')[$projectDetail->project->contract_type] : ''}}</td>
        <td style="border: 1px solid #000000;">合計</td>
        <td style="border: 1px solid #000000;" data-format="#,#0">{{$quotedPrice}}</td>
        <td style="border: 1px solid #000000;">{{$billingDate}}</td>
        <td style="border: 1px solid #000000;" data-format="#,#0">{{$billingPrice}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->getSupplierCost()}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectDetail->getTaskCost()}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;" data-format="#,#0">=L{{$rowNum}}-N{{$rowNum}}-P{{$rowNum}}</td>
        <td style="border: 1px solid #000000; background-color:{{config('common.progress_color')[$projectDetail->progress]}};">{{config('common.progress')[$projectDetail->progress]}}</td>
       </tr>
      @foreach($projectDetail->projectSuppliers as $projectSupplier)
        @php
          $supplier = $projectSupplier->company->name;
          $rowNum++;
        @endphp
      <tr>
        <td style="border: 1px solid #000000;">{{$groupCompany}}</td>
        <td style="border: 1px solid #000000;">{{$dept}}</td>
        <td style="border: 1px solid #000000;">{{$company}}</td>
        <td style="border: 1px solid #000000;">{{$projectId}}</td>
        <td style="border: 1px solid #000000;">{{$detailNumber}}</td>
        <td style="border: 1px solid #000000;">{{$startedDate}}</td>
        <td style="border: 1px solid #000000;">{{$acceptanceDate}}</td>
        <td style="border: 1px solid #000000;">{{isset($projectDetail->project->contract_type) ? config('common.contract_type')[$projectDetail->project->contract_type] : ''}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;">{{$billingDate}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;">{{$supplier}}</td>
        <td style="border: 1px solid #000000;" data-format="#,#0">{{$projectSupplier->order_price}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;" data-format="#,#0">=L{{$rowNum}}-N{{$rowNum}}-P{{$rowNum}}</td>
        <td style="border: 1px solid #000000; background-color:{{config('common.progress_color')[$projectDetail->progress]}};">{{config('common.progress')[$projectDetail->progress]}}</td>
       </tr>
      @endforeach
      @foreach($projectDetail->projectTasks as $projectTask)
        @php
          $user = $projectTask->user->name;
          $workingTime = $projectTask->getTotalWorkingTime();
          $workingHour = round( $workingTime/60, 1);
          $taskCost = round($projectTask->cost * $workingTime / 480);
          $rowNum++;
        @endphp
      <tr>
        <td style="border: 1px solid #000000;">{{$groupCompany}}</td>
        <td style="border: 1px solid #000000;">{{$dept}}</td>
        <td style="border: 1px solid #000000;">{{$company}}</td>
        <td style="border: 1px solid #000000;">{{$projectId}}</td>
        <td style="border: 1px solid #000000;">{{$detailNumber}}</td>
        <td style="border: 1px solid #000000;">{{$startedDate}}</td>
        <td style="border: 1px solid #000000;">{{$acceptanceDate}}</td>
        <td style="border: 1px solid #000000;">{{isset($projectDetail->project->contract_type) ? config('common.contract_type')[$projectDetail->project->contract_type] : ''}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;">{{$billingDate}}</td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;"></td>
        <td style="border: 1px solid #000000;">{{$user}}</td>
        <td style="border: 1px solid #000000;" data-format="#,#0">{{$taskCost}}</td>
        <td style="border: 1px solid #000000;" data-format="0.0">{{$workingHour}}</td>
        <td style="border: 1px solid #000000;" data-format="#,#0">=L{{$rowNum}}-N{{$rowNum}}-P{{$rowNum}}</td>
        <td style="border: 1px solid #000000; background-color:{{config('common.progress_color')[$projectDetail->progress]}};">{{config('common.progress')[$projectDetail->progress]}}</td>
       </tr>
      @endforeach
    @endif
  @endforeach
  </tbody>
</table>

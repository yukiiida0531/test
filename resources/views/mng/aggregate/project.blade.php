<table>
  @php
    $column = [
      'A', 'B','C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 
      'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ',
    ]; 
    $totalColumn = count($months) + 7;
    $unitPriceColumn = count($months) + 8;
    $totalPriceColumn = count($months) + 9;
    $preMonth = 7;
    $postMonth = 6;

    $progresses = [9, 8, 2, 1, 4];

    $row = 1;

    $companyIds = [];
    $companyName = '';
    foreach($projects as $project) {
      if (!in_array($project->company_id, $companyIds)) {
        $companyIds[] = $project->company_id;
        $companyName .= $project->company->name.', ';
      }
    }
    $companyName = rtrim($companyName, ', ');
  @endphp

  @if(isset($projects[0]))

  <tr>
    <td>{{$companyName}}</td>
  </tr>
  @php
    $row++;
  @endphp
  <tr>
    <td width="7" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">区分</td>
    <td width="9" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">集計CD</td>
    <td width="50" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">内容</td>
    <td width="15" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">担当者</td>
    <td width="10" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">見積</td>
    <td width="10" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">外注費</td>
    <td width="10" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">前期残高</td>

    @foreach($months as $month)
    <td width="10" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">{{$month['year']}}/{{$month['month']}}</td>
    @endforeach

    <td width="10" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">計</td>
    <td width="10" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">単価</td>
    <td width="10" style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">金額</td>
  </tr>
  @php
    $row++;

    $projectIds = [];
  @endphp

  @foreach($progresses as $progress)
  @foreach($projects as $pindex => $project)
    @php
      $existProgress = false;
      foreach($project->projectDetails as $detail) {
        if ($detail->progress == $progress) {
          $existProgress = true;
          break;
        }
      }
    @endphp
    @if ($existProgress)
    @php
      $quotedPrice = $project->getTotalQuotedPrice();
      $supplierCost = $project->getTotalSupplierCost();

      $disp = false;
      if (!in_array($project->id, $projectIds)) {
        $projectIds[] = $project->id;
        $disp = true;
      }
    @endphp
    <tr>
      <td style="border: 1px solid #000000;">{{config('common.progress')[$progress]}}</td>
      <td style="border: 1px solid #000000;">{{$project->id}}</td>
      <td style="border: 1px solid #000000;">{{$project->projectDetails[0]->subject}}</td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;" data-format="#,#0">@if($disp) {{$quotedPrice==0 ? '' : $quotedPrice}} @endif</td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0"></td>

      @foreach($months as $month)
      @php
        $billingPrice = $project->getBillingPrice($month['year'], $month['month'], $progress);
        $price = $billingPrice==0 ? '' : $billingPrice;
      @endphp

      <td width="10" style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$progress==4 ? '' : $price}}</td>
      @endforeach
      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
      @endphp

      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$sum}}</td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$sum}}</td>
    </tr>
    @php
    $row++;
    @endphp
<!-- 2021/06 ここから発注先明細追加 -->
    @php
      $suppliers = $project->getSupplier();
    @endphp
    @foreach($suppliers as $companyId => $supplier)
      @php
      $eachSupplierCost = $project->getEachTotalSupplierCost($companyId);
      @endphp
    <tr>
      <td style="border: 1px solid #000000;">仕入</td>
      <td style="border: 1px solid #000000;color:#BFBFBF">{{$project->id}}</td>
      <td style="border: 1px solid #000000;color:#BFBFBF">{{$project->projectDetails[0]->subject}}</td>
      <td style="border: 1px solid #000000;">{{$supplier['abbreviation']}}</td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">@if($disp) {{$eachSupplierCost==0 ? '' : -$eachSupplierCost}} @endif</td>
      <td style="border: 1px solid #000000;"></td>
      @foreach($months as $month)
      @php
        $supplierCost = $project->getEachSupplierCost($month['year'], $month['month'], $progress, $companyId);
        $price = $supplierCost==0 ? '' : -$supplierCost;
      @endphp
      <td width="10" style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$progress==4 ? '' : $price}}</td>
      @endforeach
      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
      @endphp
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$sum}}</td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$sum}}</td>
    </tr>
    @php
    $row++;
    @endphp
    @endforeach
<!-- 2021/06 ここまで発注先明細追加 -->
    @endif
  @endforeach
 
    @if ($progress == 1)
    @for($i=0; $i<5; $i++)
    <tr>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;" data-format="#,#0"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0"></td>

      @foreach($months as $month)
      <td width="10" style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0"></td>
      @endforeach

      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
      @endphp

      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$sum}}</td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$sum}}</td>
    </tr>
    @php
    $row++;
    @endphp
    @endfor
    @endif

  @endforeach

  <tr>
    @php
      $totalQuotedPrice = '=SUM(E3:E'.($row-1).')';
      $totalSupplierCost = '=SUM(F3:F'.($row-1).')';
      $totalBalance = '=SUM(G3:G'.($row-1).')';
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">小計</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$totalQuotedPrice}}</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$totalSupplierCost}}</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$totalBalance}}</td>

      @foreach($months as $mindex => $month)
      @php
        $billingPrice = '=SUM('.$column[$preMonth+$mindex].'3:'.$column[$preMonth+$mindex].($row-1).')';
      @endphp
      <td width="10" style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$billingPrice}}</td>
      @endforeach

      @php
        $totalBillingPrice = '=SUM('.$column[$totalColumn].'3:'.$column[$totalColumn].($row-1).')';
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$totalBillingPrice}}</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$totalBillingPrice}}</td>
    </tr>
    @php
    $row++;
    @endphp
    <tr>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">累計</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      @php
        $value = '=G'.($row-1);
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$value}}</td>

      @foreach($months as $mindex => $month)
      @php
        $preBillingPrice = $column[$preMonth+$mindex-1].$row;
        $currentBillingPrice = $column[$preMonth+$mindex].($row-1);
        $value = '='.$preBillingPrice.'+'.$currentBillingPrice;
      @endphp
      <td width="10" style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$value}}</td>
      @endforeach

      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
    </tr>
    @php
    $row++;
    $hourRow = $row;
    @endphp

    <!-- ここから時間 -->

    @php
      $userTimes = [];
    @endphp

    @foreach($projects as $pindex => $project)
    <tr>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;">{{$project->id}}</td>
      <td style="border: 1px solid #000000;">{{$project->projectDetails[0]->subject}}</td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;"data-format="0.0"></td>

      @foreach($months as $month)
      <td width="10" style="border: 1px solid #000000;"></td>
      @endforeach

      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
        $total = '='.$column[$totalColumn].$row.'*'.$column[$unitPriceColumn].$row;
      @endphp

      <td style="border: 1px solid #000000;" data-format="0.0">{{$sum}}</td>
      <td style="border: 1px solid #000000;" data-format="0,0"></td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$total}}</td>
    </tr>
    @php
    $row++;
    @endphp

    @php
      $pics = $project->getPic();
    @endphp
    @foreach($pics as $userId => $user)
    @php
      if (!isset($userTimes[$userId])) {
        $userTimes[$userId] = [];
        $userTimes[$userId]['cost'] = config('common.cost_rank')[$user['cost_rank']]['cost'];
        $userTimes[$userId]['name'] = $user['name'];
        $userTimes[$userId]['time'] = [];
      }
    @endphp
    <tr>
      <td style="border: 1px solid #000000;">人件費</td>
      <td style="border: 1px solid #000000;color:#BFBFBF">{{$project->id}}</td>
      <td style="border: 1px solid #000000;color:#BFBFBF">{{$project->projectDetails[0]->subject}}</td>
      <td style="border: 1px solid #000000;">{{$user['name']}}</td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;" data-format="0.0"></td>

      @foreach($months as $index => $month)
      @php
        $workingHour = $project->getWorkingHour($month['year'], $month['month'], $userId);
        
        if (!isset($userTimes[$userId]['time'][$index])) {
          $userTimes[$userId]['time'][$index] = 0;
        }
        $userTimes[$userId]['time'][$index] += $workingHour;
      @endphp
      <td width="10" style="border: 1px solid #000000;" data-format="0.0">{{$workingHour==0 ? '' : $workingHour}}</td>
      @endforeach

      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
        $total = '='.$column[$totalColumn].$row.'*'.$column[$unitPriceColumn].$row;
      @endphp

      <td style="border: 1px solid #000000;" data-format="0.0">{{$sum}}</td>
      <td style="border: 1px solid #000000;" data-format="0,0">{{config('common.cost_rank')[$user['cost_rank']]['cost']}}</td>
      <td style="border: 1px solid #000000;" data-format="#,##0;[red]-#,##0">{{$total}}</td>
    </tr>
    @php
    $row++;
    @endphp
    @endforeach
    @endforeach

    <tr>
      @php
        $totalBalance = '=SUM(G'.$hourRow.':G'.($row-1).')';
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">小計（時間）</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;">{{$totalBalance}}</td>

      @foreach($months as $mindex => $month)
      @php
        $workingHour = '=SUM('.$column[$preMonth+$mindex].$hourRow.':'.$column[$preMonth+$mindex].($row-1).')';
      @endphp
      <td width="10" style="border: 1px solid #000000; background-color: #dddddd;" data-format="0.0">{{$workingHour}}</td>
      @endforeach

      @php
        $totalWorkingHour = '=SUM('.$column[$totalColumn].$hourRow.':'.$column[$totalColumn].($row-1).')';
        $total = '=SUM('.$column[$totalPriceColumn].$hourRow.':'.$column[$totalPriceColumn].($row-1).')';
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="0.0">{{$totalWorkingHour}}</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$total}}</td>
    </tr>

    @php
    $row++;
    @endphp
    <tr>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">累計（時間）</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      @php
        $value = '=G'.($row-1);
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="0.0">{{$value}}</td>

      @foreach($months as $mindex => $month)
      @php
        $preWorkingTime = $column[$preMonth+$mindex-1].$row;
        $currentWorkingTime = $column[$preMonth+$mindex].($row-1);
        $value = '='.$preWorkingTime.'+'.$currentWorkingTime;


      @endphp
      <td width="10" style="border: 1px solid #000000; background-color: #dddddd;" data-format="0.0">{{$value}}</td>
      @endforeach

      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
    </tr>

    @php
    $row++;
    @endphp
    <tr>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">累計（見積単価換算）</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">3000</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      @php
        $quotedPriceUnitPrice = 'E'.($row);
        $time = 'G'.($row-1);
        $price = '='.$quotedPriceUnitPrice.'*'.$time;
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$price}}</td>

      @foreach($months as $mindex => $month)
      @php
        $time = $column[$preMonth+$mindex].($row-1);
        $price = '='.$quotedPriceUnitPrice.'*'.$time;
      @endphp
      <td width="10" style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$price}}</td>
      @endforeach
      @php
        $total = '='.$column[$totalColumn-1].$row;
      @endphp

      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$total}}</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
    </tr>

    @php
    $row++;
    @endphp
    <tr>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd; text-align: center;">差額</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      @php
        $billingPrice = 'G'.($hourRow-1);
        $quotedPrice = 'G'.($row-1);
        $value = '='.$billingPrice.'-'.$quotedPrice;
      @endphp
      <td style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$value}}</td>

      @foreach($months as $mindex => $month)
      @php
        $billingPrice = $column[$preMonth+$mindex].($hourRow-1);
        $quotedPrice = $column[$preMonth+$mindex].($row-1);
        $value = '='.$billingPrice.'-'.$quotedPrice;
      @endphp
      <td width="10" style="border: 1px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$value}}</td>
      @endforeach
      @php
        $totalBillingPrice1 = $column[$totalColumn].($hourRow-2);        
        $totalCost1 = $column[$totalColumn].($row-1);
        $result1 = '='.$totalBillingPrice1.'-'.$totalCost1;

        $totalBillingPrice = $column[$totalPriceColumn].($hourRow-2);
        $totalCost = $column[$totalPriceColumn].($row-3);
        $result = '='.$totalBillingPrice.'-'.$totalCost;
      @endphp

      <td style="border: 3px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$result1}}</td>
      <td style="border: 1px solid #000000; background-color: #dddddd;"></td>
      <td style="border: 10px solid #000000; background-color: #dddddd;" data-format="#,##0;[red]-#,##0">{{$result}}</td>
    </tr>

    <tr>
    </tr>

    @php
      $row+=2;
      $userRow = $row;
    @endphp

    <!-- ここから個人別 -->

    @php
      $first = true;
      $total = '=';
        for($i=0; $i<count($userTimes); $i++) {
          $total .= '(E'.($row+$i).'*'.$column[$totalColumn].($row+$i).')+';
        }
        $total = rtrim($total, '+');
    @endphp
    @foreach($userTimes as $userId => $data)
    @php
      $unitPrice = '=E'.$row.'*160';
    @endphp
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <td style="border: 1px solid #000000;">{{$data['name']}}</td>
      <td style="border: 1px solid #000000;" data-format="0,0">{{$data['cost']}}</td>
      <td style="border: 1px solid #000000;" data-format="0,0">{{$unitPrice}}</td>
      <td style="border: 1px solid #000000;"></td>

      @foreach($months as $mindex => $month)
      <td width="10" style="border: 1px solid #000000;" data-format="0.0">{{$data['time'][$mindex]}}</td>
      @endforeach
      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
      @endphp

      <td style="border: 3px solid #000000;" data-format="0.0">{{$sum}}</td>
      @if($first)
      @php
        $unitPrice = '=if('.$column[$totalColumn].($row+count($userTimes)+1).'<>0,'.$column[$totalPriceColumn].$row.'/'.$column[$totalColumn].($row+count($userTimes)+1).',0)';
      @endphp
      <td style="border: 1px solid #000000;" rowspan="{{count($userTimes)}}" data-format="#,##0" valign="center">{{$unitPrice}}</td>
      <td style="border: 1px solid #000000;" rowspan="{{count($userTimes)}}" data-format="#,##0;[red]-#,##0" valign="center">{{$total}}</td>
      @endif
    </tr>
    @php
      $row++;
      $first = false;
    @endphp
    @endforeach

    <tr>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td style="border: 1px solid #000000;">合計</td>
      <td style="border: 1px solid #000000;"></td>

      @foreach($months as $mindex => $month)
      @php
        $time = '=SUM('.$column[$preMonth+$mindex].$userRow.':'.$column[$preMonth+$mindex].($row-1).')';
      @endphp
      <td width="10" style="border: 1px solid #000000;" data-format="0.0">{{$time}}</td>
      @endforeach
      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
        $totalPrice = '='.$column[$totalColumn].($row+1).'*'.$column[$unitPriceColumn].$row;
      @endphp

      <td style="border: 3px solid #000000;" data-format="0.0">{{$sum}}</td>
      <td style="border: 1px solid #000000;" data-format="0,0">480000</td>
      <td style="border: 10px solid #000000;" data-format="#,##0;[red]-#,##0">{{$totalPrice}}</td>
    </tr>

    @php
      $row++;
    @endphp

    <tr>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td style="border: 1px solid #000000;">人月</td>
      <td style="border: 1px solid #000000;"></td>

      @foreach($months as $mindex => $month)
      @php
        $time = '='.$column[$preMonth+$mindex].($row-1).'/160';
      @endphp
      <td width="10" style="border: 1px solid #000000;" data-format="0.0">{{$time}}</td>
      @endforeach
      @php
        $sum = '=SUM(G'.$row.':'.$column[count($months)+$postMonth].$row.')';
        $totalPrice = '='.$column[$totalColumn].$row.'*'.$column[$unitPriceColumn].$row;
      @endphp

      <td style="border: 3px solid #000000;" data-format="0.0">{{$sum}}</td>
      <td style="border: 1px solid #000000;" data-format="0,0">600000</td>
      <td style="border: 10px solid #000000;" data-format="#,##0;[red]-#,##0">{{$totalPrice}}</td>
    </tr>
    @else
    <tr>
      <td>該当データなし</td>
    </tr>
    @endif
</table>

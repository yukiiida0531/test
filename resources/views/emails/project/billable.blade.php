<html>
    <head>
        <title>請求が依頼されました</title>
    </head>
    <body>
※社内申請システムから自動送信されたメールです。<br>
<br>
以下の内容のとおり、請求を依頼致しました。<br>
<br>
<table>
  <tr>
    <td style="width:80px">請求項番</td>
    <td>{{$projectDetail->billing_number}}</td>
  </tr>
  <tr>
    <td>件名</td>
    <td><a href="{{url('/proj/projects/'.$projectDetail->project->id.'/'.$projectDetail->detail_number.'/edit')}}">{{$projectDetail->subject}}</a></td>
  </tr>
  <tr>
    <td style="white-space:nowrap">見積書確定状況</td>
    @php
      if ($projectDetail->project->bill_type != 2) {
        $quotationText = $projectDetail->confirmedQuotation->exists ? '確定済' : '未確定';
      } else {
        $quotationText = $projectDetail->project->projectDetails[0]->confirmedQuotation->exists ? '確定済' : '未確定';
      }
    @endphp
    <td>{{$quotationText}}</td>
  </tr>
  <tr>
    <td style="white-space:nowrap">請求書作成状況</td>
    @php
      $billText = $projectDetail->projectBill->exists ? '作成済' : '未作成';
    @endphp`
    <td>{{$billText}}</td>
  </tr>
  <tr>
    <td>請求予定金額</td>
    @php
      $quotedPrice = $quotedPriceN = '';
      if ($projectDetail->project->bill_type != 2) {
        if ($projectDetail->projectBill->exists) {
          $quotedPriceN = $projectDetail->projectBill->billing_price;
          $quotedPrice = number_format($quotedPriceN);
        } else if ($projectDetail->confirmedQuotation->exists) {
          $quotedPriceN = $projectDetail->confirmedQuotation->quoted_price;
          $quotedPrice = number_format($quotedPriceN);
        }
      } else {
        if ($projectDetail->projectBill->exists) {
          $quotedPriceN = $projectDetail->projectBill->billing_price;
          $quotedPrice = number_format($quotedPriceN);
        } else {
          $projectDetails = $projectDetail->project->projectDetails;
          $firstDetail = $projectDetails[0];
          if ($firstDetail->confirmedQuotation->exists) {
            $quotedPriceN = $firstDetail->confirmedQuotation->quoted_price / count($projectDetails);
            $quotedPrice = number_format($quotedPriceN);
          }
        }
      }
    @endphp`
    <td>{{$quotedPrice}} 円</td>
  </tr>　　
  <tr>
    <td>消費税</td>
    @php
      $tax = $taxN = '';
      if ($projectDetail->project->bill_type != 2) {
        if ($projectDetail->projectBill->exists) {
          $taxN = $projectDetail->projectBill->tax;
          $tax = number_format($taxN);
        } else if ($projectDetail->confirmedQuotation->exists) {
          $taxN = $projectDetail->confirmedQuotation->tax;
          $tax = number_format($taxN);
        }
      } else {
        if ($projectDetail->projectBill->exists) {
          $taxN = $projectDetail->projectBill->tax;
          $tax = number_format($taxN);
        } else {
          $projectDetails = $projectDetail->project->projectDetails;
          $firstDetail = $projectDetails[0];
          if ($firstDetail->confirmedQuotation->exists) {
            $taxN = $firstDetail->confirmedQuotation->tax / count($projectDetails);
            $tax = number_format($taxN);
          }
        }
      }
    @endphp`
    <td>{{$tax}} 円</td>
  </tr>　　
  <tr>
    <td>請求合計</td>
    @php
      $quotedTotal = (!empty($quotedPriceN) && !empty($taxN)) ? number_format($quotedPriceN + $taxN) : '';
    @endphp`
    <td>{{$quotedTotal}}円</td>
  </tr>　　
  <tr>
    <td>請求先</td>
    <td>{{sprintf('%05d', $projectDetail->project->company_id)}} {{$projectDetail->project->company->name}}</td>
  </tr>　　
  <tr>
    <td>担当者</td>
    <td>{{$projectDetail->client_pic}}</td>
  </tr>　　
  <tr>
    <td>請求日</td>
    <td>{{$projectDetail->billing_date}}</td>
  </tr>　　
</table>
<br>
以上、宜しくお願い致します。<br>
<br>
    </body>
</html>

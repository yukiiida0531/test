<html>
    <head>
        <title>レンタルサーバー関連の更新時期が近づいて来ました</title>
    </head>
    <body>
※社内管理システムから自動送信されたメールです。<br>
<br>
下記の稟議書(レンタルサーバー関連)の契約期間が終了日の【更新{{$numberOfDays}}日前】となりました。<br>
必要に応じてプロジェクトの新規登録、見積作業等を進め、稟議書を作成してください。<br>

@if($approval->approvalServerInfo->stop_update==1)
<br>
また、次回更新が「更新なし」で登録されています。必要に応じて契約情報の変更を行ってください。
<br>
@endif
尚、担当者が変更となっている場合、現在の担当者に情報共有して頂けるとありがとうです。<br>
--------------------------------------------------------------------------------<br>
<table>
<tr>
  <td>稟議書番号</td>
  @php
      $approvalNumber = substr($approval->year, -2).'-'.sprintf('%04d', $approval->approval_number);
  @endphp
  <td>
    {{$approvalNumber}}
  </td>
</tr>
<tr>
    <td style="min-width:100px">件名</td>
    <td><a href="{{url('proj/approvals/'.$approval->year.'/'.$approval->approval_number.'/editserver')}}">{{$approval->subject}}</a></td>
  </tr>
  <tr>
    <td style="min-width:100px">受注先</td>
    <td>{{$approval->approvalClient->client_name}}</td>
  </tr>
  <tr>
    <td>ドメイン</td>
    <td>{{$approval->approvalClient->domain}}</td>
  </tr>
  <tr>
    <td>エンドユーザ</td>
    <td>{{$approval->approvalClient->customer_name}}</td>
  </tr>
  <tr>
    <td>契約終了日</td>
    <td>{{$approval->minTermEndDate}}</td>
  </tr>
  <tr>
    <td>備考</td>
    <td>{{$approval->approvalServerInfo->special_notes}}</td>
  </tr>
</table>
--------------------------------------------------------------------------------<br>
<br>
以上、宜しくお願い致します。<br>
<br>
</body>
</html>

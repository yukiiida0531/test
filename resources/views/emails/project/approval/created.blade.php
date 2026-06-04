<html>
@php
  $approvalTitle = '稟議書';
  if ($approval->application_type==1) {
    $url = '/edit';
  } else if ($approval->application_type==2) {
    $url = '/editoutsource';
  } else if ($approval->application_type==4) {
    $url = '/editserver';
  } else if ($approval->application_type==5) {
    $url = '/editcompany';
    $approvalTitle = '稟議書（新規取引口座開設）';
  }
@endphp
    <head>
        <title>{{$approvalTitle}}が{{config('common.flow_status')[$approval->approvalState->current_status]}}されました</title>
    </head>
    <body>
※社内管理システムから自動送信されたメールです。<br>
<br>
以下の内容のとおり、{{$approvalTitle}}が【{{config('common.flow_status')[$approval->approvalState->current_status]}}】されました。<br>
<br>
<table>
  <tr>
    <td style="min-width:100px">起案日</td>
    <td>{{$approval->drafting_date}}</td>
  </tr>
  @if ($approval->application_registry==2)
  <tr>
    <td style="min-width:100px">修正日</td>
    <td>{{$approval->modification_date}}</td>
  </tr>
  @endif
  <tr>
    <td>起案者</td>
    <td>{{$approval->voter->nickname}}</td>
  </tr>
  <tr>
    <td>会社</td>
    <td>{{$approval->groupCompany->name}}</td>
  </tr>
  <tr>
     <td>申請種類</td>
     <td>{{config('common.application_type')[$approval->application_type]['name']}}</td>
  </tr>
  @if ($approval->application_type!=5) 
    <tr>
      <td>申請区分</td>
      <td>{{config('common.application_class')[$approval->application_class]}}
      @if ($approval->application_class==91)[{{$approval->application_class_others}}]@endif
      </td>
    </tr>
    <tr>
      <td>件名</td>
      <td>
        <a href="{{url('/proj/approvals/'.$approval->year.'/'.$approval->approval_number.$url)}}">{{$approval->subject}}</a>
      </td>
    </tr>
    @if (substr($approval->application_class,0,1)==1)
    <tr>
      <td>コード</td>
      <td>{{$approval->projectDetail->full_id}}</td>
    </tr>
    <tr>
      <td>プロジェクト名</td>
      <td>{{$approval->projectDetail->subject}}</td>
    </tr>
    @endif

    <tr>
      <td>予算</td>
      @if (substr($approval->application_class,0,1)==1||$approval->application_type==4)
        <td class="alignRight">{{number_format($approval->total_price_without_tax)}}円（税別）</td>
      @else
        <td class="alignRight">{{number_format($approval->total_price_with_tax)}}円（税込）</td>
      @endif
    </tr>
    @if (in_array($approval->application_type,[1,2])) 
    <tr>
      <td>起案理由</td>
      <td>{{$approval->draft_reason}}</td>
    </tr>
    @endif
    @if ($approval->application_type==2)
    <tr>
      <td>発注先</td>
      <td>{{$approval->approvalSupplier->supplier_name}}</td>
    </tr>
    <tr>
      <td>受注先</td>
      <td>{{$approval->approvalClient->client_name}}</td>
    </tr>
    <tr>
      <td>特記事項</td>
      <td>{{$approval->results_forecast}}</td>
    </tr>
    @endif
    @if ($approval->application_type==4) 
    <tr>
      <td>補足説明</td>
      <td>{{$approval->results_forecast}}</td>
    </tr>
    @endif
  @elseif ($approval->application_type==5) 
  <tr>
      <td>受発注</td>
      <td>
        @if($approval->approvalCompany->client_flag==1) ■ @else □ @endif 受注
        @if($approval->approvalCompany->supplier_flag==1) ■ @else □ @endif 発注
      </td>
    </tr>
    <tr>
      <td>会社名</td>
      <td>
      <a href="{{url('/proj/approvals/'.$approval->year.'/'.$approval->approval_number.$url)}}">{{$approval->approvalCompany->company_name}}</a></td>
    </tr>
    <tr>
      <td>フリガナ</td>
      <td>{{$approval->approvalCompany->company_kana}}</td>
    </tr>
    <tr>
      <td>法人番号</td>
      <td>{{$approval->approvalCompany->corporate_number}}</td>
    </tr>
    <tr>
    <td>個人事業主</td>
    <td>@if($approval->approvalCompany->solo_proprietorship==1) はい @else いいえ @endif
  </tr>
  <tr>
  <td style="white-space:nowrap">適格請求書発行事業者</td>
    <td>@isset(config('common.qualified_invoice')[$approval->approvalCompany->qualified_invoice]) {{config('common.qualified_invoice')[$approval->approvalCompany->qualified_invoice]}} @endisset
  </tr>
  @if($approval->approvalCompany->qualified_invoice==1)
  <tr>
    <td>登録番号</td>
    <td>T{{$approval->approvalCompany->registration_number}}</td>
  </tr>
  @endif
    <tr>
      <td>取引事業所</td>
        <td>
          〒{{$approval->approvalCompany->trading_office_zip_code}}<br>
          {{config('pref')[$approval->approvalCompany->trading_office_prefecture]}}
          {{$approval->approvalCompany->trading_office_city}}
          {{$approval->approvalCompany->trading_office_address}}
        </td>
    </tr>
    <tr>
      <td>TEL</td>
      <td>{{$approval->approvalCompany->trading_office_tel}}</td>
    </tr>
    <tr>
      <td>FAX</td>
      <td>{{$approval->approvalCompany->trading_office_fax}}</td>
    </tr>
    <tr>
      <td>本社所在地</td>
      @if($approval->approvalCompany->same_as==1) 
        <td>※取引事業所に同じ</td>
      @else  
      <td>
        〒{{$approval->approvalCompany->head_office_zip_code}}<br>
        {{config('pref')[$approval->approvalCompany->head_office_prefecture]}}
        {{$approval->approvalCompany->head_office_city}}
        {{$approval->approvalCompany->head_office_address}}
      </td>
      @endif
    </tr>
    @if($approval->approvalCompany->same_as!=1)
    <tr>
      <td>TEL</td>
      <td>{{$approval->approvalCompany->head_office_tel}}</td>
    </tr>
    <tr>
      <td>FAX</td>
      <td>{{$approval->approvalCompany->head_office_fax}}</td>
    </tr>
    @endif
    <tr>
      <td>URL</td>
      <td>@isset($approval->approvalCompany->company_url) <a href="{{$approval->approvalCompany->company_url}}">{{$approval->approvalCompany->company_url}}</a>@endisset</td>
    </tr>
    <tr>
      <td>目的・効果・リスク</td>
      <td>{{$approval->approvalCompany->purpose}}</td>
    </tr>
    <tr>
      <td>初回受注予定</td>
      <td>{{$approval->approvalCompany->expected_first_order}}</td>
    </tr>
    <tr>
      <td>特記事項</td>
      <td>{{$approval->approvalCompany->note}}</td>
    </tr>
  @endif
    <tr>
    <td>コメント</td>
    <td>{{$approval->lastFlowDetail->flow_comment}}</td>
  </tr>
</table>
<br>
以上、宜しくお願い致します。<br>
<br>
    </body>
</html>

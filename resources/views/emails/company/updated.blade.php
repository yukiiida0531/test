<html>
    <head>
        <title>取引先が登録されました</title>
    </head>
    <body>
※社内申請システムから自動送信されたメールです。<br>
<br>
以下の内容のとおり、取引先情報を登録致しました。<br>
<br>
<table>
  <tr>
    <td nowrap>取引先コード</td>
    <td>{{sprintf('%05d', $company->id)}}</td>
  </tr>
  <tr>
    <td>【基本情報】</td>
    <td></td>
  </tr>
  <tr>
    <td>登録区分</td>
    <td>{{$company->cs}} @if($company->cs != $before->cs) ← {{$before->cs}} @endif</td>
  </tr>
  <tr>
    <td>取引先名</td>
    <td><a href="{{url('/proj/companies/'.$company->id.'/edit')}}">{{$company->name}}</a> @if($company->name != $before->name) ← {{$before->name}} @endif</td>
  </tr>
  <tr>
    <td>フリガナ</td>
    <td>{{$company->kana}} @if($company->kana != $before->kana) ← {{$before->kana}} @endif</td>
  </tr>
  <tr>
    <td>略称</td>
    <td>{{$company->abbreviation}} @if($company->abbreviation != $before->abbreviation) ← {{$before->abbreviation}} @endif</td>
  </tr>
  <tr>
    <td>法人番号</td>
    <td>{{$company->corporate_number}} @if($company->corporate_number != $before->corporate_number) ← {{$before->corporate_number}} @endif</td>
  </tr>
  <tr>
    <td>個人事業主</td>
    <td>@if($company->solo_proprietorship==1) はい @else いいえ @endif @if($company->solo_proprietorship != $before->solo_proprietorship) ← @if($before->solo_proprietorship==1) はい @else いいえ @endif @endif</td>
  </tr>
  <tr>
    <td style="white-space:nowrap">適格請求書発行事業者</td>
    <td>@isset(config('common.qualified_invoice')[$company->qualified_invoice]) {{config('common.qualified_invoice')[$company->qualified_invoice]}} @endisset
      @if ($company->qualified_invoice != $before->qualified_invoice) 
        @isset(config('common.qualified_invoice')[$before->qualified_invoice]) ← {{config('common.qualified_invoice')[$before->qualified_invoice]}} @endisset
      @endif
    </td>    
  </tr>
  <tr>
    <td>登録番号</td>
    <td>@isset($company->registration_number)T{{$company->registration_number}}@endisset @if($company->registration_number != $before->registration_number) ← @isset($before->registration_number)T{{$before->registration_number}}@endisset @endif</td>
  </tr>
  <tr>
    <td>【取引事業所】</td>
    <td></td>
  </tr>
  <tr>
    <td style="vertical-align:top">住所</td>
    <td>
      〒{{$company->zip_code}} @if($company->zip_code != $before->zip_code) ← {{$before->zip_code}} @endif<br>
      {{config('pref')[$company->prefecture]}}{{$company->city}}  @if($company->prefecture != $before->prefecture || $company->city != $before->city) ← @isset($before->prefecture) {{config('pref')[$before->prefecture]}}{{$before->city}} @endisset @endif<br>
      {{$company->address}} @if($company->address != $before->address) ← {{$before->address}} @endif<br>
    </td>
  </tr>
  <tr>
    <td>電話番号</td>
    <td>{{$company->tel}}@if($company->tel != $before->tel) ← {{$before->tel}} @endif</td>
  </tr>
  <tr>
    <td>ＦＡＸ番号</td>
    <td>{{$company->fax}}@if($company->fax != $before->fax) ← {{$before->fax}} @endif</td>
  </tr>
  <tr>
    <td>【本社所在地】</td>
    <td>@if($company->same_as==1)※取引事業所に同じ@endif @if($company->same_as != $before->same_as) ← @if($before->same_as==1)※取引事業所に同じ@endif @endif</td>
  </tr>
  
  <tr>
    <td style="vertical-align:top">住所</td>
    <td>
      〒{{$company->head_office_zip_code}} @if($company->head_office_zip_code != $before->head_office_zip_code) ← {{$before->head_office_zip_code}} @endif<br>
      {{config('pref')[$company->head_office_prefecture]}}{{$company->head_office_city}}  @if($company->head_office_prefecture != $before->head_office_prefecture || $company->head_office_city != $before->head_office_city) ← @isset($before->head_office_prefecture) {{config('pref')[$before->head_office_prefecture]}}{{$before->head_office_city}} @endisset @endif<br>
      {{$company->head_office_address}} @if($company->head_office_address != $before->head_office_address) ← {{$before->head_office_address}} @endif<br>
    </td>
  </tr>
  <tr>
    <td>電話番号</td>
    <td>{{$company->head_office_tel}} @if($company->head_office_tel != $before->head_office_tel) ← {{$before->head_office_tel}} @endif</td>
  </tr>
  <tr>
    <td>ＦＡＸ番号</td>
    <td>{{$company->head_office_fax}} @if($company->head_office_fax != $before->head_office_fax) ← {{$before->head_office_fax}} @endif</td>
  </tr>
  <tr>
    <td>URL</td>
    <td>{{$company->company_url}} @if($company->company_url != $before->company_url) ← {{$before->company_url}} @endif</td>
  </tr>
  <tr>
    <td>【代表者】</td>
    <td></td>
  </tr>
  <tr>
    <td>役職</td>
    <td>{{$company->representative_position}} @if($company->representative_position != $before->representative_position) ← {{$before->representative_position}} @endif</td>
  </tr>
  <tr>
    <td>氏名</td>
    <td>{{$company->representative_name}} @if($company->representative_name != $before->representative_name) ← {{$before->representative_name}} @endif</td>
  </tr>
  <tr>
    <td>連絡先</td>
    <td>{{$company->representative_email}} @if($company->representative_email != $before->representative_email) ← {{$before->representative_email}} @endif</td>
  </tr>
  <tr>
    <td>【営業担当者】</td>
    <td></td>
  </tr>
  <tr>
    <td>所属</td>
    <td>{{$company->sales_dept}} @if($company->sales_dept != $before->sales_dept) ← {{$before->sales_dept}} @endif</td>
  </tr>
  <tr>
    <td>役職</td>
    <td>{{$company->sales_position}} @if($company->sales_position != $before->sales_position) ← {{$before->sales_position}} @endif</td>
  </tr>
  <tr>
    <td>氏名</td>
    <td>{{$company->sales_pic}} @if($company->sales_pic != $before->sales_pic) ← {{$before->sales_pic}} @endif</td>
  </tr>
  <tr>
    <td>連絡先</td>
    <td>{{$company->sales_email}} @if($company->sales_email != $before->sales_email) ← {{$before->sales_email}} @endif</td>
  </tr>
  <tr>
    <td>【会社概要】</td>
    <td></td>
  </tr>
  <tr>
    <td>設立年月日</td>
    @php
      $estYear = isset($company->est_year) ? $company->est_year.'年' : '';
      $estMonth = isset($company->est_month) ? $company->est_month.'月' : '';
      $estDay = isset($company->est_day) ? $company->est_day.'日' : '';
      $estDate = $estYear.$estMonth.$estDay;
      $beforeYear = isset($before->est_year) ? $before->est_year.'年' : '';
      $beforeMonth = isset($before->est_month) ? $before->est_month.'月' : '';
      $beforeDay = isset($before->est_day) ? $before->est_day.'日' : '';
      $beforeDate = $beforeYear.$beforeMonth.$beforeDay;
    @endphp
    <td>{{$estDate}} @if($estDate != $beforeDate) ← {{$beforeDate}} @endif</td>
  </tr>
  <tr>
    <td>資本金</td>
    <td>@isset($company->capital) {{number_format($company->capital)}} 円 @endisset @if($company->capital != $before->capital) ← @isset($before->capital) {{number_format($before->capital)}} 円 @endisset @endif</td>
  </tr>
  <tr>
    <td>業種</td>
    <td>{{$company->industry}} @if($company->industry != $before->industry) ← {{$before->industry}} @endif</td>
  </tr>
  <tr>
    <td>社員数</td>
    <td>@isset($company->number_of_employees) {{number_format($company->number_of_employees)}}  人 @endisset @if($company->number_of_employees != $before->number_of_employees) ← @isset($before->number_of_employees) {{number_format($before->number_of_employees)}}  人 @endisset @endif</td>
  </tr>
  <tr>
    <td>決算月</td>
    <td>{{$company->closing_month}} @isset($company->closing_month) 月 @endisset @if($company->closing_month != $before->closing_month) ← {{$before->closing_month}} @isset($before->closing_month) 月 @endisset @endif</td>
  </tr>
  <tr>
    <td>営業品目１</td>
    <td>{{$company->business_item1}} @if($company->business_item1 != $before->business_item1) ← {{$before->business_item1}} @endif</td>
  </tr>
  <tr>
    <td>営業品目２</td>
    <td>{{$company->business_item2}} @if($company->business_item2 != $before->business_item2) ← {{$before->business_item2}} @endif</td>
  </tr>
  <tr>
    <td>営業品目３</td>
    <td>{{$company->business_item3}} @if($company->business_item3 != $before->business_item3) ← {{$before->business_item3}} @endif</td>
  </tr>
  <tr>
    <td>営業品目４</td>
    <td>{{$company->business_item4}} @if($company->business_item4 != $before->business_item4) ← {{$before->business_item4}} @endif</td>
  </tr>
  <tr>
    <td>営業品目５</td>
    <td>{{$company->business_item5}} @if($company->business_item5 != $before->business_item5) ← {{$before->business_item5}} @endif</td>
  </tr>

  <tr>
    <td>弊社担当者</td>
    <td>{{$company->user->name}} @if($company->user_id != $before->user_id) ← {{$before->user->name}} @endif</td>
  </tr>
  @if($company->client->exists||$before->client->exists)
  <tr>
    <td>【受注先情報】</td>
    <td></td>
  </tr>
  <tr>
    <td>受注先部署</td>
    <td>{{$company->client->dept}} @if($company->client->dept != $before->client->dept) ← {{$before->client->dept}} @endif</td>
  </tr>
  <tr>
    <td>受注先役職</td>
    <td>{{$company->client->position}} @if($company->client->position != $before->client->position) ← {{$before->client->position}} @endif</td>
  </tr>
  <tr>
    <td>受注先担当者</td>
    <td>{{$company->client->pic}} @if($company->client->pic != $before->client->pic) ← {{$before->client->pic}} @endif</td>
  </tr>
  <tr>
    <td>受注先担当者連絡先</td>
    <td>{{$company->client->email}} @if($company->client->email != $before->client->email) ← {{$before->client->email}} @endif</td>
  </tr>
  <tr>
    <td>支払条件</td>
    <td>
      {{$company->client->cut_off_day}}日締め/{{$company->client->payment_term}}ヵ月後{{$company->client->payment_day}}日支払 @if($company->client->cut_off_day != $before->client->cut_off_day || $company->client->payment_term != $before->client->payment_term || $company->client->payment_day != $before->client->payment_day) ← {{$before->client->cut_off_day}}日締め/{{$before->client->payment_term}}ヵ月後{{$before->client->payment_day}}日支払 @endif<br>
      @isset($company->client->payment_type) {{config('common.payment_type')[$company->client->payment_type]}} @endisset @if($company->client->payment_type != $before->client->payment_type) ← @isset($before->client->payment_type) {{config('common.payment_type')[$before->client->payment_type]}} @endisset @endif
    </td>
  </tr>
  <tr>
    <td>振込先</td>
    <td>{{$company->client->transfer_to_name}} @if($company->client->transfer_to != $before->client->transfer_to) ← {{$before->client->transfer_to_name}} @endif</td>
  </tr>
  @endif
  @if($company->supplier->exists||$before->supplier->exists)
  <tr>
    <td>【発注先情報】</td>
    <td></td>
  </tr>
  <tr>
    <td>発注先部署</td>
    <td>{{$company->supplier->dept}} @if($company->supplier->dept != $before->supplier->dept) ← {{$before->supplier->dept}} @endif</td>
  </tr>
  <tr>
    <td>発注先役職</td>
    <td>{{$company->supplier->position}} @if($company->supplier->position != $before->supplier->position) ← {{$before->supplier->position}} @endif</td>
  </tr>
  <tr>
    <td>発注先担当者</td>
    <td>{{$company->supplier->pic}} @if($company->supplier->pic != $before->supplier->pic) ← {{$before->supplier->pic}} @endif</td>
  </tr>
  <tr>
    <td>発注先担当者連絡先</td>
    <td>{{$company->supplier->email}} @if($company->supplier->email != $before->supplier->email) ← {{$before->supplier->email}} @endif</td>
  </tr>
  <tr>
    <td>振込銀行</td>
    <td>{{$company->supplier->bank}} @if($company->supplier->bank != $before->supplier->bank) ← {{$before->supplier->bank}} @endif</td>
  </tr>
  <tr>
    <td>支店名</td>
    <td>{{$company->supplier->branch}} @if($company->supplier->branch != $before->supplier->branch) ← {{$before->supplier->branch}} @endif</td>
  </tr>
  <tr>
    <td>預金口座</td>
    <td>@isset($company->supplier->account_type) {{config('common.account_type')[$company->supplier->account_type]}} @endisset @if($company->supplier->account_type != $before->supplier->account_type) ← @isset($before->supplier->account_type) {{config('common.account_type')[$before->supplier->account_type]}} @endisset @endif</td>
  </tr>
  <tr>
    <td>口座番号</td>
    <td>{{$company->supplier->account_number}} @if($company->supplier->account_number != $before->supplier->account_number) ← {{$before->supplier->account_number}} @endif</td>
  </tr>
  <tr>
    <td>口座名義</td>
    <td>{{$company->supplier->account_holder}} @if($company->supplier->account_holder != $before->supplier->account_holder) ← {{$before->supplier->account_holder}} @endif</td>
  </tr>
  <tr>
    <td>弊社支払条件</td>
    <td>
      {{$company->supplier->cut_off_day}}日締め/{{$company->supplier->payment_term}}ヵ月後{{$company->supplier->payment_day}}日支払 @if($company->supplier->cut_off_day != $before->supplier->cut_off_day || $company->supplier->payment_term != $before->supplier->payment_term || $company->supplier->payment_day != $before->supplier->payment_day) ← {{$before->supplier->cut_off_day}}日締め/{{$before->supplier->payment_term}}ヵ月後{{$before->supplier->payment_day}}日支払 @endif</td>
    </td>
  </tr>
  @endif
  <tr>
    <td style="vertical-align:top">備考</td>
    <td style="white-space: pre-wrap;">{{$company->note}}</td>
  </tr>
  @if($company->note != $before->note)
  <tr>
    <td></td>
    <td style="white-space: pre-wrap;">← <br>{{$before->note}}</td>
  </tr>
  @endif
</table>
<br>
以上、宜しくお願い致します。<br>
<br>
    </body>
</html>

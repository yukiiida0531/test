<table>
  <thead>
  <tr>
    <th style="border: 1px solid #000000;">取引先コード</th>
    <th style="border: 1px solid #000000;">取引先名</th>
    <th style="border: 1px solid #000000;">フリガナ</th>
    <th style="border: 1px solid #000000;">略称</th>
    <th style="border: 1px solid #000000;">郵便番号</th>
    <th style="border: 1px solid #000000;">都道府県</th>
    <th style="border: 1px solid #000000;">市区町村</th>
    <th style="border: 1px solid #000000;">番地・ビル等</th>
    <th style="border: 1px solid #000000;">電話番号</th>
    <th style="border: 1px solid #000000;">FAX番号</th>
    <th style="border: 1px solid #000000;">担当者ID</th>
    <th style="border: 1px solid #000000;">備考</th>

    <th style="border: 1px solid #000000;">受注先情報</th>
    <th style="border: 1px solid #000000;">部署</th>
    <th style="border: 1px solid #000000;">役職</th>
    <th style="border: 1px solid #000000;">担当者</th>
    <th style="border: 1px solid #000000;">振込先</th>
    <th style="border: 1px solid #000000;">締日</th>
    <th style="border: 1px solid #000000;">支払サイト</th>
    <th style="border: 1px solid #000000;">支払日</th>
    <th style="border: 1px solid #000000;">支払種別</th>

    <th style="border: 1px solid #000000;">発注先情報</th>
    <th style="border: 1px solid #000000;">部署</th>
    <th style="border: 1px solid #000000;">役職</th>
    <th style="border: 1px solid #000000;">担当者</th>
    <th style="border: 1px solid #000000;">振込銀行</th>
    <th style="border: 1px solid #000000;">支店</th>
    <th style="border: 1px solid #000000;">口座種別</th>
    <th style="border: 1px solid #000000;">口座番号</th>
    <th style="border: 1px solid #000000;">口座名義</th>
    <th style="border: 1px solid #000000;">締日</th>
    <th style="border: 1px solid #000000;">支払サイト</th>
    <th style="border: 1px solid #000000;">支払日</th>
  </tr>
  </thead>
  <tbody>
  @foreach ($companies as $company)
    <tr>
      <td style="border: 1px solid #000000;">{{$company->id}}</td>
      <td style="border: 1px solid #000000;">{{$company->name}}</td>
      <td style="border: 1px solid #000000;">{{$company->kana}}</td>
      <td style="border: 1px solid #000000;">{{$company->abbreviation}}</td>
      <td style="border: 1px solid #000000;">{{$company->zip_code}}</td>
      <td style="border: 1px solid #000000;">{{config('pref')[$company->prefecture]}}</td>
      <td style="border: 1px solid #000000;">{{$company->city}}</td>
      <td style="border: 1px solid #000000;">{{$company->address}}</td>
      <td style="border: 1px solid #000000;">{{$company->tel}}</td>
      <td style="border: 1px solid #000000;">{{$company->fax}}</td>
      <td style="border: 1px solid #000000;">{{$company->user->name}}</td>
      <td style="border: 1px solid #000000;">{{$company->note}}</td>

      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;">{{$company->client->dept}}</td>
      <td style="border: 1px solid #000000;">{{$company->client->position}}</td>
      <td style="border: 1px solid #000000;">{{$company->client->pic}}</td>
      <td style="border: 1px solid #000000;">{{$company->client->transfer_to_name}}</td>
      <td style="border: 1px solid #000000;">{{$company->client->cut_off_day}}</td>
      <td style="border: 1px solid #000000;">{{$company->client->payment_term}}</td>
      <td style="border: 1px solid #000000;">{{$company->client->payment_day}}</td>
      <td style="border: 1px solid #000000;">@if(isset(config('common.payment_type')[$company->client->payment_type])){{config('common.payment_type')[$company->client->payment_type]}}@endif</td>

      <td style="border: 1px solid #000000;"></td>
      <td style="border: 1px solid #000000;">{{$company->supplier->dept}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->position}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->pic}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->bank}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->branch}}</td>
      <td style="border: 1px solid #000000;">@if(isset($company->supplier->account_type)){{config('common.account_type')[$company->supplier->account_type]}} @endif</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->account_number}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->account_holder}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->cut_off_day}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->payment_term}}</td>
      <td style="border: 1px solid #000000;">{{$company->supplier->payment_day}}</td>
    </tr>
  @endforeach
  </tbody>
</table>

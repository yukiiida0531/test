    @if(count($clients)>0)
		<div class="resultPagination">
      {{$clients->appends(request()->input())->links()}}
    </div>

    <table>
      <tr>
        <td>取引先コード</td>
        <td>取引先名</td>
        <td>略称</td>
        <td>受注先部署</td>
        <td>受注先担当者</td>
        <td>操作</td>
      </tr>
      @foreach ($clients as $client)
        <tr>
          <td class="company_id" data-transfer_to="{{$client->transfer_to}}" data-cut_off_day="{{$client->cut_off_day}}" data-payment_term="{{$client->payment_term}}" data-payment_day="{{$client->payment_day}}" data-payment_type="{{$client->payment_type}}" data-delivery_method="{{$client->delivery_method}}">{{str_pad($client->company->id, 5, 0, STR_PAD_LEFT)}}</td>
          <td class="company_name">{{$client->company->name}}</td>
          <td>{{$client->company->abbreviation}}</td>
          <td>{{$client->dept}}</td>
          <td class="client_pic">{{$client->pic}}</td>
          <td><button type="button" class="btn-select button">選択</button></td>
        </tr>
      @endforeach
    </table>

    <div class="resultPagination">
      {{$clients->appends(request()->input())->links()}}
    </div>
    @endif

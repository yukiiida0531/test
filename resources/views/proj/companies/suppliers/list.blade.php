    @if(count($suppliers)>0)
    <div class="resultPagination">
      {{$suppliers->appends(request()->input())->links()}}
    </div>

    <table>
      <tr>
        <td>取引先コード</td>
        <td>取引先名</td>
        <td>略称</td>
        <td>発注先部署</td>
        <td>発注先担当者</td>
        <td>操作</td>
      </tr>
      @foreach ($suppliers as $supplier)
        <tr>
          <td class="company_id" data-cut_off_day="{{$supplier->cut_off_day}}" data-payment_term="{{$supplier->payment_term}}" data-payment_day="{{$supplier->payment_day}}" data-qualified_invoice="{{$supplier->company->qualified_invoice}}">{{str_pad($supplier->company->id, 5, 0, STR_PAD_LEFT)}}</td>
          <td class="company_name">{{$supplier->company->name}}</td>
          <td>{{$supplier->company->abbreviation}}</td>
          <td>{{$supplier->dept}}</td>
          <td class="pic">{{$supplier->pic}}</td>
          <td><button type="button" class="btn-select button">選択</button></td>
        </tr>
      @endforeach
    </table>

    <div class="resultPagination">
      {{$suppliers->appends(request()->input())->links()}}
    </div>
    @endif

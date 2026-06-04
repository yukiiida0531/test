    @if(count($details)>0)
		<div class="resultPagination">
      {{$details->appends(request()->input())->links()}}
    </div>

    <table>
      <tr>
        <td>コード</td>
        <td>プロジェクト名</td>
        <td>取引先名</td>
        <td>開始日</td>
        <td>検収予定日</td>
        <td>操作</td>
      </tr>
      @foreach ($details as $detail)
        <tr>
          <td class="full_id" style="width:100px" data-project_id={{$detail->project_id}} data-detail_number={{$detail->detail_number}} data-project_detail_id={{$detail->id}}>{{$detail->full_id}}</td>
          <td class="subject">{{$detail->subject}}</td>
          <td class="company_name" style="width:150px" data-company_id={{sprintf('%05d',$detail->project->company->id)}} data-pic={{$detail->project->company->client->pic}}>{{$detail->project->company->name}}</td>
          <td style="width:100px" style="width:150px">{{$detail->started_date}}</td>
          <td style="width:100px" >{{$detail->acceptance_date}}</td>
          <td style="width:60px" ><button type="button" class="btn-select button">選択</button></td>
        </tr>
      @endforeach
    </table>

    <div class="resultPagination">
      {{$details->appends(request()->input())->links()}}
    </div>
    @endif

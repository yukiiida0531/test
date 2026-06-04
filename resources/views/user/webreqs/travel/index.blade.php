<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>旅費・仮払申請一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
	</head>
	<body class="gtwClose">

		@include('common.header')

		<!-- wrap start-->
		<div class="wrap">

      @include('common.sidebar')

			<!--mainContents start-->
			<div class="mainContents">

				@include('common.gtw')

				<!--oneColumn start-->
				<div class="oneColumn">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									<span class="breadcrumb">旅費・仮払申請一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">旅費・仮払申請一覧</div>
					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult mt0">

						<!--searchResultHeader start-->
						<div class="searchResultHeader">

							<!--leftContents start-->
							@php $total = count($webreqs)>0 ? $webreqs->total() : 0; @endphp
							<div class="leftContents">
								<span class="resultLength">申請数<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
									@if(count($webreqs)>0) {{$webreqs->appends(request()->input())->links()}} @endif
								</div>
							</div>
							<!--leftContents end-->

							<!--rightContents start-->
							<div class="rightContents">
							</div>
							<!--rightContents end-->

						</div>
						<!--searchResultHeader end-->

						@if($total>0)

						<!--searchResultContents start-->
						<div class="searchResultContents">

							<table class="shkTable travel">

									<thead>
										<tr>
											<th>管理コード</th>
											<th>申請日</th>
											<th>プロジェクトコード</th>
											<th>出張先</th>
											<th>出張先詳細</th>
											<th>出張目的</th>
											<th>出張期間（自）</th>
											<th>出張期間（至）</th>
											<th>仮払</th>
											<th>操作</th>
										</tr>
									</thead>

									<tbody>

										@foreach($webreqs as $request)
										@php
											$receiptDatetime = isset($request->receipt_datetime) ? (new \DateTime($request->receipt_datetime))->format('Y-m-d H:i') : '';
										@endphp
										<tr @if($request->is_deleted)class="cancel"@endif>
											<td><div id="code_{{$request->id}}">{{$request->code}}</div></td>
											<td><div id="request_date_{{$request->id}}">{{$request->request_date}}</div></td>
											<td>
												<div id="project_code_{{$request->id}}" data-settlement_datetime="{{(new \DateTime($request->settlement_datetime))->format('Y-m-d H:i')}}" data-temp_payment_price="{{$request->temp_payment_price}}"
													data-receipt_datetime="{{$receiptDatetime}}" data-note="{{$request->note}}">{{$request->projectDetail->full_id}}</div>
											</td>
											<td><div id="prefecture_{{$request->id}}">{{config('pref')[$request->prefecture]}}</div></td>
											<td><div id="destination_{{$request->id}}">{{$request->destination}}</div></td>
											<td><div id="purpose_{{$request->id}}">{{$request->purpose}}</div></td>
                      <td><div id="start_date_{{$request->id}}">{{$request->start_date}}</div></td>
                      <td><div id="end_date_{{$request->id}}">{{$request->end_date}}</div></td>
											<td><div id="is_temp_payment_{{$request->id}}">@if($request->is_temp_payment) 要 @else 不要 @endif</div></td>
											<td>
												@if($request->is_deleted)
												取消
												@else
												<a href="javascript:void(0);" data-target="modal" class="modal-trigger button waves-effect waves-light"  id="travel_{{$request->id}}">確認</a>
												@endif
											</td>
										</tr>
										@endforeach

									</tbody>

								</table>

						</div>
						<!--searchResult end-->

						<!--searchResultHeader start-->
						<div class="searchResultFooter">

							<!--leftContents start-->
							<div class="leftContents">
								<span class="resultLength">申請数<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
									@if(count($webreqs)>0) {{$webreqs->appends(request()->input())->links()}} @endif
								</div>
							</div>
							<!--leftContents end-->

						</div>
						<!--searchResultFooter end-->
						@endif

					</div>
					<!--searchResult end-->

				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

			<!--modal(受注先検索) start-->
			<div id="modal" class="modal">
					<div class="modal-content">
							<div class="title">旅費・仮払申請確認</div>
							<form action="">

								<!--itemWrap start-->
								<div class="itemWrap">

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>管理コード</label>
											<input type="text" class="" name="code" readonly id="travel_code">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>申請日</label>
											<input type="text" class="" name="code" readonly id="travel_request_date">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>プロジェクトコード</label>
											<input type="text" class="" name="code" readonly id="travel_project_code">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>出張先</label>
											<input type="text" class="" name="code" readonly id="travel_prefecture">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>出張先詳細</label>
											<input type="text" class="" name="code" readonly id="travel_destination">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>出張期間（自）</label>
											<input type="text" class="" name="code" readonly id="travel_start_date">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>出張期間（至）</label>
											<input type="text" class="" name="code" readonly id="travel_end_date">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>出張目的</label>
											<input type="text" class="" name="code" readonly id="travel_purpose">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>精算予定日時</label>
											<input type="text" class="" name="code" readonly id="travel_settlement_datetime">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>仮払要不要</label>
											<input type="text" class="" name="code" readonly id="travel_is_temp_payment">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>仮払受取予定日時</label>
											<input type="text" class="" name="code" readonly id="travel_receipt_datetime">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>仮払金額</label>
											<input type="text" class="short" name="code" readonly id="travel_temp_payment_price">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>事由</label>
											<textarea name="" id="travel_note" cols="30" rows="10" readonly></textarea>
										</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light link" id="travel_delete" data-travel_id="">取消</a>
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
							</div>
							<!--btnArea end-->

							</form>
					</div>
				</div>
				<!--modal(受注先検索) end-->



		<!--scripts start-->
    <script src="{{asset('js/bundle.js')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script>
			$('.modal-trigger').on('click', function(){
				let number = $(this).attr('id').slice(7);
				$('#travel_code').val($('#code_'+number).text());
				$('#travel_request_date').val($('#request_date_'+number).text());
				$('#travel_project_code').val($('#project_code_'+number).text());
				$('#travel_prefecture').val($('#prefecture_'+number).text());
				$('#travel_destination').val($('#destination_'+number).text());
				$('#travel_start_date').val($('#start_date_'+number).text());
				$('#travel_end_date').val($('#end_date_'+number).text());

				$('#travel_purpose').val($('#purpose_'+number).text());
				$('#travel_is_temp_payment').val($('#is_temp_payment_'+number).text());
				$('#travel_settlement_datetime').val($('#project_code_'+number).data('settlement_datetime'));
				$('#travel_temp_payment_price').val(String($('#project_code_'+number).data('temp_payment_price')).replace( /(\d)(?=(\d\d\d)+(?!\d))/g, '$1,'));

				$('#travel_receipt_datetime').val($('#project_code_'+number).data('receipt_datetime'));
				$('#travel_note').val($('#project_code_'+number).data('note'));

				$('#travel_delete').data('travel_id', number);
			});

			$('#travel_delete').on('click', function(){
				if(!confirm('申請を取り消します。よろしいですか？')) return false;
				let url="{{url('/api/webreq/travel/delete')}}";
		    $.ajax(url, {
					type:'post',
					dataType:'json',
					data: {
						code: $('#travel_delete').data('travel_id'),
					}})
		    .done(function(data) {
					if (data.header.status == 'success') {
						let number = $('#travel_delete').data('travel_id');
						$('#request_date_'+number).parents('tr').addClass('cancel');
						$('#travel_'+number).parents('td').empty().text('取消');
						M.Modal.getInstance($("#modal")).close();
					}
		    })
			});
		</script>
		<!--scripts end-->

	</body>
</html>

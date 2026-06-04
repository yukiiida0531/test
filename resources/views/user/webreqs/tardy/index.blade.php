<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>遅刻・早退申請一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
		<style type="text/css">
		<!--
			.elp {overflow: hidden;white-space: nowrap;text-overflow: ellipsis}
		-->
		</style>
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
									<span class="breadcrumb">遅刻・早退申請一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

          @if ($errors->any())
              <div class="alert alert-danger">
                  <ul>
                      @foreach ($errors->all() as $error)
                          <li>{{$error}}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">遅刻・早退申請一覧</div>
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

							<table class="shkTable tardy">

									<thead>
										<tr>
											<th>管理コード</th>
											<th>申請日</th>
											<th>公私</th>
											<th>申請</th>
											<th>取得日</th>
											<th>取得時間</th>
											<th>事由</th>
											<th>操作</th>
										</tr>
									</thead>

									<tbody>

										@foreach($webreqs as $request)
										<tr @if($request->is_deleted)class="cancel"@endif>
											<td><div id="code_{{$request->id}}">{{$request->code}}</div></td>
											<td><div id="request_date_{{$request->id}}">{{$request->request_date}}</div></td>
											<td><div id="public_type_{{$request->id}}">{{config('common.public_and_private_type')[$request->public_type]}}</div></td>
											<td><div id="type_{{$request->id}}">{{config('common.tardy_type')[$request->type]}}</div></td>
											<td><div id="date_{{$request->id}}">{{$request->date}}</div></td>
											<td><div id="time_{{$request->id}}">{{$request->start_time}} ～ {{$request->end_time}}</div></td>
											<td class="left-align"><div id="note_{{$request->id}}" class="elp">{{$request->note}}</div></td>
											<td>
												@if($request->is_deleted)
												取消
												@else
												<a href="javascript:void(0);" data-target="modal" class="modal-trigger button waves-effect waves-light" id="tardy_{{$request->id}}">確認</a>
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
							<div class="title">遅刻・早退申請確認</div>
							<form action="">

								<!--itemWrap start-->
								<div class="itemWrap">

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>管理コード</label>
											<input type="text" class="" name="code" readonly id="tardy_code">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>公私</label>
											<input type="text" class="" name="code" readonly id="tardy_public_type">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>申請</label>
											<input type="text" class="" name="code" readonly id="tardy_type">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>申請日</label>
											<input type="text" class="" name="code" readonly id="tardy_request_date">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>取得日</label>
											<input type="text" class="" name="code" readonly id="tardy_date">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>取得時間</label>
											<input type="text" class="" name="code" readonly id="tardy_time">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>事由</label>
											<textarea name="" id="tardy_note" cols="30" rows="10" readonly></textarea>
										</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light link" id="tardy_delete" data-tardy_id="">取消</a>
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
				let number = $(this).attr('id').slice(6);
				$('#tardy_code').val($('#code_'+number).text());
				$('#tardy_public_type').val($('#public_type_'+number).text());
				$('#tardy_type').val($('#type_'+number).text());
				$('#tardy_request_date').val($('#request_date_'+number).text());
				$('#tardy_date').val($('#date_'+number).text());
				$('#tardy_time').val($('#time_'+number).text());
				$('#tardy_note').val($('#note_'+number).text());
				$('#tardy_delete').data('tardy_id', number);
			});

			$('#tardy_delete').on('click', function(){
				if(!confirm('申請を取り消します。よろしいですか？')) return false;
				let url="{{url('/api/webreq/tardy/delete')}}";
		    $.ajax(url, {
					type:'post',
					dataType:'json',
					data: {
						code: $('#tardy_delete').data('tardy_id'),
					}})
		    .done(function(data) {
					if (data.header.status == 'success') {
						let number = $('#tardy_delete').data('tardy_id');
						$('#code_'+number).parents('tr').addClass('cancel');
						$('#tardy_'+number).parents('td').empty().text('取消');
						M.Modal.getInstance($("#modal")).close();
					}
		    })
			});
		</script>
		<!--scripts end-->

	</body>
</html>

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>休暇申請一覧 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">休暇申請一覧</span>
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
						<div class="title">休暇申請一覧</div>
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

							<table class="shkTable holiday">

									<thead>
										<tr>
											<th>管理コード</th>
											<th>申請日</th>
											<th>申請</th>
											<th>区分</th>
											<th>取得日（自）</th>
											<th>取得日（至）</th>
											<th>日数</th>
											<th>事由</th>
											<th>操作</th>
										</tr>
									</thead>

									<tbody>

										@foreach($webreqs as $request)
										<tr @if($request->is_deleted)class="cancel"@endif>
											<td><div id="code_{{$request->id}}" data-request_class="{{$request->request_class}}"  data-date_of_occurence="{{$request->date_of_occurence}}" data-relationship="{{$request->relationship}}" data-substitute="{{$request->substitute_holiday_work}}">{{$request->code}}</div></td>
											<td><div id="request_date_{{$request->id}}">{{$request->request_date}}</div></td>
											<td><div id="type_{{$request->id}}">{{config('common.holiday_type')[$request->type]['name']}}</div></td>
											<td><div id="class_{{$request->id}}">{{config('common.holiday_class')[$request->class]}}</div></td>
											<td><div id="start_date_{{$request->id}}">{{$request->start_date}}</div></td>
											<td><div id="end_date_{{$request->id}}">{{$request->end_date}}</div></td>
											<td><div id="number_of_days_{{$request->id}}">{{$request->number_of_days}}</div></td>
											@if($request->type==2&&isset($request->substitute_holiday_work))
												@php
													$base = $request->substitute_holiday_work;
													$edit = substr($base,5,2).'/'.substr($base,8,2);
													$substitute = '振替日:'.$edit; 
												@endphp
											@else
												@php $substitute = ''; @endphp
											@endif
											<td class="left-align"><div id="note_{{$request->id}}" class="elp">{{$substitute}}{{$request->note}}</div></td>
											<td>
												@if($request->is_deleted)
												取消
												@else
												<a href="javascript:void(0);" data-target="modal" class="modal-trigger button waves-effect waves-light" id="holiday_{{$request->id}}">確認</a>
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
							<div class="title">休暇申請確認</div>
							<form action="">

								<!--itemWrap start-->
								<div class="itemWrap">

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>管理コード</label>
											<input type="text" class="" name="code" readonly id="holiday_code">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>申請</label>
											<input type="text" class="" name="code" readonly id="holiday_type">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>区分</label>
											<input type="text" class="" name="code" readonly id="holiday_class">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>申請日</label>
											<input type="text" class="" name="code" readonly id="holiday_request_date">
										</div>
									</div>
									<!--item end-->
								<div class="holidayType4">
									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>事由種別</label>
											<input type="text" class=""  style="max-width:300px;" name="code" readonly id="request_class">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>事由発生日</label>
											<input type="text" class="" name="code" readonly id="date_of_occurence">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>続柄</label>
											<input type="text" class="" name="code" readonly id="relationship">
										</div>
									</div>
									<!--item end-->
								</div>

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>取得日（自）</label>
											<input type="text" class="" name="code" readonly id="holiday_start_date">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>取得日（至）</label>
											<input type="text" class="" name="code" readonly id="holiday_end_date">
										</div>
									</div>
									<!--item end-->
								<div class="holidayType2">
									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>振替休日出勤日</label>
											<input type="text" class="" name="code" readonly id="substitute_holiday_work">
										</div>
									</div>
									<!--item end-->
								</div>

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>日数</label>
											<input type="text" class="" name="code" readonly id="holiday_number_of_days">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex" style="margin-top:0px">
										<div class="input-field">
											<label>事由</label>
											<textarea name="" id="holiday_note" cols="30" rows="10" readonly></textarea>
										</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light link" id="holiday_delete" data-holiday_id="">取消</a>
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
				let number = $(this).attr('id').slice(8);
				$('#holiday_code').val($('#code_'+number).text());
				$('#holiday_type').val($('#type_'+number).text());
				$('#holiday_class').val($('#class_'+number).text());
				$('#holiday_request_date').val($('#request_date_'+number).text());
				$('#holiday_start_date').val($('#start_date_'+number).text());
				$('#holiday_end_date').val($('#end_date_'+number).text());
				$('#holiday_number_of_days').val($('#number_of_days_'+number).text());
				$('#holiday_note').val($('#note_'+number).text());
				$('#holiday_delete').data('holiday_id', number);

				if ($('#holiday_type').val()=='振替休暇') {
					$('.holidayType2').css('display', 'block');
					$('#substitute_holiday_work').val($('#code_'+number).data('substitute'));

				} else {
					$('.holidayType2').css('display', 'none');
				}

				if ($('#holiday_type').val()=='慶弔休暇') {
					$('.holidayType4').css('display', 'block');
					var requestClass = @json(config('common.request_class'));
					$('#request_class').val(requestClass[$('#code_'+number).data('request_class')]['description']);
					$('#date_of_occurence').val($('#code_'+number).data('date_of_occurence'));
					$('#relationship').val($('#code_'+number).data('relationship'));

				} else {
					$('.holidayType4').css('display', 'none');
				}
			});

			$('#holiday_delete').on('click', function(){
				if(!confirm('申請を取り消します。よろしいですか？')) return false;
				let url="{{url('/api/webreq/holiday/delete')}}";
		    $.ajax(url, {
					type:'post',
					dataType:'json',
					timeout: 10000,
					data: {
						code: $('#holiday_delete').data('holiday_id'),
					}})
		    .done(function(data) {
					if (data.header.status == 'success') {
						let number = $('#holiday_delete').data('holiday_id');
						$('#code_'+number).parents('tr').addClass('cancel');
						$('#holiday_'+number).parents('td').empty().text('取消');
						M.Modal.getInstance($("#modal")).close();
					}
		    })
			});
		</script>
		<!--scripts end-->

	</body>
</html>

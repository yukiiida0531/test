<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>旅費・仮払申請管理 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
		<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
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
									<span class="breadcrumb">旅費・仮払申請管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">旅費・仮払申請管理</div>

						@if ($errors->any())
						<div class="errorBox">
							<ul>
								@php $errorList = []; @endphp
								@foreach ($errors->all() as $error)
								@if (!in_array($error, $errorList))
								@php $errorList[] = $error; @endphp
								<li>
									<div class="inner">{{$error}}</div>
								</li>
								@endif
								@endforeach
							</ul>
						</div>
						@endif

						<form action="" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<label>部署</label>
									<select class="browser-default" name="dept" id="dept">
										<option value="" selected>選択してください。</option>
										@foreach($depts as $dept)
										@php $deptId = str_pad($dept->id, 3, 0, STR_PAD_LEFT);@endphp
										<option value="{{$dept->id}}" @if(old('dept')==$dept->id) selected @endif>{{$dept->name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>社員</label>
									<select id="user_select" class="browser-default select_search" name="employee">
									</select>
									<div class="checkbox">
										<label style="margin-left:20px">
											<input type="checkbox" class="filled-in including_retirees" name="including_retirees" id="including_retirees" @if ( (null != old('including_retirees'))&&old('including_retirees')=='on')  checked="checked" @endif>
											<span>退職者含む</span>
										</label>
									</div>
								</div>
								<!--item end-->

								@php
									$date = date("Y-m-t");
									$firstDate = date('Y-m-d', strtotime('first day of ' . $date));
								@endphp
								<!--item start-->
								<div class="item">
									<label for="">出張開始日</label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" class="date-format" name="start_date1" value="{{old('start_date1', $firstDate)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span>～</span>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" class="date-format" name="start_date2" value="{{old('date2', $date)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
								<!--item end-->

							</div>
							<!--contents end-->

							<!--btnArea start-->
							<div class="btnArea">
							<button type="button" class="submit waves-effect waves-light" id="submit-button">検索</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
							</div>
							<!--btnArea end-->
							<input type="hidden" id="old_employee" name="old_employee"  value="{{old('old_employee')}}">

						</form>

					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult fullWidth">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--leftContents start-->
								@php $total = count($webreqs)>0 ? $webreqs->total() : 0; @endphp
								<div class="leftContents">
									<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
									<div class="resultPagination">
										@if(count($webreqs)>0) {{$webreqs->appends(request()->input())->links()}} @endif
									</div>
								</div>
								<!--leftContents end-->

							</div>
							<!--searchResultHeader end-->

							@if($total > 0)

							<table class="shkTable fullWidth">

									<thead>
										<tr>
											<th>状態</th>
											<th>管理コード</th>
											<th>申請日</th>
											<th>社員名</th>
											<th>プロジェクトコード</th>
											<th>出張先</th>
											<th>出張先詳細</th>
											<th>出張目的</th>
											<th>出張期間</th>
											<th>仮払</th>
											<th>仮払受取予定日時</th>
											<th>仮払金額</th>
											<th>精算予定日時</th>
											<th>備考</th>
										</tr>
									</thead>

									<tbody>

										@foreach ($webreqs as $request)
										<tr class="@if($request->is_deleted)cancel @endif">
											<td>@if($request->is_deleted) 取消 @else 有効 @endif</td>
											<td>{{$request->code}}</td>
											<td>{{$request->request_date}}</td>
											<td>{{$request->user->name}}</td>
											<td>{{$request->projectDetail->full_id}}</td>
											<td>{{config('pref')[$request->prefecture]}}</td>
											<td class="left-align">{{$request->destination}}</td>
											<td class="left-align">{{$request->purpose}}</td>
											<td>{{$request->start_date}}～{{$request->end_date}}</td>
											<td>@if($request->is_temp_payment) 要 @else 不要 @endif</div></td>
											<td>@if($request->is_temp_payment) {{$request->receipt_date}} {{$request->receipt_time}} @else ー @endif</td>
											<td>@if($request->is_temp_payment) {{number_format($request->temp_payment_price)}} @else ー @endif</td>
											<td>{{$request->settlement_date}} {{$request->settlement_time}}</td>
											<td class="left-align">{{$request->note}}</td>
										</tr>
										@endforeach

									</tbody>

								</table>

							<!--searchResultHeader start-->
							<div class="searchResultFooter">

									<!--leftContents start-->
									<div class="leftContents">
                    <span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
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


		<!--scripts start-->
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/select2.min.js')}}"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
			var isLoad = true;
			$(document).ready(function() {
				$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
				});
				$('#including_retirees').trigger('change');
			});

			$('#dept').on('change', function(){
				let users = @json($users);
				userSelect = $('#user_select');
				userSelect.children().remove();
				option = $('<option>').val('').prop('selected', true).text("{{config('common.select_caption')['']}}");
				userSelect.append(option);

				for(userId in users) {
					if($('#dept').val()==''||users[userId].dept_id==parseInt($('#dept').val())) {
						if(users[userId].retired==0||$('#including_retirees').prop("checked")==true) {
							option = $('<option>').val(users[userId].id).text(users[userId].name);
							userSelect.append(option);
						}
					}
				}
			});
				
			$('#including_retirees').on('change', function() {
				let users = @json($users);
				$('.select_search').each(function() {
					var selectedVal = $(this).val();
					$(this).children().remove();
					option = $('<option>').val('').prop('selected', true).text("{{config('common.select_caption')['']}}");
					$(this).append(option);

					for(userId in users) {
						if(users[userId].retired==0||$('#including_retirees').prop("checked") == true) {
							if($('#dept').val()==''||users[userId].dept_id==parseInt($('#dept').val())) {
								option = $('<option>').val(users[userId].id).text(users[userId].name);
								$(this).append(option);
							}
						}
					}

					$(this).val(selectedVal).trigger("change");
					if($(this).prop("selectedIndex")<1) $(this).prop("selectedIndex", 0);
				});

				if(isLoad) {
					$('#user_select').find('option').each(function() {
						if ($(this).val() == $('#old_employee').val()) {
							$('#user_select').val($('#old_employee').val()).trigger("change");
						}
					});
					isLoad = false;
				}
			});
			$('#submit-button').on('click', function() {
				$('#old_employee').val($('#user_select').val());
				$('#form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

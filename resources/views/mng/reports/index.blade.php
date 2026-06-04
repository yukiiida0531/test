<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>勤務報告書一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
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
									<span class="breadcrumb">勤務報告書管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">

						<div class="title">勤務報告書一覧</div>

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

						<form method="get" action="{{url('/mng/reports')}}" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									@php
										use Carbon\Carbon;
										$today = Carbon::now()->format('d');
										if ($today<10) {
											$defaultYear = Carbon::now()->addMonths(-1)->format('Y');
											$defaultMonth = Carbon::now()->addMonths(-1)->format('m');
										} else {
											$defaultYear = Carbon::now()->format('Y');
											$defaultMonth = Carbon::now()->format('m');
										}
									@endphp
									<div class="input-field noGrow">
										<label>年月</label>
										<input type="text" class="short" name="year" value="{{old('year', $defaultYear)}}">
										<span class="unit">年</span>
										<input type="text" class="short" name="month" value="{{old('month', $defaultMonth)}}">
										<span class="unit">月</span>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>部署</label>
									<select class="browser-default" name="dept" id="dept">
										<option value="" selected>選択してください。</option>
										@foreach($depts as $dept)
										@php $deptId = str_pad($dept->id, 3, 0, STR_PAD_LEFT);@endphp
										<option value="{{$deptId}}" @if(old('dept',$user->dept_id)==$deptId) selected @endif>{{$dept->name}}</option>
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

								<!--item start-->
								<div class="item">
									<label>承認</label>
									<select class="browser-default" name="approval">
										<option value="" selected>選択してください。</option>
										<option value="0" @if(old('approval')=='0') selected @endif>未承認</option>
										<option value="1" @if(old('approval')=='1') selected @endif>承認済</option>
									</select>
								</div>
								<!--item end-->
								@php $isKeiei = in_array($user->approval_rank, [2,3]); @endphp

								@if ($isKeiei)
								<!--item start-->
								<div class="item">
									<label>経営企画１承認</label>
									<select class="browser-default" name="approval_keiei1">
										<option value="" selected>選択してください。</option>
										<option value="0" @if(old('approval_keiei1')=='0') selected @endif>未承認</option>
										<option value="1" @if(old('approval_keiei1')=='1') selected @endif>承認済</option>
									</select>
								</div>
								<!--item end-->
								<!--item start-->
								<div class="item">
									<label>経営企画２承認</label>
									<select class="browser-default" name="approval_keiei2">
										<option value="" selected>選択してください。</option>
										<option value="0" @if(old('approval_keiei2')=='0') selected @endif>未承認</option>
										<option value="1" @if(old('approval_keiei2')=='1') selected @endif>承認済</option>
									</select>
								</div>
								<!--item end-->
								@endif
								<!--item start-->
								<div class="item">
									<label>管理承認</label>
									<select class="browser-default" name="approval_keiei3">
										<option value="" selected>選択してください。</option>
										<option value="0" @if(old('approval_keiei3')=='0') selected @endif>未承認</option>
										<option value="1" @if(old('approval_keiei3')=='1') selected @endif>承認済</option>
									</select>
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
							@php $total = count($reports)>0 ? $reports->total() : 0; @endphp
							<div class="leftContents">
								<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
									@if(count($reports)>0) {{$reports->appends(request()->input())->links()}} @endif
								</div>
							</div>
							<!--leftContents end-->

							<!--rightContents start-->
							<div class="rightContents">
								<a href="{{url('/mng/reports/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">勤務報告書ダウンロード</a>
							</div>
							<!--rightContents end-->

						</div>
						<!--searchResultHeader end-->

						@if(count($reports) > 0)

						<!--prdMod start-->
						<div class="prdMod prdMod--add">

							<table class="shkTable">

								@if(isset($date['year']))
								<caption>{{$date['year']}}年{{$date['month']}}月</caption>
								@endif

								<thead>
									<tr>
										<th>社員コード</th>
										<th>氏名</th>
										<th>最終入力日</th>
										<th>承認者</th>
										<th>ステータス</th>
										<th>承認日</th>
										@if ($isKeiei)
										<th>経営企画1</th>
										<th>経営企画2</th>
										@endif
										<th>部長</th>
										<th>管理</th>
										<th>上司</th>
										<th></th>
									</tr>
								</thead>

								<tbody>

									@foreach($reports as $report)
									@php $isSubordinate = in_array($report->user_id, $allSubordinateIds); @endphp
									<tr >
										<td>{{$report->user->employee_code}}</td>
										<td>{{$report->user->name}}</td>
										<td>
											@php $day = $report->last_input_day; @endphp
											{{isset($day) ? $date['month'].'/'.$day : '入力なし'}}
										</td>
										<td>
											@php
												$lastApprovalUser = $report->getLastApprovalUser();
											@endphp
											{{$lastApprovalUser}}
										</td>
										<td>
											@if($isSubordinate)
												@if(isset($report['approval'.$user->approval_rank.'_user_id']))
												承認済
												@else
												未承認
												@endif
											@elseif($user->approval_rank==6&&$report->user->dept_id==2)
												@if($report['approval6_user_id']==$user->id)
												承認済
												@else
												未承認
												@endif
											@else
											ー
											@endif
										</td>
										<td>
											@if($isSubordinate)
											{{$report['approval'.$user->approval_rank.'_date']}}
											@else
											ー
											@endif
										</td>
										@if ($isKeiei)
										<td>
											{{$report->approval2_date}}<br>{{$report->approval2User->nickname}}
										</td>
										<td>
											{{$report->approval3_date}}<br>{{$report->approval3User->nickname}}
										</td>
										@endif
										<td>
											{{$report->approval4_date}}<br>{{$report->approval4User->nickname}}
										</td>
										<td>
											{{$report->approval6_date}}<br>{{$report->approval6User->nickname}}
										</td>
										<td>
											{{$report->approval5_date}}<br>{{$report->approval5User->nickname}}
										</td>
										<td>
										<a href="{{url('/mng/reports/'.$report->user->employee_code.'/0'.'?ym='.$date['year'].str_pad($date['month'], 2, 0, STR_PAD_LEFT))}}" data-target="modal" class="button waves-effect waves-light">確認</a>
										@role('system')
											<a href="{{url('/mng/reports/'.$report->user->employee_code.'/1'.'?ym='.$date['year'].str_pad($date['month'], 2, 0, STR_PAD_LEFT))}}" data-target="modal" class="button waves-effect waves-light">修正</a>
										@endrole
										</td>
									</tr>
									@endforeach

								</tbody>

							</table>

						</div>
						<!--prdMod end-->

						<!--searchResultHeader start-->
						<div class="searchResultFooter">

							<!--leftContents start-->
							<div class="leftContents">
								<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
									@if(count($reports)>0) {{$reports->appends(request()->input())->links()}} @endif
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
		<script src="{{asset('js/bundle.js')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/select2.min.js')}}"></script>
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
				option = $('<option>')
					.val('')
					.prop('selected', true)
					.text("{{config('common.select_caption')['']}}");
					userSelect.append(option);

				for(userId in users) {
					if($('#dept').val()==''||users[userId].dept_id==parseInt($('#dept').val())) {
						if(users[userId].retired==0||$('#including_retirees').prop("checked")==true) {
							option = $('<option>')
								.val(users[userId].id)
								.text(users[userId].name);
								userSelect.append(option);
						}
					}
				}
				$('#user_select').find('option').each(function() {
					if ($(this).val() == "{{old('employee')}}") {
						$(this).attr("selected", "selected");
					}
				});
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

				if (isLoad) {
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

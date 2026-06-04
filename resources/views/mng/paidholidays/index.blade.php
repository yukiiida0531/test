<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>有給休暇管理台帳 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
		<style type="text/css">
		<!--
			.shkTable th {font-weight: 700}
			.days::after {content: '日'	}
			.months::after {content: 'ヶ月'	}
			.percent::after {content: '％'	}
			.stickyTable thead th {
				/* 縦スクロール時に固定する */
				position: -webkit-sticky;
				position: sticky;
				top: 1px;
				/* tbody内のセルより手前に表示する */
				background-color: #E4E4E4;
			}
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
									<span class="breadcrumb">有給休暇管理台帳</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">有給休暇管理台帳</div>

						<form method="get" action="{{url('/mng/paidholidays')}}" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">
							<!--item start-->
								<div class="item">
									<label>所属会社</label>
									<select class="browser-default" name="group_company_id">
										<option value="" selected>選択してください。</option>
										@foreach($groupCompanies as $groupCompany)
										<option value="{{$groupCompany->id}}" @if(old('group_company_id')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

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

								<!--item start-->
								<div class="item">
									@php $ymd = date('Y-m-d'); @endphp

									<label for="">基準日</label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" class="date-format" name="base_date" value="{{old('base_date',$ymd)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="">消化日数</label>
										<input type="text" class="numeric validate" name="used_days1" value="{{old('used_days1')}}" maxlength="2">
										<span>～</span>
										<input type="text" class="numeric validate" name="used_days2" value="{{old('used_days2')}}" maxlength="2">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="">残り日数</label>
										<input type="text" class="numeric validate" name="left_days1" value="{{old('left_days1')}}" maxlength="2">
										<span>～</span>
										<input type="text" class="numeric validate" name="left_days2" value="{{old('left_days2')}}" maxlength="2">
									</div>
								</div>
								<!--item end-->

								<input type="hidden" name="extra_search" value="0">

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
                		@php $total = count($paidHolidays)>0 ? $paidHolidays->total() : 0; @endphp
                			<div class="leftContents">
                  				<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
	                  			@if(count($paidHolidays)>0) {{$paidHolidays->appends(request()->input())->links()}} @endif
								</div>
                			</div>
							<!--leftContents end-->

								<!--rightContents start-->
								<div class="rightContents">
									<a href="{{url('/mng/paidholidays/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

							@if($total > 0)

							<!--searchResultContents start-->
							<div class="searchResultContents">

							<table class="shkTable stickyTable z-depth-0">

									<thead>
										<tr>
											<th>社員コード</th>
											<th>社員名</th>
											<th>所属部署</th>
											<th>所属会社</th>
											<th>付与日</th>
											<th>勤続月数</th>
											<th>付与日数</th>
											<th>前期繰越</th>
											<th>期首日数</th>
											<th>消化日数</th>
											<th>残り日数</th>
											<th>時効消滅</th>
											<th>次期繰越</th>
										</tr>
									</thead>

									<tbody>

									@foreach ($paidHolidays as $detail)
									<tr data-href="{{url('/mng/paidholidays/'.$detail->id)}}">
											<td>{{$detail->user->employee_code}}</td>
											<td>{{$detail->user->name}}</td>
											<td>{{$detail->user->dept->name}}</td>
											<td>{{$detail->user->groupCompany->name}}</td>
											<td>{{$detail->granted_date}}</td>
											<td class="months">{{$detail->months}}</td>
											<td class="days">{{$detail->granted_days}}</td>
											<td class="days">{{$detail->carryover_days}}</td>
											<td class="days">{{$detail->beginning_days}}</td>
											<td class="days">{{$detail->used_days}}</td>
											<td class="days" style="font-weight:700;font-size:1.2em">{{$detail->left_days}}</td>
											<td class="days">{{$detail->lost_days}}</td>
											<td class="days">{{$detail->next_carryover_days}}</td>
										</tr>
    	                			@endforeach

									</tbody>

							</table>
							</div>
					<!--searchResultContents end-->

							<!--searchResultHeader start-->
							<div class="searchResultFooter">

									<!--leftContents start-->
  								<div class="leftContents">
  									<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
										<div class="resultPagination">
		                  @if(count($paidHolidays)>0) {{$paidHolidays->appends(request()->input())->links()}} @endif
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

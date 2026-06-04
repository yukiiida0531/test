<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>有給休暇管理 | 有給休暇管理台帳更新 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
		<style type="text/css">
		<!--
		.days::after {
			content: '日'
		}
		.months::after {
			content: 'ヶ月'
		}
		.percent::after {
			content: '％'
		}
		.pTable {
			border-collapse: collapse;
			min-width: 380px;
		}
		.pTable.fullWidth {
			max-width: 100%;
		}
		.pTable caption {
			text-align: left;
			font-size: 16px;
			font-weight: 700;
			margin-bottom: 10px;
			padding-top: 15px;
		}
		.pTable thead tr {
			background-color: #cfdcde;
		}
		.pTable tbody tr.cancel {
			background-color: #c8c8c8;
		}
		.pTable tbody tr.attention {
			background-color: #fee1e5;
		}
		.pTable td,
		.pTable th {
			border: 1px solid #c8c8c8;
			font-size: 13px;
			text-align: center;
			white-space: nowrap;
		}
		.kTable th{font-weight: 700}
		.pTable th{font-weight: 700}
		.pTable td{font-weight: 500}
		.pTable td a {
			display: -webkit-inline-box;
			display: -ms-inline-flexbox;
			display: inline-flex;
		}
		.pTable td input[type="text"] {
			background-color: #fff;
			border: 1px solid #c8c8c8;
			padding: 5px 10px;
			height: auto;
			-webkit-box-sizing: border-box;
			box-sizing: border-box;
			margin-bottom: 0;
			font-size: 13px;
			-webkit-box-shadow: none !important;
			box-shadow: none !important;
		}
		.accent {
			font-size:1em !important;
			weight:700 !important
		}
		.stickyTable thead th {
			/* 縦スクロール時に固定する */
			position: -webkit-sticky;
			position: sticky;
			top: 1px;
			/* tbody内のセルより手前に表示する */
			z-index: 10;
			background-color: #E4E4E4;
		}
		.statusMessage {
			padding:1em;
			border:solid 1px #c0c0c0;
			background-color:#fff;
			font-size: 14px!important;
			font-weight:bold!important;
			text-align: center;
			color: #6BC240;
			max-width: 980px;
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
									@if($search['type'] == 'paidholidays')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.paidholidays_search_type')[$search['sub_type']]}}</a>
									<a href="{{url('/mng/'.$search['sub_type'])}}/{{$baseid}}" class="breadcrumb">有給休暇管理台帳【個人】</a>
									@endif
									<span class="breadcrumb">有給休暇管理台帳更新</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">
						<div class="subpageTitle">有給休暇管理台帳更新</div>
					</div>

					<!--prdModHeader end-->
					@if (session('status'))
						<div class="statusMessage">{{session('status')}}</div>
					@endif

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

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

					<form id="form" method="post" action="{{url('/mng/paidholidays/'.$paidholiday->id)}}">
            				@csrf
						<table class="kTable">
							<colgroup>
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							</colgroup>
							<tr style="border:none;">
								<th>社員コード</th>
								<th>社員名</th>
								<th>所属</th>
								<th>所属会社</th>
								<th>雇用形態</th>
							</tr>
							<tr style="height:40px">
								<td class="accent">{{$paidholiday->user->employee_code}}</td>
								<td class="accent">{{$paidholiday->user->name}}</td>
								<td class="accent">{{$paidholiday->user->dept->name}}</td>
								<td class="accent">{{$paidholiday->user->groupCompany->name}}</td>
								<td class="accent">{{config('common.employee_statuses')[$paidholiday->user->status]}}</td>
							</tr>
							<tr>
								<th>入社日</th>
								<th>勤続月数</th>
								<th>勤続年数</th>
								<th>基準日</th>
								<th>消化日数</th>
								<th>残日数</th>
							</tr>
							<tr style="height:40px">
								<td class="accent">{{$paidholiday->user->hire_date}}</td>
								<td class="months accent"">{{$paidholiday->months}}</td>
								@php
									$year  = floor($paidholiday->months / 12);
									$month = $paidholiday->months % 12;
								@endphp
								<td class="accent">{{$year}}年 {{$month}}ヶ月</td>
								<td class="accent">{{$paidholiday->granted_date}}</td>
								<td class="days accent">{{$paidholiday->used_days}}</td>
								<td class="days accent">{{$paidholiday->left_days}}</td>
							</tr>
						</table>
						<table class="kTable">
							<colgroup>
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							<col style="width:100px">
							</colgroup>
							@if($mode==1)
							<tr style="border:none;">
								<th>付与日数</th>
								<th>前期繰越</th>
								<th>期首日数</th>
								<th>消化日数</th>
								<th>期末日数</th>
								<th>時効消滅</th>
								<th>次期繰越</th>
							</tr>
							<tr style="height:40px">
								<td class="days accent" style="margin-bottom:1px">
									<input type="text" class="numeric{{$errors->has('granted_days')?' is-invalid':''}}" style="width:80px;height:1.2em" id="granted_days" name="granted_days" value="{{old('granted_days', $paidholiday->granted_days)}}" maxlength="2">
								</td>
								<td class="days accent" style="margin-bottom:1px">
									<input type="text" class="numeric{{$errors->has('carryover_days')?' is-invalid':''}}" style="width:80px;height:1.2em" id="carryover_days" name="carryover_days" value="{{old('carryover_days', $paidholiday->carryover_days)}}" maxlength="4">
								</td>
								<td class="days accent" style="margin-bottom:1px">
									<input readonly type="text" class="numeric{{$errors->has('beginning_days')?' is-invalid':''}}" style="width:80px;height:1.2em;border:none" id="beginning_days" name="beginning_days" value="{{old('beginning_days', $paidholiday->beginning_days)}}" tabindex="-1">
								</td>
								<td class="days accent" style="margin-bottom:1px">
									<input type="text" class="numeric{{$errors->has('used_days')?' is-invalid':''}}" style="width:80px;height:1.2em" id="used_days" name="used_days" value="{{old('used_days', $paidholiday->used_days)}}" maxlength="4">
								</td>
								<td class="days accent" style="margin-bottom:1px">
									<input readonly type="text" class="numeric{{$errors->has('left_days')?' is-invalid':''}}" style="width:80px;height:1.2em;border:none" id="left_days" name="left_days" value="{{old('left_days', $paidholiday->left_days)}}" tabindex="-1">
								</td>
								<td class="days accent" style="margin-bottom:1px">
									<input readonly type="text" class="numeric" style="width:80px;height:1.2em;border:none" id="lost_days" name="lost_days" value="{{old('lost_days', $paidholiday->lost_days)}}" tabindex="-1">
								</td>
								<td class="days accent" style="margin-bottom:1px">
									<input readonly type="text" class="numeric" style="width:80px;height:1.2em;border:none" id="next_carryover_days" name="next_carryover_days" value="{{old('next_carryover_days', $paidholiday->next_carryover_days)}}" tabindex="-1">
								</td>
							</tr>
							@endif
							@if($mode==2)
							<tr>
								<th>全労働日数</th>
								<th>出勤日数</th>
								<th>出勤率</th>
								<th>更新日</th>
								<th colspan="3"></th>
							</tr>
							<tr style="height:40px;border:none">
								<td class="days accent" style="margin-bottom:1px">
									<input type="text" class="numeric {{$errors->has('total_working_days')?' is-invalid':''}}" style="width:80px;height:1.2em" id="total_working_days" name="total_working_days" value="{{old('total_working_days', $paidholiday->total_working_days)}}" maxlength="3">
								</td>
								<td class="days accent" style="margin-bottom:1px">
									<input type="text" class="numeric{{$errors->has('attendance_days')?' is-invalid':''}}" style="width:80px;height:1.2em" id="attendance_days" name="attendance_days" value="{{old('attendance_days', $paidholiday->attendance_days)}}" maxlength="3">
								</td>
								<td class="percent accent" style="margin-bottom:1px">
									<input readonly type="text" class="numeric" style="width:80px;height:1.2em;border:none" id="attendance_rate" name="attendance_rate" value="" tabindex="-1">
								</td>
								<td class="accent" style="margin-bottom:1px;white-space:nowrap">{{$paidholiday->updated_at}}</td>
								<td colspan="3">
									<a href="#" id="attendanceRateButton" class="button waves-effect waves-light" style="width:100px">出勤率再計算</a>
								</td>
							</tr>
							@endif
							<tr style="border:none">
								<th colspan="7">備考</th>
							</tr>
							<tr style="height:40px;border:none">
								<td colspan="7">
									<textarea class="auto-resize {{$errors->has('note')?' is-invalid':''}}" style="min-height:4em;margin-top:10px" name="note" id="" rows="1">{{old('note', $paidholiday->note)}}</textarea>
								</td>
							</tr>
						</table></br>

						<!--btnArea start-->
						<div class="btnArea" style="max-width:980px">
						<button type="button" class="submit waves-effect waves-light" id="submit-button">更新</button>
						@if ($mode==2&&$paidholiday->user->attendance_calculation==2)
						<button type="button" class="submit waves-effect waves-light" id="confirm-button">確定</button>
						@endif
						<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
						<button type="button" class="waves-effect waves-light" id="returnToPreviousPage">戻る</button>
						</div>
						<!--btnArea end-->
						<input type="hidden" name="mode" value="{{$mode}}">
						<input type="hidden" name="baseid" value="{{$baseid}}">
					</form>

					</div>
					<!--prdMod end-->

				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

		<!-- 出勤率再計算用フォーム -->
		<form id="form-attendance_rate" method="post" action="{{url('/mng/paidholidays/'.$baseid)}}">
        	@csrf
			@method('PUT')
			<input type="hidden" name="user_id" value="{{$paidholiday->user_id}}">
			<input type="hidden" name="base_date" value="{{$paidholiday->granted_date}}">
			<input type="hidden" name="baseid" value="{{$baseid}}">
			<input type="hidden" name="mode" value="{{$mode}}">
		</form>

		<!-- 出勤率確定用フォーム -->
		<form id="form-confirm_attendance_rate" method="post" action="{{url('/mng/paidholidays/'.$baseid.'/confirm')}}">
        	@csrf
			@method('PUT')
			<input type="hidden" name="user_id" value="{{$paidholiday->user_id}}">
			<input type="hidden" name="base_date" value="{{$paidholiday->granted_date}}">
			<input type="hidden" name="baseid" value="{{$baseid}}">
			<input type="hidden" name="id" value="{{$paidholiday->id}}">
			<input type="hidden" name="total_working_days" id="confirm_total_working_days" value="">
			<input type="hidden" name="attendance_days" id="confirm_attendance_days" value="">
			<input type="hidden" name="mode" value="3">
			<input type="hidden" name="mode" value="3">
		</form>
			

		<!--scripts start-->
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
    <script>
		$(document).ready(function(){
			$('.numeric').each(function() {
				var num = addComma($(this).val());
				$(this).val(num);
			});
			calcAttendanceRate();

		});
		$('#granted_days').on('change', function() {
			calcPaidHolidays();
		});
		$('#carryover_days').on('change', function() {
			calcPaidHolidays();
		});
		$('#used_days').on('change', function() {
			calcPaidHolidays();
		});
		$('#total_working_days').on('change', function() {
			calcAttendanceRate();
		});
		$('#attendance_days').on('change', function() {
			calcAttendanceRate();
		});
		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			$('#form').submit();
		});

		$('#attendanceRateButton').on('click', function() {
			if (confirm('出勤率を再計算します。よろしいですか？')) {
				$('#form-attendance_rate').submit();
			}
		});

		$('#confirm-button').on('click', function() {
			if (confirm('出勤率を確定し、次年度の有給付与数を確定します。\n確定してよろしいですか？\n\n※確定後は、元に戻せなくなります。')) {
				$('#confirm_total_working_days').val($('#total_working_days').val());
				$('#confirm_attendance_days').val($('#attendance_days').val());
				$('#form-confirm_attendance_rate').submit();
			}
		});

		$('#returnToPreviousPage').on('click', function() {
			window.location.href = '{{url('/mng/'.$search['sub_type'].'/'.$baseid)}}';
			return true;
		});

		function calcPaidHolidays() {
			if ($.isNumeric($('#granted_days').val())&&$.isNumeric($('#carryover_days').val())) {
				let $grantedDays = $('#granted_days').val();
				let $carryoverDays = $('#carryover_days').val();
				let $beginningDays = Number($grantedDays) + Number($carryoverDays);
				let $usedDays = $('#used_days').val();
				let $endDays = $beginningDays - $usedDays;
				if ($endDays>$grantedDays) {
					$nextCarryoverDays = $grantedDays;
				} else {
					$nextCarryoverDays = $endDays;
				}
				$extinctionDays = $endDays - $nextCarryoverDays;
				
				$('#beginning_days').val($beginningDays);
				$('#used_days').val($usedDays);
				$('#left_days').val($endDays);
				$('#lost_days').val($extinctionDays);
				$('#next_carryover_days').val($nextCarryoverDays);
			}
		}

		


		function calcAttendanceRate() {
			if ($.isNumeric($('#total_working_days').val())&&$.isNumeric($('#attendance_days').val())) {
				if ($('#total_working_days').val()!=0) {
					$rate = Math.round($('#attendance_days').val() / $('#total_working_days').val() * 100 * 100) / 100;
					$('#attendance_rate').val($rate.toFixed(2));
				} else {
					$('#attendance_rate').val(0);
				}
			}
		}

    </script>
		<!--scripts end-->

	</body>
</html>

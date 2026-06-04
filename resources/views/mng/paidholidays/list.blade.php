<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>有給休暇管理 | 有給休暇管理台帳 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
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
			background-color: #E4E4E4;
		}
		.currentRow {
			background-color: #ffe4e1 !important;
			font-weight: 800 !important;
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
									@endif
									<span class="breadcrumb">有給休暇管理台帳【個人】</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">
						<div class="subpageTitle">有給休暇管理台帳</div>
					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						@if ($errors->any())
						<div class="errorBox">
							<ul>
								<li>
									<div class="inner">入力エラーがあります。</div>
								</li>
							</ul>
						</div>
						@endif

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
								<td class="months accent">{{$paidholiday->months}}</td>
								@php
									$year  = floor($paidholiday->months / 12);
									$month = $paidholiday->months % 12;
									$currentGrantedDate = $paidholiday->granted_date; 
								
									$lastYear = (int)substr($paidholiday->granted_date,0,4);
									$lastYear = $lastYear - 1;
									$lastGrantedDate = $lastYear.substr($paidholiday->granted_date,4,6);
									$today = date('Y-m-d');

								@endphp
								<td class="accent">{{$year}}年 {{$month}}ヶ月</td>
								<td class="accent">{{$paidholiday->granted_date}}</td>
								<td class="days accent">{{$paidholiday->used_days}}</td>
								<td class="days accent">{{$paidholiday->left_days}}</td>
							</tr>
						</table>
					<!--searchResult start-->
					<div class="searchResult fullWidth">
						<!--searchResultHeader start-->
						<div class="searchResultHeader">
							<!--rightContents start-->
							<div class="rightContents" style="margin-bottom:10px">
								<a href="{{url('/mng/paidholidays/'.$paidholiday->id.'/exportlist?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
							</div>
							<!--rightContents end-->
						</div>
						<!--searchResultHeader end-->

						<!--searchResultContents start-->
						<div class="searchResultContents">
						<table class="pTable stickyTable striped z-depth-0">
							<thead>
							<tr>
								<th>付与日</th>
								<th>勤続月数</th>
								<th>付与日数</th>
								<th>前期繰越</th>
								<th>期首日数</th>
								<th>消化日数</th>
								<th>期末日数</th>
								<th>時効消滅</th>
								<th>次期繰越</th>
								<th>全労働日数</th>
								<th>勤務日数</th>
								<th>出勤率</th>
								<th>出勤率確定</th>
							@role('system')
								<th>操作</th>
							@endrole
								<th>備考</th>
							</tr>
							</thead>
							<tbody>
						@foreach ($paidholidays as $detail)
							@php
								if ($paidholiday->id == $detail->id) {
									$currentClass = 'currentRow';
								} else {
									$currentClass = '';
								}
							@endphp
							<tr>
								<td class="{{$currentClass}}">{{$detail->granted_date}}</td>
								<td class="{{$currentClass}} months">{{$detail->months}}</td>
								<td class="{{$currentClass}} days">{{$detail->granted_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->carryover_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->beginning_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->used_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->left_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->lost_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->next_carryover_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->total_working_days}}</td>
								<td class="{{$currentClass}} days">{{$detail->attendance_days}}</td>
								<td class="{{$currentClass}} percent">{{$detail->attendance_rate}}</td>
								<td class="{{$currentClass}}">
								@isset(config('common.confirmed_class')[$detail->confirmed_class])
									{{config('common.confirmed_class')[$detail->confirmed_class]}}
								@endisset
								</td>
							@role('system')
								<td class="{{$currentClass}}">
								@if ($detail->granted_date==$currentGrantedDate)
									<a href="{{url('/mng/paidholidays/'.$detail->id.'/edit?mode=1&baseid='.$paidholiday->id)}}" class="button waves-effect waves-light">編集</a>
									@if ($detail->granted_date<=$today)
									<a href="{{url('/mng/paidholidays/'.$detail->id.'/edit?mode=2&baseid='.$paidholiday->id)}}" class="button waves-effect waves-light">出勤率</a>
									@endif
								@endif	
								@if ($detail->granted_date==$lastGrantedDate&&$detail->granted_date<=$today)
									@if(in_array($detail->confirmed_class,[1,2]))
									<a href="{{url('/mng/paidholidays/'.$detail->id.'/edit?mode=2&baseid='.$paidholiday->id)}}" class="button waves-effect waves-light">出勤率</a>
									@endif
								@endif	
								</td>
							@endrole
								<td class="{{$currentClass}} alignLeft" style="max-width:200px">{{$detail->note}}</td>
							</tr>
						@endforeach
							</tbody>
						</table>
						</div>
						<!--searchResultContents end-->
					</div>
					<!--searchResult end-->
					</div>
					<!--prdMod end-->


				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

		<!--scripts start-->
    	<script src="{{asset('js/bundle.js')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
    <script>
		$(document).ready(function(){
			$('.numeric').each(function() {
				var num = addComma($(this).val());
				$(this).val(num);
			});
		});
		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			$('#form').submit();
		});

    </script>
		<!--scripts end-->

	</body>
</html>

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>勤務報告書 | 勤務報告書一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?20220601')}}" rel="stylesheet">
		<style>
		.statusMessage {
			padding:1em;
			border:solid 1px #c0c0c0;
			background-color:#fff;
			font-size: 14px!important;
			font-weight:bold!important;
			text-align: center;
			color: #6BC240;
		}
		.note { padding:0px 2px!important;text-align:left!important;max-width:80px;height:auto;word-wrap:break-word;line-height:1em!important}
		.kTable thead {
			/* 縦スクロール時に固定する */
			position: -webkit-sticky;
			position: sticky;
			top: 2px;
			/* tbody内のセルより手前に表示する */
			z-index: 1;
			background-color: #E4E4E4;
		}
		.itemName {font-size:13px;background-color:#cfdcde;padding:5px 3px;height:8px}
		.itemValue {font-size:13px;padding:2px 10px;}
		.itemValue:nth-of-type(3) {width:10px;}
		.noteHead {width:200px}
		.kTable th:nth-child(n+5):nth-child(-n+15){max-width:100px}
		.kTable td:nth-child(n+5):nth-child(-n+15){max-width:100px}

		.entry {
			padding-left:1px;padding-right:1px
		}
		.hasAttention {
			background-color:#F5667E
		}
		@media only screen and (min-width: 641px){
			.kPaginationLeft {}
			.subscribed {border: 1px solid #c8c8c8;max-width:300px;margin-top:2px}
			.mobile {display:none}
			.noteHead {max-width:200px}
		}
		@media only screen and (max-width: 640px){
		.subscribed {border: 1px solid #c8c8c8;width:100%;margin-top:2px}
			html,body{height:auto;min-width:0;overflow:visible}
			body .header{width:100%;position:fixed;left:0;top:0}
			body .header .logo{display:none}
			body .header .contents .date{display:none}
			body .header .contents .nav ul li{display:none}
			body .header .contents .nav ul li.app{display:block}
			body .header .contents .nav ul li .childMenu{-webkit-transform:translateY(100%);transform:translateY(100%);left:0}
			body .header+*{padding-top:60px}
			body .loginWrap .loginBox{width:80%;margin:20px auto 45px;position:static;-webkit-transform:none;transform:none}
			body .loginWrap .loginBox .inner .submitBtn{width:100%}
			body .loginWrap .loginBox .inner .submitBtn input{font-size:14px}
			body .loginWrap .copyright{position:static}
			body .wrap .sidebar{display:none}
			body .wrap .mainContents{padding:0 0 60px}
			body .wrap .mainContents .oneColumn{
					padding-left:10px !important;
					padding-right:10px !important;
				}
			body .wrap #form{padding:30px}
			body .wrap #form .btnArea{display:block;text-align:center}
			body .wrap #form .btnArea>*{width:auto}
			body .wrap #form .btnArea>*>*{width:100%}
			body .wrap #form .btnArea button{margin:15px auto 0}
			body .wrap #form .item .input-field{display:block}
			body .wrap #form .item .input-field label{display:block;width:100%;margin-bottom:10px;min-width:0;max-width:none}
			body .wrap #form .item .input-field .toWrap+.toWrap{margin-left:0;margin-top:12px}
			body .wrap #form .item>.title{display:block;width:100%;min-width:0;max-width:none}
			body .wrap #form .item .unit+.pickerBox{margin-top:12px}
			body .wrap #form .pickerBox+span,body .wrap #form select+span,body .wrap #form input+span{display:block;margin:6px 0}
			body .wrap #form .unit{display:inline-block;margin:0}
			body .wrap .prdMod,body .wrap #form {margin:0px;padding:0px}
			.kPaginationRight{display:none}
			.pc{display:none}
			.kInfo { 
				font-size: 14px;
				font-weight: 800;
				padding: 0px 0px;
				background-color: #fff;
				margin-top: 10px;
				margin-left: 0px;
				margin-bottom: 0px
			}
			.kInfo div+div {margin-left: 10px;}	
			.kInfo .ym {min-width:120px}
			.kInfo select {font-weight:bold;font-size:15px}
			.overTime {font-weight:500;font-size:13px;margin-left:10px;background-color: #CFDCDE;padding:5px}
			.kTable {margin-top:10px;margin-right:5px;}	
			.kTable th:nth-child(n+1):nth-child(-n+2){width:30px;padding-left:0px;padding-right:0px}
			.kTable td:nth-child(n+1):nth-child(-n+2){width:30px;padding-left:0px;padding-right:0px}
			.kTable th:nth-child(n+5):nth-child(-n+6){display:none}
			.kTable th:nth-child(n+8):nth-child(-n+15){display:none}
			.kTable td:nth-child(n+5):nth-child(-n+6){display:none}
			.kTable td:nth-child(n+8):nth-child(-n+15){display:none}
			.kTable td:nth-child(n+16){overflow: hidden;text-overflow: ellipsis;max-width:15px!important;white-space: nowrap;}

			.kTableBottom{display:none}
			.kTable td { padding:0px 2px!important;height:40px;line-height:30px}
			.kTable td span.holiday {display:block;color:#fff;padding:0px!important;line-height:15px;background-color:#6BC240}
			.kTable td span.holiday.unapplied {background-color:#f5667e}
			.noteHead {max-width:100px}

			.modal{position:fixed;max-width:none;min-width:0;max-height:none}
			.modal .modal-content{max-height:70vh}.modal .btnArea{margin:40px auto}
			.modal .input-field{-ms-flex-wrap:wrap;flex-wrap:wrap}
			.modal .input-field>*{width:100%;min-width:0;max-width:none}
			.modal form .item{width:100%;margin-right:0}
			.modal form .item+.item{width:100%;margin-right:0}
			.modal form .item label{min-width:0 !important;max-width:none !important;width:100%}
			.kTable th:nth-child(n+3){width:80px;padding-left:0px;padding-right:0px}
			.kTable td:nth-child(n+3){width:80px;padding-left:2px;padding-right:2px}
			.kTable th:nth-child(n+4){width:80px;padding-left:0px;padding-right:0px}
			.kTable td:nth-child(n+4){width:80px;padding-left:2px;padding-right:2px}
			.kTable th:nth-child(n+7){width:80px;padding-left:0px;padding-right:0px}
			.kTable td:nth-child(n+7){width:80px;padding-left:2px;padding-right:2px}
		}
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
									@if(isset($search) && $search['type'] == 'reports')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.report_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">勤務報告書</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

					<div class="subpageTitle">勤務報告書
					</div>
						@if (session('status'))
							<div class="statusMessage">{{session('status')}}</div>
						@endif

						@php
							$urls = explode('?', request()->fullUrl());
							$query = count($urls)>1 ? "?".$urls[1] : "";
							if ('false' == strpos($query, 'ym=')) $query = "";
						@endphp

						<form class="form">
							<div class="kInfo">
								<div class="ym">
									<select class="browser-default mobileSelect" id="ym-select" name="ym">
										@foreach($yms as $index => $value)
										<option value="{{$index}}" @if($index==$date['year'].str_pad($date['month'], 2, 0, STR_PAD_LEFT)) selected @endif>{{$value}}</option>
										@endforeach
									</select>
								</div>
								<div class="pc">社員コード：{{$targetUser->employee_code}}</div>
								<div class="pc">{{$targetUser->name}}</div>
								<div class="dl pc"><a href="{{$urls[0].'/export'.$query}}" class="button"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a></div>
								<div class="dl mobile"><a href="{{$urls[0].'/export'.$query}}" class="button"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">DL</a></div>
								<div class="mobile overTime"><span style="white-space:nowrap">当月残業:</span>{{$aggregation['overHours'] ?? ''}}</div>
							</div>
						</form>

						<div class="kPagination" style="display:flex;justify-content: space-between;align-items: center;max-width:980px">
							<div class="kPaginationLeft">
								<div class="subscribed">
									<span class="itemName">基準時間</span><span class="itemValue">{{$baseTime->start_time}}～{{$baseTime->end_time}}</span><span class="itemName">所定労働時間</span><span class="itemValue">{{$subscribedTimes}}</span>
								</div>
							</div>
							<div class="kPaginationRight">

							<ul>
								<li><a href="{{$urls[0].$query}}" class="button">月報</a></li>
								<li><a href="{{$urls[0].'/1/edit'.$query}}" class="button">1-10</a></li>
								<li><a href="{{$urls[0].'/2/edit'.$query}}" class="button">11-20</a></li>
								<li><a href="{{$urls[0].'/3/edit'.$query}}" class="button">21-{{$date['endOfMonth']}}</a></li>
							</ul>
							</div>
						</div>
						<table class="kTable" style="margin-top:5px">

							<thead>
								<tr>
									<th>日</th>
									<th>曜日</th>
									<th>始業<br>時間</th>
									<th>終業<br>時間</th>
									<th>休憩<br>時間</th>
									<th>遅刻<br>早退</th>
									<th>労働<br>時間</th>
									<th>残業<br>時間</th>
									<th>深夜<br>残業</th>
									<th>有給<br>休暇</th>
									<th>振替<br>休暇</th>
									<th>特別<br>休暇</th>
									<th>慶弔<br>休暇</th>
									<th>欠勤</th>
									<th>作業合計</th>
									<th class="noteHead">備考</th>
									<th class="mobile">休暇申請</th>
									<th class="mobile"></th>
								</tr>
							</thead>
							<tbody>
								@php
									use Carbon\Carbon;
									$today = Carbon::now()->format('Ymd');
								@endphp
                	@for($i=1; $i<=$date['endOfMonth']; $i++) {{--  月末日までループ --}}
								@php
									$color = "";
									if ($date['dayOfWeek'][$i]=='土') $color = 'color:#3333FF';
									elseif (in_array($date['dayOfWeek'][$i], ['日','祝','休'])) $color = 'color:#FF0000';

									$currentDate = Carbon::create($date['year'],$date['month'],$i)->format('Ymd');
									$hasAttention = '';
								@endphp

                				@if(!empty($dailyReports[$i]))
								<tr style="{{!empty($color)?'background-color:#e5e5e5':''}}">
									<td style="{{$color}}">{{$i}} @if($dailyReports[$i]->custom)<br><span style="color:#FF0000;">※</span>@endif</td>
									<td style="{{$color}}">{{$date['dayOfWeek'][$i]}}</td>
									@php
										$class = '';
										if ($targetUser->attendance_registration) {
											if (isset($dailyReports[$i]->start_time) && !isset($attendances[$i]->start_time)) {
											// 日報ありかつ出退勤なし
												$class = 'attention'; $hasAttention = 'true';
											} else if (!isset($dailyReports[$i]->start_time) && isset($attendances[$i]->start_time)) {
											// 日報なしかつ出退勤あり
												$class = 'attention'; $hasAttention = 'true';
											} else if (isset($attendances[$i]->start_time)) {
												if ($dailyReports[$i]->start_time_min < $attendances[$i]->start_time_min) {
													$class = 'attention'; $hasAttention = 'true';
												}
											}
										}
										if ($currentDate<=$today 
											&&!isset($dailyReports[$i]->start_time)
											&&!isset($dailyReports[$i]->special_holiday_class)
											&&!isset($dailyReports[$i]->condolence_holiday_class)
											&&!isset($dailyReports[$i]->absence_holiday_class)) {
												if (in_array($dailyReports[$i]->paid_holiday_class,[2,3])&&!isset($dailyReports[$i]->toil_holiday_class)) {
													$class = 'attention'; $hasAttention = 'true';
												} else if (in_array($dailyReports[$i]->toil_holiday_class,[2,3])&&!isset($dailyReports[$i]->paid_holiday_class)) {
													$class = 'attention'; $hasAttention = 'true';
												} else if ($targetUser->report_entry==1&&in_array($date['dayOfWeek'][$i], ['月','火','水','木','金'])) {
													if (!$dailyReports[$i]->paid_holiday_class==1&&!$dailyReports[$i]->toil_holiday_class==1) {
														$class = 'attention'; $hasAttention = 'true';
												}
											}
										}
										
									@endphp
									<td class="{{$class}}">{{$dailyReports[$i]->start_time}}<br> {{isset($attendances[$i]->start_time) ? '['.$attendances[$i]->start_time.']' : ''}}</td>
									@php
										$class = '';
										if ($targetUser->attendance_registration) {
											if (isset($dailyReports[$i]->end_time) && !isset($attendances[$i]->end_time)) {
											// 日報ありかつ出退勤なし
												$class = 'attention'; $hasAttention = 'true';
											} else if (!isset($dailyReports[$i]->end_time) && isset($attendances[$i]->end_time)) {
											// 日報なしかつ出退勤あり
												$class = 'attention';$hasAttention = 'true';
											} else if (isset($attendances[$i]->end_time)) {
											// 出退勤あり
												// 退勤時間補正
												$attendanceEndTimeMin = isset($attendances[$i]->start_time) && $attendances[$i]->start_time_min > $attendances[$i]->end_time_min ? $attendances[$i]->end_time_min+24*60 : $attendances[$i]->end_time_min;
												if ($dailyReports[$i]->end_time_min > $attendanceEndTimeMin) {
													$class = 'attention'; $hasAttention = 'true';
												}
											}
										}
										if ($currentDate<=$today 
											&&!isset($dailyReports[$i]->end_time)
											&&!isset($dailyReports[$i]->special_holiday_class)
											&&!isset($dailyReports[$i]->condolence_holiday_class)
											&&!isset($dailyReports[$i]->absence_holiday_class)) {
												if (in_array($dailyReports[$i]->paid_holiday_class,[2,3])&&!isset($dailyReports[$i]->toil_holiday_class)) {
													$class = 'attention'; $hasAttention = 'true';
												} else if (in_array($dailyReports[$i]->toil_holiday_class,[2,3])&&!isset($dailyReports[$i]->paid_holiday_class)) {
													$class = 'attention'; $hasAttention = 'true';
												} else if ($targetUser->report_entry==1&&in_array($date['dayOfWeek'][$i], ['月','火','水','木','金'])) {
													if (!$dailyReports[$i]->paid_holiday_class==1&&!$dailyReports[$i]->toil_holiday_class==1) {
														$class = 'attention'; $hasAttention = 'true';
												}
											}
										}
									@endphp
									<td class="{{$class}}">{{$dailyReports[$i]->end_time}}<br> {{isset($attendances[$i]->end_time) ? '['.$attendances[$i]->end_time.']' : ''}}</td>

									@php
										$class = '';
										if ($dailyReports[$i]->working_time>'06:00'&&$dailyReports[$i]->break_time<'00:45') {
											$class = 'attention '; $hasAttention = 'true';
										}
									@endphp

									<td class="{{$class}}">
										{{$dailyReports[$i]->break_time}}
									</td>
									@php
										$class = '';
										if (isset($dailyReports[$i]->tardy_and_others_time) && !isset($webreq[$i]['tardy'])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->tardy_and_others_time) && isset($webreq[$i]['tardy'])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (isset($webreq[$i]['tardy'])) {
											$class .= 'icon_webreq';
										}
									@endphp
									<td class="{{$class}}">
										<span>{{$dailyReports[$i]->tardy_and_others_time}}</span>
										@if(isset($webreq[$i]['tardy']))
										@foreach($webreq[$i]['tardy'] as $type => $value)
										@if($type==1)<div><span>遅</span></div>
										@elseif($type==2)<div><span>早</span></div>
										@elseif($type==3)<div><span>外</span></div>
										@endif
										@endforeach
										@endif
									</td>
									<td>{{$dailyReports[$i]->working_time}}</td>
									<td>{{$dailyReports[$i]->over_time}}</td>
									<td>{{$dailyReports[$i]->late_night_over_time}}</td>
									@php
										$class = '';
										if (isset($dailyReports[$i]->paid_holiday_time) && empty($webreq[$i]['holiday'][1])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->paid_holiday_time) && !empty($webreq[$i]['holiday'][1])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (!empty($webreq[$i]['holiday'][1])) {
											$class .= 'icon_webreq';
										}
									@endphp
                					<td class="{{$class}}">
										<span>{{$dailyReports[$i]->paid_holiday_time}}</span>
										@if(!empty($webreq[$i]['holiday'][1]))
											@php $temp = $webreq[$i]['holiday'][1]['class']; @endphp
											@if($temp==1)<div><span>休</span></div>
											@elseif($temp==2)<div><span>前</span></div>
											@elseif($temp==3)<div><span>後</span></div>
											@endif
										@endif
                					</td>
									@php
										$class = '';
										if (isset($dailyReports[$i]->toil_holiday_time) && empty($webreq[$i]['holiday'][2])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->toil_holiday_time) && !empty($webreq[$i]['holiday'][2])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (!empty($webreq[$i]['holiday'][2])) {
											$class .= 'icon_webreq';
										}
									@endphp
                					<td class="{{$class}}">
										<span>{{$dailyReports[$i]->toil_holiday_time}}</span>
										@if(!empty($webreq[$i]['holiday'][2]))
											@php $temp = $webreq[$i]['holiday'][2]['class']; @endphp
											@if($temp==1)<div><span>休</span></div>
											@elseif($temp==2)<div><span>前</span></div>
											@elseif($temp==3)<div><span>後</span></div>
											@endif
										@endif
                					</td>
									@php
										$class = '';
										if (isset($dailyReports[$i]->special_holiday_time) && empty($webreq[$i]['holiday'][3])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->special_holiday_time) && !empty($webreq[$i]['holiday'][3])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (!empty($webreq[$i]['holiday'][3])) {
											$class .= 'icon_webreq';
										}
									@endphp
            						<td class="{{$class}}">
										<span>{{$dailyReports[$i]->special_holiday_time}}</span>
										@if(!empty($webreq[$i]['holiday'][3]))
											@php $temp = $webreq[$i]['holiday'][3]['class']; @endphp
											@if($temp==1)<div><span>休</span></div>@endif
										@endif
                					</td>
									@php
										$class = '';
										if (isset($dailyReports[$i]->condolence_holiday_time) && empty($webreq[$i]['holiday'][4])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->condolence_holiday_time) && !empty($webreq[$i]['holiday'][4])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (!empty($webreq[$i]['holiday'][4])) {
											$class .= 'icon_webreq';
										}
									@endphp
            						<td class="{{$class}}">
										<span>{{$dailyReports[$i]->condolence_holiday_time}}</span>
										@if(!empty($webreq[$i]['holiday'][4]))
											@php $temp = $webreq[$i]['holiday'][4]['class']; @endphp
											@if($temp==1)<div><span>休</span></div>@endif
										@endif
                					</td>
									@php
										$class = '';
										if (isset($dailyReports[$i]->absence_holiday_time) && empty($webreq[$i]['holiday'][9])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->absence_holiday_time) && !empty($webreq[$i]['holiday'][9])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (!empty($webreq[$i]['holiday'][9])) {
											$class .= 'icon_webreq';
										}
									@endphp
                					<td class="{{$class}}">
										<span>{{$dailyReports[$i]->absence_holiday_time}}</span>
										@if(!empty($webreq[$i]['holiday'][9]))
											@php $temp = $webreq[$i]['holiday'][9]['class']; @endphp
											@if($temp==1)<div><span>休</span></div>@endif
										@endif
                					</td>
									@php
										$class = $dailyReports[$i]->working_time == $dailyWorkingTimes[$i] ? '' : 'attention';
										if ($class != '') $hasAttention = 'true';
									@endphp
									<td class="{{$class}}">
										{{$dailyWorkingTimes[$i]}}
									</td>
									@php 
										if ($dailyReports[$i]->custom&&$dailyReports[$i]->note==''&&
										  !($baseTime->start_time==$dailyReports[$i]->base_start_time&&
											$baseTime->end_time==$dailyReports[$i]->base_end_time&&
											$baseTime->break_start_time1==$dailyReports[$i]->base_breake_start_time1&&
											$baseTime->break_end_time1==$dailyReports[$i]->base_breake_end_time1)) {
											$class = 'attention';$hasAttention = 'true';
										} else {
											$class = '';
										}
									@endphp
									@isset($dailyReports[$i]->remote)
									<td class="{{$class}} icon_webreq note"><div><span>在</span></div>{{$dailyReports[$i]->note}}</td>
									@else
									<td class="{{$class}} note">{{$dailyReports[$i]->note}}</td>
									@endisset
									@php
										$class = '';
										if (isset($dailyReports[$i]->paid_holiday_time) && empty($webreq[$i]['holiday'][1])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->paid_holiday_time) && !empty($webreq[$i]['holiday'][1])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (isset($dailyReports[$i]->toil_holiday_time) && empty($webreq[$i]['holiday'][2])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->toil_holiday_time) && !empty($webreq[$i]['holiday'][2])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (isset($dailyReports[$i]->special_holiday_time) && empty($webreq[$i]['holiday'][3])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->special_holiday_time) && !empty($webreq[$i]['holiday'][3])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (isset($dailyReports[$i]->condolence_holiday_time) && empty($webreq[$i]['holiday'][4])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->condolence_holiday_time) && !empty($webreq[$i]['holiday'][4])) {
											$class = 'attention '; $hasAttention = 'true';
										}
										if (isset($dailyReports[$i]->absence_holiday_time) && empty($webreq[$i]['holiday'][9])) {
											$class = 'attention '; $hasAttention = 'true';
										} else if (!isset($dailyReports[$i]->absence_holiday_time) && !empty($webreq[$i]['holiday'][9])) {
											$class = 'attention '; $hasAttention = 'true';
										}
									@endphp
                					<td class="mobile {{$class}}" style="font-size:80%;padding:0px" nowrap>
										{{$dailyReports[$i]->paid_holiday_time}}
										@if(!empty($webreq[$i]['holiday'][1]))
											@php $temp = $webreq[$i]['holiday'][1]['class']; @endphp
											@if($temp==1)<span class="holiday">有給(全)</span> 
											@elseif($temp==2)<span class="holiday">有給(半)</span>
											@elseif($temp==3)<span class="holiday">有給(後)</span>
											@endif
										@endif
										@isset($dailyReports[$i]->paid_holiday_time)
											@if(empty($webreq[$i]['holiday'][1]))
											<span class="holiday unapplied">未申請</span>
											@endif
										@endisset
										{{$dailyReports[$i]->toil_holiday_time}}
										@if(!empty($webreq[$i]['holiday'][2]))
											@php $temp = $webreq[$i]['holiday'][2]['class']; @endphp
											@if($temp==1)<span class="holiday">振替(全)</span> 
											@elseif($temp==2)<span class="holiday">振替(半)</span>
											@elseif($temp==3)<span class="holiday">振替(後)</span>
											@endif
										@endif
										@isset($dailyReports[$i]->toil_holiday_time)
											@if(empty($webreq[$i]['holiday'][2]))
											<span class="holiday unapplied">未申請</span>
											@endif
										@endisset
										{{$dailyReports[$i]->special_holiday_time}}
										@if(!empty($webreq[$i]['holiday'][3]))
											@php $temp = $webreq[$i]['holiday'][3]['class']; @endphp
											@if($temp==1)<span class="holiday">特別休暇</span>@endif
										@endif
										@isset($dailyReports[$i]->special_holiday_time)
											@if(empty($webreq[$i]['holiday'][3]))
											<span class="holiday unapplied">未申請</span>
											@endif
										@endisset
										{{$dailyReports[$i]->condolence_holiday_time}}
										@if(!empty($webreq[$i]['holiday'][4]))
											@php $temp = $webreq[$i]['holiday'][4]['class']; @endphp
											@if($temp==1)<span class="holiday">慶弔休暇</span>@endif
										@endif
										@isset($dailyReports[$i]->condolence_holiday_time)
											@if(empty($webreq[$i]['holiday'][4]))
											<span class="holiday unapplied">未申請</span>
											@endif
										@endisset
										{{$dailyReports[$i]->absence_holiday_time}}
										@if(!empty($webreq[$i]['holiday'][9]))
											@php $temp = $webreq[$i]['holiday'][9]['class']; @endphp
											@if($temp==1)<span class="holiday">欠勤</span>@endif
										@endif
										@isset($dailyReports[$i]->absence_holiday_time)
											@if(empty($webreq[$i]['holiday'][9]))
											<span class="holiday unapplied">未申請</span>
											@endif
										@endisset
									</td>
                					<td class="mobile" nowrap>
									@php
										if (strpos($query,'?ym=')=='false') {
											$connector = '&' ;
										} else {
											$connector = '?' ;
										}
									@endphp
									<a href="" data-target_day="{{$i}}" class="button entry @if($hasAttention=='true') hasAttention @endif" id="report_id{{$i}}">入力</a>
                					</td>

								</tr>
								@else
								<tr style="{{!empty($color)?'background-color:#e5e5e5':''}}">
									<td style="{{$color}}">{{$i}}</td>
									<td style="{{$color}}">{{$date['dayOfWeek'][$i]}}</td>
									@php
										$currentDate = $date['year'].str_pad($date['month'], 2, 0, STR_PAD_LEFT).str_pad($i, 2, 0, STR_PAD_LEFT);
										$today = date('Ymd');
										$not_entered = false;
										if ($currentDate<=$today
											&& empty($color)
											&& isset($aggregation['workedDays'])
											&& isset($aggregation['paidHolidayDays'])
											&& isset($aggregation['toilDays'])
											&& isset($aggregation['specialHolidayDays'])
											&& isset($aggregation['condolenceHolidayDays'])
											&& isset($aggregation['absenceDays'])
											&& ($aggregation['workedDays'] >0
												|| $aggregation['paidHolidayDays']>0
												|| $aggregation['toilDays']>0
												|| $aggregation['specialHolidayDays']>0
												|| $aggregation['condolenceHolidayDays']>0
												|| $aggregation['absenceDays']>0)
											&& !isset($attendances[$i]->start_time)
											&& !isset($attendances[$i]->end_time)
											&& !isset($webreq[$i]['tardy'])
											&& empty($webreq[$i]['holiday'][1])
											&& empty($webreq[$i]['holiday'][2])
											&& empty($webreq[$i]['holiday'][3])
											&& empty($webreq[$i]['holiday'][4])
											&& empty($webreq[$i]['holiday'][9])
										) {
											$not_entered = true;
										}
										$class = isset($attendances[$i]->start_time) || $not_entered==true ? 'attention' : '';
										if ($class!='')  $hasAttention = 'true';
									@endphp
									<td class="{{$class}}">{{isset($attendances[$i]->start_time) ? '['.$attendances[$i]->start_time.']' : ''}}</td>
									@php
										$class = isset($attendances[$i]->end_time) || $not_entered==true ? 'attention' : '';
										if ($class!='')  $hasAttention = 'true';
									@endphp
									<td class="{{$class}}">{{isset($attendances[$i]->end_time) ? '['.$attendances[$i]->end_time.']' : ''}}</td>
									<td></td>
									@php
										$class = '';
										if (isset($webreq[$i]['tardy'])) {
											$class = 'attention icon_webreq';$hasAttention = 'true';
										}
									@endphp
									<td class="{{$class}}">
										@if(isset($webreq[$i]['tardy']))
										@foreach($webreq[$i]['tardy'] as $type => $value)
											@if($type==1)<div><span>遅</span></div>
											@elseif($type==2)<div><span>早</span></div>
											@elseif($type==3)<div><span>外</span></div>
											@endif
										@endforeach
										@endif
									</td>
									<td></td>
									<td></td>
									<td></td>
									@php
										$class = '';
										if (!empty($webreq[$i]['holiday'][1])) {
											$class = 'attention icon_webreq'; $hasAttention = 'true';
										}
									@endphp
									<td class="{{$class}}">
                    					@if(!empty($webreq[$i]['holiday'][1]))
											@if($webreq[$i]['holiday'][1]['class']==1)<div><span>休</span></div>
											@elseif($webreq[$i]['holiday'][1]['class']==2)<div><span>前</span></div>
											@elseif($webreq[$i]['holiday'][1]['class']==3)<div><span>後</span></div>
											@endif
										@endif
									</td>
									@php
										$class = '';
										if (!empty($webreq[$i]['holiday'][2])) {
											$class = 'attention icon_webreq'; $hasAttention = 'true';
										}
									@endphp
									<td class="{{$class}}">
										@if(!empty($webreq[$i]['holiday'][2]))
											@if($webreq[$i]['holiday'][2]['class']==1)<div><span>休</span></div>
											@elseif($webreq[$i]['holiday'][2]['class']==2)<div><span>前</span></div>
											@elseif($webreq[$i]['holiday'][2]['class']==3)<div><span>後</span></div>
											@endif
										@endif
									</td>
									@php
										$class = '';
										if (!empty($webreq[$i]['holiday'][3])) {
											$class = 'attention icon_webreq'; $hasAttention = 'true';
										}
									@endphp
									<td class="{{$class}}">
										@if(!empty($webreq[$i]['holiday'][3]))
											@if($webreq[$i]['holiday'][3]['class']==1)<div><span>休</span></div>@endif
										@endif
									</td>
									@php
										$class = '';
										if (!empty($webreq[$i]['holiday'][4])) {
											$class = 'attention icon_webreq'; $hasAttention = 'true';
										}
									@endphp
									<td class="{{$class}}">
										@if(!empty($webreq[$i]['holiday'][4]))
											@if($webreq[$i]['holiday'][4]['class']==1)<div><span>休</span></div>@endif
										@endif
									</td>
									@php
										$class = '';
										if (!empty($webreq[$i]['holiday'][9])) {
											$class = 'attention icon_webreq'; $hasAttention = 'true';
										}
									@endphp
									<td class="{{$class}}">
										@if(!empty($webreq[$i]['holiday'][9]))
											@if($webreq[$i]['holiday'][9]['class']==1)<div><span>休</span></div>@endif
										@endif
									</td>
									@php
										$class = isset($dailyWorkingTimes[$i]) ? 'attention' : '';
										if ($class!= '') $hasAttention = '';
									@endphp
									<td class="{{$class}}">
										{{$dailyWorkingTimes[$i]}}
									</td>
									<td></td>
                					<td class="mobile {{$class}}" style="font-size:80%;padding:0px">
										@if(!empty($webreq[$i]['holiday'][1]))
											@if($webreq[$i]['holiday'][1]['class']==1)<span class="holiday">有給(全)</span>
											@elseif($webreq[$i]['holiday'][1]['class']==2)<span class="holiday">有給(前)</span>
											@elseif($webreq[$i]['holiday'][1]['class']==3)<span class="holiday">有給(後)</span>
											@endif
										@endif
										@if(!empty($webreq[$i]['holiday'][2]))
											@if($webreq[$i]['holiday'][2]['class']==1)<span class="holiday">振替(全)</span>
											@elseif($webreq[$i]['holiday'][2]['class']==2)<span class="holiday">振替(前)</span>
											@elseif($webreq[$i]['holiday'][2]['class']==3)<span class="holiday">振替(後)</span>
											@endif
										@endif
										@if(!empty($webreq[$i]['holiday'][3]))
											@if($webreq[$i]['holiday'][3]['class']==1)<span class="holiday">特別休暇</span>@endif
										@endif
										@if(!empty($webreq[$i]['holiday'][4]))
											@if($webreq[$i]['holiday'][4]['class']==1)<span class="holiday">慶弔休暇</span>@endif
										@endif
										@if(!empty($webreq[$i]['holiday'][9]))
											@if($webreq[$i]['holiday'][9]['class']==1)<span class="holiday">欠勤</span>@endif
										@endif
									</td>
                					<td class="mobile {{$class}}">
									<a href="" data-target_day="{{$i}}" class="button entry" id="report_id{{$i}}" style="padding-left:1px;padding-right:1px" @if($hasAttention=='true') style="background-color:#F5667E" @endif>入力</a>
                					</td>
                					</tr>
								@endif
								@endfor
								<tr>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th></th>
									<th>{{$aggregation['tardyAndOtherHours'] ?? ''}}</th>
									<th>{{$aggregation['workedHours'] ?? ''}}</th>
									<th>{{$aggregation['overHoursFromDay'] ?? ''}}</th>
									<th>{{$aggregation['lateNightOverHours'] ?? ''}}</th>
									<th>{{$aggregation['paidHolidayHours'] ?? ''}}</th>
									<th>{{$aggregation['toilHours'] ?? ''}}</th>
									<th>{{$aggregation['specialHolidayHours'] ?? ''}}</th>
									<th>{{$aggregation['condolenceHolidayHours'] ?? ''}}</th>
									<th>{{$aggregation['absenceHours'] ?? ''}}</th>
									<th>{{$aggregation['workingTimes'] ?? ''}}</th>
									<th></th>
									<th class="mobile"></th>
									<th class="mobile"></th>
								</tr>

							</tbody>

						</table>

						<div class="kTableBottom">
							<div class="kTableBottomLeft">
								<table class="kTable">
									<thead>
										<tr>
											<th>日付</th>
											<th>種別</th>
											<th>取得時刻</th>
											<th>事由</th>
										</tr>
									</thead>
									<tbody>
                    				@for($i=1; $i<=$date['endOfMonth']; $i++)
										@foreach($webreq[$i] as $reqType => $req)
										@if($reqType=='tardy')
										@foreach($req as $type => $value)
										<tr>
											<td>{{$date['year']}}/{{$date['month']}}/{{$i}}</td>
											<td>{{config('common.tardy_type')[$type]}}</td>
											<td>{{$value['start_time']}}~{{$value['end_time']}}</td>
											<td>{{$value['note']}}</td>
										</tr>
										@endforeach
										@elseif($reqType=='holiday')
										@foreach($req as $type => $value)
										<tr>
											<td>{{$date['year']}}/{{$date['month']}}/{{$i}}</td>
											<td>{{config('common.holiday_type')[$type]['name']}}</td>
											<td>{{config('common.holiday_class')[$value['class']]}}</td>
											<td>
												@if($type==2&&isset($value['substitute_holiday_work']))
												@php
													$base = $value['substitute_holiday_work'];
													$edit = substr($base,5,2).'/'.substr($base,8,2);
												@endphp
												振替日:{{$edit}} 
												@endif
												
												{{$value['note']}}</td>
										</tr>
										@endforeach
										@endif
										@endforeach
                    					@endfor
									</tbody>
								</table>
							</div>

							<div class="kTableBottomRight">
								@role('system')
									@php
									$isKeiei = true;
									@endphp
								@endrole
								
								<div @if (!$isKeiei) style="display:none" @endif>
									<table class="kTable">
										<tr>
											<th>出勤日数</th>
											<td>{{$aggregation['workedDays'] ?? ''}}日</td>
											<th>有給休暇</th>
											<td>{{$aggregation['paidHolidayHours'] ?? ''}}</td>
											<td>{{$aggregation['paidHolidayDays'] ?? ''}}日</td>
										</tr>
										<tr>
											<th>労働時間</th>
											<td>{{$aggregation['workedHours'] ?? ''}}</td>
											<th>振替休暇</th>
											<td>{{$aggregation['toilHours'] ?? ''}}</td>
											<td>{{$aggregation['toilDays'] ?? ''}}日</td>
										</tr>
										<tr>
											<th>残業時間</th>
											<td>{{$aggregation['overHours'] ?? ''}}</td>
											<th>特別休暇</th>
											<td>{{$aggregation['specialHolidayHours'] ?? ''}}</td>
											<td>{{$aggregation['specialHolidayDays'] ?? ''}}日</td>
										</tr>
										<tr>
											<th>深夜残業</th>
											<td>{{$aggregation['lateNightOverHours'] ?? ''}}</td>
											<th>慶弔休暇</th>
											<td>{{$aggregation['condolenceHolidayHours'] ?? ''}}</td>
											<td>{{$aggregation['condolenceHolidayDays'] ?? ''}}日</td>
										</tr>
										<tr>
											<th>土日出勤</th>
											<td>{{$aggregation['holidayWorkingHours'] ?? ''}}</td>
											<th>欠勤</th>
											<td>{{$aggregation['absenceHours'] ?? ''}}</td>
											<td>{{$aggregation['absenceDays'] ?? ''}}日</td>
										</tr>
									</table>
								</div>
								<form action="" class="approval">
									<table>
										<thead>
										<tr style="white-space:nowrap">
												<th>承認</th>
												<th>経営企画部</th>
												<th>経営企画部</th>
												<th>部長</th>
												<th>管理</th>
												<th>上司</th>
											</tr>
										</thead>
										<tbody>
											<tr style="white-space:nowrap">
												<td>
													@if(isset($monthlyReport->approval1_date))
													{{$monthlyReport->approval1_date}}<br>{{$monthlyReport->approval1User->name}}
													@elseif($approvalRank == 1)
													<a href="javascript:void(0);" class="waves-effect waves-light button approval-btn" data-report_id="{{$monthlyReport->id}}" data-approval_rank="1">承認</a>
													@endif
												</td>
												<td>
													@if(isset($monthlyReport->approval2_date))
													{{$monthlyReport->approval2_date}}<br>{{$monthlyReport->approval2User->name}}
													@elseif($approvalRank == 2)
													<a href="javascript:void(0);" class="waves-effect waves-light button approval-btn" data-report_id="{{$monthlyReport->id}}" data-approval_rank="2">承認</a>
													@endif
												</td>
												<td>
													@if(isset($monthlyReport->approval3_date))
													{{$monthlyReport->approval3_date}}<br>{{$monthlyReport->approval3User->name}}
													@elseif($approvalRank==3)
													<a href="javascript:void(0);" class="waves-effect waves-light button approval-btn" data-report_id="{{$monthlyReport->id}}" data-approval_rank="3">承認</a>
													@endif
												</td>
												<td>
													@if(isset($monthlyReport->approval4_date))
													{{$monthlyReport->approval4_date}}<br>{{$monthlyReport->approval4User->name}}
													@elseif($approvalRank == 4)
													<a href="javascript:void(0);" class="waves-effect waves-light button approval-btn" data-report_id="{{$monthlyReport->id}}" data-approval_rank="4">承認</a>
													@endif
												</td>
												<td>
													@isset($monthlyReport)
														@php
															$targetYm = Carbon::create($monthlyReport->year,$monthlyReport->month,1)->format('Ym');
														@endphp
														@if(isset($monthlyReport->approval6_date))
														{{$monthlyReport->approval6_date}}<br>{{$monthlyReport->approval6User->name}}
														@elseif($approvalRank == 6&&$targetUser->dept_id==$user->dept_id)
															@if ($targetYm>'202210')
														<a href="javascript:void(0);" class="waves-effect waves-light button approval-btn" data-report_id="{{$monthlyReport->id}}" data-approval_rank="6">承認</a>
															@endif
														@endif
													@endisset
												</td>
												<td>
													@if(isset($monthlyReport->approval5_date))
													{{$monthlyReport->approval5_date}}<br>{{$monthlyReport->approval5User->name}}
													@elseif($approvalRank == 5)
													<a href="javascript:void(0);" class="waves-effect waves-light button approval-btn" data-report_id="{{$monthlyReport->id}}" data-approval_rank="5">承認</a>
													@endif
												</td>
											</tr>
										</tbody>
									</table>
								</form>
							</div>
						</div>


					</div>
					<!--prdMod end-->


				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

					<!--modal(受注先検索) start-->
					<div id="modal" class="modal shkModal">
							<div class="modal-content">
									<div class="title">出退勤修正</div>
									<form action="">

										<!--itemWrap start-->
										<div class="itemWrap">

											<!--item start-->
											<div class="item itemFlex">

												<div class="title">日付</div>

												<div class="pickerBox">
													<input type="text" class="datepicker">
												</div>
											</div>
											<!--item end-->


											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>出勤時刻</label>
													<input type="text" class="" name="">
													<span class="unit">:</span>
													<input type="text" class="" name="">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>外出時刻</label>
													<input type="text" class="" name="">
													<span class="unit">:</span>
													<input type="text" class="" name="">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>入室時刻</label>
													<input type="text" class="" name="">
													<span class="unit">:</span>
													<input type="text" class="" name="">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>退勤時刻</label>
													<input type="text" class="" name="">
													<span class="unit">:</span>
													<input type="text" class="" name="">
												</div>
											</div>
											<!--item end-->


										</div>
										<!--itemWrap end-->

									<!--btnArea start-->
									<div class="btnArea">
										<a href="javascript:void(0);" class="waves-effect waves-light link">登録</a>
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
			$('.approval-btn').on('click', function(){
				if(!confirm('勤務報告書を承認します。よろしいですか？')) return false;
				let url="{{url('/api/report/approval')}}";
		    $.ajax(url, {
					type:'post',
					dataType:'json',
					data: {
						report_id:  $(this).data('report_id'),
						approval_rank: $(this).data('approval_rank'),
					}})
		    .done(function(data) {
					if (data.header.status == 'success') {
						$('.approval-btn').each(function() {
							if ($(this).data('approval_rank') == data.response.approval.rank) {
								$(this).parents('td').empty().append(data.response.approval.date+'<br>{{$user->name}}');
							}
						});
					}
		    })
			});

			$('#ym-select').on('change', function() {
				let ym = $(this).val();
				window.location.href = "{{$urls[0].'?ym='}}" + ym;

			});
			$('.entry').on('click', function() {
				let day = $(this).data('target_day');
				let ym = $('#ym-select').val();
				let url = "{{$urls[0].'/mobile/edit?ym='}}" + ym + "&day=" + day;
				$(this).attr("href", url);
			});

		</script>
		<!--scripts end-->

	</body>
</html>

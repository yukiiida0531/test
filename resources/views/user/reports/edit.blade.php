<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>勤務報告書 | 勤務報告書一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?20220601')}}" rel="stylesheet">
		<style>
			.note_text { padding:2px!important;text-align:left!important;max-width:80px;height:auto;word-wrap:break-word;line-height:1em!important}
			.note_cell { padding:2px!important;}
			.note.button {white-space:nowrap;}
			.noteModal {min-height:4em;width:40em;font-size:16px}
			.kTable  .stickyRow1 {
				/* 縦スクロール時に固定する */
				position: -webkit-sticky;
				position: sticky;
				top: 2px;
				/* tbody内のセルより手前に表示する */
				z-index: 1;
				background-color: #E4E4E4;
			}
			.kTable .stickyRow2 {
				/* 縦スクロール時に固定する */
				position: -webkit-sticky;
				position: sticky;
				top: 32px;
				/* tbody内のセルより手前に表示する */
				z-index: 1;
				background-color: #E4E4E4;
			}
			.lastProgress {font-size:11px;color:#8894a2;padding-right:5px;float:right}
			.lastProgress .rate {font-size:14px;margin-left:5px}
			.itemName {font-size:13px;background-color:#cfdcde;padding:5px 3px;height:8px}
			.itemValue {font-size:13px;padding:2px 10px;}
			.itemValue:nth-of-type(3) {width:10px;}


@media only screen and (min-width:641px) {
		.mobile{display:none !important}
		.kinfo {white-space: nowrap}
		.headKinfo {display: flex}		
		.taskSize {font-size:15px}
		.todayButton {
			height:60px;
			margin-top:16px;
			font-weight: bold;
			font-size: 140%;
			background-color: #8894a2;
			border-radius:3px;
			margin-left:10px;
			width:180px;
			display: grid;
  			place-items: center;
		}
		.todayDisplay {
			height:60px;
			margin-top:16px;
			font-weight: bold;
			font-size: 140%;
			color: #8894a2;
			border-radius:5px;
			margin-left:10px;
			width:180px;
			display: grid;
  			place-items: center;
			margin-right:0px;
		}
		.dButton {
			display: block;
			padding: 2px 1px;
			background-color: #8894a2;
			border-radius: 3px;
			text-align: center;
			font-size: 13px;
			border: none;
		}
		.todayButton:hover,.dButton:hover {
  			opacity: 0.6;
		}
		.singleRow{ width:720px;}
		.firstRow{ width:130px;}
		.thirdRow{ width:130px;}
		.taskName{ font-size:14px;}
		.btnAreaFixed {
			position: fixed;
			bottom: 5px;
			margin-top:50px;
			text-align: center;
			margin-left:20%;
			opacity: 0;
			visibility: hidden;
			z-index: 99;
		}
		.active{
			opacity: 1;
			visibility: visible;
		}
		.kPaginationLeft {}
		.subscribed {border: 1px solid #c8c8c8;max-width:300px;margin-top:2px}
		.mobile {display:none}
		.noteHead {max-width:200px}
	}
	

	@media only screen and (max-width: 640px){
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
			padding-left:20px !important;
			padding-right:20px !important;
		}
		body .wrap #form{padding:30px}
		body .wrap #form .btnArea{display:block;text-align:center!important}
		body .wrap #form .btnArea a {margin:0 auto;margin-bottom:10px}
		body .wrap #form .contents{display:block}
		body .wrap #form .contents .item{margin:0}
		body .wrap #form .contents .item.itemFlex{display:block}
		body .wrap #form .contents .item.itemFlex .pickerBox{display:block}
		body .wrap #form .contents .item.itemFlex .pickerBox .datepicker{top:50%;-webkit-transform:translateY(-50%);transform:translateY(-50%)}
		body .wrap #form .contents .item.itemFlex .input-field{display:block}
		body .wrap #form .item .input-field{display:block}
		body .wrap #form .item .input-field label{display:block;width:100%;margin-bottom:10px;min-width:0;max-width:none}
		body .wrap #form .item .input-field .toWrap+.toWrap{margin-left:0;margin-top:12px}
		body .wrap #form .item>.title{display:block;width:100%;min-width:0;max-width:none}
		body .wrap #form .item .unit+.pickerBox{margin-top:12px}
		body .wrap #form .pickerBox+span,body .wrap #form select+span,body .wrap #form input+span{display:block;margin:6px 0}
		body .wrap #form .unit{display:inline-block;margin:0}
		.kInfo {
			font-size: 15px;
			font-weight: 800;
			padding: 0px 0px;
			background-color: #fff;
			margin-top: 10px;
			margin-left: 0px;
			margin-bottom: 0px;
			display: flex;
  			justify-content: space-between;			}
			.kInfo div+div {margin-left: 10px;}		
		.kPaginationRight{display:none}
		.subscribed {border: 1px solid #c8c8c8;width:100%;margin-top:2px}
		.button.regular img{width:20px!important;height:20px!important}
		.pc{display:none}
		.mobile{display:block}
		.mobileH,.mobileM,.mobileProgress,.modalH,.modalM{ width:65px!important;font-size:16px!important;height:30px!important;margin-top:3px!important;margin-bottom:3px!important}
		.selectHoliday { min-width:95px!important;font-size:14px!important;height:30px!important;margin-top:3px!important;margin-bottom:3px!important}
		.mobile.baseTimeWrap,.mobile.noteWrap {display:block;width:100%;margin-bottom:10px}
		.mobile.lastProgress {font-size:10px;color:#039be5;text-align:right}
		.mobile.lastProgress .rate {font-size:14px;margin-left:5px}
		.taskSize {font-size:13px}


		body .wrap .prdMod,body .wrap #form {margin:0px;padding:0px}
		.modal{position:fixed;max-width:80%;min-width:0;max-height:none}
		.modal .modal-content{max-height:80vh;}
		.modal .btnArea{margin:40px auto}
		.modal form .item{width:100%;margin-right:0}
		.modal form .item+.item{width:100%;margin-right:0}
		.modal form .item label{min-width:0 !important;max-width:none !important;width:100%}
		.modal .mobile select, .modal .mobile .modalH,.modal .mobile .modalM {vertical-align:middle !important;padding-top:3px;width:55px!important}
		.break dd {margin-inline-start:20px}
		.btnArea a {max-width:115px}
		.singleRow, .firstRow{}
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
					@php
						$mode = count($date['days']);
					@endphp
					<div class="prdMod prdMod--add @if($mode==1) singleRow @endif">

						<div class="subpageTitle">勤務報告書</div>

						<form class="form">
							<div class="headKinfo">
							<div class="kInfo">
									@php 
										$ymQuery = '?ym='.$date['year'].str_pad($date['month'], 2, 0, STR_PAD_LEFT);
										$ymd = $date['year'].'年'.str_pad($date['month'], 2, 0, STR_PAD_LEFT).'月';
									@endphp
									<div class="pc">
										<select class="browser-default" id="ym-select" name="ym">
											@foreach($yms as $index => $value)
											<option value="{{$index}}" @if($index==$date['year'].str_pad($date['month'], 2, 0, STR_PAD_LEFT)) selected @endif>{{$value}}</option>
											@endforeach
										</select>
									</div>
									<div class="mobile">{{$ymd}}</div>
									<!-- <div class="mobile" style="display:flex;margin-right:0;margin-left:auto"><a href="javascript:void(0);" class="button regular"><img src="{{asset('img/icon_gtw_stroke.svg')}}" style="width:16px;height:16px" alt="">定時勤務</a></div> -->
									<div class="pc" style="white-space: nowrap">社員コード：{{$targetUser->employee_code}}</div>
									<div class="pc" style="white-space: nowrap">{{$targetUser->name}}</div>
									<div class="pc"></div>
							</div>
							@if($isMine)
								@if($mode>1)
								<div class="pc todayButton">
								<a href="" data-target_day="{{date('d')}}" class="today"><span style="color:#ffffff">本日分入力</span></a>
								</div>
								@else
								<div class="pc todayDisplay">
								@php
									$currentDate = $date['year'].'-'.$date['month'].'-'.$date['days'][0];
									$displayDate = \Carbon\Carbon::parse($currentDate)->isoFormat('M月D日(ddd)'); 
								@endphp
								<span>{{$displayDate}}</span>
								</div>
								@endif
							@endif
							</div>
						</form>

						@if ($errors->any())
						<div class="errorBox reports">
							<ul>
								@foreach ($errors->keys() as $key)
								@php
									$itemName = '';
									$count = substr_count($key, '.');
									if($count == 2){
										list($prefix, $day, $extra) = explode('.', $key);
										$itemName = $day.'日: ';
									} else if ($count == 1) {
										list($prefix, $day) = explode('.', $key);
										$itemName = $day.'日: ';
									}
								@endphp
								<li>
									<div class="inner">{{$itemName}}{{$errors->first($key)}}</div>
								</li>
								@endforeach
							</ul>
						</div>
						@endif

						@php
							$urls = explode('?', request()->fullUrl());
							$query = count($urls)>1 ? "?".$urls[1] : "";
							$url = $isMine ? url('/user/reports') : url('mng/reports/'.$targetUser->employee_code);
						@endphp
						<div class="kPagination" style="display:flex;justify-content: space-between;align-items: center;max-width:980px">
							<div class="kPaginationLeft">
								<div class="subscribed">
									<span class="itemName">基準時間</span><span class="itemValue">{{$baseTime->start_time}}～{{$baseTime->end_time}}</span><span class="itemName">所定労働時間</span><span class="itemValue">{{$subscribedTimes}}</span>
								</div>
							</div>
							<div class="kPaginationRight">
							<ul>
								@isset($isModify)
								<li><a href="{{$url.'/'.$isModify.$ymQuery}}" class="button">月報</a></li>
								<li><a href="{{$url.'/'.$isModify.'/1/edit'.$ymQuery}}" class="button">1-10</a></li>
								<li><a href="{{$url.'/'.$isModify.'/2/edit'.$ymQuery}}" class="button">11-20</a></li>
								<li><a href="{{$url.'/'.$isModify.'/3/edit'.$ymQuery}}" class="button">21-{{$date['endOfMonth']}}</a></li>
								@else
								<li><a href="{{$url.$ymQuery}}" class="button">月報</a></li>
								<li><a href="{{$url.'/1/edit'.$ymQuery}}" class="button">1-10</a></li>
								<li><a href="{{$url.'/2/edit'.$ymQuery}}" class="button">11-20</a></li>
								<li><a href="{{$url.'/3/edit'.$ymQuery}}" class="button">21-{{$date['endOfMonth']}}</a></li>
								@endisset
							</ul>
							</div>
						</div>

						<form method="post" action="{{url()->current()}}" id="form" name="my_form">
              @csrf

              <input type="hidden" name="year" value="{{$date['year']}}">
              <input type="hidden" name="month" value="{{$date['month']}}">
							<table class="kTable input">
								<thead>
									<tr>
										<th rowspan="2" colspan="2"></th>
										@php
											function getTime($report, $key, $default, $custom) {
												$time = '';
												if ($custom) {
													// 基準時間変更あり
													if (isset($report[$key]) && strpos($report[$key], ':')!==false) {
														// 指定データが存在する かつ ’:’を含んでいる場合
														$time = $report[$key];
													}
												} else {
													// 基準時間変更なし
													if (strpos($default, ':')!==false){
														// デフォルト値が’:’を含んでいる場合
														$time = $default;
													}
												}
												if (empty($time)) return ['', ''];
												$baseTime = explode(':', $time);
												return $baseTime;
											}
										@endphp
                    @foreach($date['days'] as $day)
										@php
											$color = "";
											if ($date['dayOfWeek'][$day]=='土') $color = 'background-color:#9CCBEA';
											elseif (in_array($date['dayOfWeek'][$day], ['日','祝','休'])) $color = 'background-color:#F2B5BC';
										@endphp
                    <th class="thirdRow" style="{{$color}}">
											<input type="hidden" name="day[{{$day}}]" value="{{$day}}" data-start_time="{{$baseTimes[$day]->start_time}}" data-end_time="{{$baseTimes[$day]->end_time}}" data-am_end_time="{{$baseTimes[$day]->am_end_time}}"
											data-pm_start_time="{{$baseTimes[$day]->pm_start_time}}" data-break_start_time1="{{$baseTimes[$day]->break_start_time1}}" data-break_end_time1="{{$baseTimes[$day]->break_end_time1}}" data-break_start_time2="{{$baseTimes[$day]->break_start_time2}}"
											data-break_end_time2="{{$baseTimes[$day]->break_end_time2}}" data-break_start_time3="{{$baseTimes[$day]->break_start_time3}}" data-break_end_time3="{{$baseTimes[$day]->break_end_time3}}" data-break_start_time4="{{$baseTimes[$day]->break_start_time4}}"
											data-break_end_time4="{{$baseTimes[$day]->break_end_time4}}" data-break_start_time5="{{$baseTimes[$day]->break_start_time5}}" data-break_end_time5="{{$baseTimes[$day]->break_end_time5}}" data-break_start_time6="{{$baseTimes[$day]->break_start_time6}}"
											data-break_end_time6="{{$baseTimes[$day]->break_end_time6}}" data-date="{{$date['year'].'年'.$date['month'].'月'.$day.'日'}}" data-target_day={{$day}}>
											@php
												$custom = isset($reports[$day]['custom']) && $reports[$day]['custom'];
												$custom = old('custom') != null ?  old('custom')[$day] : $custom;

												$baseStartTimeH = $baseStartTimeM = $baseEndTimeH = $baseEndTimeM = $basePmStartTimeH = $basePmStartTimeM = $baseAmEndTimeH = $baseAmEndTimeM = "";
												$baseBreakStartTime1H = $baseBreakStartTime1M = $baseBreakEndTime1H = $baseBreakEndTime1M = "";
												$baseBreakStartTime2H = $baseBreakStartTime2M = $baseBreakEndTime2H = $baseBreakEndTime2M = "";
												$baseBreakStartTime3H = $baseBreakStartTime3M = $baseBreakEndTime3H = $baseBreakEndTime3M = "";
												$baseBreakStartTime4H = $baseBreakStartTime4M = $baseBreakEndTime4H = $baseBreakEndTime4M = "";
												$baseBreakStartTime5H = $baseBreakStartTime5M = $baseBreakEndTime5H = $baseBreakEndTime5M = "";
												$baseBreakStartTime6H = $baseBreakStartTime6M = $baseBreakEndTime6H = $baseBreakEndTime6M = "";

												$report = $reports[$day] ?? null;
												list($baseStartTimeH, $baseStartTimeM) = getTime($report, 'base_start_time', $baseTimes[$day]->start_time, $custom);
												list($baseEndTimeH, $baseEndTimeM) = getTime($report, 'base_end_time', $baseTimes[$day]->end_time, $custom);
												list($basePmStartTimeH, $basePmStartTimeM) = getTime($report, 'base_pm_start_time', $baseTimes[$day]->pm_start_time, $custom);
												list($baseAmEndTimeH, $baseAmEndTimeM) = getTime($report, 'base_am_end_time', $baseTimes[$day]->am_end_time, $custom);
												list($baseBreakStartTime1H, $baseBreakStartTime1M) = getTime($report, 'base_break_start_time1', $baseTimes[$day]->break_start_time1, $custom);
												list($baseBreakEndTime1H, $baseBreakEndTime1M) = getTime($report, 'base_break_end_time1', $baseTimes[$day]->break_end_time1, $custom);
												list($baseBreakStartTime2H, $baseBreakStartTime2M) = getTime($report, 'base_break_start_time2', $baseTimes[$day]->break_start_time2, $custom);
												list($baseBreakEndTime2H, $baseBreakEndTime2M) = getTime($report, 'base_break_end_time2', $baseTimes[$day]->break_end_time2, $custom);
												list($baseBreakStartTime3H, $baseBreakStartTime3M) = getTime($report, 'base_break_start_time3', $baseTimes[$day]->break_start_time3, $custom);
												list($baseBreakEndTime3H, $baseBreakEndTime3M) = getTime($report, 'base_break_end_time3', $baseTimes[$day]->break_end_time3, $custom);
												list($baseBreakStartTime4H, $baseBreakStartTime4M) = getTime($report, 'base_break_start_time4', $baseTimes[$day]->break_start_time4, $custom);
												list($baseBreakEndTime4H, $baseBreakEndTime4M) = getTime($report, 'base_break_end_time4', $baseTimes[$day]->break_end_time4, $custom);
												list($baseBreakStartTime5H, $baseBreakStartTime5M) = getTime($report, 'base_break_start_time5', $baseTimes[$day]->break_start_time5, $custom);
												list($baseBreakEndTime5H, $baseBreakEndTime5M) = getTime($report, 'base_break_end_time5', $baseTimes[$day]->break_end_time5, $custom);
												list($baseBreakStartTime6H, $baseBreakStartTime6M) = getTime($report, 'base_break_start_time6', $baseTimes[$day]->break_start_time6, $custom);
												list($baseBreakEndTime6H, $baseBreakEndTime6M) = getTime($report, 'base_break_end_time6', $baseTimes[$day]->break_end_time6, $custom);

												$baseStartTimeH = old('custom_start_time_h') != null ?  old('custom_start_time_h')[$day] : $baseStartTimeH;
												$baseStartTimeM = old('custom_start_time_m') != null ?  old('custom_start_time_m')[$day] : $baseStartTimeM;
												$baseEndTimeH = old('custom_end_time_h') != null ?  old('custom_end_time_h')[$day] : $baseEndTimeH;
												$baseEndTimeM = old('custom_end_time_m') != null ?  old('custom_end_time_m')[$day] : $baseEndTimeM;
												$basePmStartTimeH = old('custom_pm_start_time_h') != null ?  old('custom_pm_start_time_h')[$day] : $basePmStartTimeH;
												$basePmStartTimeM = old('custom_pm_start_time_m') != null ?  old('custom_pm_start_time_m')[$day] : $basePmStartTimeM;
												$baseAmEndTimeH = old('custom_am_end_time_h') != null ?  old('custom_am_end_time_h')[$day] : $baseAmEndTimeH;
												$baseAmEndTimeM = old('custom_am_end_time_m') != null ?  old('custom_am_end_time_m')[$day] : $baseAmEndTimeM;

												$baseBreakStartTime1H = old('custom_break_start_time1_h') != null ?  old('custom_break_start_time1_h')[$day] : $baseBreakStartTime1H;
												$baseBreakStartTime1M = old('custom_break_start_time1_m') != null ?  old('custom_break_start_time1_m')[$day] : $baseBreakStartTime1M;
												$baseBreakEndTime1H = old('custom_break_end_time1_h') != null ?  old('custom_break_end_time1_h')[$day] : $baseBreakEndTime1H;
												$baseBreakEndTime1M = old('custom_break_end_time1_m') != null ?  old('custom_break_end_time1_m')[$day] : $baseBreakEndTime1M;
												$baseBreakStartTime2H = old('custom_break_start_time2_h') != null ?  old('custom_break_start_time2_h')[$day] : $baseBreakStartTime2H;
												$baseBreakStartTime2M = old('custom_break_start_time2_m') != null ?  old('custom_break_start_time2_m')[$day] : $baseBreakStartTime2M;
												$baseBreakEndTime2H = old('custom_break_end_time2_h') != null ?  old('custom_break_end_time2_h')[$day] : $baseBreakEndTime2H;
												$baseBreakEndTime2M = old('custom_break_end_time2_m') != null ?  old('custom_break_end_time2_m')[$day] : $baseBreakEndTime2M;
												$baseBreakStartTime3H = old('custom_break_start_time3_h') != null ?  old('custom_break_start_time3_h')[$day] : $baseBreakStartTime3H;
												$baseBreakStartTime3M = old('custom_break_start_time3_m') != null ?  old('custom_break_start_time3_m')[$day] : $baseBreakStartTime3M;
												$baseBreakEndTime3H = old('custom_break_end_time3_h') != null ?  old('custom_break_end_time3_h')[$day] : $baseBreakEndTime3H;
												$baseBreakEndTime3M = old('custom_break_end_time3_m') != null ?  old('custom_break_end_time3_m')[$day] : $baseBreakEndTime3M;
												$baseBreakStartTime4H = old('custom_break_start_time4_h') != null ?  old('custom_break_start_time4_h')[$day] : $baseBreakStartTime4H;
												$baseBreakStartTime4M = old('custom_break_start_time4_m') != null ?  old('custom_break_start_time4_m')[$day] : $baseBreakStartTime4M;
												$baseBreakEndTime4H = old('custom_break_end_time4_h') != null ?  old('custom_break_end_time4_h')[$day] : $baseBreakEndTime4H;
												$baseBreakEndTime4M = old('custom_break_end_time4_m') != null ?  old('custom_break_end_time4_m')[$day] : $baseBreakEndTime4M;
												$baseBreakStartTime5H = old('custom_break_start_time5_h') != null ?  old('custom_break_start_time5_h')[$day] : $baseBreakStartTime5H;
												$baseBreakStartTime5M = old('custom_break_start_time5_m') != null ?  old('custom_break_start_time5_m')[$day] : $baseBreakStartTime5M;
												$baseBreakEndTime5H = old('custom_break_end_time5_h') != null ?  old('custom_break_end_time5_h')[$day] : $baseBreakEndTime5H;
												$baseBreakEndTime5M = old('custom_break_end_time5_m') != null ?  old('custom_break_end_time5_m')[$day] : $baseBreakEndTime5M;
												$baseBreakStartTime6H = old('custom_break_start_time6_h') != null ?  old('custom_break_start_time6_h')[$day] : $baseBreakStartTime6H;
												$baseBreakStartTime6M = old('custom_break_start_time6_m') != null ?  old('custom_break_start_time6_m')[$day] : $baseBreakStartTime6M;
												$baseBreakEndTime6H = old('custom_break_end_time6_h') != null ?  old('custom_break_end_time6_h')[$day] : $baseBreakEndTime6H;
												$baseBreakEndTime6M = old('custom_break_end_time6_m') != null ?  old('custom_break_end_time6_m')[$day] : $baseBreakEndTime6M;

											@endphp
											<input type="hidden" class="custom_start_time_h" name="custom_start_time_h[{{$day}}]" value="{{$baseStartTimeH}}">
											<input type="hidden" class="custom_start_time_m" name="custom_start_time_m[{{$day}}]" value="{{$baseStartTimeM}}">
											<input type="hidden" class="custom_end_time_h" name="custom_end_time_h[{{$day}}]" value="{{$baseEndTimeH}}">
											<input type="hidden" class="custom_end_time_m" name="custom_end_time_m[{{$day}}]" value="{{$baseEndTimeM}}">
											<input type="hidden" class="custom_pm_start_time_h" name="custom_pm_start_time_h[{{$day}}]" value="{{$basePmStartTimeH}}">
											<input type="hidden" class="custom_pm_start_time_m" name="custom_pm_start_time_m[{{$day}}]" value="{{$basePmStartTimeM}}">
											<input type="hidden" class="custom_am_end_time_h" name="custom_am_end_time_h[{{$day}}]" value="{{$baseAmEndTimeH}}">
											<input type="hidden" class="custom_am_end_time_m" name="custom_am_end_time_m[{{$day}}]" value="{{$baseAmEndTimeM}}">

											<input type="hidden" class="custom_break_start_time1_h" name="custom_break_start_time1_h[{{$day}}]" value="{{$baseBreakStartTime1H}}">
											<input type="hidden" class="custom_break_start_time1_m" name="custom_break_start_time1_m[{{$day}}]" value="{{$baseBreakStartTime1M}}">
											<input type="hidden" class="custom_break_end_time1_h" name="custom_break_end_time1_h[{{$day}}]" value="{{$baseBreakEndTime1H}}">
											<input type="hidden" class="custom_break_end_time1_m" name="custom_break_end_time1_m[{{$day}}]" value="{{$baseBreakEndTime1M}}">

											<input type="hidden" class="custom_break_start_time2_h" name="custom_break_start_time2_h[{{$day}}]" value="{{$baseBreakStartTime2H}}">
											<input type="hidden" class="custom_break_start_time2_m" name="custom_break_start_time2_m[{{$day}}]" value="{{$baseBreakStartTime2M}}">
											<input type="hidden" class="custom_break_end_time2_h" name="custom_break_end_time2_h[{{$day}}]" value="{{$baseBreakEndTime2H}}">
											<input type="hidden" class="custom_break_end_time2_m" name="custom_break_end_time2_m[{{$day}}]" value="{{$baseBreakEndTime2M}}">

											<input type="hidden" class="custom_break_start_time3_h" name="custom_break_start_time3_h[{{$day}}]" value="{{$baseBreakStartTime3H}}">
											<input type="hidden" class="custom_break_start_time3_m" name="custom_break_start_time3_m[{{$day}}]" value="{{$baseBreakStartTime3M}}">
											<input type="hidden" class="custom_break_end_time3_h" name="custom_break_end_time3_h[{{$day}}]" value="{{$baseBreakEndTime3H}}">
											<input type="hidden" class="custom_break_end_time3_m" name="custom_break_end_time3_m[{{$day}}]" value="{{$baseBreakEndTime3M}}">

											<input type="hidden" class="custom_break_start_time4_h" name="custom_break_start_time4_h[{{$day}}]" value="{{$baseBreakStartTime4H}}">
											<input type="hidden" class="custom_break_start_time4_m" name="custom_break_start_time4_m[{{$day}}]" value="{{$baseBreakStartTime4M}}">
											<input type="hidden" class="custom_break_end_time4_h" name="custom_break_end_time4_h[{{$day}}]" value="{{$baseBreakEndTime4H}}">
											<input type="hidden" class="custom_break_end_time4_m" name="custom_break_end_time4_m[{{$day}}]" value="{{$baseBreakEndTime4M}}">

											<input type="hidden" class="custom_break_start_time5_h" name="custom_break_start_time5_h[{{$day}}]" value="{{$baseBreakStartTime5H}}">
											<input type="hidden" class="custom_break_start_time5_m" name="custom_break_start_time5_m[{{$day}}]" value="{{$baseBreakStartTime5M}}">
											<input type="hidden" class="custom_break_end_time5_h" name="custom_break_end_time5_h[{{$day}}]" value="{{$baseBreakEndTime5H}}">
											<input type="hidden" class="custom_break_end_time5_m" name="custom_break_end_time5_m[{{$day}}]" value="{{$baseBreakEndTime5M}}">

											<input type="hidden" class="custom_break_start_time6_h" name="custom_break_start_time6_h[{{$day}}]" value="{{$baseBreakStartTime6H}}">
											<input type="hidden" class="custom_break_start_time6_m" name="custom_break_start_time6_m[{{$day}}]" value="{{$baseBreakStartTime6M}}">
											<input type="hidden" class="custom_break_end_time6_h" name="custom_break_end_time6_h[{{$day}}]" value="{{$baseBreakEndTime6H}}">
											<input type="hidden" class="custom_break_end_time6_m" name="custom_break_end_time6_m[{{$day}}]" value="{{$baseBreakEndTime6M}}">

											<input type="hidden" name="custom[{{$day}}]" value="{{$custom ? '1' : '0'}}">

											<a href="javascript:void(0);" id="custom-{{$day}}" class="modal-trigger custom {{$custom ? ' changed' : ''}}" data-target="modal">{{$day}}</a>
										</th>
                    @endforeach
									</tr>
									<tr>
                    @foreach($date['days'] as $day)
										@php
											$color = "";
											if ($date['dayOfWeek'][$day]=='土') $color = 'background-color:#9CCBEA';
											elseif (in_array($date['dayOfWeek'][$day], ['日','祝','休'])) $color = 'background-color:#F2B5BC';
										@endphp
                    <th style="line-height:1.5em!important;{{$color}}">{{$date['dayOfWeek'][$day]}}
					@if($isMine)
					<span style="margin:0 auto;text-align:center"><a href="javascript:void(0);" class="button regular" style="background-color: transparent;margin-top:0px;margin-bottom:0px" data-day="{{$day}}"><img src="{{asset('img/icon_gtw_stroke_dark.svg')}}" style="width:16px;height:16px" alt="定時勤務"></a></span>
					@if($mode>1)
					<span><a href="" data-target_day="{{$day}}" class="entry dButton" style="text-decoration:none"><span style="color:#ffffff;">D</span></a></span>
					@endif
					@else
						@isset($isModify)
						@if($isModify==1)
							<span style="margin:0 auto;text-align:center"><a href="javascript:void(0);" class="button regular" style="background-color: transparent;margin-top:0px;margin-bottom:0px" data-day="{{$day}}"><img src="{{asset('img/icon_gtw_stroke_dark.svg')}}" style="width:16px;height:16px" alt="定時勤務"></a></span>
							<span><a href="" data-target_day="{{$day}}" class="entry dButton" style="text-decoration:none"><span style="color:#ffffff;">D</span></a></span>
						@endif
						@endisset
					@endif
				</th>
                    @endforeach
									</tr>
								</thead>

								@php
									$isThisMonth = $date['year'] == date('Y') && $date['month'] == date('m');
									$timeUnit = $targetUser->working_style==1 ? 1 : 5 ;
									$timeLoop = 60 / $timeUnit;
								@endphp

								<tbody>
									<tr>
										<td rowspan="4" class="firstRow">勤務</td>
										<td>始業時間</td>
                    @foreach($date['days'] as $index => $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$startTimeH = $startTimeM = "";
												if (isset($reports[$day]['start_time']) && strpos($reports[$day]['start_time'], ':')!==false) {
													$startTime = explode(':', $reports[$day]['start_time']);
													$startTimeH = $startTime[0];
													$startTimeM = $startTime[1];
												}
												$startTimeH = old('start_time_h') != null ? old('start_time_h')[$day] : $startTimeH;
												$startTimeM = old('start_time_m') != null ? old('start_time_m')[$day] : $startTimeM;
											@endphp
											<div class="pc">
												<input type="text" class="pcH {{$errors->has('start_time_h.'.$day)||$errors->has('start_time.'.$day)?'is-invalid':''}}" name="start_time_h[{{$day}}]" value="{{$startTimeH}}" tabindex="{{8*$index+1}}"/>
												:
												<input type="text" class="pcM {{$errors->has('start_time_m.'.$day)||$errors->has('start_time.'.$day)?'is-invalid':''}}" name="start_time_m[{{$day}}]" value="{{$startTimeM}}" tabindex="{{8*$index+2}}"/>
											</div>
											<div class="mobile">
												<select class="input-field mobileH time startTimeH {{$errors->has('start_time_h.'.$day)||$errors->has('start_time.'.$day)?'is-invalid':''}}" id="mobile_start_time_h{{$day}}">
													<option value=""></option>
													@for ($i = 0; $i < 24; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}" @if(!empty($startTimeH)&&$i==$startTimeH) selected @endif>{{$times}}</option>
													@endfor
												</select>時
												<select class="input-field mobileM time startTimeM {{$errors->has('start_time_m.'.$day)||$errors->has('start_time.'.$day)?'is-invalid':''}}" id="mobile_start_time_m{{$day}}">
													<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}" @if(!empty($startTimeM)&&$i*$timeUnit==$startTimeM) selected @endif>{{$minutes}}</option>
														@endfor
													</select>分
											</div>
                    </td>
                    @endforeach
									</tr>

									<tr>
										<td>終業時間</td>
                    @foreach($date['days'] as $index => $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$endTimeH = $endTimeM = "";
												if (isset($reports[$day]['end_time']) && strpos($reports[$day]['end_time'], ':')!==false) {
													$endTime = explode(':', $reports[$day]['end_time']);
													$endTimeH = $endTime[0];
													$endTimeM = $endTime[1];
												}
												$endTimeH = old('end_time_h') != null ? old('end_time_h')[$day] : $endTimeH;
												$endTimeM = old('end_time_m') != null ? old('end_time_m')[$day] : $endTimeM;
											@endphp
											<div class="pc">
												<input type="text" class="pcH {{$errors->has('end_time_h.'.$day)||$errors->has('end_time.'.$day)?'is-invalid':''}}" name="end_time_h[{{$day}}]" value="{{$endTimeH}}" tabindex="{{8*$index+3}}"/>
												:
												<input type="text" class="pcM {{$errors->has('end_time_m.'.$day)||$errors->has('end_time.'.$day)?'is-invalid':''}}" name="end_time_m[{{$day}}]" value="{{$endTimeM}}" tabindex="{{8*$index+4}}"/>
											</div>
											<div class="mobile">
												<select class="input-field mobileH time endTimeH {{$errors->has('end_time_h.'.$day)||$errors->has('end_time.'.$day)?'is-invalid':''}}" id="mobile_end_time_h{{$day}}">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}" @if(!empty($endTimeH)&&$i==$endTimeH) selected @endif>{{$times}}</option>
													@endfor
												</select>時
												<select class="input-field mobileM time endTimeM {{$errors->has('end_time_m.'.$day)||$errors->has('end_time.'.$day)?'is-invalid':''}}" id="mobile_end_time_m{{$day}}">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}" @if(!empty($endTimeM)&&$i*$timeUnit==$endTimeM) selected @endif>{{$minutes}}</option>
													@endfor
												</select>分
											</div>
                    </td>
                    @endforeach
                  </tr>

									<tr>
										<td>外出時間</td>
                    @foreach($date['days'] as $index => $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$outTimeH = $outTimeM = "";
												if (isset($reports[$day]['out_time']) && strpos($reports[$day]['out_time'], ':')!==false) {
													$outTime = explode(':', $reports[$day]['out_time']);
													$outTimeH = $outTime[0];
													$outTimeM = $outTime[1];
												}
												$outTimeH = old('out_time_h') != null ? old('out_time_h')[$day] : $outTimeH;
												$outTimeM = old('out_time_m') != null ? old('out_time_m')[$day] : $outTimeM;
											@endphp
											<div class="pc">
												<input type="text" class="pcH {{$errors->has('out_time_h.'.$day)||$errors->has('out_time.'.$day)?'is-invalid':''}}" name="out_time_h[{{$day}}]" value="{{$outTimeH}}" tabindex="{{8*$index+5}}"/>
												:
												<input type="text" class="pcM {{$errors->has('out_time_m.'.$day)||$errors->has('out_time.'.$day)?'is-invalid':''}}" name="out_time_m[{{$day}}]" value="{{$outTimeM}}" tabindex="{{8*$index+6}}"/>
											</div>
											<div class="mobile">
												<select class="input-field mobileH time outTimeH {{$errors->has('out_time_h.'.$day)||$errors->has('out_time.'.$day)?'is-invalid':''}}" id="mobile_out_time_h{{$day}}">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}" @if(!empty($outTimeH)&&$i==$outTimeH) selected @endif>{{$times}}</option>
													@endfor
												</select>時
												<select class="input-field mobileM time outTimeM {{$errors->has('out_time_m.'.$day)||$errors->has('out_time.'.$day)?'is-invalid':''}}" id="mobile_out_time_m{{$day}}">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}" @if(!empty($outTimeM)&&$i*$timeUnit==$outTimeM) selected @endif>{{$minutes}}</option>
													@endfor
												</select>分
											</div>
                    </td>
                    @endforeach
                  </tr>

									<tr>
										<td>入室時間</td>
                    @foreach($date['days'] as $index => $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$inTimeH = $inTimeM = "";
												if (isset($reports[$day]['in_time']) && strpos($reports[$day]['in_time'], ':')!==false) {
													$inTime = explode(':', $reports[$day]['in_time']);
													$inTimeH = $inTime[0];
													$inTimeM = $inTime[1];
												}
												$inTimeH = old('in_time_h') != null ? old('in_time_h')[$day] : $inTimeH;
												$inTimeM = old('in_time_m') != null ? old('in_time_m')[$day] : $inTimeM;
											@endphp
											<div class="pc">
												<input type="text" class="pcH {{$errors->has('in_time_h.'.$day)||$errors->has('in_time.'.$day)?'is-invalid':''}}" name="in_time_h[{{$day}}]" value="{{$inTimeH}}" tabindex="{{8*$index+7}}"/>
												:
												<input type="text" class="pcM {{$errors->has('in_time_m.'.$day)||$errors->has('in_time.'.$day)?'is-invalid':''}}" name="in_time_m[{{$day}}]" value="{{$inTimeM}}" tabindex="{{8*$index+8}}"/>
											</div>
											<div class="mobile">
												<select class="input-field mobileH time inTimeH {{$errors->has('in_time_h.'.$day)||$errors->has('in_time.'.$day)?'is-invalid':''}}" id="mobile_in_time_h{{$day}}">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}" @if(!empty($inTimeH)&&$i==$inTimeH) selected @endif>{{$times}}</option>
													@endfor
												</select>時
												<select class="input-field mobileM time inTimeM {{$errors->has('in_time_m.'.$day)||$errors->has('in_time.'.$day)?'is-invalid':''}}" id="mobile_in_time_m{{$day}}">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}" @if(!empty($inTimeM)&&$i*$timeUnit==$inTimeM) selected @endif>{{$minutes}}</option>
													@endfor
												</select>分
											</div>
                    </td>
                    @endforeach
									</tr>

									<tr class="disabled">
										<td></td>
										<td>休憩時間</td>
                    @foreach($date['days'] as $day)
                    <td>@if(isset($reports[$day]['break_time'])){{$reports[$day]['break_time']}}@endif</td>
                    @endforeach
									</tr>

									<tr class="disabled">
										<td></td>
										<td>遅刻早退(仮)</td>
                    @foreach($date['days'] as $day)
                    <td>@if(isset($reports[$day]['tardy_and_others_time'])){{$reports[$day]['tardy_and_others_time']}}@endif</td>
                    @endforeach
									</tr>

									<tr class="disabled">
										<td></td>
										<td>労働時間</td>
                    @foreach($date['days'] as $day)
                    <td><span id="working-time-{{$day}}">@if(isset($reports[$day]['working_time'])){{$reports[$day]['working_time']}}@endif</span></td>
                    @endforeach
									</tr>

									<tr class="disabled">
										<td></td>
										<td>残業時間(仮)</td>
                    @foreach($date['days'] as $day)
                    <td>@if(isset($reports[$day]['over_time'])){{$reports[$day]['over_time']}}@endif</td>
                    @endforeach
									</tr>

									<tr class="disabled">
										<td></td>
										<td>深夜残業</td>
                    @foreach($date['days'] as $day)
                    <td>@if(isset($reports[$day]['late_night_over_time'])){{$reports[$day]['late_night_over_time']}}@endif</td>
                    @endforeach
									</tr>

									<tr>
										<td></td>
										<td>有給休暇</td>
                    @foreach($date['days'] as $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
                      @php
												$class = isset($reports[$day]['paid_holiday_class']) ? $reports[$day]['paid_holiday_class'] : null;
												$value = old('paid_holiday_class') != null ? old('paid_holiday_class')[$day] : $class;
											@endphp
                      @include('user.reports.holiday',['type' => '1', 'select_name' => 'paid_holiday_class', 'index' => $day, 'value' => $value])
                    </td>
                    @endforeach
									</tr>

									<tr>
										<td></td>
										<td>振替休暇</td>
                    @foreach($date['days'] as $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$class = isset($reports[$day]['toil_holiday_class']) ? $reports[$day]['toil_holiday_class'] : null;
                      	$value = old('toil_holiday_class') != null ? old('toil_holiday_class')[$day] : $class
											@endphp
                      @include('user.reports.holiday',['type' => '2', 'select_name' => 'toil_holiday_class', 'index' => $day, 'value' => $value])
                    </td>
                    @endforeach
									</tr>

									<tr>
										<td></td>
										<td>特別休暇</td>
                    @foreach($date['days'] as $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$class = isset($reports[$day]['special_holiday_class']) ? $reports[$day]['special_holiday_class'] : null;
                      	$value = old('special_holiday_class') != null ? old('special_holiday_class')[$day] : $class
											@endphp
                      @include('user.reports.holiday',['type' => '3', 'select_name' => 'special_holiday_class', 'index' => $day, 'value' => $value])
                    </td>
                    @endforeach
									</tr>

									<tr>
										<td></td>
										<td>慶弔休暇</td>
                    @foreach($date['days'] as $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$class = isset($reports[$day]['condolence_holiday_class']) ? $reports[$day]['condolence_holiday_class'] : null;
                      	$value = old('condolence_holiday_class') != null ? old('condolence_holiday_class')[$day] : $class
											@endphp
                      @include('user.reports.holiday',['type' => '4', 'select_name' => 'condolence_holiday_class', 'index' => $day, 'value' => $value])
                    </td>
                    @endforeach
									</tr>

									<tr>
										<td></td>
										<td>欠勤</td>
                    @foreach($date['days'] as $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
											@php
												$class = isset($reports[$day]['absence_holiday_class']) ? $reports[$day]['absence_holiday_class'] : null;
                      	$value = old('absence_holiday_class') != null ? old('absence_holiday_class')[$day] : $class
											@endphp
                      @include('user.reports.holiday',['type' => '9', 'select_name' => 'absence_holiday_class', 'index' => $day, 'value' => $value])
                    </td>
                    @endforeach
									</tr>

									<tr class="bgGray stickyRow1">
										<td rowspan="2">コード</td>
										<td rowspan="2">プロジェクト名/作業</td>

										@foreach($date['days'] as $day)
										@php
											$color = "";
											if ($date['dayOfWeek'][$day]=='土') $color = 'background-color:#9CCBEA';
											elseif (in_array($date['dayOfWeek'][$day], ['日','祝','休'])) $color = 'background-color:#F2B5BC';
										@endphp
										<th style="{{$color}}"><span>{{$day}}</span></th>
										@endforeach
									</tr>
									<tr class="stickyRow2">
                    @foreach($date['days'] as $day)
										@php
											$color = "";
											if ($date['dayOfWeek'][$day]=='土') $color = 'background-color:#9CCBEA';
											elseif (in_array($date['dayOfWeek'][$day], ['日','祝','休'])) $color = 'background-color:#F2B5BC';
										@endphp
                    <th style="{{$color}}">{{$date['dayOfWeek'][$day]}}</th>
                    @endforeach
									</tr>

									@php $taskCount = count($projectTasks); @endphp
                  @foreach($projectTasks as $index => $task)
                  <tr class="taskTableLine" data-fullId="{{$task->projectDetail->full_id}}">
                    <td rowspan="2" class="center-align">
						<div class="pc" @if($mode==1) style="font-size:14px" @endif>{{$task->projectDetail->full_id}}</div>
						<div class="mobile">{{$task->projectDetail->full_id}}</div>
					</td>
                    <td><div class="pc">
							<a href="{{url('/proj/projects/'.$task->projectDetail->project_id.'/'.$task->projectDetail->detail_number.'/edit')}}" @if($mode==1) style="font-size:14px" @endif>{{$task->projectDetail->project->company->abbreviation}}:{{$task->projectDetail->subject}}</a>
						</div>
						<div class="mobile">
							{{$task->projectDetail->project->company->abbreviation}}:{{$task->projectDetail->subject}}
						</div>
					</td>
                    @foreach($date['days'] as $dayIndex => $day)
                    <td @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @else  style="white-space:nowrap" @endif rowspan="2">
											@php
												$currentDate = sprintf('%d-%02d-%02d', $date['year'], $date['month'], $day);
												$workingTimeVisible = ($task->started_date <= $currentDate && $currentDate <= $task->ended_date);
											@endphp
											@if($workingTimeVisible)
												@php
													$taskTimeH = $taskTimeM = "";
													if (isset($workingTimes[$day][$task->id])) {
														$taskTimeH = floor($workingTimes[$day][$task->id]['time'] / 60);
														$taskTimeM = $workingTimes[$day][$task->id]['time'] % 60;
													}
													if (is_null(old('deviceType'))) {
														$taskTimeH = isset(old('task_time_h')[$day][$index]) ?  old('task_time_h')[$day][$index] : $taskTimeH;
														$taskTimeM = isset(old('task_time_m')[$day][$index]) ?  old('task_time_m')[$day][$index] : $taskTimeM;
													} else {
														$taskTimeH = isset(old('task_time_h')[$day][$index]) ?  old('task_time_h')[$day][$index] : '';
														$taskTimeM = isset(old('task_time_m')[$day][$index]) ?  old('task_time_m')[$day][$index] : '';
													}
													if (strVal($taskTimeH)!="") $taskTimeH = str_pad($taskTimeH, 2, 0, STR_PAD_LEFT);
													if (strVal($taskTimeM)!="") $taskTimeM = str_pad($taskTimeM, 2, 0, STR_PAD_LEFT);

													$progress = "";
													if (isset($workingTimes[$day][$task->id]['progress'])) {
														$progress = $workingTimes[$day][$task->id]['progress'];
													}
													$progress = isset(old('task_progress')[$day][$index]) ? old('task_progress')[$day][$index] : $progress;
												@endphp
												<input type="hidden" class="task_id" name="task_id[{{$day}}][{{$index}}]" value="{{$task->id}}">
												<div class="pc" style="text-align:center;margin-bottom:5px;white-space:nowrap;">
													<input type="text" class="pcH task-time-input{{$errors->has('task_time_h.'.$day.'.'.$index)?' is-invalid':''}}" id="task-time-h-{{$day}}-{{$index}}" name="task_time_h[{{$day}}][{{$index}}]" value="{{$taskTimeH}}" tabindex="{{90+3*($taskCount*$dayIndex+$index)+1}}"/>
													:
													<input type="text" class="pcM task-time-input{{$errors->has('task_time_m.'.$day.'.'.$index)?' is-invalid':''}}" id="task-time-m-{{$day}}-{{$index}}" name="task_time_m[{{$day}}][{{$index}}]" value="{{$taskTimeM}}" tabindex="{{90+3*($taskCount*$dayIndex+$index)+2}}"/>
												</div>
												<div class="mobile" style="text-align:center;white-space:normal">
													<select class="input-field mobileH project task-time-input{{$errors->has('task_time_h.'.$day.'.'.$index)?' is-invalid':''}}" id="pask-time-h-{{$day}}-{{$index}}">
														<option value=""></option>
														@for ($i = 0; $i <= 24; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}" @if(!empty($taskTimeH)&&$i==$taskTimeH) selected @endif>{{$times}}</option>
														@endfor
													</select><span class="unit">時間</span>
													<select class="input-field mobileM project task-time-input{{$errors->has('task_time_m.'.$day.'.'.$index)?' is-invalid':''}}"  id="pask-time-m-{{$day}}-{{$index}}">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}" @if(!empty($taskTimeM)&&$i*$timeUnit==$taskTimeM) selected @endif>{{$minutes}}</option>
														@endfor
													</select><span class="unit">分　</span>
												</div>
												@if($task->task->progress)
													<div class="pc" style="text-align:right">
														<div  @if ($mode==1) style="text-align:center" @endif>
															<input placeholder="" type="text" style="width:32px" class="pc pcProgress {{$errors->has('task_progress.'.$day.'.'.$index)?' is-invalid':''}}" name="task_progress[{{$day}}][{{$index}}]" value="{{$progress}}" tabindex="{{90+3*($taskCount*$dayIndex+$index)+3}}">
															<span class="unit">％</span>
														</div>
													</div>
													<div class="mobile" style="text-align:center">
														<select class="input-field mobileProgress {{$errors->has('task_progress.'.$day.'.'.$index)?' is-invalid':''}}">
															<option value=""></option>
															@for ($i = 1; $i <= 100; $i++)
																<option value="{{$i}}" @if(!empty($progress)&&$i==$progress) selected @endif>{{$i}}</option>
															@endfor
														</select>％　
													</div>
												@endif
											@else
											<input type="hidden" class="task_id" name="task_id[{{$day}}][{{$index}}]" value="{{$task->id}}">
											@endif
                    </td>
                    @endforeach
                  </tr>
                  <tr class="taskTableLine">
                    <td>
					<diV class="pc" @if ($mode==1) style="font-size:14px" @endif>{{$task->task->name}}</div>
					<diV class="mobile">{{$task->task->name}}</div>
						@if($mode==1)
						<span class="lastProgress">
							@isset($lastProgress[$day][$task->id]['progress'])
							前日迄の進捗率＞＞<span class="rate" id="lastProgress{{$task->id}}">{{$lastProgress[$day][$task->id]['progress']}}</span>％
							@endisset
						</span>
						@endif
					</td>

				</tr>
                  @endforeach

									<tr class="disabled">
										<td>合計</td>
										<td></td>
										@foreach($date['days'] as $day)
                    <td><span id="task-working-time-{{$day}}"></span></td>
										@endforeach
									</tr>
									<tr>
										<th rowspan="2" colspan="2"></th>
										@foreach($date['days'] as $day)
										@php
											$color = "";
											if ($date['dayOfWeek'][$day]=='土') $color = 'background-color:#9CCBEA';
											elseif (in_array($date['dayOfWeek'][$day], ['日','祝','休'])) $color = 'background-color:#F2B5BC';
										@endphp
										<th style="{{$color}}"><span>{{$day}}</span></th>
										@endforeach
									</tr>
									<tr>
										@foreach($date['days'] as $day)
										@php
											$color = "";
											if ($date['dayOfWeek'][$day]=='土') $color = 'background-color:#9CCBEA';
											elseif (in_array($date['dayOfWeek'][$day], ['日','祝','休'])) $color = 'background-color:#F2B5BC';
										@endphp
										<th style="{{$color}}">{{$date['dayOfWeek'][$day]}}</th>
										@endforeach
									</tr>
									<tr>
										<td rowspan="2"></td>
										<td rowspan="2">備考</td>
                    				@foreach($date['days'] as $day)
									@if($isMine)
										<td class="note_cell" @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
										<a href="javascript:void(0);" id="note-{{$day}}" class="modal-trigger note button" data-target="modal-note" data-note_date="{{$date['year'].'年'.$date['month'].'月'.$day.'日'}}" data-note_day="{{$day}}">備考入力</a>
									</td>
									@else
										@isset($isModify)
										@if($isModify==1)
										<td class="note_cell" @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif>
										<a href="javascript:void(0);" id="note-{{$day}}" class="modal-trigger note button" data-target="modal-note" data-note_date="{{$date['year'].'年'.$date['month'].'月'.$day.'日'}}" data-note_day="{{$day}}">備考入力</a>
										</td>
										@endif
										@endisset
									@endif
                    				@endforeach
									</tr>
									<tr>
									@foreach($date['days'] as $day)
										<td class="note_text" @if($isThisMonth && date('d')==$day) style="background-color:#f9f9f9" @endif style="text-align:left;max-width:80px;height:auto;word-wrap:break-word;line-height:1em">
										@php
											$noteText = isset($reports[$day]['note']) ? $reports[$day]['note'] : '';
											$noteText = isset(old('note')[$day]) ?  old('note')[$day] : $noteText;
										@endphp
										<textarea class="" name="note[{{$day}}]" id="note{{$day}}"  style="display:none">{{$noteText}}</textarea>
										<span class="" id="note_text{{$day}}">{{$noteText}}</span>
										</td>
                    				@endforeach

									</tr>
								</tbody>

							</table>
							<div class="kPagination">
							<div class="kPaginationRight">
								<ul>
								@isset($isModify)
								<li><a href="{{$url.'/'.$isModify.$ymQuery}}" class="button">月報</a></li>
								<li><a href="{{$url.'/'.$isModify.'/1/edit'.$ymQuery}}" class="button">1-10</a></li>
								<li><a href="{{$url.'/'.$isModify.'/2/edit'.$ymQuery}}" class="button">11-20</a></li>
								<li><a href="{{$url.'/'.$isModify.'/3/edit'.$ymQuery}}" class="button">21-{{$date['endOfMonth']}}</a></li>
								@else
								<li><a href="{{$url.$ymQuery}}" class="button">月報</a></li>
								<li><a href="{{$url.'/1/edit'.$ymQuery}}" class="button">1-10</a></li>
								<li><a href="{{$url.'/2/edit'.$ymQuery}}" class="button">11-20</a></li>
								<li><a href="{{$url.'/3/edit'.$ymQuery}}" class="button">21-{{$date['endOfMonth']}}</a></li>
								@endisset
								</ul>
							</div>
							</div>

							@if($isMine)
							<!--btnArea start-->
              				<div class="btnArea btnAreaFixed ">
							  <a href="javascript:void(0);" class="button waves-effect waves-light link" id="submit-button">更新</a>
							  <a href="{{$url.$ymQuery}}" class="button mobile waves-effect">戻る</a>
							</div>
							<!--btnArea end-->
							@else
								@isset($isModify)
								@if($isModify==1)
									<!--btnArea start-->
									<div class="btnArea btnAreaFixed ">
									<a href="javascript:void(0);" class="button waves-effect waves-light link" id="submit-button">更新</a>
									<a href="{{$url.$ymQuery}}" class="button mobile waves-effect">戻る</a>
									</div>
									<!--btnArea end-->
								@endif
								@endisset
							@endif
							@foreach($date['days'] as $day)
							@php
								$remote = isset($reports[$day]['remote']) ? $reports[$day]['remote'] : '';
							@endphp
							<input type="hidden" name="remote[{{$day}}]" value="{{$remote}}">
							@endforeach
							<input type="hidden" name="deviceType" id="deviceType" val="">
							<input type="hidden" name="targetDay" id="targetDay" val="">
							<input type="hidden" name="userId" id="targetUserId" value="{{$targetUser->id}}">
							
						</form>
						@if($mode==1) <div style="height:45px"></div> @endif

					</div>
				<!--prdMod end-->

				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

		<!--modal(基準時間変更) start-->
		<div id="modal" class="modal timeChangeWrap">
			<div class="modal-content">
					<div class="title center fz18">基準時間変更</div>
					<form action="" id="timeChange">

						<div class="timeChangeTop">

							<dl>
								<div>
									<dt>対象日</dt>
									<div class="mobile baseTimeWrap"></div>
									<dd id="base_date"></dd>
									<dd><button type="button" class="clearBtn waves-effect waves-light button" style="padding:5px 10px">クリア</button></dd>
								</div>
								<div>
									<dt>始業時間</dt>
									<div class="mobile baseTimeWrap"></div>
									<dd>
										<!--item start-->
										<div class="item">
											<div class="pc">
												<div class="input-field">
													<input type="text" class="modalTime" id="custom_start_time_h">
													<span class="unit">:</span>
													<input type="text" class="modalTime" id="custom_start_time_m">
												</div>
											</div>

											<div class="mobile">
												<select class="input-field modalH time custom_start_time_h" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i < 24; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}">{{$times}}</option>
													@endfor
												</select>
												<span class="unit">:</span>
												<select class="input-field modalM time custom_start_time_m" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}">{{$minutes}}</option>
													@endfor
												</select>
											</div>
										</div>
										<!--item end-->
									</dd>
									<div class="mobile baseTimeWrap"></div>
									<dt>午前半休時　始業時間</dt>
									<div class="mobile baseTimeWrap"></div>
									<dd>
										<!--item start-->
										<div class="item">
											<div class="pc">
												<div class="input-field">
													<input type="text" class="modalTime" id="custom_pm_start_time_h">
													<span class="unit">:</span>
													<input type="text" class="modalTime" id="custom_pm_start_time_m">
												</div>
											</div>
											<div class="mobile">
												<select class="input-field modalH time custom_pm_start_time_h" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}">{{$times}}</option>
													@endfor
												</select>
												<span class="unit">:</span>
												<select class="input-field modalM time custom_pm_start_time_m" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}">{{$minutes}}</option>
													@endfor
												</select>
											</div>
										</div>
										<!--item end-->
									</dd>
								</div>
								<div>
									<dt>終業時間</dt>
									<div class="mobile baseTimeWrap"></div>
									<dd>
										<!--item start-->
										<div class="item">
											<div class="pc">
												<div class="input-field">
													<input type="text" class="modalTime" id="custom_end_time_h">
													<span class="unit">:</span>
													<input type="text" class="modalTime" id="custom_end_time_m">
												</div>
											</div>
											<div class="mobile">
												<select class="input-field modalH time custom_end_time_h" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}">{{$times}}</option>
													@endfor
												</select>
												<span class="unit">:</span>
												<select class="input-field modalM time custom_end_time_m" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}">{{$minutes}}</option>
													@endfor
												</select>
											</div>
										</div>
										<!--item end-->
									</dd>
									<div class="mobile baseTimeWrap"></div>
									<dt>午後半休時　終業時間</dt>
									<div class="mobile baseTimeWrap"></div>
									<dd>
										<!--item start-->
										<div class="item">
											<div class="pc">
												<div class="input-field">
													<input type="text" class="modalTime" id="custom_am_end_time_h">
													<span class="unit">:</span>
													<input type="text" class="modalTime" id="custom_am_end_time_m">
												</div>
											</div>
											<div class="mobile">
												<select class="input-field modalH time custom_am_end_time_h" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}">{{$times}}</option>
													@endfor
												</select>
												<span class="unit">:</span>
												<select class="input-field modalM time custom_am_end_time_m" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}">{{$minutes}}</option>
													@endfor
												</select>
											</div>
										</div>
										<!--item end-->
									</dd>
								</div>
								<div class="break">
									<dt>休憩時間</dt>
									<dd>
										<!--item start-->
										<div class="item">
											<div class="pc">
												<div class="input-field">
													<span class="unit">1</span>
													<input type="text" class="modalTime" id="custom_break_start_time1_h">
													<span class="unit">:</span>
													<input type="text" class="modalTime" id="custom_break_start_time1_m">
													<span class="unit">～</span>
													<input type="text" class="modalTime" id="custom_break_end_time1_h">
													<span class="unit">:</span>
													<input type="text" class="modalTime" id="custom_break_end_time1_m">
												</div>
											</div>
											<div class="mobile">
												<span class="unit">1</span>
												<select class="input-field modalH time custom_break_start_time1_h" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}">{{$times}}</option>
													@endfor
												</select>
												<span class="unit">:</span>
												<select class="input-field modalM time custom_break_start_time1_m" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}">{{$minutes}}</option>
													@endfor
												</select>
												<span class="unit">～</span>
												<select class="input-field modalH time custom_break_end_time1_h" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i <= 32; $i++)
														@php $times = sprintf('%02d', $i) @endphp
														<option value="{{$times}}">{{$times}}</option>
													@endfor
												</select>
												<span class="unit">:</span>
												<select class="input-field modalM time custom_break_end_time1_m" style="display:inline">
													<option value=""></option>
													@for ($i = 0; $i < $timeLoop; $i++)
														@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
														<option value="{{$minutes}}">{{$minutes}}</option>
													@endfor
												</select>
											</div>
										</div>
										<!--item end-->
										<!--item start-->
										<div class="item">
											<div class="input-field">
												<div class="pc">
													<div class="input-field">
														<span class="unit">2</span>
														<input type="text" class="modalTime" id="custom_break_start_time2_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_start_time2_m">
														<span class="unit">～</span>
														<input type="text" class="modalTime" id="custom_break_end_time2_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_end_time2_m">
													</div>
												</div>
												<div class="mobile">
													<span class="unit">2</span>
													<select class="input-field modalH time custom_break_start_time2_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_start_time2_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
													<span class="unit">～</span>
													<select class="input-field modalH time custom_break_end_time2_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_end_time2_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
												</div>
											</div>
										</div>
										<!--item end-->
										<!--item start-->
										<div class="item">
											<div class="input-field">
											<div class="pc">
													<div class="input-field">
														<span class="unit">3</span>
														<input type="text" class="modalTime" id="custom_break_start_time3_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_start_time3_m">
														<span class="unit">～</span>
														<input type="text" class="modalTime" id="custom_break_end_time3_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_end_time3_m">
													</div>
												</div>
												<div class="mobile">
													<span class="unit">3</span>
													<select class="input-field modalH time custom_break_start_time3_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_start_time3_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
													<span class="unit">～</span>
													<select class="input-field modalH time custom_break_end_time3_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_end_time3_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
												</div>
											</div>
										</div>
										<!--item end-->
										<!--item start-->
										<div class="item">
											<div class="input-field">
											<div class="pc">
													<div class="input-field">
														<span class="unit">4</span>
														<input type="text" class="modalTime" id="custom_break_start_time4_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_start_time4_m">
														<span class="unit">～</span>
														<input type="text" class="modalTime" id="custom_break_end_time4_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_end_time4_m">
													</div>
												</div>
												<div class="mobile">
													<span class="unit">4</span>
													<select class="input-field modalH time custom_break_start_time4_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_start_time4_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
													<span class="unit">～</span>
													<select class="input-field modalH time custom_break_end_time4_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_end_time4_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
												</div>
											</div>
										</div>
										<!--item end-->
										<!--item start-->
										<div class="item">
											<div class="input-field">
											<div class="pc">
													<div class="input-field">
														<span class="unit">5</span>
														<input type="text" class="modalTime" id="custom_break_start_time5_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_start_time5_m">
														<span class="unit">～</span>
														<input type="text" class="modalTime" id="custom_break_end_time5_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_end_time5_m">
													</div>
												</div>
												<div class="mobile">
													<span class="unit">5</span>
													<select class="input-field modalH time custom_break_start_time5_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_start_time5_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
													<span class="unit">～</span>
													<select class="input-field modalH time custom_break_end_time5_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_end_time5_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
												</div>
											</div>
										</div>
										<!--item end-->
										<!--item start-->
										<div class="item">
											<div class="input-field">
											<div class="pc">
													<div class="input-field">
														<span class="unit">6</span>
														<input type="text" class="modalTime" id="custom_break_start_time6_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_start_time6_m">
														<span class="unit">～</span>
														<input type="text" class="modalTime" id="custom_break_end_time6_h">
														<span class="unit">:</span>
														<input type="text" class="modalTime" id="custom_break_end_time6_m">
													</div>
												</div>
												<div class="mobile">
													<span class="unit">6</span>
													<select class="input-field modalH time custom_break_start_time6_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_start_time6_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
													<span class="unit">～</span>
													<select class="input-field modalH time custom_break_end_time6_h" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i <= 32; $i++)
															@php $times = sprintf('%02d', $i) @endphp
															<option value="{{$times}}">{{$times}}</option>
														@endfor
													</select>
													<span class="unit">:</span>
													<select class="input-field modalM time custom_break_end_time6_m" style="display:inline">
														<option value=""></option>
														@for ($i = 0; $i < $timeLoop; $i++)
															@php $minutes = sprintf('%02d', $i*$timeUnit) @endphp
															<option value="{{$minutes}}">{{$minutes}}</option>
														@endfor
													</select>
												</div>
											</div>
										</div>
										<!--item end-->
									</dd>
								</div>
							</dl>

						</div>

						<div class="timeChangeBottom">
							<div class="title">基準時間(通常)</div>
							<div class="detailTime">
								<dl>
									<div>
										<dt>始業時間</dt>
										<dd id="base_start_time"></dd>
									</div>
									<div>
										<dt>午前半休時　始業時間</dt>
										<dd id="base_pm_start_time"></dd>
									</div>
								</dl>
							</div>
							<div class="detailTime">
								<dl>
									<div>
										<dt>終業時間</dt>
										<dd id="base_end_time"></dd>
									</div>
									<div>
										<dt>午後半休時　終業時間</dt>
										<dd id="base_am_end_time"></dd>
									</div>
								</dl>
							</div>
							<div class="breakTime">
								<dl>
									<div>
										<dt>休憩時間</dt>
										<dd>
											<ol>
												<li><span id="base_break_start_time1"></span> ～ <span id="base_break_end_time1"></span></li>
												<li><span id="base_break_start_time2"></span> ～ <span id="base_break_end_time2"></span></li>
												<li><span id="base_break_start_time3"></span> ～ <span id="base_break_end_time3"></span></li>
												<li><span id="base_break_start_time4"></span> ～ <span id="base_break_end_time4"></span></li>
												<li><span id="base_break_start_time5"></span> ～ <span id="base_break_end_time5"></span></li>
												<li><span id="base_break_start_time6"></span> ～ <span id="base_break_end_time6"></span></li>
											</ol>
										</dd>
									</div>
								</dl>
							</div>
						</div>

					<!--btnArea start-->
					<div class="btnArea">
						@if($isMine)
							<a href="javascript:void(0);" class="waves-effect waves-light link" id="base_time_change_btn">決定</a>
						@else
							@role('system')
							<a href="javascript:void(0);" class="waves-effect waves-light link" id="base_time_change_btn">決定</a>
							@endrole
						@endif
						<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
					</div>
					<!--btnArea end-->

					</form>
			</div>
		</div>
		<!--modal(基準時間変更) end-->

		<!--modal(備考入力) start-->
		<div id="modal-note" class="modal noteWrap" style="width:auto">
			<div class="modal-content">
					<div class="title center">備考入力</div>
					<form action="">
						<!--item start-->
							<div class="input-field">
								<label>勤務日</label>
								<span id="note_date"></span>
							</div>
						<!--item end-->

						<!--item start-->
							<div class="input-field" style="margin-top:20px">
								<label>備考</label>
								<textarea class="noteModal" name="noteModal" id="noteModal" placeholder="30文字以内で入力してください"></textarea>
							</div>
						<!--item end-->

						<!--btnArea start-->
						<div class="btnArea">
							@if($isMine)
							<a href="javascript:void(0);" class="waves-effect waves-light link" id="note_register">入力</a>
							@else
								@role('system')
								<a href="javascript:void(0);" class="waves-effect waves-light link" id="note_register">入力</a>
								@endrole
							@endif
							<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
						</div>
						<!--btnArea end-->

					</form>
			</div>
		</div>
		<!--modal(基準時間変更) end-->


		<!--scripts start-->
    <script src="{{asset('js/bundle.js')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script>
		let days = @json($date['days']);
		let taskCount = @json(count($projectTasks));

		let isSubmit = false;
		$('#submit-button').on('click', function() {
			if (!isSubmit) {
				let deviceType = days.length>1 ? 'pc' : 'mobile';
				$('#deviceType').val(deviceType);
				if (deviceType=='mobile') {
					$('#targetDay').val(days);
				}
				$('#form').submit();
				isSubmit = true;
			}
		});



		function taskTimeCheck(day) {
			let workingTime = 0;
			if ($('#working-time-'+day).text()) {
				let workingTimeHM = $('#working-time-'+day).text().split(':');
				workingTime = Number(workingTimeHM[0]) * 60 + Number(workingTimeHM[1]);
			}

			if (workingTime == 0) return;

			let taskTime = 0;
			if ($('#task-working-time-'+day).text()) {
				let taskTimeHM = $('#task-working-time-'+day).text().split(':');
				taskTime = Number(taskTimeHM[0]) * 60 + Number(taskTimeHM[1]);
			}
			if (workingTime == taskTime) {
				$('#task-working-time-'+day).parents('td').removeClass('attention');
			} else {
				$('#task-working-time-'+day).parents('td').addClass('attention');
			}
		}

		$(function(){
			let zoom = window.devicePixelRatio || window.screen.availWidth / document.documentElement.clientWidth * 100;
				zoom = Math.floor(zoom);
			if (window.innerHeight/zoom/100 > 900) {
				$('.btnAreaFixed').addClass('active');
			}

			$('.mainContents').scroll(function () {
				if (window.innerHeight + $(this).scrollTop() > 900) {
					$('.btnAreaFixed').addClass('active');
				} else {
					$('.btnAreaFixed').removeClass('active');
				}
			});

			for(let index in days) {
				let day = days[index];
				let total = 0;
				for(let i=0; i<taskCount; i++) {
					let h = $('#task-time-h-'+day+'-'+i).val();
					let m = $('#task-time-m-'+day+'-'+i).val();
					if (!h && !m) continue;
					if (!h || !m) return false;
					total += Number(h)*60 + Number(m);
				}
				if (total != 0) {
					$('#task-working-time-'+day).text(('00'+(Math.floor(total/60))).slice(-2)+':'+('00'+(Math.floor(total%60))).slice(-2));
				}
				taskTimeCheck(day);
			}
		});
		$('.mobileH').on('change', function() {
			$(this).closest('td').find('.pcH').val($(this).val());
			if($(this).val()!=''&&$(this).closest('td').find('.mobileM').val()=='') {
				let fullId = $(this).closest('tr').data('fullid');
				let autoNotePcode = @json($setting);

				if (autoNotePcode.indexOf(fullId)<0) {
					$(this).closest('td').find('.mobileM').val('00');
				}
				let $taskId = $(this).closest('td').find('.task_id').val();
				if ($(this).hasClass('project')&&$('#lastProgress'+$taskId).length>0) {
					if ($(this).closest('td').find('.mobileProgress').val()=='') {
						$(this).closest('td').find('.mobileProgress').val($('#lastProgress'+$taskId).text());
						$('.mobileProgress').trigger('change');
					}
				}
			} else 	if($(this).val()=='') {
				$(this).closest('td').find('.mobileM').val('');
				$(this).closest('td').find('.pcM').val('');
				if ($(this).hasClass('project')) {
					$(this).closest('td').find('.mobileProgress').val('');
					$('.mobileProgress').trigger('change');
				}
			}
			$(this).closest('td').find('.pcM').val($(this).closest('td').find('.mobileM').val());

		});
		$('.mobileM').on('change', function() {
			$(this).closest('td').find('.pcM').val($(this).val());
		});

		$('.task-time-input').on('change', function() {
			let fullId = $(this).closest('tr').data('fullid');
			let autoNotePcode = @json($setting);

			let taskDayIndex = $(this).attr('id').slice(12).split('-');
			let day = taskDayIndex[0];
			let index = taskDayIndex[1];
			let h = $('#task-time-h-'+day+'-'+index).val();
			let m = $('#task-time-m-'+day+'-'+index).val();

			if ((!h&&m)||(h&&!m)) {
				$('#task-working-time-'+day).text("");
				return false;
			}
			if (autoNotePcode.indexOf(fullId)>=0) {
				setNote(day,index);
			}

			let total = 0;
			for(let i=0; i<taskCount; i++) {
				let h = $('#task-time-h-'+day+'-'+i).val();
				let m = $('#task-time-m-'+day+'-'+i).val();
				if (!h && !m) continue;
				if (!h || !m) return false;
				total += Number(h)*60 + Number(m);

			}
			if (total != 0) {
				$('#task-working-time-'+day).text(('00'+(Math.floor(total/60))).slice(-2)+':'+('00'+(Math.floor(total%60))).slice(-2));
			}
			taskTimeCheck(day);

		});

		function setNote(day,index) {
			let h = $('#task-time-h-'+day+'-'+index).val();
			let m = $('#task-time-m-'+day+'-'+index).val();
			let sth = $('input[name="start_time_h[' + day + ']"]').val();
			let stm = $('input[name="start_time_m[' + day + ']"]').val();
			let noteText = $('#note'+day).text();

			if (!sth&&!stm) return;

			if (h&&m) {
				let taskh = h;
				let taskm = m;
				
				let startMinutes = Number(sth) * 60 + Number(stm);
				let meetingMinutes = Number(h) * 60 + Number(m);
				
				let endMinutes = Number(startMinutes)  + Number(meetingMinutes);
				let endh = Math.floor(endMinutes / 60);
				let endm = (endMinutes % 60);
				$meetStartTime = ('00' + sth).slice(-2) + ('00' + stm).slice(-2);
				$meetEndTime = "～" + ('00' + endh).slice(-2) + ('00'+ endm).slice(-2);
				$noteTime = '定例会:' + $meetStartTime + $meetEndTime
				if (confirm('「備考」に次のコメントを自動入力して良いですか？' + '\n\n' + $noteTime)) {
					$('#note'+day).text($noteTime);
					$('#note_text'+day).text($noteTime);
				};
			} else if (!h&&!m) {
				if (noteText) {
					if (confirm('「備考」の次のコメントをクリアして良いですか？' + '\n\n' + noteText)) {
						$('#note'+day).text("");
						$('#note_text'+day).text("");
					};

				}

			}

		}


		$('#ym-select').on('change', function() {
			let ym = $(this).val();
			window.location.href = "{{request()->url().'?ym='}}" + ym;
		});

		$('.mobileProgress').on('change', function() {
			$(this).closest('td').find('.pcProgress').val($(this).val());
		});
		// selectクラス名の最後がinputのID
		$('.modalH,.modalM').on('change', function() {
			let classList = $(this).attr('class');
			let startCol = classList.indexOf('custom_');
			let targetClass = classList.slice(startCol);
			$('#'+targetClass).val($(this).val());
		});

		// $('.regular').on('click', function() {
		// 	let days = @json($date['days']);
		// 	if (days.length>1) return false;
		// 	let startTimeH = $('input[name="custom_start_time_h[' + days + ']"]').val();
		// 	let startTimeM = $('input[name="custom_start_time_m[' + days + ']"]').val();
		// 	let endTimeH = $('input[name="custom_end_time_h[' + days + ']"]').val();
		// 	let endTimeM = $('input[name="custom_end_time_m[' + days + ']"]').val();
		// 	$('.mobileH.startTimeH').val(startTimeH);
		// 	$('.mobileM.startTimeM').val(startTimeM);
		// 	$('.mobileH.endTimeH').val(endTimeH);
		// 	$('.mobileM.endTimeM').val(endTimeM);
		// 	$('.mobileH').trigger('change');
		// 	$('.mobileM').trigger('change');
		// });
		$('.regular').on('click', function() {
			let day = $(this).data('day');
			let startTimeH = $('input[name="custom_start_time_h[' + day + ']"]').val();
			let startTimeM = $('input[name="custom_start_time_m[' + day + ']"]').val();
			let endTimeH = $('input[name="custom_end_time_h[' + day + ']"]').val();
			let endTimeM = $('input[name="custom_end_time_m[' + day + ']"]').val();
			$('input[name="start_time_h[' + day + ']"]').val(startTimeH);
			$('input[name="start_time_m[' + day + ']"]').val(startTimeM);
			$('input[name="end_time_h[' + day + ']"]').val(endTimeH);
			$('input[name="end_time_m[' + day + ']"]').val(endTimeM);
			$('#mobile_start_time_h'+ day).val(startTimeH);
			$('#mobile_start_time_m'+ day).val(startTimeM);
			$('#mobile_end_time_h'+ day).val(endTimeH);
			$('#mobile_end_time_m'+ day).val(endTimeM);
		});

		$('.modal-trigger.custom').on('click', function() {
			let ele = $(this).parents('th').find('input');
			$('#base_date').text(ele.data('date'));
			$('#base_date').data('target_day', ele.data('target_day'));
			$('#base_start_time').text(ele.data('start_time'));
			$('#base_pm_start_time').text(ele.data('pm_start_time'));
			$('#base_end_time').text(ele.data('end_time'));
			$('#base_am_end_time').text(ele.data('am_end_time'));
			$('#base_break_start_time1').text(ele.data('break_start_time1'));
			$('#base_break_end_time1').text(ele.data('break_end_time1'));
			$('#base_break_start_time2').text(ele.data('break_start_time2'));
			$('#base_break_end_time2').text(ele.data('break_end_time2'));
			$('#base_break_start_time3').text(ele.data('break_start_time3'));
			$('#base_break_end_time3').text(ele.data('break_end_time3'));
			$('#base_break_start_time4').text(ele.data('break_start_time4'));
			$('#base_break_end_time4').text(ele.data('break_end_time4'));
			$('#base_break_start_time5').text(ele.data('break_start_time5'));
			$('#base_break_end_time5').text(ele.data('break_end_time5'));
			$('#base_break_start_time6').text(ele.data('break_start_time6'));
			$('#base_break_end_time6').text(ele.data('break_end_time6'));

			$('#custom_start_time_h').val($(this).parents('th').find('.custom_start_time_h').val());
			$('#custom_start_time_m').val($(this).parents('th').find('.custom_start_time_m').val());
			$('#custom_end_time_h').val($(this).parents('th').find('.custom_end_time_h').val());
			$('#custom_end_time_m').val($(this).parents('th').find('.custom_end_time_m').val());
			$('#custom_pm_start_time_h').val($(this).parents('th').find('.custom_pm_start_time_h').val());
			$('#custom_pm_start_time_m').val($(this).parents('th').find('.custom_pm_start_time_m').val());
			$('#custom_am_end_time_h').val($(this).parents('th').find('.custom_am_end_time_h').val());
			$('#custom_am_end_time_m').val($(this).parents('th').find('.custom_am_end_time_m').val());
			$('#custom_break_start_time1_h').val($(this).parents('th').find('.custom_break_start_time1_h').val());
			$('#custom_break_start_time1_m').val($(this).parents('th').find('.custom_break_start_time1_m').val());
			$('#custom_break_end_time1_h').val($(this).parents('th').find('.custom_break_end_time1_h').val());
			$('#custom_break_end_time1_m').val($(this).parents('th').find('.custom_break_end_time1_m').val());
			$('#custom_break_start_time2_h').val($(this).parents('th').find('.custom_break_start_time2_h').val());
			$('#custom_break_start_time2_m').val($(this).parents('th').find('.custom_break_start_time2_m').val());
			$('#custom_break_end_time2_h').val($(this).parents('th').find('.custom_break_end_time2_h').val());
			$('#custom_break_end_time2_m').val($(this).parents('th').find('.custom_break_end_time2_m').val());
			$('#custom_break_start_time3_h').val($(this).parents('th').find('.custom_break_start_time3_h').val());
			$('#custom_break_start_time3_m').val($(this).parents('th').find('.custom_break_start_time3_m').val());
			$('#custom_break_end_time3_h').val($(this).parents('th').find('.custom_break_end_time3_h').val());
			$('#custom_break_end_time3_m').val($(this).parents('th').find('.custom_break_end_time3_m').val());
			$('#custom_break_start_time4_h').val($(this).parents('th').find('.custom_break_start_time4_h').val());
			$('#custom_break_start_time4_m').val($(this).parents('th').find('.custom_break_start_time4_m').val());
			$('#custom_break_end_time4_h').val($(this).parents('th').find('.custom_break_end_time4_h').val());
			$('#custom_break_end_time4_m').val($(this).parents('th').find('.custom_break_end_time4_m').val());
			$('#custom_break_start_time5_h').val($(this).parents('th').find('.custom_break_start_time5_h').val());
			$('#custom_break_start_time5_m').val($(this).parents('th').find('.custom_break_start_time5_m').val());
			$('#custom_break_end_time5_h').val($(this).parents('th').find('.custom_break_end_time5_h').val());
			$('#custom_break_end_time5_m').val($(this).parents('th').find('.custom_break_end_time5_m').val());
			$('#custom_break_start_time6_h').val($(this).parents('th').find('.custom_break_start_time6_h').val());
			$('#custom_break_start_time6_m').val($(this).parents('th').find('.custom_break_start_time6_m').val());
			$('#custom_break_end_time6_h').val($(this).parents('th').find('.custom_break_end_time6_h').val());
			$('#custom_break_end_time6_m').val($(this).parents('th').find('.custom_break_end_time6_m').val());

			$('.modalTime').each(function() {
				var classId = $(this).attr('id');
				$('.time.'+classId).val($(this).val());
			});

		});

		$('#base_time_change_btn').on('click', function() {
			let day = $('#base_date').data('target_day');
			let startTimeH = $('#custom_start_time_h').val();
			let startTimeM = $('#custom_start_time_m').val();
			if (!startTimeH || !startTimeM) {
				alert('変更後の始業時間を正しく入力してください。');
				return false;
			}
			let endTimeH = $('#custom_end_time_h').val();
			let endTimeM = $('#custom_end_time_m').val();
			if (!endTimeH || !endTimeM) {
				alert('変更後の終業時間を正しく入力してください。');
				return false;
			}
			let pmStartTimeH = $('#custom_pm_start_time_h').val();
			let pmStartTimeM = $('#custom_pm_start_time_m').val();
			if (!pmStartTimeH || !pmStartTimeM) {
				alert('変更後のPM始業時間を正しく入力してください。');
				return false;
			}
			let amEndTimeH = $('#custom_am_end_time_h').val();
			let amEndTimeM = $('#custom_am_end_time_m').val();
			if (!amEndTimeH || !amEndTimeM) {
				alert('変更後のAM終業時間を正しく入力してください。');
				return false;
			}

			let breakStartTime1H = $('#custom_break_start_time1_h').val();
			let breakStartTime1M = $('#custom_break_start_time1_m').val();
			if ((breakStartTime1H && !breakStartTime1M) || (!breakStartTime1H && breakStartTime1M)) {
				alert('変更後の休憩時間1 開始時間を正しく入力してください。');
				return false;
			}
			let breakEndTime1H = $('#custom_break_end_time1_h').val();
			let breakEndTime1M = $('#custom_break_end_time1_m').val();
			if ((breakEndTime1H && !breakEndTime1M) || (!breakEndTime1H && breakEndTime1M)) {
				alert('変更後の休憩時間1 終了時間を正しく入力してください。');
				return false;
			}
			let breakStartTime2H = $('#custom_break_start_time2_h').val();
			let breakStartTime2M = $('#custom_break_start_time2_m').val();
			if ((breakStartTime2H && !breakStartTime2M) || (!breakStartTime2H && breakStartTime2M)) {
				alert('変更後の休憩時間2 開始時間を正しく入力してください。');
				return false;
			}
			let breakEndTime2H = $('#custom_break_end_time2_h').val();
			let breakEndTime2M = $('#custom_break_end_time2_m').val();
			if ((breakEndTime2H && !breakEndTime2M) || (!breakEndTime2H && breakEndTime2M)) {
				alert('変更後の休憩時間2 終了時間を正しく入力してください。');
				return false;
			}
			let breakStartTime3H = $('#custom_break_start_time3_h').val();
			let breakStartTime3M = $('#custom_break_start_time3_m').val();
			if ((breakStartTime3H && !breakStartTime3M) || (!breakStartTime3H && breakStartTime3M)) {
				alert('変更後の休憩時間3 開始時間を正しく入力してください。');
				return false;
			}
			let breakEndTime3H = $('#custom_break_end_time3_h').val();
			let breakEndTime3M = $('#custom_break_end_time3_m').val();
			if ((breakEndTime3H && !breakEndTime3M) || (!breakEndTime3H && breakEndTime3M)) {
				alert('変更後の休憩時間3 終了時間を正しく入力してください。');
				return false;
			}
			let breakStartTime4H = $('#custom_break_start_time4_h').val();
			let breakStartTime4M = $('#custom_break_start_time4_m').val();
			if ((breakStartTime4H && !breakStartTime4M) || (!breakStartTime4H && breakStartTime4M)) {
				alert('変更後の休憩時間4 開始時間を正しく入力してください。');
				return false;
			}
			let breakEndTime4H = $('#custom_break_end_time4_h').val();
			let breakEndTime4M = $('#custom_break_end_time4_m').val();
			if ((breakEndTime4H && !breakEndTime4M) || (!breakEndTime4H && breakEndTime4M)) {
				alert('変更後の休憩時間4 終了時間を正しく入力してください。');
				return false;
			}
			let breakStartTime5H = $('#custom_break_start_time5_h').val();
			let breakStartTime5M = $('#custom_break_start_time5_m').val();
			if ((breakStartTime5H && !breakStartTime5M) || (!breakStartTime5H && breakStartTime5M)) {
				alert('変更後の休憩時間5 開始時間を正しく入力してください。');
				return false;
			}
			let breakEndTime5H = $('#custom_break_end_time5_h').val();
			let breakEndTime5M = $('#custom_break_end_time5_m').val();
			if ((breakEndTime5H && !breakEndTime5M) || (!breakEndTime5H && breakEndTime5M)) {
				alert('変更後の休憩時間5 終了時間を正しく入力してください。');
				return false;
			}
			let breakStartTime6H = $('#custom_break_start_time6_h').val();
			let breakStartTime6M = $('#custom_break_start_time6_m').val();
			if ((breakStartTime6H && !breakStartTime6M) || (!breakStartTime6H && breakStartTime6M)) {
				alert('変更後の休憩時間6 開始時間を正しく入力してください。');
				return false;
			}
			
			let breakEndTime6H = $('#custom_break_end_time6_h').val();
			let breakEndTime6M = $('#custom_break_end_time6_m').val();
			if ((breakEndTime6H && !breakEndTime6M) || (!breakEndTime6H && breakEndTime6M)) {
				alert('変更後の休憩時間6 終了時間を正しく入力してください。');
				return false;
			}

			$('input[name="custom_start_time_h[' + day + ']"]').val(startTimeH);
			$('input[name="custom_start_time_m[' + day + ']"]').val(startTimeM);
			$('input[name="custom_end_time_h[' + day + ']"]').val(endTimeH);
			$('input[name="custom_end_time_m[' + day + ']"]').val(endTimeM);
			$('input[name="custom_pm_start_time_h[' + day + ']"]').val(pmStartTimeH);
			$('input[name="custom_pm_start_time_m[' + day + ']"]').val(pmStartTimeM);
			$('input[name="custom_am_end_time_h[' + day + ']"]').val(amEndTimeH);
			$('input[name="custom_am_end_time_m[' + day + ']"]').val(amEndTimeM);

			let startTime = startTimeH ? zeroPadding(startTimeH, 2) + ':' + zeroPadding(startTimeM, 2) : '';
			let endTime = endTimeH ? zeroPadding(endTimeH, 2) + ':' + zeroPadding(endTimeM, 2) : '';
			let pmStartTime = pmStartTimeH ? zeroPadding(pmStartTimeH, 2) + ':' + zeroPadding(pmStartTimeM, 2) : '';
			let amEndTime = amEndTimeH ? zeroPadding(amEndTimeH, 2) + ':' + zeroPadding(amEndTimeM, 2) : '';

			$('input[name="custom_break_start_time1_h[' + day + ']"]').val(breakStartTime1H);
			$('input[name="custom_break_start_time1_m[' + day + ']"]').val(breakStartTime1M);
			$('input[name="custom_break_end_time1_h[' + day + ']"]').val(breakEndTime1H);
			$('input[name="custom_break_end_time1_m[' + day + ']"]').val(breakEndTime1M);
			$('input[name="custom_break_start_time2_h[' + day + ']"]').val(breakStartTime2H);
			$('input[name="custom_break_start_time2_m[' + day + ']"]').val(breakStartTime2M);
			$('input[name="custom_break_end_time2_h[' + day + ']"]').val(breakEndTime2H);
			$('input[name="custom_break_end_time2_m[' + day + ']"]').val(breakEndTime2M);
			$('input[name="custom_break_start_time3_h[' + day + ']"]').val(breakStartTime3H);
			$('input[name="custom_break_start_time3_m[' + day + ']"]').val(breakStartTime3M);
			$('input[name="custom_break_end_time3_h[' + day + ']"]').val(breakEndTime3H);
			$('input[name="custom_break_end_time3_m[' + day + ']"]').val(breakEndTime3M);
			$('input[name="custom_break_start_time4_h[' + day + ']"]').val(breakStartTime4H);
			$('input[name="custom_break_start_time4_m[' + day + ']"]').val(breakStartTime4M);
			$('input[name="custom_break_end_time4_h[' + day + ']"]').val(breakEndTime4H);
			$('input[name="custom_break_end_time4_m[' + day + ']"]').val(breakEndTime4M);
			$('input[name="custom_break_start_time5_h[' + day + ']"]').val(breakStartTime5H);
			$('input[name="custom_break_start_time5_m[' + day + ']"]').val(breakStartTime5M);
			$('input[name="custom_break_end_time5_h[' + day + ']"]').val(breakEndTime5H);
			$('input[name="custom_break_end_time5_m[' + day + ']"]').val(breakEndTime5M);
			$('input[name="custom_break_start_time6_h[' + day + ']"]').val(breakStartTime6H);
			$('input[name="custom_break_start_time6_m[' + day + ']"]').val(breakStartTime6M);
			$('input[name="custom_break_end_time6_h[' + day + ']"]').val(breakEndTime6H);
			$('input[name="custom_break_end_time6_m[' + day + ']"]').val(breakEndTime6M);

			let breakStartTime1 = breakStartTime1H ? zeroPadding(breakStartTime1H, 2) + ':' + zeroPadding(breakStartTime1M, 2) : '';
			let breakEndTime1 = breakEndTime1H ? zeroPadding(breakEndTime1H, 2) + ':' + zeroPadding(breakEndTime1M, 2) : '';
			let breakStartTime2 = breakStartTime2H ? zeroPadding(breakStartTime2H, 2) + ':' + zeroPadding(breakStartTime2M, 2) : '';
			let breakEndTime2 = breakEndTime2H ? zeroPadding(breakEndTime2H, 2) + ':' + zeroPadding(breakEndTime2M, 2) : '';
			let breakStartTime3 = breakStartTime3H ? zeroPadding(breakStartTime3H, 2) + ':' + zeroPadding(breakStartTime3M, 2) : '';
			let breakEndTime3 = breakEndTime3H ? zeroPadding(breakEndTime3H, 2) + ':' + zeroPadding(breakEndTime3M, 2) : '';
			let breakStartTime4 = breakStartTime4H ? zeroPadding(breakStartTime4H, 2) + ':' + zeroPadding(breakStartTime4M, 2) : '';
			let breakEndTime4 = breakEndTime4H ? zeroPadding(breakEndTime4H, 2) + ':' + zeroPadding(breakEndTime4M, 2) : '';
			let breakStartTime5 = breakStartTime5H ? zeroPadding(breakStartTime5H, 2) + ':' + zeroPadding(breakStartTime5M, 2) : '';
			let breakEndTime5 = breakEndTime5H ? zeroPadding(breakEndTime5H, 2) + ':' + zeroPadding(breakEndTime5M, 2) : '';
			let breakStartTime6 = breakStartTime6H ? zeroPadding(breakStartTime6H, 2) + ':' + zeroPadding(breakStartTime6M, 2) : '';
			let breakEndTime6 = breakEndTime6H ? zeroPadding(breakEndTime6H, 2) + ':' + zeroPadding(breakEndTime6M, 2) : '';

			let isChange = (startTime != $('input[name="day[' + day + ']"]').data('start_time'))
				|| (endTime != $('input[name="day[' + day + ']"]').data('end_time'))
				|| (pmStartTime != $('input[name="day[' + day + ']"]').data('pm_start_time'))
				|| (amEndTime != $('input[name="day[' + day + ']"]').data('am_end_time'))
				|| (breakStartTime1 != $('input[name="day[' + day + ']"]').data('break_start_time1'))
				|| (breakEndTime1 != $('input[name="day[' + day + ']"]').data('break_end_time1'))
				|| (breakStartTime2 != $('input[name="day[' + day + ']"]').data('break_start_time2'))
				|| (breakEndTime2 != $('input[name="day[' + day + ']"]').data('break_end_time2'))
				|| (breakStartTime3 != $('input[name="day[' + day + ']"]').data('break_start_time3'))
				|| (breakEndTime3 != $('input[name="day[' + day + ']"]').data('break_end_time3'))
				|| (breakStartTime4 != $('input[name="day[' + day + ']"]').data('break_start_time4'))
				|| (breakEndTime4 != $('input[name="day[' + day + ']"]').data('break_end_time4'))
				|| (breakStartTime5 != $('input[name="day[' + day + ']"]').data('break_start_time5'))
				|| (breakEndTime5 != $('input[name="day[' + day + ']"]').data('break_end_time5'))
				|| (breakStartTime6 != $('input[name="day[' + day + ']"]').data('break_start_time6'))
				|| (breakEndTime6 != $('input[name="day[' + day + ']"]').data('break_end_time6'));

			$('input[name="custom[' + day + ']"]').val(isChange ? '1' : '0');

			if (isChange) {
				$('#custom-'+day).addClass('changed');
			} else {
				$('#custom-'+day).removeClass('changed');
			}

			M.Modal.getInstance($("#modal")).close();
		});

		$('.modal-trigger.note').on('click', function() {
			$noteDay = $(this).data('note_day');
			$('#note_date').text($(this).data('note_date'));
			$('#noteModal').val($('#note'+$noteDay).val());
		});

		$('#note_register').on('click', function() {
			if ($('#noteModal').val().length>30) {
				alert('備考は３０文字以内で入力してください。（入力文字数：'+$('#noteModal').val().length+'）');
				return false;
			}
			$('#note_text'+$noteDay).text($('#noteModal').val());
			$('#note'+$noteDay).text($('#noteModal').val());
			$('#noteModal').val('');
			M.Modal.getInstance($("#modal-note")).close();
		});
		
		$('.clearBtn').on('click', function() {
			$('#timeChange').find("input:not([readonly]), select, textarea").not(":button, :submit, :reset").val("").prop("checked", false).prop("selected", false);
		});

		function zeroPadding(num,length){
		    return ('0000000000' + num).slice(-length);
		}
		$('.entry').on('click', function() {
				let day = $(this).data('target_day');
				let ym = $('#ym-select').val();
				let url = "{{$urls[0].'?ym='}}" + ym + "&day=" + day;
				$(this).attr("href", url);
		});
		$('.today').on('click', function() {
			let year = new Date().getFullYear();
			let month = new Date().getMonth() + 1;
			let day = new Date().getDate();
			let ym = year + ( '00' + month ).slice( -2 );
			let url = "{{$urls[0].'?ym='}}" + ym + "&day=" + day;
			$(this).attr("href", url);
		});

		</script>
		<!--scripts end-->

	</body>
</html>

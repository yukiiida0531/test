<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>入金予定一覧 | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
	<style type="text/css">
		<!--
		.searchResult .searchResultContents>table>tbody>tr:hover {
			background-color: #ddffff;
		}

		.searchResult {
			margin-right: 10px;
		}

		.searchResult .searchResultContents>table>thead>tr>th {
			white-space: nowrap;
		}

		.searchResult .searchResultContents>table>tbody>tr>th {
			white-space: nowrap;
		}

		.searchResult .searchResultContents>table>tbody>tr>td> {
			padding-left: 1px;
			padding-right: 1px;
			max-width: 180px;
		}

		.searchResult .searchResultContents>table>tbody>tr>td>a {
			background-color: initial;
			color: #659AE1;
			font-weight: noraml;
		}

		input:read-only {
			border: none !important;
		}

		.tr-selected {
			background-color: #e0ffe0;
		}

		.haspassed {
			background-color: #fff352;
		}

		.readonly {
			color: gray !important;
		}

		.td-onfocus {
			background-color: #ffffd6;
		}

		.notdepositedcolor {
			color: red;
		}

		/* .searchResult .searchResultHeader {
			position: -webkit-sticky;
			position: sticky;
			top:0px;
			background-color: #fff;
			z-index: 3;
		} */
		.sticky_table thead th {
			/* 縦スクロール時に固定する */
			position: -webkit-sticky;
			position: sticky;
			top: 2px;
			/* tbody内のセルより手前に表示する */
			z-index: 1;
			background-color: #E4E4E4;
		}

		.sticky_table thead th:nth-child(-n + 3) {
			/* 横スクロール時に固定する */
			position: -webkit-sticky;
			position: sticky;
			background-color: #E4E4E4;
		}

		.sticky_table tbody th:nth-child(-n + 3) {
			/* 横スクロール時に固定する */
			position: -webkit-sticky;
			position: sticky;
			background-color: #f5f5f5;
			font-family: 游ゴシック体, YuGothic, 游ゴシック, "Yu Gothic", メイリオ, sans-serif;
			font-weight: 500;
		}
		.sticky_table thead th:nth-child(1) {left:  0px;}
		.sticky_table thead th:nth-child(2) {left: 50px;}
		.sticky_table thead th:nth-child(3) {left: 160px;}
		.sticky_table tbody th:nth-child(1) {left:  0px;}
		.sticky_table tbody th:nth-child(2) {left: 50px;}
		.sticky_table tbody th:nth-child(3) {left: 160px;}

		.sticky_table thead th:nth-child(-n + 3) {
			/* ヘッダー行内の他のセルより手前に表示する */
			z-index: 2;
		}

		.datepicker-table th {
			/* カレンダー補正 */
			background-color: #fff !important;
			font-weight: 700 !important;
		}

		/* ボタン固定 */
		.fixedbutton {
			position: fixed;
			right: 20px;
			bottom: 30px;
			transition: 1s;
			opacity: 0.8;
			z-index: 3;
			display: -webkit-box;
			display: -ms-flexbox;
			display: flex;
			-webkit-box-align: center;
			-ms-flex-align: center;
			align-items: center;
			padding: 5px;
			background-color: #f3f3f3;
		}

		.fixedbutton:hover {
			opacity: 1;
		}
		label {
			/* margin-right:5px !important; */
			/* width:150px !important; */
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
								<span class="breadcrumb">入金予定一覧</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->

				<!--searchPrd start-->
				<div class="searchPrd">
					<div class="title">入金予定一覧</div>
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
					@if (session('status'))
					<div style="padding:1em;border:solid 1px #c0c0c0;background-color:#ffffff">
						<div style="text-align: center; color: #6BC240;font-weight:bold;font-size: 14px">{{session('status')}}</div>
					</div>
					@endif
					@php $detailCount = 0; @endphp

					<form method="get" action="{{url('/proj/depositlist')}}" class="serchForm" id="form">
						<!--contents start-->
						<div class="contents">

							<!--item start-->
							<div class="item">
								<label>売上会社</label>
								<select class="browser-default" name="group_company" id="group_company">
									<option value="" selected>選択してください。</option>
									@foreach($groupCompanies as $groupCompany)
									<option value="{{$groupCompany->id}}" @if(old('group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label for="project_id">コード</label>
									<input placeholder="20P0001-01" id="project_id" type="text" class="validate" name="project_id" value="{{old('project_id')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label for="company_name">取引先名</label>
									<input placeholder="株式会社〇〇〇〇" id="company_name" type="text" class="validate long" name="company_name" value="{{old('company_name')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label for="">入金予定日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="planned_deposit_date1" value="{{old('planned_deposit_date1')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="planned_deposit_date2" value="{{old('planned_deposit_date2')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label class="long">振込先（予定）</label>
								<select class="browser-default" name="transfer_to">
									<option value="" selected>選択してください。</option>
									@foreach(config('common.transfer_to') as $index => $value)
									@if(in_array($value['display_type'],[0,1]))
									<option value="{{$index}}" @if(isset(old('transfer_to')[0]) && old('transfer_to')==strval($index)) selected @endif>{{$value['short_name']}}</option>
									@endif
									@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label class="long">振込先（実績）</label>
								<select class="browser-default" name="actual_transfer_to">
									<option value="" selected>選択してください。</option>
									@foreach(config('common.transfer_to') as $index => $value)
									<option value="{{$index}}" @if(isset(old('actual_transfer_to')[0]) && old('actual_transfer_to')==strval($index)) selected @endif>{{$value['short_name']}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
							<label class="long">請求状態</label>
								<div class="checkbox">
								@foreach(config('common.billStatus') as $index => $value)
									<label style="margin-right:10px">
										<input type="checkbox" class="filled-in" name="bill_status[]" value="{{$index}}" @if (null!==old('bill_status')) @if(in_array($index,old('bill_status'))) checked="checked" @endif @endif>
										<span>{{$value}}</span>
									</label>
								@endforeach
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label>計上済</label>
								<select class="browser-default" name="accounted_status">
									<option value="" selected>選択してください。</option>
									@foreach(config('common.accountedStatus') as $index => $value)
									<option value="{{$index}}" @if(isset(old('accounted_status')[0]) && old('accounted_status')[0]==strval($index)) selected @endif>{{$value}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label for="">請求日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="billing_date1" value="{{old('billing_date1')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="billing_date2" value="{{old('billing_date2')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label for="">入金日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="deposit_date1" value="{{old('deposit_date1')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text"class="date-format" name="deposit_date2" value="{{old('deposit_date2')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label>請求日と入金日の関係</label>
								<select class="browser-default" name="deposit_condition" style="min-width:400px">
								<option value="0" @if(old('deposit_condition')==0)selected @endif>請求日の日付範囲　かつ　入金日の日付範囲（AND条件）</option>
								<option value="1" @if(old('deposit_condition')==1)selected @endif>請求日の日付範囲　または　入金日の日付範囲（OR条件）</option>
								</select>
								<span style="font-size:13px">※請求日と入金日の両方を指定した場合に有効</span>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label for="">請求合計(税込)</label>
									<input type="text" class="numeric validate" name="billing_price1" value="{{old('billing_price1')}}">
									<span>～</span>
									<input type="text" class="numeric validate" name="billing_price2" value="{{old('billing_price2')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="note">送付用データ基準年月</label>
										<select class="browser-default mobileSelect" id="base-ym" name="base-ym">
										<option value="" selected>選択してください。</option>
										@foreach($yms as $index => $value)
										<option value="{{$index}}" @if(old('base-ym')==$index) selected @endif>{{$value}}</option>
										@endforeach
									</select>
									</div>
								</div>
								<!--item end-->

							<!--hiddenArea start-->
							<div class="hiddenArea{{$extraSearch ? ' openArea' : ''}}">

								<!--item start-->
								<div class="item">
									<label class="long">部門</label>
									<select class="browser-default" name="dept_id">
										<option value="" selected>選択してください。</option>
										@foreach($depts as $dept)
										<option value="{{$dept->id}}" @if(old('dept_id')==$dept->id) selected @endif>{{$dept->name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="subject">件名</label>
										<input placeholder="〇〇〇〇アプリ開発" id="subject" type="text" class="validate long" name="subject" value="{{old('subject')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="billing_number">請求コード</label>
										<input placeholder="20P0001-01-01" id="billing_number" type="text" class="validate" name="billing_number" value="{{old('billing_number')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>責任者</label>
									<select id="representative_select" class="browser-default select_search" name="representative_id">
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
									<label>請求担当者</label>
									<select id="billing_select" class="browser-default select_search" name="billing_pic">
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>担当者名</label>
									<select id="pic_select" class="browser-default select_search" name="pic">
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="note">コメント</label>
										<input id="note" type="text" class="validate long" name="deposit_note" value="{{old('deposit_note')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="note">備考</label>
										<input id="note" type="text" class="validate long" name="note" value="{{old('note')}}">
									</div>
								</div>
								<!--item end-->


								<input type="hidden" name="extra_search" value="{{$extraSearch ? '1' : '0'}}">

							</div>
							<!--hiddenArea end-->

							<!--more start-->
							<div class="more{{$extraSearch ? ' open' : ''}}">
								<a href="javascript:void(0)">もっと詳しく<img src="{{asset('img/icon_toggle_arrow_double.svg')}}" alt=""></a>
							</div>
							<!--more end-->

						</div>
						<!--contents end-->

						<!--btnArea start-->
						<div class="btnArea">
						<button type="button" class="submit waves-effect waves-light" id="submit-button">検索</button>
						<button type="button" class="submit waves-effect waves-light" id="keiribank-button">送付用データ作成</button>
							<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
						</div>
						<!--btnArea end-->

						<input type="hidden" id="old_representative_id" name="old_representative_id" value="{{old('old_representative_id')}}">
						<input type="hidden" id="old_billing_pic" name="old_billing_pic" value="{{old('old_billing_pic')}}">
						<input type="hidden" id="old_pic" name="old_pic" value="{{old('old_pic')}}">
					</form>

				</div>
				<!--searchPrd end-->

				<!--searchResult start-->
				<div class="searchResult" id="start">

					<!--searchResultHeader start-->
					<div class="searchResultHeader">

						<!--leftContents start-->
						@php $total = count($projectDetails)>0 ? $projectDetails->total() : 0; @endphp
						<div class="leftContents">
							<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
							<div class="resultPagination">
								@if(count($projectDetails)>0) {{$projectDetails->appends(request()->input())->links()}} @endif
							</div>
						</div>
						<!--leftContents end-->

						@if($total>0)

						<form method="post" action="{{url('/proj/depositlist')}}" class="updateForm" id="form-update">
							@csrf
							@method('PATCH')
							<input type="hidden" name="mode" id="mode" value="">

							<!--rightContents start-->
							<div class="rightContents btnArea fixedbutton">
								@can('write')
								<a href="" class="waves-effect waves-light" id="copy">入金予定コピー</a>
								<a href="" class="waves-effect waves-light" id="update">　更　新　</a>&nbsp;&nbsp;
								<select id="select_status" class="waves-effect waves-light" name="select_status" style="width:150px;background-color:#eeeeee;height:100%;font-size:13px">
									<option value="">選択してください。</option>
									@foreach(config('common.billStatus') as $index => $value)
									@if ($index>1)
									<option value="B{{$index}}">{{$value}}</option>
									@endif
									@endforeach
									<option value="">----</option>
									@foreach(config('common.accountedStatus') as $index => $value)
									<option value="A{{$index}}">{{$value}}</option>
									@endforeach
								</select>
								<a href="{{url('/proj/depositlist')}}" class="waves-effect waves-light" id="batch">選択した状態で更新</a>
								<a href="{{url('/proj/depositlist')}}" class="waves-effect waves-light" id="createcarryover">繰越データ作成</a>
								<a href="{{url('/proj/depositlist')}}" class="waves-effect waves-light" id="deletecarryover">繰越データ削除</a>
								@endcan
								<a href="{{url('/proj/depositlist/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
<!--
								<a href="{{url('/proj/depositlist/exportkeiribank?').http_build_query(request()->query())}}" class="waves-effect waves-light" id="export-keiribank-button"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">送付用データ</a>
-->
								</div>
							<!--rightContents end-->
							@endif
					</div>
					<!--searchResultHeader end-->

					@if($total>0)

					<!--searchResultContents start-->
					<div class="searchResultContents sticky_table">
						<table class="highlight fullwidth">
							<thead>
								<tr class="centered">
									<th style="padding:0px;width:50px">
										<div class="checkbox">
											<label>
												<input type="checkbox" class="filled-in" id="check_all" style="height:50%">
												<span></span>
											</label>
										</div>
									</th>
									<th>請求コード</th>
									<th>受注先</th>
									<th>件名</th>
									<th>進捗</th>
									<th>責任者</th>
									<th>担当者</th>
									<th>開始日</th>
									<th>検収予定日</th>
									<th>請求合計<br>（税込）</th>
									<th>状態</th>
									<th>計上済</th>
									<th>請求日</th>
									<th>入金予定日</th>
									<th>入金日</th>
									<th>入金額</th>
									<th>手数料</th>
									<th>振込先</th>
									<th>入金残<br>（消込残）</th>
									<th>コメント</th>
								</tr>
							</thead>
							<tbody id="check_body">
								@php
								$lastKey = ""; // 合計ブレイクキー //
								$companyTotal = 0; // 取引先合計 //
								$currentIndex = 0; // 一覧行番号 //
								@endphp
								@foreach ($projectDetails as $detail)
								@php // 現在処理行のキー（グループ会社コード＋取引先コード） //
								$currentKey = $detail->project->group_company_id.$detail->project->company_id;
								$inputRow = substr($detail->bill_status,0,1)>1 ? 'inputRow' : '';
								$carryOver = $detail->parent_id!='' ? 'carryover' : '';
								$readonly = substr($detail->bill_status,0,1)>1&&$detail->bill_status!=31 ? "" : "readonly" ;
								$display = isset($detail->deposit_date) ? '' : 'none' ;
								$haspassed = isset($detail->planned_deposit_date)&&$detail->planned_deposit_date < date('Y-m-d')&&$detail->deposit_date=='' ? 'haspassed' : '' ;
									@endphp
									@if ($detail->child_id!="")
									@php $readonly = "readonly"; @endphp
									@endif
									@if (!is_null($detail->parent_id)&&in_array($detail->bill_status,[2,21]))
									@php $planned_deposit_date_readony = ''; $planned_deposit_date_tabindex = ''; @endphp
									@else
									@php $planned_deposit_date_readony = 'readonly';$planned_deposit_date_tabindex = '-1'; @endphp
									@endif

									@if($currentKey!=$lastKey&&$lastKey!="" )
									<!-- 取引先合計 -->
									<tr bgcolor="#eeeeee">
										<td colspan=3 bgcolor="white"></td>
										<td colspan=6 style="text-align:right">{{$lastCompany}}合計</td>
										<td class="alignRight">
											@php $companyTotalComma = isset($companyTotal) ? number_format($companyTotal) : ""; @endphp
											{{$companyTotalComma}}
										</td>
										<td colspan=10>
										</td>
									</tr>
									@php $companyTotal=0;@endphp
									@endif

									<tr id="rowno{{$currentIndex}}" class="{{$inputRow}} {{$carryOver}}" {{$readonly}} style="line-height:1px;">
										<th class="condition_check{{$currentIndex}}">
											@if(substr($detail->bill_status,0,1)>1)
											<div class="checkbox">
												<label>
													<input type="checkbox" class="filled-in condition_check{{$currentIndex}}" name="condition_check[]" id="condition_check{{$currentIndex}}">
													<span></span>
												</label>
											</div>
											<input type="hidden" name="condition_check_val[]" id="condition_check_val{{$currentIndex}}">
											<input type="hidden" name="id[]" value="{{$detail->id}}" id="id{{$currentIndex}}">
											<input type="hidden" name="parent_id[]" value="{{$detail->parent_id}}" id="parent_id{{$currentIndex}}">
											<input type="hidden" name="child_id[]" value="{{$detail->child_id}}" id="child_id{{$currentIndex}}">
											@endif
										</th>

										<th>{{$detail->projectBill->full_bill_number}}</th>
										<th class="alignLeft">
										@isset($detail->client_abbreviation) {{$detail->client_abbreviation}}
										@else {{$detail->project->company->abbreviation}}
										@endisset
										</th>
										@php $lastCompany=$detail->project->company->abbreviation; @endphp
										<td class="alignLeft" style="padding-left:0"><a href="{{url('/proj/projects/'.$detail->project_id.'/'.$detail->detail_number.'/edit')}}">{{$detail->subject}}</a></td>
										<td>{{config('common.progress')[$detail->progress]}}</td>
										<td>{{$detail->representative->nickname}}</td>
										<td>{{$detail->getPics()}}</td>
										<td>{{$detail->started_date}}</td>
										<td>{{$detail->acceptance_date}}</td>
										<td class="alignRight">
											@php
											$billingTotal = $detail->projectBill->billing_price + $detail->projectBill->tax;
											$companyTotal += $billingTotal;
											$billingTotalComma = isset($billingTotal) ? number_format($billingTotal) : "";
											@endphp
											@if($detail->project->bill_type==0) ー @else {{$billingTotalComma}} @endif
											@if(substr($detail->bill_status,0,1)>1)
											<input type="hidden" class="billing_total" name="billing_total[]" id="billing_total{{$currentIndex}}" value="{{$billingTotal}}">
											@endif
										</td>
										<td>
											{{config('common.billStatus')[$detail->bill_status]}}
											@if(substr($detail->bill_status,0,1)>1)
											<input type="hidden" name="bill_status[]" id="bill_status{{$currentIndex}}" value="{{$detail->bill_status}}">
											@endif
										</td>
										<td>
											@if($detail->accounted_status==1)
											レ
											@endif
											<input type="hidden" name="accounted_status[]" id="accounted_status{{$currentIndex}}" value="{{$detail->accounted_status}}">
										</td>
										<td>{{$detail->projectBill->billing_date}}</td>

										<td class="planned_deposit_date {{$haspassed}}">
											@if(substr($detail->bill_status,0,1)>1)
											<div class="input-field">
												<div class="pickerBox">
													<div class="pickerBoxWrap">
														<input type="text" class="date-picker date-format planned_deposit_date" name="planned_deposit_date[]" value="{{$detail->planned_deposit_date}}" id="planned_deposit_date{{$currentIndex}}" {{$planned_deposit_date_readony}} tabindex="{{$planned_deposit_date_tabindex}}" style="width:75px;margin:0;line-height:0px;font-size:13px;height:100%;">
														@if(!is_null($detail->parent_id)&&in_array($detail->bill_status,[2,21]))
														<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
														@endif
													</div>
												</div>
											</div>
											@else
											{{$detail->planned_deposit_date}}
											@endif
										</td>
										<td class="deposit_date{{$currentIndex}}" style="padding-right:16px;">
											@if(substr($detail->bill_status,0,1)>1)
											<div class="input-field">
												<div class="pickerBox">
													<div class="pickerBoxWrap">
														<input type="text" class="date-picker date-format deposit_date" name="deposit_date[]" value="{{$detail->deposit_date}}" id="deposit_date{{$currentIndex}}" {{$readonly}} @if ($readonly=="readonly" ) tabindex="-1" @endif style=";width:75px;margin:0;padding:0;line-height:1;font-size:13px;;height:100%">
														<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
													</div>
												</div>
											</div>
											@else
											{{$detail->deposit_date}}
											@endif
										</td>
										<td class="alignRight deposit_price{{$currentIndex}}">
											@php
											$depositPrice = $detail->deposit_price;
											$depositPriceComma = isset($depositPrice) ? number_format($depositPrice) : "";
											@endphp
											@if(substr($detail->bill_status,0,1)>1)
											<div class="">
												<input type="text" class="comma deposit_price" name="deposit_price[]" value="{{$depositPriceComma}}" id="deposit_price{{$currentIndex}}" {{$readonly}} maxlength="12" @if ($readonly=="readonly" ) tabindex="-1" @endif style="text-align:right;width:80px;margin:0;padding:0;line-height:1;font-size:13px;height:100%">
											</div>
											@else
											{{$depositPriceComma}}
											@endif

										</td>
										<td class="alignRight handling_fee{{$currentIndex}}">
											@if(substr($detail->bill_status,0,1)>1)
											@php
											$handlingFee = $detail->handling_fee;
											$handlingFeeComma = isset($handlingFee) ? number_format($handlingFee) : "";
											@endphp
											<div class="input-field">
												<input type="text" class="comma handling_fee" name="handling_fee[]" id="handling_fee{{$currentIndex}}" value="{{$handlingFeeComma}}" {{$readonly}} maxlength="12" @if ($readonly=="readonly" ) tabindex="-1" @endif style="text-align:right;width:80px;margin:0;padding:0;line-height:1;font-size:13px;height:100%">
											</div>
											@endif
										</td>
										<td class="select_box actual_transfer_to{{$currentIndex}}" style="padding-left:0px;">
											<select class="browser-default" name="actual_transfer_to[]" id="actual_transfer_to{{$currentIndex}}" {{$readonly}} 
											@if ($readonly=="readonly" ) tabindex="-1" @endif 
											@if(substr($detail->bill_status,0,1)==1) disabled @endif style="width:110px;height:100%;">
												@php $transferList = ""; $listCount=0; $listIndex=0; @endphp
												@foreach(config('common.transfer_to') as $index => $value)
													@if(in_array($index, explode(',', $detail->transfer_to)))
														@php
															$transferList == "" ? $comma="" : $comma=",";
															$transferList = $transferList.$comma.$value['bind_name'];
															$listCount ++;
															$listIndex = $index;
														@endphp
													@endif
												@endforeach
												@if(!empty($detail->actual_transfer_to))
													@php $listCount=0; $listIndex=0; @endphp
													@foreach(config('common.transfer_to') as $index => $value)
														@if($index==$detail->actual_transfer_to)
															@php
															$listCount ++;
															$listIndex = $index;
															@endphp
														@endif
													@endforeach
												@endif

												@if(($listCount>1)&&(!in_array($detail->bill_status,[3,31])))
													<option value="">{{$transferList}}</option>
													<option value="">--選択してください--</option>
												@endif
												@foreach(config('common.transfer_to') as $index => $value)
													<option value="{{$index}}" @if(($index==$listIndex)&&($listCount==1)) selected @elseif($readonly) disabled @endif>{{$value['short_name']}}</option>
												@endforeach
											</select>
										</td>
										<td class="alignRight" style="width:80px">
											@if ($detail->bill_status>1)
											@if (!is_null($detail->deposit_price))
											@php
												if (!empty($detail->actual_transfer_to)&&$detail->actual_transfer_to=='30'&&$detail->deposit_price==0&&$detail->handling_fee>0) {
													$notDeposited = ($detail->projectBill->billing_price + $detail->projectBill->tax);
												} else {
													$notDeposited = ($detail->projectBill->billing_price + $detail->projectBill->tax) - $detail->deposit_price - ($detail->handling_fee);
												}
											$notDepositedComma = isset($notDeposited) ? number_format($notDeposited) : "";
											$notDepositedColor = $notDeposited>0 ? "notdepositedcolor" : "" ;
											@endphp
											@else
											@php $notDeposited = ""; $notDepositedComma = "" ; $notDepositedColor = "" ;@endphp
											@endif
											<input type="text" readonly tabindex="-1" class="not_deposited {{$notDepositedColor}}" name="not_deposited[]" id="not_deposited{{$currentIndex}}" value="{{$notDepositedComma}}" style="text-align:right;width:80px;margin:0;padding:0 4px 0 0;border:none;line-height:1;font-size:13px;height:100%">
											@if ($detail->child_id!="")
											@php $childId = $detail->child_id; $childDepositPrice = 0; @endphp
											@while ($childId!="")
											@php
											$childDepositPrice += intval($detail->getprojectdetail($childId)->deposit_price);
											$childDepositPrice += intval($detail->getprojectdetail($childId)->handling_fee);
											$childId = $detail->getprojectdetail($childId)->child_id;
											@endphp
											@endwhile
											@php
											$childNotDeposited = number_format((float)$notDeposited - $childDepositPrice);
											@endphp
											<br><input type="text" class="{{$notDepositedColor}}" readonly tabindex="-1" value="({{$childNotDeposited}})" style="text-align:right;width:80px;margin:0;padding:0;border:none;line-height:1;font-size:13px;height:100%">
											@endif
											@endif
										</td>
										<td class="alignLeft">
											@if(substr($detail->bill_status,0,1)>1)
												<input type="text" class="" name="deposit_note[]" value="{{$detail->deposit_note}}" id="deposit_note{{$currentIndex}}" {{$readonly}} maxlength="64" @if ($readonly=="readonly" ) tabindex="-1" @endif style="text-align:left;width:150px;margin:0;padding:0;line-height:1;font-size:13px;height:100%">
											@else
												{{$detail->deposit_note}}
											@endif
										</td>
									</tr>
									@php
									$lastKey = $detail->project->group_company_id.$detail->project->company_id;
									$currentIndex ++;
									@endphp
									@endforeach
									<!-- 取引先合計 -->
									<tr bgcolor="#eeeeee">
										<td colspan=3 bgcolor="white"></td>
										<td colspan=6 style="text-align:right">{{$lastCompany}}合計</td>
										<td class="alignRight">
											@php $companyTotalComma = isset($companyTotal) ? number_format($companyTotal) : ""; @endphp
											{{$companyTotalComma}}
										</td>
										<td colspan=10 style="text-align:left;color:orange">
											@if ($projectDetails->hasMorePages())
											※ページ最終行の請求合計には、次ページの明細の請求金額は含まれていません。
											@endif
										</td>
									</tr>
									@php $companyTotal=0;$detailCount=$currentIndex-1;@endphp
							</tbody>
						</table>
					</div>
					<!--searchResultContents end-->

					</form>
					<!--searchResultHeader start-->
					<div class="searchResultFooter">
						<!--leftContents start-->
						<div class="leftContents">
							<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
							<div class="resultPagination">
								@if(count($projectDetails)>0) {{$projectDetails->appends(request()->input())->links()}} @endif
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
	<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
	<script src="{{asset('js/select2.min.js')}}"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
	<script type="text/javascript">
		var isLoad = true;
		$(function() {
			$(window).on('load', function() {
				var n = window.location.href.slice(window.location.href.indexOf('?') + 4);
				var p = $("#start").offset().top;
    			$('html,body').animate({ scrollTop: 2000 }, 'slow');
				return false;

			});
		});

		// 「入金予定コピー」クリック
		$('#copy').on('click', function() {
			event.preventDefault();

			if (confirm('チェックした明細の入金予定日と請求合計を入金日、入金額にコピーします。\nよろしいですか？')) {
				var $j = '<?php echo ($detailCount); ?>';
				var checkOK = false;
				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;
					if ($('#condition_check' + $i).prop("checked") == true) {
						checkOK = true;
						break;
					}
				}
				if (!checkOK) {
					alert('明細がチェックされていません。');
					exit;
				}

				for ($i = 0; $i <= $j; $i++) {
					if ($('#condition_check' + $i).prop("checked") == true) {
						if ($('#planned_deposit_date' + $i).val() != '') {
							if ($('#deposit_date' + $i).val() == '') {
								$('#deposit_date' + $i).val($('#planned_deposit_date' + $i).val());
							}
							if ($('#deposit_price' + $i).val() == '') {
								$('#deposit_price' + $i).val(addComma($('#billing_total' + $i).val()));
								$('#handling_fee' + $i).val(0);
								$('#not_deposited' + $i).val(0);
							}
						}
					}
				}
			}
		});
		// 「更新」クリック
		$('#update').on('click', function() {
			event.preventDefault();
			if (confirm('更新します。よろしいですか？')) {
				var $j = '<?php echo ($detailCount); ?>';
				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;

					if (!$('#planned_deposit_date' + $i).val()) {
						alert('入金予定日を入力してください。' + '（' + ($i + 1) + '行目）');
						$('#planned_deposit_date' + $i).focus();
						$('#planned_deposit_date' + $i).select();
						exit;
					} else if (!isDate($('#planned_deposit_date' + $i).val())) {
						alert('入金予定日に正しい日付を入力してください。' + '（' + ($i + 1) + '行目）');
						$('#planned_deposit_date' + $i).focus();
						$('#planned_deposit_date' + $i).select();
						exit;
					}
					if ($('#deposit_date' + $i).val()) {
						if (!isDate($('#deposit_date' + $i).val())) {
							alert('入金日に正しい日付を入力してください。' + '（' + ($i + 1) + '行目）');
							$('#deposit_date' + $i).focus();
							$('#deposit_date' + $i).select();
							exit;
						}
						if (!$('#deposit_price' + $i).val()) {
							alert('入金額を入力してください。' + '（' + ($i + 1) + '行目）');
							$('#deposit_price' + $i).focus();
							$('#deposit_price' + $i).select();
							exit;
						}
						if (!$.isNumeric(delComma($('#deposit_price' + $i).val()))) {
							alert('入金額は数値を入力してください。' + '（' + ($i + 1) + '行目）');
							$('#deposit_price' + $i).focus();
							$('#deposit_price' + $i).select();
							exit;
						}
						if (delComma($('#deposit_price' + $i).val()) < 0) {
							alert('入金額にマイナスは入力できません。' + '（' + ($i + 1) + '行目）');
							$('#deposit_price' + $i).focus();
							$('#deposit_price' + $i).select();
							exit;
						}
						if (Number(delComma($('#deposit_price' + $i).val())) > Number($('#billing_total' + $i).val())) {
							alert('入金額が請求合計（税込）を超えています。' + '（' + ($i + 1) + '行目）');
							$('#deposit_price' + $i).focus();
							$('#deposit_price' + $i).select();
							exit;
						}
						if (!$('#handling_fee' + $i).val()) {
							alert('手数料を入力してください。' + '（' + ($i + 1) + '行目）');
							$('#handling_fee' + $i).focus();
							$('#handling_fee' + $i).select();
							exit;
						}
						if (!$.isNumeric(delComma($('#handling_fee' + $i).val()))) {
							alert('手数料は数値を入力してください。' + '（' + ($i + 1) + '行目）');
							$('#handling_fee' + $i).focus();
							$('#handling_fee' + $i).select();
							exit;
						}
						if (delComma($('#handling_fee' + $i).val()) < 0) {
							alert('手数料にマイナスは入力できません。' + '（' + ($i + 1) + '行目）');
							$('#handling_fee' + $i).focus();
							$('#handling_fee' + $i).select();
							exit;
						}
						if ($('#deposit_price' + $i).val() == 0 && $('#handling_fee' + $i).val() == 0) {
							alert('入金額＋手数料が０円です。' + '（' + ($i + 1) + '行目）');
							$('#deposit_price' + $i).focus();
							$('#deposit_price' + $i).select();
							exit;
						}
						if ((Number(delComma($('#deposit_price' + $i).val())) + Number(delComma($('#handling_fee' + $i).val()))) > Number($('#billing_total' + $i).val())) {
							alert('入金額＋手数料が請求合計（税込）を超えています。' + '（' + ($i + 1) + '行目）');
							$('#deposit_price' + $i).focus();
							$('#deposit_price' + $i).select();
							exit;
						}
						if (!$('#actual_transfer_to' + $i).val()) {
							$('#actual_transfer_to' + $i).focus();
							$('#actual_transfer_to' + $i).select();
							alert('振込先を選択入力してください。' + '（' + ($i + 1) + '行目）');
							exit;
						}
					} else {
						if ($('#deposit_price' + $i).val() || $('#handling_fee' + $i).val()) {
							alert('入金日を入力してください。' + '（' + ($i + 1) + '行目）');
							$('#deposit_date' + $i).select();
							$('#deposit_date' + $i).focus();
							exit;
						}
					}
				}
				//チェックok
				$('#mode').val('update');
				$('#form-update').submit();
			}
		});
		// 「選択した状態で更新」クリック
		$('#batch').on('click', function() {
			event.preventDefault();
			if (!$('#select_status').val()) {
				alert('状態を選択してください。');
				exit;
			}
			var selectStatus = $('#select_status').val();

			if (confirm('状態を更新します。よろしいですか？')) {
				var $j = '<?php echo ($detailCount); ?>';
				var checkOK = false;
				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;
					if ($('#condition_check' + $i).prop("checked") == true) {
						checkOK = true;
						break;
					}
				}
				if (!checkOK) {
					alert('明細がチェックされていません。');
					exit;
				}
				var errorMessage = "";
				var prefixedID = selectStatus.slice(0, 1);
				var newStatus = selectStatus.slice(1);

				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;

					if ($('#condition_check' + $i).prop("checked") == true) {
						var oldBillStatus = $('#bill_status' + $i).val();
						var oldAccountedStatus = $('#accounted_status' + $i).val();

						if (prefixedID == "B") {
							if (newStatus == "2" && oldBillStatus != "21") {
								errorMessage = '「請求済」に更新できません。';
								break;
							}
							if (newStatus == "21" && oldBillStatus != "2") {
								errorMessage = '「売上報告済」に更新できません。';
								break;
							}
							if (newStatus == "3" && oldBillStatus != "31") {
								errorMessage = '「入金済」に更新できません。';
								break;
							}
							if (newStatus == "31" && oldBillStatus != "3") {
								errorMessage = '「入金報告済」に更新できません。';
								break;
							}
						} else if (prefixedID == "A") {
							if (newStatus == 1 && oldAccountedStatus == 1) {
								errorMessage = '既に「計上済」で登録されているため更新できません。';
								break;
							}
							if (newStatus == 0 && oldAccountedStatus == 0) {
								errorMessage = '既に「未計上」で登録されているため更新できません。';
								break;
							}
						}
						$('#condition_check_val' + $i).val('on');
					} else {
						$('#condition_check_val' + $i).val('off');
					}
				}
				if (errorMessage != "") {
					alert(errorMessage + '（' + ($i + 1) + '行目）');
					$('#condition_check' + $i).focus();
					exit;
				}
				//チェックok
				$('#mode').val('batch');
				$('#form-update').submit();
			}
		});
		// 「繰越データ作成」クリック
		$('#createcarryover').on('click', function() {
			event.preventDefault();
			if (confirm('繰越データを作成します。よろしいですか？')) {
				var $j = '<?php echo ($detailCount); ?>';
				var checkOK = false;
				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;
					if ($('#condition_check' + $i).prop("checked") == true) {
						checkOK = true;
						break;
					}
				}
				if (!checkOK) {
					alert('明細がチェックされていません。');
					exit;
				}
				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;

					if ($('#condition_check' + $i).prop("checked") == true) {
						if ($('#bill_status' + $i).val() == 3 && delComma($('#not_deposited' + $i).val()) > 0 && $('#child_id' + $i).val() == "") {
							$('#condition_check_val' + $i).val('on');
							continue;
						} else if ($('#child_id' + $i).val()) {
							alert('既に繰越データが作成されています。' + '（' + ($i + 1) + '行目）');
							$('#condiion_check' + $i).focus();
							exit;
						} else {
							alert('繰越データを作成できません。' + '（' + ($i + 1) + '行目）');
							$('#condiion_check' + $i).focus();
							exit;
						}
					} else {
						$('#condition_check_val' + $i).val('off');
					}
				}
				//チェックok
				$('#mode').val('createcarryover');
				$('#form-update').submit();
			}
		});

		// 「繰越データ削除」クリック
		$('#deletecarryover').on('click', function() {
			event.preventDefault();
			if (confirm('繰越データを削除します。よろしいですか？')) {
				var $j = '<?php echo ($detailCount); ?>';
				var checkOK = false;
				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;
					if ($('#condition_check' + $i).prop("checked")) {
						checkOK = true;
						break;
					}
				}
				if (!checkOK) {
					alert('明細がチェックされていません。');
					exit;
				}
				for ($i = 0; $i <= $j; $i++) {
					if (!$('#id' + $i).length) continue;
					if ($('#condition_check' + $i).prop("checked") == true) {
						if (!$('#parent_id' + $i).val()) {
							alert('繰越データではないため、削除できません。' + '（' + ($i + 1) + '行目）');
							$('#condiion_check' + $i).focus();
							exit;
						} else if ($('#child_id' + $i).val()) {
							alert('繰越データが作成されているため、削除できません。' + '（' + ($i + 1) + '行目）');
							$('#condiion_check' + $i).focus();
							exit;
						} else if ($.inArray(Number($('#bill_status' + $i).val()), [3, 31]) >= 0) {
							alert('入金が登録されているため、削除できません。' + '（' + ($i + 1) + '行目）');
							$('#condiion_check' + $i).focus();
							exit;
						}
						$('#condition_check_val' + $i).val('on');
					} else {
						$('#condition_check_val' + $i).val('off');
					}
				}
				//チェックok
				$('#mode').val('deletecarryover');
				$('#form-update').submit();
			}
		});

		// フォーカスイン input
		$(document).on('focus', 'input', function(event) {
			$('td.' + $(this).attr('id')).addClass("td-onfocus");
			if ($(this).hasClass('comma')) {
				$(this).val(delComma($(this).val()));
			} else if ($(this).hasClass('date-format')) {
				$(this).val(delEditDate($(this).val()));
			}
			$(this).select();
		});

		// フォーカスアウト	input
		$(document).on('blur', 'input', function(event) {
			$('td.' + $(this).attr('id')).removeClass("td-onfocus");
			if ($(this).hasClass('comma')) {
				$(this).val(addComma($(this).val()));
			} else if ($(this).hasClass('date-format')) {
				$(this).val(editDate($(this).val()));
			}
		});
		// フォーカスイン select
		$(document).on('focus', 'select', function(event) {
			$('td.' + $(this).attr('id')).addClass("td-onfocus");
		});
		// フォーカスアウト	select
		$(document).on('blur', 'select', function(event) {
			$('td.' + $(this).attr('id')).removeClass("td-onfocus");
		});
		// 「全選択」のチェックボックスクリック
		$('#check_all').on('click', function() {
			$("input[name='condition_check[]']").prop('checked', this.checked);
			if (this.checked) {
				$("input[name='condition_check[]']").parents().find('.inputRow').addClass("tr-selected");
			} else {
				$("input[name='condition_check[]']").parents().find('.inputRow').removeClass("tr-selected");
			}
		});
		// 明細のチェックボックスクリック⇒全選択　ON　OFF
		$("input[name='condition_check[]']").on('click', function() {
			if ($("#check_body input[type='checkbox']:checked").length == $("#check_body input[type='checkbox']").length) {
				$('#check_all').prop('checked', true);
			} else {
				$('#check_all').prop('checked', false);
			}
			if (this.checked) {
				$(this).parent().parent().parent().parent().addClass("tr-selected");
			} else {
				$(this).parent().parent().parent().parent().removeClass("tr-selected");
			}
		});
		// 「入金予定日」変更
		$(document).on('change', 'input.planned_deposit_date', function(event) {
			let getId = $(this).attr('id'); // id 取得
			var index = getId.replace(/[^0-9]/g, ''); //数値取得
			// 入金予定日が空白の場合		
			if (!$(this).val()) {
				alert('入金予定日を入力してください。');
				$(this).focus();
				$(this).select();
				exit();
			}
			if (!isDate($('#planned_deposit_date' + index).val())) {
				alert('入金予定日に正しい日付を入力してください。');
				$(this).focus();
				$(this).select();
				exit();
			}
		});
		// 「入金日」変更
		$(document).on('change', 'input.deposit_date', function(event) {
			let getId = $(this).attr('id'); // id 取得
			var index = getId.replace(/[^0-9]/g, ''); //数値取得
			// 入金日が空白の場合、入金額、手数料、入金残も空白編集		
			if (!$(this).val()) {
				$('#deposit_date' + index).val('');
				$('#deposit_price' + index).val('');
				$('#handling_fee' + index).val('');
				$('#not_deposited' + index).val('');
				exit();
			}
			if (!isDate($('#deposit_date' + index).val())) {
				alert('入金日に正しい日付を入力してください。');
				$(this).focus();
				$(this).select();
				exit();
			}
		});
		// 「入金額」変更
		$(document).on('change', 'input.deposit_price', function(event) {
			let getId = $(this).attr('id'); // id 取得
			var index = getId.replace(/[^0-9]/g, ''); //数値取得
			if (!$(this).val() && $('#deposit_date' + index).val()) {
				alert('入金額を入力してください。');
				$(this).focus();
				$(this).select();
				exit();
			}
			if (!$(this).val() && !$('#deposit_date' + index).val()) {
				$('#handling_fee' + index).val('');
				$('#not_deposited' + index).val('');
				exit();
			}

			if (!checkValue($(this).val())) {
				$(this).focus();
				$(this).select();
				exit();
			}
			var handlingFee = 0;
			var billingTotal = Number($('#billing_total' + index).val());
			var depositPrice = Number(delComma($('#deposit_price' + index).val()));
			if (depositPrice > billingTotal) {
				alert('入金額は請求合計を超えて入力できません。');
				$('#deposit_price' + index).select();
				$('#deposit_price' + index).focus();
				exit();
			}
			if ($(this).val()) {
				handlingFee = billingTotal - depositPrice;
				var num = handlingFee;
				$('#handling_fee' + index).val(addComma(num));
				$('#not_deposited' + index).val(0);
				if (!$('#deposit_date' + index).val()) {
					alert('入金日を入力してください。');
					$('#deposit_date' + index).select();
					$('#deposit_date' + index).focus();
					exit();
				}
			} else {
				$('#handling_fee' + index).val('');
				$('#not_deposited' + index).val('');
			}
		});
		// 「手数料」変更
		$(document).on('change', 'input.handling_fee', function(event) {
			let getId = $(this).attr('id'); // id 取得
			var index = getId.replace(/[^0-9]/g, ''); //数値取得
			if ($(this).val()) {
				if (!checkValue($(this).val())) {
					$(this).focus();
					$(this).select();
					exit();
				}
			} else if (!$('#deposit_price' + index).val()) {
				$('#not_deposited' + index).val('');
				exit();
			} else {
				$(this).val(0);
			}
			if (!$('#deposit_date' + index).val()) {
				alert('入金日を入力してください。');
				$('#deposit_date' + index).select();
				$('#deposit_date' + index).focus();
				exit();
			} else if (!$('#deposit_price' + index).val()) {
				alert('入金額を入力してください。');
				$('#deposit_price' + index).select();
				$('#deposit_price' + index).focus();
				exit();
			}
			var notDeposited = "";
			var billingTotal = Number($('#billing_total' + index).val());
			var depositPrice = Number(delComma($('#deposit_price' + index).val()));
			var handlingFee = Number(delComma($('#handling_fee' + index).val()));

			if($('#actual_transfer_to'+index).val()=='30'&&depositPrice == 0&&handlingFee>0) {
				notDeposited = billingTotal
			} else {
				notDeposited = billingTotal - depositPrice - handlingFee;
			}
			if (depositPrice == 0 && handlingFee == 0) {
				alert('入金額＋手数料が0円です。');
				$('#deposit_price' + index).select();
				$('#deposit_price' + index).focus();
				exit();
			}
			if (notDeposited < 0) {
				alert('入金額＋手数料が請求合計（税込）を超えています。');
				$('#deposit_price' + index).select();
				$('#deposit_price' + index).focus();
				exit();
			}
			var num = notDeposited;
			$('#not_deposited' + index).val(addComma(num));
		});
		// 入力値数値チェック
		function checkValue(v) {
			if (!$.isNumeric(v)) {
				alert('数値を入力してください。');
				return false;
			} else if (v < 0) {
				alert('マイナスは入力できません。');
				return false;
			}
			return true;
		}

		// カンマ編集
		function addComma(num) {
			return String(num).replace(/(\d)(?=(\d\d\d)+(?!\d))/g, '$1,');
		}
		// カンマ削除
		function delComma(num) {
			return $.trim(num.replace(/,/g, '')); //カンマを空文字に置換
		}
		// 日付編集
		function editDate(ymd) {
			if (ymd.length == 8 && $.isNumeric(ymd)) {
				return ymd.replace(/(\d{4})(\d{2})(\d{2})/g, "$1-$2-$3");
			} else {
				return ymd;
			}
		}
		// 日付区切り文字削除
		function delEditDate(ymd) {
			return ymd.replace(/(\d{4})-(\d{2})-(\d{2})/g, "$1$2$3"); // 日付区切り文字削除
		}
		// 日付チェック
		function isDate(strDate) {
			// 空文字は無視
			if (!strDate) {
				return true;
			}
			// 年/月/日の形式のみ許容する
			if (!((strDate.match(/^\d{4}\-\d{1,2}\-\d{1,2}$/)) || (strDate.match(/^\d{4}\/\d{1,2}\/\d{1,2}$/)) || (strDate.match(/^\d{8}$/)))) {
				return false;
			}
			if (strDate.length == 8) {
				var y = strDate.substr(0, 4);
				var m = strDate.substr(4, 2) - 1;
				var d = strDate.substr(6, 2);
				var date = new Date(y, m, d);
			} else {
				var y = strDate.substr(0, 4);
				var m = strDate.substr(5, 2) - 1;
				var d = strDate.substr(8, 2);
				var date = new Date(y, m, d);
			}
			if (date.getFullYear() != y || date.getMonth() != m || date.getDate() != d) {
				return false;
			}
			return true;
		}
		$(document).ready(function(){
			$('.numeric').each(function() {
				var num = addComma($(this).val());
				$(this).val(num);
			});
			$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
				});
				$('#including_retirees').trigger('change');
		});
		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			let url = "{{url('/proj/depositlist')}}";
			$('#old_representative_id').val($('#representative_select').val());
			$('#old_billing_pic').val($('#billing_select').val());
			$('#old_pic').val($('#pic_select').val());
			$('#form').attr("action", url);
			$('#form').submit();
		});
		$('#keiribank-button').on('click', function() {

			if ($('#group_company').val()=='') {
				alert('売上会社を選択してください')
				return false;
			}
			if ($('#base-ym').val()=='') {
				alert('送付用データ基準年月を選択してください')
				return false;
			}
			let url = "{{url('/proj/depositlist/exportkeiribank')}}";
			$('#form').attr("action", url);
			$('#form').submit();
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
						option = $('<option>').val(users[userId].id).text(users[userId].name);
						$(this).append(option);
					}
				}
				$(this).val(selectedVal).trigger("change");
				if($(this).prop("selectedIndex")<1) $(this).prop("selectedIndex", 0);
			});

			if(isLoad) {
				$('#representative_select').find('option').each(function() {
					if ($(this).val() == $('#old_representative_id').val()) {
						$('#representative_select').val($('#old_representative_id').val()).trigger("change");
					}
				});

				$('#billing_select').find('option').each(function() {
					if ($(this).val() == $('#old_billing_pic').val()) {
						$('#billing_select').val($('#old_billing_pic').val()).trigger("change");
					}
				});
				
				$('#pic_select').find('option').each(function() {
					if ($(this).val() == $('#old_pic').val()) {
						$('#pic_select').val($('#old_pic').val()).trigger("change");
					}
				});
				isLoad = false;
			}
		});

		</script>
	<!--scripts end-->

</body>

</html>
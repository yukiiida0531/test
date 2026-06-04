<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>稟議書明細一覧 | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
	<style type="text/css">
		<!--
		.searchPrd .isCondition {
			float:right;
			font-size:15px;
			font-weight:500;
			margin-right:10px;
		}

		.searchPrd .isCondition a {
			display: -webkit-inline-box;
			display: -ms-inline-flexbox;
			display: inline-flex;
			-webkit-box-align: center;
			-ms-flex-align: center;
			align-items: center
		}

		.searchPrd .isCondition a img {
			margin-left: 8px
			-webkit-transform: rotate(180deg);
			transform: rotate(180deg)
		}

		.searchPrd .isCondition.open img {
			-webkit-transform: rotate(360deg);
			transform: rotate(360deg)
		}

		.removeMarginTop {
			margin-top:0px !important;
		}

		.stickyTable thead th {
			/* 縦スクロール時に固定する */
			position: -webkit-sticky;
			position: sticky;
			top: 2px;
			/* tbody内のセルより手前に表示する */
			z-index: 1;
			background-color: #E4E4E4;
		}
		.oddLine {
			background-color:#e5f2ff;
		}
		.description {
			font-size:13px;
		}
		.mark60,.mark30 {
			height:20px;
			width:40px;
			border-radius:0%;
			line-height:20px;
			text-align:center;
			background-color:#8bc34a;
		}
		.mark30 {
			background-color:#F5667E;
		}
		.nextUpdated,.stopUpdated {
			height:20px;
			width:40px;
			border-radius:0%;
			line-height:20px;
			text-align:center;
			font-size:12px;
			color:#fff;
			font-weight:500;
			padding-left:5px;
			padding-right:5px;
		}
		.nextUpdated {
			background-color:#7c90a2;
		}
		.stopUpdated {
			background-color:steelblue;
		}
		.markIcon,.markText {
			font-size:14px;
			color:#fff;
			font-weight:500;
			padding-left:5px;
			padding-right:5px;
		}
		.markText {
			font-size:12px;
			color:#000;
			font-weight:500;
			padding-left:5px;
			padding-right:5px;
		}
		.markIcon::after,.markText::after{
			content:"日前";
			font-size:12px;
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
								<span class="breadcrumb">稟議書明細一覧(ﾚﾝﾀﾙｻｰﾊﾞｰ関連)</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->

				<!--searchPrd start-->
				<div class="searchPrd">
					<div class="title">稟議書明細一覧（レンタルサーバー関連）
						<span class="isCondition {{$hiddenSearch}} ? ' open' : ''">
							<a href="javascript:void(0)"><img src="{{asset('img/icon_toggle_arrow_double.svg')}}" alt="">　検索条件</a>
						</span>
					</div>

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

					<form method="get" action="{{url('/proj/approvals/server')}}" class="serchForm" id="form">

						<!--contents start-->
						<div class="contents">

							<!--item start-->
							<div class="item">
								<label>表示単位</label>
								<select class="browser-default" name="detail_unit">
								<option value="1" @if(old('detail_unit')=='1') selected @endif>稟議書単位</option>
								<option value="2" @if(old('detail_unit')=='2') selected @endif>明細単位</option>
								</select>
								<span class="description">　※稟議書単位の場合、条件に一致する明細が1件以上ある稟議書の明細をすべて表示<br>
								　※明細単位の場合、条件に一致する稟議書の明細のみを表示
								</span>
							</div>
							<!--item end-->

								<!--item start-->
								<div class="item">
									<label>会社</label>
									<select class="browser-default" name="group_company">
										<option value="" selected>選択してください。</option>
										@foreach($groupCompanies as $groupCompany)
										<option value="{{$groupCompany->id}}" @if(old('group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
<!--
								<div class="item">
									<div class="input-field">
										<label for="">年度</label>
										<input type="text" class="validate" name="year" value="{{old('year')}}">
										<span class="description">　※稟議NO: 24-0123の場合、先頭2桁の西暦年を西暦4桁の「2024」で入力</span>
									</div>
								</div>
-->
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="">稟議No</label>
										<input type="text" placeholder="26P-0123" class="validate" name="approval_code" value="{{old('approval_code')}}">
									</div>
								</div>
								<!--item end-->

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
								<label>起案者</label>
								<select class="browser-default select_search" name="voter_id">
									<option value="" selected>選択してください。</option>
									@foreach($users as $user)
									<option value="{{$user['id']}}" @if(old('voter_id')==$user['id']) selected @endif>{{$user['name']}}</option>
									@endforeach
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
								<label>契約終了</label>
								<label style="margin-right:10px">
									<input type="checkbox" class="filled-in termCheck" name="term90" value="90" @if (old('term90')==90) checked="checked" @endif><span>90日以内</span>
								</label>
								<label style="margin-right:10px">
									<input type="checkbox" class="filled-in termCheck" name="term60" value="60" @if (old('term60')==60) checked="checked" @endif><span>60日以内</span>
								</label>
								<label style="margin-right:10px">
									<input type="checkbox" class="filled-in termCheck" name="term30" value="30" @if (old('term30')==30) checked="checked" @endif><span>30日以内</span>
								</label>
								<label style="margin-right:10px">
									<input type="checkbox" class="filled-in termCheck" name="term14" value="14" @if (old('term14')==14) checked="checked" @endif><span>14日以内</span>
								</label>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label for="">契約終了日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="term_end_date1" value="{{old('term_end_date1')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="term_end_date2" value="{{old('term_end_date2')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span class="description">　※稟議書単位の場合、同一稟議書の最小の契約終了日で検索</span>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label for="subject">件名</label>
									<input placeholder="○○○○年間保守" id="subject" type="text" class="validate long" name="subject" value="{{old('subject')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label class="long">状況</label>
								<select id="update_status" class="browser-default" name="update_status">
									<option value="" selected>選択してください。</option>
									<option value="0" @if(null!==(old('update_status'))&&old('update_status')==0) selected @endif>未作成</option>
									<option value="1" @if(null!==(old('update_status'))&&old('update_status')==1) selected @endif>作成済</option>
									<option value="2" @if(null!==(old('update_status'))&&old('update_status')==2) selected @endif>更新なし</option>
								</select>
							</div>
							<!--item end-->

							<!--hiddenArea start-->
							<div class="hiddenArea{{$extraSearch ? ' openArea' : ''}}">
								<!--item start-->
							<div class="item">
								<label>責任者（送信先）</label>
								<select class="browser-default select_search" name="next_representative_id">
									<option value="" selected>選択してください。</option>
									@foreach($users as $user)
									<option value="{{$user['id']}}" @if(old('next_representative_id')==$user['id']) selected @endif>{{$user['name']}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label class="long">部門（送信先）　</label>
								<select class="browser-default" name="next_dept_id">
									<option value="" selected>選択してください。</option>
									@foreach($depts as $dept)
									<option value="{{$dept->id}}" @if(old('next_dept_id')==$dept->id) selected @endif>{{$dept->name}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label>起案者（送信先）</label>
								<select class="browser-default select_search" name="next_voter_id">
									<option value="" selected>選択してください。</option>
									@foreach($users as $user)
									<option value="{{$user['id']}}" @if(old('next_voter_id')==$user['id']) selected @endif>{{$user['name']}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->


								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="company_name">受注先名</label>
										<input placeholder="株式会社○○○○" id="company_name" type="text" class="validate long" name="company_name" value="{{old('company_name')}}">
									</div>
								</div>
								<!--item end-->
								<input type="hidden" name="extra_search" value="{{$extraSearch ? '1' : '0'}}">

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="customer_name">エンドユーザ</label>
										<input placeholder="" id="customer_name" type="text" class="validate long" name="customer_name" value="{{old('customer_name')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="domain">ドメイン</label>
										<input placeholder="" id="domain" type="text" class="validate long" name="domain" value="{{old('domain')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label class="long">サービス種類<span class="attention">※</span></label>
									<select id="service_class" class="browser-default" name="service_class">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.service_class') as $index => $name)
										<option value="{{$index}}" @if(old('service_class')==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="supplier_name">管理会社<span class="attention">※</span></label>
										<input placeholder="株式会社○○○○" id="company_name" type="text" class="validate long" name="supplier_name" value="{{old('supplier_name')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label for="payment_date">支払予定日<span class="attention">※</span></label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="payment_date1" value="{{old('payment_date1')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span>～</span>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="payment_date2" value="{{old('payment_date2')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
								<!--item end-->




								<input type="hidden" name="extra_search" value="{{$extraSearch ? '1' : '0'}}">
								<input type="hidden" name="hidden_search" value="{{$hiddenSearch ? '1' : '0'}}">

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
							<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
						</div>
						<!--btnArea end-->

					</form>

				</div>
				<!--searchPrd end-->

				<!--searchResult start-->
				<div class="searchResult fullWidth">

					<!--searchResultHeader start-->
					<div class="searchResultHeader">

						<!--leftContents start-->
						@php $total = count($approvals)>0 ? $approvals->total() : 0; @endphp
						<div class="leftContents">
							<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
							<div class="resultPagination">
								@if(count($approvals)>0) {{$approvals->appends(request()->input())->links()}} @endif
							</div>
						</div>
						<!--leftContents end-->

						<!--rightContents start-->
						<div class="rightContents">
							<a href="{{url('/proj/approvals/server/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
						</div>
						<!--rightContents end-->

					</div>
					<!--searchResultHeader end-->

					@if($total>0)

					<!--searchResultContents start-->
					<div class="searchResultContents stickyTable">
						<table class="highlight">
							<thead>
								<tr class="centered" style="white-space:nowrap">
									<th>状況</th>
									<th>起案日</th>
									<th>稟議NO</th>
									<th>コード</th>
									<th>部門</th>
									<th>区分</th>
									<th>起案者</th>
									<th>受注先</th>
									<th>件名</th>
									<th>エンドユーザー</th>
									<th>ドメイン</th>
									<th>サービス種類</th>
									<th>管理会社</th>
									<th>契約開始</th>
									<th>契約終了</th>
									<th>税込金額</th>
									<th>支払予定日</th>
									<th>売上金額</th>
									<th>入金予定日</th>
									<th>支払方法</th>
								</tr>
							</thead>
							<tbody>
							@php $oldApprovalId = $lineClass = ''; @endphp
							@foreach ($approvals as $detail)
								@php
									switch ($detail->approval->application_type) {
										case 4: $url = '/proj/approvals/'.$detail->approval->year.'/'.$detail->approval->approval_number.'/editserver';
												break;
										default: $url = '';
									}
									if ($detail->approval_id!=$oldApprovalId) {
										if ($lineClass == '') {
											$lineClass='oddLine';
										 } else {
											$lineClass='';
										 }
										$oldApprovalId=$detail->approval_id;
									}
								@endphp
								<tr data-href="{{url($url)}}" class="{{$lineClass}}">
								@php
									$stopUpdated = $markStop = $markIconStop = '';
									$nextUpdated = $markUpdate = $markIconUpdate = '';
									$diff = $iconSrc = '';
									$mark = $markIcon = '';

									$stopUpdated = isset($detail->approval->approvalServerInfo->stop_update)&&$detail->approval->approvalServerInfo->stop_update==1 ? '更新なし' : '' ;
									$nextUpdated = isset($detail->approval->approvalServerInfo->next_approval_id) ? '作成済' : '' ;

									if ($nextUpdated=='') {
										if (!isset($detail->approval->approvalServerInfo->next_approval_id)) {
											$now = \Carbon\Carbon::now()->setTime(0,0);
											$min = \Carbon\Carbon::parse($detail->approval->minTermEndDate);
											$diff = $now->lt($min) ? $now->diffInDays($min) :  '' ;
											$diff = $diff<0 ? '' : $diff;
											if ($diff>0&&$diff<=30) {
												$mark = 'mark30';
												$markIcon = 'markIcon';
											} else if ($diff>0&&$diff<=60) {
												$mark = 'mark60';
												$markIcon = 'markIcon';
											/* } else if ($diff>60) {
													$mark = 'marktext';
													$markIcon = 'markText'; */
											}
										}
									}
								@endphp
								<td class="alignCenter">
								@if($nextUpdated!='')
									<span class="nextUpdated">作成済</span><br>
								@endif
								@if($mark!='')
									<span class="{{$mark}}">
										<span class="{{$markIcon}}">{{$diff}}</span><br>
									</span>
								@endif
								@if($stopUpdated!='')
									<span class="stopUpdated">更新なし</span>
								@endif
									<td>{{$detail->approval->drafting_date}}</td>
									<td>{{$detail->approval->approval_code}}</td>
									@php
										$projectId = isset($detail->approval->projectDetail->project_id) ? $detail->approval->projectDetail->full_id : '' ;
									@endphp
									<td class="alignLeft">{{$projectId}}</td>
									<td class="alignLeft">{{$detail->approval->dept->name}}</td>
									<!--
									<td style="max-width:100px">
										@isset(config('common.application_type')[$detail->approval->application_type]['name'])
											{{config('common.application_type')[$detail->approval->application_type]['name']}}
										@endisset
									</td>
									-->
									<td>
										@isset(config('common.application_class')[$detail->approval->application_class])
											{{config('common.application_class')[$detail->approval->application_class]}}
										@endisset
									</td>
									<td>{{$detail->approval->voter->nickname}}</td> 
									<td class="alignLeft">{{$detail->approval->projectDetail->project->company->name}}</td>
									<td class="alignLeft">{{$detail->approval->subject}}</td>
									<td class="alignLeft">{{$detail->approval->approvalclient->customer_name}}</td>
									<td class="alignLeft">{{$detail->approval->approvalclient->domain}}</td>
									<td>
										@isset(config('common.service_class')[$detail->service_class])
											{{config('common.service_class')[$detail->service_class]}}
										@endisset

									</td>
									<td class="alignLeft">
									@php
										if ($detail->company_id==0) {
											$supplierName = $detail->supplier_name;
										} else {
											$supplierName = $detail->company->name;
										}
									@endphp
									{{$supplierName}}</td>
									<td>{{$detail->term_start_date}}</td>
									<td>{{$detail->term_end_date}}</td>
									@php
										$priceWithTax = number_format($detail->price_with_tax);
										$salesAmount = number_format($detail->sales_amount);
									@endphp
									<td class="alignRight">{{$priceWithTax}}</td>
									<td class="alignRight">{{$detail->payment_date}}</td>
									<td class="alignRight" >{{$salesAmount}}</td>
									<td class="alignRight">{{$detail->planned_deposit_date}}</td>
									<td>
									@isset(config('common.payment_method')[$detail->payment_method])
										{{config('common.payment_method')[$detail->payment_method]}}
									@endisset
									</td>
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
								@if(count($approvals)>0) {{$approvals->appends(request()->input())->links()}} @endif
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
		$(function(){
			$('.isCondition').on('click', function () {
				$('#form').slideToggle();
				if ($(this).hasClass('open')) {
					$('input[name="hidden_search"]').val(1);
					$(this).removeClass('open');
					$('.searchResult').removeClass('removeMarginTop');
				} else {
					$('input[name="hidden_search"]').val(0);
					$(this).addClass('open');
					$('.searchResult').addClass('removeMarginTop');
				}
			});
			if ($('input[name="hidden_search"]').val()==1) {
				$('.isCondition').trigger('click');
			}
		});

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
				$('#voter_select').find('option').each(function() {
					if ($(this).val() == $('#old_voter_id').val()) {
						$('#voter_select').val($('#old_voter_id').val()).trigger("change");
					}
				});

				$('#decided_select').find('option').each(function() {
					if ($(this).val() == $('#old_decided_user_id').val()) {
						$('#decided_select').val($('#old_decided_user_id').val()).trigger("change");
					}
				});
				isLoad = false;
			}
		});
		$('.termCheck').on('click', function() {
			var checkName = $(this).attr('name');
			var isChecked = $(this).prop('checked');
			var days = $(this).val();
			$('.termCheck').each(function() {
				if ($(this).attr('name')!=checkName) {
					$(this).prop('checked',false);
				}
			});
			if (isChecked) {
				setTermEndDate(days);
			}
		});
		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			/* $(this).prop('disabled', true); */
			$('#form').submit();
		});
		
		function setTermEndDate(days) {
			var now = new Date();
			endYear = now.getFullYear();
			endMonth = now.getMonth()+1;
			endDay = now.getDate();
			endMonth = ('00'+endMonth).slice(-2);
			endDay = ('00'+endDay).slice(-2);
			endDate1 = endYear + '-' + endMonth + '-' + endDay;

			var date2 = new Date(endYear,endMonth-1,endDay);
			date2.setDate(date2.getDate()+Number(days));

			endYear = date2.getFullYear();
			endMonth = date2.getMonth()+1;
			endDay = date2.getDate();
			endMonth = ('00'+endMonth).slice(-2);
			endDay = ('00'+endDay).slice(-2);
			endDate2 = endYear + '-' + endMonth + '-' + endDay;

			$('input[name="term_end_date1"]').val(endDate1);
			$('input[name="term_end_date2"]').val(endDate2);

		}
	</script>
	<!--scripts end-->

</body>

</html>
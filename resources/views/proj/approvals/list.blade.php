<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>稟議書一覧 | プライムグループ社内システム</title>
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
		.cancelLine {
			background-color:#e5e5e5;
			opacity:0.8;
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
								<span class="breadcrumb">稟議書一覧</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->

				<!--searchPrd start-->
				<div class="searchPrd">
					<div class="title">稟議書一覧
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

					<form method="get" action="{{url('/proj/approvals')}}" class="serchForm" id="form">

						<!--contents start-->
						<div class="contents">

							<!--item start-->
							<div class="item">
								<label>あなたのステータス</label>
								<label>
									<input type="checkbox" class="filled-in approval_status{{$errors->has('approval_status')?' is-invalid':''}}" name="status_drafting" value="1" @if(old('status_drafting')) checked="checked" @endif>
									<span>起案中</span>
								</label>
								<label>
									<input type="checkbox" class="filled-in approval_status{{$errors->has('approval_status')?' is-invalid':''}}" name="status_apply" value="1" @if(old('status_apply')) checked="checked" @endif>
									<span>申請中</span>
								</label>
								<label>
									<input type="checkbox" class="filled-in approval_status{{$errors->has('approval_status')?' is-invalid':''}}" name="status_decided" value="1" @if(old('status_decided')) checked="checked" @endif>
									<span>決裁済</span>
								</label>
								@role('system')
								@if ($isKeiei)
								<label>
									<input type="checkbox" class="filled-in approval_status{{$errors->has('approval_status')?' is-invalid':''}}" name="status_credit" value="1" @if(old('status_credit')) checked="checked" @endif>
									<span>審査依頼</span>
								</label>
								@endif
								@endrole

								<label>
									<input type="checkbox" class="filled-in approval_status{{$errors->has('approval_status')?' is-invalid':''}}" name="status_approval" value="1" @if(old('status_approval')) checked="checked" @endif>
									<span>承認依頼</span>
								</label>
								<label>
									<input type="checkbox" class="filled-in approval_status{{$errors->has('approval_status')?' is-invalid':''}}" name="status_decision" value="1" @if(old('status_decision')) checked="checked" @endif>
									<span>決裁依頼</span>
								</label>
								<label>
									<input type="checkbox" class="filled-in approval_status{{$errors->has('approval_status')?' is-invalid':''}}" name="status_share" value="1" @if(old('status_share')) checked="checked" @endif>
									<span>共有依頼</span>
								</label>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label>申請種類</label>
								<select class="browser-default" name="application_type">
								<option value="" selected>選択してください。</option>
								@foreach(config('common.application_type') as $index => $value)
									<option value="{{$index}}" @if(old('application_type')==$index) selected @endif>{{$value['name']}}</option>
								@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label>申請区分</label>
								<select class="browser-default" name="application_class">
								<option value="" selected>選択してください。</option>
								@foreach(config('common.application_class') as $index => $name)
									<option value="{{$index}}" @if(old('application_class')==$index) selected @endif>{{$name}}</option>
								@endforeach
								</select>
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
										<span style="margin-left:40px;font-size:13px">※稟議NO: 24-0123の場合、先頭2桁の西暦年を西暦4桁の「2024」で入力</span>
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
								<div class="input-field">
									<label for="subject">件名</label>
									<input placeholder="○○○○アプリ開発" id="subject" type="text" class="validate long" name="subject" value="{{old('subject')}}">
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
								<select id="voter_select" class="browser-default select_search" name="voter_id">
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
								<label>決裁者</label>
								<select id="decided_select" class="browser-default select_search" name="decided_user_id">
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label for="">起案日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="drafting_date1" value="{{old('drafting_date1')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="drafting_date2" value="{{old('drafting_date2')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<label for="">決裁日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="decided_date1" value="{{old('decided_date1')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format" name="decided_date2" value="{{old('decided_date2')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--hiddenArea start-->
							<div class="hiddenArea{{$extraSearch ? ' openArea' : ''}}">

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="">申請金額(税別)</label>
										<input type="text" class="numeric validate" name="order_price1" value="{{old('order_price1')}}">
										<span>～</span>
										<input type="text" class="numeric validate" name="order_price2" value="{{old('order_price2')}}">
									</div>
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
										<label for="company_name">受注先名</label>
										<input placeholder="株式会社○○○○" id="company_name" type="text" class="validate long" name="company_name" value="{{old('company_name')}}">
									</div>
								</div>
								<!--item end-->
								<input type="hidden" name="extra_search" value="{{$extraSearch ? '1' : '0'}}">

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="supplier_name">購入先名</label>
										<input placeholder="株式会社○○○○" id="company_name" type="text" class="validate long" name="supplier_name" value="{{old('supplier_name')}}">
									</div>
								</div>
								<!--item end-->

								<div class="item">
									<div class="input-field">
										<label for="domain">ドメイン</label>
										<input placeholder="" id="domain" type="text" class="validate long" name="domain" value="{{old('domain')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>現在ステータス</label>
									<select class="browser-default" name="flow_status">
									<option value="" selected>選択してください。</option>
									@foreach(config('common.flow_status') as $index => $name)
										<option value="{{$index}}" @if(old('flow_status')==$index) selected @endif>{{$name}}</option>
									@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>現在ユーザ</label>
									<select class="browser-default select_search" name="current_user_id">
										<option value="" selected>選択してください。</option>
										@foreach($users as $user)
										<option value="{{$user['id']}}" @if(old('current_user_id')==$user['id']) selected @endif>{{$user['name']}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>次のステータス</label>
									<select class="browser-default" name="next_status">
									<option value="" selected>選択してください。</option>
									@foreach(config('common.flow_status') as $index => $name)
										<option value="{{$index}}" @if(old('next_status')==$index) selected @endif>{{$name}}</option>
									@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>次のユーザ</label>
									<select class="browser-default select_search" name="next_user_id">
										<option value="" selected>選択してください。</option>
										@foreach($users as $user)
										<option value="{{$user['id']}}" @if(old('next_user_id')==$user['id']) selected @endif>{{$user['name']}}</option>
										@endforeach
									</select>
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
						<input type="hidden" id="old_voter_id" name="old_voter_id"  value="{{old('old_voter_id')}}">
						<input type="hidden" id="old_decided_user_id" name="old_decided_user_id" value="{{old('old_decided_user_id')}}">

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
							<a href="{{url('/proj/approvals/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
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
									<th>起案日</th>
									<th>稟議NO</th>
									<th>プロジェクト</th>
									<th>部門</th>
									<th>種類</th>
									<th>区分</th>
									<th>起案者</th>
									<th>取引先</th>
									<th>件名</th>
									<th>金額<span style="font-size:80%"><br>（税別）</span></th>
									<th>消費税</th>
									<th colspan="2">現在ステータス</th>
									<th colspan="2">次のステータス</th>
									<th>決裁日</th>
									<th>決裁者</th>
									<th>発注</th>
								</tr>
							</thead>
							<tbody>
							@foreach ($approvals as $detail)
								@php
									switch ($detail->application_type) {
										case 1: $url = '/proj/approvals/'.$detail->year.'/'.$detail->approval_number.'/edit';
												break;
										case 2: $url = '/proj/approvals/'.$detail->year.'/'.$detail->approval_number.'/editoutsource';
												break;
										case 4: $url = '/proj/approvals/'.$detail->year.'/'.$detail->approval_number.'/editserver';
												break;
										case 5: $url = '/proj/approvals/'.$detail->year.'/'.$detail->approval_number.'/editcompany';
												break;
										default: $url = '';
									}
									$lineClass = '';
									if ($detail->approvalState->current_status==config('const.approval.status.cancel')||$detail->approvalState->current_status==config('const.approval.status.canceldecision')) {
										$lineClass = 'cancelLine';
									}
								@endphp
								<tr data-href="{{url($url)}}" class="{{$lineClass}}">
									<td>{{$detail->drafting_date}}</td>
									<td>{{$detail->approval_code}}</td>
									@php
										$projectId = isset($detail->projectDetail->project_id) ? $detail->projectDetail->full_id : '' ;
									@endphp
									<td class="alignLeft">{{$projectId}}</td>
									<td class="alignLeft">{{$detail->dept->name}}</td>
									<td style="max-width:100px">
										@isset(config('common.application_type')[$detail->application_type]['name'])
											{{config('common.application_type')[$detail->application_type]['name']}}
										@endisset
									</td>
									<td>
										@isset(config('common.application_class')[$detail->application_class])
											{{config('common.application_class')[$detail->application_class]}}
										@endisset
									</td>
									<td>{{$detail->voter->nickname}}</td>
									@php
										if ($detail->application_type == 5) {
											$supplierName = isset($detail->approvalCompany->company_name) ? $detail->approvalCompany->company_name : '';
											$totalPriceWithoutTax = '';
											$totalTax = '';
										} else {
											$totalPriceWithoutTax = number_format($detail->total_price_without_tax);
											$totalTax = number_format($detail->total_tax);
											if ($detail->application_type == 2) {
												$supplierName = isset($detail->firstApprovalSupplier->supplier_name) ? $detail->firstApprovalSupplier->supplier_name : '';
											} else if (isset(($detail->projectDetail->project->company->name))) {
												$supplierName = $detail->projectDetail->project->company->name;
											} else if ($detail->firstApprovalSupplier->company_id == config('common.sundry_company_id')) {
												$prefix = config('common.sundry_prefix');
												$supplierName = $prefix.$detail->firstApprovalSupplier->supplier_name;
											} else {
												$supplierName = $detail->firstApprovalSupplier->supplier_name;
											}
											if ($detail->application_type == 4&&$detail->application_class!=10) {
												$supplierName = '-';
											}
										}
									@endphp
									<td class="alignLeft">{{$supplierName}}</td>
									<td class="alignLeft">{{$detail->subject}}</td>
									<td class="alignRight">{{$totalPriceWithoutTax}}</td>
									<td class="alignRight">{{$totalTax}}</td>
									<td>
									@empty($detail->decided_date)
										@isset(config('common.flow_status')[$detail->approvalState->current_status])
											{{config('common.flow_status')[$detail->approvalState->current_status]}}
										@endisset
									@endempty
									</td>
									<td>
									@empty($detail->decided_date)
										{{isset($detail->approvalState->currentUser->nickname) ? $detail->approvalState->currentUser->nickname : ''}}</td>
									@endempty
									<td>
									@empty($detail->decided_date)
										{{($detail->approvalState->next_status>0) ? config('common.flow_status')[$detail->approvalState->next_status] : ''}}</td>
									@endempty
									<td>
									@empty($detail->decided_date)
										{{isset($detail->approvalState->nextUser->nickname) ? $detail->approvalState->nextUser->nickname : ''}}</td>
									@endempty
									<td>{{$detail->decided_date}}</td>
									<td>{{$detail->decider->nickname}}</td>
									<td>@if($detail->ordered===1)済@elseif($detail->ordered===2)一部済@else－@endif</td>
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

		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			$('#old_voter_id').val($('#voter_select').val());
			$('#old_decided_user_id').val($('#decided_select').val());
			
			$('#form').submit();
		});
	
	</script>
	<!--scripts end-->

</body>

</html>
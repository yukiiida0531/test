<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>請求書発送日入力 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
	<style>
		.cutOffArea {
			display: -webkit-box;
			display: -ms-flexbox;
			display: flex;
			-webkit-box-align: center;
			-ms-flex-align: center;
			align-items: center;
			-webkit-box-pack: center;
			-ms-flex-pack: center;
			justify-content: center;
		}

		.cutOffArea .button{
			margin-left: 5px;
			border-radius: 2px;
			color: #fff;
			min-width: 50px;
			height: 30px;
			padding: 10px;
			line-height: 10px;
			text-align: center;
			font-size: 13px;
			font-weight: 500;
			border: none;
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
		.tr-selected {
			background-color: #e0ffe0;
		}
		.shippingDate {
			width:110px;margin:0;padding:0 0 5 0 ;line-height:1;font-size:13px;;height:100%"
		}
		.searchResult .searchResultContents>table>tbody>tr>td>a {
			background-color: initial;
			color: #659AE1;
			font-weight: noraml;
			padding-left: 0px;
		}
		.ellipsis {
			text-align: left;
			overflow: hidden;
			text-overflow: ellipsis;
			max-width: 200px;
			white-space: nowrap;

			
		}
		.notInput {
			background-color:#f2f2f2;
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
									<span class="breadcrumb">請求書発送日入力</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">請求書発送日入力</div>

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

						<form class="serchForm" id="form" method="get" action="{{url('/proj/bills/shipping')}}">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<label for="">請求日<span style="color:red;weight:900">　※必須※</span></label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2026-04-01" type="text" class="date-format {{$errors->has('billing_date1')?' is-invalid':''}}" name="billing_date1" id="billing_date1" value="{{old('billing_date1')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span>～</span>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2026-04-01" type="text" class="date-format {{$errors->has('billing_date2')?' is-invalid':''}}" name="billing_date2" id="billing_date2" value="{{old('billing_date2')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								
									<div class="cutOffArea">
										<button type="button" class="button waves-effect waves-light" id="cutoff_10">10日締</button>
										<button type="button" class="button waves-effect waves-light" id="cutoff_20">20日締</button>
										<button type="button" class="button waves-effect waves-light" id="cutoff_end">月末締</button>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>売上会社</label>
									<select class="browser-default" name="group_company">
										<option value="" selected>選択してください。</option>
										@foreach($groupCompanies as $groupCompany)
										<option value="{{$groupCompany->id}}" @if(old('group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>セグメント</label>
									<select id="segment" class="browser-default" name="segment">
										<option value="" selected>選択してください。</option>
										@foreach($segments as $segment)
										<option value="{{$segment->id}}" @if(old('segment')==$segment->id) selected @endif>{{$segment->segment_name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									@php
										// 初回だけチェックしたい初期値（例：9）
										$defaultDeptId = $user->dept_id; // 初期値（自部門）
										// 請求日は必須項目なので、初回以外はold値が設定される
										$defaultDeptId = old('billing_date1') === null ? $defaultDeptId : "";
										$checkedValues = old('dept_id') === null ? $defaultDeptId : old('dept_id');
									@endphp

									<label class="long">部門</label>
									<select class="browser-default" name="dept_id">
										<option value="" selected>選択してください。</option>
											@foreach($depts as $dept)
											<option value="{{$dept->id}}" @if(old('dept_id',$defaultDeptId)==$dept->id) selected @endif>{{$dept->name}}</option>
											@endforeach
								</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="project_id">コード</label>
										<input placeholder="26P0001-01" id="project_id" type="text" class="validate" name="project_id" value="{{old('project_id')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="billing_number">請求コード</label>
										<input placeholder="26P0001-01-01" id="billing_number" type="text" class="validate" name="billing_number" value="{{old('billing_number')}}">
										<span style="font-size:12px">👈合計請求コードを入力した場合は、合計請求コードで検索します</span>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="company_name">取引先名</label>
										<input placeholder="株式会社〇〇〇〇" id="company_name" type="text" class="long" name="company_name" value="{{old('company_name')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="subject">件名</label>
										<input placeholder="〇〇〇〇アプリ開発" id="subject" type="text" class="long" name="subject" value="{{old('subject')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label class="long">進捗</label>
									<div class="checkbox">
									@php
										// 初回だけチェックしたい初期値（例：9）
										$defaultProgress = [9]; // 初期値（完了）
										// 請求日は必須項目なので、初回以外はold値が設定される前提
										$defaultProgress = old('billing_date1') === null ? $defaultProgress : [];
										$checkedValues = old('progress') === null ? $defaultProgress : old('progress');
									@endphp

									@foreach(config('common.progress') as $index => $value)
										<label style="margin-right:10px">
											<input type="checkbox" class="filled-in" name="progress[]" value="{{ $index }}" {{ in_array($index, $checkedValues) ? 'checked' : '' }}>
											<span>{{ $value }}</span>
										</label>
									@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
								<label class="long">請求状態</label>
									<div class="checkbox">

									@php
										// 初回だけチェックしたい初期値（例：9）
										$defaultBillStatus = [1]; // 初期値（未請求）
										// 請求日は必須項目なので、初回以外はold値が設定される
										$defaultBillStatus = old('billing_date1') === null ? $defaultBillStatus : [];
										$checkedValues = old('bill_status') === null ? $defaultBillStatus : old('bill_status');
									@endphp

									@foreach(config('common.billStatus') as $index => $value)
										<label style="margin-right:10px">
											<input type="checkbox" class="filled-in" name="bill_status[]" value="{{ $index }}" {{ in_array($index, $checkedValues) ? 'checked' : '' }}>
											<span>{{ $value }}</span>
										</label>
									@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
								<label class="long">請求書発送日</label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2026-04-01" type="text" class="date-format" name="search_bill_sent_date" id="search_bill_sent_date" value="{{old('search_bill_sent_date')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<div class="checkbox">
										<label style="margin-left:10px">
											<input type="hidden" name="not_entered" value="0">
											<input type="checkbox" class="filled-in" name="not_entered" id="not_entered" value="1" {{ old('not_entered', '1') ? 'checked' : '' }}>
											<span>未入力</span>
										</label>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>並び順</label>
									<select class="browser-default" name="result_order">
										<option value="" selected>選択してください。</option>
										<option value="1" {{ old('result_order',"1")==1 ? 'selected' : '' }}>更新日順（降順）</option>
										<option value="2" {{ old('result_order',"1")==2 ? 'selected' : '' }}>更新日順（昇順）</option>
										<option value="3" {{ old('result_order',"1")==3 ? 'selected' : '' }}>受注先順（昇順）</option>
									</select>
								</div>
								<!--item end-->

									<!--hiddenArea start-->
								<div class="hiddenArea{{$extraSearch ? ' openArea' : ''}}">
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
										<label>請求担当者名</label>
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

									<input type="hidden" name="extra_search" value="{{$extraSearch ? '1' : '0'}}">

								</div>
								<!--hiddenArea end-->

								<!--more start-->
								<div class="more">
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
							<input type="hidden" id="old_billing_pic" name="old_billing_pic" value="{{old('old_billing_pic')}}">
							<input type="hidden" id="old_pic" name="old_pic" value="{{old('old_pic')}}">
							<input type="hidden" id="old_representative_id" name="old_representative_id" value="{{old('old_representative_id')}}">

						</form>

					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult fullWidth">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--leftContents start-->
								@php $total = count($bills)>0 ? $bills->total() : 0; @endphp
								<div class="leftContents">
									<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
									<div class="resultPagination">
									@if(count($bills)>0) {{$bills->appends(request()->input())->links()}} @endif
									</div>
								</div>
								<!--leftContents end-->

							</div>
							<!--searchResultHeader end-->

							@if($total > 0)
						<form method="post" action="{{url('/proj/bills/shipping')}}" class="form" id="form-update">
							@csrf
							@method('PATCH')

							<!--searchResultContents start-->
							<div class="searchResultContents stickyTable">
								<table class="highlight">
									<thead>
										<tr class="centered">

											<th style="justify-content:center; align-items:center;max-width:40px">
											<div class="checkbox" style="margin-left:4px">
													<label>
														<input type="checkbox" class="filled-in" name="check_all" id="check_all">
														<span></span>
													</label>
												</div>

											</th>
											<th>コード</th>
											<th>合計請求書</th>
											<th>受注先</th>
											<th>件名</th>
											<th>進捗</th>
											<th>責任者</th>
											<th>請求<br>担当者</th>
											<th>請求種別</th>
											<th>請求日</th>
											<th>請求金額</th>
											<th>請求状態</th>
											@php $ymd = date('Y-m-d'); @endphp
											<th style="background-color:yellow;width:120px">請求書発送日
												<div class="input-field" style="margin:5px;">
												<div class="pickerBox">
													<div class="pickerBoxWrap">
														<input type="text" class="date-picker date-format shippingDate" name="bill_sent_date" value="{{$ymd}}" id="bill_sent_date" style="width:110px;margin:0;line-height:1;font-size:13px;;height:100%;padding:0 0 0 5px;background-color:#ffffff">
														<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
													</div>
												</div>
											</div>

											</th>
											<th>入金予定日</th>
										</tr>
									</thead>
									<tbody>
									@php $currentIndex=0; @endphp
									@foreach ($bills as $bill)
										@php
											$isVisible = in_array($bill->projectDetail->bill_status,[1,2]);
											if ($isVisible) {
												$isVisible = $bill->projectDetail->planned_deposit_date=="" ? false : true;
											}
										@endphp
									<tr class="detailRow {{$bill->projectDetail->parent_id!="" ? 'carryover' : ''}} @unless($isVisible) notInput @endunless" >
											<td style="max-width:50px">
												@if($isVisible)
												<div class="checkbox">
													<label style="max-width:50px">
														<input type="checkbox" class="filled-in sippingDate checkAll" data-index={{$currentIndex}} data-bill_sent_date="{{$bill->projectDetail->bill_sent_date}}" data-planned_deposit_date="{{$bill->projectDetail->planned_deposit_date}}">
														<span></span>
													</label>
												</div>
												@endif
												<input type="hidden" name="row_check[]" id="row_check{{$currentIndex}}" value="0">
											</td>

											<td>{{$bill->projectDetail->full_id}}</td>
											<td>{{$bill->ProjectTotalBill->total_bill_code}}</td>
<!--											<td>{{$bill->full_bill_number}}</td> -->
											<td class="left-align">{{$bill->projectDetail->project->company->name}}</td>
											<td class="left-align"><div class="ellipsis"><a href="{{url('/proj/projects/'.$bill->projectDetail->project_id.'/'.$bill->projectDetail->detail_number.'/edit')}}">{{$bill->projectDetail->subject}}</a></div></td>
											<td>{{config('common.progress')[$bill->projectDetail->progress]}}</td>
											<td>{{$bill->projectDetail->representative->nickname}}</td>
											<td>{{$bill->projectDetail->billingpic->nickname}}</td>
											<td>{{config('common.bill_type')[$bill->projectDetail->project->bill_type]}}</td>
											<td>{{$bill->projectDetail->billing_date}}</td>
											<td class="alignRight">{{number_format($bill->billing_price)}}</td>
											<td>@if($bill->projectDetail->project->bill_type != 0) {{config('common.billStatus')[$bill->projectDetail->bill_status]}} @else ー @endif</td>
											@if($isVisible)
											<td>
												<div class="input-field">
													<div class="pickerBox">
														<div class="pickerBoxWrap">
															<input type="text" class="date-picker date-format bill_sent_date {{$errors->has('bill_sent_date.'.($currentIndex))?' is-invalid':''}}" name="bill_sent_date[]" value="{{old('bill_sent_date.'.$currentIndex,$bill->projectDetail->bill_sent_date)}}" id="bill_sent_date{{$currentIndex}}" style="width:110px;margin:0;padding:0 0 0 5px ;line-height:1;font-size:13px;height:100%">
															<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
														</div>
													</div>
												</div>
											</td>
											@else
											<td style="text-align: left;">
												<span style="margin-left:5px">{{$bill->projectDetail->bill_sent_date}}</span>
												<input type="hidden" name="bill_sent_date[]" value="{{$bill->projectDetail->bill_sent_date}}">
											</td>
											@endif
											<td>{{$bill->projectDetail->planned_deposit_date}}</td>
										</tr>
										<input type="hidden" name="id[]" value="{{$bill->projectDetail->id}}">
										@php $currentIndex ++; @endphp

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
                    				@if(count($bills)>0) {{$bills->appends(request()->input())->links()}} @endif
										</div>
								</div>
								<!--leftContents end-->

							</div>
							<!--searchResultFooter end-->
							
							<!--btnArea start-->
							<div class="btnArea">
								@can('write')
								<button type="button" class="submit waves-effect waves-light" id="update-button">更新</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
								@endcan
							</div>
							<!--btnArea end-->
								<input type="hidden" name="query" value="{{$search['query']}}">
							</form>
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
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
			var isLoad = true;
			$(document).ready(function(){
				$('#including_retirees').trigger('change');
			});

			$('#submit-button').on('click', function() {
 				if (($('#billing_date1').val()=='')||($('#billing_date2').val()=='')) {
					alert('請求日を入力してください');
					return false;
				}
				$(this).prop('disabled', true);
				$('#old_representative_id').val($('#representative_select').val());
				$('#old_billing_pic').val($('#billing_select').val());
				$('#old_pic').val($('#pic_select').val());
				$('#form').submit();
			});

			$('#update-button').on('click', function() {
				const visibleRows = $('.detailRow:visible');
				const checkedCount = visibleRows.find('.checkAll:checked').length;

				// チェックが1つもない場合
				if (checkedCount === 0) {
					alert('明細を選択してください');
					return false;
				}

				// チェックがある場合のみ更新確認
				if (!confirm("更新します。よろしいですか？")) {
					return false;
				}

				$('#form-update').submit();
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

			// 10日締
			$('#cutoff_10').on('click', function () {
				const now = new Date();
				const y = now.getFullYear();
				const m = ('0' + (now.getMonth() + 1)).slice(-2);
				const d = '10';
				$('#billing_date1').val(`${y}-${m}-${'01'}`);
				$('#billing_date2').val(`${y}-${m}-${d}`);
			});

			// 20日締
			$('#cutoff_20').on('click', function () {
				const now = new Date();
				const y = now.getFullYear();
				const m = ('0' + (now.getMonth() + 1)).slice(-2);
				const d = '20';
				$('#billing_date1').val(`${y}-${m}-${11}`);
				$('#billing_date2').val(`${y}-${m}-${d}`);
			});

			// 月末日
			$('#cutoff_end').on('click', function () {
				const today = new Date();
				const day = today.getDate(); // 今日の日にち（1〜31）

				let targetDate;

				if (day <= 10) {
					// 1〜10日は「前月末日」
					targetDate = new Date(today.getFullYear(), today.getMonth(), 0);
				} else {
					// 11日以降は「当月末日」
					targetDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
				}

				const y = targetDate.getFullYear();
				const m = ('0' + (targetDate.getMonth() + 1)).slice(-2);
				const d = ('0' + targetDate.getDate()).slice(-2);

				$('#billing_date1').val(`${y}-${m}-${21}`);
				$('#billing_date2').val(`${y}-${m}-${d}`);
			});

			$('#check_all').on('click', function() {
				if ($(this).prop('checked')) {
					if (billSentDateCheck()) {
						$('.checkAll').each(function() {
								const index = $(this).data('index');
							if (($(this).is(':visible'))
								&&($('#bill_sent_date'+index).val()=='')
								&&($(this).data('planned_deposit_date')!=''))
							{
								$(this).prop('checked', true);
								$(this).closest("tr").addClass("tr-selected");
								// alert(index);
								$('#bill_sent_date' + index).val($('#bill_sent_date').val());
								$('#row_check' + index).val(1);
							}
						});
					} else {
						// チェックを元に戻す
						this.checked = false;
						return;
					}
				} else {
					$('.checkAll').each(function() {
						if ($(this).is(':visible')) {
							$(this).prop('checked',false);
							$(this).closest("tr").removeClass("tr-selected");
							const index = $(this).data('index');
							$('#bill_sent_date' + index).val($(this).data('bill_sent_date'));
						}
					});	
				}
			});

			$('.checkAll').on('change', function() {
				const index = $(this).data('index');
				
				const depositDate = $(this).data('planned_deposit_date');

				if ($(this).prop('checked')) {
					if (billSentDateCheck()) {
						$(this).closest("tr").addClass("tr-selected");
						$('#row_check' + index).val(1);
						if ($('#bill_sent_date' + index).val()=='') { 
							$('#bill_sent_date' + index).val($('#bill_sent_date').val());
						}
					} else {
						// チェックを元に戻す
						this.checked = false;
						return;
					}
				} else {
						$(this).closest("tr").removeClass("tr-selected");
						$('#bill_sent_date'+index).val($(this).data('bill_sent_date'));
						$('#row_check' + index).val(0);
				}
				const visibleRows = $('.detailRow:visible');
				const visibleCheck = $('.checkAll:visible').length;
				const totalVisible = visibleRows.length;
				const checkedVisible = visibleRows.find('.checkAll:checked').length;
				// すべてチェックされていれば「すべてチェック」もONに
				$('#check_all').prop('checked', checkedVisible > 0 && checkedVisible === visibleCheck);

			});

			function billSentDateCheck() {
				const billSentDate = $('#bill_sent_date').val();

				if (billSentDate === '') {
					alert('請求書発送日を入力してください');
					$('#bill_sent_date').focus();
					return false;
				}

				return true;
			}
			$('#not_entered').on('click', function() {
				if ($(this).is(':checked')) $('#search_bill_sent_date').val('');
			});
		</script>
		<!--scripts end-->

	</body>
</html>

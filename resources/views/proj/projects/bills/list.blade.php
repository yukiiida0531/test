<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>請求書一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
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
									<span class="breadcrumb">請求書一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">請求書一覧</div>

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

						<form class="serchForm" id="form" method="get" action="{{url('/proj/bills')}}">

							<!--contents start-->
							<div class="contents">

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
									<div class="input-field">
										<label for="project_id">コード</label>
										<input placeholder="20P0001-01" id="project_id" type="text" class="validate" name="project_id" value="{{old('project_id')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="code">請求コード</label>
										<input placeholder="20P0001-01-01" id="billing_number" type="text" class="validate" name="billing_number" value="{{old('billing_number')}}">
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
									<label>請求担当者名</label>
									<select id="billing_select" class="browser-default select_search" name="billing_pic">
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
									<label>担当者名</label>
									<select id="pic_select" class="browser-default select_search" name="pic">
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
										<label>責任者</label>
										<select id="representative_select" class="browser-default select_search" name="representative_id">
										</select>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item">
										<div class="input-field">
											<label for="">請求金額</label>
											<input type="text" class="numeric validate" name="billing_price1" value="{{old('billing_price1')}}">
											<span>～</span>
											<input type="text" class="numeric validate" name="billing_price2" value="{{old('billing_price2')}}">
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

							<!--searchResultContents start-->
							<div class="searchResultContents">
								<table class="highlight">
									<thead>
										<tr class="centered">
											<th></th>
											<th>コード</th>
											<th>請求コード</th>
											<th>受注先</th>
											<th>件名</th>
											<th>責任者</th>
											<th>請求<br>担当者</th>
											<th>担当者</th>
											<th>請求種別</th>
											<th>請求日</th>
											<th>請求金額</th>
											<th>請求状態</th>
											<th>合計請求書</th>
										</tr>
									</thead>
									<tbody>

									@foreach ($bills as $bill)

									<tr class="{{$bill->projectTotalBill->exists ? 'made' : ''}} {{$bill->projectDetail->parent_id!="" ? 'carryover' : ''}}" data-href="{{url('/proj/projects/'.$bill->projectDetail->project_id.'/'.$bill->projectDetail->detail_number.'/bill')}}">
											<td>
												@if(!$bill->projectTotalBill->exists && !in_array($bill->projectDetail->bill_status, [2,3,21,31]))
												<div class="checkbox">
													<label>
														<input type="checkbox" class="filled-in selected-bill" data-bill_id="{{$bill->id}}" data-subject="{{$bill->projectDetail->subject}}" data-code="{{$bill->projectDetail->full_id}}" name="">
														<span></span>
													</label>
												</div>
												@endif
											</td>
											<td>{{$bill->projectDetail->full_id}}</td>
											<td>{{$bill->full_bill_number}}</td>
											<td class="left-align">{{$bill->projectDetail->project->company->name}}</td>
											<td class="left-align">{{$bill->projectDetail->subject}}</td>
											<td>{{$bill->projectDetail->representative->nickname}}</td>
											<td>{{$bill->projectDetail->billingpic->nickname}}</td>
											<td>{{$bill->projectDetail->getPics()}}</td>
											<td>{{config('common.bill_type')[$bill->projectDetail->project->bill_type]}}</td>
											<td>{{$bill->billing_date}}</td>
											<td class="alignRight">{{number_format($bill->billing_price)}}</td>
											<td>@if($bill->projectDetail->project->bill_type != 0) {{config('common.billStatus')[$bill->projectDetail->bill_status]}} @else ー @endif</td>
											<td>{{$bill->ProjectTotalBill->total_bill_code}}</td>
										</tr>

									@endforeach

									</tbody>
								</table>
								<div class="calc">
									@can('write')
									<div class="child">
										<a href="javascript:void(0);" data-target="modal1" class="waves-effect waves-light modal-trigger" data-merge_type="1">案件名を明細とする（税抜金額・税額をそれぞれ合計）</a>
										<a href="javascript:void(0);" data-target="modal1" class="waves-effect waves-light modal-trigger" data-merge_type="2">案件名を明細とする（税抜金額で合計し消費税再計算）</a>
										<a href="javascript:void(0);" data-target="modal1" class="waves-effect waves-light modal-trigger" data-merge_type="3">請求書の明細を引き継ぐ（税抜金額で合計し消費税再計算）</a>
									</div>
									<a href="javascript:void(0);" class="openChild">選択した請求を合算<img src="{{asset('img/icon_toggle_white_bottom.svg')}}" alt=""></a>
									@endcan
								</div>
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
								@endif

					</div>
					<!--searchResult end-->

				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

	<!--modal(合計請求書作成) start-->
	<div id="modal1" class="modal">
		<div class="modal-content">
			<div class="title">合計請求書作成</div>
				<div class="txtContent">
					<p>下記の合計請求書を作成します。</p>
					<ul>
					</ul>
					<p id="merge-text"></p>
				</div>
				<form method="get" action="{{url('proj/totalbills/create')}}">
					<input type="hidden" name="merge_type" id="merge-type" value="">
					<input type="hidden" name="project_bill_id" id="project-bill-id" value="">
					<!--btnArea start-->
					<div class="btnArea">
						<input type="submit" value="作成" class="waves-effect waves-light">
						<button type="button" class="modal-close waves-effect waves-light">戻る</button>
					</div>
					<!--btnArea end-->
				</form>
			</div>
		</div>
		<!--modal(合計請求書作成) end-->

		<!--scripts start-->
		<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/select2.min.js')}}"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
			var isLoad = true;
			$('.modal-trigger').on('click', function(e){
				let count = $('.selected-bill:checked').length;
				if (count<2) {
					alert('2つ以上の請求書を選択してください。');
					e.preventDefault();
					return false;
				}
				let mergeType = $(this).data('merge_type');
				let text = $(this).text();
				let billIds = "";
				let liList = "";
				let groupCompanyId = "";
				let result = true;
				$('.selected-bill:checked').each(function() {
					currentGroupCompanyId = $(this).data('code').substring(2,3);
					if (groupCompanyId != "" && currentGroupCompanyId != groupCompanyId) {
						alert('同じ売上会社の請求書を選択してください。');
						result = false;
						return false;
					}
					if (groupCompanyId == "") groupCompanyId = currentGroupCompanyId;
					billIds += $(this).data('bill_id') + ",";
					liList += "<li><span>" + $(this).data('code') + "</span><span>" + $(this).data('subject') + "</span></li>";
				});
				if (result) {
					$('#project-bill-id').val(billIds.slice(0, -1));
					$('#modal1').find('ul').html(liList);
					$('#merge-text').text(text);
					$('#merge-type').val(mergeType);
				} else {
					e.preventDefault();
					return false;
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

			$('#submit-button').on('click', function() {
				$('.numeric').each(function() {
					var num = delComma($(this).val());
					$(this).val(num);
				});
				$(this).prop('disabled', true);
				$('#old_representative_id').val($('#representative_select').val());
				$('#old_billing_pic').val($('#billing_select').val());
				$('#old_pic').val($('#pic_select').val());
				$('#form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

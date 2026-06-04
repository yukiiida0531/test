<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>プロジェクト一覧 | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?May2023')}}" rel="stylesheet">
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
								<span class="breadcrumb">プロジェクト一覧</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->

				<!--searchPrd start-->
				<div class="searchPrd">
					<div class="title">プロジェクト一覧</div>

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

					<form method="get" action="{{url('/proj/projects')}}" class="serchForm" id="form">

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
									<label for="company_name">受注先名</label>
									<input placeholder="株式会社〇〇〇〇" id="company_name" type="text" class="validate long" name="company_name" value="{{old('company_name')}}">
								</div>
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

							<!--hiddenArea start-->
							<div class="hiddenArea{{$extraSearch ? ' openArea' : ''}}">

								<!-- item start-->
								<!--
								<div class="item">
									<label>進捗</label>
									<select class="browser-default" name="progress[]">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.progress') as $index => $name)
										<option value="{{$index}}" @if(isset(old('progress')[0]) && old('progress')[0]==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
								</div>
-->
								<!--item end -->

								<!--item start-->
								<div class="item">
									<label class="long">進捗</label>
									<div class="checkbox">
									@foreach(config('common.progress') as $index => $value)
										<label style="margin-right:10px">
											<input type="checkbox" class="filled-in" name="progress[]" value="{{$index}}" @if (null!==old('progress')) @if(in_array($index,old('progress'))) checked="checked" @endif @endif>
											<span>{{$value}}</span>
										</label>
									@endforeach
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
									<label>責任者名</label>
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

								<!--item start-->
								<div class="item">
									<label for="">開始日</label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="started_date1" value="{{old('started_date1')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span>～</span>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="started_date2" value="{{old('started_date2')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label for="">検収予定日</label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="acceptance_date1" value="{{old('acceptance_date1')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span>～</span>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="acceptance_date2" value="{{old('acceptance_date2')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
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

								<!--item start-->
								<div class="item">
									<label>▶　条件指定</label>
									<select class="browser-default" name="bill_condition" style="min-width:300px">
									<option value="0" @if(old('bill_condition')==0)selected @endif>検収予定日と請求日は「AND 条件」で検索</option>
									<option value="1" @if(old('bill_condition')==1)selected @endif>検収予定日と請求日は「 OR 条件」で検索</option>
									</select>
									<span style="font-size:12px">※検収予定日と請求日の両方を指定した場合に有効</span>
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
									<label>売上区分</label>
									<select id="sales_domain" class="browser-default" name="sales_domain">
										<option value="" selected>選択してください。</option>
										@foreach($salesDomains as $domain)
										<option value="{{$domain['domain_id']}}" @if(old('sales_domain')==$domain['domain_id']) selected @endif>{{$domain['domain_name']}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label class="long">売上サブ区分</label>
									<select id="sales_division" class="browser-default" name="sales_division">
										<option value="" disabled selected>選択してください。</option>
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label class="long">請区分</label>
									<select id="contract_type" class="browser-default" name="contract_type">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.contract_type') as $index => $name)
										<option value="{{$index}}" @if(old('contract_type')==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label class="long">請求種別</label>
									<div class="checkbox">
									@foreach(config('common.bill_type') as $index => $value)
										<label style="margin-right:10px">
											<input type="checkbox" class="filled-in" name="bill_type[]" value="{{$index}}" @if (null!==old('bill_type')) @if(in_array($index,old('bill_type'))) checked="checked" @endif @endif>
											<span>{{$value}}</span>
										</label>
									@endforeach
									</div>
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
									<label>書類授受方法</label>
									<div class="checkbox">
										@foreach(config('common.delivery_method') as $index => $value)
										<label>
											<input type="checkbox" class="filled-in delivery_method{{$errors->has('delivery_method')?' is-invalid':''}}" name="delivery_method[]" value="{{$index}}" @if (null!==old('delivery_method')) @if(in_array($index,old('delivery_method'))) checked="checked" @endif @endif>
											<span>{{$value}}</span>
										</label>
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="supplier_name">発注先名</label>
										<input placeholder="株式会社△△△△" id="supplier_name" type="text" class="validate long" name="supplier_name" value="{{old('supplier_name')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="billing_number">請求項番</label>
										<input placeholder="20P0001-01-01" id="billing_number" type="text" class="validate long" name="billing_number" value="{{old('billing_number')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="order_number">注文書番号</label>
										<input placeholder="ABCD-999999" id="order_number" type="text" class="validate long" name="order_number" value="{{old('order_number')}}">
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
									<div class="input-field">
										<label for="">見積金額</label>
										<input type="text" class="numeric validate" name="quoted_price1" value="{{old('quoted_price1')}}">
										<span>～</span>
										<input type="text" class="numeric validate" name="quoted_price2" value="{{old('quoted_price2')}}">
									</div>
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
												<input placeholder="2020-04-01" type="text" class="date-format" name="deposit_date2" value="{{old('deposit_date2')}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item">
										<label class="long">振込先</label>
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
				<div class="searchResult fullWidth">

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

						<!--rightContents start-->
						<div class="rightContents">
							@can('write')
							<a href="{{url('/proj/projects/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
							@endcan
							<a href="{{url('/proj/projects/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
						</div>
						<!--rightContents end-->

					</div>
					<!--searchResultHeader end-->

					@if($total>0)

					<!--searchResultContents start-->
					<div class="searchResultContents">
						<table class="highlight">
							<thead>
								<tr class="centered">
									<th>コード</th>
									<th>伝票</th>
									<th>受注先</th>
									<th>件名</th>
									<th>進捗</th>
									<th>責任者</th>
									<th>請求<br>担当者</th>
									<th>担当者</th>
									<th>開始日</th>
									<th>検収予定日</th>
									@role('system|admin|officer')
									<th>予定原価</th>
									@endrole
									<th>見積金額</th>
									<th>請求金額</th>
									<th>請求種別</th>
									<th>状態</th>
									<th class="linkHead">操作</th>
								</tr>
							</thead>
							<tbody>

								@foreach ($projectDetails as $detail)
								<tr data-href="{{url('/proj/projects/'.$detail->project->id.'/'.$detail->detail_number.'/edit')}}" class="{{$detail->parent_id!="" ? 'carryover' : ''}}">
									<td>{{$detail->full_id}}</td>
									<td><a href="{{url('/proj/projects/'.$detail->project_id.'/'.$detail->detail_number.'/export')}}" class="waves-effect waves-light">DL</a></td>
									<td class="alignLeft">{{$detail->project->company->name}}</td>
									<td class="alignLeft">{{$detail->subject}}</td>
									<td>{{config('common.progress')[$detail->progress]}}</td>
									<td>{{$detail->representative->nickname}}</td>
									<td>{{$detail->billingpic->nickname}}</td>
									<td>{{$detail->getPics()}}</td>
									<td>{{$detail->started_date}}</td>
									<td>{{$detail->acceptance_date}}</td>
									@role('system|admin|officer')
									<td class="alignRight">{{number_format($detail->getCost())}}</td>
									@endrole
									<td class="alignRight">
										@if(($detail->project->bill_type==2 && $detail->detail_number!=1) || ($detail->project->bill_type==0)) ー @else {{$detail->confirmedQuotation->exists ? number_format($detail->confirmedQuotation->quoted_price) : ""}} @endif
									</td>
									<td class="alignRight">
										@php
										$billingPrice = $detail->projectBill->billing_price;
										$billingPrice = isset($billingPrice) ? number_format($billingPrice) : "";
										@endphp
										@if($detail->project->bill_type==0) ー @else {{$billingPrice}} @endif
									</td>
									<td>{{config('common.bill_type')[$detail->project->bill_type]}}</td>
									<td>@if($detail->project->bill_type != 0) {{config('common.billStatus')[$detail->bill_status]}} @else ー @endif</td>
									<td>
										@if ($detail->parent_id=="")
										@if ($detail->project->bill_type == 1 || ($detail->project->bill_type == 2 && $detail->detail_number == 1))
										<a href="{{url('/proj/projects/'.$detail->project_id.'/'.$detail->detail_number.'/quotations')}}" class="waves-effect waves-light">見積</a>
										@endif
										@endif
										@if ($detail->project->bill_type != 0)
										<a href="{{url('/proj/projects/'.$detail->project_id.'/'.$detail->detail_number.'/bill')}}" class="waves-effect waves-light">請求</a>
										@endif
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
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="{{asset('js/select2.min.js')}}"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
	<script>
		var isLoad = true;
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

		$(function() {
			$('#sales_division').find('option').each(function() {
				if ($(this).val() == "{{old('sales_division')}}") {
					$(this).attr("selected", "selected");
				}
			});
		});

		$('#sales_domain').on('change', function() {
			let domains = @json($salesDomains);
			let domain = domains[$(this).val()];
			divisionSelect = $('#sales_division');
			divisionSelect.children().remove();
			option = $('<option>')
				.val('')
				.prop('selected', true)
				.prop('disabled', true)
				.text("{{config('common.select_caption')['']}}");
			divisionSelect.append(option);
			if (domain) {
				domain['divisions'].forEach(function(division) {
					option = $('<option>')
						.val(division['division_id'])
						.text(division['division_name']);
					divisionSelect.append(option);
				})
			}
		});

		$('#sales_domain').trigger('change');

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
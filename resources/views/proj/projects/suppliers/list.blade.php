<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>発注一覧 | プライムグループ社内システム</title>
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
								<span class="breadcrumb">発注一覧</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->

				<!--searchPrd start-->
				<div class="searchPrd">
					<div class="title">発注一覧</div>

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

					<form class="serchForm" id="form" method="get" action="{{url('/proj/suppliers')}}">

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
									<label for="code">コード</label>
									<input placeholder="20P0001-01" id="project_id" type="text" class="validate" name="project_id" value="{{old('project_id')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label for="company_name">発注先名</label>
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

							<!--item start-->
							<div class="item">
								<label>発注種別</label>
								<select class="browser-default" name="order_id">
									<option value="" selected>選択してください。</option>
									@foreach($orders as $order)
									<option value="{{$order->id}}" @if(old('order_id')==$order->id) selected @endif>{{$order->name}}</option>
									@endforeach
								</select>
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
									<label>担当者名</label>
									<select id="user_select" class="browser-default select_search" name="user_id">
										<option value="" selected>選択してください。</option>
										@foreach($users as $user)
										@if ($user['retired']==0)
										<option value="{{$user['id']}}" @if(old('user_id')==$user['id']) selected @endif>{{$user['name']}}</option>
										@endif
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
									<label for="">契約更新日</label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="renewal_date1" value="{{old('renewal_date1')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span>～</span>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" name="renewal_date2" value="{{old('renewal_date2')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label for="">支払予定日</label>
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

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="">発注予算</label>
										<input type="text" class="numeric validate" name="order_price1" value="{{old('order_price1')}}">
										<span>～</span>
										<input type="text" class="numeric validate" name="order_price2" value="{{old('order_price2')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>支払種別</label>
									@php
									$oldPaymentStatus = old('payment_status')===null ? -1 : old('payment_status');
									@endphp
									<select class="browser-default" name="payment_status">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.paymentStatus') as $index => $value)
										<option value="{{$index}}" @if($oldPaymentStatus==$index) selected @endif>{{$value}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="approval_code">稟議書番号</label>
										<input placeholder="26P-0123" type="text" class="validate" name="approval_code" value="{{old('approval_code')}}">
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
						<input type="hidden" id="old_user_id" name="old_user_id"  value="{{old('old_user_id')}}">

					</form>

				</div>
				<!--searchPrd end-->

				<!--searchResult start-->
				<div class="searchResult fullWidth">

					<!--searchResultHeader start-->
					<div class="searchResultHeader">

						<!--leftContents start-->
						@php $total = count($suppliers)>0 ? $suppliers->total() : 0; @endphp
						<div class="leftContents">
							<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
							<div class="resultPagination">
								@if(count($suppliers)>0) {{$suppliers->appends(request()->input())->links()}} @endif
							</div>
						</div>
						<!--leftContents end-->

						<!--rightContents start-->
						<div class="rightContents">
							<a href="{{url('/proj/suppliers/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
						</div>
						<!--rightContents end-->

					</div>
					<!--searchResultHeader end-->

					@if($total > 0)

					<!--searchResultContents start-->
					<div class="searchResultContents">
						<table class="highlight">
							<thead>
								<tr class="centered">
									<th>コード</th>
									<th>発注コード</th>
									<th>発注先</th>
									<th>発注種別</th>
									<th>件名</th>
									<th>担当者</th>
									<th>契約更新日</th>
									<th>発注予算</th>
									<th>支払予定日</th>
									<th>支払状態</th>
								</tr>
							</thead>
							<tbody>

								@foreach ($suppliers as $supplier)

								<tr data-href="{{url('/proj/projects/'.$supplier->projectDetail->project_id.'/'.$supplier->projectDetail->detail_number.'/suppliers')}}">
									<td>{{$supplier->projectDetail->full_id}}</td>
									<td>{{$supplier->full_supplier_number}}</td>
									<td class="left-align">{{$supplier->company->name}}</td>
									<td>{{$supplier->order->name}}</td>
									<td class="left-align">{{$supplier->projectDetail->subject}}</td>
									<td>{{$supplier->user->nickname}}</td>
									<td>{{$supplier->order->renew ? $supplier->renewal_date : 'ー'}}</td>
									<td class="alignRight">{{number_format($supplier->order_price)}}</td>
									<td>{{$supplier->payment_date}}</td>
									<td>{{config('common.paymentStatus')[$supplier->payment_status]}}</td>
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
								@if(count($suppliers)>0) {{$suppliers->appends(request()->input())->links()}} @endif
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
			
		$('#including_retirees').on('change', function() {
			if ($(this).prop("checked") == false) isLoad = false;
			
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
				$('#user_select').find('option').each(function() {
					if ($(this).val() == $('#old_user_id').val()) {
						$('#user_select').val($('#old_user_id').val()).trigger("change");
					}
				});

			}
		});

		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			$('#old_user_id').val($('#user_select').val());
			$('#form').submit();
		});

	</script>
	<!--scripts end-->

</body>

</html>
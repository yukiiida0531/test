<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>合計請求書 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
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
				<div class="oneColumn oneColumnBgColor">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									@if(isset($search) && $search['type'] == 'totalbills')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.totalbill_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">請求情報</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<!--tab start-->
						<div class="tab">
							<ul>
								<li><a href="{{url('/proj/totalbills/'.$totalBill->id)}}">合計請求書</a></li>
								<li><a href="{{url('/proj/totalbills/'.$totalBill->id.'/delivery')}}">合計納品書</a></li>
								<li><span>請求情報</span></li>
								<li><a href="{{url('/proj/totalbills/'.$totalBill->id.'/bills')}}">合計元請求書一覧</a></li>
							</ul>
						</div>
						<!--tab end-->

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
								@if ($errors->has('All'))
								<li>
									<div class="inner">{{$errors->first('All')}}</div>
								</li>
								@endif
								@foreach ($errors->keys() as $key)
								<li>
									<div class="inner">{{$errors->first($key)}}</div>
								</li>
								@endforeach
							</ul>
						</div>
						@endif

						<form id="form" method="post" action="{{url('/proj/totalbills/'.$totalBill->id.'/info')}}">
							@csrf

							@php
								$company = $totalBill->company;
								$groupCompany = $totalBill->groupCompany;
							@endphp

							<!--itemWrap start-->
							<div class="itemWrap border">

								<div class="title mb">基本情報</div>

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label class="t5">売上会社</label>
										<input type="text" name="" value="{{$groupCompany->name}}" readonly>
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap">

								<div class="title mb">受注先情報</div>

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">受注先</label>
										<div class="orderPersonWrap">
											<input readonly type="text" class="short" value="{{str_pad($company->id, 5, 0, STR_PAD_LEFT)}}">
											<a href="{{url('/proj/companies/'.$company->id.'/edit')}}"><span>{{$company->name}}</span></a>
										</div>
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap">

								@php
									$firstProject = $totalBill->projectBills[0]->projectDetail;
								@endphp

								<div class="title mb">プロジェクト共通情報</div>

								<!--item start-->
								<div class="item itemFlex">
									<label>請求状態</label>
									<select class="browser-default{{$errors->has('bill_status')?' is-invalid':''}}" name="bill_status">
										@foreach(config('common.billStatusWithoutDeposit') as $index => $name)
										<option value="{{$index}}" @if(old('bill_status', $totalBill->bill_status)==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
									@if ($errors->has('bill_status'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('bill_status')}}</strong>
										</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">請求日</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('billing_date')?' is-invalid':''}}" name="billing_date" value="{{old('billing_date', $totalBill->billing_date)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										@if ($errors->has('billing_date'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('billing_date') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">請求書発送日</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('bill_sent_date')?' is-invalid':''}}" name="bill_sent_date" value="{{old('bill_sent_date', $firstProject->bill_sent_date)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										@if ($errors->has('bill_sent_date'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('bill_sent_date') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label>支払条件</label>
										<span class="DisplayTerms" id="payment-text">{{$firstProject->cut_off_day}}日締め　/　{{$firstProject->payment_term}}ヵ月後　　{{$firstProject->payment_day}}日支払</span>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">入金予定日</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('planned_deposit_date')?' is-invalid':''}}" name="planned_deposit_date" value="{{old('planned_deposit_date', $firstProject->planned_deposit_date)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										@if ($errors->has('planned_deposit_date'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('planned_deposit_date') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								@can('write')
								<button type="button" class="submit waves-effect waves-light" id="submit-button">更新</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
								@endcan
							</div>
							<!--btnArea end-->

						</form>

					</div>
					<!--prdMod end-->

				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

		  <!-- modal(枝番追加) start -->
			<div id="modal1" class="modal">
				<div class="modal-content">
					<div class="title">枝番追加</div>

					<div id="error-result"></div>

					<form method="" action="">

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>コード</label>
								<input type="text" class="" value="{{$firstProject->full_id}}" readonly>
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>件名</label>
								<input type="text" class="readonly_full" value="{{$firstProject->subject}}" readonly>
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>受注先</label>
								<input type="text" class="readonly_full" value="{{$firstProject->project->company->name}}" readonly>
							</div>
						</div>
						<!--item end-->

						<!--formTable start-->
						<div class="formTable">
							<table>
								<thead>
									<tr>
										<th class="deleteBtn"></th>
										<th>複写元</th>
										<th>枝番</th>
										<th>開始日</th>
										<th>受注確定日</th>
										<th>検収予定日</th>
										<th>予算</th>
									</tr>
								</thead>
								<tbody>

									@foreach($firstProject->project->projectDetails as $index => $detail)
									<tr>
										<td>
										</td>
										<td class="alignCenter">
											<label>
												<input class="with-gap" name="radio" id="detail_{{$detail->detail_number}}" type="radio" @if($index==0) checked @endif/>
												<span></span>
											</label>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="center-align" value="{{str_pad($detail->detail_number, 2, "0", STR_PAD_LEFT)}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="center-align" id="started_date_{{$detail->detail_number}}" value="{{$detail->started_date}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="center-align" id="order_date_{{$detail->detail_number}}" value="{{$detail->order_date}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="center-align" id="acceptance_date_{{$detail->detail_number}}" value="{{$detail->acceptance_date}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="right-align" id="budget_{{$detail->detail_number}}" value="{{$detail->budget}}" readonly>
												<span class="unit">円</span>
											</div>
										</td>
									</tr>
									@endforeach

								</tbody>
							</table>

						</div>
						<!--formTable end-->

						<!--item start-->
						<div class="item itemFlex ">
							<div class="input-field">
								<label>複写数</label>
	              <select class="browser-default" name="number_of_copy" id="number_of_copy">
									@for($i=1; $i<12; $i++)
									<option value="{{$i}}" @if(old('number_of_copy')==$i) selected @endif>{{$i}}</option>
									@endfor
								</select>
								<a href="" class="button" id="add-branch">複写</a>
							</div>
						</div>
						<!--item end-->

						<!--btnArea start-->
						<div class="btnArea">
							<a href="" class="waves-effect waves-light link" id="create-branch">枝番作成</a>
							<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
						</div>
						<!--btnArea end-->


					</form>
				</div>
			</div>
			<!--modal(枝番追加) end-->

			<!--modal(受注先検索) start-->
			<div id="modal2" class="modal">
				<div class="modal-content">
						<div class="title">受注先検索</div>
						<form action="">

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label>取引先コード</label>
										<input type="text" class="" name="code" id="search_company_id">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label>取引先名</label>
										<input type="text" class="long" name="code" id="search_company_name">
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

						<!--btnArea start-->
						<div class="btnArea">
							<a href="javascript:void(0);" class="waves-effect waves-light link" id="search_clients">検索</a>
							<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearClientSearch();">クリア</a>
							<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
						</div>
						<!--btnArea end-->

					</form>

					<div id="modal-result"></div>

				</div>
			</div>
			<!--modal(受注先検索) end-->

		<!--scripts start-->
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>

		$('input[name="billing_date"]').on('change', function() {
			if ($('input[name="planned_deposit_date"]').val()) return;
			let cutOffDay = @json($firstProject->cut_off_day);
			let paymentTerm = @json($firstProject->payment_term);
			let paymentDay = @json($firstProject->payment_day);

			if (!$('input[name="billing_date"]').val()) return;

			if(cutOffDay == "0"){
				cutOffDay = "30";
				paymentTerm = "01";
				paymentDay = "30";
			}

			let billingDate = new Date($('input[name="billing_date"]').val());
			let billingYear = billingDate.getFullYear();
			let billingMonth = billingDate.getMonth()+1;
			let billingDay = billingDate.getDate();

			var lastDay = getLastDay(billingYear, billingMonth);

			if(parseInt(lastDay) == parseInt(billingDay)){
				billingDay = 30;
			}

			if(parseInt(billingDay) > parseInt(cutOffDay)){
				paymentTerm = parseInt(paymentTerm, 10) + 1;
			}

			let depositYear = billingYear;
			let depositMonth = parseInt(billingMonth, 10) + parseInt(paymentTerm, 10);

			if(parseInt(depositMonth) > 12){
				depositMonth = parseInt(depositMonth, 10) - 12;
				depositYear  = parseInt(depositYear, 10) + 1;
			}

			let depositDay = 0;
			if(parseInt(paymentDay) >= 30){
				lastDay = getLastDay(depositYear, depositMonth);
				depositDay = lastDay;
			}else{
				depositDay = paymentDay;
			}

			$('input[name="planned_deposit_date"]').val(depositYear+'-'+zeroPadding(depositMonth,2)+'-'+zeroPadding(depositDay,2));

			calcBillingPrice();
		})

		function getLastDay(year, month){
			var lastday, nextYear, nextMonth;

			if (month == 12){
				nextYear = parseInt(year, 10) + 1;
				nextMonth = 1;

			}else{
				nextYear = year;
				nextMonth = parseInt(month, 10) + 1;
			}

			lastday = new Date(nextYear, (parseInt(nextMonth - 1)), 0);
			lastday = lastday.getDate();

			return lastday;
		}

		function zeroPadding(num,length){
		    return ('0000000000' + num).slice(-length);
		}
		$('#submit-button').on('click', function() {
			$('#form').submit();
		});

    </script>

		<!--scripts end-->

	</body>
</html>

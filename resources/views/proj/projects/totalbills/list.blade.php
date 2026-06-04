<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>合計請求書一覧 |  プライムグループ社内システム</title>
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
				<div class="oneColumn">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									<span class="breadcrumb">合計請求書一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">合計請求書一覧</div>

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

						<form class="serchForm" id="form" method="get" action="{{url('/proj/totalbills')}}">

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
										<label for="code">請求コード</label>
										<input placeholder="20GP0001" type="text" class="validate" name="total_bill_code" value="{{old('total_bill_code')}}">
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
										<label for="title">件名</label>
										<input placeholder="〇〇〇〇アプリ開発" id="title" type="text" class="long" name="title" value="{{old('title')}}">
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
										<label>請求状態</label>
										<select class="browser-default" name="bill_status">
											<option value="" selected>選択してください。</option>
											@foreach(config('common.billStatus') as $index => $value)
											<option value="{{$index}}" @if(isset(old('bill_status')[0]) && old('bill_status')[0]==strval($index)) selected @endif>{{$value}}</option>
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
											<th>コード</th>
											<th>受注先</th>
											<th>件名</th>
											<th>責任者</th>
											<th>請求項番</th>
											<th>請求日</th>
											<th>請求金額</th>
											<th>請求状態</th>
										</tr>
									</thead>
									<tbody>

                    @foreach ($bills as $bill)

                    <tr data-href="{{url('/proj/totalbills/'.$bill->id)}}">
											<td>{{$bill->total_bill_code}}</td>
											<td class="left-align">{{$bill->company->name}}</td>
											<td class="left-align">{{$bill->title}}</td>
											<td>{{$bill->representatives}}</td>
											<td class="left-align wrapFull">{{$bill->bill_numbers}}</td>
											<td>{{$bill->billing_date}}</td>
											<td class="alignRight">{{number_format($bill->billing_price)}}</td>
											<td>{{config('common.billStatus')[$bill->bill_status]}}</td>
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

	<!--scripts start-->
	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
	<script>
		$(document).ready(function(){
			$('.numeric').each(function() {
				var num = addComma($(this).val());
				$(this).val(num);
			});
		});
		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			$('#form').submit();
		});

	</script>
	<!--scripts end-->

	</body>
</html>

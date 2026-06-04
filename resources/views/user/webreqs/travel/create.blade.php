<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>旅費・仮払申請 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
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
									<span class="breadcrumb">旅費・仮払申請</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					@if ($errors->any())
					<div class="errorBox webreq">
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

          @php $date = date("Y-m-d"); @endphp

					<form method="post" action="{{url('/user/webreq/travel')}}" id="form" class="smallForm z-depth-3">
            @csrf

						<div class="title">旅費・仮払申請</div>

						<div class="contents">

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>申請日</label>
									<input type="text" readonly value="{{$date}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<label>出張先</label>
								<select class="browser-default{{$errors->has('prefecture')?' is-invalid':''}}" name="prefecture">
              		<option value="" disabled selected>選択してください。</option>
                  @foreach(config('pref') as $index => $name)
                  <option value="{{$index}}" @if(old('prefecture')==$index) selected @endif>{{$name}}</option>
                  @endforeach
              	</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>プロジェクトコード</label>
									<input placeholder="20P0001-01" type="text" class="{{$errors->has('project_full_id')?' is-invalid':''}}" name="project_full_id" value="{{old('project_full_id')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>出張先詳細</label>
									<input placeholder="株式会社〇〇〇〇" type="text" class="long{{$errors->has('destination')?' is-invalid':''}}" name="destination" value="{{old('destination')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">出張期間（自）</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('start_date')?' is-invalid':''}}" name="start_date" value="{{old('start_date', $date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">出張期間（至）</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('end_date')?' is-invalid':''}}" name="end_date" value="{{old('end_date', $date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>出張目的</label>
									<input placeholder="打ち合わせ" type="text" class="long{{$errors->has('purpose')?' is-invalid':''}}" name="purpose" value="{{old('purpose')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>精算予定日時</label>
									<div class="toWrap">
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('settlement_date')?' is-invalid':''}}" name="settlement_date" value="{{old('settlement_date')}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
										</div>
									</div>
									<div class="toWrap">
											@include('common.timestamp_working',['select_name' => 'settlement_time', 'value' => old('settlement_time', null)])
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">仮払</div>
								<label>
									<input class="with-gap{{$errors->has('is_temp_payment')?' is-invalid':''}}" name="is_temp_payment" type="radio" value="false" {{old('is_temp_payment','false')=='false'?'checked':''}}/>
									<span>不要</span>
								</label>
								<label>
									<input class="with-gap{{$errors->has('is_temp_payment')?' is-invalid':''}}" name="is_temp_payment" type="radio" value="true" {{old('is_temp_payment','false')=='true'?'checked':''}}/>
									<span>要</span>
								</label>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>仮払受取予定日時</label>
									<div class="toWrap">
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('receipt_date')?' is-invalid':''}}" name="receipt_date" value="{{old('receipt_date')}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
										</div>
									</div>
									<div class="toWrap">
										@include('common.timestamp_working',['select_name' => 'receipt_time', 'value' => old('receipt_time', null)])
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>仮払金額</label>
									<input type="text" class="numeric short{{$errors->has('temp_payment_price')?' is-invalid':''}}" name="temp_payment_price" value="{{old('temp_payment_price')}}">
									<span class="unit">円</span>
								</div>
							</div>
							<!--item end-->

						<!--item start-->
						<div class="item itemFlex">
							<div class="input-field">
							<label>備考</label>
							<textarea name="note" class="{{$errors->has('note')?' is-invalid':''}}" id="" cols="30" rows="10">{{old('note')}}</textarea>
							</div>
						</div>
						<!--item end-->

						</div>

						<!--btnArea start-->
						<div class="btnArea">
							<button type="button" class="submit waves-effect waves-light" id="submit-button">申請</button>
							<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
						</div>
						<!--btnArea end-->


					</form>

				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->


		<!--scripts start-->
		<script src="{{asset('js/bundle.js')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
			$(function() {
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
				$('form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

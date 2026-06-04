<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>遅刻・早退申請 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">遅刻・早退申請</span>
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

					<form method="post" action="{{url('/user/webreq/tardy')}}" id="form" class="smallForm z-depth-3">
            @csrf

						<div class="title">遅刻・早退申請</div>

						<div class="contents">

							<!--item start-->
							<div class="item itemFlex">
								<label>種別</label>
								<select class="browser-default{{$errors->has('public_type')?' is-invalid':''}}" name="public_type">
									<option value="" disabled selected>選択してください。</option>
                  @foreach(config('common.public_and_private_type') as $index => $type)
                  <option value="{{$index}}"  @if(old('public_type')==$index) selected @endif>{{$type}}</option>
                  @endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<label>申請</label>
								<select class="browser-default{{$errors->has('tardy_type')?' is-invalid':''}}" name="tardy_type">
									<option value="" disabled selected>選択してください。</option>
                  @foreach(config('common.tardy_type') as $index => $type)
                  <option value="{{$index}}" @if(old('tardy_type')==$index) selected @endif >{{$type}}</option>
                  @endforeach
								</select>
							</div>
							<!--item end-->

              @php $date = date("Y-m-d"); @endphp

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">取得日（自）</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('date')?' is-invalid':''}}" name="date" value="{{old('date', $date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label for="">取得時間（自）</label>
									<input placeholder="--" type="text" class="short{{$errors->has('start_time_h')||$errors->has('start_time')?' is-invalid':''}}" name="start_time_h" value="{{old('start_time_h')}}">
									<span class="unit">：</span>
									<input placeholder="--" type="text" class="short{{$errors->has('start_time_m')||$errors->has('start_time')?' is-invalid':''}}" name="start_time_m" value="{{old('start_time_m')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label for="">取得時間（至）</label>
									<input placeholder="--" type="text" class="short{{$errors->has('end_time_h')||$errors->has('end_time')?' is-invalid':''}}" name="end_time_h" value="{{old('end_time_h')}}">
									<span class="unit">：</span>
									<input placeholder="--" type="text" class="short{{$errors->has('end_time_m')||$errors->has('end_time')?' is-invalid':''}}" name="end_time_m" value="{{old('end_time_m')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>事由</label>
									<textarea name="note" class="{{$errors->has('end_time')?'is-invalid':''}}" id="" cols="30" rows="10">{{old('note')}}</textarea>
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
			$('#submit-button').on('click', function() {
				$(this).prop('disabled', true);
				$('form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

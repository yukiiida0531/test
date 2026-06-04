<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>在宅勤務申請 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">在宅勤務申請</span>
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

					<form method="post" action="{{url('/user/webreq/remote')}}" id="form" class="smallForm z-depth-3">
						@csrf

						<div class="title">在宅勤務申請</div>

						<div class="contents">


						@php $date = date("Y-m-d"); @endphp
							<!--item start-->
							<div class="item itemFlex" id="start-date">
								<div class="title">在宅勤務日</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('remote_date')?' is-invalid':''}}" name="remote_date" value="{{old('remote_date', $nextWorkingDay)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->


							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>備考</label>
									<textarea name="note" class="{{$errors->has('note')?'is-invalid':''}}" id="" cols="30" rows="2" style="min-height:50px">{{old('note')}}</textarea>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone" style="padding-top:0px;padding-bottom:0px">
									<p class="" style="font-size:13px;color:red">
										<span style="font-weight:bold">※申請時の注意※</span><br>
										・前日営業日の15時迄に申請してください。</br>
										</span>
									</p>
							</div>
							<!--item end-->

						</div>
						<!--btnArea start-->
						<div class="btnArea">
							<button type="button" class="submit waves-effect waves-light" id="submit-button">申請</button>
							<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
						</div>
						<!--btnArea end-->
						<input type="hidden" name="request_type" value="1">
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

		});

		$('#submit-button').on('click', function() {
			$(this).prop('disabled', true);
			$('form').submit();
		});
	

		$(document).on('click', '.datepicker-done', function(){
		var target = $(this).closest('.modal');
				setTimeout(function(){
					target.siblings('input').change();
				},100);
		});

		// 日付編集
		function editDate(ymd) {
			if (ymd.length == 8 && $.isNumeric(ymd)) {
				return ymd.replace(/(\d{4})(\d{2})(\d{2})/g, "$1-$2-$3");
			} else {
				return ymd;
			}
		}

	</script>
	<!--scripts end-->

	</body>
</html>

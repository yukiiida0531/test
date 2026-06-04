<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>システム設定追加 | システム設定一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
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
									@if($search['type'] == 'settings')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.setting_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">システム設定追加</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">システム設定追加</div>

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
							</ul>
						</div>
						@endif

						<form id="form" method="post" action="{{url('/mng/settings')}}">
              @csrf

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="setting_key">キー</label>
										<input type="text" class="long {{$errors->has('setting_key')?' is-invalid':''}}" name="setting_key" value="{{old('setting_key')}}">
										@if ($errors->has('setting_key'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('setting_key') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="key_name">キー名</label>
										<input type="text" class="long {{$errors->has('key_name')?' is-invalid':''}}" name="key_name" value="{{old('key_name')}}">
										@if ($errors->has('key_name'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('key_name') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->
								@php
									$initialStartDate = null!==config('common.initial_start_date') ? config('common.initial_start_date') : '2020-04-01';
									$initialEndDate =   null!==config('common.initial_end_date') ? config('common.initial_end_date') : '2999-12-31';
								@endphp
								<!--item start-->
								<div class="item itemFlex">
									<div class="title">適用開始日</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('effective_start_date')?' is-invalid':''}}" name="effective_start_date" value="{{old('effective_start_date',$initialStartDate)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										@if ($errors->has('effective_start_date'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('effective_start_date')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">適用終了日</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2024-04-01" type="text" class="date-format {{$errors->has('effective_end_date')?' is-invalid':''}}" name="effective_end_date" value="{{old('effective_end_date',$initialEndDate)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										@if ($errors->has('effective_end_date'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('effective_end_date')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="setting_value">設定値</label>
										<input type="text" class="long {{$errors->has('setting_value')?' is-invalid':''}}" name="setting_value" value="{{old('setting_value')}}">
										@if ($errors->has('key_name'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('setting_value') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
									<label>備考・設定内容</label>
									<textarea class="auto-resize {{$errors->has('note')?'is-invalid':''}}" name="note" cols="30" rows="10">{{old('note')}}</textarea>
									</div>
									@if ($errors->has('note'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('note') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<button type="button" class="submit waves-effect waves-light" id="submit-button">登録</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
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
			$('#report_entry').trigger('change');
		});
		$('#report_entry').on('change', function() {
			if ($(this).val() == 1) {
				$('.dailyReportCheck').css("display", "flex");
			} else {
				$(".daily_report_check").val('0');
				$('.dailyReportCheck').css("display", "none");
			}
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

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>基準時間追加 | 基準時間一覧 |  プライムグループ社内システム</title>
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
									@if($search['type'] == 'employees')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.employee_search_type')[$search['sub_type']]}}</a>
									@endif
									@if($search['type'] == 'reports')
									<a href="{{url('/mng/'.$search['sub_type'].'/list')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.report_search_type')[$search['sub_type']]}}</a>
									@endif
									<a href="{{url('/mng/basetimes/'.$employeeCode)}}" class="breadcrumb">基準時間一覧</a>
									<span class="breadcrumb">基準時間追加</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">基準時間追加 ({{$employeeCode}}:{{$name}})</div>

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
							</ul>
						</div>
						@endif

						<form id="form" method="post" action="{{url('/mng/basetimes/'.$employeeCode)}}">
							@csrf

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">期間</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('started_date')||$errors->has('date')?' is-invalid':''}}" name="started_date" value="{{old('started_date')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										<span>～</span>
										<div class="pickerBoxWrap">
											<input placeholder="2021-03-31" type="text" class="date-format {{$errors->has('ended_date')||$errors->has('date')?' is-invalid':''}}" name="ended_date" value="{{old('ended_date')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										@foreach(['started_date', 'ended_date', 'date'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
                  </div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>始業時間</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('start_time_h')||$errors->has('start_time')?' is-invalid':''}}" name="start_time_h" id="" placeholder="--" value="{{old('start_time_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('start_time_m')||$errors->has('start_time')?' is-invalid':''}}" name="start_time_m" id="" placeholder="--" value="{{old('start_time_m')}}">
										</div>
										@foreach(['start_time_h', 'start_time_m', 'start_time'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>終業時間</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('end_time_h')||$errors->has('end_time')?' is-invalid':''}}" name="end_time_h" id="" placeholder="--" value="{{old('end_time_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('end_time_m')||$errors->has('end_time')?' is-invalid':''}}" name="end_time_m" id="" placeholder="--" value="{{old('end_time_m')}}">
										</div>
										@foreach(['end_time_h', 'end_time_m', 'end_time'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>AM終業時間</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('am_end_time_h')||$errors->has('am_end_time')?' is-invalid':''}}" name="am_end_time_h" id="" placeholder="--" value="{{old('am_end_time_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('am_end_time_m')||$errors->has('am_end_time')?' is-invalid':''}}" name="am_end_time_m" id="" placeholder="--" value="{{old('am_end_time_m')}}">
										</div>
										@foreach(['am_end_time_h', 'am_end_time_m', 'am_end_time'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>PM始業時間</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('pm_start_time_h')||$errors->has('pm_start_time')?' is-invalid':''}}" name="pm_start_time_h" id="" placeholder="--" value="{{old('pm_start_time_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('pm_start_time_m')||$errors->has('pm_start_time')?' is-invalid':''}}" name="pm_start_time_m" id="" placeholder="--" value="{{old('pm_start_time_m')}}">
										</div>
										@foreach(['pm_start_time_h', 'pm_start_time_m', 'pm_start_time'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>休憩時間１</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('break_start_time1_h')||$errors->has('break_start_time1')?' is-invalid':''}}" name="break_start_time1_h" id="" placeholder="--" value="{{old('break_start_time1_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_start_time1_m')||$errors->has('break_start_time1')?' is-invalid':''}}" name="break_start_time1_m" id="" placeholder="--" value="{{old('break_start_time1_m')}}">
											<span class="unit">～</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time1_h')||$errors->has('break_end_time1')?' is-invalid':''}}" name="break_end_time1_h" id="" placeholder="--" value="{{old('break_end_time1_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time1_m')||$errors->has('break_end_time1')?' is-invalid':''}}" name="break_end_time1_m" id="" placeholder="--" value="{{old('break_end_time1_m')}}">
										</div>
										@foreach(['break_start_time1_h', 'break_start_time1_m', 'break_start_time1', 'break_end_time1_h', 'break_end_time1_m', 'break_end_time1'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>休憩時間２</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('break_start_time2_h')||$errors->has('break_start_time2')?' is-invalid':''}}" name="break_start_time2_h" id="" placeholder="--" value="{{old('break_start_time2_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_start_time2_m')||$errors->has('break_start_time2')?' is-invalid':''}}" name="break_start_time2_m" id="" placeholder="--" value="{{old('break_start_time2_m')}}">
											<span class="unit">～</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time2_h')||$errors->has('break_end_time2')?' is-invalid':''}}" name="break_end_time2_h" id="" placeholder="--" value="{{old('break_end_time2_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time2_m')||$errors->has('break_end_time2')?' is-invalid':''}}" name="break_end_time2_m" id="" placeholder="--" value="{{old('break_end_time2_m')}}">
										</div>
										@foreach(['break_start_time2_h', 'break_start_time2_m', 'break_start_time2', 'break_end_time2_h', 'break_end_time2_m', 'break_end_time2'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>休憩時間３</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('break_start_time3_h')||$errors->has('break_start_time3')?' is-invalid':''}}" name="break_start_time3_h" id="" placeholder="--" value="{{old('break_start_time3_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_start_time3_m')||$errors->has('break_start_time3')?' is-invalid':''}}" name="break_start_time3_m" id="" placeholder="--" value="{{old('break_start_time3_m')}}">
											<span class="unit">～</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time3_h')||$errors->has('break_end_time3')?' is-invalid':''}}" name="break_end_time3_h" id="" placeholder="--" value="{{old('break_end_time3_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time3_m')||$errors->has('break_end_time3')?' is-invalid':''}}" name="break_end_time3_m" id="" placeholder="--" value="{{old('break_end_time3_m')}}">
										</div>
										@foreach(['break_start_time3_h', 'break_start_time3_m', 'break_start_time3', 'break_end_time3_h', 'break_end_time3_m', 'break_end_time3'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>休憩時間４</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('break_start_time4_h')||$errors->has('break_start_time4')?' is-invalid':''}}" name="break_start_time4_h" id="" placeholder="--" value="{{old('break_start_time4_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_start_time4_m')||$errors->has('break_start_time4')?' is-invalid':''}}" name="break_start_time4_m" id="" placeholder="--" value="{{old('break_start_time4_m')}}">
											<span class="unit">～</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time4_h')||$errors->has('break_end_time4')?' is-invalid':''}}" name="break_end_time4_h" id="" placeholder="--" value="{{old('break_end_time4_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time4_m')||$errors->has('break_end_time4')?' is-invalid':''}}" name="break_end_time4_m" id="" placeholder="--" value="{{old('break_end_time4_m')}}">
										</div>
										@foreach(['break_start_time4_h', 'break_start_time4_m', 'break_start_time4', 'break_end_time4_h', 'break_end_time4_m', 'break_end_time4'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>休憩時間５</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('break_start_time5_h')||$errors->has('break_start_time5')?' is-invalid':''}}" name="break_start_time5_h" id="" placeholder="--" value="{{old('break_start_time5_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_start_time5_m')||$errors->has('break_start_time5')?' is-invalid':''}}" name="break_start_time5_m" id="" placeholder="--" value="{{old('break_start_time5_m')}}">
											<span class="unit">～</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time5_h')||$errors->has('break_end_time5')?' is-invalid':''}}" name="break_end_time5_h" id="" placeholder="--" value="{{old('break_end_time5_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time5_m')||$errors->has('break_end_time5')?' is-invalid':''}}" name="break_end_time5_m" id="" placeholder="--" value="{{old('break_end_time5_m')}}">
										</div>
										@foreach(['break_start_time5_h', 'break_start_time5_m', 'break_start_time5', 'break_end_time5_h', 'break_end_time5_m', 'break_end_time5'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>休憩時間６</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="shortest_time{{$errors->has('break_start_time6_h')||$errors->has('break_start_time6')?' is-invalid':''}}" name="break_start_time6_h" id="" placeholder="--" value="{{old('break_start_time6_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_start_time6_m')||$errors->has('break_start_time6')?' is-invalid':''}}" name="break_start_time6_m" id="" placeholder="--" value="{{old('break_start_time6_m')}}">
											<span class="unit">～</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time6_h')||$errors->has('break_end_time6')?' is-invalid':''}}" name="break_end_time6_h" id="" placeholder="--" value="{{old('break_end_time6_h')}}">
											<span class="unit">:</span>
											<input type="text" class="shortest_time{{$errors->has('break_end_time6_m')||$errors->has('break_end_time6')?' is-invalid':''}}" name="break_end_time6_m" id="" placeholder="--" value="{{old('break_end_time6_m')}}">
										</div>
										@foreach(['break_start_time6_h', 'break_start_time6_m', 'break_start_time6', 'break_end_time6_h', 'break_end_time6_m', 'break_end_time6'] as $key)
										@if ($errors->has($key))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first($key)}}</strong>
										</span>
										@break
										@endif
										@endforeach
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<button type="button" class="submit waves-effect waves-light" id="submit-button">登録</button>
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
			$('#submit-button').on('click', function() {
				$(this).prop('disabled', true);
				$('form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

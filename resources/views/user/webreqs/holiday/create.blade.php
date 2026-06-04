<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>休暇申請 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
		<style type="text/css">
		<!--
			.days {
				font-size:14px;font-weight:700;
			}
			.paidHoliday {
				margin-top:5px;
				margin-bottom:15px;
				border:solid 1px #ffffff;
				font-size:13px;
				max-width:460px;
			}
			.paidHoliday td{
				text-align:center;
				width:150px;
				border:solid 1px #BFBFBF;
			}
			.this{
				padding-top:2px;
				padding-bottom:2px;
				background-color:#e5e5ff;
				font-weight:600
			}
			.next{
				padding-top:2px;
				padding-bottom:2px;
				background-color:#FFEBFF;
				font-weight:600
			}
		-->
		</style>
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
									<span class="breadcrumb">休暇申請</span>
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

					<form method="post" action="{{url('/user/webreq/holiday')}}" id="form" class="smallForm z-depth-3">
						@csrf

						<div class="title">休暇申請</div>

						<div class="contents">


							<!--item start-->
							<div class="item itemFlex">
								<label>申請</label>
								<select class="browser-default{{$errors->has('holiday_type')?' is-invalid':''}}" name="holiday_type">
									<option value="" disabled selected>選択してください。</option>
                  @foreach(config('common.holiday_type') as $index => $value)
                  <option value="{{$index}}" @if(old('holiday_type')==$index) selected @endif>{{$value['name']}}</option>
                  @endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<label>区分</label>
								<select class="browser-default{{$errors->has('holiday_class')?' is-invalid':''}}" name="holiday_class">
									<option value="" disabled selected>選択してください。</option>
                  @foreach(config('common.holiday_class') as $index => $value)
                  <option value="{{$index}}" @if(old('holiday_class')==$index) selected @endif>{{$value}}</option>
                  @endforeach
								</select>
							</div>
							<!--item end-->


							@php $date = date("Y-m-d"); @endphp

						<div class="holidayType4 close" style="display:none">
							<!--item start-->
							<div class="item itemFlex">
								<label>事由種別</label>
								<select class="browser-default long {{$errors->has('request_class')?' is-invalid':''}}" name="request_class">
									<option value="" disabled selected>選択してください。(取得可能日数)</option>
									@foreach(config('common.request_class') as $index => $value)
									<option value="{{$index}}" @if(old('request_class')==$index) selected @endif>{{$value['description']}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->
							<!--item start-->
							<div class="item itemFlex" id="start-date">
								<div class="title">事由発生日</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('date_of_occurence')?' is-invalid':''}}" name="date_of_occurence" value="{{old('date_of_occurence', $date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->
							<!--item start-->
							<div class="item itemFlex">
								<label>続柄</label>
								<select class="browser-default{{$errors->has('relationship')?' is-invalid':''}}" name="relationship">
									<option value="" disabled selected>選択してください。</option>
								</select>
							</div>
							<!--item end-->
						</div>
							<!--item start-->
							<div class="item itemFlex" id="start-date">
								<div class="title">取得日（自）</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('start_date')?' is-invalid':''}}" name="start_date" value="{{old('start_date', $date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="holidayType2 item itemFlex " id="end-date">
								<div class="title">取得日（至）</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('end_date')?' is-invalid':''}}" name="end_date" value="{{old('end_date', $date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->
							<div class="holidayType2 close" style="display:none">
							<!--item start-->
							<div class="item itemFlex" id="substitute_holiday_work">
								<div class="title">振替元休日出勤日</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('substitute_holiday_work')?' is-invalid':''}}" name="substitute_holiday_work" value="{{old('substitute_holiday_work')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->
						</div>

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>事由</label>
									<textarea name="note" class="{{$errors->has('note')?'is-invalid':''}}" id="" cols="30" rows="10">{{old('note')}}</textarea>
								</div>
							</div>
							<!--item end-->


							<!--item start-->
							<div class="item itemFlex borderNone" style="padding-top:0px;padding-bottom:0px">
									<p class="" style="font-size:12px">
										※注意事項※<br>
										・月を跨いで連続して休暇を取得する場合は、月ごとに申請してください。</br>
										・半休(午前) または 半休(午後)を申請する場合は、日ごとに申請してください。</br>
										・慶弔休暇は分割して取得できません。土日祝も慶弔休暇日数に含みます。<br>
										</span>
									</p>
							</div>
							<!--item end-->

							@if($paidHoliday)
							@php
								$grantedDate = substr($paidHoliday->granted_date,0,4).'年'.(int)substr($paidHoliday->granted_date,5,2).'月'.(int)substr($paidHoliday->granted_date,8,2).'日';
								if (isset($nextPaidHoliday)) {
									$nextGrantedDate = substr($nextPaidHoliday->granted_date,0,4).'年'.(int)substr($nextPaidHoliday->granted_date,5,2).'月'.(int)substr($nextPaidHoliday->granted_date,8,2).'日';
									$nextGrantedDays = $nextPaidHoliday->granted_days;
								} else {
									$nextGrantedDate = 'まだ登録されていません';
									$nextGrantedDays = '';
								}
							@endphp
							<table class="paidHoliday">
							<tr>
								<th colspan="3" style="text-align:center;background-color:#ffffff">【年次有給休暇取得状況】</th>
							</tr>
							@if($paidHoliday->is_advance==0)
							<tr>
								<td colspan="3" class="this">本日現在</td>
							</tr>
							<tr>
								<td  class="this" style="width:46%">付与日</td>
								<td  class="this" style="width:27%">取得日数</td>
								<td  class="this" style="width:27%">残日数</td>
							</tr>
							<tr style="height:1em">
								<td><span class="days">{{$grantedDate}}</td>
								<td><span class="days">{{$paidHoliday->used_days}}日</span></td>
								<td><span class="days">{{$paidHoliday->left_days}}日</span></td>
							</tr>
							<tr class="next">
								<td colspan="3" class="next">次回付与</td>
							</tr>
							<tr>
								<td class="next">予定日</td>
								<td colspan="2" class="next">日数</td>
							</tr>
							<tr style="height:1em">
								<td><span class="days">{{$nextGrantedDate}}</span></td>
								<td colspan="2"><span class="days">{{$nextGrantedDays}}日</span></td>
							</tr>
							@else
							<tr>
								<td colspan="2" class="next">有給休暇初回付与</td>
							</tr>
							<tr>
								<td class="next">予定日</td>
								<td class="next">日数</td>
							</tr>

							<tr style="height:1em">
								<td><span class="days">{{$nextGrantedDate}}</span></td>
								<td><span class="days">{{$nextGrantedDays}}日</span></td>
							</tr>
							@endif
							</table>
							@endif

						</div>
						<input type="hidden" name="max_days">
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
			$('select[name="holiday_type"]').trigger('change');
			$('select[name="request_class"]').trigger('change');

			$('select[name="relationship"]').find('option').each(function() {
				if ($(this).val() == "{{old('relationship')}}") {
					$(this).attr("selected", "selected");
				}
			});
		});

		$('#submit-button').on('click', function() {
			if ($('select[name="holiday_type"]').val()==4) {
				if ($('select[name="request_class"]').val()>0) {
					var requestClass = @json(config('common.request_class'));
					var maxDays = requestClass[$('select[name="request_class"]').val()]['max_days'];
					$('input[name="max_days"]').val(maxDays);
				}
			} 
			$(this).prop('disabled', true);
			$('form').submit();
		});
	
		$('select[name="holiday_type"]').on('change', function() {
			if ($(this).val()=='1' || $(this).val()=='2') {
				$('select[name="holiday_class"]').children().remove();
				$('select[name="holiday_class"]').append($('<option>').val('').text('選択してください。').prop('disabled', true));
				$('select[name="holiday_class"]').append($('<option>').val('1').text('全休'));
				$('select[name="holiday_class"]').append($('<option>').val('2').text('半休(午前)'));
				$('select[name="holiday_class"]').append($('<option>').val('3').text('半休(午後)'));
				
				var holidayClass = @json(old('holiday_class'));
				if (holidayClass) {
					$('select[name="holiday_class"] option').each(function(){
						if ($(this).val()==holidayClass) {
							$(this).prop('selected',true);
						}
					});
				}
			} else {
				$('select[name="holiday_class"]').children().remove();
				$('select[name="holiday_class"]').append($('<option>').val('').text('選択してください。').prop('disabled', true));
				$('select[name="holiday_class"]').append($('<option>').val('1').text('全休').prop('selected', true));
			}

			if ($(this).val()=='2') {
				if($('.holidayType2').hasClass('close')) {
					$('.holidayType2').slideToggle(300);
					$('.holidayType2').removeClass('close');
				}
			} else { 
				if(!$('.holidayType2').hasClass('close')) {
					$('.holidayType2').slideToggle(300);
					$('.holidayType2').addClass('close');
					$('input[name="end_date"]').val($('input[name="start_date"]').val());
				}
			}

			if ($(this).val()=='4') {
				if($('.holidayType4').hasClass('close')) {
					$('.holidayType4').slideToggle(300);
					$('.holidayType4').removeClass('close');
				}
			} else { 
				if(!$('.holidayType4').hasClass('close')) {
					$('.holidayType4').slideToggle(300);
					$('.holidayType4').addClass('close');
				}
			}
		});

		$('select[name="request_class"]').on('change', function() {
			if ($(this).val() > '0') {
				var requestClass = @json(config('common.request_class'));
				var relationship = requestClass[$(this).val()]['relationship'];
				relationship = relationship.split(',');

				relationshipSelect = $('select[name="relationship"]');
				relationshipSelect.children().remove();
				if(relationship.length>1) {
					option = $('<option>')
							.val('')
							.prop('selected',true)
							.prop('disabled',true)
							.text("{{config('common.select_caption')['']}}");
					relationshipSelect.append(option);
				}
				relationship.forEach(function(relationship) {
					option = $('<option>')
							.val(relationship)
							.text(relationship);
					relationshipSelect.append(option);
				})
			}	
		});

		$('select[name="holiday_class"]').on('change', function() {
			if ($(this).val()!='1') {
				$('input[name="end_date"]').val($('input[name="start_date"]').val());
			}
		});

		$(document).on('click', '.datepicker-done', function(){
		var target = $(this).closest('.modal');
				setTimeout(function(){
					target.siblings('input').change();
				},100);
		});

		$('input[name="start_date"]').on('change', function() {
			if ($('select[name="holiday_class"]').val()!=1) {
				$('input[name="end_date"]').val(editDate($('input[name="start_date"]').val()));
			}
			if ($('select[name="holiday_type"]').val()==2) {
				$('input[name="end_date"]').val(editDate($('input[name="start_date"]').val()));
			}
		});

		$('input[name="end_date"]').on('change', function() {
			if ($('select[name="holiday_class"]').val()!=1) {
				$('input[name="start_date"]').val(editDate($('input[name="end_date"]').val()));
			}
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

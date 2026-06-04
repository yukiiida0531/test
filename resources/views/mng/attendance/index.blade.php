<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>出退勤確認・修正 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">出退勤管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">

						<div class="title">出退勤確認・修正</div>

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

						<form method="get" action="{{url('mng/attendance')}}" class="serchForm" id="form" onsubmit="return false;">

								<!--contents start-->
								<div class="contents">

									<!--item start-->
									<div class="item">
										<label>部署</label>
										<select class="browser-default" name="dept_id">
											<option value="" selected>選択してください。</option>
                      @foreach($depts as $dept)
                      @php $deptId = str_pad($dept->id, 3, 0, STR_PAD_LEFT);@endphp
                      <option value="{{$deptId}}" @if(old('dept_id')==$deptId) selected @endif>{{$dept->name}}</option>
                      @endforeach
										</select>
									</div>
									<!--item end-->

                  @php $date = date("Y-m-d"); @endphp
									<!--item start-->
									<div class="item">
									<label>年月日</label>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format" name="date" value="{{old('date', $date)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
										</div>
									</div>
									<!--item end-->

								</div>
								<!--contents end-->

								<!--btnArea start-->
								<div class="btnArea">
									<button type="button" class="submit waves-effect waves-light" id="submit-button" onclick="submit()">検索</button>
									<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
								</div>
								<!--btnArea end-->

							</form>
					</div>
					<!--searchPrd end-->

					@if(count($attendances) > 0)

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<table class="shkTable">

							<caption id="date">{{old('date', $date)}}</caption>

							<thead>
								<tr>
									<th>社員コード</th>
									<th>社員名</th>
									<th>出勤時刻</th>
									<th>退勤時刻</th>
									<th>外出時刻</th>
									<th>入室時刻</th>
									<th>修正理由</th>
									<th>操作</th>
								</tr>
							</thead>

							<tbody>

                @foreach ($attendances as $attendance)
								<tr>
									@php $isRemote = empty($attendance->remote_id) ? 0 : 1; @endphp
									<td><div id="employee_code_{{$attendance->user_id}}" data-user_id="{{$attendance->user_id}}" data-is_remote="{{$isRemote}}" data-remote="{{$attendance->remote}}">{{$attendance->employee_code}}</div></td>
									<td><div id="user_name_{{$attendance->user_id}}">{{$attendance->user_name}}</div></td>

									<td><div id="start_time_{{$attendance->user_id}}">{{$attendance->start_time}}</div></td>
									<td><div id="end_time_{{$attendance->user_id}}">{{$attendance->end_time}}</div></td>
									<td><div id="out_time_{{$attendance->user_id}}">{{$attendance->out_time}}</div></td>
									<td><div id="in_time_{{$attendance->user_id}}">{{$attendance->in_time}}</div></td>
									<td style="max-width:120px"><div id="note_{{$attendance->user_id}}">{{$attendance->note}}</div></td>
									<td>
										<a href="javascript:void(0);" data-target="modal" class="button waves-effect waves-light modal-trigger" id="attandance_{{$attendance->user_id}}">修正</a>
									</td>
								</tr>
                @endforeach

							</tbody>

						</table>

					</div>
					<!--prdMod end-->
					@endif


				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

					<!--modal(受注先検索) start-->
					<div id="modal" class="modal shkModal">
							<div class="modal-content">
									<div class="title">出退勤修正</div>
									<form action="" id="attendance_edit">

										<!--itemWrap start-->
										<div class="itemWrap">

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>社員名</label>
													<input type="text" class="fullWidth" id="attenrance_user_name" readonly>
													<input type="hidden" name="user_id" id="attendance_user_id">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>日付</label>
													<input type="text" class="fullWidth" name="date" id="attendance_date" readonly>
												</div>
											</div>
											<!--item end-->
											<!--item start-->
											<div id="displayRemote" style="display:block">
											<div class="item itemFlex">
												<div class="input-field">
													<label>在宅申請</label>
													<select class="browser-default" name="is_remote" id="is_remote">
														<option value="0">なし</option>
														<option value="1">あり</option>
													</select>
												</div>
											</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>出勤時刻</label>
													<input type="text" class="short start_time" name="start_time_h" id="start_time_h">
													<span class="unit">:</span>
													<input type="text" class="short start_time" name="start_time_m" id="start_time_m">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>外出時刻</label>
													<input type="text" class="short out_time" name="out_time_h" id="out_time_h">
													<span class="unit">:</span>
													<input type="text" class="short out_time" name="out_time_m" id="out_time_m">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>入室時刻</label>
													<input type="text" class="short in_time" name="in_time_h" id="in_time_h">
													<span class="unit">:</span>
													<input type="text" class="short in_time" name="in_time_m" id="in_time_m">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>退勤時刻</label>
													<input type="text" class="short end_time" name="end_time_h" id="end_time_h">
													<span class="unit">:</span>
													<input type="text" class="short end_time" name="end_time_m" id="end_time_m">
												</div>
											</div>
											<!--item end-->

											<!--item start-->
											<div class="item itemFlex">
												<div class="input-field">
													<label>修正理由</label>
													<textarea name="note" class="{{$errors->has('note')?'is-invalid':''}}" id="note" cols="30" rows="2" style="min-height:50px">{{old('note')}}</textarea>
												</div>
											</div>
											<!--item end-->

										</div>
										<!--itemWrap end-->

									<!--btnArea start-->
									<div class="btnArea">
										<a href="javascript:void(0);" class="waves-effect waves-light link" id="attendance_update">登録</a>
										<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
									</div>
									<!--btnArea end-->

									</form>
							</div>
						</div>
						<!--modal(受注先検索) end-->


		<!--scripts start-->
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
			$('.modal-trigger').on('click', function(){

				$('#attendance_date').val($('#date').text());
				let number = $(this).attr('id').slice(11);
				$('#attenrance_user_name').val($('#user_name_'+number).text());
				$('#attendance_user_id').val($('#employee_code_'+number).data('user_id'));
				$('#is_remote').val($('#employee_code_'+number).data('is_remote'));
				
				let start_time = $('#start_time_'+number).text();
				$('#start_time_h').val(start_time.slice(0,2));
				$('#start_time_m').val(start_time.slice(3,5));
				let out_time = $('#out_time_'+number).text();
				$('#out_time_h').val(out_time.slice(0,2));
				$('#out_time_m').val(out_time.slice(3,5));
				let in_time = $('#in_time_'+number).text();
				$('#in_time_h').val(in_time.slice(0,2));
				$('#in_time_m').val(in_time.slice(3,5));
				let end_time = $('#end_time_'+number).text();
				$('#end_time_h').val(end_time.slice(0,2));
				$('#end_time_m').val(end_time.slice(3,5));
				let note = $('#note_'+number).text();
				$('#note').val(note);

				if ($('#employee_code_'+number).data('remote')==1) {
					$("#displayRemote").css("display","block");
				} else {
					$("#displayRemote").css("display","none");
				};

			});

			$('#attendance_update').on('click', function(){
				let url="{{url('/api/attendance')}}";
				let start_time = (!$('#start_time_h').val() && !$('#start_time_m').val()) ? "" : ('00'+($('#start_time_h').val())).slice(-2) + ":" + ('00'+($('#start_time_m').val())).slice(-2);
				let end_time = (!$('#end_time_h').val() && !$('#end_time_m').val()) ? "" : ('00'+($('#end_time_h').val())).slice(-2) + ":" + ('00'+($('#end_time_m').val())).slice(-2);
				let out_time = (!$('#out_time_h').val() && !$('#out_time_m').val()) ? "" : ('00'+($('#out_time_h').val())).slice(-2) + ":" + ('00'+($('#out_time_m').val())).slice(-2);
				let in_time = (!$('#in_time_h').val() && !$('#in_time_m').val()) ? "" : ('00'+($('#in_time_h').val())).slice(-2) + ":" + ('00'+($('#in_time_m').val())).slice(-2);
		    $.ajax(url, {
					type:'post',
					dataType:'json',
					data: {
						date : $('#attendance_date').val(),
						user_id : $('#attendance_user_id').val(),
						is_remote : $('#is_remote').val(),
						request_type : 2,
						start_time : start_time,
						end_time : end_time,
						out_time : out_time,
						in_time : in_time,
						note : $('#note').val(),
					}})
		    .done(function(data) {
					if (data.header.status == 'success') {
						let number = $('#attendance_user_id').val();
						let attendance = data.response.attendance;
						let startTime = attendance.start_time ? attendance.start_time : "";
						let endTime = attendance.end_time ? attendance.end_time : "";
						let outTime = attendance.out_time ? attendance.out_time : "";
						let inTime = attendance.in_time ? attendance.in_time : "";
						let note = attendance.note ? attendance.note : "";

					 	$('#employee_code_'+number).data('is_remote',$('#is_remote').val());
					 	$('#start_time_'+number).text(startTime);
						$('#end_time_'+number).text(endTime);
						$('#out_time_'+number).text(outTime);
						$('#in_time_'+number).text(inTime);
						$('#note_'+number).text(note);
						M.Modal.getInstance($("#modal")).close();
					} else {
						for (let key in data.response.errors) {
							let target = $('.'+key);
							target.addClass('is-invalid');
						}
					}
		    	})
			});
		</script>
		<!--scripts end-->

	</body>
</html>

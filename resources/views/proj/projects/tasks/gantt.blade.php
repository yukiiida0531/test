<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>タスク一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link rel="stylesheet" href="{{asset('css/frappe-gantt.css')}}">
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
														<span class="breadcrumb">タスク一覧</span>
												</div>
										</div>
								</nav>
						</div>
						<!--breadClumnbs end-->
				</div>
				<!--mainContents end-->

				<div class="taskListTitle">
						<div class="title">
							<span>タスク一覧</span>
							<a href="javascript:void(0);" data-target="modal1" class="modal-trigger waves-effect waves-light">絞り込み検索</a>
						</div>
						<div class="displayToggle">
							<span>表示切替</span>
							<a href="" class="active waves-effect waves-light"><img src="{{asset('img/icon_chart.svg')}}" alt=""></a>
							<a href="{{url('/proj/tasks?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_block.svg')}}" alt=""></a>
						</div>
					</div>

					<div class="gantWrap">

						<div class="btn-group mt-3 mx-auto" role="group">
				      <button type="button" class="btn btn-sm btn-light">Day</button>
				      <button type="button" class="btn btn-sm btn-light active">Week</button>
				      <button type="button" class="btn btn-sm btn-light">Month</button>
				    </div>

				    <div><svg id="gantt"></svg></div>

					</div>



			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

		<!--modal(タスク検索) start-->
		<div id="modal1" class="modal">
			<div class="modal-content">
					<div class="title">タスク絞り込み検索</div>
					<form method="GET" action="{{url('/proj/gantt')}}" id="search_form">

						<!--itemWrap start-->
						<div class="itemWrap">

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label>コード</label>
									<input placeholder="19P0001" id="project_id" type="text" class="validate" name="project_id" value="{{old('project_id')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label>取引先名</label>
									<input placeholder="取引先名" id="company_name" type="text" class="validate long" name="company_name" value="{{old('company_name')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label>件名</label>
									<input placeholder="件名" id="subject" type="text" class="validate long" name="subject" value="{{old('subject')}}">
								</div>
							</div>
							<!--item end-->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap">

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label>作業内容</label>
									<select class="browser-default" name="task_id">
										<option value="" selected>選択してください。</option>
										@foreach($tasks as $task)
										<option value="{{$task->id}}" @if(old('task_id')==$task->id) selected @endif>{{$task->name}}</option>
										@endforeach
									</select>
									<div class="checkbox">
										<label>
											<input type="hidden" name="progress_only" value="0">
											<input type="checkbox" class="filled-in" name="progress_only" value="1" @if(old('progress_only', 1)==1) checked="checked" @endif>
											<span>進捗管理のあるタスクのみ表示</span>
										</label>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item">
								<div class="input-field">
									<label>担当者</label>
									<select class="browser-default" name="pic">
										<option value="" selected>選択してください。</option>
										@foreach($users as $user)
										<option value="{{$user['id']}}" @if(old('pic')==$user['id']) selected @endif>{{$user['name']}}</option>
										@endforeach
									</select>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							@php
								$now = Carbon\Carbon::now();
								$fromDate = $now->clone()->startOfMonth()->format('Y-m-d');
								$toDate = $now->clone()->endOfMonth()->format('Y-m-d');

								$date1 = old('date1') != null ? old('date1') : $fromDate;
								$date2 = old('date2') != null ? old('date2') : $toDate;
							@endphp
							<div class="item">
								<div class="input-field">
									<label for="">作業期間</label>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" name="date1" value="{{$date1}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span>～</span>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" name="date2" value="{{$date2}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
							</div>
							<!--item end-->

						</div>
						<!--itemWrap end-->
						<!--btnArea start-->
						<div class="btnArea">
							<a href="javascript:void(0);" class="waves-effect waves-light link" onclick="$('#search_form').submit()">検索</a>
							<a href="javascript:void(0);" class="waves-effect waves-light button"  onclick="clearTaskSearch();">クリア</a>
							<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
						</div>
						<!--btnArea end-->

						</form>
				</div>
			</div>
			<!--modal(タスク検索) end-->

		<!--scripts start-->
		<script src="{{asset('js/bundle.js')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
		<script src="{{asset('js/moment.js')}}"></script>
		<script src="{{asset('js/snap.svg-min.js')}}"></script>
		<script src="{{asset('js/frappe-gantt.min.js')}}"></script>
		<script>
			var tasks = @json($projectTasks);

			$(function() {
					$(".btn-group").on("click", "button", function() {
							$btn = $(this);
							var mode = $btn.text();
							gantt.change_view_mode(mode);
							$btn.parent().find('button').removeClass('active');
							$btn.addClass('active');
					});
			});

			var gantt = new Gantt('#gantt', tasks, {
				header_height: 40,
				column_width: 20,
				step: 1,
				view_modes: ['Day', 'Week', 'Month'],
				bar_height: 24,
				bar_corner_radius: 8,
				arrow_curve: 5,
				padding: 16,
				view_mode: 'Week',
				date_format: 'YYYY-MM-DD',
				custom_popup_html: function(task) {
					let progress = task.hasProgress ? '進捗　 : ' + task.progress + '%<br>' : '';
					let text = `
						<div style="width:300px;">
							コード : <a href="{{url('/proj/projects')}}/${task.project_id}/${task.detail_number}/edit">${task.project_id}-${task.detail_number}</a><br>
							件名　 : <a href="{{url('/proj/projects')}}/${task.project_id}/${task.detail_number}/edit">${task.subject}</a><br>
							タスク : ${task.task}<br>
							担当者 : ${task.user}<br>
							期間　 : ${task.start} ～ ${task.end}<br>
					`;
					text += progress + '</div>';
					return text;
				}
			});

			function clearTaskSearch() {
				$('#project_id').val('');
				$('#company_name').val('');
				$('#subject').val('');
				$('select[name="task_id"]').val('');
				$('select[name="pic"]').val('');
				$('input[name="date1"]').val('');
				$('input[name="date2"]').val('');
			}

		</script>
		<!--scripts end-->

	</body>
</html>

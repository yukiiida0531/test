<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>タスク一覧 |  プライムグループ社内システム</title>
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
							<a href="{{url('/proj/gantt?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_chart.svg')}}" alt=""></a>
							<a href="" class="active waves-effect waves-light"><img src="{{asset('img/icon_block.svg')}}" alt=""></a>
						</div>
					</div>


				<!--twoColumn start-->
				<div class="twoColumn bgGray noWrap">

					<!--right start-->
					<div class="rightContent scrollContents bgOff">
						<div class="title">予定・未着手</div><span>{{count($projectTasks['todo'])}} 件</span>
						<!--indexTaskList start-->
						<div class="indexTaskList">
							<ul>

								@foreach($projectTasks['todo'] as $projectTask)
								@php
									$projectDetail = $projectTask->projectDetail;
									$task = $projectTask->task;
									$isLate = $projectTask->isLate();
								@endphp
								<li>
									<div class="top">
										<span>{{$projectDetail->full_id}}</span>
										<span>責任者：{{$projectDetail->representative->name}}</span>
									</div>
									<div class="title"><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">{{$projectDetail->subject}}/{{$projectDetail->project->company->abbreviation}}</a></div>
									<div class="work">{{$projectTask->task_number}}.{{$task->name}} @if($task->progress)({{number_format($projectTask->quoted_man_days_cost*$projectTask->unit_price)}} 円 / {{$projectTask->quoted_man_days_cost}} 人日) @endif</div>
									<div class="periodAndProgress">
										<span class="period{{$isLate ? ' attention' : ''}}">{{$projectTask->started_date}}～{{$projectTask->ended_date}}@if($isLate)<img src="{{asset('img/icon_attention.svg')}}" alt="">@endif</span>

										@if($task->progress)
										<span class="progress">

											<span class="percentage">0%</span>
											<div class="determinate" style="width: 0%"></div>
										</span>
										@endif

									</div>
									<div class="name">{{$projectTask->user->name}}</div>
								</li>
								@endforeach

							</ul>
						</div>
						<!--indexTaskList end-->
					</div>
					<!--right end-->

					<!--right start-->
					<div class="rightContent scrollContents bgOff">
						<div class="title">進行中</div><span>{{count($projectTasks['doing'])}} 件</span>
						<!--indexTaskList start-->
						<div class="indexTaskList">
							<ul>

								@foreach($projectTasks['doing'] as $projectTask)
								@php
									$projectDetail = $projectTask->projectDetail;
									$task = $projectTask->task;
									$isLate = $projectTask->isLate();
								@endphp
								<li>
									<div class="top">
										<span>{{$projectDetail->full_id}}</span>
										<span>責任者：{{$projectDetail->representative->name}}</span>
									</div>
									<div class="title"><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">{{$projectDetail->subject}}/{{$projectDetail->project->company->abbreviation}}</a></div>
									<div class="work">{{$projectTask->task_number}}.{{$task->name}} @if($task->progress)({{number_format($projectTask->quoted_man_days_cost*$projectTask->unit_price)}} 円 / {{$projectTask->quoted_man_days_cost}} 人日) @endif</div>
									<div class="periodAndProgress">
										<span class="period{{$isLate ? ' attention' : ''}}">{{$projectTask->started_date}}～{{$projectTask->ended_date}}@if($isLate)<img src="{{asset('img/icon_attention.svg')}}" alt="">@endif</span>

										@if($task->progress)
										<span class="progress">
											@php
												$latestProjectWorkingTime = $projectTask->getLatestProjectWorkingTime();
											@endphp
											<span class="percentage">{{$latestProjectWorkingTime->progress_rate}}%</span>
											<div class="determinate" style="width: {{$latestProjectWorkingTime->progress_rate}}%"></div>
										</span>
										@endif

									</div>
									<div class="name">{{$projectTask->user->name}}</div>
								</li>
								@endforeach

							</ul>
						</div>
						<!--indexTaskList end-->
					</div>
					<!--right end-->

					<!--right start-->
					<div class="rightContent scrollContents bgOff">
						<div class="title">完了</div><span>{{count($projectTasks['done'])}} 件</span>
						<!--indexTaskList start-->
						<div class="indexTaskList">
							<ul>

								@foreach($projectTasks['done'] as $projectTask)
								@php
									$projectDetail = $projectTask->projectDetail;
									$task = $projectTask->task;
									$isLate = $projectTask->isLate();
								@endphp
								<li>
									<div class="top">
										<span>{{$projectDetail->full_id}}</span>
										<span>責任者：{{$projectDetail->representative->name}}</span>
									</div>
									<div class="title"><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">{{$projectDetail->subject}}/{{$projectDetail->project->company->abbreviation}}</a></div>
									<div class="work">{{$projectTask->task_number}}.{{$task->name}} @if($task->progress)({{number_format($projectTask->quoted_man_days_cost*$projectTask->unit_price)}} 円 / {{$projectTask->quoted_man_days_cost}} 人日) @endif</div>
									<div class="periodAndProgress">
										<span class="period{{$isLate ? ' attention' : ''}}">{{$projectTask->started_date}}～{{$projectTask->ended_date}}@if($isLate)<img src="{{asset('img/icon_attention.svg')}}" alt="">@endif</span>

										@if($task->progress)
										<span class="progress">
											@php
												$latestProjectWorkingTime = $projectTask->getLatestProjectWorkingTime();
											@endphp
											<span class="percentage">{{$latestProjectWorkingTime->progress_rate}}%</span>
											<div class="determinate" style="width: {{$latestProjectWorkingTime->progress_rate}}%"></div>
										</span>
										@endif

									</div>
									<div class="name">{{$projectTask->user->name}}</div>
								</li>
								@endforeach

							</ul>
						</div>
						<!--indexTaskList end-->
					</div>
					<!--right end-->

				</div>
				<!--twoColumn end-->


			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

			<!--modal(タスク検索) start-->
			<div id="modal1" class="modal">
				<div class="modal-content">
						<div class="title">タスク絞り込み検索</div>
						<form method="GET" action="{{url('/proj/tasks')}}" id="search_form">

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
												<input type="text" class="date-format" name="date1" value="{{$date1}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
										</div>
										<span>～</span>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input type="text" class="date-format" name="date2" value="{{$date2}}">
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
							<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearTaskSearch();">クリア</a>
							<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
						</div>
						<!--btnArea end-->

						</form>
				</div>
			</div>
			<!--modal(タスク検索) end-->

		<!--scripts start-->
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>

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

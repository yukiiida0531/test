<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>タスク管理 | プロジェクト詳細 |  プライムグループ社内システム</title>
    <link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<style type="text/css">
		<!--
			.statusMessage {
				padding:1em;
				border:solid 1px #c0c0c0;
				background-color:#fff;
				font-size: 14px!important;
				font-weight:bold!important;
				text-align: center;
				color: #6BC240;
			}
			.modal th,.modal td {
				padding-top: 5px !important;
				padding-bottom: 5px!important;
			}
			.selected-row {
				background-color: #fee1e5;; 				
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
				<div class="oneColumn oneColumnBgColor">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									@if(isset($search) && $search['type'] == 'projects')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									@if(isset($search) && $search['type'] == 'bills_shipping')
									<a href="{{url('/proj/bills/shipping')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">タスク管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<!--tab start-->
						<div class="tab">
							<ul>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">プロジェクト情報</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/suppliers')}}">発注管理</a></li>
								<li><span>タスク管理</span></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/cost')}}">コスト管理</a></li>
								@if($projectDetail->project->bill_type != 0)
								@if($projectDetail->project->bill_type != 2 || $projectDetail->detail_number == 1)
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations')}}">見積書</a></li>
								@endif
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill')}}">請求書</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/delivery')}}">納品書</a></li>
								@endif
							</ul>
						</div>
						<!--tab end-->

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">
						@if (session('message'))
							<div class="statusMessage">{{session('message')}}</div>
						@endif

						<div class="bgFillTitle">
							<span>{{$projectDetail->full_id}}</span>
							<span>{{$projectDetail->subject}}</span>
						</div>

					<!--searchResult start-->
					<div class="searchResult fullWidth">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--rightContents start-->
								<div class="rightContents">
									@can('write')
									<a href="javascript:void(0);" data-target="modal1" class="waves-effect waves-light modal-trigger"><img src="{{url('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
									<a href="javascript:void(0);" data-target="modal3" class="waves-effect waves-light modal-trigger"><img src="{{url('img/icon_toggle_white.svg')}}" alt="">一括追加</a>
									@endcan
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

							@if(count($projectTasks) > 0)

							<!--searchResultContents start-->
							<div class="searchResultContents">
								<table class="highlight">
									<thead>
										<tr class="centered">
											<th>番号</th>
											<th>作業内容</th>
											<th>担当者</th>
											<th>作業時間(予定)</th>
											<th>売上</th>
											<th>作業時間(実績)</th>
											<th>進捗率</th>
											<th>作業開始予定日</th>
											<th>作業終了予定日</th>
										</tr>
									</thead>
									<tbody>

										@foreach ($projectTasks as $task)
										@php
											$totalWorkingTime = $task->getTotalWorkingTime();
											$latestWorkingTime = $task->getLatestProjectWorkingTime();
											$progressRate = isset($latestWorkingTime) ? $latestWorkingTime->progress_rate : 0;
										@endphp

										<tr class="modal-trigger" data-target="modal2">
											<td class="task_number" data-cost="{{$task->cost}}" data-target_price="{{$task->target_price}}">{{$task->task_number}}</td>
											<td class="task_id" data-task_id="{{$task->task->id}}">{{$task->task->name}}</td>
											<td class="user_id" data-user_id="{{$task->user_id}}">{{$task->user->nickname}}</td>
											<td class="quoted_man_days_cost" data-quoted_man_days_cost="{{$task->quoted_man_days_cost}}">@if($task->task->progress){{$task->quoted_man_days_cost}} 人日 ({{$task->quoted_man_days_cost*8}} H) @else ー @endif</td>
											<td class="price" data-unit_price="{{$task->unit_price}}">@if($task->task->progress){{number_format($task->unit_price * $task->quoted_man_days_cost)}} 円 @else ー @endif</td>
											<td class="working_time">{{round($totalWorkingTime/60/8,1)}} 人日 ({{round($totalWorkingTime/60,1)}} H)</td>
											<td class="progress_rate">@if($task->task->progress){{$progressRate}} % @else ー @endif</td>
											<td class="started_date">{{$task->started_date}}</td>
											<td class="ended_date">{{$task->ended_date}}</td>
										</tr>

										@endforeach

									</tbody>
								</table>
							</div>
							<!--searchResultContents end-->
							@endif

					</div>
					<!--searchResult end-->


					</div>
					<!--prdMod end-->


				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

				  <!-- modal(新規追加) start -->
					<div id="modal1" class="modal">
							<div class="modal-content">
								<div class="title">タスク情報追加</div>

								<form action="">

									<!--item start-->
									<div class="item itemFlex paddingHalf">
											<label>作業内容</label>
											<select class="browser-default long" name="task_id" id="task_id">
												<option value="" disabled selected>選択してください。</option>
												@foreach($tasks as $index => $task)
												<option value="{{$index}}">{{$task['name']}}</option>
												@endforeach
											</select>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
											<label>担当者</label>
											<select class="browser-default" name="user_id" id="user_id">
												<option value="" disabled selected>選択してください。</option>
												@foreach($users as $pic)
													@if ($pic['retired']=='0')
													<option value="{{$pic['id']}}">{{$pic['name']}}</option>
													@endif
												@endforeach
											</select>
									</div>
									<!--item end-->

									@role('system|officer')
									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>社内単価(人日)</label>
											<input type="text" class="numeric right-align" name="cost" id="cost">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>目標単価(人日)</label>
											<input type="text" class="numeric right-align" name="target_price" id="target_price">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->
									@endrole

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>見積単価(人日)</label>
											<input type="text" class="numeric right-align" name="unit_price" id="unit_price">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>予定工数</label>
											<input type="text" class="numeric right-align" name="quoted_man_days_cost" id="quoted_man_days_cost">
											<span class="unit">人日</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>売上</label>
											<input type="text" class="numeric right-align" value="" readonly id="price">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="title">作業開始予定日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format" id="started_date" name="started_date" value="{{old('started_date', $projectDetail->started_date)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											<span>(プロジェクト開始日: {{$projectDetail->started_date}})</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									@php $acceptanceDate = isset($projectDetail->acceptance_date) ? $projectDetail->acceptance_date : ''; @endphp
									<div class="item itemFlex paddingHalf">
										<div class="title">作業終了予定日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format" id="ended_date" name="ended_date" value="{{old('ended_date', $acceptanceDate)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											<span>(プロジェクト検収予定日: {{!empty($acceptanceDate)?$acceptanceDate:'－'}})</span>
										</div>
									</div>
									<!--item end-->

									<!--btnArea start-->
									<div class="btnArea">
										<a href="" class="waves-effect waves-light link" id="task-add">登録</a>
										<a href="" class="modal-close waves-effect waves-light button">閉じる</a>
									</div>
									<!--btnArea end-->


								</form>
							</div>
						</div>
						<!--modal(新規追加) end-->

						<!-- modal(編集) start -->
						<div id="modal2" class="modal">
							<div class="modal-content">
								<div class="title">タスク情報編集</div>

								<form action="">

									<input type="hidden" id="update_task_number" value="">

									<!--item start-->
									<div class="item itemFlex paddingHalf">
											<label>作業内容</label>
											<select class="browser-default long" name="task_id" id="update_task_id">
												<option value="" disabled selected>選択してください。</option>
												@foreach($tasks as $index => $task)
												<option value="{{$index}}">{{$task['name']}}</option>
												@endforeach
											</select>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
											<label>担当者</label>
											<select class="browser-default" name="user_id" id="update_user_id">
												<option value="" disabled selected>選択してください。</option>
												@foreach($users as $pic)
												<option value="{{$pic['id']}}">{{$pic['name']}}</option>
												@endforeach
											</select>
									</div>
									<!--item end-->

									@role('system|officer')
									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>社内単価(人日)</label>
											<input type="text" class="numeric" name="cost" id="update_cost">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>目標単価(人日)</label>
											<input type="text" class="numeric" name="target_price" id="update_target_price">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->
									@endrole

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>見積単価(人日)</label>
											<input type="text" class="numeric" name="unit_price" id="update_unit_price">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>予定工数</label>
											<input type="text" class="numeric" name="quoted_man_days_cost" id="update_quoted_man_days_cost">
											<span class="unit">人日</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="input-field">
											<label>売上</label>
											<input type="text" class="numeric" id="update_price" readonly>
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="title">作業開始予定日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format" id="update_started_date" name="started_date" value="{{old('started_date')}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											<span>(プロジェクト開始日: {{$projectDetail->started_date}})</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="title">作業終了予定日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format" id="update_ended_date" name="ended_date" value="{{old('ended_date')}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											<span>(プロジェクト検収予定日: {{isset($projectDetail->acceptance_date)?$projectDetail->acceptance_date:'－'}})</span>
										</div>
									</div>
									<!--item end-->

									<!--btnArea start-->
									<div class="btnArea">
										@can('write')
										<a href="" class="waves-effect waves-light link" id="task-update">更新</a>
										@endcan
										@can('delete')
										<a href="" class="waves-effect waves-light button" id="task-delete">削除</a>
										@endcan
										<a href="" class="modal-close waves-effect waves-light button">閉じる</a>
									</div>
									<!--btnArea end-->


								</form>
							</div>
						</div>
						<!--modal(編集) end-->

				  <!-- modal(一括追加) start -->
					<div id="modal3" class="modal">
							<div class="modal-content">
								<div class="title">タスク情報一括追加</div>

								<form action="">
									<!--item start-->
									<div class="item itemFlex paddingHalf">
											<label>作業内容</label>
											<select class="browser-default long" name="bulk_task_id" id="bulk_task_id">
												<option value="" disabled selected>選択してください。</option>
												@foreach($tasks as $index => $task)
												@if($task['progress']==0)
													<option value="{{$index}}">{{$task['name']}}</option>
												@endif
												@endforeach
											</select>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="title">作業開始予定日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format" id="bulk_started_date" name="bulk_started_date" value="{{old('bulk_started_date',$projectDetail->started_date)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											<span>(プロジェクト開始日: {{$projectDetail->started_date}})</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex paddingHalf">
										<div class="title">作業終了予定日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format" id="bulk_ended_date" name="bulk_ended_date" value="{{old('bulk_ended_date',$projectDetail->acceptance_date)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											<span>(プロジェクト検収予定日: {{isset($projectDetail->acceptance_date)?$projectDetail->acceptance_date:'－'}})</span>
										</div>
									</div>
									<!--item end-->


									<table class="highlight">
										<thead>
										  <tr style="background-color:#e4e4e4">
											<th style="width:100px">
												<div class="input-field">
													<div class="checkbox" style="margin-left:10px">
														<label>
															<input type="checkbox" class="filled-in" name="check_all" id="check_all">
															<span></span>
														</label>
													</div>
												</div>
											</th>
											<th style="width:100px">コード</th>
											<th style="width:200px">社員名</th>
											<th>
												<select id="dept_id" class="browser-default{{$errors->has('dept_id')?' is-invalid':''}}" name="dept_id" style="max-width:200px">
													<option value="" selected>すべての部門</option>
													@foreach($depts as $dept)
													<option value="{{$dept['id']}}" @if(old('dept_id')==$dept['id']) selected @endif>{{$dept['name']}}</option>
													@endforeach
												</select>
											</th>
										  </tr>
										</thead>

										<tbody>
									@php $num = 0; @endphp
									@foreach($employees as $employee)
										@php 
											$num++; 
											$deptClass = 'deptClass'.$employee->dept_id;
										@endphp
										
										  <tr class="detailRow {{$deptClass}}" data-dept_id={{$employee->dept_id}} data-id={{$employee->id}}>
											<td>
												<div class="input-field">
													<div class="checkbox" style="line-height:0.5em">
														<label>
															<input type="checkbox" class="filled-in rowCheck" name="sel[]" value="1">
															<span></span>
														</label>
													</div>
												</div>
											</td>
											<td>{{$employee->employee_code}}</td>
											<td>{{$employee->name}}</td>
											<td>{{$employee->dept->name}}</td>
										  </tr>
									@endforeach
										</tbody>
									</table>

									<!--btnArea start-->
									<div class="btnArea">
										<a href="" class="waves-effect waves-light link" id="bulk_add">登録</a>
										<a href="" class="modal-close waves-effect waves-light button">閉じる</a>
									</div>
									<!--btnArea end-->

									<input type="hidden" name="project_id" value="{{$projectDetail->project_id}}"
									<input type="hidden" name="detail_number" value="{{$projectDetail->detail_number}}"
								</form>
							</div>
						</div>
						<!--modal(新規追加) end-->


		<!--scripts start-->
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
			$('.modal-trigger').on('click', function() {
				if ($(this).data('target') == 'modal2') {

					let users = @json($users);
					$('#update_user_id').children().remove();
					option = $('<option>').val('').prop('selected', true).text("{{config('common.select_caption')['']}}");
					$('#update_user_id').append(option);

					for(userId in users) {
						if(users[userId].retired==0||users[userId].id == $(this).find('td.user_id').data('user_id')) {
							option = $('<option>').val(users[userId].id).text(users[userId].name);
							$('#update_user_id').append(option);
						}
					}

					let quotedManDaysCost = $(this).find('td.quoted_man_days_cost').data('quoted_man_days_cost');
					let cost = $(this).find('td.task_number').data('cost');
					let targetPrice = $(this).find('td.task_number').data('target_price');
					let unitPrice = $(this).find('td.price').data('unit_price');
					$('#update_task_number').val($(this).find('td.task_number').text());
					$('#update_task_id').val($(this).find('td.task_id').data('task_id'));
					$('#update_user_id').val($(this).find('td.user_id').data('user_id'));
					$('#update_quoted_man_days_cost').val(addComma(quotedManDaysCost));
					$('#update_cost').val(addComma(cost));
					$('#update_target_price').val(addComma(targetPrice));
					$('#update_unit_price').val(addComma(unitPrice));
					$('#update_price').val(String(quotedManDaysCost*unitPrice).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
					$('#update_started_date').val($(this).find('td.started_date').text());
					$('#update_ended_date').val($(this).find('td.ended_date').text());

					let task = tasks[$('#update_task_id').val()];
					let disabled = task.progress == 0;
					$('#update_quoted_man_days_cost').prop("readonly", disabled);
					$('#update_unit_price').prop("readonly", disabled);
					if (disabled) {
						$('#update_quoted_man_days_cost').val('');
						$('#update_unit_price').val('');
					}
				}
			});

			let isSubmit = false;
			let isFailure = false;

			$('#task-add').on('click', function(){
				if (!isSubmit||isFailure) {
					$('.numeric').each(function() {
						var num = delComma($(this).val());
						$(this).val(num);
					});
					let url="{{url('/api/projects/tasks/add')}}";
					$.ajax(url, {
							type:'post',
							dataType:'json',
							data: {
								project_id : "{{$projectDetail->project_id}}",
								detail_number : "{{$projectDetail->detail_number}}",
								user_id : $('#user_id').val(),
								task_id : $('#task_id').val(),
								started_date : $('#started_date').val(),
								ended_date : $('#ended_date').val(),
								quoted_man_days_cost : $('#quoted_man_days_cost').val(),
								unit_price : $('#unit_price').val(),
								cost : $('#cost').val(),
								target_price : $('#target_price').val(),
							}})
					.done(function(data) {
							buttonEnabled = true;
							$('.is-invalid').removeClass('is-invalid');
							$('span.invalid-feedback').remove();
							if (data.header.status == 'failure') {
								for (let key in data.response.errors) {
									let target = $('#modal1').find('[name="'+key+'"]');
									target.addClass('is-invalid');
									let html = '<span class="invalid-feedback" role="alert"><strong>' + data.response.errors[key] + '</strong></span>';
									target = target.next().length ? target.next() : target;
									if (target.hasClass('datepicker-modal')) target = target.parent();
									target.after(html);
								}
								isFailure = true;
								$('.numeric').each(function() {
									var num = addComma($(this).val());
									$(this).val(num);
								});
							} else {
								window.location.href = "{{request()->fullUrl()}}";
							}
					})
					isSubmit = true;
				}
				return false;
			});

			$('#task-update').on('click', function(){
				if (!isSubmit||isFailure) {
					$('.numeric').each(function() {
						var num = delComma($(this).val());
						$(this).val(num);
					});
					let url="{{url('/api/projects/tasks/update')}}";
					$.ajax(url, {
						type:'post',
						dataType:'json',
						data: {
							project_id : "{{$projectDetail->project_id}}",
							detail_number : "{{$projectDetail->detail_number}}",
							task_number : $('#update_task_number').val(),
							user_id : $('#update_user_id').val(),
							task_id : $('#update_task_id').val(),
							started_date : $('#update_started_date').val(),
							ended_date : $('#update_ended_date').val(),
							quoted_man_days_cost : $('#update_quoted_man_days_cost').val(),
							unit_price : $('#update_unit_price').val(),
							cost : $('#update_cost').val(),
							target_price : $('#update_target_price').val(),
						}})
					.done(function(data) {
						buttonEnabled = true;
						$('.is-invalid').removeClass('is-invalid');
						$('span.invalid-feedback').remove();
						if (data.header.status == 'failure') {
							for (let key in data.response.errors) {
								let target = $('#modal2').find('[name="'+key+'"]');
								target.addClass('is-invalid');
								let html = '<span class="invalid-feedback" role="alert"><strong>' + data.response.errors[key] + '</strong></span>';
								target = target.next().length ? target.next() : target;
								if (target.hasClass('datepicker-modal')) target = target.parent();
								target.after(html);
							}
							isFailure = true;
							$('.numeric').each(function() {
								var num = addComma($(this).val());
								$(this).val(num);
							});
						} else {
							window.location.href = "{{request()->fullUrl()}}";
						}
					})
					isSubmit = true;
				}
				return false;
			});

			$('#task-delete').on('click', function(){
				if (!isSubmit) {
					if(!confirm('タスクを削除します。よろしいですか？')) return false;
					let url="{{url('/api/projects/tasks/delete')}}";
					$.ajax(url, {
						type:'post',
						dataType:'json',
						data: {
							project_id : "{{$projectDetail->project_id}}",
							detail_number : "{{$projectDetail->detail_number}}",
							task_number : $('#update_task_number').val(),
						}})
					.done(function(data) {
						buttonEnabled = true;
						$('.is-invalid').removeClass('is-invalid');
						$('span.invalid-feedback').remove();
						if (data.header.status == 'failure') {
							for (let key in data.response.errors) {
								let target = $('#modal2').find('[name="'+key+'"]');
								target.addClass('is-invalid');
								let html = '<span class="invalid-feedback" role="alert"><strong>' + data.response.errors[key] + '</strong></span>';
								target = target.next().length ? target.next() : target;
								if (target.hasClass('datepicker-modal')) target = target.parent();
								target.after(html);
							}
						} else {
							window.location.href = "{{request()->fullUrl()}}";
						}
					})
					isSubmit = true;
				}
				return false;
			});

			$('#bulk_add').on('click', function(){
				let isChecked = false;
				$('.rowCheck').each(function() {
					if ($(this).prop('checked')) {
						isChecked = true;
						return false;
					}
				});	
				if (!isChecked) {
					alert('タスク情報を追加する社員を選択して下さい。');
					$('#modal3').scrollTop(0);
					return false;
				}

				if (!isSubmit||isFailure) {
				    let updateData = [];
				    $('.detailRow').each(function() {
						if ($(this).find('.rowCheck').prop('checked')) {
							updateData.push({
								project_id : "{{$projectDetail->project_id}}",
								detail_number : "{{$projectDetail->detail_number}}",
								id: $(this).data('id'),
								task_id: $('#bulk_task_id').val(),
								started_date: $('#bulk_started_date').val(),
								ended_date: $('#bulk_ended_date').val()
							});
						}
					});

					let url="{{url('/api/projects/tasks/bulkadd')}}";
					document.body.parentElement.style.cursor = "wait";
					$.ajax(url, {
						type:'post',
						dataType:'json',
						data: {
								project_id : "{{$projectDetail->project_id}}",
								detail_number : "{{$projectDetail->detail_number}}",
								bulk_task_id: $('#bulk_task_id').val(),
								bulk_started_date: $('#bulk_started_date').val(),
								bulk_ended_date: $('#bulk_ended_date').val(),
								details: updateData
						}})
					.done(function(data) {
						document.body.parentElement.style.cursor = "auto";
						buttonEnabled = true;
						$('.is-invalid').removeClass('is-invalid');
						$('span.invalid-feedback').remove();
						if (data.header.status == 'failure') {
							for (let key in data.response.errors) {
								let target = $('#modal3').find('[name="'+key+'"]');
								target.addClass('is-invalid');
								let html = '<span class="invalid-feedback" role="alert"><strong>' + data.response.errors[key] + '</strong></span>';
								target = target.next().length ? target.next() : target;
								if (target.hasClass('datepicker-modal')) target = target.parent();
								target.after(html);
							}
							isFailure = true;
							$('#modal3').scrollTop(0);

						} else {
							document.body.parentElement.style.cursor = "auto";
							window.location.href = "{{request()->fullUrl()}}";
						}
					})
					isSubmit = true;
				}
				return false;
			});


			$('#unit_price').on('change', calcPrice);
			$('#quoted_man_days_cost').on('change', calcPrice);

			function calcPrice() {
				let price = Number(delComma($('#unit_price').val())) * Number(delComma($('#quoted_man_days_cost').val()));
				if (isNaN(price)) return;
				$('#price').val(String(price).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
			}

			$('#update_unit_price').on('change', calcUpdatePrice);
			$('#update_quoted_man_days_cost').on('change', calcUpdatePrice);

			function calcUpdatePrice() {
				let price = Number(delComma($('#update_unit_price').val())) * Number(delComma($('#update_quoted_man_days_cost').val()));
				if (isNaN(price)) return;
				$('#update_price').val(String(price).replace(/\B(?=(\d{3})+(?!\d))/g, ','));
			}

			let costs =  @json($costs);

			$('#user_id').on('change', function() {
				let userId = $(this).val();
				$('#cost').val(addComma(costs[userId]['cost']));
				$('#target_price').val(addComma(costs[userId]['target_price']));
			});

			$('#update_user_id').on('change', function() {
				let userId = $(this).val();
				$('#update_cost').val(addComma(costs[userId]['cost']));
				$('#update_target_price').val(addComma(costs[userId]['target_price']));
			});

			let tasks = @json($tasks)

			$('#task_id').on('change', function() {
				let task = tasks[$(this).val()];
				let disabled = task.progress == 0;
				$('#quoted_man_days_cost').prop("readonly", disabled);
				$('#unit_price').prop("readonly", disabled);
				if (disabled) {
					$('#quoted_man_days_cost').val('');
					$('#unit_price').val('');
				}
			});

			$('#update_task_id').on('change', function() {
				let task = tasks[$(this).val()];
				let disabled = task.progress == 0;
				$('#update_quoted_man_days_cost').prop("readonly", disabled);
				$('#update_unit_price').prop("readonly", disabled);
				if (disabled) {
					$('#update_quoted_man_days_cost').val('');
					$('#update_unit_price').val('');
				}
			});

			$('#dept_id').on('change', function() {
				if ($(this).val()) {
					let selectedDept = "deptClass" + $(this).val();
					$('.detailRow').hide();
					$('.detailRow.' + selectedDept).show();
				} else {
					$('.detailRow').show();
				}
				const visibleRows = $('.detailRow:visible');
				const totalVisible = visibleRows.length;
				const checkedVisible = visibleRows.find('.rowCheck:checked').length;

				// すべてチェックされていれば「すべてチェック」もONに
				$('#check_all').prop('checked', totalVisible > 0 && totalVisible === checkedVisible);
			});

			$('#check_all').on('click', function() {
				if ($(this).prop('checked')) {
					$('.rowCheck').each(function() {
						const row = $(this).closest('tr');
						if ($(this).is(':visible')) {
							$(this).prop('checked', true);
							if (!row.hasClass('selected-row')) {
								row.addClass('selected-row');
							}
						}
					});	
				} else {
					$('.rowCheck').each(function() {
						const row = $(this).closest('tr');
						if ($(this).is(':visible')) {
							$(this).prop('checked',false);
							if (row.hasClass('selected-row')) {
								row.removeClass('selected-row');
							}
						}
					});	
				}
			});

			$('.rowCheck').on('click', function() {
				const visibleRows = $('.detailRow:visible');
				const totalVisible = visibleRows.length;
				const checkedVisible = visibleRows.find('.rowCheck:checked').length;

				// すべてチェックされていれば「すべてチェック」もONに
				$('#check_all').prop('checked', totalVisible > 0 && totalVisible === checkedVisible);
				const row = $(this).closest('tr');
				if($(this).is(':checked')) {
					row.addClass('selected-row');
				} else {
					row.removeClass('selected-row');

				}
			});

			</script>
		<!--scripts end-->

	</body>
</html>

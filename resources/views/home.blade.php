<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>ホーム | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?Aug2023')}}" rel="stylesheet">
	<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
	<style>
<!--
@media only screen and (max-width:640px) {
	.pc{display:none !important}
	.scheduleWrap {display:block}
}
	@media only screen and (min-width:641px) {
	.pc{display:block !important}
	.scheduleWrap {display:none}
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
		<div class="mainContents home">

			@include('common.gtw')

			<!--twoColumn start-->
			<div class="twoColumn">

				<!--left start-->
				<div class="leftContent scrollContents">
<a href="https://chat.pathio-ai.com/widget/ae79a200-d634-405e-a61d-8709f60d07a7" id="chat-widget-anchor" data-title="Chat Widget" data-width="365" data-height="500" data-bottom="0" data-right="0" style="text-decoration: none;"></a>
<script src="https://chat.pathio-ai.com/static/js/widget.js"></script>
					<!--indexNewsAndSchedule start-->
					<div class="indexNewsAndSchedule">
						<!--indexNCM start-->
						<div class="indexNCM">
							<div class="topNCM">
								<p class="topTitle">【企業理念】</p>
								<span class="topText">「想像力、やさしさ、誇り」を持ち<br>　　　　関わる人の人生を豊かにする</span>
								<span class="isNCM">
									<a href="javascript:void(0)"><img src="{{asset('img/icon_toggle_arrow_double.svg')}}" alt=""><span style="font-size:90%">&nbsp;詳細</span></a>
								</span>
							</div>
							<div class="detailWrap">
								<div class="detailNCM">
									<div class="detailItem">
									<p class="subTitle">
										【想像力】
									</p>
									<p class="subText">
										事前に行動してリスク回避ができる<br><br>
										どんな自分になりたいか、<br>どんな未来だと良いか、<br>
										思い描くことができる<br><br>
										先回りして、<br>相手の心配、気配りができる
									</p>
									</div>
									<div class="detailItem">
									<p class="subTitle">
										【やさしさ】
									</p>
									<p class="subText">
										相手を思いやり、押し付けではなく、<br>
										相手を尊重して、歩み寄ること<br><br>
										遠慮して言わないことは優しさではない
									</p>
									</div>
									<div class="detailItem">
									<p class="subTitle">
										【誇り】
									</p>
									<p class="subText">
										誇り＝人とのかかわりの中で生まれるもの<br><br>
										誰かに頼りにされる、必要とされること
									</p>
									</div>
									<div class="detailItem">
									<p class="subTitle">
										【関わる人の人生を豊かにする】
									</p>
									<p class="subText">
										関わる人＝取引先、エンドユーザー、<br>社員とその家族、<br>
										プライムグループに関係する<br>すべての人のこと<br><br>
										その人達の人生を、<br>プライムグループと関わることで<br>少しでも豊かにすること<br>
									</p>
									</div>
								</div>
								<div class="detailGuideLine">
									<p class="detailGuideLineTitle">
										【行動指針】
									</p>
									<div class="detailItem">
									<p class="subTitle">
										想像力を働かせる
									</p>
									<ul>
									<li>自分のありたい姿を想像し､行動する</li>
									<li>楽しむための工夫を忘れない</li>
									<li>最もよくない状況を想像し回避する</li>
									</ul>
									</div>
									<div class="detailItem">
									<p class="subTitle">
									やさしい気持ちを持つ
									</p>
									<ul>
									<li>人のいいところを見る</li>
									<li>相手の気持ちを尊重した行動をとる</li>
									<li>時には相手のことを思って意見を言う</li>
									</ul>
									</div>
									<div class="detailItem">
									<p class="subTitle">
									誇りをもてる行動をとる
									</p>
									<ul>
									<li>明るい挨拶と礼儀正しさを意識する</li>
									<li>たくさん学ぶ、経験する</li>
									<li>常に目的を理解、意識して取り組む</li>
									</ul>
									</div>
								</div>
								<div class="bottomNCM">2022/5/13発表</div>
							</div>
						</div>
						<!--indexNCM end-->

						<!--indexNews start-->
						<div class="indexNews" style="max-height:160px;display:none">

							@foreach($notices as $notice)
							@php
							$noticeUser = $notice->user;
							$dept = $noticeUser->dept;
							@endphp
							<div class="contents">
								<a href="javascript:void(0);" class="modal-trigger" data-target="modal" data-end_date="{{$notice->ended_date}}" data-contributor="{{$noticeUser->name}}" data-text="{{$notice->text}}">
									<div class="date">{{$notice->started_date}}</div>
									<div class="cat" style="background-color: {{$dept->color}};">{{$dept->name}}</div>
									<div class="title">{{$notice->title}}</div>
								</a>
							</div>
							@endforeach

						</div>
						<!--indexNews end-->

						<!--indexSchedule start-->
						<div class="indexSchedule">							
							@php $row = 0; @endphp
							@foreach($webreqs as $key => $webreqsByKind)
							@foreach($webreqsByKind as $webreq)
								@php $row++; @endphp
							@endforeach
							@endforeach
							<div class="titleLine">
								<div class="titleLeft">
									WEB申請<span>本日の申請状況</span><span style="font-size:120%;font-weight:700">{{$row}}</span><span style="margin-left:0px">件</span>
								</div>
								<div class="titleRight isSchedule pc">
									<a href="javascript:void(0)"><img src="{{asset('img/icon_toggle_arrow_double.svg')}}" alt="">&nbsp;詳細</a>
								</div>
							</div>
							<div class="scheduleWrap">
							<ul>
								@if(count($webreqs['holiday']) == 0 && count($webreqs['tardy']) == 0 && count($webreqs['travel']) == 0 && count($webreqs['remote']) == 0)
								<li>
									<span>本日の申請はありません </span>
								</li>
								@else
								@foreach($webreqs as $key => $webreqsByKind)
								@php if($key=="holiday") $color='#F5667E'; elseif($key=="tardy") $color='#4364B1'; elseif($key=="travel") $color='#6BC240';else $color='#fd7e00'; @endphp
								@foreach($webreqsByKind as $webreq)
								<li>
									<div class="schedule" style="background-color: {{$color}};">{{$webreq['type']}}</div>
									<div class="name">{{$webreq['name']}}</div>
									<div class="reason">{{$webreq['note']}}</div>
								</li>
								@endforeach
								@endforeach
								<li><span style="font-size:12px">(事由は本人と上長のみ表示)</span></li>
								@endif
							</ul>
							</div>
						</div>
						<!--indexSchedule end-->


					</div>
					<!--indexNewsAndSchedule end-->

					<!--indexPrd start-->
					<div class="indexPrd">

					@if ($approvals['totalCounts']>0) 
						<!--indexApprovals start-->
						<div class="indexApprovals">
							<div class="title">稟議申請</div>
							<ul>
								<li style="@if($approvals['draftingCounts']==0) display:none @endif"><a href="{{url('/proj/approvals?status_drafting=1&hidden_search=1')}}"><span class="statusDrafting">起案中</span><span class="approvalCounts">{{$approvals['draftingCounts']}}</span>件</a></li>
								<li style="@if($approvals['applyCounts']==0) display:none @endif"><a href="{{url('/proj/approvals?status_apply=1&hidden_search=1')}}"><span class="statusApply">申請中</span><span class="approvalCounts">{{$approvals['applyCounts']}}</span>件</a></li>
								<li style="@if($approvals['decidedCounts']==0) display:none @endif"><a href="{{url('/proj/approvals?status_decided=1&hidden_search=1')}}"><span class="statusDecided">決裁済</span><span class="approvalCounts">{{$approvals['decidedCounts']}}</span>件</a></li>
								<li style="@if($approvals['creditCounts']==0) display:none @endif"><a href="{{url('/proj/approvals?status_credit=1&hidden_search=1')}}"><span class="statusCredit">審査依頼</span><span class="approvalCounts">{{$approvals['creditCounts']}}</span>件</a></li>
								<li style="@if($approvals['approvalCounts']==0) display:none @endif"><a href="{{url('/proj/approvals?status_approval=1&hidden_search=1')}}"><span class="statusApproval">承認依頼</span><span class="approvalCounts">{{$approvals['approvalCounts']}}</span>件</a></li>
								<li style="@if($approvals['decisionCounts']==0) display:none @endif"><a href="{{url('/proj/approvals?status_decision=1&hidden_search=1')}}"><span class="statusDecision">決裁依頼</span><span class="approvalCounts">{{$approvals['decisionCounts']}}</span>件</a></li>
								<li style="@if($approvals['shareCounts']==0) display:none @endif"><a href="{{url('/proj/approvals?status_share=1&hidden_search=1')}}"><span class="statusShare">共有依頼</span><span class="approvalCounts">{{$approvals['shareCounts']}}</span>件</a></li>
								</ul>
						</div>
						<!--indexApprovals end-->
					@endif

						@php
						$date = new DateTime();
						$yesterday = date('Y-m-d', strtotime('-1 day'));
						$thisMonthFirstDay = $date->setDate(date('Y'), date('m'), 1)->format('Y-m-d');
						$thisMonthLastDay = $date->setDate(date('Y'), date('m'), 1)->format('Y-m-t');
						$lastMonthFirstDay = (new DateTime('first day of midnight previous month'))->format('Y-m-d');
						$lastMonthLastDay = (new DateTime('last day of midnight previous month'))->format('Y-m-d');
						$targetDay = $projects['targetDate'];
						$projectIncomplete = $projects['incomplete']!=0;
						$billIncomplete = $bills['incomplete']!=0;
						@endphp

						<!--indexPrdLeft start-->
						<div class="indexPrdLeft" style="margin-top:20px;margin-bottom:20px;">
						<table class="indexTableProject">
							<tr>
								<th colspan="4" class="title">プロジェクト</th>
							</tr>
							<tr>
								<td colspan="4">
								<ul class="top">
									<li class=@if($projectIncomplete)"attention"@else"attentionGray"@endif>
										<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&me='.$user->id.'&acceptance_date2='.$targetDay)}}">
											<img src="@if($projectIncomplete){{asset('img/icon_attention.svg')}}@else{{asset('img/icon_attention_gray.svg')}}@endif" alt=""><i>未完了</i>
											<span><strong>{{$projects['incomplete']}}</strong>件</span>
										</a>
										<span>@if($projectIncomplete)検収予定日を過ぎています@else未完了プロジェクトはありません@endif</span>
									</li>
								</ul>
								</td>
							</tr>
							<tr class="title">
								<th style="min-width:70px"></th>
								<th style="min-width:70px;">検収予定</th>
								<th style="min-width:70px;" class="attentionText">未完了</th>
								<th style="min-width:70px;">完了</th>
							</tr>
							<tr>
								<th>今月</th>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&progress[]=9&me='.$user->id.'&acceptance_date1='.$thisMonthFirstDay.'&acceptance_date2='.$thisMonthLastDay)}}">{{$projects['thisMonthToBeCompleted']}}件</a>
								</td>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&me='.$user->id.'&acceptance_date1='.$thisMonthFirstDay.'&acceptance_date2='.$thisMonthLastDay)}}" class="attentionText">{{$projects['thisMonthIncompleted']}}件</a>
								</td>
								<td>
									<a href="{{url('/proj/projects?progress[]=9&me='.$user->id.'&acceptance_date1='.$thisMonthFirstDay.'&acceptance_date2='.$thisMonthLastDay)}}"><strong>{{$projects['thisMonthCompleted']}}</strong>件</a>
								</td>
							</tr>
							<tr>
								<th>先月</th>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&progress[]=9&me='.$user->id.'&acceptance_date1='.$lastMonthFirstDay.'&acceptance_date2='.$lastMonthLastDay)}}">{{$projects['lastMonthToBeCompleted']}}件</a>
								</td>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&me='.$user->id.'&acceptance_date1='.$lastMonthFirstDay.'&acceptance_date2='.$lastMonthLastDay)}}" class="attentionText">{{$projects['lastMonthIncompleted']}}件</a>
								</td>
								<td>
									<a href="{{url('/proj/projects?progress[]=9&me='.$user->id.'&acceptance_date1='.$lastMonthFirstDay.'&acceptance_date2='.$lastMonthLastDay)}}">{{$projects['lastMonthCompleted']}}件</a>
								</td>
							</tr>
							</table>
						</div>
						<!--indexPrdLeft end-->

						<!--indexPrdLeft start-->
						<div class="indexPrdRight" style="margin-top:20px;margin-bottom:20px;">
							<table class="indexTableBill">
							<tr>
								<th colspan="4" class="title">請求</th>
							</tr>
							<tr>
								<td colspan="4">
								<div class="top">
								<ul>
									<li class=@if($billIncomplete)"attention"@else"attentionGray"@endif>
										<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&progress[]=9&me='.$user->id.'&acceptance_date2='.$targetDay.'&billing_date2='.$targetDay.'&bill_type[]=1&bill_type[]=2&bill_status[]=1&bill_condition=1')}}">
											<img src="@if($billIncomplete){{asset('img/icon_attention.svg')}}@else{{asset('img/icon_attention_gray.svg')}}@endif" alt=""><i>未請求</i>
											<span><strong>{{$bills['incomplete']}}</strong>件</span>
										</a>
										<span>@if($billIncomplete)未請求のプロジェクトがあります@else未請求はありません@endif</span>
									</li>
								</ul>
								<div>
								</td>
							</tr>
							<tr class="title">
								<th style="min-width:70px"></th>
								<th style="min-width:70px">請求予定</th>
								<th style="min-width:70px;" class="attentionText">未請求</th>
								<th style="min-width:70px">請求済</th>
							</tr>
							<tr>
								<th>今月</th>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&progress[]=9&me='.$user->id.'&billing_date1='.$thisMonthFirstDay.'&billing_date2='.$thisMonthLastDay.'&bill_type[]=1&bill_type[]=2&bill_status[]=1&bill_status[]=2&bill_status[]=21&bill_status[]=3&bill_status[]=31')}}">{{$bills['thisMonthToBeCompleted']}}件</a>
								</td>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&progress[]=9&me='.$user->id.'&billing_date1='.$thisMonthFirstDay.'&billing_date2='.$thisMonthLastDay.'&bill_type[]=1&bill_type[]=2&bill_status[]=1')}}" class="attentionText">{{$bills['thisMonthIncompleted']}}件</a>										
								</td>
								<td>
									<a href="{{url('/proj/bills?me='.$user->id.'&billing_date1='.$thisMonthFirstDay.'&billing_date2='.$thisMonthLastDay.'&bill_status[]=2&bill_status[]=21&bill_status[]=3&bill_status[]=31')}}">{{$bills['thisMonthCompleted']}}件</a>
								</td>
							</tr>
							<tr>
								<th>先月</th>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&progress[]=9&me='.$user->id.'&billing_date1='.$lastMonthFirstDay.'&billing_date2='.$lastMonthLastDay.'&bill_type[]=1&bill_type[]=2&bill_status[]=1&bill_status[]=2&bill_status[]=21&bill_status[]=3&bill_status[]=31')}}" style="width:100%;height:100%;display:block;">{{$bills['lastMonthToBeCompleted']}}件</a>
								</td>
								<td>
									<a href="{{url('/proj/projects?progress[]=1&progress[]=2&progress[]=8&progress[]=9&me='.$user->id.'&billing_date1='.$lastMonthFirstDay.'&billing_date2='.$lastMonthLastDay.'&bill_type[]=1&bill_type[]=2&bill_status[]=1')}}" class="attentionText">{{$bills['lastMonthIncompleted']}}件</a>
								</td>
								<td>
									<a href="{{url('/proj/bills?me='.$user->id.'&billing_date1='.$lastMonthFirstDay.'&billing_date2='.$lastMonthLastDay.'&bill_status[]=2&bill_status[]=21&bill_status[]=3&bill_status[]=31')}}">{{$bills['lastMonthCompleted']}}件</a>
								</td>
							</tr>
							</table>
						</div>
						<!--indexPrdLeft end-->

						</div>
					<!--indexPrd end-->

					<!--indexCost start-->
					<div class="indexCost">
						<div class="title">コスト</div>
						<div class="indexCostBox">
							<div class="standardLine"></div>
							<div class="graph">
								@foreach($results as $result)
								<div class="item">
									<span class="param" style="height:{{$result['costRate']}}%;"></span>
								</div>
								@endforeach
							</div>
							<div class="monthParam">
								@foreach($results as $result)
								<div class="item">{{$result['month']}}月</div>
								@endforeach
							</div>
						</div>
					</div>
					<!--indexCost end-->

				</div>
				<!--left end-->
				@php $taskCounts=0; @endphp
				@foreach($tasks['todo'] as $task)
					@php $taskCounts++; @endphp
				@endforeach
				@foreach($tasks['doing'] as $task)
					@php $taskCounts++; @endphp
				@endforeach
				@foreach($tasks['done'] as $task)
					@php $taskCounts++; @endphp
				@endforeach

				<!--right start-->
				<div class="rightContent scrollContents">

					<!--indexTaskList start-->
					<div class="indexTaskList">
						<ul>

							@foreach($tasks['todo'] as $task)
							@php
							$projectDetail = $task->projectDetail;
							$isLate = $task->isLate();
							@endphp
							<li>
								<div class="top">
									<span>{{$projectDetail->full_id}}</span>
									<span>責任者：{{$projectDetail->representative->name}}</span>
								</div>
								<div class="title"><a href="{{url('proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">{{$projectDetail->subject}}/{{$projectDetail->project->company->abbreviation}}</a></div>
								<div class="work">{{$task->task_number}}.{{$task->task->name}}</div>
								<div class="periodAndProgress">
									<span class="period{{$isLate ? ' attention' : ''}}">{{$task->started_date}}～{{$task->ended_date}}@if($isLate)<img src="{{asset('img/icon_attention.svg')}}" alt="">@endif</span>

									@if($task->task->progress)
									<span class="progress">

										<span class="percentage">0%</span>
										<div class="determinate" style="width: 0%"></div>
									</span>
									@endif

								</div>
								<div class="name">{{$task->user->name}}</div>
							</li>
							@endforeach

							@foreach($tasks['doing'] as $task)
							@php
							$projectDetail = $task->projectDetail;
							$isLate = $task->isLate();
							@endphp
							<li>
								<div class="top">
									<span>{{$projectDetail->full_id}}</span>
									<span>責任者：{{$projectDetail->representative->name}}</span>
								</div>
								<div class="title"><a href="{{url('proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">{{$projectDetail->subject}}/{{$projectDetail->project->company->abbreviation}}</a></div>
								<div class="work">{{$task->task_number}}.{{$task->task->name}}</div>
								<div class="periodAndProgress">
									<span class="period{{$isLate ? ' attention' : ''}}">{{$task->started_date}}～{{$task->ended_date}}@if($isLate)<img src="{{asset('img/icon_attention.svg')}}" alt="">@endif</span>

									@if($task->task->progress)
									<span class="progress">
										@php
										$latestProjectWorkingTime = $task->getLatestProjectWorkingTime();
										@endphp
										<span class="percentage">{{$latestProjectWorkingTime->progress_rate}}%</span>
										<div class="determinate" style="width: {{$latestProjectWorkingTime->progress_rate}}%"></div>
									</span>
									@endif

								</div>
								<div class="name">{{$task->user->name}}</div>
							</li>
							@endforeach

							@foreach($tasks['done'] as $task)
							@php
							$projectDetail = $task->projectDetail;
							$isLate = $task->isLate();
							@endphp
							<li>
								<div class="top">
									<span>{{$projectDetail->full_id}}</span>
									<span>責任者：{{$projectDetail->representative->name}}</span>
								</div>
								<div class="title"><a href="{{url('proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">{{$projectDetail->subject}}/{{$projectDetail->project->company->abbreviation}}</a></div>
								<div class="work">{{$task->task_number}}.{{$task->task->name}}</div>
								<div class="periodAndProgress">
									<span class="period{{$isLate ? ' attention' : ''}}">{{$task->started_date}}～{{$task->ended_date}}@if($isLate)<img src="{{asset('img/icon_attention.svg')}}" alt="">@endif</span>

									@if($task->task->progress)
									<span class="progress">
										@php
										$latestProjectWorkingTime = $task->getLatestProjectWorkingTime();
										@endphp
										<span class="percentage">{{$latestProjectWorkingTime->progress_rate}}%</span>
										<div class="determinate" style="width: {{$latestProjectWorkingTime->progress_rate}}%"></div>
									</span>
									@endif

								</div>
								<div class="name">{{$task->user->name}}</div>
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

	<!--modal(メッセージ) start-->
	<div id="modal" class="modal">
		<div class="modal-content">
			<div class="title" id="modal-message"></div>
			<div class="modalMessage">
				<dl>
					<div>
						<dt>投稿者</dt>
						<dd id="modal-contributor"></dd>
					</div>
					<div>
						<dt>件名</dt>
						<dd id="modal-title"></dd>
					</div>
					<div>
						<dt>本文</dt>
						<dd id="modal-text"></dd>
					</div>
					<div>
						<dt>掲載期間</dt>
						<dd id="modal-date"></dd>
					</div>
				</dl>
			</div>

			<!--btnArea start-->
			<div class="btnArea">
				<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
			</div>
			<!--btnArea end-->

		</div>

	</div>
	<!--modal(メッセージ) end-->

	<!--scripts start-->
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="{{asset('js/bundle.js?Aug2023')}}"></script>
	<script src="https://chat.pathio-ai.com/static/js/widget.js"></script>
	<script>
		$('.modal-trigger').on('click', function() {
			$('#modal-contributor').text($(this).find('.cat').text() + '　' + $(this).data('contributor'));
			$('#modal-title').text($(this).find('.title').text());
			let expUrl = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
			let exMail = /((?:\w+\.?)*\w+@(?:\w+[\.-])+\w+)/gi;
			let text = $(this).data('text').replace(/\r?\n/g, '<br>');
			text = text.replace(expUrl, "<a href='$1'>$1</a>");
			text = text.replace(exMail, '<a href="mailto:$1">$1</a>');
			$('#modal-text').html(text);
			$('#modal-date').text($(this).find('.date').text() + '～' + $(this).data('end_date'));
		});
		$('.isNCM').on('click', function () {
			$('.detailWrap').slideToggle(500);
			if ($(this).hasClass('open')) {
				$(this).removeClass('open');
			} else {
				$(this).addClass('open');
			}
		});
		$('.isSchedule').on('click', function () {
			$('.scheduleWrap').slideToggle(500);
			if ($(this).hasClass('open')) {
				$(this).removeClass('open');
			} else {
				$(this).addClass('open');
			}
		});
	</script>
	<!--scripts end-->

</body>

</html>
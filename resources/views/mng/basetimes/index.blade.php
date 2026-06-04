<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>基準時間一覧 |  プライムグループ社内システム</title>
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
									@if($search['type'] == 'reports')
									<a href="{{url('/mng/'.$search['sub_type'].'/list')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.report_search_type')[$search['sub_type']]}}</a>
									@endif
									@if($search['type'] == 'employees')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.employee_search_type')[$search['sub_type']]}}</a>
									@endif
									@if($search['type'] == 'leaves')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.leaves_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">基準時間一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">基準時間一覧 ({{$baseTimes[0]->user->employee_code}}:{{$baseTimes[0]->user->name}})</div>
					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--rightContents start-->
								<div class="rightContents">
									<a href="{{url('/mng/basetimes/'.$baseTimes[0]->user->employee_code.'/register')}}" class="waves-effect waves-light"><img src="https://tms.primenet-group.com/sasadango/public/img/icon_toggle_white.svg" alt="">新規追加</a>
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

							<table class="shkTable">

									<thead>
										<tr>
											<th>期間</th>
											<th>始業時間</th>
											<th>終業時間</th>
											<th>操作</th>
										</tr>
									</thead>

									<tbody>
										@foreach($baseTimes as $baseTime)
										<tr>
											<td>{{$baseTime->started_date}} ～ {{$baseTime->ended_date}}</td>
											<td>{{$baseTime->start_time}}</td>
											<td>{{$baseTime->end_time}}</td>
											<td><a href="{{url('/mng/basetimes/'.$baseTime->user->employee_code.'/'.$baseTime->number.'/edit')}}" class="button waves-effect waves-light">確認</a></td>
										</tr>
										@endforeach

									</tbody>

						</table>

					</div>
					<!--searchResult end-->


				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->


		<!--scripts start-->
		<script src="{{asset('js/bundle.js')}}"></script>
		<!--scripts end-->

	</body>
</html>

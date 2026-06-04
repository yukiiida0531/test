<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>稟議書削除 | 稟議書一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<style type="text/css">
		<!--
		.flow-status {
			font-size: 180%;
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
									@if(isset($search) && $search['type'] == 'approvals')
										@if($search['type']==$search['sub_type'])
											<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.approval_search_type')[$search['sub_type']]}}</a>
										@else
											<a href="{{url('/proj/'.$search['type'].'/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.approval_server_search_type')[$search['sub_type']]}}</a>
										@endif
									@endif
									<span class="breadcrumb">稟議書削除</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">稟議書削除</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<div id="form">

								<div class="compMessage">
									<div class="title">稟議書を<span class="flow-status">【削除】</span>しました</div>
								</div>

						</div>


					</div>
					<!--prdMod end-->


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

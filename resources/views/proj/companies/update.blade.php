<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>取引先更新 | 取引先一覧 |  プライムグループ社内システム</title>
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
									@isset($search['type'])
										@if($search['type'] == 'companies')
										<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.company_search_type')[$search['sub_type']]}}</a>
										@endif
									@endisset
									<span class="breadcrumb">取引先詳細</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">取引先詳細</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<div id="form">
								<div class="compMessage">
										<div class="title">取引先を更新しました</div>
								</div>

								<div class="btnArea">
								@isset($search['type'])
										@if($search['type'] == 'companies')
											<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="waves-effect waves-light button">一覧へ戻る</a>
										@else
										<a href="{{url('/proj/companies')}}" class="waves-effect waves-light button">一覧へ戻る</a>
										@endif
								@else
								<a href="{{url('/proj/companies')}}" class="waves-effect waves-light button">一覧へ戻る</a>
								@endisset								
									<a href="{{url('/proj/companies/'.$company->id.'/edit')}}" class="waves-effect waves-light button">取引先情報へ戻る</a>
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

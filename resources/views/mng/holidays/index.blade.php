<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>休業日一覧 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">休業日マスタ管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">休業日一覧</div>
					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--rightContents start-->
								<div class="rightContents">
									<a href="{{url('/mng/holidays/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">年追加</a>
								</div>
								<!--rightContents end-->


							</div>
							<!--searchResultHeader end-->

							<table class="shkTable">

									<thead>
										<tr>
											<th>年</th>
											<th>操作</th>
										</tr>
									</thead>

									<tbody>

                    @foreach ($years as $year)
										<tr>
											<td>{{$year['year']}}</td>
											<td><a href="{{url('/mng/holidays/'.$year['year'].'/edit')}}" class="button waves-effect waves-light">確認</a></td>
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

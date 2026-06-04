<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>メッセージ一覧 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">メッセージ一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">メッセージ一覧</div>
					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--leftContents start-->
                @php $total = count($notices)>0 ? $notices->total() : 0; @endphp
								<div class="leftContents">
									<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
                  @if(count($notices)>0){{$notices->appends(request()->input())->links()}}@endif
								</div>
								<!--leftContents end-->

								<!--rightContents start-->
								<div class="rightContents">
									<a href="{{url('/user/notice/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

							<table class="shkTable fullWidth">

									<thead>
										<tr>
											<th style="width: 100px;">コード</th>
											<th style="width: 360px;">部署</th>
											<th style="width: 360px;">件名</th>
											<th style="width: 427px;">本文</th>
											<th style="width: 100px;">操作</th>
										</tr>
									</thead>

									<tbody>

                    @foreach ($notices as $notice)
										<tr>
											<td>{{$notice['id']}}</td>
											<td>{{$notice->dept->name}}</td>
											<td class="left-align">{{$notice['title']}}</td>
											<td class="left-align">{!!nl2br(e($notice['text']))!!}</td>
											<td><a href="{{url('/user/notice/'.$notice->id.'/edit')}}" class="waves-effect waves-light button">確認</a></td>
										</tr>
                    @endforeach

									</tbody>

								</table>

							<!--searchResultHeader start-->
							<div class="searchResultFooter">

									<!--leftContents start-->
                  <div class="leftContents">
  									<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
                    @if(count($notices)>0){{$notices->appends(request()->input())->links()}}@endif
  								</div>
									<!--leftContents end-->

								</div>
								<!--searchResultFooter end-->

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

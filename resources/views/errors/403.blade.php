<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>403 Forbidden |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
	</head>
	<body class="gtwClose">

		<!-- wrap start-->
		<div style="padding-top:50px">


			<!--mainContents start-->
			<div class="mainContents">

				@include('common.gtw')

				<!--oneColumn start-->
				<div class="oneColumn">

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">403 Forbidden</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<div id="form">

							<div class="compMessage">
									<div class="title">アクセスが制限されています。</div>
							</div>
							<div style="margin: 0 auto;width: 500px;">
								以下のような原因が考えられます。
								<ul>
									<li>・ログインユーザの権限では許可されていないURLにアクセスした</li>
									<li>・許可されたIPアドレス以外からアクセスした</li>
								</ul>
							</div>

							<div class="btnArea">
								<a href="{{url('/')}}" class="waves-effect waves-light button">ホームへ戻る</a>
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

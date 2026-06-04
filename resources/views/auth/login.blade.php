<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>ログイン |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
	</head>
	<body class="gtwClose">


<!--loginWrap start-->
		<div class="loginWrap">

			<!--loginBox start-->
			<div class="loginBox">


				<div class="logo"><img src="{{asset('img/logo_login.svg')}}" alt=""></div>

				@if ($errors->any())
						<div class="alert alert-danger">
								<ul>
										@foreach ($errors->all() as $error)
												<li>{{$error}}</li>
										@endforeach
								</ul>
						</div>
				@endif

				<!--inner start-->
				<div class="inner">

					<form method="POST" action="{{ route('login') }}">
            @csrf
						<div class="input-field">
							<label for="employee_code">ログインID</label>
							<input placeholder="" id="employee_code" type="text" class="validate" name="employee_code" >
						</div>

						<div class="input-field">
							<label for="password">パスワード</label>
							<input placeholder="" id="password" type="password" class="validate" name="password" >
						</div>

						<div class="saveLogin">
							<label>
								<input type="checkbox" class="filled-in" checked="checked" name="remember"/>
								<span>ログイン情報を保存する</span>
							</label>
						</div>

						<div class="waves-effect waves-light btn submitBtn">
							<input type="submit" value="ログイン">
						</div>

					</form>

				</div>
				<!--inner end-->

				<a href="{{ route('password.request') }}">IDまたはパスワードを忘れた方はこちら</a>

			</div>
			<!--loginBox end-->

			<!--copyright start-->
			<div class="copyright">© Prime Group</div>
			<!--copyright end-->

		</div>
		<!--loginWrap end-->

		<!--scripts start-->
		<script src="{{asset('js/bundle.js')}}"></script>
		<!--scripts end-->

	</body>
</html>

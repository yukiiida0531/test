<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>パスワードを忘れたとき |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
	</head>
	<body class="gtwClose">


		<!--loginWrap start-->
		<div class="loginWrap">

			<!--loginBox start-->
			<div class="loginBox">

				<div class="logo"><img src="{{asset('img/logo_login.svg')}}" alt=""></div>

				<p><strong>パスワードをリセットします。</strong>メールアドレスを入力しリセットボタンを押してください。</p>

				@if ($errors->any())
						<div class="alert alert-danger">
								<ul>
										@foreach ($errors->all() as $error)
												<li>{{$error}}</li>
										@endforeach
								</ul>
						</div>
				@endif

				@if (session('status'))
						<div class="alert alert-success" role="alert">
								{{ session('status') }}
						</div>
				@endif

				<!--inner start-->
				<div class="inner">

					<form method="POST" action="{{ route('password.email') }}">
            @csrf

						<div class="input-field email">
							<label for="id">Eメールアドレス</label>
							<input placeholder="" id="id" type="text" class="validate" name="email" value="{{ old('email') }}">
						</div>

						<div class="waves-effect waves-light btn submitBtn">
							<input type="submit" value="パスワードをリセット">
						</div>

						<p>上記アドレスにパスワード再設定用のURLを送信します</p>
					</form>

				</div>
				<!--inner end-->

				<a href="{{url('/')}}">ログイン画面に戻る</a>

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

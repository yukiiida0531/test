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

				<p><strong>パスワードを再設定します。</strong></p>

				<!--inner start-->
				<div class="inner">

					<form method="POST" action="{{ route('password.update') }}">
            @csrf

						<input type="hidden" name="token" value="{{$token}}">

						<div class="input-field email">
							<label for="id">Eメールアドレス</label>
							<input placeholder="" id="id" type="email" class="validate{{$errors->has('email')?' is-invalid':''}}" name="email" value="{{old('email')}}" required autofocus>
							@if ($errors->has('email'))
							<span class="invalid-feedback" role="alert">
								<strong>{{ $errors->first('email') }}</strong>
							</span>
							@endif
						</div>

						<div class="input-field email">
							<label for="id">パスワード</label>
							<input placeholder="" id="id" type="password" class="validate{{$errors->has('password')?' is-invalid':''}}" name="password" required>
							@if ($errors->has('password'))
							<span class="invalid-feedback" role="alert">
								<strong>{{ $errors->first('password') }}</strong>
							</span>
							@endif
						</div>

						<div class="input-field email">
							<label for="id">パスワード確認用</label>
							<input placeholder="" id="id" type="password" class="validate" name="password_confirmation" required>
						</div>

						<div class="waves-effect waves-light btn submitBtn">
							<input type="submit" value="パスワードを再設定">
						</div>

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

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>セグメント追加 | セグメント一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
	</head>
	<style type="text/css">
		<!--
		.annotation {
			font-size:13px;
			margin-left:5px;
			color:#F5667E;
		}
		-->
	</style>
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
									@if($search['type'] == 'segments')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.segment_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">セグメント追加</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">セグメント追加</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						@if ($errors->any())
						<div class="errorBox">
							<ul>
								<li>
									<div class="inner">入力エラーがあります。</div>
								</li>
							</ul>
						</div>
						@endif

						<form id="form" method="post" action="{{url('/mng/segments')}}">
              @csrf

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="segment_id">セグメントID</label>
										<input type="text" class="short right-align {{$errors->has('segment_id')?' is-invalid':''}}" name="segment_id" value="{{old('segment_id')}}">
										@if ($errors->has('segment_id'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('segment_id') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="segment_name">セグメント名</label>
										<input type="text" class="long {{$errors->has('segment_name')?' is-invalid':''}}" name="segment_name" value="{{old('segment_name')}}">
										@if ($errors->has('segment_name'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('segment_name') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="segment_full_name">セグメント正式名</label>
										<input type="text" class="long {{$errors->has('segment_full_name')?' is-invalid':''}}" name="segment_full_name" value="{{old('segment_full_name')}}">
										@if ($errors->has('segment_full_name'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('segment_full_name') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="segment_order">表示順</label>
										<input type="text" class="short right-align {{$errors->has('segment_order')?' is-invalid':''}}" name="segment_order" value="{{old('segment_order')}}">
										@if ($errors->has('segment_order'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('segment_order') }}</strong>
										</span>
										@endif
										<span class="annotation">※表示順が未入力時はセグメントIDが登録されます。</span>
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<button type="button" class="submit waves-effect waves-light" id="submit-button">登録</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
							</div>
							<!--btnArea end-->

						</form>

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
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
		$(document).ready(function(){
		});
		$('#submit-button').on('click', function() {
			$(this).prop('disabled', true);
			$('#form').submit();
		});
		</script>
		<!--scripts end-->

	</body>
</html>

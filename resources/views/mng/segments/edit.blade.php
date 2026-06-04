<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>セグメント更新 | セグメント一覧 |  プライムグループ社内システム</title>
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
									@if($search['type'] == 'segments')
									<a href="{{url('/mng/segments')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.segment_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">セグメント更新</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">セグメント更新</div>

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

						<form id="form" method="post" action="{{url('/mng/segments/'.$segment->id)}}">
            				@csrf

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="segment_id">セグメントID</label>
										<input type="text" class="short right-align {{$errors->has('segment_id')?' is-invalid':''}}" name="segment_id" value="{{old('segment_id', $segment->id)}}" readonly>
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
										<input type="text" class="long{{$errors->has('segment_name')?' is-invalid':''}}" name="segment_name" value="{{ old('segment_name', $segment->segment_name) }}">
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
										<input type="text" class="long{{$errors->has('segment_full_name')?' is-invalid':''}}" name="segment_full_name" value="{{old('segment_full_name', $segment->segment_full_name)}}">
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
										<input type="text" class="short right-align {{$errors->has('segment_order')?' is-invalid':''}}" name="segment_order" value="{{old('segment_order', $segment->segment_order)}}">
										@if ($errors->has('segment_order'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('segment_order') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->


							</div>
							<!--itemWrap end-->


							<!--btnArea start-->
							<div class="btnArea">
								<button type="button" class="submit waves-effect waves-light" id="submit-button">更新</button>
								@if(!isset($segment->deleted_at))
								<button type="button" class="jsClearBtn waves-effect waves-light" onclick="submitDeleteAction()">削除</button>
								@endif
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
							</div>
							<!--btnArea end-->
							<input type="hidden" name="id" value="{{$segment->id}}">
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
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
    <script>
		$('#submit-button').on('click', function() {
			$(this).prop('disabled', true);
			$('#form').submit();
		});

		function submitDeleteAction() {
				if (!confirm('セグメントマスタを削除します。よろしいですか？')) return false;
	        let url = "{{url('/mng/segments/'.$segment->id)}}";
	        $('form').attr('action', url);
	        $('form').append('@method("DELETE")');
	        $('form').submit();
	      }
    </script>
		<!--scripts end-->

	</body>
</html>

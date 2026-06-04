<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>メッセージ投稿 |  プライムグループ社内システム</title>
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
									<a href="{{url('/user/notice')}}" class="breadcrumb">メッセージ一覧</a>
									<span class="breadcrumb">メッセージ</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">メッセージ投稿</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<form id="form" method="post" action="{{url('/user/notice/'.$default->id)}}">
              @csrf
              @method('PUT')

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">表示部署</label>
                    <select class="browser-default{{$errors->has('dept')?' is-invalid':''}}" name="dept">
                      <option value="" disabled selected>選択してください。</option>
                      <option value="all" @if(old('dept', $default->dept_id)=="all") selected @endif>全体</option>
                      @foreach($depts as $dept)
                      <option value="{{$dept->id}}" @if(old('dept', $default->dept_id)==$dept->id) selected @endif>{{$dept->name}}</option>
                      @endforeach
                    </select>
										@if ($errors->has('dept'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('dept') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">件名</label>
										<input type="text" class="fullWidth{{$errors->has('title')?' is-invalid':''}}" name="title" value="{{old('title', $default->title)}}">
										@if ($errors->has('title'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('title') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->


								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">本文</label>
										<textarea name="text" id="" cols="30" rows="10" class="heightWide{{$errors->has('text')?' is-invalid':''}}">{{old('text', $default->text)}}</textarea>
										@if ($errors->has('text'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('text') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">掲載期間</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" class="{{$errors->has('started_date')?' is-invalid':''}}" name="started_date" value="{{old('started_date', $default->started_date)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									<span class="unit">～</span>

									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" class="{{$errors->has('ended_date')?' is-invalid':''}}" name="ended_date" value="{{old('ended_date', $default->ended_date)}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									@if ($errors->has('started_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('started_date') }}</strong>
									</span>
									@endif
									@if ($errors->has('ended_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('ended_date') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">非表示</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" class="filled-in{{$errors->has('is_stopped')?' is-invalid':''}}" name="is_stopped" @if(old('is_stopped', $default->is_stopped)==1) checked="checked" @endif value="1">
											<span>非表示</span>
										</label>
										@if ($errors->has('is_stopped'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('is_stopped') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->


							<!--btnArea start-->
							<div class="btnArea">
								<input type="submit" value="投稿" class="waves-effect waves-light">
								<button type="button" class="waves-effect waves-light" id="notice-delete">削除</a>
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

		<form id="notice-delete-form" method="post" action="{{url('/user/notice/'.$default->id)}}" style="display: none;">
			@csrf
			@method('DELETE')
		</form>

		<!--scripts start-->
    <script src="{{asset('js/bundle.js')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script>
		$('#notice-delete').on('click', function(){
			if(!confirm('メッセージを削除します。よろしいですか？')) return false;
			$('#notice-delete-form').submit();
		});
		</script>
		<!--scripts end-->

	</body>
</html>

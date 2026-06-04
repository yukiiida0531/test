<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>休業休職登録 | 休業休職一覧 |  プライムグループ社内システム</title>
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
									@if($search['type'] == 'leaves')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.leaves_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">休業休職登録</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">休業休職登録</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

					@if ($errors->any())
					<div class="errorBox">
						<ul>
							@php $errorList = []; @endphp
							@foreach ($errors->all() as $error)
							@if (!in_array($error, $errorList))
							@php $errorList[] = $error; @endphp
							<li>
								<div class="inner">{{$error}}</div>
							</li>
							@endif
							@endforeach
						</ul>
					</div>
					@endif

						<form id="form" method="post" action="{{url('/mng/leaves')}}">
            			@csrf
							<!--itemWrap start-->
							<div class="itemWrap">

							<!--item start-->
							<div class="item itemFlex">
								<label>社員</label>
								<select id="user_id" class="browser-default{{$errors->has('user_id')?' is-invalid':''}}" name="user_id">
									<option value="" disabled selected>選択してください。</option>

									@foreach($users as $user)
									<option value="{{$user['id']}}" @if(old('user_id')==$user['id']) selected @endif>{{$user['name']}}</option>
									@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<label>区分</label>
								<select id="leave_type" class="browser-default{{$errors->has('leave_type')?' is-invalid':''}}" name="leave_type">
									<option value="" disabled selected>選択してください。</option>
								@foreach(config('common.leave_type') as $index => $type)
					          		<option value="{{$index}}" @if(old('leave_type')==$index) selected @endif>{{$type['name']}}</option>
					          	@endforeach
								</select>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<label>取得日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input type="text" class="date-format{{$errors->has('start_date')?' is-invalid':''}}" name="start_date" value="{{old('start_date')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input type="text" class="date-format{{$errors->has('end_date')?' is-invalid':''}}" name="end_date" value="{{old('end_date')}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>事由</label>
									<textarea name="note" class="{{$errors->has('note')?'is-invalid':''}}" style="width:480px" cols="30" rows="10">{{old('note')}}</textarea>
								</div>
							</div>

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
			$('.numeric').each(function() {
				var num = addComma($(this).val());
				$(this).val(num);
			});
		});
		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			$('#form').submit();
		});
		</script>
		<!--scripts end-->

	</body>
</html>

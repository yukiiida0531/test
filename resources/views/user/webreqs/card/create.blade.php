<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>名刺申請 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
		<link href="{{asset('css/style_sp.min.css')}}" rel="stylesheet">
		<style type="text/css">
		<!--
		.itemFlex,.comment {
			padding-bottom:2px !important;
		}
		.attention {
			font-size:12px;
			/* color: #f5667e */
		}
		input.withcomment {
			width:80px;
		}

		label {
			margin-right:5px!important;
		}

	-->
	</style>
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
									<span class="breadcrumb">名刺申請</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					@if ($errors->any())
					<div class="errorBox webreq">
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

					<form method="post" action="{{url('/user/webreq/card')}}" id="form" class="smallForm z-depth-3">
            @csrf

						<div class="title">名刺申請</div>

						<div class="contents">

              @php $date = date("Y-m-d"); @endphp

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>申請日</label>
									<input type="text" readonly value="{{$date}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
									<label>枚数</label>
									<input class="numeric {{$errors->has('number_of_cards')?' is-invalid':''}}" type="text" name="number_of_cards" value="{{old('number_of_cards')}}">
									<span class="unit">枚</span>
								</div>
							</div>
							<!--item end-->
							<!--item start-->
							<div class="item itemFlex">
								<label></label>
								<span class="attention">※発注：100枚単位／社内印刷：10枚単位20枚まで</span>
							</div>
							<!--item end-->

              				@php $receiptDate = $targetDate; @endphp

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<label>受取希望日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('receipt_date')?' is-invalid':''}}" name="receipt_date" value="{{old('receipt_date', $receiptDate)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex paddingHalf">
								<label></label>
								<span class="attention">※100枚以上：10営業日以降／20枚以下：5営業日以降</span>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone">
								<span>【名刺内容】</span>
							</div>

							<!--item start-->
							<div class="item itemFlex borderNone">
							<div class="input-field">
								<label>・会社名</label>
								<select class="browser-default{{$errors->has('group_company_id')?' is-invalid':''}}" name="group_company_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($groupCompanies as $groupCompany)
									<option value="{{$groupCompany->id}}" @if(old('group_company_id')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
									@endforeach
								</select>
							</div>

							</div>

							<!--item start-->
							<div class="item itemFlex borderNone ">
								<div class="input-field">
									<label>・メールアドレス</label>
									<input class="long {{$errors->has('email')?' is-invalid':''}}" type="text" name="email" value="{{old('email')}}">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone">
								<div class="input-field">
									<label>・役職</label>
									<input class="withcomment {{$errors->has('position')?' is-invalid':''}}" type="text" name="position" value="{{old('position')}}">
									<span class="attention">※役職者のみ記入</span>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone">
								<div class="input-field">
									<label>・職種</label>
									<input class="withcomment {{$errors->has('occupation')?' is-invalid':''}}" type="text" name="occupation" value="{{old('occupation')}}">
									<span class="attention">※(例)<br>　ﾃﾞｨﾚｸﾀｰ・ﾃﾞｻﾞｲﾅｰ・ｴﾝｼﾞﾆｱ</span>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex comment">
							<label></label>
								<span class="attention">※役職・職種が不明な場合は、担当役員に確認ください</span>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
									<label>連絡事項</label>
									<textarea name="note" class="{{$errors->has('note')?' is-invalid':''}}" id="" cols="30" rows="10">{{old('note')}}</textarea>
								</div>
							</div>
							<!--item end-->

						</div>
						<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label></label>
									<span class="attention">
									<ul>
										【社内印刷を希望の場合】
										<li>印刷台紙の枚数に限りがあるため残数を経営企画部に確認ください</li>
									</ul>
								</div>
							</div>
							<!--item end-->


						<!--btnArea start-->
						<div class="btnArea">
							<button type="button" class="submit waves-effect waves-light" id="submit-button">申請</button>
							<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
						</div>
						<!--btnArea end-->


					</form>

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
			$('#submit-button').on('click', function() {
				$('.numeric').each(function() {
					var num = delComma($(this).val());
					$(this).val(num);
				});
				$(this).prop('disabled', true);
				$('form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>取引先追加 | 取引先一覧 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">取引先追加</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">取引先追加</div>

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

						<form id="form" method="post" action="{{url('/proj/companies')}}">
							@csrf

							<!--itemWrap start-->
							<div class="itemWrap">

								<div class="title mb">基本情報</div>

								<!--item start-->
								@php $defaultClient = $default->client->exists ? "on" : "";@endphp
								@php $defaultSupplier = $default->supplier->exists ? "on" : "";@endphp
								<div class="item itemFlex">
									<div class="title">受発注</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" class="filled-in{{$errors->has('client')?' is-invalid':''}}" name="client" @if(old('client', $defaultClient)=="on") checked="checked" @endif}}>
											<span>受注</span>
											@if ($errors->has('client'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client') }}</strong>
											</span>
											@endif
										</label>
										<label>
											<input type="checkbox" class="filled-in{{$errors->has('supplier')?' is-invalid':''}}" name="supplier" @if(old('supplier', $defaultSupplier)=="on") checked="checked" @endif>
											<span>発注</span>
											@if ($errors->has('supplier'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier') }}</strong>
											</span>
											@endif
										</label>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="company_name">会社名</label>
										<input placeholder="株式会社〇〇〇〇" type="text" class="long{{$errors->has('company_name')?' is-invalid':''}}" name="company_name" value="{{old('company_name', $default->name)}}">
										@if ($errors->has('company_name'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('company_name') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="kana">フリガナ</label>
										<input placeholder="カブシキガイシャマルマルマルマル" type="text" class="long{{$errors->has('kana')?' is-invalid':''}}" name="kana" value="{{old('kana', $default->kana)}}">
										@if ($errors->has('kana'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('kana') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="abbreviation">略称</label>
										<input placeholder="マルマル" type="text" class="long{{$errors->has('abbreviation')?' is-invalid':''}}" name="abbreviation" value="{{old('abbreviation', $default->abbreviation)}}">
										@if ($errors->has('abbreviation'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('abbreviation') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">郵便番号</label>
										<input placeholder="9500087" type="text" class="{{$errors->has('zip_code')?' is-invalid':''}}" name="zip_code" value="{{old('zip_code', $default->zip_code)}}">
										<span>※ハイフン抜き</span>
										@if ($errors->has('zip_code'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('zip_code') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>都道府県</label>
									<select class="browser-default{{$errors->has('prefecture')?' is-invalid':''}}" name="prefecture">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('pref') as $index => $name)
					          <option value="{{$index}}" @if(old('prefecture', $default->prefecture)==$index) selected @endif>{{$name}}</option>
					          @endforeach
									</select>
									@if ($errors->has('prefecture'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('prefecture') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="city">市町村</label>
										<input placeholder="新潟市中央区東大通2-3-26" type="text" class="long{{$errors->has('city')?' is-invalid':''}}" name="city" value="{{old('city', $default->city)}}">
										@if ($errors->has('city'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('city') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="address">番地・ビル等</label>
										<input placeholder="プレイス新潟2F" type="text" class="long{{$errors->has('address')?' is-invalid':''}}" name="address" value="{{old('address', $default->address)}}">
										@if ($errors->has('address'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('address') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="tel">電話番号</label>
										<input placeholder="025-290-5777" type="text" class="{{$errors->has('tel')?' is-invalid':''}}" name="tel" value="{{old('tel', $default->tel)}}">
										@if ($errors->has('tel'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('tel') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="fax">FAX番号</label>
										<input placeholder="025-290-5778" type="text" class="{{$errors->has('fax')?' is-invalid':''}}" name="fax" value="{{old('fax', $default->fax)}}">
										@if ($errors->has('fax'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('fax') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>担当者</label>
									<select class="browser-default{{$errors->has('company_pic')?' is-invalid':''}}" name="company_pic">
										<option value="" disabled selected>選択してください。</option>
										@foreach($users as $user)
										<option value="{{$user->id}}" @if(old('company_pic', $default->pic)==$user->id) selected @endif>({{$user->employee_code}}) {{$user->name}}</option>
										@endforeach
									</select>
									@if ($errors->has('company_pic'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('company_pic') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="request_number">口座開設 稟議番号</label>
										<input placeholder="999" type="text" class="{{$errors->has('request_number')?' is-invalid':''}}" name="request_number" value="{{old('request_number', $default->request_number)}}">
										<span>※口座開設の稟議承認後に登録すること</span>
										@if ($errors->has('request_number'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('request_number') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label>備考</label>
										<textarea name="note" class="{{$errors->has('note')?' is-invalid':''}}" id="" cols="30" rows="10">{{old('note', $default->note)}}</textarea>
										@if ($errors->has('note'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('note') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap">

								<div class="title mb">受注先情報</div>

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>担当者</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<label for="">部署</label>
											<input placeholder="マーケティング部" type="text" class="{{$errors->has('c_dept')?' is-invalid':''}}" name="c_dept" value="{{old('c_dept', $default->client->dept)}}">
											@if ($errors->has('c_dept'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_dept') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label for="">役職</label>
											<input placeholder="マーケティング部長" type="text" class="{{$errors->has('c_position')?' is-invalid':''}}" name="c_position" value="{{old('c_position', $default->client->position)}}">
											@if ($errors->has('c_position'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_position') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label for="">担当者</label>
											<input placeholder="△川△男" type="text" class="{{$errors->has('c_pic')?' is-invalid':''}}" name="c_pic" value="{{old('c_pic', $default->client->pic)}}">
											@if ($errors->has('c_pic'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_pic') }}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
										<div class="title">振込先</div>
										<div class="checkbox">
											@foreach(config('common.transfer_to') as $index => $value)
											@if($value['display_type'] == '1')
												<label>
												  <input type="checkbox" class="filled-in{{$errors->has('c_transfer_to')?' is-invalid':''}}" name="c_transfer_to[]" value="{{$index}}" @if(in_array($index, old('c_transfer_to', explode(',', $default->client->transfer_to)))) checked="checked" @endif>
												  <span>{{$value['name']}}</span>
												</label>
											@endif
											@endforeach
											@if ($errors->has('c_transfer_to'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_transfer_to') }}</strong>
											</span>
											@endif
										</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>支払条件</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" class="short{{$errors->has('c_cut_off_day')?' is-invalid':''}}" name="c_cut_off_day" value="{{old('c_cut_off_day', $default->client->cut_off_day)}}">
											<label for="">日締め/</label>
											@if ($errors->has('c_cut_off_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_cut_off_day') }}</strong>
											</span>
											@endif
											<input type="text" class="short{{$errors->has('c_payment_term')?' is-invalid':''}}" name="c_payment_term" value="{{old('c_payment_term', $default->client->payment_term)}}">
											<label for="">ヵ月後</label>
											@if ($errors->has('c_payment_term'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_payment_term') }}</strong>
											</span>
											@endif
											<input type="text" class="short{{$errors->has('c_payment_day')?' is-invalid':''}}" name="c_payment_day" value="{{old('c_payment_day', $default->client->payment_day)}}">
											<label for="">日支払</label>
											@if ($errors->has('c_payment_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_payment_day') }}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>支払種別</label>
									<select class="browser-default{{$errors->has('c_payment_type')?' is-invalid':''}}" name="c_payment_type">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.payment_type') as $index => $name)
					          <option value="{{$index}}" @if(old('c_payment_type')==$index) selected @endif>{{$name}}</option>
					          @endforeach
									</select>
									@if ($errors->has('c_payment_type'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('c_payment_type') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap">

									<div class="title mb">発注先情報</div>

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field noGrow">
											<label>担当者</label>
										</div>
										<div class="itemFlexInner">
											<div class="input-field">
												<label for="">部署</label>
												<input placeholder="開発部" type="text" class="{{$errors->has('s_dept')?' is-invalid':''}}" name="s_dept" value="{{old('s_dept', $default->supplier->dept)}}">
												@if ($errors->has('s_dept'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_dept') }}</strong>
												</span>
												@endif
											</div>
											<div class="input-field">
												<label for="">役職</label>
												<input placeholder="開発部部長" type="text" class="{{$errors->has('s_position')?' is-invalid':''}}" name="s_position" value="{{old('s_position', $default->supplier->position)}}">
												@if ($errors->has('s_position'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_position') }}</strong>
												</span>
												@endif
											</div>
											<div class="input-field">
												<label for="">担当者</label>
												<input placeholder="□山□子" type="text" class="{{$errors->has('s_pic')?' is-invalid':''}}" name="s_pic" value="{{old('s_pic', $default->supplier->pic)}}">
												@if ($errors->has('s_pic'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_pic') }}</strong>
												</span>
												@endif
											</div>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field noGrow">
											<label>振込先</label>
										</div>
										<div class="itemFlexInner">
											<div class="input-field">
												<label for="">銀行名</label>
												<input placeholder="〇△銀行" type="text" class="{{$errors->has('s_bank')?' is-invalid':''}}" name="s_bank" value="{{old('s_bank', $default->supplier->bank)}}">
												@if ($errors->has('s_bank'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_bank') }}</strong>
												</span>
												@endif
											</div>
											<div class="input-field">
												<label for="">支店</label>
												<input placeholder="〇△支店" type="text" class="{{$errors->has('s_branch')?' is-invalid':''}}" name="s_branch" value="{{old('s_branch', $default->supplier->branch)}}">
												@if ($errors->has('s_branch'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_branch') }}</strong>
												</span>
												@endif
											</div>
											<div class="radioBox">
												@foreach(config('common.account_type') as $index => $name)
												<label>
													<input class="with-gap{{$errors->has('s_account_type')?' is-invalid':''}}" name="s_account_type" type="radio" value="{{$index}}" {{old('s_account_type', $default->supplier->account_type)==$index ? 'checked="checked"' : ''}}>
													<span>{{$name}}</span>
												</label>
												@endforeach
												@if ($errors->has('s_account_type'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_account_type') }}</strong>
												</span>
												@endif
											</div>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label for="orderPerson">口座番号</label>
											<input type="text" class="long{{$errors->has('s_account_number')?' is-invalid':''}}" name="s_account_number" value="{{old('s_account_number', $default->supplier->account_number)}}">
											@if ($errors->has('s_account_number'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('s_account_number') }}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label for="orderPerson">口座名義</label>
											<input type="text" class="long{{$errors->has('s_account_holder')?' is-invalid':''}}" name="s_account_holder" value="{{old('s_account_holder', $default->supplier->account_holder)}}">
											@if ($errors->has('s_account_holder'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('s_account_holder') }}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field noGrow">
											<label>支払条件</label>
										</div>
										<div class="itemFlexInner">
											<div class="input-field">
												<input type="text" class="short{{$errors->has('s_cut_off_day')?' is-invalid':''}}" name="s_cut_off_day" value="{{old('s_cut_off_day', $default->supplier->cut_off_day)}}">
												<label for="">日締め/</label>
												@if ($errors->has('s_cut_off_day'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_cut_off_day') }}</strong>
												</span>
												@endif
												<input type="text" class="short{{$errors->has('s_payment_term')?' is-invalid':''}}" name="s_payment_term" value="{{old('s_payment_term', $default->supplier->payment_term)}}">
												<label for="">ヵ月後</label>
												@if ($errors->has('s_payment_term'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_payment_term') }}</strong>
												</span>
												@endif
												<input type="text" class="short{{$errors->has('s_payment_day')?' is-invalid':''}}" name="s_payment_day" value="{{old('s_payment_day', $default->supplier->payment_day)}}">
												<label for="">日支払</label>
												@if ($errors->has('s_payment_day'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_payment_day') }}</strong>
												</span>
												@endif
											</div>
										</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

								<!--btnArea start-->
								<div class="btnArea">
									<input type="submit" value="登録" id="submit-button" class="waves-effect waves-light">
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
    	<script>
			$('#submit-button').on('click', function() {
				$(this).prop('disabled', true);
				$('form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

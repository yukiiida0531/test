<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>取引先詳細 | 取引先一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
		<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
		<style type="text/css">
		<!--
		#form .itemWrap {
			padding-bottom:0px !important
		}
		#form .itemWrap+.itemWrap {
			margin-top:0px !important
		}
		input[type="text"]:read-only {
			color:#000 !important
		}
		.title {
			margin-bottom:20px;
		}
		.titleLabel {
			color: #6bc240!important;
    		font-size: 14px;
    		font-weight: 900!important
		}
		.numeric,.num {
			text-align:right;
		}
		.num {
			max-width:60px !important;
		}
		.alpha {
			font-family: "游ゴシック体", YuGothic, "游ゴシック", "Yu Gothic", "メイリオ", sans-serif;
  			font-weight: 500;
			font-size: 100% !important;
		}
		.creditUpdate {
			margin-left:10px;
			margin-top:5px !important;
    		font-size: 13px;
		}
		.updatedInfo {
			text-align:right;
			font-size:13px;
			display:flex;
			justify-content: flex-end;
		}
		span.attention {
			font-size:13px;
			margin-top:5px;
			margin-left:5px;
			color:#F5667E;
		}
		.help {
			margin-top:5px;
			margin-left:20px;
			height:20px;
			width:20px;
			border-radius:50%;
			line-height:20px;
			text-align:center;
			background-color:#F5667E;
		}
		.helpIcon {
			font-size:15px;
			color:#fff;
			font-weight:800;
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
									@if(isset($search) && $search['type'] == 'companies')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.company_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">取引先詳細</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">


						<div class="subpageTitle">取引先詳細</div>

						<!--control start-->
						<div class="control">
							<ul>
								@can('delete')
								<li><a href="" class="waves-effect waves-light" id="company-delete"><img src="{{asset('img/icon_delete_fill.svg')}}" alt="">削除</a></li>
								@endcan
							</ul>
						</div>
						<!--control end-->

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

						<form id="form" method="post" action="{{url('/proj/companies/'.$default->id)}}">
							@csrf
							@method('PUT')

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<div class="title mb">基本情報</div>

								<!--item start-->
								@php $defaultClient = $default->client->exists ? "on" : "";@endphp
								@php $defaultSupplier = $default->supplier->exists ? "on" : "";@endphp
								<div class="item itemFlex">
									<div class="title">受発注</div>
									<div class="checkbox">
									<label>
										<input type="hidden" name="client">
										<input type="checkbox" class="checkType filled-in{{$errors->has('client')?' is-invalid':''}}" name="client" @if(old('client', $defaultClient)=="on") checked="checked" @endif}}>
										<span>受注</span>
										@if ($errors->has('client'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('client') }}</strong>
										</span>
										@endif
									</label>
									<label>
										<input type="hidden" name="supplier">
										<input type="checkbox" class="checkType filled-in{{$errors->has('supplier')?' is-invalid':''}}" id="supplier" name="supplier" @if(old('supplier', $defaultSupplier)=="on") checked="checked" @endif>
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
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="orderPerson">会社名</label>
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
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="orderPerson">フリガナ</label>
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
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="orderPerson">略称</label>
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
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label>法人番号</label>
										<input placeholder="13桁の数字" type="text" maxlength="13" class="validate{{$errors->has('corporate_number')?' is-invalid':''}}" id="corporate_number" name="corporate_number" value="{{old('corporate_number', $default->corporate_number)}}">
										@if ($errors->has('corporate_number'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('corporate_number')}}</strong>
											</span>
										@endif
										<div class="checkbox" style="margin-left:40px">
											<label>
											<input type="hidden" name="solo_proprietorship" value="0">
											<input type="checkbox" class="checkFlag filled-in" name="solo_proprietorship" id="solo_proprietorship" @if(old('solo_proprietorship',$default->solo_proprietorship)==1) checked="checked" @endif value="{{old('solo_proprietorship',$default->solo_proprietorship)}}">
												<span>個人事業主</span>
											</label>
										</div>
										<span style="margin-left:40px">
											<a href="https://www.houjin-bangou.nta.go.jp" target="_blank" rel="noopener noreferrer"><img src="{{asset('img/icon_search.svg')}}" style="width:16px;height:16px" alt="">&nbsp;国税庁&nbsp;法人番号公表サイトで調べる</a>
										</span>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone">
									<label style="white-space: nowrap">適格請求書発行事業者</label>
									<div class="radioBox">
									@foreach(config('common.qualified_invoice') as $index => $name)
										<label>
											<input class="with-gap qualified_invoice{{$errors->has('qualified_invoice')?' is-invalid':''}}" name="qualified_invoice" type="radio" value="{{$index}}" {{old('qualified_invoice', $default->qualified_invoice)=="$index" ? 'checked="checked"' : ''}}>
											<span>{{$name}}</span>
										</label>
									@endforeach
									@if ($errors->has('qualified_invoice'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('qualified_invoice') }}</strong>
									</span>
									@endif
									</div>
									<span style="margin-left:100px">
										<a href="https://www.invoice-kohyo.nta.go.jp" target="_blank" rel="noopener noreferrer"><img src="{{asset('img/icon_search.svg')}}" style="width:16px;height:16px" alt="">&nbsp;国税庁&nbsp;適格請求書発行事業者公表サイトで調べる</a>
									</span>
								</div>
								<!--item end-->
								
								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label>登録番号</label>
										<div class="registrationNumber" style="display:flex">
										<span style="padding-top:3px;padding-right:2px;font-weight:500">T</span><input placeholder="13桁の数字" type="text" maxlength="13" class="validate{{$errors->has('registration_number')?' is-invalid':''}}" id="registration_number" name="registration_number" value="{{old('registration_number', $default->registration_number)}}">
										</div>
										@if ($errors->has('registration_number'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('registration_number')}}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<label class="titleLabel">取引事業所</label>
								</div>
								<!--item end-->

								<!--tradingOfficeWrap start-->
								<div class="tradingOfficeWrap">
									<!--Yubinbango.js start-->
									<div class="h-adr">

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
										<div class="input-field">
											<label for="zip_code">〒</label>
											<span class="p-country-name" style="display:none;">Japan</span>
											<input placeholder="" type="text" maxlength="7" class="p-postal-code validate{{$errors->has('zip_code')?' is-invalid':''}}" id="zip_code" name="zip_code" value="{{old('zip_code',$default->zip_code)}}">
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
									<div class="item itemFlex borderNone paddingHalf">
										<label>都道府県</label>
										<select class="p-region-id browser-default{{$errors->has('prefecture')?' is-invalid':''}}" id="prefecture" name="prefecture">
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
									<div class="item itemFlex borderNone paddingHalf">
										<div class="input-field">
											<label for="city">市区町村</label>
											<input placeholder="" type="text" class="p-locality p-street-address long{{$errors->has('city')?' is-invalid':''}}" id="city" name="city" value="{{old('city', $default->city)}}">
											@if ($errors->has('city'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('city') }}</strong>
												</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
										<div class="input-field">
											<label for="address">番地・ビル等</label>
											<input placeholder="" type="text" class="p-extended-address long{{$errors->has('address')?' is-invalid':''}}" id="address" name="address" value="{{old('address', $default->address)}}">
											@if ($errors->has('address'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('address') }}</strong>
												</span>
											@endif
										</div>
									</div>
									<!--item end-->

									</div>
									<!--Yubinbango.js end-->

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
										<div class="input-field">
											<label for="tel">電話番号</label>
											<input placeholder="" maxlength="13" type="text" class="{{$errors->has('tel')?' is-invalid':''}}" id="tel" name="tel" value="{{old('tel', $default->tel)}}">
											@if ($errors->has('tel'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('tel') }}</strong>
												</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
										<div class="input-field">
											<label for="fax">FAX番号</label>
											<input placeholder="" maxlength="13" type="text" class="{{$errors->has('fax')?' is-invalid':''}}" id="fax" name="fax" value="{{old('fax', $default->fax)}}">
											@if ($errors->has('fax'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('fax') }}</strong>
												</span>
											@endif
										</div>
									</div>
									<!--item end-->

								</div>
								<!--tradingOfficeWrap end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

							<!--item start-->
							<div class="item t5">
								<label class="titleLabel">本社所在地</label>
								<!--item start-->
									<div class="input-field">
									<div class="checkbox">
										<label>
										@php
											$sameAs = 0;
											if (null!=old('same_as')) $sameAs = old('same_as');
											else if (isset($default->same_as)) $sameAs = $default->same_as;
										@endphp
										<input type="hidden" name="same_as" value="0">
										<input type="checkbox" class="filled-in @if ($sameAs!="0") close @endif" id="same_as" name="same_as" @if($sameAs!="0") checked="checked" @endif value="{{$sameAs}}">
										<span>取引事業所と同じ</span>
										</label>
									</div>
								</div>
							</div>
							<!--item end-->

							<!-- headOfficeWrap start -->
							<div class="headOfficeWrap">

							<!--Yubinbango.js start-->
								<div class="h-adr">

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="head_office_zip_code">〒</label>
										<span class="p-country-name" style="display:none;">Japan</span>
										<input placeholder="9500087" type="text" maxlength="7" class="p-postal-code validate{{$errors->has('head_office_zip_code')?' is-invalid':''}}" id="head_office_zip_code" name="head_office_zip_code" value="{{old('head_office_zip_code',$default->head_office_zip_code)}}">
										<span>※ハイフン抜き</span>
										@if ($errors->has('head_office_zip_code'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('head_office_zip_code') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<label>都道府県</label>
									<select class="p-region-id browser-default{{$errors->has('head_office_prefecture')?' is-invalid':''}}" id="head_office_prefecture" name="head_office_prefecture">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('pref') as $index => $name)
											<option value="{{$index}}" @if(old('head_office_prefecture', $default->head_office_prefecture)==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
									@if ($errors->has('head_office_prefecture'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('head_office_prefecture') }}</strong>
										</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="head_office_city">市区町村</label>
										<input placeholder="新潟市中央区東大通" type="text" class="p-locality p-street-address long{{$errors->has('head_office_city')?' is-invalid':''}}" id="head_office_city" name="head_office_city" value="{{old('head_office_city', $default->head_office_city)}}">
										@if ($errors->has('head_office_city'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('head_office_city') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="head_office_address">番地・ビル等</label>
										<input placeholder="2-3-26 プレイス新潟2F" type="text" class="p-extended-address long{{$errors->has('head_office_address')?' is-invalid':''}}" id="head_office_address" name="head_office_address" value="{{old('head_office_address', $default->head_office_address)}}">
										@if ($errors->has('head_office_address'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('head_office_address') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								</div>
								<!--Yubinbango.js end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="head_office_tel">電話番号</label>
										<input placeholder="025-290-5777" maxlength="13" type="text" class="{{$errors->has('head_office_tel')?' is-invalid':''}}" id="head_office_tel" name="head_office_tel" value="{{old('head_office_tel', $default->head_office_tel)}}">
										@if ($errors->has('head_office_tel'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('head_office_tel') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="head_office_fax">FAX番号</label>
										<input placeholder="025-290-5778" maxlength="13" type="text" class="{{$errors->has('head_office_fax')?' is-invalid':''}}" id="head_office_fax" name="head_office_fax" value="{{old('head_office_fax', $default->head_office_fax)}}">
										@if ($errors->has('head_office_fax'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('head_office_fax') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->
							</div>
							<!-- headOfficeWrap end -->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="company_url">URL</label>
										<input placeholder="https://primenet-group.com" type="text" class="long alpha {{$errors->has('company_url')?' is-invalid':''}}" id="company_url" name="company_url" value="{{old('company_url', $default->company_url)}}">
										<a href="{{old('company_url', $default->company_url)}}" target="_blank" rel="noopener noreferrer" class="companyUrl" style="margin-left:10px"><img src="{{asset('img/icon_url.svg')}}" style="width:16px;height:16px" alt="">&nbsp;URLを別ウィンドウで表示</a>
										@if ($errors->has('company_url'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('company_url') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->
							</div>
							<!--itemWrap end-->


							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<div class="title">代表者</div>

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="input-field">
										<label>役職名</label>
										<input placeholder="代表取締役社長" type="text" class="validate long {{$errors->has('representative_position')?' is-invalid':''}}" name="representative_position" value="{{old('representative_position', $default->representative_position)}}">
										@if ($errors->has('representative_position'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('representative_position')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="itemFlexInner">
										<div class="input-field">
											<label>氏名</label>
											<input placeholder="〇〇太郎" type="text" class="validate {{$errors->has('representative_name')?' is-invalid':''}}" name="representative_name" value="{{old('representative_name', $default->representative_name)}}">
											@if ($errors->has('representative_name'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('representative_name')}}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="itemFlexInner">
										<div class="input-field">
											<label>連絡先（メール/携帯等）</label>
											<input placeholder="taro@e-niigata.xxx / 080-1234-0000" type="text" class="long alpha validate {{$errors->has('representative_email')?' is-invalid':''}}" name="representative_email" value="{{old('representative_email', $default->representative_email)}}" style="min-width:360px">
											@if ($errors->has('representative_email'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('representative_email')}}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->


							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<div class="title">営業担当者</div>

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="itemFlexInner">
										<div class="input-field">
											<label>所属</label>
											<input placeholder="営業企画部" type="text" class="validate {{$errors->has('sales_dept')?' is-invalid':''}}" name="sales_dept" value="{{old('sales_dept', $default->sales_dept)}}">
											@if ($errors->has('sales_dept'))
												<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('sales_dept')}}</strong>
												</span>
											@endif
										</div>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<label>役職名</label>
											<input placeholder="課長" type="text" class="validate {{$errors->has('sales_position')?' is-invalid':''}}" name="sales_position" value="{{old('sales_position', $default->sales_position)}}">
											@if ($errors->has('sales_position'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('sales_position')}}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="itemFlexInner">
										<div class="input-field">
											<label>氏名</label>
											<input placeholder="〇〇太郎" type="text" class="validate {{$errors->has('sales_pic')?' is-invalid':''}}" name="sales_pic" value="{{old('sales_pic', $default->sales_pic)}}">
											@if ($errors->has('sales_pic'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('sales_pic')}}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="itemFlexInner">
										<div class="input-field">
										<label>連絡先（メール/携帯等）</label>
											<input placeholder="taro@e-niigata.xxx / 090-1234-0000" type="text" class="long alpha validate {{$errors->has('sales_email')?' is-invalid':''}}" name="sales_email" value="{{old('sales_email', $default->sales_email)}}" style="min-width:360px">
											@if ($errors->has('sales_email'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('sales_email')}}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<div class="title">会社概要</div>

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<label>設立年月日</label>
									<div class="">
										<div class="input-field">
											<input placeholder="2022" type="text" maxlength="4" class="num year {{$errors->has('est_year')?' is-invalid':''}}" name="est_year" value="{{old('est_year', $default->est_year)}}">
											<span class="unit">年</span>
											@if ($errors->has('est_year'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('est_year') }}</strong>
											</span>
											@endif
											<input placeholder="4" type="text" maxlength="2" class="num month {{$errors->has('est_month')?' is-invalid':''}}" name="est_month" value="{{old('est_month', $default->est_month)}}">
											<span class="unit">月</span>
											@if ($errors->has('est_month'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('est_month') }}</strong>
											</span>
											@endif
											<input placeholder="1" type="text" maxlength="2" class="num day {{$errors->has('est_day')?' is-invalid':''}}" name="est_day" value="{{old('est_day', $default->est_day)}}">
											<span class="unit">日</span>
											@if ($errors->has('est_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('est_day') }}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="input-field">
										<label for="capital">資本金</label>
										<input placeholder="100,000,000" maxlength="15" type="text" class="numeric validate {{$errors->has('capital')?' is-invalid':''}}" name="capital" value="{{old('capital', $default->capital)}}">
										<span class="unit">円</span>
										@if ($errors->has('capital'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('capital')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="input-field">
										<label for="industry">業種</label>
										<input placeholder="クラウドサービス企画・開発・運営" type="text" class="long validate {{$errors->has('industry')?' is-invalid':''}}" name="industry" value="{{old('industry', $default->industry)}}">
										@if ($errors->has('industry'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('industry')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="input-field">
										<label for="number_of_employees">社員数</label>
										<input placeholder="500" type="text" maxlength="6" class="numeric validate {{$errors->has('number_of_employees')?' is-invalid':''}}" name="number_of_employees" value="{{old('number_of_employees', $default->number_of_employees)}}">
										<span class="unit">人</span>
										@if ($errors->has('number_of_employees'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('number_of_employees')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="input-field">
										<label for="closing_month">決算月</label>
										<input placeholder="3" type="text" maxlength="2" class="numeric validate {{$errors->has('closing_month')?' is-invalid':''}}" name="closing_month" value="{{old('closing_month', $default->closing_month)}}">
										<span class="unit">月</span>
										@if ($errors->has('closing_month'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('closing_month')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item1">営業品目</label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item1')?' is-invalid':''}}" name="business_item1" value="{{old('business_item1', $default->business_item1)}}">
										@if ($errors->has('business_item1'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item1')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item2"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item2')?' is-invalid':''}}" name="business_item2" value="{{old('business_item2', $default->business_item2)}}">
										@if ($errors->has('business_item2'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item2')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item3"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item3')?' is-invalid':''}}" name="business_item3" value="{{old('business_item3', $default->business_item3)}}">
										@if ($errors->has('business_item3'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item3')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item4"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item4')?' is-invalid':''}}" name="business_item4" value="{{old('business_item4', $default->business_item4)}}">
										@if ($errors->has('business_item4'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item4')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5 borderNone paddingHalf">
									<div class="input-field">
										<label for="business_item5"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item5')?' is-invalid':''}}" name="business_item5" value="{{old('business_item5', $default->business_item5)}}">
										@if ($errors->has('business_item5'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item5')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">
								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<label>弊社担当者</label>
									<select class="browser-default select_search {{$errors->has('company_pic')?' is-invalid':''}}" name="company_pic">
										<option value="" disabled selected>選択してください。</option>
										@foreach($users as $user)
											@if ($user['retired']==0||$default->user_id==$user['id'])
											<option value="{{$user['id']}}" @if(old('company_pic', $default->user_id)==$user['id']) selected @endif>{{$user['name']}}</option>
											@endif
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
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="request_number">口座開設 稟議番号</label>
										<input placeholder="999" type="text" class="{{$errors->has('request_number')?' is-invalid':''}}" name="request_number" value="{{old('request_number', $default->request_number)}}">
										@if ($errors->has('request_number'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('request_number') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label>備考</label>
										<textarea name="note" class="auto-resize {{$errors->has('note')?' is-invalid':''}}" id="" cols="30" rows="10">{{old('note', $default->note)}}</textarea>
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

							<!--clientWrap start-->
							<div class="clientWrap" style="display:none">

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<div class="title mb">受注先情報</div>

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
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
									</div>
								</div>
								<!-- item end -->

								<!-- item start -->
								<div class="item itemFlex borderNone paddingHalf">
										<label></label>
									<div class="itemFlexInner">
										<div class="input-field">
											<label for="">氏名</label>
											<input placeholder="△川△男" type="text" class="{{$errors->has('c_pic')?' is-invalid':''}}" name="c_pic" value="{{old('c_pic', $default->client->pic)}}">
											@if ($errors->has('c_pic'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_pic') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label>連絡先(メール/携帯等)</label>
											<input placeholder="sankaku@e-niigata.xxx / 090-1234-9999" type="text" class="long alpha validate {{$errors->has('c_email')?' is-invalid':''}}" name="c_email" value="{{old('c_email', $default->client->email)}}" style="min-width:360px">
											@if ($errors->has('c_email'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('c_email')}}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
										<div class="title">振込先</div>
										<div class="checkbox">
											@foreach(config('common.transfer_to') as $index => $value)
											@if($value['display_type'] == '1')
												<label>
												  <input type="checkbox" class="transferTo filled-in{{$errors->has('c_transfer_to')?' is-invalid':''}}" name="c_transfer_to[]" value="{{$index}}" @if(in_array($index, old('c_transfer_to', explode(',', $default->client->transfer_to)))) checked="checked" @endif>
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
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field noGrow">
										<label>支払条件</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<input type="text" maxlength="2" class="numeric short{{$errors->has('c_cut_off_day')?' is-invalid':''}}" name="c_cut_off_day" value="{{old('c_cut_off_day', $default->client->cut_off_day)}}">
											<label for="">日締め/</label>
											@if ($errors->has('c_cut_off_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_cut_off_day') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('c_payment_term')?' is-invalid':''}}" name="c_payment_term" value="{{old('c_payment_term', $default->client->payment_term)}}">
											<label for="">ヵ月後</label>
											@if ($errors->has('c_payment_term'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_payment_term') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('c_payment_day')?' is-invalid':''}}" name="c_payment_day" value="{{old('c_payment_day', $default->client->payment_day)}}">
											<label for="">日支払</label>
											@if ($errors->has('c_payment_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_payment_day') }}</strong>
											</span>
											@endif
											<span class="attention">※随時支払の場合、0日締め/0ヵ月後/0日支払で入力してください。</span>
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<label>支払種別</label>
									<select class="browser-default{{$errors->has('c_payment_type')?' is-invalid':''}}" name="c_payment_type">
									@php
										$paymentType = "";
										if (null !== old('c_payment_type')) $paymentType = old('c_payment_type');
										else if (isset($default->client->payment_type)) $paymentType = $default->client->payment_type;
									@endphp

										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.payment_type') as $index => $name)
					          <option value="{{$index}}" @if($paymentType==$index) selected @endif>{{$name}}</option>
					          @endforeach
									</select>
									@if ($errors->has('c_payment_type'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('c_payment_type') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
										<div class="title">書類授受方法</div>
										<div class="checkbox">
										@foreach(config('common.delivery_method') as $index => $value)
											<label>
												<input type="checkbox" class="transferTo filled-in{{$errors->has('c_delivery_method')?' is-invalid':''}}" name="c_delivery_method[]" value="{{$index}}" @if(in_array($index, old('c_delivery_method', explode(',', $default->client->delivery_method)))) checked="checked" @endif>
												<span>{{$value}}</span>
											</label>
										@endforeach
										@if ($errors->has('c_delivery_method'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('c_delivery_method') }}</strong>
										</span>
										@endif
										</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							</diV>
							<!-- clientWrap end-->

							<!--supplierWrap start-->
							<div class="supplierWrap" style="display:none">

								<!--itemWrap start-->
								<div class="itemWrap border paddingHalf">

									<div class="title mb">発注先情報</div>

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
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
										</div>
									</div>
									<!-- item end -->

									<!-- item start -->
									<div class="item itemFlex borderNone paddingHalf">
										<label></label>
										<div class="itemFlexInner">
											<div class="input-field">
												<label for="">氏名</label>
												<input placeholder="□山□子" type="text" class="{{$errors->has('s_pic')?' is-invalid':''}}" name="s_pic" value="{{old('s_pic', $default->supplier->pic)}}">
												@if ($errors->has('s_pic'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_pic') }}</strong>
												</span>
												@endif
											</div>
											<div class="input-field">
												<label>連絡先(メール/携帯等)</label>
												<input placeholder="sikaku@e-niigata.xxx / 090-1234-9999" type="text" class="long alpha validate {{$errors->has('s_email')?' is-invalid':''}}" name="s_email" value="{{old('s_email', $default->supplier->email)}}" style="min-width:360px">
												@if ($errors->has('s_email'))
												<span class="invalid-feedback" role="alert">
													<strong>{{$errors->first('s_email')}}</strong>
												</span>
												@endif
											</div>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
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
												<label for="">支店名</label>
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
									<div class="item itemFlex borderNone paddingHalf">
										<div class="input-field">
											<label for="orderPerson">口座番号</label>
											<input type="text" maxlength="7" class="{{$errors->has('s_account_number')?' is-invalid':''}}" name="s_account_number" value="{{old('s_account_number', $default->supplier->account_number)}}">
											@if ($errors->has('s_account_number'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('s_account_number') }}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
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
									<div class="item itemFlex borderNone paddingHalf">
										<div class="input-field noGrow">
											<label>支払条件</label>
										</div>
										<div class="itemFlexInner">
											<div class="input-field">
												<input type="text" class="numeric short{{$errors->has('s_cut_off_day')?' is-invalid':''}}" name="s_cut_off_day" value="{{old('s_cut_off_day', $default->supplier->cut_off_day)}}">
												<label for="">日締め/</label>
												@if ($errors->has('s_cut_off_day'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_cut_off_day') }}</strong>
												</span>
												@endif
												<input type="text" class="numeric short{{$errors->has('s_payment_term')?' is-invalid':''}}" name="s_payment_term" value="{{old('s_payment_term', $default->supplier->payment_term)}}">
												<label for="">ヵ月後</label>
												@if ($errors->has('s_payment_term'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_payment_term') }}</strong>
												</span>
												@endif
												<input type="text" class="numeric short{{$errors->has('s_payment_day')?' is-invalid':''}}" name="s_payment_day" value="{{old('s_payment_day', $default->supplier->payment_day)}}">
												<label for="">日支払</label>
												@if ($errors->has('s_payment_day'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('s_payment_day') }}</strong>
												</span>
												@endif
												<ul style="border: 1px solid #f0f0f0;padding:5px">
												<li><span class="attention">※随時支払の場合、0日締め/0ヵ月後/0日支払で入力してください。</span></li>
												<li><span class="attention" style="font-size:80%">　フリーランスは原則「末締め翌末払い」とする。</span></li>
												<li><span class="attention" style="font-size:80%">　但し、栃倉様、コーデックス様は「末締め翌15日払い」とする。</span></li>
												</ul>
											</div>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex borderNone paddingHalf">
										<div class="title">書類授受方法</div>
										<div class="checkbox">
										@foreach(config('common.delivery_method') as $index => $value)
											<label>
												<input type="checkbox" class="transferTo filled-in{{$errors->has('s_delivery_method')?' is-invalid':''}}" name="s_delivery_method[]" value="{{$index}}" @if(in_array($index, old('s_delivery_method', explode(',', $default->supplier->delivery_method)))) checked="checked" @endif>
												<span>{{$value}}</span>
											</label>
										@endforeach
										@if ($errors->has('s_delivery_method'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('s_delivery_method') }}</strong>
										</span>
										@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="myNumber">
									<div class="item itemFlex borderNone paddingHalf">
										<label>マイナンバー</label>
										<select class="browser-default{{$errors->has('my_number_received')?' is-invalid':''}}" name="my_number_received" id="my_number_received">
											<option value="" selected>選択してください。</option>
											@foreach(config('common.my_number_received') as $index => $name)
												<option value="{{$index}}" @if(old('my_number_received',$default->supplier->my_number_received)==$index) selected @endif>{{$name}}</option>
											@endforeach
										</select>
										@if ($errors->has('my_number_received'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('my_number_received') }}</strong>
										</span>
										@endif
									</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

								</div>
								<!--supplierWrap end-->

								<!--itemWrap start-->
								<div class="itemWrap borderNone paddingHalf">

								<!--item start-->
									<div class="item itemFlex border paddingHalf">
										<label>与信ランク</label>
										<select class="browser-default{{$errors->has('credit_rank')?' is-invalid':''}}" id="credit_rank" name="credit_rank" style="height:32px;font-size:16px;margin-right:10px">
											<option value="" selected>選択してください。</option>
											@foreach(config('common.credit_rank') as $index => $name)
												<option value="{{$index}}" @if(old('credit_rank',$default->credit_rank)==$index) selected @endif>{{$name}}</option>
												@endforeach
										</select>
										@if ($errors->has('credit_rank'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('credit_rank') }}</strong>
											</span>
										@endif

										<select class="browser-default{{$errors->has('credit_sign')?' is-invalid':''}}" id="credit_sign" name="credit_sign" style="height:32px;font-size:16px;margin-right:10px">
											<option value="" selected></option>
											@foreach(config('common.credit_sign') as $index => $name)
												<option value="{{$index}}" @if(old('credit_sign',$default->credit_sign)==$index) selected @endif>{{$name}}</option>
												@endforeach
										</select>
										@if ($errors->has('credit_sign'))
											<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('credit_sign') }}</strong>
											</span>
										@endif
										<div class="help">
											<a href="{{ route('riskmonster') }}" target="_blank" rel="noopener noreferrer"><span class="helpIcon">?</span></a>
										</div>
										<span class="creditUpdate">@isset($default->credit_updated_at){{$default->credit_updated_at->format('Y-m-d')}}：@endisset @isset($creditUser->nickname) {{$creditUser->nickname}} @endisset</span>
										</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

								@php
									$created = $default->created_at;
									$lastUpdated = $default->updated_at;
									$clientUpdated = isset($default->client->updated_at) ? $default->client->updated_at : '' ;
									$supplierUpdated = isset($default->supplier->updated_at) ? $default->supplier->updated_at : '';
									if($lastUpdated>=$clientUpdated&&$lastUpdated>=$supplierUpdated) {
										$lastModified = $lastUpdated;
									} elseif ($clientUpdated>=$supplierUpdated) {
										$lastModified = $clientUpdated;
									} else {
										$lastModified = $supplierUpdated;
									}
								@endphp
								<p class="updatedInfo">登録日：{{$created}}<br>最終更新日：{{$lastModified}}</p>
								<!--itemWrap end-->

								<!--btnArea start-->
								<div class="btnArea">
								@can('write')
									<button type="button" class="submit waves-effect waves-light" id="submit_button">更新</button>
									<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
								@endcan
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

		<form id="company-delete-form" method="post" action="{{url('/proj/companies/'.$default->id)}}" style="display: none;">
			@csrf
			@method('DELETE')
		</form>

		<!--scripts start-->
		<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/jquery.autoKana.js')}}"></script>
		<script src="{{asset('js/select2.min.js')}}"></script>
		<script src="https://yubinbango.github.io/yubinbango/yubinbango.js" charset="UTF-8"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
		var isLoad = true; // 初期Load判定用
		var msg_MyNumberAlert = '※　注意事項　※\n\n発注先が個人事業主の場合、\n取引開始時にマイナンバーの提出が必要となる場合があります。\n\n詳しくは経営企画部にお問い合わせください。';
		$(function(){
    		$.fn.autoKana('input[name="company_name"] ', 'input[name="kana"]', {katakana:true});
			$('.numeric').each(function() {
    			var num = addComma($(this).val());
				$(this).val(num);
			});
			$('.checkType').each(function() {
				$('.checkType').trigger('click');
			});

			setSoloProprietorship();

			if($('#same_as').hasClass('close')) {
				$('.headOfficeWrap').slideToggle(500);
			}
			isLoad = false;
		});
		$(document).ready(function() {
				$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
				});
		});

		$('.checkType').on('click', function(e) {
			if ($(this).prop("checked") == true) {

				if ($(this).attr('name')=='client') {
					$('.clientWrap').css("display", "block");
					setDefaultTransferTo();
				}
				if ($(this).attr('name')=='supplier') {
					$('.supplierWrap').css("display", "block");
				}

			} else {
				if ($(this).attr('name')=='client') {
					$('.clientWrap').css("display", "none");
				}
				if ($(this).attr('name')=='supplier') {
					$('.supplierWrap').css("display", "none");
				}
			}
			/* e.preventDefault(); */
			/* e.stopPropagation(); */
			/* e.stopImmediatePropagation(); */
		});

		function setDefaultTransferTo() {
			$clientDefaultTransferTo = @json(config('common.client_default_transfer_to'));
			$checkedCount = 0;
			$('.transferTo').each(function() {
				if ($(this).prop("checked") == true) $checkedCount++;
			});
			if ($checkedCount==0) {
				$('.transferTo').each(function() {
					if ($(this).val()==$clientDefaultTransferTo) {
						$(this).prop("checked",true);
					}
				});
			}
		}

		$('.checkFlag').on('click', function() {
			if ($(this).prop("checked") == true) {
				$(this).val(1);
			} else {
				$(this).val(0);
			}
		});

		$('#solo_proprietorship').on('click', function() {
			setSoloProprietorship();
		});
		$('.qualified_invoice').on('change', function() {
			if ($(this).val()==1) {
				if ($('#solo_proprietorship').val() == 1) {
					setRegistrationNumber('input');
				} else {
					setRegistrationNumber('readonly');
				}
			} else {
				setRegistrationNumber('hidden');
			}
		}); 

		function setSoloProprietorship() {
			var invoice = getQualifiedInvoice();

			if ($('#solo_proprietorship').prop("checked") == true) {
				$('#solo_proprietorship').val('1');
				if ($('#supplier').prop("checked") == true) {
					if (isLoad!=true) {
						alert (msg_MyNumberAlert);
					}
				}
				setCorporateNumber('hidden');
				if (invoice=='0') {
					setRegistrationNumber('hidden');
				} else if (invoice=='1') {
					setRegistrationNumber('input');
				} else {
					setRegistrationNumber('readonly');
				}
				$('.myNumber').css("display", "block");
			} else {
				$('#solo_proprietorship').val('0');
				setCorporateNumber('input');
				if (invoice==0) {
					setRegistrationNumber('hidden');
				} else if (invoice==1) {
					setRegistrationNumber('readonly');
				} else  {
					setRegistrationNumber('readonly');
				}
				$('.myNumber').css("display", "none");
			}
		}

		function setCorporateNumber($para) {
			if ($para=='readonly') {
				$('#corporate_number').attr('readonly',true);
			} else if ($para=='input') {
				$('#corporate_number').css('visibility','visible');
				$('#corporate_number').attr('readonly',false);
			} else if ($para=='hidden') {
				$('#corporate_number').css('visibility','hidden');
				/* $('#corporate_number').val(''); */
			}
		}
		function setRegistrationNumber($para) {
			if ($para=='readonly') {
				$('.registrationNumber').css('visibility','visible');
				if (getQualifiedInvoice()==1) {
					$('#registration_number').val($('#corporate_number').val());
				}
				$('#registration_number').attr('readonly',true);
			} else if ($para=='input') {
				$('.registrationNumber').css('visibility','visible');
				$('#registration_number').attr('readonly',false);
			} else if ($para=='hidden') {
				$('.registrationNumber').css('visibility','hidden');
				$('#registration_number').val('');
			}
		}
		function getQualifiedInvoice() {
			var val =  $('input:radio[name="qualified_invoice"]:checked').val();
			return val;
		}
	
		$('#supplier').on('click', function() {
			if (!isLoad) {
				if ($(this).prop("checked") == true) {
					if ($('#solo_proprietorship').prop("checked") == true) {
						alert (msg_MyNumberAlert);
					}
				}
			}
		});

		$('#same_as').on('click', function() {
			if ($("#same_as").prop("checked") == true) {
				$(this).val('1');
				$('#head_office_zip_code').val($('#zip_code').val());
				$('#head_office_prefecture').val($('#prefecture').val());
				$('#head_office_city').val($('#city').val());
				$('#head_office_address').val($('#address').val());
				$('#head_office_tel').val($('#tel').val());
				$('#head_office_fax').val($('#fax').val());
			} else {
				$(this).val('0');
			}
			$('.headOfficeWrap').slideToggle(500);
		});


		$(document).on("keyup", "#company_url", function (e) {
			$('.companyUrl').attr('href',$(this).val());
		});

		$(document).on("keyup", "#corporate_number", function (e) {
			if ($('#solo_proprietorship').val() != 1&&getQualifiedInvoice()==1) {
				$('#registration_number').val($(this).val());
			}
		});

		$('.companyUrl').on('click', function() {
			if ($(this).attr('href').length>0) {
				window.open(this.href);
			}
			return false;
		});

		$('#submit_button').on('click', function() {
			event.preventDefault();
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			if ($('#solo_proprietorship').prop("checked") == true) {
				$('#corporate_number').val('');
			} else {
				$('#my_number_received').val('');
			}
			$('#form').submit();
		});

		$('#company-delete').on('click', function() {
			event.preventDefault();
			if(confirm('取引先を削除します。よろしいですか？')) {
				$('#company-delete-form').submit();
			}
		});
		</script>
		<!--scripts end-->

	</body>
</html>

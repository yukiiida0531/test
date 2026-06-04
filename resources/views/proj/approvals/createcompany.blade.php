<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>稟議書追加 | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
	<style type="text/css">
		<!--
		.num {
			text-align:right;
			max-width:60px !important;
		}
		.alpha {
			font-family: "游ゴシック体", YuGothic, "游ゴシック", "Yu Gothic", "メイリオ", sans-serif;
  			font-weight: 500;
			  font-size: 100% !important;
		}
		.arrow {
		}
		input[readonly] {
 			 background-color: #ccc;
			color: #000 !important;
		}
		#form .itemWrap {
			padding-bottom:0px !important
		}
		#form .itemWrap+.itemWrap {
			margin-top:0px !important
		}
		.title {
			margin-bottom:20px;
		}
		.radioBox label{
			margin-right:0px !important;
		}
		p.approvalParent,p.approvalChild {
			margin:0 0 0 auto;
			float:right;
			color:#F5667E;
			font-weight: 800;
		}
		p.approvalParent+p.approvalChild {
			margin:auto 0 0 20px;
			float:left;
			color:#F5667E;
		}
		.titleLabel {
			color: #6bc240!important;
    		font-size: 14px;
    		font-weight: 700
		}
		span.unit{font-size:13px}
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
	<script src="https://yubinbango.github.io/yubinbango/yubinbango.js" charset="UTF-8"></script>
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
			<div class="oneColumn oneColumnBgColor">

				<!--breadClumnbs start-->
				<div class="breadClumnbs">
					<nav>
						<div class="nav-wrapper">
							<div>
								<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
								<span class="breadcrumb">稟議書追加(新規取引口座)</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->

				<!--prdModHeader start-->
				<div class="prdModHeader">

					<!--tab start-->
					<div class="tab">
						<ul>
							<li><span>稟議書（新規取引口座）</span></li>
						</ul>
					</div>
					<!--tab end-->

				</div>
				<!--prdModHeader end-->

				<!--prdMod start-->
				<div class="prdMod prdMod--add">

					@if ($errors->any())
						<div class="errorBox">
							<ul>
							@if ($errors->has('SYSTEM'))
								<li>
									<div class="inner">{{$errors->first('SYSTEM')}}</div>
								</li>
							@else

								<li>
									<div class="inner">入力エラーがあります。</div>
								</li>
								@if ($errors->has('All'))
									<li>
										<div class="inner">{{$errors->first('All')}}</div>
									</li>
								@endif
							@endif
							</ul>
						</div>
					@endif

					<form id="form" method="post" action="{{url('/proj/approvals/storecompany')}}" enctype="multipart/form-data">
						@csrf

						<!--itemWrap start-->
						<div class="itemWrap border">

							<div class="title mb">基本情報</div>

							<!--item start-->
							<div class="item t5">
								<label>会社</label>
								<select class="browser-default{{$errors->has('group_company_id')?' is-invalid':''}}" name="group_company_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($groupCompanies as $groupCompany)
									<option value="{{$groupCompany->id}}" @if(old('group_company_id', $default->group_company_id)==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
									@endforeach
								</select>
								@if ($errors->has('group_company_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('group_company_id') }}</strong>
								</span>
								@endif
								@isset($default->parent_approval_id)
									@php
										$approvalNumber = substr($default->approvalParent->year,2,2).' - '.sprintf('%04d',$default->approvalParent->approval_number);
									@endphp
									<p class="approvalParent">
									修正先稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalParent->year.'/'.$default->approvalParent->approval_number.'/editcompany')}}">{{$approvalNumber}}</a>
									<input type="hidden" name="parent_approval_id" value="{{$default->parent_approval_id}}">
									</p>
								@endisset
								@isset($default->child_approval_id)
									@php
										$approvalNumber = substr($default->approvalChild->year,2,2).' - '.sprintf('%04d',$default->approvalChild->approval_number);
									@endphp
									<p class="approvalChild">
									修正元稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalChild->year.'/'.$default->approvalChild->approval_number.'/editcompany')}}">{{$approvalNumber}}</a>
									<input type="hidden" name="child_approval_id" value="{{$default->child_approval_id}}">
									</p>
								@endisset
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>起案日</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										@php
										$ymd = isset($default->drafting_date) ? $default->drafting_date : date('Y-m-d');
										@endphp
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('drafting_date')?' is-invalid':''}}" name="drafting_date" value="{{old('drafting_date', $ymd)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('drafting_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('drafting_date')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>起案者</label>
								<select id="voter_id" class="browser-default select_search {{$errors->has('voter_id')?' is-invalid':''}}" name="voter_id">
									<option value="" disabled selected>選択してください。</option>

									@foreach($users as $user)
									<option value="{{$user['id']}}" @if(old('voter_id', auth()->user()->id)==$user['id']) selected @endif>{{$user['name']}}</option>
									@endforeach
								</select>
								@if ($errors->has('voter_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('voter_id') }}</strong>
								</span>
								@endif
								<label style="margin-left:30px">部門</label>
								<select id="dept_id" class="browser-default{{$errors->has('dept_id')?' is-invalid':''}}" name="dept_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($depts as $dept)
									<option value="{{$dept->id}}" @if(old('dept_id', $default->dept_id)==$dept->id) selected @endif>{{$dept->name}}</option>
									@endforeach
								</select>
								@if ($errors->has('dept_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('dept_id') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->

<!--
							<div class="item t5">
								<label>申請種類</label>
								<select id="application_type" class="browser-default{{$errors->has('application_type')?' is-invalid':''}}" name="application_type">
									<option value="5" selected>新規取引口座</option>
								</select>
								@if ($errors->has('application_type'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('application_type') }}</strong>
								</span>
								@endif
							</div>
-->
							<!--item end-->

							@if ($registryType==2)
								<!--item start-->
								<div class="item t5">
									<label>稟議区分</label>
									<select id="application_registry" class="browser-default{{$errors->has('application_registry')?' is-invalid':''}}" name="application_registry">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.application_registry') as $index => $value)
											<option value="{{$index}}" @if($registryType==$index) selected @else disabled @endif>{{$value}}</option>
										@endforeach
									</select>
									@if ($errors->has('application_registry'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('application_registry') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div id="modificationDate">
									<div class="item t5">
										<label>修正日</label>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												@php
												$ymd = isset($default->modification_date) ? $default->modification_date : date('Y-m-d');
												@endphp
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('modification_date')?' is-invalid':''}}" name="modification_date" value="{{old('modification_date', $ymd)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											@if ($errors->has('modification_date'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('modification_date')}}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->
							@endif

							<!--item start-->
<!--
							<div class="item t5">
								<div class="input-field">
									<label>稟議No</label>
									<input type="text" class="browser-default short {{$errors->has('approval_number')?' is-invalid':''}}" name="approval_number" value="{{old('approval_number')}}">
									@if ($errors->has('approval_number'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('approval_number')}}</strong>
									</span>
									@endif
									<label><span class="attention" style="margin-left:20px">※過去の稟議書を登録する時に入力してください。（新規登録時は入力不要）</span></label>
								</div>
							</div>
-->
							<!--item end-->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">

							<div class="title">申請内容</div>

							<div class="item t5">
								<div class="input-field">
									<label>受発注</label>
									<div class="checkbox">
										<label>
										@php
											$clientFlag = 0; 
											if (null !== old('client_flag')) $clientFlag = old('client_flag');
											else if (isset($default->approvalCompany->client_flag)) $clientFlag = $default->approvalCompany->client_flag;
											$clientDisplay = ($clientFlag==1) ? 'block' : 'none' ;
										@endphp
											<input type="hidden" name="client_flag" value="0">
											<input type="checkbox" class="checkFlag filled-in{{$errors->has('client_flag')?' is-invalid':''}}" name="client_flag" @if($clientFlag=="1") checked="checked" @endif value="{{$clientFlag}}">
											<span>受注{{$default->client_flag}}</span>
											@if ($errors->has('client_flag'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client_flag') }}</strong>
											</span>
											@endif
										</label>
										<label>
										@php
											$supplierFlag = 0; 
											if (null !== old('supplier_flag')) $supplierFlag = old('supplier_flag');
											else if (isset($default->approvalCompany->supplier_flag)) $supplierFlag = $default->approvalCompany->supplier_flag;
											$supplierDisplay = ($supplierFlag==1) ? 'block' : 'none' ;
										@endphp
											<input type="hidden" name="supplier_flag" value="0">
											<input type="checkbox" class="checkFlag filled-in{{$errors->has('supplier_flag')?' is-invalid':''}}" id="supplier_flag" name="supplier_flag" @if($supplierFlag=="1") checked="checked" @endif value="{{$supplierFlag}}">
											<span>発注</span>
											@if ($errors->has('supplier_flag'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier_flag') }}</strong>
											</span>
											@endif
										</label>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>会社名</label>
									<input placeholder="株式会社〇〇" type="text" class="long validate{{$errors->has('company_name')?' is-invalid':''}}" name="company_name" value="{{old('company_name', $default->approvalCompany->company_name)}}">
									@if ($errors->has('company_name'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('company_name')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>フリガナ</label>
									<input placeholder="カブシキガイシャマルマル" type="text" class="long validate{{$errors->has('company_kana')?' is-invalid':''}}" name="company_kana" value="{{old('company_kana', $default->approvalCompany->company_kana)}}">
									@if ($errors->has('company_kana'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('company_kana')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>略称</label>
									<input placeholder="マルマル" type="text" class="long validate{{$errors->has('company_abbreviation')?' is-invalid':''}}" name="company_abbreviation" value="{{old('company_abbreviation', $default->approvalCompany->company_abbreviation)}}">
									@if ($errors->has('company_abbreviation'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('company_abbreviation')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>法人番号</label>
									<input placeholder="13桁の数字" type="text" maxlength="13" class="validate{{$errors->has('corporate_number')?' is-invalid':''}}" id="corporate_number" name="corporate_number" value="{{old('corporate_number', $default->approvalCompany->corporate_number)}}">
									@if ($errors->has('corporate_number'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('corporate_number')}}</strong>
										</span>
									@endif
									<div class="checkbox" style="margin-left:40px">
										<label>
										<input type="hidden" name="solo_proprietorship" value="0">
										<input type="checkbox" class="checkFlag filled-in" name="solo_proprietorship" id="solo_proprietorship" @if(old('solo_proprietorship',$default->approvalCompany->solo_proprietorship)==1) checked="checked" @endif value="{{old('solo_proprietorship',$default->approvalCompany->solo_proprietorship)}}">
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
							<div class="item t5">
								<label>適格請求書発行事業者</label>
								<div class="radioBox">
								@foreach(config('common.qualified_invoice') as $index => $name)
									<label>
										<input class="with-gap qualified_invoice{{$errors->has('qualified_invoice')?' is-invalid':''}}" name="qualified_invoice" type="radio" value="{{$index}}" {{old('qualified_invoice', $default->approvalCompany->qualified_invoice)=="$index" ? 'checked="checked"' : ''}}>
										<span>{{$name}}</span>
									</label>
								@endforeach
								@if ($errors->has('qualified_invoice'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('qualified_invoice') }}</strong>
								</span>
								@endif
								<span style="margin-left:130px">
									<a href="https://www.invoice-kohyo.nta.go.jp" target="_blank" rel="noopener noreferrer"><img src="{{asset('img/icon_search.svg')}}" style="width:16px;height:16px" alt="">&nbsp;国税庁&nbsp;適格請求書発行事業者公表サイトで調べる</a>
									</span>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>登録番号</label>
									<div class="registrationNumber" style="display:flex">
									<span style="padding-top:3px;padding-right:2px;font-weight:500">T</span><input placeholder="13桁の数字" type="text" maxlength="13" class="validate{{$errors->has('registration_number')?' is-invalid':''}}" id="registration_number" name="registration_number" value="{{old('registration_number', $default->approvalCompany->registration_number)}}">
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
							<div class="item t5">
								<label class="titleLabel">取引事業所</label>
							</div>
							<!--item end-->

							<!--tradingOfficeWrap start-->
							<div class="tradingOfficeWrap">
								<!--Yubinbango.js start-->
								<div class="h-adr">

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label for="trading_office_zip_code">〒</label>
										<span class="p-country-name" style="display:none;">Japan</span>
										<input placeholder="9500087" type="text" maxlength="7" class="p-postal-code validate{{$errors->has('trading_office_zip_code')?' is-invalid':''}}" id="trading_office_zip_code" name="trading_office_zip_code" value="{{old('trading_office_zip_code',$default->approvalCompany->trading_office_zip_code)}}">
										<span>※ハイフン抜き</span>
										@if ($errors->has('trading_office_zip_code'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('trading_office_zip_code') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<label>都道府県</label>
									<select class="p-region-id browser-default{{$errors->has('trading_office_prefecture')?' is-invalid':''}}" id="trading_office_prefecture" name="trading_office_prefecture">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('pref') as $index => $name)
											<option value="{{$index}}" @if(old('trading_office_prefecture', $default->approvalCompany->trading_office_prefecture)==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
									@if ($errors->has('trading_office_prefecture'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('trading_office_prefecture') }}</strong>
										</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label for="trading_office_city">市区町村</label>
										<input placeholder="新潟市中央区東大通" type="text" class="p-locality p-street-address long{{$errors->has('trading_office_city')?' is-invalid':''}}" id="trading_office_city" name="trading_office_city" value="{{old('trading_office_city', $default->approvalCompany->trading_office_city)}}">
										@if ($errors->has('trading_office_city'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('trading_office_city') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label for="trading_office_address">番地・ビル等</label>
										<input placeholder="2-3-26 プレイス新潟2F" type="text" class="p-extended-address long{{$errors->has('trading_office_address')?' is-invalid':''}}" id="trading_office_address" name="trading_office_address" value="{{old('trading_office_address', $default->approvalCompany->trading_office_address)}}">
										@if ($errors->has('trading_office_address'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('trading_office_address') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								</div>
								<!--Yubinbango.js end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label for="trading_office_tel">電話番号</label>
										<input placeholder="025-290-5777" maxlength="13" type="text" class="{{$errors->has('trading_office_tel')?' is-invalid':''}}" id="trading_office_tel" name="trading_office_tel" value="{{old('trading_office_tel', $default->approvalCompany->trading_office_tel)}}">
										@if ($errors->has('trading_office_tel'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('trading_office_tel') }}</strong>
											</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label for="trading_office_fax">FAX番号</label>
										<input placeholder="025-290-5778" maxlength="13" type="text" class="{{$errors->has('trading_office_fax')?' is-invalid':''}}" id="trading_office_fax" name="trading_office_fax" value="{{old('trading_office_fax', $default->approvalCompany->trading_office_fax)}}">
										@if ($errors->has('trading_office_fax'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('trading_office_fax') }}</strong>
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
											else if (isset($default->approvalCompany->same_as)) $sameAs = $default->approvalCompany->same_as;
										@endphp
										<input type="hidden" name="same_as" value="0">
										<input type="checkbox" class="filled-in @if ($sameAs!="0") close @endif" id="same_as" name="same_as" @if($sameAs!="0") checked="checked" @endif value="{{$sameAs}}">
											<span>取引事業所と同じ</span>
										</label>
									</div>
								</div>
							</div>
							<!--item end-->

							<!--headOfficeWrap start-->
						<div class="headOfficeWrap">

							<!--Yubinbango.js start-->
							<div class="h-adr">

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="head_office_zip_code">〒</label>
									<span class="p-country-name" style="display:none;">Japan</span>
									<input placeholder="9500087" type="text" maxlength="7" class="p-postal-code validate{{$errors->has('head_office_zip_code')?' is-invalid':''}}" id="head_office_zip_code" name="head_office_zip_code" value="{{old('head_office_zip_code',$default->approvalCompany->head_office_zip_code)}}">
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
							<div class="item t5">
								<label>都道府県</label>
								<select class="p-region-id browser-default{{$errors->has('head_office_prefecture')?' is-invalid':''}}" id="head_office_prefecture" name="head_office_prefecture">
									<option value="" disabled selected>選択してください。</option>
									@foreach(config('pref') as $index => $name)
										<option value="{{$index}}" @if(old('head_office_prefecture', $default->approvalCompany->head_office_prefecture)==$index) selected @endif>{{$name}}</option>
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
							<div class="item t5">
								<div class="input-field">
									<label for="head_office_city">市区町村</label>
									<input placeholder="新潟市中央区東大通" type="text" class="p-locality p-street-address long{{$errors->has('head_office_city')?' is-invalid':''}}" id="head_office_city" name="head_office_city" value="{{old('head_office_city', $default->approvalCompany->head_office_city)}}">
									@if ($errors->has('head_office_city'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('head_office_city') }}</strong>
										</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="head_office_address">番地・ビル等</label>
									<input placeholder="2-3-26 プレイス新潟2F" type="text" class="p-extended-address long{{$errors->has('head_office_address')?' is-invalid':''}}" id="head_office_address" name="head_office_address" value="{{old('head_office_address', $default->approvalCompany->head_office_address)}}">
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
							<div class="item t5">
								<div class="input-field">
									<label for="head_office_tel">電話番号</label>
									<input placeholder="025-290-5777" maxlength="13" type="text" class="{{$errors->has('head_office_tel')?' is-invalid':''}}" id="head_office_tel" name="head_office_tel" value="{{old('head_office_tel', $default->approvalCompany->head_office_tel)}}">
									@if ($errors->has('head_office_tel'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('head_office_tel') }}</strong>
										</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="head_office_fax">FAX番号</label>
									<input placeholder="025-290-5778" maxlength="13" type="text" class="{{$errors->has('head_office_fax')?' is-invalid':''}}" id="head_office_fax" name="head_office_fax" value="{{old('head_office_fax', $default->approvalCompany->head_office_fax)}}">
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
							<div class="item t5">
								<div class="input-field">
									<label for="company_url">URL</label>
									<input placeholder="https://primenet-group.com" type="text" class="long alpha {{$errors->has('company_url')?' is-invalid':''}}" id="company_url" name="company_url" value="{{old('company_url', $default->approvalCompany->company_url)}}">
									<a href="{{old('company_url', $default->approvalCompany->company_url)}}" target="_blank" rel="noopener noreferrer" class="companyUrl" style="margin-left:10px"><img src="{{asset('img/icon_url.svg')}}" style="width:16px;height:16px" alt="">&nbsp;URLを別ウィンドウで表示</a>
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
								<div class="item t5">
									<div class="input-field">
										<label>役職名</label>
										<input placeholder="代表取締役社長" type="text" class="validate long {{$errors->has('representative_position')?' is-invalid':''}}" name="representative_position" value="{{old('representative_position', $default->approvalCompany->representative_position)}}">
										@if ($errors->has('representative_position'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('representative_position')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="itemFlexInner">
										<div class="input-field">
											<label>氏名</label>
											<input placeholder="〇〇太郎" type="text" class="validate {{$errors->has('representative_name')?' is-invalid':''}}" name="representative_name" value="{{old('representative_name', $default->approvalCompany->representative_name)}}">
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
											<label>連絡先(メール/携帯等)</label>
											<input placeholder="taro@e-niigata.xxx / 080-1234-0000" type="text" class="long alpha validate {{$errors->has('representative_email')?' is-invalid':''}}" name="representative_email" value="{{old('representative_email', $default->approvalCompany->representative_email)}}" style="min-width:360px">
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
								<div class="item t5">
									<div class="itemFlexInner">
										<div class="input-field">
											<label>所属</label>
											<input placeholder="営業企画部" type="text" class="validate {{$errors->has('sales_dept')?' is-invalid':''}}" name="sales_dept" value="{{old('sales_dept', $default->approvalCompany->sales_dept)}}">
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
											<input placeholder="課長" type="text" class="validate {{$errors->has('sales_position')?' is-invalid':''}}" name="sales_position" value="{{old('sales_position', $default->approvalCompany->sales_position)}}">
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
								<div class="item t5">
									<div class="itemFlexInner">
										<div class="input-field">
											<label>氏名</label>
											<input placeholder="〇〇太郎" type="text" class="validate {{$errors->has('sales_pic')?' is-invalid':''}}" name="sales_pic" value="{{old('sales_pic', $default->approvalCompany->sales_pic)}}">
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
											<label>連絡先(メール/携帯等)</label>
											<input placeholder="taro@e-niigata.xxx / 090-1234-0000" type="text" class="long alpha validate {{$errors->has('sales_email')?' is-invalid':''}}" name="sales_email" value="{{old('sales_email', $default->approvalCompany->sales_email)}}" style="min-width:360px">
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
								<div class="item t5">
									<label>設立年月日</label>
									<div class="">
										<div class="input-field">
											<input placeholder="2022" type="text" maxlength="4" class="num year {{$errors->has('est_year')?' is-invalid':''}}" name="est_year" value="{{old('est_year', $default->approvalCompany->est_year)}}">
											<span class="unit">年</span>
											@if ($errors->has('est_year'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('est_year') }}</strong>
											</span>
											@endif
											<input placeholder="4" type="text" maxlength="2" class="num month {{$errors->has('est_month')?' is-invalid':''}}" name="est_month" value="{{old('est_month', $default->approvalCompany->est_month)}}">
											<span class="unit">月</span>
											@if ($errors->has('est_month'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('est_month') }}</strong>
											</span>
											@endif
											<input placeholder="1" type="text" maxlength="2" class="num day {{$errors->has('est_day')?' is-invalid':''}}" name="est_day" value="{{old('est_day', $default->approvalCompany->est_day)}}">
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
								<div class="item t5">
									<div class="input-field">
										<label for="capital">資本金</label>
										<input placeholder="100,000,000" maxlength="15" type="text" class="numeric validate {{$errors->has('capital')?' is-invalid':''}}" name="capital" value="{{old('capital', $default->approvalCompany->capital)}}">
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
								<div class="item t5">
									<div class="input-field">
										<label for="industry">業種</label>
										<input placeholder="クラウドサービス企画・開発・運営" type="text" class="long validate {{$errors->has('industry')?' is-invalid':''}}" name="industry" value="{{old('industry', $default->approvalCompany->industry)}}">
										@if ($errors->has('industry'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('industry')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label for="number_of_employees">社員数</label>
										<input placeholder="500" type="text" maxlength="6" class="numeric validate {{$errors->has('number_of_employees')?' is-invalid':''}}" name="number_of_employees" value="{{old('number_of_employees', $default->approvalCompany->number_of_employees)}}">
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
								<div class="item t5">
									<div class="input-field">
										<label for="closing_month">決算月</label>
										<input placeholder="3" type="text" maxlength="2" class="numeric validate {{$errors->has('closing_month')?' is-invalid':''}}" name="closing_month" value="{{old('closing_month', $default->approvalCompany->closing_month)}}">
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
								<div class="item t5" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item1">営業品目</label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item1')?' is-invalid':''}}" name="business_item1" value="{{old('business_item1', $default->approvalCompany->business_item1)}}">
										@if ($errors->has('business_item1'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item1')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item2"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item2')?' is-invalid':''}}" name="business_item2" value="{{old('business_item2', $default->approvalCompany->business_item2)}}">
										@if ($errors->has('business_item2'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item2')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item3"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item3')?' is-invalid':''}}" name="business_item3" value="{{old('business_item3', $default->approvalCompany->business_item3)}}">
										@if ($errors->has('business_item3'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item3')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5" style="margin-bottom:5px"> 
									<div class="input-field">
										<label for="business_item4"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item4')?' is-invalid':''}}" name="business_item4" value="{{old('business_item4', $default->approvalCompany->business_item4)}}">
										@if ($errors->has('business_item4'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('business_item4')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5" style=""> 
									<div class="input-field">
										<label for="business_item5"></label>
										<input placeholder="" type="text" class="validate long {{$errors->has('business_item5')?' is-invalid':''}}" name="business_item5" value="{{old('business_item5', $default->approvalCompany->business_item5)}}">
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
							
							<!--clientWrap start-->
							<div class="clientWrap" style="display:{{$clientDisplay}}">

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<div class="title">受注先情報</div>

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field noGrow">
										<label>担当者</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<label for="">部署</label>
											<input placeholder="マーケティング部" type="text" class="{{$errors->has('client_dept')?' is-invalid':''}}" name="client_dept" value="{{old('client_dept', $default->approvalCompany->client_dept)}}">
											@if ($errors->has('client_dept'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client_dept') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label for="">役職</label>
											<input placeholder="部長" type="text" class="{{$errors->has('client_position')?' is-invalid':''}}" name="client_position" value="{{old('client_position', $default->approvalCompany->client_position)}}">
											@if ($errors->has('client_position'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client_position') }}</strong>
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
											<input placeholder="△川△男" type="text" class="{{$errors->has('client_pic')?' is-invalid':''}}" name="client_pic" value="{{old('client_pic', $default->approvalCompany->client_pic)}}">
											@if ($errors->has('client_pic'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client_pic') }}</strong>
											</span>
											@endif
										</div>
										<!--item start-->
										<div class="input-field">
											<label>連絡先(メール/携帯等)</label>
											<input placeholder="sankaku@e-niigata.xxx / 090-1234-9999" type="text" class="long alpha validate {{$errors->has('client_email')?' is-invalid':''}}" name="client_email" value="{{old('client_email', $default->approvalCompany->client_email)}}" style="min-width:360px">
											@if ($errors->has('client_email'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('client_email')}}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<label for="tranfer_to">振込先</label>
										<div class="checkbox">
											@foreach(config('common.transfer_to') as $index => $value)
											@if($value['display_type'] == '1')
												<label>
												<input type="checkbox" class="transferTo filled-in{{$errors->has('transfer_to')?' is-invalid':''}}" name="transfer_to[]" value="{{$index}}" @if(in_array($index, old('transfer_to', explode(',', $default->approvalCompany->transfer_to)))) checked="checked" @endif>
													<span>{{$value['name']}}</span>
												</label>
											@endif
											@endforeach
											@if ($errors->has('transfer_to'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('transfer_to') }}</strong>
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
											<input type="text" maxlength="2" class="numeric short{{$errors->has('client_cut_off_day')?' is-invalid':''}}" name="client_cut_off_day" value="{{old('client_cut_off_day', $default->approvalCompany->client_cut_off_day)}}">
											<label for="">日締め/</label>
											@if ($errors->has('client_cut_off_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client_cut_off_day') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('client_payment_term')?' is-invalid':''}}" name="client_payment_term" value="{{old('client_payment_term', $default->approvalCompany->client_payment_term)}}">
											<label for="">ヵ月後</label>
											@if ($errors->has('client_payment_term'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client_payment_term') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('client_payment_day')?' is-invalid':''}}" name="client_payment_day" value="{{old('client_payment_day', $default->approvalCompany->client_payment_day)}}">
											<label for="">日支払</label>
											@if ($errors->has('client_payment_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('client_payment_day') }}</strong>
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
									<select class="browser-default{{$errors->has('client_payment_type')?' is-invalid':''}}" name="client_payment_type">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.payment_type') as $index => $name)
											<option value="{{$index}}" @if(old('client_payment_type',$default->approvalCompany->client_payment_type)==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
									@if ($errors->has('client_payment_type'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('client_payment_type') }}</strong>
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
												<input type="checkbox" class="deliveryMethod filled-in{{$errors->has('client_delivery_method')?' is-invalid':''}}" name="client_delivery_method[]" value="{{$index}}" @if(in_array($index, old('client_delivery_method', explode(',', $default->approvalCompany->client_delivery_method)))) checked="checked" @endif>
												<span>{{$value}}</span>
											</label>
										@endforeach
										@if ($errors->has('client_delivery_method'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('client_delivery_method') }}</strong>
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
							<div class="supplierWrap" style="display:{{$supplierDisplay}}">

							<!--itemWrap start-->
							<div class="itemWrap border paddingHalf">

								<div class="title">発注先情報</div>

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field noGrow">
										<label>担当者</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<label for="">部署</label>
											<input placeholder="システム開発部" type="text" class="{{$errors->has('supplier_dept')?' is-invalid':''}}" name="supplier_dept" value="{{old('supplier_dept', $default->approvalCompany->supplier_dept)}}">
											@if ($errors->has('supplier_dept'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier_dept') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label for="">役職</label>
											<input placeholder="部長" type="text" class="{{$errors->has('supplier_position')?' is-invalid':''}}" name="supplier_position" value="{{old('supplier_position', $default->approvalCompany->supplier_position)}}">
											@if ($errors->has('supplier_position'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier_position') }}</strong>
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
											<input placeholder="□山□子" type="text" class="{{$errors->has('supplier_pic')?' is-invalid':''}}" name="supplier_pic" value="{{old('supplier_pic', $default->approvalCompany->supplier_pic)}}">
											@if ($errors->has('supplier_pic'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier_pic') }}</strong>
											</span>
											@endif
										</div>
										<!--item start-->
										<div class="input-field">
											<label>連絡先(メール/携帯等)</label>
											<input placeholder="sikaku@e-niigata.xxx / 090-1234-9999" type="text" class="long alpha validate {{$errors->has('supplier_email')?' is-invalid':''}}" name="supplier_email" value="{{old('supplier_email', $default->approvalCompany->supplier_email)}}" style="min-width:360px">
											@if ($errors->has('supplier_email'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('supplier_email')}}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<label>振込先</label>
									<div class="itemFlexInner">
										<div class="input-field">
											<label for="bank">銀行名</label>
											<input placeholder="〇△銀行" type="text" class="{{$errors->has('bank')?' is-invalid':''}}" style="min-width:100px" name="bank" value="{{old('bank', $default->approvalCompany->bank)}}">
											@if ($errors->has('bank'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('bank') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label for="">支店名</label>
											<input placeholder="〇△支店" type="text" class="{{$errors->has('branch')?' is-invalid':''}}" style="min-width:100px" name="branch" value="{{old('branch', $default->approvalCompany->branch)}}">
											@if ($errors->has('branch'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('branch') }}</strong>
											</span>
											@endif
										</div>
										<div class="radioBox">
											@foreach(config('common.account_type') as $index => $name)
												<label>
													<input class="with-gap{{$errors->has('account_type')?' is-invalid':''}}" name="account_type" type="radio" value="{{$index}}" {{old('account_type', $default->approvalCompany->account_type)==$index ? 'checked="checked"' : ''}}>
													<span>{{$name}}</span>
												</label>
											@endforeach
											@if ($errors->has('account_type'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('account_type') }}</strong>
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
										<input type="text" maxlength="7" class="{{$errors->has('account_number')?' is-invalid':''}}" name="account_number" value="{{old('account_number', $default->approvalCompany->account_number)}}">
										@if ($errors->has('account_number'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('account_number') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label for="orderPerson">口座名義</label>
										<input type="text" class="long{{$errors->has('account_holder')?' is-invalid':''}}" name="account_holder" value="{{old('account_holder', $default->approvalCompany->account_holder)}}">
										@if ($errors->has('account_holder'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('account_holder') }}</strong>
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
											<input type="text" maxlength="2" class="numeric short{{$errors->has('supplier_cut_off_day')?' is-invalid':''}}" name="supplier_cut_off_day" value="{{old('supplier_cut_off_day', $default->approvalCompany->supplier_cut_off_day)}}">
											<label for="">日締め/</label>
											@if ($errors->has('supplier_cut_off_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier_cut_off_day') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('supplier_payment_term')?' is-invalid':''}}" name="supplier_payment_term" value="{{old('supplier_payment_term', $default->approvalCompany->supplier_payment_term)}}">
											<label for="">ヵ月後</label>
											@if ($errors->has('supplier_payment_term'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier_payment_term') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('supplier_payment_day')?' is-invalid':''}}" name="supplier_payment_day" value="{{old('supplier_payment_day', $default->approvalCompany->supplier_payment_day)}}">
											<label for="">日支払</label>
											@if ($errors->has('supplier_payment_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('supplier_payment_day') }}</strong>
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
												<input type="checkbox" class="transferTo filled-in{{$errors->has('supplier_delivery_method')?' is-invalid':''}}" name="supplier_delivery_method[]" value="{{$index}}" @if(in_array($index, old('supplier_delivery_method', explode(',', $default->approvalCompany->supplier_delivery_method)))) checked="checked" @endif>
												<span>{{$value}}</span>
											</label>
										@endforeach
										@if ($errors->has('supplier_delivery_method'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('supplier_delivery_method') }}</strong>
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
											<option value="{{$index}}" @if(old('my_number_received',$default->approvalCompany->my_number_received)==$index) selected @endif>{{$name}}</option>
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
								<div class="item itemFlex">
									<div class="input-field">
										<label>目的・効果・リスク</label>
										<textarea name="purpose" class="auto-resize {{$errors->has('purpose')?' is-invalid':''}}" id="" cols="30" rows="10" style="min-height:6.5em;width:80%">{{old('purpose', $default->approvalCompany->purpose)}}</textarea>
										@if ($errors->has('purpose'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('purpose') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label>初回受注予定</label>
										@php
										$expectedFirstOrder = "・取引金額：\n・開始日：\n・作業期間：\n・その他：";
										@endphp
										<textarea name="expected_first_order" class="auto-resize {{$errors->has('expected_first_order')?' is-invalid':''}}" id="" cols="30" rows="10" style="min-height:5em;width:80%">{{old('expected_first_order', $expectedFirstOrder)}}</textarea>
										@if ($errors->has('expected_first_order'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('expected_first_order') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label>特記事項</label>
										<textarea name="special_notes" class="auto-resize {{$errors->has('special_notes')?' is-invalid':''}}" id="" cols="30" rows="10" style="min-height:3em;width:80%">{{old('special_notes', $default->approvalCompany->special_notes)}}</textarea>
										@if ($errors->has('special_notes'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('special_notes') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->
							</div>
							<!--itemWrap end-->

							<!--itemWrap start-->
							<div class="itemWrap borderNone paddingHalf">

							<!--item start-->
								<div class="item itemFlex border">
									<label>与信ランク</label>
									<select class="browser-default{{$errors->has('credit_rank')?' is-invalid':''}}" name="credit_rank" style="height:32px;font-size:16px;margin-right:10px">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.credit_rank') as $index => $name)
											<option value="{{$index}}" @if(old('credit_rank',$default->approvalCompany->credit_rank)==$index) selected @endif>{{$name}}</option>
											@endforeach
									</select>
									@if ($errors->has('credit_rank'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('credit_rank') }}</strong>
										</span>
									@endif

									<select class="arrow browser-default{{$errors->has('credit_sign')?' is-invalid':''}}" name="credit_sign" style="height:32px;font-size:16px;margin-right:10px">
										<option value="" selected>選択してください。</option>
									<option value="" selected></option>
										@foreach(config('common.credit_sign') as $index => $name)
											<option value="{{$index}}" @if(old('credit_sign',$default->approvalCompany->credit_sign)==$index) selected @endif>{{$name}}</option>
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
									<span class="attention">※与信ランクは、経営企画部で入力しますので、申請時は入力不要です</span>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex borderNone paddingHalf">
									<div class="input-field">
										<label>添付資料</label>
										<textarea class="auto-resize {{$errors->has('attachment')?'is-invalid':''}}" style="min-height:3.5em;width:750px" name="attachment">{{old('attachment', $default->attachment)}}</textarea>
									</div>
									@if ($errors->has('attachment'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('attachment') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!-- include upload source start-->
								@include('proj.approvals.upload')
								<!-- include upload source end-->

							</div>
							<!--itemWrap end-->

						<!--btnArea start-->
						<div class="btnArea">
							<button type="button" data-flow-status="{{config('const.approval.status.register')}}" class="submit waves-effect waves-light approval-button">登録</button>
							<button type="button" class="waves-effect waves-light" onclick="location.href='{{url('proj/approvals/createcompany')}}'">クリア</button>
							<input type="hidden" name="flow_status" id="flow_status" value="1">
<!--							
							<input type="hidden" name="tax_type" value="0">
-->
							<input type="hidden" name="registryType" value="{{$registryType}}">
							<input type="hidden" name="application_type" value="5">
							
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

	<input type="hidden" id="searchRow" value="">
	<!--scripts start-->
	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="{{asset('js/jquery.autoKana.js')}}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
	<script src="{{asset('js/select2.min.js')}}"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
	<script>
		var isInit = true;
		var msg_MyNumberAlert = '※　注意事項　※\n\n発注先が個人事業主の場合、\n取引開始時にマイナンバーの提出が必要となる場合があります。\n\n詳しくは経営企画部にお問い合わせください。';

		$(function(){
    		$.fn.autoKana('input[name="company_name"] ', 'input[name="company_kana"]', {katakana:true});
			$('.numeric').each(function() {
    			var num = addComma($(this).val());
				$(this).val(num);
			});
			$('.select_search').select2({
				language: 'ja',
			});

			setSoloProprietorship();
			
			if (isInit) isInit=false;

			if($('#same_as').hasClass('close')) {
				$('.headOfficeWrap').slideToggle(500);
				$('#same_as').removeClass('close');
			}
		});

		$('#voter_id').on('change', function() {
			var users = @json($users);
			for(i=1;i<=Object.keys(users).length;i++) {
				if (users[i].id==$(this).val()) {
					var deptId = users[i].dept_id;
					break;
				}
			}
			$('#dept_id').val(deptId);
		})
		$('#voter_id').trigger('change');

		$('.checkFlag').on('click', function() {
			if ($(this).prop("checked") == true) {
				$(this).val('1');

				if ($(this).attr('name')=='client_flag') {
					$('.clientWrap').css("display", "block");
					setDefaultTransferTo();
				}
				if ($(this).attr('name')=='supplier_flag') {
					$('.supplierWrap').css("display", "block");
				}

			} else {
				$(this).val('0');
				if ($(this).attr('name')=='client_flag') {
					$('.clientWrap').css("display", "none");
				}
				if ($(this).attr('name')=='supplier_flag') {
					$('.supplierWrap').css("display", "none");
				}
			}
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
		$('#solo_proprietorship').on('click', function() {
			setSoloProprietorship();
		});

		function setSoloProprietorship() {
			var invoice = getQualifiedInvoice();

			if ($('#solo_proprietorship').prop("checked") == true) {
				$('#solo_proprietorship').val('1');
				if ($('#supplier_flag').prop("checked") == true) {
					if (isInit==true) {
						isInit = false;
					} else {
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
	
		$('#supplier_flag').on('click', function() {
			if ($(this).prop("checked") == true) {
				if ($('#solo_proprietorship').prop("checked") == true) {
					alert (msg_MyNumberAlert);
				}
			}
		});

		$('#same_as').on('click', function() {
			if ($("#same_as").prop("checked") == true) {
				$(this).val('1');
				$('#head_office_zip_code').val($('#trading_office_zip_code').val());
				$('#head_office_prefecture').val($('#trading_office_prefecture').val());
				$('#head_office_city').val($('#trading_office_city').val());
				$('#head_office_address').val($('#trading_office_address').val());
				$('#head_office_tel').val($('#trading_office_tel').val());
				$('#head_office_fax').val($('#trading_office_fax').val());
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

		$('.approval-button').on('click', function() {
			var new_status = $(this).data('flow-status');
			$('#flow_status').val(new_status);

			$('.numeric').each(function() {
    			var num = delComma($(this).val());
				$(this).val(num);
			});
			
			if ($('#solo_proprietorship').val() == 1) {
				$('#corporate_number').val('');
			} else {
				$('#my_number_received').val('');
			}

			$('#form').submit();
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

		</script>
	<!--scripts end-->

</body>

</html>
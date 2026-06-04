<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>プロジェクト追加 | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
	<style type="text/css">
		<!--
		.subjectAnnotation {
			font-size:13px;
			margin-left:5px;
			color:#F5667E;
			display:none
		}
		.help {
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
			<div class="oneColumn oneColumnBgColor">

				<!--breadClumnbs start-->
				<div class="breadClumnbs">
					<nav>
						<div class="nav-wrapper">
							<div>
								<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
								<span class="breadcrumb">プロジェクト追加</span>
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
							<li><span>プロジェクト追加</span></li>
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
							<li>
								<div class="inner">入力エラーがあります。</div>
							</li>
							@if ($errors->has('All'))
							<li>
								<div class="inner">{{$errors->first('All')}}</div>
							</li>
							@endif
						</ul>
					</div>
					@endif

					<form id="form" method="post" action="{{url('/proj/projects')}}">
						@csrf

						<!--itemWrap start-->
						<div class="itemWrap border">

							<div class="title mb">基本情報</div>
							<!--item start-->
							<div class="item t5">
								<label>売上会社<span class="attention">※</span></label>
								<select class="browser-default{{$errors->has('group_company')?' is-invalid':''}}" name="group_company" id="group_company">
									<option value="" disabled selected>選択してください。</option>
									@foreach($groupCompanies as $groupCompany)
									<option value="{{$groupCompany->id}}" data-company_id="{{$groupCompany->company_id}}" @if(old('group_company', $default->project->group_company_id)==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
									@endforeach
								</select>
								@if ($errors->has('group_company'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('group_company') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>セグメント<span class="attention">※</span></label>
								<select id="segment" class="browser-default{{$errors->has('segment')?' is-invalid':''}}" name="segment">
									<option value="" disabled selected>選択してください。</option>
									@foreach($segments as $segment)
									<option value="{{$segment->id}}" @if(old('segment', $default->project->segment_id)==$segment->id) selected @endif>{{$segment->segment_name}}</option>
									@endforeach
								</select>
								@if ($errors->has('segment'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('segment') }}</strong>
								</span>
								@endif
								<div class="help">
									<a href="{{ route('segment') }}" target="_blank" rel="noopener noreferrer"><span class="helpIcon">？</span></a>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>売上区分<span class="attention">※</span></label>
								<select id="sales_domain" class="browser-default{{$errors->has('sales_domain')?' is-invalid':''}}" name="sales_domain">
									<option value="" disabled selected>選択してください。</option>
									@foreach($salesDomains as $domain)
									<option value="{{$domain['domain_id']}}" @if(old('sales_domain', $default->project->sales_domain_id)==$domain['domain_id']) selected @endif>{{$domain['domain_name']}}</option>
									@endforeach
								</select>
								@if ($errors->has('sales_domain'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('sales_domain') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label class="long">売上サブ区分<span class="attention">※</span></label>
								<select id="sales_division" class="browser-default{{$errors->has('sales_division')?' is-invalid':''}}" name="sales_division">
									<option value="" disabled selected>選択してください。</option>
								</select>
								@if ($errors->has('sales_division'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('sales_division') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>請区分<span class="attention"></span></label>
								<select id="contract_type" class="browser-default{{$errors->has('contract_type')?' is-invalid':''}}" name="contract_type">
									<option value="" selected>選択してください。</option>
									@foreach(config('common.contract_type') as $index => $name)
									<option value="{{$index}}" @if(old('contract_type', $default->project->contract_type)==$index) selected @endif>{{$name}}</option>
									@endforeach
								</select>
								<input type="hidden" name="mode" value="1">
								@if ($errors->has('contract_type'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('contract_type') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap">

							<div class="title" style="margin-bottom:20px">受注先情報</div>

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label for="orderPerson">受注先</label>
									<div class="orderPersonWrap">
										<input placeholder="取引先コード" type="text" class="short{{$errors->has('company_id')?' is-invalid':''}}" name="company_id" id="company-id" readonly value="{{old('company_id', $default->project->company_id)}}">
										<a id="company-link" href=""><span id="company-name">{{old('company_name', $default->project->company->name)}}</span></a>
									</div>
									<a href="" data-target="modal2" class="waves-effect waves-light modal-trigger searchCode">検索</a>
									<input type="hidden" id="company-name2" name="company_name" value="{{old('company_name', $default->project->company->name)}}" }}>
									@if ($errors->has('company_id'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('company_id') }}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label for="client_pic">受注先担当者</label>
									<input placeholder="〇山〇子" id="client_pic" type="text" class="validate{{$errors->has('client_pic')?' is-invalid':''}}" name="client_pic" value="{{old('client_pic', $default->client_pic)}}">
								</div>
								@if ($errors->has('client_pic'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('client_pic') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">振込先／支払種別</div>
								<div class="checkbox">
									@foreach(config('common.transfer_to') as $index => $value)
									@if(in_array($value['display_type'],[0,1]))
									<label>
										<input type="checkbox" class="filled-in transfer_to{{$errors->has('transfer_to')?' is-invalid':''}}" name="transfer_to[]" value="{{$index}}" @if(in_array($index, old('transfer_to', explode(',', $default->transfer_to)))) checked="checked" @endif>
										<span>{{$value['name']}}</span>
									</label>
									@endif
									@endforeach
								</div>
								@if ($errors->has('transfer_to'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('transfer_to') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
								<div class="item itemFlex">
									<div class="title">書類授受方法</div>
									<div class="checkbox">
										@foreach(config('common.delivery_method') as $index => $value)
										<label>
											<input type="checkbox" class="filled-in delivery_method{{$errors->has('delivery_method')?' is-invalid':''}}" name="delivery_method[]" value="{{$index}}" @if(in_array($index, old('delivery_method', explode(',', $default->delivery_method)))) checked="checked" @endif>
											<span>{{$value}}</span>
										</label>
								        @endforeach
									</div>
									@if ($errors->has('delivery_method'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('delivery_method') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap">

							<div class="title" style="margin-bottom:20px">プロジェクト情報</div>

							<!--item start-->
							<div class="item itemFlex itemFlexStart">

								<div class="title">請求種別</div>
								<!--toggleForm start-->
								<div class="toggleFormWrap">
									<!--jsShowDetailがあると定期請求が初期読み込み時に開く-->
									<div class="checkbox toggleTriger jsToggleTriger @if(old('bill_type',$default->project->bill_type)==2)jsShowDetail @endif">
										<label>
											<input class="with-gap{{$errors->has('bill_type')?' is-invalid':''}}" name="bill_type" type="radio" value="1" @if(old('bill_type', $default->project->bill_type )=='1' ) checked @endif />
											<span>通常請求</span>
										</label>
										<label>
											<input class="with-gap{{$errors->has('bill_type')?' is-invalid':''}}" id="hasChildRadio" name="bill_type" type="radio" value="2" @if(old('bill_type', $default->project->bill_type )=='2' ) checked @endif />
											<span>定期請求</span>
										</label>
										<label>
											<input class="with-gap{{$errors->has('bill_type')?' is-invalid':''}}" name="bill_type" type="radio" value="0" @if(old('bill_type', $default->project->bill_type )=='0' ) checked @endif />
											<span>請求なし</span>
										</label>
										@if ($errors->has('bill_type'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('bill_type')}}</strong>
										</span>
										@endif
									</div>

									<!--toggleFrom start-->
									<div class="toggleForm">

										<!--item start-->
										<div class="item itemFlex">
											<label>請求間隔</label>
											<select class="browser-default{{$errors->has('bill_interval')?' is-invalid':''}}" name="bill_interval">
												<option value="" disabled selected>選択してください。</option>
												@foreach(config('common.bill_interval') as $index => $value)
												<option value="{{$index}}" @if(old('bill_interval')==$index)selected @endif>{{$value}}</option>
												@endforeach
											</select>
											@if ($errors->has('bill_interval'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('bill_interval')}}</strong>
											</span>
											@endif
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item itemFlex">
											<div class="title">契約期間</div>
											<div class="pickerBox">
												<div class="pickerBoxWrap">
													<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('contract_period1')?' is-invalid':''}}" name="contract_period1" value="{{old('contract_period1')}}">
													<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												</div>
												<span>～</span>
												<div class="pickerBoxWrap">
													<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('contract_period2')?' is-invalid':''}}" name="contract_period2" value="{{old('contract_period2')}}">
													<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												</div>
												@if ($errors->has('contract_period2'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('contract_period2') }}</strong>
												</span>
												@elseif ($errors->has('contract_period1'))
												<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('contract_period1') }}</strong>
												</span>
												@endif
											</div>
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item itemFlex">
											<div class="title">請求書詳細に自動表記の年月表記</div>
											<div class="radioBox toggleTrigger">
												<label>
													<input class="with-gap{{$errors->has('bill_display_month')?' is-invalid':''}}" name="bill_display_month" type="radio" value="1" @if(old('bill_display_month', 1)==1) checked @endif />
													<span>請求月</span>
												</label>
												<label>
													<input class="with-gap{{$errors->has('bill_display_month')?' is-invalid':''}}" name="bill_display_month" type="radio" value="2" @if(old('bill_display_month', 1)==2) checked @endif />
													<span>請求月の翌月（前払い）</span>
												</label>
												<label>
													<input class="with-gap{{$errors->has('bill_display_month')?' is-invalid':''}}" name="bill_display_month" type="radio" value="3" @if(old('bill_display_month', 1)==3) checked @endif />
													<span>請求月の前月（後払い）</span>
												</label>
											</div>
											@if ($errors->has('bill_display_month'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('bill_display_month') }}</strong>
											</span>
											@endif
										</div>
										<!--item end-->

									</div>
									<!--toggleForm end-->

								</div>
								<!--toggleFormWrap end-->

							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<label>責任者</label>
								<select id="representative_id" class="browser-default select_search {{$errors->has('representative_id')?' is-invalid':''}}" name="representative_id">
									<option value="" disabled selected>選択してください。</option>
									<!-- 海津社長例外処理 start -->
									@if(auth()->user()->id==7)
										@php
										  $yuji=isset($default->representative_id) ? $default->representative_id : auth()->user()->id;
										@endphp
										@foreach($users as $user)
										<option value="{{$user['id']}}" @if(old('representative_id', $yuji)==$user['id']) selected @endif>{{$user['name']}}</option>
										@endforeach
									<!-- 海津社長例外処理 end -->
									@else
										@foreach($users as $user)
										<option value="{{$user['id']}}" @if(old('representative_id', auth()->user()->id)==$user['id']) selected @endif>{{$user['name']}}</option>
										@endforeach
									@endif
								</select>
								@if ($errors->has('representative_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('representative_id') }}</strong>
								</span>
								@endif

								<label style="margin-left:30px">部門</label>
								<select id="dept_id" class="browser-default{{$errors->has('dept_id')?' is-invalid':''}}" name="dept_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($depts as $dept)
									<option value="{{$dept->id}}" data-dept_name="{{$dept->name}}" @if(old('dept_id', $default->dept_id)==$dept->id) selected @endif>{{$dept->name}}</option>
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
							<div class="item itemFlex">
								<label>請求担当者</label>
								<select id="billing_pic" class="browser-default select_search {{$errors->has('billing_pic')?' is-invalid':''}}" name="billing_pic">
									<option value="" disabled selected>選択してください。</option>
									@foreach($users as $user)
									<option value="{{$user['id']}}" @if(old('billing_pic', auth()->user()->id)==$user['id']) selected @endif>{{$user['name']}}</option>
									@endforeach
								</select>
								@if ($errors->has('billing_pic'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('billing_pic') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>件名</label>
									<input placeholder="〇〇〇〇アプリ開発" type="text" class="long{{$errors->has('subject')?' is-invalid':''}}" id="subject" name="subject" value="{{old('subject', $default->subject)}}">
									@if ($errors->has('subject'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('subject')}}</strong>
									</span>
									@endif
									<span class="subjectAnnotation">※売上非直結プロジェクトの場合、件名の先頭に【セグメント】が付与されます</span>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>作業内容</label>
									<input placeholder="" type="text" class="long{{$errors->has('work_description')?' is-invalid':''}}" name="work_description" value="{{old('work_description', $default->work_description)}}">
								</div>
								@if ($errors->has('work_description'))
								<span class="invalid-feedback" role="alert">
									<strong>{{$errors->first('work_description')}}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<label>進捗</label>
								<select class="browser-default{{$errors->has('progress')?' is-invalid':''}}" name="progress">
									<option value="" disabled selected>選択してください。</option>
									@foreach(config('common.progress') as $index => $name)
									<option value="{{$index}}" @if(old('progress', $default->progress)==$index) selected @endif>{{$name}}</option>
									@endforeach
								</select>
								@if ($errors->has('progress'))
								<span class="invalid-feedback" role="alert">
									<strong>{{$errors->first('progress')}}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">開始日</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('started_date')?' is-invalid':''}}" name="started_date" value="{{old('started_date', date('Y-m-d'))}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('started_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('started_date')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">受注確定日</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('order_date')?' is-invalid':''}}" name="order_date" value="{{old('order_date', $default->order_date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('order_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('order_date')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="title">検収予定日</div>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('acceptance_date')?' is-invalid':''}}" name="acceptance_date" value="{{old('acceptance_date', $default->acceptance_date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('acceptance_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('acceptance_date')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex">
								<div class="input-field">
									<label>予算</label>
									<input placeholder="" type="text" class="numeric validate{{$errors->has('budget')?' is-invalid':''}}" name="budget" value="{{old('budget', $default->budget)}}">
									<span class="unit">円</span>
									@if ($errors->has('budget'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('budget')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->


						</div>
						<!--itemWrap end-->

						<!--item start-->
						<div class="item itemFlex">
							<div class="title">請求日</div>
							<div class="pickerBox">
								<div class="pickerBoxWrap">
									<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('billing_date')?' is-invalid':''}}" name="billing_date" value="{{old('billing_date', $default->billing_date)}}">
									<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
								</div>
								@if ($errors->has('billing_date'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('billing_date') }}</strong>
								</span>
								@endif
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex">
							<div class="input-field">
								<label>備考</label>
								<textarea class="auto-resize {{$errors->has('note')?'is-invalid':''}}" name="note" id="" cols="30" rows="10">{{old('note', $default->note)}}</textarea>
							</div>
							@if ($errors->has('note'))
							<span class="invalid-feedback" role="alert">
								<strong>{{ $errors->first('note') }}</strong>
							</span>
							@endif
						</div>
						<!--item end-->

						<!--btnArea start-->
						<div class="btnArea">
							<button type="button" class="submit waves-effect waves-light" id="project-register">登録</button>
							<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
						</div>
						<!--btnArea end-->
						<!-- 見積複製時使用 -->
						<input type="hidden" name="originalId" value="{{ $originalId ?? '' }}">
					</form>

				</div>
				<!--prdMod end-->

			</div>
			<!--oneColumn end-->

		</div>
		<!--mainContents end-->

	</div>
	<!--wrap end-->

	<!--modal(受注先検索) start-->
	<div id="modal2" class="modal">
		<div class="modal-content">
			<div class="title">受注先検索</div>
			<form action="">

				<!--itemWrap start-->
				<div class="itemWrap">

					<!--item start-->
					<div class="item t5">
						<div class="input-field">
							<label>取引先コード</label>
							<input type="text" class="" name="code" id="search_company_id">
						</div>
					</div>
					<!--item end-->

					<!--item start-->
					<div class="item t5">
						<div class="input-field">
							<label>取引先名</label>
							<input type="text" class="long" name="code" id="search_company_name">
						</div>
					</div>
					<!--item end-->

				</div>
				<!--itemWrap end-->

				<!--btnArea start-->
				<div class="btnArea">
					<a href="javascript:void(0);" class="waves-effect waves-light link" id="search_clients">検索</a>
					<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearClientSearch();">クリア</a>
					<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
				</div>
				<!--btnArea end-->
			</form>

			<div id="modal-result"></div>

		</div>
	</div>
	<!--modal(受注先検索) end-->

	<!--scripts start-->
	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="{{asset('js/select2.min.js')}}"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
	<script>
		$(function() {
			$('.numeric').each(function() {
    			var num = addComma($(this).val());
				$(this).val(num);
			});
			$('#sales_division').find('option').each(function() {
				if ($(this).val() == "{{old('sales_division', $default->project->sales_division_id)}}") {
					$(this).attr("selected", "selected");
				}
			});
			setCompanyLink();


			if (!$('#group_company').val()==''&&!$('#company-id').val()=='') {
				setDeptList();
			}


			if(!$('#dept_id').val()) $('#representative_id').trigger('change');
			$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
			});
		});

		$('#sales_domain').on('change', function() {
			let domains = @json($salesDomains);
			let domain = domains[$(this).val()];
			divisionSelect = $('#sales_division');
			divisionSelect.children().remove();
			option = $('<option>')
				.val('')
				.prop('selected', true)
				.prop('disabled', true)
				.text("{{config('common.select_caption')['']}}");
			divisionSelect.append(option);
			if (domain) {
				domain['divisions'].forEach(function(division) {
					option = $('<option>')
						.val(division['division_id'])
						.text(division['division_name']);
					divisionSelect.append(option);
				})
			}
		});

		$('#group_company').on('change', function() {
			if (!$('#company-id').val()=='') {
				setDeptList();
				$('#representative_id').trigger('change');
			}
			setSubject();
		});


		$('#sales_domain').trigger('change');

		$('#sales_division').find('option').each(function() {
			if ($(this).attr("value") == "{{$default->project->sales_division_id}}")
				$(this).attr("selected", "selected");
		});

		$('#search_clients').on('click', function() {
			let url = "{{url('/api/proj/clients')}}";
			searchClients(url);
		});
		// 2021-04 add 責任者が変更された時、部門に責任者の部門を設定する
		$('#representative_id').on('change', function() {
			let users = @json($users);
			for(i=1;i<=Object.keys(users).length;i++) {
				if (users[i].id==$(this).val()) {
						var deptId = users[i].dept_id;
						break;
				}
			}
			$('#dept_id').val(deptId);

			// 海津社長例外処理（強制的にシステム開発部を設定）
			let loginUserId = @json(auth()->user()->id);
			if (loginUserId==7) {
				if($('#representative_id').val()==loginUserId) {
					$('#dept_id').val(2);
				}
			}

			$('#dept_id').trigger('change');
		})

		$('#company-id').on('change', function() {
			setSubject();
		});
		$('#segment').on('change', function() {
			setSubject();
		});
		$('input[name="bill_type"]').change(function() {
			setSubject();
		});

		/* $('#dept_id').on('change', function() {
			$companyId = $('#company-id').val();
			$salesCompanyId = $("#group_company option:selected").data("company_id");

			if ($companyId==$salesCompanyId) {
				$deptName = $("#dept_id option:selected").text(); 
				if ($deptName!='') {
					$('input[name="subject"]').val('【' + $deptName + '】');
				}
				$('input:radio[name="bill_type"]').val(["0"]);
				$('.subjectAnnotation').css('display','block');
			} else {
				$('.subjectAnnotation').css('display','none');
			}
		}); */
		function setSubject() {
			$prevSubject = $('#subject').val();
			if($prevSubject.length>0) {
				$matchResult = $prevSubject.match(/^【[^】]+】/);
				$prevSegment = $matchResult ? $matchResult[0] : '';
			} else {
				$prevSegment = '';
			}
			$companyId = $('#company-id').val();
			$salesCompanyId = $("#group_company option:selected").data("company_id");
			$groupCompanyId = $('#group_company').val();
			$segmentId = $('#segment').val();
			$billType = $('input[name="bill_type"]:checked').val();

			if (($segmentId !== null && $companyId==$salesCompanyId)||($segmentId !== null && $billType==0)) {
				$segmentName = $("#segment option:selected").text(); 
				/* $newSegment = '【' + $groupCompanyId + '/' + $segmentName + '】'; */
				$newSegment = '【' + $segmentName + '】';
				$newSubject = $prevSubject.replace($prevSegment,$newSegment);

				$('input[name="subject"]').val($newSubject);
				$('input:radio[name="bill_type"]').val(["0"]);
				$('.subjectAnnotation').css('display','block');
			} else {
				if ($prevSegment.length>0) {
					$newSubject = $prevSubject.replace($prevSegment,'');
				} else {
					$newSubject = $prevSubject;
				}

				$('input[name="subject"]').val($newSubject);
				$('.subjectAnnotation').css('display','none');
			}

		}
		function setDeptList() {
			$companyId = $('#company-id').val();
			$salesCompanyId = $("#group_company option:selected").data("company_id");

			if ($companyId==$salesCompanyId) {
				var depts = @json($groupDepts);
			} else {
				var depts = @json($depts);
			}

			deptSelect = $('#dept_id');
			deptSelect.children().remove();
			oldDeptId = @json(old('dept_id'));

			option = $('<option>')
					.val('')
					.prop('selected',true)
					.text('選択してください。');
			deptSelect.append(option);

			for(deptId in depts) {
				if (depts[deptId].id==oldDeptId) {
					option = $('<option>')
					.val(depts[deptId].id)
					.prop('selected',true)
					.text(depts[deptId].name);
				} else {
					option = $('<option>')
					.val(depts[deptId].id)
					.text(depts[deptId].name);
				}
				deptSelect.append(option);
			}
		}
		
		function setCompanyLink() {
			let companyId = $('#company-id').val();
			if (companyId != "") $('#company-link').attr("href", "{{url('/proj/companies')}}" + '/' + companyId + '/edit');
		}

		function searchClients(url) {
			$('#modal-result').html();
			$.ajax(url, {
					type: 'get',
					dataType: 'html',
					data: {
						company_id: $('#search_company_id').val(),
						company_name: $('#search_company_name').val(),
					}
				})
				.done(function(data) {
					$('#modal-result').html(data);
					$('.page-link').on('click', function() {
						let apiUrl = $(this).attr('href');
						searchClients(apiUrl);
						return false;
					});
					$('.btn-select').on('click', function() {
						$companyId = $(this).parents('tr').find('.company_id').text();
						$('#company-id').val($(this).parents('tr').find('.company_id').text());
						$('#company-name2').val($(this).parents('tr').find('.company_name').text());
						$('#company-name').text($(this).parents('tr').find('.company_name').text());
						$('#company-link').attr("href", "{{url('/proj/companies')}}" + '/' + $(this).parents('tr').find('.company_id').text() + '/edit');
						$('#client_pic').val($(this).parents('tr').find('.client_pic').text());

						let transferTo = String($(this).parents('tr').find('.company_id').data('transfer_to'));
						let paymentType = String($(this).parents('tr').find('.company_id').data('payment_type'));
						transferTo = transferTo + ',0' + paymentType; /* 2021-05 支払種別を追加*/
						let transferToArr = transferTo.indexOf(',') != -1 ? transferTo.split(',') : [transferTo];
						$('.transfer_to').each(function() {
							$(this).prop('checked', ($.inArray($(this).val(), transferToArr) != -1));
						});
						let deliveryMethod = String($(this).parents('tr').find('.company_id').data('delivery_method'));
						let deliveryMethodArr = deliveryMethod.indexOf(',') != -1 ? deliveryMethod.split(',') : [deliveryMethod];
						$('.delivery_method').each(function() {
							$(this).prop('checked', ($.inArray($(this).val(), deliveryMethodArr) != -1));
						});


						M.Modal.getInstance($("#modal2")).close();
						setDeptList();
						setSubject();

						$('#representative_id').trigger('change');
					});
				})
		}

		$('#project-register').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			if (!$('input[name="started_date"]').val()) return;
			let startedDate = new Date($('input[name="started_date"]').val());
			startedDate = new Date(startedDate.getFullYear(), startedDate.getMonth(), startedDate.getDate());

			let today = new Date();
			today = new Date(today.getFullYear(), today.getMonth(), today.getDate());
			if (startedDate < today) {
				if (!confirm('開始日が過去日ですがよろしいですか？')) {
					return false;
				}
			}
			$(this).prop('disabled', true);
			$('#form').submit();
		});

		function clearClientSearch() {
			$('#search_company_id').val('');
			$('#search_company_name').val('');
		}
	</script>
	<!--scripts end-->

</body>

</html>
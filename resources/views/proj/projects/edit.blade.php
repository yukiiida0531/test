<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>プロジェクト詳細 |  プライムグループ社内システム</title>
    <link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
	<style type="text/css">
		<!--
		input:read-only {
			border: none !important;
		}
		.readonly {
			color: gray;
		}
		.child, .parent {
			color: red;
			white-space: nowrap;
		}
		#form .item.itemFlex2, .modal .item.itemFlex2, .form .item.itemFlex2 {
			display: -webkit-box;
			display: -ms-flexbox;
			display: flex;
			padding-top: 0px;
			padding-bottom: 20px;
			border-bottom: 2px dotted #C8C8C8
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
									@if(isset($search) && $search['type'] == 'projects')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									@if(isset($search) && $search['type'] == 'bills_shipping')
									<a href="{{url('/proj/bills/shipping')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">プロジェクト詳細</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->
{{-- 請求状態が入金済、入金報告済の時、入金情報は変更不可で表示する --}}
@php $readonly = in_array($default->bill_status,[3,31]) ? 'readonly' : ''; @endphp
					<!--prdModHeader start-->
					<div class="prdModHeader">

						<!--tab start-->
						<div class="tab">
							<ul>
								<li><span>プロジェクト情報</span></li>
								@if($default->parent_id=="")
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/suppliers')}}">発注管理</a></li>
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/tasks')}}">タスク管理</a></li>
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/cost')}}">コスト管理</a></li>
								@endif
								@if($default->project->bill_type != 0)
								@if(($default->project->bill_type != 2 || $default->detail_number == 1)&&($default->parent_id==""))
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/quotations')}}">見積書</a></li>
								@endif
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/bill')}}">請求書</a></li>
								@if($default->parent_id=="")
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/delivery')}}">納品書</a></li>
								@endif
								@endif
							</ul>
						</div>
						<!--tab end-->

						<!--control start-->
						@if($default->parent_id=="")
						<div class="control">
							<ul>
								@can('write')
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/duplicate')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">複製</a></li>
								@if($default->confirmed_quotation_id)
								<li><a href="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/duplicate/1')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">複製(確定見積)</a></li>
								@endif
								<li><a href="javascript:void(0);" data-target="modal1" class="waves-effect waves-light modal-trigger" id="branch-modal">枝番作成</a></li>
								@if(empty($readonly))
								@can('delete')
								@if ($default->project->bill_type==2&&$default->progress!=9&&$default->detail_number>1)
								<li><a href="" class="waves-effect waves-light" id="project-delete-branch"><img src="{{asset('img/icon_delete_fill.svg')}}" alt="">枝番削除</a></li>
								@endif
								<li><a href="" class="waves-effect waves-light" id="project-delete"><img src="{{asset('img/icon_delete_fill.svg')}}" alt="">削除</a></li>
								@endcan
								@endif
								@endcan
							</ul>
						</div>
						@endif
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
								@if ($errors->has('All'))
								<li>
									<div class="inner">{{$errors->first('All')}}</div>
								</li>
								@endif
							</ul>
						</div>
						@endif

						<form id="form" method="post" action="{{url('/proj/projects/'.$default->project->id.'/'.$default->detail_number)}}">
							@csrf
      				@method('PUT')
							<!--projectCode start-->
							<div class="projectCode">
								<label>コード</label>
								<input type="text" readonly value="{{$default->full_id}}" name="code">
								@if ($default->parent_id!="")
									@php $number = sprintf("%02d",$parent->detail_number); @endphp
									<span class="parent">　（{{$parent->project_id}}-{{$number}} の繰越分）</span>
								@endif
								<div class="projectType">{{config('common.bill_type')[$default->project->bill_type]}}</div>
							</div>
							<!--projectCode end-->

							<!--itemWrap start-->
							<div class="itemWrap border">

								<div class="title mb" style="margin-bottom:20px">基本情報</div>

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label class="t5">売上会社<span class="attention">※</span></label>
										<input type="hidden" name="group_company" id="group_company" data-company_id="{{$default->project->groupCompany->company_id}}" value="{{$default->project->group_company_id}}"><input placeholder="" type="text" class="" name="" readonly value="{{$default->project->groupCompany->name}}">
									</div>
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
									<label>請区分<span class="attention">※</span></label>
									<select id="contract_type" class="browser-default{{$errors->has('contract_type')?' is-invalid':''}}" name="contract_type">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.contract_type') as $index => $name)
										<option value="{{$index}}" @if(old('contract_type', $default->project->contract_type)==$index) selected @endif>{{$name}}</option>
										@endforeach
									</select>
									<input type="hidden" name="mode" value="0">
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
											<input placeholder="取引先コード" readonly type="text" class="short{{$errors->has('company_id')?' is-invalid':''}}" name="company_id" id="company-id" value="{{old('company_id', str_pad($default->project->company_id, 5, 0, STR_PAD_LEFT))}}">
											<a id="company-link" href="a"><span id="company-name">{{old('company_name', $default->project->company->name)}}</span></a>
										</div>
										@if (!in_array($default->bill_status,[21,3,31]))
										<a href="" data-target="modal2" class="waves-effect waves-light modal-trigger searchCode">検索</a>
										@endif
										<input type="hidden" id="company-name2" name="company_name" value="{{old('company_name', $default->project->company->name)}}"}}>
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
										<input placeholder="〇山〇子" type="text" id="client_pic" class="validate{{$errors->has('client_pic')?' is-invalid':''}}" name="client_pic" value="{{old('client_pic', $default->client_pic)}}">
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
								<div class="item itemFlex">
									<label>責任者</label>
									<select id="representative_id" class="browser-default select_search {{$errors->has('representative_id')?' is-invalid':''}}" name="representative_id">
										<option value="" disabled selected>選択してください。</option>
										@foreach($users as $user)
											@if ($user['retired']==0||$default->representative_id==$user['id'])									
												<option value="{{$user['id']}}" @if(old('representative_id', $default->representative_id)==$user['id']) selected @endif>{{$user['name']}}</option>
											@endif
										@endforeach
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
										<option value="{{$dept['id']}}" @if(old('dept_id', $default->dept_id)==$dept['id']) selected @endif>{{$dept['name']}}</option>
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
											@if ($user['retired']==0||$default->billing_pic==$user['id'])
											<option value="{{$user['id']}}" @if(old('billing_pic', $default->billing_pic)==$user['id']) selected @endif>{{$user['name']}}</option>
											@endif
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
										<input placeholder="〇〇〇〇アプリ開発" type="text" class="long{{$errors->has('subject')?' is-invalid':''}}" name="subject" value="{{old('subject', $default->subject)}}" id="subject">
										@if ($errors->has('subject'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('subject')}}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label>作業内容</label>
										<input type="text" class="long{{$errors->has('work_description')?' is-invalid':''}}" name="work_description" value="{{old('work_description', $default->work_description)}}">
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
											<input {{$readonly}} placeholder="2020-04-01" type="text" class="date-format {{$errors->has('started_date')?' is-invalid':''}}" name="started_date" value="{{old('started_date', $default->started_date)}}">
											@if(empty($readonly))
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											@endif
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
												<input {{$readonly}} placeholder="2020-04-01" type="text" class="date-format {{$errors->has('acceptance_date')?' is-invalid':''}}" name="acceptance_date" value="{{old('acceptance_date', $default->acceptance_date)}}">
												@if(empty($readonly))
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												@endif
											</div>
											@if ($errors->has('acceptance_date'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('acceptance_date')}}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									@role('system|admin|officer')
									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>予定原価</label>
											<input type="text" readonly class="bgGray right-align" name="cost" value="{{number_format($default->getCost())}}">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->
									@endrole

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>予算</label>
											<input type="text" class="validate numeric{{$errors->has('budget')?' is-invalid':''}} right-align" name="budget" value="{{old('budget', $default->budget)}}">
											<span class="unit">円</span>
											@if ($errors->has('budget'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('budget')}}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									@if($default->project->bill_type != 0)

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>見積金額</label>
											<input type="text" readonly class="bgGray right-align" name="quoted_price" value="{{isset($default->confirmedQuotation) ? number_format($default->confirmedQuotation->quoted_price) : ''}}">
											<span class="unit">円</span>
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field noGrow">
											<label>注文書番号</label>
											<input placeholder="ABCD-999999" type="text" class="{{$errors->has('order_number')?' is-invalid':''}}" name="order_number" value="{{old('order_number', $default->order_number)}}">
										</div>
										@if ($errors->has('order_number'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('order_number')}}</strong>
											</span>
										@endif
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>請求状態</label>
											<div class="toWrap">
												<select class="browser-default mMedium{{$errors->has('bill_status')?' is-invalid':''}}" name="bill_status">
													@php $default_disabled = in_array($default->bill_status,[21,3,31]) ? 'disabled' : ''; @endphp
													@foreach(config('common.billStatus') as $index => $name)
													    @php $disabled = in_array($index,[21,3,31]) ? 'disabled' : $default_disabled ; @endphp
														<option value="{{$index}}" @if(old('bill_status', $default->bill_status)==$index) selected @else {{$disabled}} @endif>{{$name}}</option>
													@endforeach
												</select>
											</div>
											<div class="toWrap">
												<div class="checkbox">
													<label>
														<input type="checkbox" @if(in_array($default->bill_status,[21,3,31])) onclick="return false;" @endif class="filled-in{{$errors->has('billNeedless')?' is-invalid':''}}" name="bill_needless" @if(old('bill_needless', $default->bill_needless)=="1") checked="checked" @endif}} value="1">
														<span>本システムとは別で請求書を発行</span>
													</label>
												</div>
											</div>
											@if ($errors->has('bill_status'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('bill_status')}}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>計上済</label>
											<div class="toWrap">
												<select class="browser-default mMedium{{$errors->has('accounted_status')?' is-invalid':''}}" name="accounted_status">
													@foreach(config('common.accountedStatus') as $index => $name)
													<option value="{{$index}}" @if(old('accounted_status', $default->accounted_status)==$index) selected @endif  @role('system|admin') @else disabled @endrole>{{$name}}</option>
													@endforeach
												</select>
					
											</div>
										</div>
										@if ($errors->has('accounted_status'))
											<span class="invalid-feedback" role="alert">
												<strong>{{$errors->first('accounted_status')}}</strong>
											</span>
										@endif
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="title">請求日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input {{$readonly}} placeholder="2020-04-01" type="text" class="date-format {{$errors->has('billing_date')?' is-invalid':''}}" name="billing_date" value="{{old('billing_date', $default->billing_date)}}">
												@if(empty($readonly))
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												@endif
											</div>
											@if ($errors->has('billing_date'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('billing_date') }}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									@php
										$initBillingPrice = old('billing_price', $default->projectBill->billing_price);
										$initTax = old('tax', $default->projectBill->tax);
										$initBillingTotal = old('billing_total', $default->projectBill->billing_total);
										$billingPrice = isset($initBillingPrice) ? $initBillingPrice : "";
										$tax = isset($initTax) ? $initTax : "";
										$billingTotal = "";
										if(isset($initBillingPrice) && isset($initTax)) {
											$billingTotal = $initBillingPrice + $initTax;
										}
									@endphp
									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field noGrow">
											<label>請求金額</label>
											<input type="text" readonly class="numeric bgGray right-align" name="billing_price" value="{{$billingPrice}}">
											<span class="unit">円</span>
										</div>
										<div class="itemFlexInner">
											<div class="input-field">
												<label>消費税</label>
												<input type="text" readonly class="numeric bgGray right-align" name="tax" value="{{$tax}}">
												<span class="unit">円</span>
											</div>
											<div class="input-field">
												<label>請求合計</label>
												<input type="text" readonly class="numeric bgGray right-align" name="billing_total" value="{{$billingTotal}}">
												<span class="unit">円</span>
											</div>
											@foreach(['billing_price', 'tax', 'billing_total'] as $key)
											@if ($errors->has($key))
											<span class="invalid-feedback" role="alert">
											@php $formattedMessages = nl2br($errors->first($key)); @endphp
												<strong>{!!$formattedMessages!!}</strong>
											</span>
											@break
											@endif
											@endforeach
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="title">請求書発送日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('bill_sent_date')?' is-invalid':''}}" name="bill_sent_date" value="{{old('bill_sent_date', $default->bill_sent_date)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											@if ($errors->has('bill_sent_date'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('bill_sent_date') }}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>支払条件</label>
											<input type="text" maxlength="2" class="numeric short{{$errors->has('c_cut_off_day')?' is-invalid':''}}" name="c_cut_off_day" value="{{old('c_cut_off_day', $default->cut_off_day)}}">
											<label for="">日締め</label>
											@if ($errors->has('c_cut_off_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_cut_off_day') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('c_payment_term')?' is-invalid':''}}" name="c_payment_term" value="{{old('c_payment_term', $default->payment_term)}}">
											<label for="">ヵ月後</label>
											@if ($errors->has('c_payment_term'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_payment_term') }}</strong>
											</span>
											@endif
											<input type="text" maxlength="2" class="numeric short{{$errors->has('c_payment_day')?' is-invalid':''}}" name="c_payment_day" value="{{old('c_payment_day', $default->payment_day)}}">
											<label for="">日支払</label>
											@if ($errors->has('c_payment_day'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('c_payment_day') }}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="title">入金予定日</div>
										<div class="pickerBox">
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('planned_deposit_date')?' is-invalid':''}}" name="planned_deposit_date" value="{{old('planned_deposit_date', $default->planned_deposit_date)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
											@if ($errors->has('planned_deposit_date'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('planned_deposit_date') }}</strong>
											</span>
											@endif
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field noGrow">
											<label>入金日</label>
											<input type="text" disabled class="left-align" name="deposit_date" value="{{$default->deposit_date}}" style="width:120px;border:0;color: rgba(0, 0, 0, .87);">
										</div>
										
										<div class="itemFlexInner">
											<div class="input-field">
												<label>入金額</label>
												<input type="text" disabled class="right-align" name="deposit_price" value="{{isset($default->deposit_price) ? number_format($default->deposit_price) : ''}}" style="width:90px;border:0;color: rgba(0, 0, 0, .87);">
												<span class="unit">円</span>
											</div>
											<div class="input-field">
												<label>手数料</label>
												<input type="text" disabled class="right-align" name="handling_fee" value="{{isset($default->handling_fee) ? number_format($default->handling_fee) : ''}}" style="width:90px;border:0;color: rgba(0, 0, 0, .87);">
												<span class="unit">円</span>
											</div>

											<div class="input-field">
												<label>振込先</label>
												<select class="browser-default" disabled onclick="return false" name="actual_transfer_to" tabindex="-1"  style="width:150px;height:100%;color: rgba(0, 0, 0, .87);">
												<option value="" selected></option>
												@foreach(config('common.transfer_to') as $index => $value)
												<option value="{{$index}}" @if($index==$default->actual_transfer_to) selected @else disabled @endif>{{$value['short_name']}}</option>
												@endforeach
												</select>
											</div>
											<div class="input-field">
												<label>入金残</label>
												@php
												if (isset($billingTotal)&&isset($default->deposit_price)&&isset($default->handling_fee)) {
													if($default->actual_transfer_to=='30'&&$default->deposit_price==0&&$default->handling_fee>0) {
														$notDeposited = $billingTotal;
													} else {
														$notDeposited = $billingTotal - $default->deposit_price - $default->handling_fee;
													}
													$notDepositedComma = number_format((float) $notDeposited);
												} else {
													$notDeposited = '';
													$notDepositedComma = '';
												}
												@endphp
												<input type="text" class="right-align" disabled value="{{$notDepositedComma}}" style="width:90px;border:0;color: rgba(0, 0, 0, .87);">
												<span class="unit">円</span>
											</div>
										</div>
									</div>
<!-- 入金２ -->
								@if ($default->child_id!="")
									<div class="item itemFlex">
										<div class="input-field noGrow">
											<label>入金日</label>
											<input type="text" disabled class="left-align" name="deposit_date" value="{{$child->deposit_date}}" style="width:120px;border:0;color: rgba(0, 0, 0, .87);">
										</div>
										
										<div class="itemFlexInner">
											<div class="input-field">
												<label>入金額</label>
												<input type="text" disabled class="right-align" name="deposit_price" value="{{isset($child->deposit_price) ? number_format($child->deposit_price) : '' }}" style="width:90px;border:0;color: rgba(0, 0, 0, .87);">
												<span class="unit">円</span>
											</div>
											<div class="input-field">
												<label>手数料</label>
												<input type="text" disabled class="right-align" name="handling_fee" value="{{isset($child->handling_fee) ? number_format($child->handling_fee) : ''}}" style="width:90px;border:0;color: rgba(0, 0, 0, .87);">
												<span class="unit">円</span>
											</div>

											<div class="input-field">
												<label>振込先</label>
												<select class="browser-default" disabled onclick="return false" name="actual_transfer_to" tabindex="-1"  style="width:150px;height:90%;color: rgba(0, 0, 0, .87);">
												<option value="" selected></option>
												@foreach(config('common.transfer_to') as $index => $value)
												<option value="{{$index}}" @if($index==$child->actual_transfer_to) selected @else disabled @endif>{{$value['short_name']}}</option>
												@endforeach
												</select>
											</div>
												@php
												if (isset($notDeposited)&&isset($child->deposit_price)&&isset($child->handling_fee)) {
													if($child->actual_transfer_to=='30'&&$child->deposit_price==0&&$child->handling_fee>0) {
														$childNotDeposited = (float)$notDeposited;
													} else {
														$childNotDeposited = (float)$notDeposited - (float)$child->deposit_price - (float)$child->handling_fee;
													}
													$childNotDepositedComma = number_format((float) $childNotDeposited);
												} else {
													$childNotDepositedComma = '';
												}
												$number = sprintf("%02d",$child->detail_number); 
												@endphp
											<div class="input-field">
												<label>入金残</label>
												<input type="text" class="right-align" disabled value="{{$childNotDepositedComma}}" style="width:90px;border:0;color: rgba(0, 0, 0, .87);">
												<span class="unit">円</span>
												<span class="child">（繰越分：{{$child->project_id}}-{{$number}}）</span>
											</div>
										</div>
									</div>
								@endif


									<!--item end-->
									@endif

									<!--item start-->
									<div class="item itemFlex">
										<div class="input-field">
											<label>備考</label>
											<textarea class="auto-resize {{$errors->has('note')?' is-invalid':''}}" name="note" id="" cols="30" rows="10">{{old('note', $default->note)}}</textarea>
										</div>
										@if ($errors->has('note'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('note') }}</strong>
										</span>
										@endif
									</div>
									<!--item end-->


							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								@can('write')
								<button type="button" class="submit waves-effect waves-light" id="submit-button">更新</button>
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

		  <!-- modal(枝番追加) start -->
			<div id="modal1" class="modal">
				<div class="modal-content">
					<div class="title">枝番追加</div>

					<div id="error-result"></div>

					<form method="" action="" id="form-branch">

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>コード</label>
								<input type="text" class="" value="{{$default->full_id}}" readonly>
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>件名</label>
								<input type="text" class="readonly_full" value="{{$default->subject}}" readonly>
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>受注先</label>
								<input type="text" class="readonly_full" value="{{$default->project->company->name}}" readonly>
							</div>
						</div>
						<!--item end-->

						<!--formTable start-->
						<div class="formTable">
							<table>
								<thead>
									<tr>
										<th class="deleteBtn"></th>
										<th>複写元</th>
										<th>枝番</th>
										<th>開始日</th>
										<th>受注確定日</th>
										<th>検収予定日</th>
										<th>予算</th>
									</tr>
								</thead>
								<tbody>

									@foreach($default->project->projectDetails as $index => $detail)
									<tr>
										<td>
										</td>
										<td class="alignCenter">
											<label>
												<input class="with-gap" name="radio" id="detail_{{$detail->detail_number}}" type="radio" @if($index==0) checked @endif/>
												<span></span>
											</label>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="center-align" value="{{str_pad($detail->detail_number, 2, "0", STR_PAD_LEFT)}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="date-format center-align" id="started_date_{{$detail->detail_number}}" value="{{$detail->started_date}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="date-format center-align" id="order_date_{{$detail->detail_number}}" value="{{$detail->order_date}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="date-format center-align" id="acceptance_date_{{$detail->detail_number}}" value="{{$detail->acceptance_date}}" readonly>
											</div>
										</td>
										<td>
											<div class="input-field">
												<input type="text" class="numeric right-align" id="budget_{{$detail->detail_number}}" value="{{$detail->budget}}" readonly>
												<span class="unit">円</span>
											</div>
										</td>
									</tr>
									@endforeach

								</tbody>
							</table>

						</div>
						<!--formTable end-->

						<!--item start-->
						<div class="item itemFlex ">
							<div class="input-field">
								<label>複写数</label>
	              <select class="browser-default" name="number_of_copy" id="number_of_copy">
									@for($i=1; $i<12; $i++)
									<option value="{{$i}}" @if(old('number_of_copy')==$i) selected @endif>{{$i}}</option>
									@endfor
								</select>
								<div class="checkbox">
									<label style="margin-left:50px">
									<input type="checkbox" class="filled-in" id="copy_task" name="copy_task" @if(old('copy_task')=="1") checked="checked" @endif value="1">
									<span>タスクを複写する</span>
									</label>
								</div>
								<a href="" class="button" id="add-branch">複写</a>
							</div>
						</div>
						<!--item end-->

						<!--btnArea start-->
						<div class="btnArea">
							<a href="" class="waves-effect waves-light link" id="create-branch">枝番作成</a>
							<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
						</div>
						<!--btnArea end-->


					</form>
				</div>
			</div>
			<!--modal(枝番追加) end-->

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
			<input type="hidden" id="isChangeClient">
			<!--modal(受注先検索) end-->

			<form id="project-delete-form" method="post" action="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number)}}" style="display: none;">
				@csrf
				@method('DELETE')
			</form>
			
			<form id="project-delete-branch-form" method="post" action="{{url('/proj/projects/'.$default->project_id.'/'.$default->detail_number.'/branch/1')}}" style="display: none;">
				@csrf
				@method('DELETE')
			</form>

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
		$(document).ready(function() {
				$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
				});
		});

		/* calcHandlingFee(); */
		/* calcNotDeposited(); */
		setCompanyLink();
		/* 「本システムとは別で請求書発行」チェックなし　または　請求状態＝売上報告済、入金済、入金報告済みは変更不可 */
		var needless = $('input[name="bill_needless"]:checked').val() != 1 || $.inArray({{$default->bill_status}},[21,3,31]) != -1 ;
		$('input[name="billing_price"]').prop('readonly', needless);
		if($('#dept_id').val()=='') $('#representative_id').trigger('change');
	});

    $('#sales_domain').on('change', function() {
      let domains = @json($salesDomains);
      let domain = domains[$(this).val()];
      divisionSelect = $('#sales_division');
      divisionSelect.children().remove();
      option = $('<option>')
              .val('')
              .prop('selected',true)
              .prop('disabled',true)
              .text("{{config('common.select_caption')['']}}");
      divisionSelect.append(option);
      domain['divisions'].forEach(function( division ) {
        option = $('<option>')
                .val(division['division_id'])
                .text(division['division_name']);
        divisionSelect.append(option);
      })
    });
	
    $('#sales_domain').trigger('change');

	// 2021-04 add 責任者が変更された時、部門に責任者の部門を設定する
	/* $('#representative_id').on('change',function() {
		let users = @json($users);
		let user = users[$(this).val()];
		$('#dept_id').val(user['dept_id']);
	}) */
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
	})

	$('#segment').on('change', function() {
		setSubject();
	});
	function setSubject() {
		$prevSubject = $('#subject').val();
		if($prevSubject.length>0) {
			$matchResult = $prevSubject.match(/^【[^】]+】/);
			$prevSegment = $matchResult ? $matchResult[0] : '';
		} else {
			$prevSegment = '';
		}
		$companyId = $('#company-id').val();
		$salesCompanyId = $('#group_company').data("company_id");
		$groupCompanyId = $('#group_company').val();
		$segmentId = $('#segment').val();
		$billType = {{$default->project->bill_type}};

		if (($segmentId !== null && $companyId==$salesCompanyId)||($segmentId !== null && $billType==0)) {
			$segmentName = $("#segment option:selected").text(); 
			/* $newSegment = '【' + $groupCompanyId + '/' + $segmentName + '】'; */
			$newSegment = '【' + $segmentName + '】';
			$newSubject = $prevSubject.replace($prevSegment,$newSegment);

			$('input[name="subject"]').val($newSubject);
		} else {
			if ($prevSegment.length>0) {
				$newSubject = $prevSubject.replace($prevSegment,'');
			} else {
				$newSubject = $prevSubject;
			}

			$('input[name="subject"]').val($newSubject);
		}

	}





    $('#sales_division').find('option').each(function() {
      if ($(this).attr("value") == "{{$default->project->sales_division_id}}")
        $(this).attr("selected", "selected");
    });

		$('#search_clients').on('click', function(){
			let url="{{url('/api/proj/clients')}}";
			searchClients(url);
		});

		function searchClients(url) {
			$('#modal-result').html();
			$.ajax(url, {
				type:'get',
				dataType:'html',
				data: {
					company_id: $('#search_company_id').val(),
					company_name: $('#search_company_name').val(),
				}})
			.done(function(data) {
				$('#modal-result').html(data);
				$('.page-link').on('click', function(){
					let apiUrl = $(this).attr('href');
					searchClients(apiUrl);
					return false;
				});
				$('.btn-select').on('click', function(){
					$('#company-id').val($(this).parents('tr').find('.company_id').text());
					$('#company-name2').val($(this).parents('tr').find('.company_name').text());
					$('#company-name').text($(this).parents('tr').find('.company_name').text());
					$('#company-link').attr("href", "{{url('/proj/companies')}}" + '/' + $(this).parents('tr').find('.company_id').text()+ '/edit');
					$('#client_pic').val($(this).parents('tr').find('.client_pic').text());

					let companyEle = $(this).parents('tr').find('.company_id');
					
					let transferTo = String(companyEle.data('transfer_to'));
					let transferToArr = transferTo.indexOf(',')!=-1 ? transferTo.split(',') : [transferTo];
					$('.transfer_to').each(function() {
						$(this).prop('checked', ($.inArray($(this).val(), transferToArr) != -1));
					});
					
					let deliveryMethod = String(companyEle.data('delivery_method'));
					let deliveryMethodArr = deliveryMethod.indexOf(',')!=-1 ? deliveryMethod.split(',') : [deliveryMethod];
					$('.delivery_method').each(function() {
						$(this).prop('checked', ($.inArray($(this).val(), deliveryMethodArr) != -1));
					});

					$('input[name="c_cut_off_day"]').val(String(companyEle.data('cut_off_day')));
					$('input[name="c_payment_term"]').val(String(companyEle.data('payment_term')));
					$('input[name="c_payment_day"]').val(String(companyEle.data('cut_off_day')));

					if ($('input[name="billing_date"]').val()) {
						$('#isChangeClient').val(1);
						$('input[name="billing_date"]').trigger('change');
					}
					$('#isChangeClient').val(0);
					/* $('#payment-text').text(companyEle.data('cut_off_day') + '日締め　/　' + companyEle.data('payment_term') + 'ヵ月後　　' + companyEle.data('payment_day') + '日支払'); */
					M.Modal.getInstance($("#modal2")).close();
				});
			})
		}

		let nextNumber = @json($default->project->max_detail_number) + 1;

		$('#add-branch').on('click', function(){
			let id = $('.formTable').find('input:checked').attr('id');
			if (!id) return false;
			let number = id.slice('7');
			let numberOfCopy = $('#number_of_copy').val();
			if (isNaN(numberOfCopy)) return false;
			let taskParentNumber = $("#copy_task").prop("checked") == true ? number : 0 ;

			let html = "";
			for(let i=0; i<numberOfCopy; i++) {
				let detailNumber = ('00'+(nextNumber+i)).slice(-2);
				let imgPath = "{{asset('img/icon_calender.svg')}}";
				html += '<tr>';
				html += '<td><a href="" class="button delete_detail" id="delete_detail_' + (nextNumber+i) + '">削除</a></td>';
				html += '<td class="alignCenter"><input type="hidden" class="task_parent_number" value="' + taskParentNumber + '" name="task_parent_number[' + (nextNumber+i) + ']"></td>';
				html +=	'<td><div class="input-field"><input type="text" class="center-align detail_number" name="detail_number[' + (nextNumber+i) + ']" value="' + detailNumber + '" data-detail_number="' + (nextNumber+i) + '" readonly></div></td>';
				html +=	'<td><div class="pickerBox"><div class="pickerBoxWrap"><input type="text" class="date-format started_date" value="' + $('#started_date_'+number).val() +'" name="started_date[' + (nextNumber+i) + ']"><span class="datepicker"><img src="' + imgPath + '" alt=""></span></div></div></td>';
				html +=	'<td><div class="pickerBox"><div class="pickerBoxWrap"><input type="text" class="date-format order_date" value="' + $('#order_date_'+number).val() +'" name="order_date[' + (nextNumber+i) + ']"><span class="datepicker"><img src="' + imgPath + '" alt=""></span></div></div></td>';
				html +=	'<td><div class="pickerBox"><div class="pickerBoxWrap"><input type="text" class="date-format acceptance_date" value="' + $('#acceptance_date_'+number).val() +'" name="acceptance_date[' + (nextNumber+i) + ']"><span class="datepicker"><img src="' + imgPath + '" alt=""></span></div></div></td>';
				html +=	'<td><div class="input-field"><input type="text" class="numeric right-align budget" value="' + $('#budget_'+number).val() +'" name="budget[' + (nextNumber+i) + ']"><span class="unit">円</span></div></td>';
				html +=	'</tr>';
			}

			let a = $(html);
			let b = a.find('.datepicker');

			$('.formTable').find('tbody').append(a);
			$('.formTable').find('tbody').find('.datepicker').each(function(){
				M.Datepicker.init(this,{
					format: 'yyyy-mm-dd',
					showMonthAfterYear: false,
					i18n: {
						months: ['1月', '2月', '3月', '4月', '5月', '6月', '7月', '8月', '9月', '10月', '11月', '12月'],
						monthsShort: ['1月', '2月', '3月', '4月', '5月', '6月', '7月', '8月', '9月', '10月', '11月', '12月'],
						weekdays: ['日曜日', '月曜日', '火曜日', '水曜日', '木曜日', '金曜日', '土曜日'],
						weekdaysShort: ['日', '月', '火', '水', '木', '金', '土'],
						weekdaysAbbrev: ['日', '月', '火', '水', '木', '金', '土']
					}
				});
			});
			nextNumber += parseInt(numberOfCopy);

			$('.delete_detail').off('click');
			$('.delete_detail').on('click', function() {
				let number = $(this).attr('id').slice(14);
				$(this).parents('tr').remove();
				$('input.detail_number').each(function(index, element) {
					let thisNumber = $(element).data('detail_number');
					if (thisNumber && thisNumber > number) {
						$(element).data('detail_number', thisNumber-1);
						$(element).val(('00'+(thisNumber-1)).slice(-2));
					}
				});
				$('.delete_detail').each(function(index, element) {
					let thisNumber = $(element).attr('id').slice(14);
					if (thisNumber && thisNumber > number) {
						$(element).attr('id', 'delete_detail_'+(thisNumber-1));
					}
				});
				nextNumber--;
				return false;
			});

			return false;
		});

		$('#create-branch').on('click', function() {

			$('#form-branch .numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});

			let url = "{{url('/api/projects/branches/create')}}";
			let dataset = {'detail_number':{}, 'billing_number':{}, 'started_date':{}, 'order_date':{}, 'acceptance_date':{}, 'budget':{}, 'task_parent_number':{}};

			$('input.detail_number').each(function(index, element) {
				let detailNumber = parseInt($(element).val());
				dataset['detail_number'][detailNumber] = detailNumber;
				dataset['billing_number'][detailNumber] = $(element).parents('tr').find('input.billing_number').val();
				dataset['started_date'][detailNumber] = $(element).parents('tr').find('input.started_date').val();
				dataset['order_date'][detailNumber] = $(element).parents('tr').find('input.order_date').val();
				dataset['acceptance_date'][detailNumber] = $(element).parents('tr').find('input.acceptance_date').val();
				dataset['budget'][detailNumber] = $(element).parents('tr').find('input.budget').val();
				dataset['task_parent_number'][detailNumber] = $(element).parents('tr').find('input.task_parent_number').val();
			});

			$.ajax(url, {
				type:'post',
				dataType:'json',
				data: {
					project_id: "{{$default->project_id}}",
					detail_number: dataset['detail_number'],
					billing_number: dataset['billing_number'],
					started_date: dataset['started_date'],
					order_date: dataset['order_date'],
					acceptance_date: dataset['acceptance_date'],
					budget: dataset['budget'],
					task_parent_number: dataset['task_parent_number'],
				}})
			.done(function(data) {
				if (data.header.status == 'failure') {
					let html = '<div class="errorBox"><ul>';
					for (let key in data.response.errors) {
						let temp = key.split('.');
						let msg = temp.length == 2 ? '枝番' + zeroPadding(temp[1],2) + ': ' + data.response.errors[key][0] : data.response.errors[key][0];
						html += '<li><div class="inner">' + msg + '</div></li>';
					}
					html += '</ul></div>';
					$('#error-result').html(html);
				} else {
					window.location.href = "{{url('/proj/projects?project_id='.$default->project_id)}}";
				}
				return false;
			})
			return false;
		});

		$('#project-delete').on('click', function() {
			event.preventDefault();
			let msg = "{{$default->project->bill_type==2 ?
				 '定期請求の場合、枝番のプロジェクトもすべて削除します。\r\n登録した発注先、タスク、見積書、請求書の情報もあわせて削除されます。よろしいですか？' :
				 'プロジェクトを削除します。\r\n登録した発注先、タスク、見積書、請求書の情報もあわせて削除されます。よろしいですか？'}}";
			if(confirm(msg)) {
				$('#project-delete-form').submit();
			}
		});
		$('#project-delete-branch').on('click', function() {
			event.preventDefault();
			let msg = '表示している定期請求の枝番を削除します。\r\n登録した発注先、タスク、見積書、請求書の情報もあわせて削除されます。\r\nよろしいですか？';
			if(confirm(msg)) {
				$('#project-delete-branch-form').submit();
			}
		});

		/* function calcHandlingFee() {
			if($('input[name="deposit_price"]').val() && $('input[name="billing_price"]').val()) {
				let fee = Number($('input[name="billing_total"]').val()) - Number($('input[name="deposit_price"]').val());
				$('#handling_fee').val(fee);
			} else {
				$('#handling_fee').val('');
			}
		}
		
		function calcNotDeposited() {
			if($('input[name="deposit_price"]').val() && $('input[name="billing_price"]').val() && $('input[name="handling_fee"]').val()) {
				let notDeposited = Number($('input[name="billing_total"]').val()) - Number($('input[name="deposit_price"]').val())- Number($('input[name="handling_fee"]').val());
				$('#not_deposited').val(notDeposited);
			} else {
				$('#not_deposited').val('');
			}
		} */

		function setCompanyLink() {
			let companyId = $('#company-id').val();
			if (companyId != "") $('#company-link').attr("href", "{{url('/proj/companies')}}" + '/' + companyId + '/edit');
		}

		/* $('input[name="deposit_price"]').on('change', function() {
			calcHandlingFee();
		})

		$('input[name="handling_fee"]').on('change', function() {
			calcNotDeposited();
		}) */


		$(document).on('click', '.datepicker-done', function(){
        var target = $(this).closest('.modal');
				setTimeout(function(){
					target.siblings('input').change();
				},100);
    });

		$('input[name="billing_date"]').on('change', function() {
			/* if ($('input[name="planned_deposit_date"]').val()) return; */

			let cutOffDay = $('input[name="c_cut_off_day"]').val();
			let paymentTerm = $('input[name="c_payment_term"]').val();
			let paymentDay = $('input[name="c_payment_day"]').val();

			if (!cutOffDay || !paymentTerm || !paymentDay) return;

			if (!$('input[name="billing_date"]').val()) return;

			if(cutOffDay == "0"){
				cutOffDay = "30";
				paymentTerm = "01";
				paymentDay = "30";
			}

			let billingDate = new Date(editDate($('input[name="billing_date"]').val()));
			let billingYear = billingDate.getFullYear();
			let billingMonth = billingDate.getMonth()+1;
			let billingDay = billingDate.getDate();
			var lastDay = getLastDay(billingYear, billingMonth);

			if(parseInt(lastDay) == parseInt(billingDay)){
				billingDay = 30;
			}

			if(parseInt(billingDay) > parseInt(cutOffDay)){
				paymentTerm = parseInt(paymentTerm, 10) + 1;
			}

			let depositYear = billingYear;
			let depositMonth = parseInt(billingMonth, 10) + parseInt(paymentTerm, 10);

			if(parseInt(depositMonth) > 12){
				depositMonth = parseInt(depositMonth, 10) - 12;
				depositYear  = parseInt(depositYear, 10) + 1;
			}

			let depositDay = 0;
			if(parseInt(paymentDay) >= 30){
				lastDay = getLastDay(depositYear, depositMonth);
				depositDay = lastDay;
			}else{
				depositDay = paymentDay;
			}

			calcBillingPrice();

			let oldDate = $('input[name="planned_deposit_date"]').val();
			let newDate = depositYear+'-'+zeroPadding(depositMonth,2)+'-'+zeroPadding(depositDay,2);
			
			if (oldDate!==''&&oldDate!==newDate) {
				if ($('#isChangeClient').val()==1) {
					msg = '支払条件が変わるため、入金予定日が変わります。\n入金予定日を変更してよろしいですか？\n\n【変更前】 ' + oldDate + '　⇒　【変更後】 ' + newDate;
				} else {
					msg = '請求日が変更されたため、入金予定日が変わります。\n入金予定日を変更してよろしいですか？\n\n【変更前】 ' + oldDate + '　⇒　【変更後】 ' + newDate;
				}

				if(confirm(msg)) {
					$('input[name="planned_deposit_date"]').val(newDate);
				}
			}	else {
				$('input[name="planned_deposit_date"]').val(newDate);
			}

		})

		function getLastDay(year, month){
			var lastday, nextYear, nextMonth;

			if (month == 12){
				nextYear = parseInt(year, 10) + 1;
				nextMonth = 1;

			}else{
				nextYear = year;
				nextMonth = parseInt(month, 10) + 1;
			}

			lastday = new Date(nextYear, (parseInt(nextMonth - 1)), 0);
			lastday = lastday.getDate();

			return lastday;
		}

		function initBillingPrice() {
			let initBillingPrice = "{{$default->projectBill->billing_price}}";
			let initTax = "{{$default->projectBill->tax}}";
			let initBillingTotal = Number(initBillingPrice) + Number(initTax);
			let needless = $('input[name="bill_needless"]:checked').val() != 1;
			$('input[name="billing_price"]').prop('readonly', needless).val(addComma(initBillingPrice));
			$('input[name="tax"]').val(addComma(initTax));
			$('input[name="billing_total"]').val(addComma(initBillingTotal));
		}

		$('input[name="bill_needless"]').on('change', function() {
			initBillingPrice();
		});

		$('input[name="billing_price"]').on('change', function() {
			calcBillingPrice();
		});

		function calcBillingPrice() {
			let billingPrice = delComma($('input[name="billing_price"]').val());
			let taxRate = getTaxRate();
			let tax = Math.round(billingPrice * taxRate);
			$('input[name="tax"]').val(addComma(tax));
			let initBillingTotal = Number(billingPrice) + Number(tax);
			$('input[name="billing_total"]').val(addComma(initBillingTotal));
		}

		function zeroPadding(num,length){
		    return ('0000000000' + num).slice(-length);
		}

		function getTaxRate() {
			let date = $('input[name="billing_date"]').val();
			let taxes = @json($taxes);
			let tax = taxes.find(tax => tax.start_date <= date);
			if (!tax) return 0;
			return tax.rate;
		}

		function clearClientSearch() {
			$('#search_company_id').val('');
			$('#search_company_name').val('');
		}

		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$('#form').submit();

		});
		</script>

		<!--scripts end-->

	</body>
</html>

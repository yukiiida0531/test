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
		input[readonly] {
 			 background-color: #ccc;
			color: #000 !important;
		}
		.dynamicBlock {
			counter-reset: numberDate 0;
		}
		.dynamicTable {
			counter-reset: numberAmount 0;
		}
		.numberingDate::after {
			counter-increment: numberDate 1;
			content: "（"counter(numberDate)"）";
		}
		.numberingAmount::after {
			counter-increment: numberAmount 1;
			content: "（"counter(numberAmount)"）";
		}
		#form .itemWrap {
			padding-bottom:0px !important
		}
		#form .itemWrap+.itemWrap {
			margin-top:0px !important
		}
		.deleteDynamicRow {
			margin-right:10px;
		}
		.grossProfit {
			font-size: 130% !important;
		}
		.grossProfitAlert {
			background-color:yellow;
		}
		.profitAttention {
			font-size:13px;
			color:#F5667E;
			vertical-align:top;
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
		.companyName, .subject {
			max-width: 500px !important;
			-webkit-box-flex: 1;
			-ms-flex-positive: 1;
			flex-grow: 1
		}
		.attachmentInfo {
			width:750px;
			background-color:#f0f0f0;
			padding:5px;
			font-size:13px;
			color:#F5667E;
		}
		span.taxLabel,span.fixedTaxLabel{font-size:80%}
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
								<span class="breadcrumb">稟議書追加(外注)</span>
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
							<li><span>稟議書（外注）</span></li>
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

					<form id="form" method="post" action="{{url('/proj/approvals/storeoutsource')}}" enctype="multipart/form-data">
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
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalParent->year.'/'.$default->approvalParent->approval_number.'/editoutsource')}}">{{$approvalNumber}}</a>
									<input type="hidden" name="parent_approval_id" value="{{$default->parent_approval_id}}">
									</p>
								@endisset
								@isset($default->child_approval_id)
									@php
										$approvalNumber = substr($default->approvalChild->year,2,2).' - '.sprintf('%04d',$default->approvalChild->approval_number);
									@endphp
									<p class="approvalChild">
									修正元稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalChild->year.'/'.$default->approvalChild->approval_number.'/editoutsource')}}">{{$approvalNumber}}</a>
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
									<option value="2" selected>外注</option>
								</select>
								<input type="hidden" name="application_class" value="11">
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

							<div class="title">プロジェクト情報</div>

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="orderPerson">コード</label>
									<div class="orderPersonWrap">
									<input placeholder="20P0001-01" type="text" class="short{{$errors->has('project_id')?' is-invalid':''}}" name="project_id" id="project_id" readonly value="{{old('project_id',isset($default->projectDetail->project_id) ? $default->projectDetail->full_id :'')}}">
									<input type="hidden" name="project_detail_id" id="project_detail_id" value="{{old('project_detail_id', $default->project_detail_id)}}">
									<span id="project_subject">{{old('project_subject', $default->projectDetail->subject)}}</span>
									</div>
									<a href="" data-target="modal_project" class="waves-effect waves-light modal-trigger searchCode" id="search_project">検索</a>
									<input type="hidden" id="project_subject2" name="project_subject" value="{{old('project_subject', $default->projectDetail->subject)}}" }}>
									@if ($errors->has('project_id'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('project_id')}}</strong>
										</span>
										@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>受注先名</label>
									<input placeholder="株式会社○○○○" id="company_name" type="text" class="companyName" readonly tabindex="-1" name="company_name" value="{{old('company_name', $default->projectDetail->project->company->name)}}">
								</div>
							</div>
							<!--item end-->
						</div>
						<!--itemWrap end-->


						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">

							<div class="title">申請内容</div>

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>件名</label>
									<input placeholder="〇〇〇〇外注申請" id="subject" type="text" class="validate subject" name="subject" value="{{old('subject', $default->subject)}}">
									<input id="project_detail_id" type="hidden" value="{{old('project_detail_id', $default->project_detail_id)}}">
									@if ($errors->has('subject'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('subject')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>起案理由</label>
									<textarea class="auto-resize {{$errors->has('draft_reason')?'is-invalid':''}}" style="min-height:6.5em;width:50em" name="draft_reason">{{old('draft_reason', $default->draft_reason)}}</textarea>
								</div>
								@if ($errors->has('draft_reason'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('draft_reason') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">

							<div class="title">発注内容</div>

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="orderPerson">発注先</label>
									@php
										$supplier_id = "";
										if (null !== old('supplier_id')) $supplier_id = old('supplier_id');
										else if (isset($default->approvalSupplier->company_id)) $supplier_id = sprintf('%05d', $default->approvalSupplier->company_id);

										$display = $supplier_id == config('common.sundry_company_id') ? 'block' : 'none'; 
										$displaySpan = $display == 'block' ? 'none' : 'block';
									@endphp
									<div class="orderPersonWrap">
										<input placeholder="取引先コード" type="text" class="short{{$errors->has('supplier_id')?' is-invalid':''}}" name="supplier_id" id="supplier_id" readonly tabindex="-1" value="{{old('supplier_id',$supplier_id)}}">
									</div>
									<span id="supplier-name" style="display:{{$displaySpan}}">{{old('supplier_name',$default->approvalSupplier->supplier_name)}}</span>
									<input type="text" placeholder="発注先名を入力してください"  style="display:{{$display}}"  name="supplier_name" class="long supplier_name{{$errors->has('supplier_name')?' is-invalid':''}}" id="supplier_name" value="{{old('supplier_name',$default->approvalSupplier->supplier_name)}}">
									<a href="" data-target="modal_supplier" class="waves-effect waves-light modal-trigger searchCode" style="width:48px">検索</a>
									@if ($errors->has('supplier_name'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('supplier_name') }}</strong>
									</span>
									@endif
									<div class="" style="margin-left:30px">
										<div class="checkbox">
											<label>
												@php
													$isChecked = isset($default->approvalSupplier->registry_type) ? $default->approvalSupplier->registry_type : '';
													if (null!==old('supplier-registry-type')) $isChecked = '1';
													else if (null!==old('supplier_id')) $isChecked = '2';
												@endphp
												<input type="checkbox" class="filled-in" name="supplier-registry-type" id="supplier-registry-type" @if($isChecked==1) checked="checked" @endif>
												<span>新規</span>
												<input type="hidden" name="supplier_registry_type" id="supplier_registry_type" value="{{$isChecked}}">
											</label>
										</div>
									</div>
									@if ($errors->has('supplier_chk_registered'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('supplier_chk_registered')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="supplier_pic">発注先担当者</label>
									<input placeholder="〇山〇子" id="supplier_pic" type="text" class="validate{{$errors->has('supplier_pic')?' is-invalid':''}}" name="supplier_pic" value="{{old('supplier_pic',$default->approvalSupplier->pic)}}">
								</div>
								@if ($errors->has('supplier_pic'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('supplier_pic') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>発注金額</label>
									<input placeholder="" type="text" class="validate numeric{{$errors->has('order_amount')?' is-invalid':''}}" style="font-size:150%" name="order_amount" id="order_amount" value="{{old('order_amount',$default->approvalSupplier->price_without_tax)}}">
									<span class="unit">円</span><span class="taxLabel">（税別）</span>
								@if ($errors->has('order_amount'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('order_amount')}}</strong>
									</span>
								@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>作業期間</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2022-04-01" type="text" class="date-format {{$errors->has('supplier_start_date')?' is-invalid':''}}" name="supplier_start_date" value="{{old('supplier_start_date',$default->approvalSupplier->start_date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('supplier_start_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('supplier_start_date')}}</strong>
									</span>
									@endif
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2022-04-01" type="text" class="date-format {{$errors->has('supplier_end_date')?' is-invalid':''}}" name="supplier_end_date" value="{{old('supplier_end_date',$default->approvalSupplier->end_date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('supplier_end_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('supplier_end_date')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label class="long">契約区分</label>
								<select id="contract_class" class="browser-default{{$errors->has('contract_class')?' is-invalid':''}}" name="contract_class">
									<option value="" disabled selected>選択してください。</option>
									@foreach(config('common.contract_class') as $index => $name)
									<option value="{{$index}}" @if(old('contract_class',$default->approvalSupplier->contract_class)==$index) selected @endif>{{$name}}</option>
									@endforeach
								</select>
								@if ($errors->has('contract_class'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('contract_class') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->
							
							<!-- dynamicBlock Start -->
							<div class="dynamicBlock">

							<!--item start-->
							<div class="dynamicTable">
								@php
									$dataset = $payments;
									$count = (old('payment_date') !== null ) ? count(old('payment_date')) : count($dataset);
									if ($count===0) $count = 1; 
								@endphp
								@for($index=1; $index<=$count; $index++)
								<div class="item t5 dynamicRow">
									<label class="numberingDate">支払予定日</label>
									<a href="javascript:void(0);" class="deleteDynamicRow" tabindex="-1"><img src="{{asset('img/icon_delete_line.svg')}}" alt=""></a>
									@php
										$payment_date = "";
										if (isset(old('payment_date')[$index-1])) $payment_date = old('payment_date')[$index-1];
										else if (isset($dataset[$index-1])) $payment_date = $dataset[$index-1]->payment_date;

										$payment_amount = "";
										if (isset(old('payment_amount')[$index-1])) $payment_amount = old('payment_amount')[$index-1];
										else if (isset($dataset[$index-1])) $payment_amount = $dataset[$index-1]->payment_amount;
									@endphp
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" placeholder="2022-04-01" name="payment_date[]" class="payment_date date-format {{$errors->has('payment_date.'.($index-1))?' is-invalid':''}}" value="{{$payment_date}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									@if ($errors->has('payment_date.'.($index-1)))
										<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('payment_date.'.($index-1)) }}</strong>
										</span>
									@endif
									</div>
									<div class="input-field">
										<label class="numberingAmount" style="margin-left:30px;margin-right:0px">支払金額</label>
										<input placeholder="" type="text" name="payment_amount[]" class="validate numeric {{$errors->has('payment_amount.'.($index-1))?' is-invalid':''}}"  value="{{$payment_amount}}">
										<span class="unit">円</span><span class="taxLabel">（税別）</span>
										@if ($errors->has('payment_amount.'.($index-1)))
										<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('payment_amount.'.($index-1)) }}</strong>
										</span>
									@endif
									</div>
								</div>
							@endfor
							</div>
							<!--item end-->
							<div class="item t5">
								<label></label>
								<a href="javascript:void(0);" class="addDynamicRow" data-max_line="24">行を追加</a>
							</div>
							</div>

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">

							<div class="title">受注内容</div>

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="orderPerson">受注先</label>
									<div class="orderPersonWrap">
										@php
											$client_id = isset($default->approvalclient->client_id) ? sprintf('%05d', $default->approvalclient->client_id) : '';
										@endphp
										<input placeholder="取引先コード" type="text" class="short{{$errors->has('client_id')?' is-invalid':''}}" name="client_id" id="client_id" readonly tabindex="-1" value="{{old('client_id',$client_id)}}" tabindex="-1">
									</div>
									<span id="client-name">{{old('client_name',$default->approvalclient->client_name)}}</span>
									<input type="text" placeholder="新規口座名を入力してください" style="display:none" name="client_name" class="client_name long {{$errors->has('client_name')?' is-invalid':''}}" id="client_name" value="{{old('client_name',$default->approvalclient->client_name)}}">
<!--
									<a href="" data-target="modal_client" class="waves-effect waves-light modal-trigger searchCode" style="width:48px">検索</a>
-->
									@if ($errors->has('client_id'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('client_id') }}</strong>
									</span>
									@endif
									<div class="" style="margin-left:30px">
										<div class="checkbox">
											<label>
												@php
													$isChecked = isset($default->approvalClient->registry_type) ? $default->approvalClient->registry_type : '';
													if (null!==old('client-registry-type')) $isChecked = '1';
													else if (null!==old('client_id')) $isChecked = '2';
												@endphp
												<input type="checkbox" class="filled-in" name="client-registry-type" id="client-registry-type" @if($isChecked==1) checked="checked" @endif>
												<span>新規</span>
												<input type="hidden" name="client_registry_type" id="client_registry_type" value="{{$isChecked}}">
											</label>
										</div>
									</div>
									@if ($errors->has('client_chk_registered'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('client_chk_registered')}}</strong>
									</span>
									@endif

								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="client_pic">受注先担当者</label>
									<input placeholder="〇山〇子" id="client_pic" type="text" class="validate{{$errors->has('client_pic')?' is-invalid':''}}" name="client_pic" value="{{old('client_pic',$default->approvalclient->pic)}}">
								@if ($errors->has('client_pic'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('client_pic') }}</strong>
								</span>
								@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>外注依頼箇所の<br>受注金額</label>
									<input placeholder="" type="text" class="validate numeric {{$errors->has('relevant_amount')?' is-invalid':''}}" style="font-size:150%" name="relevant_amount" id="relevant_amount" value="{{old('relevant_amount',$default->approvalclient->relevant_amount)}}">
									<span class="unit">円</span><span class="taxLabel">（税別）</span>
									@if ($errors->has('relevant_amount'))
										<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('relevant_amount') }}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>作業期間</label>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2022-04-01" type="text" class="date-format {{$errors->has('client_start_date')?' is-invalid':''}}" name="client_start_date" value="{{old('client_start_date',$default->approvalclient->start_date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('client_start_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('client_start_date')}}</strong>
									</span>
									@endif
								</div>
								<span>～</span>
								<div class="pickerBox">
									<div class="pickerBoxWrap">
										<input placeholder="2022-04-30" type="text" class="date-format {{$errors->has('client_end_date')?' is-invalid':''}}" name="client_end_date" value="{{old('client_end_date',$default->approvalclient->end_date)}}">
										<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
									</div>
									@if ($errors->has('client_end_date'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('client_end_date')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>受注総額</label>
									<input placeholder="" type="text" class="validate numeric{{$errors->has('total_amount')?' is-invalid':''}}" style="font-size:150%" name="total_amount" id="total_amount" value="{{old('total_amount',$default->approvalclient->total_amount)}}">
									<span class="unit">円</span><span class="taxLabel">（税別）</span>
									@if ($errors->has('total_amount'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('total_amount')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!-- dynamicBlock Start -->
							<div class="dynamicBlock">

							<!--item start-->
							<div class="dynamicTable">
							@php
								$dataset = $deposits;
								$count = (old('planned_deposit_date') !== null ) ? count(old('planned_deposit_date')) : count($deposits);
								if ($count===0) $count = 1; 
							@endphp
							@for($index=1; $index<=$count; $index++)
								<div class="item t5 dynamicRow">
									<label class="numberingDate">入金予定日</label>
									<a href="javascript:void(0);" class="deleteDynamicRow" tabindex="-1"><img src="{{asset('img/icon_delete_line.svg')}}" alt=""></a>
									@php
										$planned_deposit_date = "";
										if (isset(old('planned_deposit_date')[$index-1])) $planned_deposit_date = old('planned_deposit_date')[$index-1];
										else if (isset($dataset[$index-1])) $planned_deposit_date = $dataset[$index-1]->planned_deposit_date;

										$deposit_amount = "";
										if (isset(old('deposit_amount')[$index-1])) $deposit_amount = old('deposit_amount')[$index-1];
										else if (isset($dataset[$index-1])) $deposit_amount = $dataset[$index-1]->deposit_amount;
									@endphp
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input type="text" placeholder="2022-04-01" name="planned_deposit_date[]" class="planned_deposit_date date-format {{$errors->has('planned_deposit_date.'.($index-1))?' is-invalid':''}}" value="{{$planned_deposit_date}}">
											<span class="datepicker" id="dp1"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
									@if ($errors->has('planned_deposit_date.'.($index-1)))
										<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('planned_deposit_date.'.($index-1)) }}</strong>
										</span>
									@endif
									<div class="input-field">
										<label class="numberingAmount" style="margin-left:30px;margin-right:0px">入金金額</label>
										<input placeholder="" type="text" name="deposit_amount[]" class="validate numeric {{$errors->has('deposit_amount.'.($index-1))?' is-invalid':''}}"  value="{{$deposit_amount}}">
										<span class="unit">円</span><span class="taxLabel">（税別）</span>
										@if ($errors->has('deposit_amount.'.($index-1)))
											<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('deposit_amount.'.($index-1)) }}</strong>
											</span>
										@endif
									</div>
								</div>
							@endfor
							</div>
							<div class="item t5">
								<label></label>
								<a href="javascript:void(0);" class="addDynamicRow" data-max_line="24">行を追加</a>
							</div>
							<!--item end-->

							</div>
							<!-- dynamicBlock end -->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap paddingHalf">
							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf" style="width:80%">
								<div class="input-field">
									<label>合計・粗利</label>
									<table style="width:750px">
										<th style="background-color:#f0f0f0">支払合計<span class="fixedTaxLabel">（税別）<span></th>
										<th style="background-color:#f0f0f0">売上合計<span class="fixedTaxLabel">（税別）<span></th>
										<th style="background-color:#f0f0f0">粗利金額</th>
										<th style="background-color:#f0f0f0">粗利率</th>
										</thead>
										<tbody>
										<tr>
											<td nowrap style="padding-right:20px">
												<input type="text" placeholder="" name="purchases_price" id="purchases_price" class="numeric" readonly tabindex="-1" value="{{old('purchases_price', $default->purchases_price)}}">円
											</td>
											<td nowrap style="padding-right:20px">
												<input type="text" placeholder="" name="sales_price" id="sales_price" class="numeric" readonly tabindex="-1" value="{{old('sales_price', $default->sales_price)}}">円
											</td>
											<td nowrap style="padding-right:20px">
												<input placeholder="" name="gross_profit" id="gross_profit" type="text" class="numeric grossProfit" readonly tabindex="-1" value="{{old('gross_profit')}}">円
											</td>
											<td nowrap style="padding-right:20px" class="grossProfitCell">
												<input placeholder="" name="gross_profit_margin" id="gross_profit_margin" type="text" class="numeric short  grossProfit" readonly tabindex="-1" value="{{old('gross_profit_margin')}}">％
											</td>
										</tr>
										<tr style="border-bottom:none">
											<td colspan="4">
											@php
												$standardMargin = config('common.gross_profit_standard_margin');
												$minimumMargin = config('common.gross_profit_minimum_margin');
											@endphp
											<span class="profitAttention">（標準利益率 {{$standardMargin}}％　下限利益率 {{$minimumMargin}}％。下限を下回る場合はその理由を補足説明欄に懇切に記載する。）</span>
											</td>
										</tr>
										</tbody>
									</table>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
								<label id="forecastLabel">補足説明</label>
									<textarea class="auto-resize {{$errors->has('results_forecast')?'is-invalid':''}}" style="min-height:6.5em;width:750px" name="results_forecast">{{old('results_forecast', $default->results_forecast)}}</textarea>
								</div>
								@if ($errors->has('results_forecast'))
								<div class="input-field">
								<label></label>
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('results_forecast') }}</strong>
									</span>
								</div>
								@endif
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
							<button type="button" class="waves-effect waves-light" onclick="location.href='{{url('proj/approvals/createoutsource')}}'">クリア</button>
							<input type="hidden" name="flow_status" id="flow_status" value="1">
							<input type="hidden" name="tax_type" value="0">
							<input type="hidden" name="supplier_number" value="1">
							<input type="hidden" name="supplier_registered" value="">
							<input type="hidden" name="client_registered" value="">
							<input type="hidden" name="registryType" value="{{$registryType}}">
							<input type="hidden" name="application_type" value="2">
							<input type="hidden" name="application_class" value="11">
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

	<!--modal(プロジェクト検索) start-->
	<div id="modal_project" class="modal">
		<div class="modal-content">
			<div class="title">プロジェクト検索</div>
			<form action="">

				<!--itemWrap start-->
				<div class="itemWrap">

					<!--item start-->
					<div class="item t5">
						<div class="input-field">
							<label>コード</label>
							<input type="text" class="" name="code" id="search_project_id">
						</div>
					</div>
					<!--item end-->

					<!--item start-->
					<div class="item t5">
						<div class="input-field">
							<label>プロジェクト名</label>
							<input type="text" class="long" name="subject" id="search_subject">
						</div>
					</div>
					<!--item end-->

					<!--item start-->
					<div class="item t5">
						<div class="input-field">
							<label>受注先名</label>
							<input type="text" class="long" name="company_name" id="search_company_name">
						</div>
					</div>
					<!--item end-->

					</div>
				<!--itemWrap end-->

				<!--btnArea start-->
				<div class="btnArea">
					<a href="javascript:void(0);" class="waves-effect waves-light link" id="search_projects">検索</a>
					<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearProjectSearch();">クリア</a>
					<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
				</div>
				<!--btnArea end-->
			</form>

			<div id="modal-projects-result"></div>

		</div>
	</div>
	<!--modal(プロジェクト検索) end-->

	<!--modal(発注先検索) start-->
			<div id="modal_supplier" class="modal">
					<div class="modal-content">
						<div class="title">発注先検索</div>
						<form action="">
							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label>取引先コード</label>
										<input type="text" class="" name="code" id="search_supplier_id">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label>取引先名</label>
										<input type="text" class="long" name="name" id="search_supplier_name">
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light button link" id="search_suppliers">検索</a>
<!--								
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button link" id="search_supplier_sundry">新規口座</a>
-->
								<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearSupplierSearch();">クリア</a>
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
							</div>
						<!--btnArea end-->
						</form>
						<div id="modal-suppliers-result"></div>
					</div>
				</div>
				<!--modal(発注先検索) end-->

				<!--modal(受注先検索) start-->
				<div id="modal_client" class="modal">
					<div class="modal-content">
						<div class="title">受注先検索</div>
						<form action="">
							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label>取引先コード</label>
										<input type="text" class="" name="code" id="search_client_id">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item t5">
									<div class="input-field">
										<label>取引先名</label>
										<input type="text" class="long" name="name" id="search_client_name">
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light button link" id="search_clients">検索</a>
<!--
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button link" id="search_client_sundry">新規口座</a>
-->
								<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearClientSearch();">クリア</a>
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
							</div>
						<!--btnArea end-->
						</form>
						<div id="modal-clients-result"></div>
					</div>
				</div>
				<!--modal(発注先検索) end-->


	<!--scripts start-->
	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
	<script src="{{asset('js/select2.min.js')}}"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
	<script>
		$(function(){
			$('.numeric').each(function() {
    			var num = addComma($(this).val());
				$(this).val(num);
			});
			$('.select_search').select2({
					language: 'ja',
			});
		});

		$('#search_projects').on('click', function() {
			let url = "{{url('/api/proj/projects')}}";
			searchProjects(url);
		});

		$('#search_suppliers').on('click', function(){
			let url="{{url('/api/proj/suppliers')}}";
			searchSuppliers(url);
		});
		
		$('#search_clients').on('click', function() {
			let url = "{{url('/api/proj/clients')}}";
			searchClients(url);
		});

		$('#search_supplier_sundry').on('click', function(){
			$('#supplier_id').val({{config('common.sundry_company_id')}});
			$('#supplier_name').attr('readonly',false);
			$('#supplier_name').val('');
			$('#supplier_name').css('display','block');
			$('#supplier-name').css('display', 'none');
			$('#supplier_registered').val('0');
			M.Modal.getInstance($("#modal_supplier")).close();
			/* initPaymentDate(); */
		});

		$('#search_client_sundry').on('click', function(){
			$('#client_id').val({{config('common.sundry_company_id')}});
			$('#client_name').attr('readonly',false);
			$('#client_name').val('');
			$('#client_name').css('display','block');
			$('#client-name').css('display', 'none');
			$('#client_registered').val(0);
			M.Modal.getInstance($("#modal_client")).close();
			/* initPaymentDate(); */
		});

		$('#voter_id').on('change', function() {
			let users = @json($users);
			for(i=1;i<=Object.keys(users).length;i++) {
				if (users[i].id==$(this).val()) {
					var deptId = users[i].dept_id;
					break;
				}
			}
			$('#dept_id').val(deptId);
		})
		$('#voter_id').trigger('change');

		$('#supplier-registry-type').on('click', function() {
			if ($("#supplier-registry-type").prop("checked") == true) {
				$('#supplier_registry_type').val('1');
			} else {
				$('#supplier_registry_type').val('2');
			}
		});

		$('#client-registry-type').on('click', function() {
			if ($("#client-registry-type").prop("checked") == true) {
				$('#client_registry_type').val('1');
			} else {
				$('#client_registry_type').val('2');
			}
		});

		$('#order_amount').on('change', function() {
			if($('#order_amount').val()!='') {
				$('#purchases_price').val(addComma($('#order_amount').val()));
				calcProfit();
			}
		})
		$('#order_amount').trigger('change');

		$('#relevant_amount').on('change', function() {
			if($('#relevant_amount').val()!='') {
				$('#sales_price').val(addComma($('#relevant_amount').val()));
				calcProfit();
			}
		})
		$('#relevant_amount').trigger('change');

		function calcProfit() {
			if ($('#sales_price').val() && $('#purchases_price').val()) {
				var price = delComma($('#sales_price').val());
				var purchases = delComma($('#purchases_price').val());
				var profit = Number(price) - Number(purchases);
				var minimumMargin = {{config('common.gross_profit_minimum_margin')}}; 
				if ($.isNumeric(profit)) {
					var margin = profit / price * 100;
					margin = margin.toFixed(2);
					$('#gross_profit').val(addComma(profit));
					price!=0 ? $('#gross_profit_margin').val(margin) : $('#gross_profit_margin').val(0);
					if (margin<minimumMargin) {
						if($('.grossProfitCell').not('grossProfitAlert')) {
							$('.grossProfitCell').addClass('grossProfitAlert');
						}
					} else if ($('.grossProfitCell').hasClass('grossProfitAlert')) {
						$('.grossProfitCell').removeClass('grossProfitAlert');
					}
				} else {
					$('#gross_profit').val('');
					$('#gross_profit_margin').val('');
				}
			} 	else {
				$('#gross_profit').val('');
				$('#gross_profit_margin').val('');
			}
		}

		$('.approval-button').on('click', function() {
			var new_status = $(this).data('flow-status');
			$('#flow_status').val(new_status);

			$('.numeric').each(function() {
    			var num = delComma($(this).val());
				$(this).val(num);
			});

			if ($('input[name="supplier_chk_registered"]').prop("checked") == true) {
					$('#supplier_registered').val('0');
				} else {
					$('#supplier_registered').val('1');
				}
				
				if ($('input[name="client_chk_registered"]').prop("checked") == true) {
					$('#client_registered').val('0');
				} else {
					$('#client_registered').val('1');
				}

			$('#form').submit();
		});

		function setCompanyLink() {
			let companyId = $('#company-id').val();
			if (companyId != "") $('#company-link').attr("href", "{{url('/proj/companies')}}" + '/' + companyId + '/edit');
		}

		function searchProjects(url) {
			$('#modal-projects-result').html();
			$.ajax(url, {
					type: 'get',
					dataType: 'html',
					data: {
						project_id: $('#search_project_id').val(),
						subject: $('#search_subject').val(),
						company_name: $('#search_company_name').val(),
					}
				})
				.done(function(data) {
					$('#modal-projects-result').html(data);
					$('.page-link').on('click', function() {
						let apiUrl = $(this).attr('href');
						searchProjects(apiUrl);
						return false;
					});
					$('.btn-select').on('click', function() {
						$('#project_id').val($(this).parents('tr').find('.full_id').text());
						$('#project_detail_id').val($(this).parents('tr').find('.full_id').data('project_detail_id'));
						$('#project_subject').text($(this).parents('tr').find('.subject').text());
						$('#project_subject2').val($(this).parents('tr').find('.subject').text());
						$('#company_name').val($(this).parents('tr').find('.company_name').text());
						$('#client_name').val($(this).parents('tr').find('.company_name').text());
						$('#client-name').text($(this).parents('tr').find('.company_name').text());
						$('#client_id').val($(this).parents('tr').find('.company_name').data('company_id'));
						$('#client_pic').val($(this).parents('tr').find('.company_name').data('pic'));
						M.Modal.getInstance($("#modal_project")).close();
					});
				})
		}

		function searchSuppliers(url) {
			$('#modal-suppliers-result').html();
			$.ajax(url, {
				type:'get',
				dataType:'html',
				data: {
					company_id: $('#search_supplier_id').val(),
					company_name: $('#search_supplier_name').val(),
				}})
			.done(function(data) {
				$('#modal-suppliers-result').html(data);
				$('.page-link').on('click', function(){
					let apiUrl = $(this).attr('href');
					searchSuppliers(apiUrl);
					return false;
				});
				$('.btn-select').on('click', function(){
					$('#supplier_id').val($(this).parents('tr').find('.company_id').text());
					$('#supplier_name').val($(this).parents('tr').find('.company_name').text());
					$('#supplier-name').text($(this).parents('tr').find('.company_name').text());
					$('#supplier_pic').val($(this).parents('tr').find('.pic').text());
					let qualifiedInvoice = $(this).parents('tr').find('.company_id').data('qualified_invoice');

					if ($('#supplier_id').val() == {{config('common.sundry_company_id')}}) {
						$('#supplier_name').val('');
						$('#supplier_name').css('display','block');
						$('#supplier-name').css('display', 'none');
						$('#supplier_registered').val('0');
					} else {
						$('#supplier_name').css('display','none');
						$('#supplier-name').css('display', 'block');
						$('#supplier_registered').val('1');
					}
					M.Modal.getInstance($("#modal_supplier")).close();
					/* if (qualifiedInvoice!=0&&qualifiedInvoice!=1) {
						alert('選択した発注先は適格請求書発行事業者区分が登録されていませんので、\nインボイス開始時までに確認をお願いします。');
					} */
				});
			})
		}

		function searchClients(url) {
			$('#modal-clients-result').html();
			$.ajax(url, {
				type:'get',
				dataType:'html',
				data: {
					company_id: $('#search_client_id').val(),
					company_name: $('#search_client_name').val(),
				}})
			.done(function(data) {
				$('#modal-clients-result').html(data);
				$('.page-link').on('click', function(){
					let apiUrl = $(this).attr('href');
					searchClients(apiUrl);
					return false;
				});
				$('.btn-select').on('click', function(){
					$('#client_id').val($(this).parents('tr').find('.company_id').text());
					$('#client_name').val($(this).parents('tr').find('.company_name').text());
					$('#client-name').text($(this).parents('tr').find('.company_name').text());
					$('#client_pic').val($(this).parents('tr').find('.pic').text());
					if ($('#client_id').val() == {{config('common.sundry_company_id')}}) {
						$('#client_name').val('');
						$('#client_name').css('display','block');
						$('#client-name').css('display', 'none');
						$('#client_registered').val('0');
					} else {
						$('#client_name').css('display','none');
						$('#client-name').css('display', 'block');
						$('#client_registered').val('1');
					}
					M.Modal.getInstance($("#modal_client")).close();
				});
			})
		}

		function clearProjectSearch() {
			$('#search_project_id').val('');
			$('#search_subject').val('');
			$('#search_company_name').val('');
		}

		function clearSupplierSearch() {
			$('#search_supplier_id').val('');
			$('#search_supplier_name').val('');
		}
		function clearClientSearch() {
			$('#search_client_id').val('');
			$('#search_client_name').val('');
		}
	</script>
	<!--scripts end-->

</body>

</html>
<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>稟議書詳細 | プライムグループ社内システム</title>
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
		.control.approval ul li{
		}
		.control.approval ul li a {
			border-radius: 5px;
			width:80px;
			justify-content:center;
			align-items:center;
		}
		.control.approval ul li a.apply,
		.control.approval ul li a.modify,
		.control.approval ul li a.approve,
		.control.approval ul li a.decision {
  			background-color: #6bc240;
		}
		.control.approval ul li a.delete,
		.control.approval ul li a.cancel,
		.control.approval ul li a.canceldecision {
  			background-color: #F5667E;
		}
		.control.approval ul li a.regain,
		.control.approval ul li a.remand,
		.control.approval ul li a.reject {
  			background-color: orange;
		}
		.control.approval ul li a.share,
		.control.approval ul li a.confirmed {
			background-color: #659ae1;
		}
		.currentState {
			font-weight: normal;
			margin-left: auto;
			float:right;
		}
		.currentStatus {
			font-weight: bold;
			font-size: 100%;
			margin: 2px;
			color: #ffffff;
			background-color:#6bc240;
			padding:3px;
			border-radius:3px;
			width:80px;
			float:right;
			text-align:center;
		}
		.ordered,.confirmed {
			font-weight: bold;
			font-size: 100%;
			color: #ffffff;
			background-color:#7c90a2;
			padding:3px;
			border-radius:3px;
			width:80px;
			float:right;
			text-align:center;
			margin:2px;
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
	<script language="javascript" type="text/javascript">
		function OnDownloadClick() {
			alert('Excelファイルが一部破損しますので、修復してからお使いください。\n（Excelでファイルを開くと自動で修復します）\nすみません。');
			return false;
		}
	</script>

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
								@if(isset($search) && $search['type'] == 'approvals')
								<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.approval_search_type')[$search['sub_type']]}}</a>
								@endif
								<span class="breadcrumb">稟議書詳細</span>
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
					
					<!--control start-->
					<div class="control">
						<ul>
						<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/exportoutsource')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick2();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a></li>
						
						@role('system|officer|manager')
							@if (!empty($default->project_detail_id)&&!empty($default->decided_date))
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/0/exportorderofoutsource')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">注文書ダウンロード</a></li>
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/1/exportorderofoutsource')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">注文書(専用)ダウンロード</a></li>
							@endif
						@else
							@if ($user->id==$default->voter_id&&!empty($default->project_detail_id)&&!empty($default->decided_date))
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/0/exportorderofoutsource')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">注文書ダウンロード</a></li>
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/1/exportorderofoutsource')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">注文書(専用)ダウンロード</a></li>
							@endif
						@endrole
						@can('write')
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/duplicateoutsource')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">複製</a></li>
						@if ($default->parent_approval_id==''&&!empty($default->decided_date))
							<li><a href="#" class="waves-effect waves-light" id="approval-modify"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">修正稟議</a></li>
						@endif
						@if ($user->id==$default->voter_id&&!empty($default->project_detail_id)&&!empty($default->decided_date)&&$default->ordered===0)
							<li><a href="#" class="waves-effect waves-light" id="approval_order"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">発注</a></li>
						@endif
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

					<form id="form" method="post" action="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/updateoutsource')}}" enctype="multipart/form-data">
						@csrf
						@method('PUT')

						<!--itemWrap start-->
						<div class="itemWrap border">
							@php
								$currentStatus = isset($default->approvalState->current_status) 
								? config('common.flow_status')[$default->approvalState->current_status]
								: '未定義' ;
								$currentStatusColor = isset($default->approvalState->current_status)
								? config('common.flow_status_color')[$default->approvalState->current_status]
								: '';
							@endphp

							<div class="currentState">
								<label>現在ステータス：</label>
								@if ($default->approvalState->confirmed===1)
								<span class="confirmed">確認済</span>
								@endif
								@if ($default->ordered===1)
								<span class="ordered">発注済</span>
								@endif
								<span class="currentStatus" style="background-color:{{$currentStatusColor}}">{{$currentStatus}}</span>
							</div>

							<div class="title mb">基本情報</div>

							<!--item start-->
							<div class="item t5">
								<label>稟議No</label>
								@php
									$approvalNumber = $default->approval_code;
								@endphp
								<span>{{$approvalNumber}}</span>
								@isset($default->parent_approval_id)
									@php
										$approvalNumber = $default->approvalParent->approval_code;
									@endphp
									<p class="approvalParent">
									修正先稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalParent->year.'/'.$default->approvalParent->approval_number.'/editoutsource')}}">{{$approvalNumber}}</a>
									<input type="hidden" name="parent_approval_id" value="{{$default->parent_approval_id}}">
									</p>
								@endisset
								@isset($default->child_approval_id)
									@php
										$approvalNumber = $default->approvalChild->approval_code;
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
										@if ($user['retired']==0||$default->voter_id==$user['id'])
										<option value="{{$user['id']}}" @if(old('voter_id', $default->voter_id)==$user['id']) selected @endif>{{$user['name']}}</option>
										@endif
									@endforeach
								</select>
								@if ($errors->has('voter_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('voter_id') }}</strong>
								</span>
								@endif
								<label style="margin-left:50px">部門</label>
								<select id="dept_id" class="browser-default{{$errors->has('dept_id')?' is-invalid':''}}" name="dept_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($depts as $dept)
									@if ($dept->id!=4)
									<option value="{{$dept->id}}" @if(old('dept_id', $default->dept_id)==$dept->id) selected @endif>{{$dept->name}}</option>
									@endif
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

							@if ($default->application_registry==2)
								<!--item start-->
								<div class="item t5">
									<label>稟議区分</label>
									<select id="application_registry" class="browser-default{{$errors->has('application_registry')?' is-invalid':''}}" name="application_registry">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.application_registry') as $index => $value)
											<option value="{{$index}}" @if($default->application_registry==$index) selected @else disabled @endif>{{$value}}</option>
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

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">

							<div class="title">プロジェクト情報</div>

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
									<label for="orderPerson">コード</label>
									<div class="orderPersonWrap">
										<input placeholder="20P0001-01" type="text" class="short{{$errors->has('project_full_id')?' is-invalid':''}}" name="project_full_id" id="project_full_id" readonly tabindex="-1" value="{{old('project_full_id',isset($default->projectDetail->full_id) ? $default->projectDetail->full_id :'')}}">
										<input type="hidden" name="project_id" id="project_id" value="{{old('project_id', $default->projectDetail->project_id)}}">
										<input type="hidden" name="project_detail_number" id="project_detail_number" value="{{old('project_detail_number', $default->projectDetail->detail_number)}}">
										<input type="hidden" name="project_detail_id" id="project_detail_id" value="{{old('project_detail_id', $default->projectDetail->id)}}">
										<a id="project-link" href="a"><span id="project_subject">{{old('project_subject', $default->projectDetail->subject)}}</span></a>
									</div>
									<a href="" data-target="modal_project" class="waves-effect waves-light modal-trigger searchCode" id="search_project">検索</a>
									<input type="hidden" id="project_subject2" name="project_subject" value="{{old('project_subject', $default->projectDetail->subject)}}" }}>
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
							<div class="item t5 paddingHalf">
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
									<div class="toWrap orderPersonWrap">
										<input placeholder="取引先コード" type="text" class="short{{$errors->has('supplier_id')?' is-invalid':''}}" name="supplier_id" id="supplier_id" readonly tabindex="-1" value="{{old('supplier_id',sprintf('%05d', $default->approvalSupplier->company_id))}}">
									</div>
									<span id="supplier-name" style="display:{{$displaySpan}}">{{old('supplier_name',$default->approvalSupplier->supplier_name)}}</span>
									<input type="text" placeholder="発注先名を入力してください"  style="display:{{$display}}" name="supplier_name" id="supplier_name" class="long supplier_name{{$errors->has('supplier_name')?' is-invalid':''}}" value="{{old('supplier_name',$default->approvalSupplier->supplier_name)}}">
									<a href="" data-target="modal_supplier" class="waves-effect waves-light modal-trigger searchCode" style="width:48px">検索</a>
									@if ($errors->has('supplier_id'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('supplier_id') }}</strong>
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
										<input placeholder="2022-04-30" type="text" class="date-format {{$errors->has('supplier_end_date')?' is-invalid':''}}" name="supplier_end_date" value="{{old('supplier_end_date',$default->approvalSupplier->end_date)}}">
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
									<a href="javascript:void(0);" class="addDynamicRow">行を追加</a>
								</div>
							</div>
							<!--item end-->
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
										<input placeholder="取引先コード" type="text" class="short{{$errors->has('client_id')?' is-invalid':''}}" name="client_id" id="client_id" readonly tabindex="-1" value="{{old('client_id',sprintf('%05d', $default->approvalClient->client_id))}}">
									</div>
									<span id="client-name">{{old('client_name',$default->approvalClient->client_name)}}</span>
									<input type="text" placeholder="新規口座名を入力してください" style="display:none" name="client_name" class="client_name long {{$errors->has('client_name')?' is-invalid':''}}" id="client_name" value="{{old('client_name',$default->approvalClient->client_name)}}">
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
									<input placeholder="〇山〇子" id="client_pic" type="text" class="validate{{$errors->has('client_pic')?' is-invalid':''}}" name="client_pic" value="{{old('client_pic',$default->approvalClient->pic)}}">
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
									<input placeholder="" type="text" class="validate numeric {{$errors->has('relevant_amount')?' is-invalid':''}}" style="font-size:150%" name="relevant_amount" id="relevant_amount" value="{{old('relevant_amount',$default->approvalClient->relevant_amount)}}">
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
										<input placeholder="2022-04-01" type="text" class="date-format {{$errors->has('client_start_date')?' is-invalid':''}}" name="client_start_date" value="{{old('client_start_date',$default->approvalClient->start_date)}}">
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
										<input placeholder="2022-04-30" type="text" class="date-format {{$errors->has('client_end_date')?' is-invalid':''}}" name="client_end_date" value="{{old('client_end_date',$default->approvalClient->end_date)}}">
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
									<input placeholder="" type="text" class="validate numeric {{$errors->has('total_amount')?' is-invalid':''}}" style="font-size:150%" name="total_amount" id="total_amount" value="{{old('total_amount',$default->approvalClient->total_amount)}}">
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
								$count = (old('planned_deposit_date') !== null ) ? count(old('planned_deposit_date')) : count($dataset);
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
								<a href="javascript:void(0);" class="addDynamicRow">行を追加</a>
							</div>
							<!--item end-->

							</div>
							<!-- dynamicBlock end -->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">
							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf" style="width:80%">
								<div class="input-field">
									<label>合計・粗利</label>
									<table style="width:750px">
										<thead>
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
							
						<div class="itemWrap border"  id="wrokFlow">
							<div class="title mb">ワークフロー履歴</div>
							<div class="item itemFlex borderNone paddingHalf">
								<label></label>
								<table style="width:1000px">
									<thead>
										<th style="width:120px">ステータス</th>
										<th style="width:220px">日付</th>
										<th style="width:120px">担当者</th>
										<th>コメント</th>
									</thead>
									@foreach($default->approvalFlows as $flow)
									<tr>
										<td>{{config('common.flow_status')[$flow->flow_status]}}</td>
										<td>{{$flow->flow_time}}</td>
										<td>{{$flow->user->name}}</td>
										<td>{{$flow->flow_comment}}</td>
									</tr>
									@endforeach
								</table>
							</div>
						</div>
						<input type="hidden" id="flow_status" name="flow_status" value="0">
						<input type="hidden" class="flow_comment" name="flow_comment" value="">
						<input type="hidden" name="updated_at" value="{{$default->updated_at}}">
						<input type="hidden" name="tax_type" value="0">
						<input type="hidden" name="supplier_number" value="1">
						<input type="hidden" name="application_type" value="2">
						<input type="hidden" name="application_class" value="11">

					</form>
					<div class="control approval" style="display:flex;justify-content:center;align-items:center">
					@can('write')
						<ul>
							<li id="approval_flow_comment" class="flowArea"><input placeholder="コメント（50文字以内）" maxlength="50" type="text" id="flow_comment" name="flow_comment" style="border-bottom:solid 1px;padding:0px;width:300px"></li>
							<li id="approval_update" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.update')}}" class="approval-edit-button update waves-effect waves-light">更新</a></li>
							<li id="approval_apply" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.apply')}}" class="approval-flow-button apply waves-effect waves-light">申請</a></li>
							<li id="approval_modify" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.modify')}}" class="approval-flow-button modify waves-effect waves-light">修正申請</a></li>
							<li id="approval_delete" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.delete')}}" class="approval-delete-button delete waves-effect waves-light">削除</a></li>
							<li id="approval_regain" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.regain')}}" class="approval-flow-button required-comment regain waves-effect waves-light">取戻</a></li>
							<li id="approval_cancel" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.cancel')}}" class="approval-flow-button required-comment cancel waves-effect waves-light">取消</a></li>
							<li id="approval_approve" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.approve')}}" class="approval-flow-button approve waves-effect waves-light">承認</a></li>
							<li id="approval_decision" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.decision')}}" class="approval-flow-button decision waves-effect waves-light">決裁</a></li>
							<li id="approval_canceldecision" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.canceldecision')}}" class="approval-flow-button required-comment canceldecision waves-effect waves-light">決裁取消</a></li>
							<li id="approval_remand" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.remand')}}" class="approval-flow-button required-comment remand waves-effect waves-light">差戻</a></li>
							<li id="approval_reject" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.reject')}}" class="approval-flow-button required-comment reject waves-effect waves-light">却下</a></li>
							<li id="approval_share" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.share')}}" class="approval-flow-button share waves-effect waves-light">共有</a></li>
							<li id="approval_confirmed" class="flowArea"><a href="#" data-flow-status="{{config('const.approval.status.confirmed')}}" class="approval-confirm-button confirmed waves-effect waves-light">確認</a></li>
						</ul>
					@endcan
					</div>
					<!--control end-->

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
	<!--modal(受注先検索) end-->

	<form id="form-flow" method="post" action="{{url('/proj/approvals/flow')}}">
		@csrf
		@method('PATCH')
		<input type="hidden" id="approval_id" name="approval_id" value="{{$default->id}}">
		<input type="hidden" id="approval_flow_user" name="flow_user" value="{{auth()->user()->id}}">
		<input type="hidden" id="approval_flow_status" name="flow_status" value="">
		<input type="hidden" class="flow_comment" name="flow_comment" value="">
		<input type="hidden" name="updated_at" value="{{$default->updated_at}}">
	</form>

	<form id="form-approval-delete" method="post" action="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number)}}">
		@csrf
		@method('DELETE')
		<input type="hidden" class="flow_comment" name="flow_comment" value="">
		<input type="hidden" name="updated_at" value="{{$default->updated_at}}">
	</form>
	<form id="form-approval-confirm" method="post" action="{{url('/proj/approvals/confirm')}}">
		@csrf
		@method('PATCH')
		<input type="hidden" class="flow_comment" name="flow_comment" value="">
		<input type="hidden" name="updated_at" value="{{$default->updated_at}}">
		<input type="hidden" name="approval_id" value="{{$default->id}}">
	</form>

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
			setProjectLink();

			$('.entry').each(function() {
				/* var id = $(this).attr('id');
				var val = $(this).val();
				alert(id+val); */
    			$(this).prop('readOnly', true);
    			$(this).prop('disabled', true);
			});

			if ($('#supplier_id').val()=={{config('common.sundry_company_id')}}) {
				$('#supplier-name').css('display', 'none');
				$('#supplier_name').css('display', 'block');
			}
			if ($('#client_id').val()=={{config('common.sundry_company_id')}}) {
				$('#client-name').css('display', 'none');
				$('#client_name').css('display', 'block');
			}

			$loginUserId = {{auth()->user()->id}};
			$currentUserId = {{$default->approvalState->current_user_id}};
			$currentStatus = {{$default->approvalState->current_status}};
			$decidedUserId = @json($default->decided_user_id);
			$nextStatus = {{$default->approvalState->next_status}};
			$nextUserId = {{$default->approvalState->next_user_id}};
			$isApplied = {{$default->approvalState->applied}};
			$isOrdered = {{$default->ordered}};
			$isConfirmed = {{$default->approvalState->confirmed}};
			$shareState = {{$shareState}};
			$roleName = @json(auth()->user()->roles[0]->name);

			$('.flowArea').css('display', 'none');
			
			if ({{$registryType}}==1) {
				if ($shareState==1) {
					$('#approval_flow_comment').css('display', 'block');
					$('#approval_share').css('display', 'block');
				} else {
					if ($loginUserId == $nextUserId) {
						switch($nextStatus) {
							case {{config('const.approval.status.approve')}}:
								$('#approval_flow_comment').css('display', 'block');
								$('#approval_approve').css('display', 'block');
								$('#approval_remand').css('display', 'block');
								$('#approval_reject').css('display', 'block');
								break;
							case {{config('const.approval.status.decision')}}:
								$('#approval_flow_comment').css('display', 'block');
								$('#approval_decision').css('display', 'block');
								$('#approval_remand').css('display', 'block');
								$('#approval_reject').css('display', 'block');
								break;
							default:
						}
					}
					if ($loginUserId == {{$default->voter_id}}) {
						switch($nextStatus) {
							case {{config('const.approval.status.approve')}}:
							case {{config('const.approval.status.decision')}}:
								$('#approval_flow_comment').css('display', 'block');
								$('#approval_regain').css('display', 'block');
								break;
							default:
						}
						switch($currentStatus) {
							case {{config('const.approval.status.register')}}:
							case {{config('const.approval.status.update')}}:
								$('#approval_flow_comment').css('display', 'block');
								if ({{$default->application_registry}}==1) {
									$('#approval_apply').css('display', 'block');
								} else {
									$('#approval_modify').css('display', 'block');
								}
								$('#approval_update').css('display', 'block');
								if ($isApplied||{{$default->application_registry}}!=1) {
									$('#approval_cancel').css('display', 'block');
								}
								break;

							case {{config('const.approval.status.regain')}}:
							case {{config('const.approval.status.remand')}}:
								$('#approval_flow_comment').css('display', 'block');
								$('#approval_update').css('display', 'block');
								$('#approval_cancel').css('display', 'block');
								break;
							case {{config('const.approval.status.share')}}:
							case {{config('const.approval.status.reject')}}:
								if (!$isConfirmed&&$nextStatus==0) {
									$('#approval_confirmed').css('display', 'block');
								}
								break;
							default:
						}

						if (!$isApplied&&{{$default->application_registry}}==1) {
							if ($.inArray($currentStatus,[{{config('const.approval.status.register')}},{{config('const.approval.status.update')}}])!==-1) {
								$('#approval_delete').css('display', 'block');
							}
						}
					}

					if (!$isApplied&&$loginUserId==$currentUserId) {
						$('#approval_flow_comment').css('display', 'block');
						$('#approval_update').css('display', 'block');
						$('#approval_delete').css('display', 'block');
					}
				}
				if ($decidedUserId!=null) {
					if ($loginUserId==$decidedUserId||$roleName=='system') {
						$('#approval_flow_comment').css('display', 'block');
						$('#approval_canceldecision').css('display', 'block');
					}
				}
			} else {
				$('#approval_flow_comment').css('display', 'block');
				$('#approval_update').css('display', 'block');
			}	
		});

		$('#search_clients').on('click', function() {
			let url = "{{url('/api/proj/clients')}}";
			searchClients(url);
		});

		$('#search_projects').on('click', function() {
			let url = "{{url('/api/proj/projects')}}";
			searchProjects(url);
		});

		$('#search_suppliers').on('click', function(){
			let url="{{url('/api/proj/suppliers')}}";
			searchSuppliers(url);
		});
		
		$('#search_supplier_sundry').on('click', function(){
			$('#supplier_id').val({{config('common.sundry_company_id')}});
			$('#supplier_name').attr('readonly',false);
			$('#supplier_name').val('');
			$('#supplier_name').css('display','block');
			$('#supplier-name').css('display', 'none');
			M.Modal.getInstance($("#modal_supplier")).close();
			/* initPaymentDate(); */
		});

		$('#search_client_sundry').on('click', function(){
			$('#client_id').val({{config('common.sundry_company_id')}});
			$('#client_name').attr('readonly',false);
			$('#client_name').val('');
			$('#client_name').css('display','block');
			$('#client-name').css('display', 'none');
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
		});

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
			$('#purchases_price').val(addComma($('#order_amount').val()));
			calcProfit();
		})
		$('#order_amount').trigger('change');


		$('#relevant_amount').on('change', function() {
			$('#sales_price').val(addComma($('#relevant_amount').val()));
			calcProfit();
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

		function setProjectLink() {
			let projectId = $('#project_id').val();
			let projectDetailNumber = $('#project_detail_number').val();

			if (projectId != "") $('#project-link').attr("href", "{{url('/proj/projects')}}" + '/' + projectId + '/' + projectDetailNumber +'/edit');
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
						$('#project_detail_number').val($(this).parents('tr').find('.full_id').data('detail_number'));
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
					if ($('#supplier_id').val() == {{config('common.sundry_company_id')}}) {
						$('#supplier_name').val('');
						$('#supplier_name').css('display','block');
						$('#supplier-name').css('display', 'none');
					} else {
						$('#supplier_name').css('display','none');
						$('#supplier-name').css('display', 'block');
					}
					M.Modal.getInstance($("#modal_supplier")).close();
					initPaymentDate();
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
					} else {
						$('#client_name').css('display','none');
						$('#client-name').css('display', 'block');
					}
					M.Modal.getInstance($("#modal_client")).close();
					initPaymentDate();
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

		$('.approval-edit-button').on('click', function() {
			if (confirm('【'+$(this).text()+'】　'+'してよろしいですか？')) {
				
				var new_status = $(this).data('flow-status');
				$('#flow_status').val(new_status);

				$('.flow_comment').val($('#flow_comment').val());
				$(this).prop('disabled', true);
				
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
			}

		});

		$('.approval-flow-button').on('click', function() {
			if ($(this).hasClass('required-comment')&&$.trim($('#flow_comment').val())=='') {
				alert('コメント欄に理由を入力してください。');
			} else if (confirm('【'+$(this).text()+'】　'+'してよろしいですか？')) {
				var new_status = $(this).data('flow-status');
				$('#approval_flow_status').val(new_status);
				$('.flow_comment').val($('#flow_comment').val());
				$(this).prop('disabled', true);
				
				$('#form-flow').submit();
			}
		});
		$('#approval_delete').on('click', function() {
			if (confirm('【'+$(this).text()+'】　'+'してよろしいですか？')) {
				$('.flow_comment').val($('#flow_comment').val());
				$(this).prop('disabled', true);
				
				$('#form-approval-delete').submit();
			}
		});
		$('#approval_confirmed').on('click', function() {
			if (confirm('【'+$(this).text()+'】　'+'にしてよろしいですか？')) {
				$('.flow_comment').val($('#flow_comment').val());
				$(this).prop('disabled', true);
				
				$('#form-approval-confirm').submit();
			}
		});

		$('#approval-modify').on('click', function() {
			if (confirm('修正稟議を作成してよろしいですか？\n\n※注意※\n\n・次の画面で登録すると決裁済は取り消されます。\n・発注済みの場合は、プロジェクト発注データが削除され未発注となります。')) {
				window.location.href = '{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/modifyoutsource')}}';
				return true;
			}
		});

		$('#approval_order').on('click', function() {
			if (confirm('プロジェクト管理の発注データに追加してよろしいですか？')) {
				window.location.href = '{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/order')}}';
				return true;
			}
		});

	</script>
	<!--scripts end-->

</body>

</html>
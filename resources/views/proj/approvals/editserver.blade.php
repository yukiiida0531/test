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
		.dynamicTable {
			counter-reset: itemNumber 0;
		}
		.numberingItem::after {
			counter-increment: itemNumber 1;
			content: "（"counter(itemNumber)"）";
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
			min-width:80px;
			padding:3px;
			padding-left:6px;
			padding-right:6px;
			border-radius:3px;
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
		.title {
			margin-bottom:20px;
		}
		.domain {
			font-family: "游ゴシック体", YuGothic, "游ゴシック", "Yu Gothic", "メイリオ", sans-serif;
  			font-weight: 600;
			font-size: 120% !important;
		}
		.radioBox label{
			margin-right:0px !important;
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
		.flowTable {
			font-size:14px;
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
		p.approvalNext {
			margin:0 0 0 auto;
			float:right;
			color:#7c90a2;
			font-weight: 800;
		}
		p.approvalParent+p.approvalNext,p.approvalChild+p.approvalNext {
			margin:auto 0 0 20px;
			float:left;
			color:#7c90a2;
		}
		.subject {
			max-width: 500px;
			-webkit-box-flex: 1;
			-ms-flex-positive: 1;
			flex-grow: 1
		}
		.rowAdd,.rowDelete {
			max-width:16px;
			width:auto;
			height:auto;
			vertical-align:middle;
		}
		.addDynamicRow,.deleteDynamicRow {
			max-width:100%;
			width:auto;
			height:auto;
			white-space:nowrap;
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
								@if(isset($search) && $search['type'] == 'approvals')
									@if($search['type']==$search['sub_type'])
										<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.approval_search_type')[$search['sub_type']]}}</a>
									@else
										<a href="{{url('/proj/'.$search['type'].'/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.approval_server_search_type')[$search['sub_type']]}}</a>
									@endif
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
							<li><span>稟議書（レンタルサーバー関連）</span></li>
							@if ($default->decided_date)
							<li><a href="{{url('/proj/approvals/server/'.$default->year.'/'.$default->approval_number.'/serveredit')}}">お知らせメール</a></li>
							@endif
							</ul>
					</div>
					<!--tab end-->

					<!--control start-->
					<div class="control">
						<ul>
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/exportserver')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a></li>
						@can('write')
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/duplicateserver')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">複製</a></li>
						@if ($default->parent_approval_id==''&&!empty($default->decided_date))
							<li><a href="#" class="waves-effect waves-light" id="approval-modify"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">修正稟議</a></li>
							@isset($default->approvalServerInfo->next_approval_id)
							@else
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/duplicateserverupdate')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">更新稟議</a></li>
							@endisset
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

					<form id="form" method="post" action="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/updateserver')}}" enctype="multipart/form-data">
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
								@if (isset($default->approvalServerInfo->next_approval_id))
								<span class="confirmed">更新稟議作成済</span>
								@endif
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
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalParent->year.'/'.$default->approvalParent->approval_number.'/editserver')}}">{{$approvalNumber}}</a>
									<input type="hidden" name="parent_approval_id" value="{{$default->parent_approval_id}}">
									</p>
								@endisset
								@isset($default->child_approval_id)
									@php
										$approvalNumber = $default->approvalChild->approval_code;
									@endphp
									<p class="approvalChild">
									修正元稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalChild->year.'/'.$default->approvalChild->approval_number.'/editserver')}}">{{$approvalNumber}}</a>
									<input type="hidden" name="child_approval_id" value="{{$default->child_approval_id}}">
									</p>
								@endisset
								@isset($default->approvalServerInfo->next_approval_id)
									@php
										$nextApprovalNumber = $default->approvalServerInfo->approvalNext->approval_code;
									@endphp
									<p class="approvalNext">
									更新稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalServerInfo->approvalNext->year.'/'.$default->approvalServerInfo->approvalNext->approval_number.'/editserver')}}">{{$nextApprovalNumber}}</a>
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
								<label>　　部門</label>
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
									<option value="4" selected>レンタルサーバー関連</option>
								</select>
								@if ($errors->has('application_type'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('application_type') }}</strong>
								</span>
								@endif
							</div>
-->
							<!--item end-->

							<!--item start-->
							<div class="item t5 input-field">
								<label class="long">申請区分</label>
								<select id="application_class" class="browser-default{{$errors->has('application_class')?' is-invalid':''}}" name="application_class">
									<option value="" disabled>選択してください。</option>
									<option value="10" @if(old('application_class', $default->application_class)==10) selected @endif>仕入</option>
									<option value="33" @if(old('application_class', $default->application_class)==33) selected @endif>通信費</option>
								</select>
								@if ($errors->has('application_class'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('application_class') }}</strong>
								</span>
								@endif
<!--
								<label><span class="attention" style="margin-left:20px">※社用の場合は、「通信費」を選択。</span></label>
-->
								</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>稟議区分</label>
								<select id="application_registry" class="browser-default{{$errors->has('application_registry')?' is-invalid':''}}" name="application_registry">
									<option value="" disabled selected>選択してください。</option>
									@foreach(config('common.application_registry') as $index => $value)
									<option value="{{$index}}" @if(old('application_registry', $default->application_registry)==$index) selected @else disabled @endif>{{$value}}</option>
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
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('modification_date')?' is-invalid':''}}" name="modification_date" id="modification_date" value="{{old('modification_date', $ymd)}}">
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

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">

							<div class="title">申請内容</div>

							<!--item start-->
							<div class="item t5" id="projectInfo">
								<div class="input-field">
									<label for="orderPerson">コード</label>
									<div class="orderPersonWrap">
									@php
										$project_full_id = "";
										if (null !== old('project_full_id')) $project_full_id = old('project_full_id');
										else if (isset($default->projectDetail->full_id)) $project_full_id = $default->projectDetail->full_id;
										$project_id = "";
										if (null !== old('project_id')) $project_id = old('project_id');
										else if (isset($default->projectDetail->project_id)) $project_id = $default->projectDetail->project_id;
										if (!isset($project_id)) $project_full_id = '';
									@endphp
										<input placeholder="20P0001-01" type="text" class="short{{$errors->has('project_full_id')?' is-invalid':''}}" name="project_full_id" id="project_full_id" readonly tabindex="-1" value="{{$project_full_id}}">
										<input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
										<input type="hidden" name="project_detail_number" id="project_detail_number" value="{{old('project_detail_number', $default->projectDetail->detail_number)}}">
										<input type="hidden" name="project_detail_id" id="project_detail_id" value="{{old('project_detail_id', $default->projectDetail->id)}}">
										<a id="project-link" href="a"><span id="project_subject">{{old('project_subject', $default->projectDetail->subject)}}</span></a>
									</div>
									<a href="" data-target="modal_project" class="waves-effect waves-light modal-trigger searchCode" id="search_project">検索</a>
									<input type="hidden" id="project_subject2" name="project_subject" value="{{old('project_subject', $default->projectDetail->subject)}}" }}>
									@if ($errors->has('project_id'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('project_full_id')}}</strong>
										</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label>件名</label>
									<input placeholder="〇〇サービス契約" id="subject" type="text" class="validate subject" name="subject" value="{{old('subject', $default->subject)}}">
									@if ($errors->has('subject'))
									<span class="invalid-feedback" role="alert">
										<strong>{{$errors->first('subject')}}</strong>
									</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<div class="item t5">
								<label>契約区分</label>
								<select id="contract_registry" class="browser-default{{$errors->has('contract_registry')?' is-invalid':''}}" name="contract_registry">
								<option value="" disabled selected>選択してください</option>

									@foreach(config('common.contract_registry') as $index => $value)
									<option value="{{$index}}" @if(old('contract_registry', $default->contract_registry)==$index) selected @endif>{{$value}}</option>
									@endforeach
								</select>
								@if ($errors->has('contract_registry'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('contract_registry') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">

							<div class="title">受注内容</div>

							<!--item start-->
							<div class="item t5 dynamicHide">
								<div class="input-field">
									<label for="orderPerson">受注先</label>
									<div class="orderPersonWrap">
										<input placeholder="取引先コード" type="text" class="short{{$errors->has('client_id')?' is-invalid':''}}" name="client_id" id="client_id" readonly tabindex="-1" value="{{old('client_id',sprintf('%05d', $default->projectDetail->project->company->id))}}" tabindex="-1">
									</div>
									<span id="client-name">{{old('client_name',$default->projectDetail->project->company->name)}}</span>
									<input type="text" placeholder="新規口座名を入力してください" style="display:none" name="client_name" class="client_name long {{$errors->has('client_name')?' is-invalid':''}}" id="client_name" value="{{old('client_name',$default->projectDetail->project->company->name)}}">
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
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5 dynamicHide">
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
							<div class="item t5 dynamicHide">
								<div class="input-field">
									<label for="customer_name">エンドユーザー名</label>
									<input placeholder="株式会社○○○○" id="customer_name" type="text" class="long validate{{$errors->has('customer_name')?' is-invalid':''}}" name="customer_name" value="{{old('customer_name',$default->approvalclient->customer_name)}}">
									@if ($errors->has('customer_name'))
										<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('customer_name') }}</strong>
										</span>
									@endif
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<div class="input-field">
									<label for="domain">ドメイン</label>
									<input placeholder="xxxx.com" id="domain" type="text" class="domain long validate{{$errors->has('domain')?' is-invalid':''}}" name="domain" value="{{old('domain',$default->approvalclient->domain)}}">
									@if ($errors->has('domain'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('domain') }}</strong>
									</span>
									@endif
									<div class="radioBox">
										<label>
											<input class="with-gap{{$errors->has('domain_confirmed')?' is-invalid':''}}" name="domain_confirmed" type="radio" value="1" @if(old('domain_confirmed', $default->approvalclient->domain_confirmed)==1) checked @endif />
											<span>確定</span>
										</label>
										<label>
											<input class="with-gap{{$errors->has('domain_confirmed')?' is-invalid':''}}" name="domain_confirmed" type="radio" value="2" @if(old('domain_confirmed', $default->approvalclient->domain_confirmed)==2) checked @endif />
											<span>暫定</span>
										</label>
									</div>
									@if ($errors->has('domain_confirmed'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('domain_confirmed') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->
							</div>
							<!--item end-->


						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<!-- dynamicBlock Start -->
						<div class="dynamicBlock">

							<!--dynamicTable-->
							<div class="dynamicTable">
							@php
								$dataset = $suppliers;
								$count = (old('service_confirmed') !== null ) ? count(old('service_confirmed')) : count($dataset);
							@endphp
							@for($index=1; $index<=$count; $index++)

								<!--dynamicRow Start-->
								<div class="dynamicRow">

									<div class="itemWrap border paddingHalf">

										<div class="title numberingItem">申込内容</div>

										<!--item start-->
										<div class="item t5">
											<label>確定区分</label>
											@php
												$service_confirmed = "";
												if (isset(old('service_confirmed')[$index-1])) $service_confirmed = old('service_confirmed')[$index-1];
												else if (isset($dataset[$index-1])) $service_confirmed = $dataset[$index-1]->service_confirmed;
											@endphp
											<select class="browser-default{{$errors->has('service_confirmed.'.($index-1))?' is-invalid':''}}" name="service_confirmed[]" id="service_confirmed{{$index}}">
												<option value="" selected>選択してください。</option>
												@foreach(config('common.confirmed_state') as $key => $name)
												<option value="{{$key}}" @if($service_confirmed==$key) selected @endif>{{$name}}</option>
												@endforeach
											</select>
											
											@if ($errors->has('service_confirmed.'.($index-1)))
												<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('service_confirmed.'.($index-1)) }}</strong>
												</span>
											@endif
										</div>

										<!--item start-->
										<div class="item t5">
											<div class="input-field">
												<label>サービス種類</label>
												@php
													$service_class = "";
													if (isset(old('service_class')[$index-1])) $service_class = old('service_class')[$index-1];
													else if (isset($dataset[$index-1])) $service_class = $dataset[$index-1]->service_class;
													$service_class_others = "";
													if (isset(old('service_class_others')[$index-1])) $service_class_others = old('service_class_others')[$index-1];
													else if (isset($dataset[$index-1])) $service_class_others = $dataset[$index-1]->service_class_others;
												@endphp
												<select class="browser-default service_class{{$errors->has('service_class.'.($index-1))?' is-invalid':''}}" name="service_class[]" id="service_class{{$index}}">
												<option value="" selected>選択してください。</option>
												@foreach(config('common.service_class') as $key => $name)
													<option value="{{$key}}" @if($service_class==$key) selected @endif>{{$name}}</option>
												@endforeach
												</select>
												<span class="others" style="padding-left:10px;display:none" >
													<input placeholder="内容を入力してください" id="service_class_others{{$index}}" type="text" class="service_class_others{{$errors->has('service_class_others.'.($index-1))?' is-invalid':''}}" name="service_class_others[]" value="{{$service_class_others}}">
												</span>
												@if ($errors->has('service_class.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('service_class.'.($index-1)) }}</strong>
													</span>
												@endif
												@if ($errors->has('service_class_others.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('service_class_others.'.($index-1)) }}</strong>
													</span>
												@endif
											</div>
										</div>

										<!--item start-->
										<div class="item t5">
											<div class="input-field">
												<label for="orderPerson">管理会社</label>
												@php
													$supplier_id = "";
													if (isset(old('supplier_id')[$index-1])) $supplier_id = old('supplier_id')[$index-1];
													else if (isset($dataset[$index-1])) $supplier_id = sprintf('%05d', $dataset[$index-1]->company_id);
													
													$supplier_name = "";
													if (isset(old('supplier_name')[$index-1])) {
															$supplier_name = old('supplier_name')[$index-1];
													} else if (isset($dataset[$index-1])) {
														if ($dataset[$index-1]->company_id==0) {
															$supplier_name = $dataset[$index-1]->supplier_name;
														}	else {
															$supplier_name = $dataset[$index-1]->company->name;
														}
													}							
													$display = $supplier_id == config('common.sundry_company_id') ? 'block' : 'none'; 
													$displaySpan = $display == 'block' ? 'none' : 'block';
												@endphp
									
												<div class="orderPersonWrap">
													<input placeholder="取引先コード" type="text" class="short{{$errors->has('supplier_id.'.($index-1))?' is-invalid':''}}" name="supplier_id[]" id="supplier_id{{$index}}" readonly tabindex="-1" value="{{$supplier_id}}">
												</div>
												<span class="supplier-name" id="supplier-name{{$index}}" style="display:{{$displaySpan}}" >{{$supplier_name}}</span>
												<input type="text" placeholder="管理会社名を入力してください"  name="supplier_name[]" style="display:{{$display}}" class="long supplier_name{{$errors->has('supplier_name.'.($index-1))?' is-invalid':''}}" id="supplier_name{{$index}}" value="{{$supplier_name}}">
												<a href="" data-target="modal_supplier" class="waves-effect waves-light modal-trigger modal_supplier searchCode" style="width:48px">検索</a>
												@if ($errors->has('supplier_name.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('supplier_name.'.($index-1))}}</strong>
													</span>
												@endif
											</div>
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item t5">
											<label>支払方法</label>
											@php
												$payment_method = "";
												if (isset(old('payment_method')[$index-1])) $payment_method = old('payment_method')[$index-1];
												else if (isset($dataset[$index-1])) $payment_method = $dataset[$index-1]->payment_method;
											@endphp
											<select class="browser-default payment_method {{$errors->has('payment_method.'.($index-1))?' is-invalid':''}}" name="payment_method[]" id="payment_method{{$index}}">
											<option value="" selected>選択してください。</option>
											@foreach(config('common.payment_method_simple') as $key => $name)
												<option value="{{$key}}" @if($payment_method==$key) selected @endif>{{$name}}</option>
											@endforeach
											</select>
											
											@if ($errors->has('payment_method.'.($index-1)))
												<span class="invalid-feedback" role="alert"0>
												<strong>{{ $errors->first('payment_method.'.($index-1)) }}</strong>
												</span>
											@endif
										</div>

										<!--item start-->
										@isset($nextTax)
											<div class="item t5">
												<label>消費税率</label>
												@php
													$tax_type = 0;
													$tax_rate = "";
													if (isset(old('tax_rate')[$index-1])) $tax_rate = old('tax_rate')[$index-1];
													else if (isset($dataset[$index-1])) $tax_rate = $dataset[$index-1]->tax_rate;
												@endphp
												<select class="browser-default tax_rate {{$errors->has('tax_rate.'.($index-1))?' is-invalid':''}}" name="tax_rate[]" id="tax_rate{{$index}}">
												<option value="{{$currentTax->rate*100}}" @if($tax_rate==$currentTax->rate*100) selected @endif>{{$currentTax->rate*100}}％</option>
												<option value="{{$nextTax->rate*100}}" @if($tax_rate==$nextTax->rate*100) selected @endif>{{$nextTax->rate*100}}％</option>
												</select>
												
												@if ($errors->has('tax_rate.'.($index-1)))
													<span class="invalid-feedback" role="alert"0>
													<strong>{{ $errors->first('tax_rate.'.($index-1)) }}</strong>
													</span>
												@endif
											</div>
										@else
											@php
											$tax_type = 1;
											$tax_rate = $currentTax->rate*100;
											@endphp
											<input type="hidden" class="tax_rate" name="tax_rate[]" id="tax_rate{{$index}}" value="{{$tax_rate}}">
										@endisset
										@php
											$tax_type = "";
											if (isset(old('tax_type')[$index-1])) $tax_type = old('tax_type')[$index-1];
											else if (isset($dataset[$index-1])) $tax_type = $dataset[$index-1]->tax_type;
										@endphp
										<input type="hidden" class="tax_type" name="tax_type[]" id="tax_type{{$index}}" value="{{$tax_type}}">
										<!--item end-->

										<!--item start-->
										<div class="item t5">
											<div class="input-field">
												<label>支払金額</label>
												@php
													$payment_amount = "";
													if (isset(old('payment_amount')[$index-1])) $payment_amount = old('payment_amount')[$index-1];
													else if (isset($dataset[$index-1])) $payment_amount = $dataset[$index-1]->price_without_tax;

													$payment_amount_with_tax = "";
													if (isset(old('payment_amount_with_tax')[$index-1])) $payment_amount_with_tax = old('payment_amount_with_tax')[$index-1];
													else if (isset($dataset[$index-1])) $payment_amount_with_tax = $dataset[$index-1]->price_with_tax;
												@endphp
												<input type="text" name="payment_amount[]" class="payment_amount {{$errors->has('payment_amount.'.($index-1))?' is-invalid':''}} numeric" id="payment_amount{{$index}}" value="{{$payment_amount}}">
												<span class="unit paymentAmountUnit">円<span class="taxLabel">（税別）</span></span>
												@if ($errors->has('payment_amount.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('payment_amount.'.($index-1)) }}</strong>
													</span>
												@endif
												<input type="text" name="payment_amount_with_tax[]" class="payment_amount_with_tax {{$errors->has('payment_amount_with_tax.'.($index-1))?' is-invalid':''}} numeric" id="payment_amount_with_tax{{$index}}" value="{{$payment_amount_with_tax}}">
												<span class="unit paymentAmountUnit">円<span class="taxLabel">（税込）</span></span>
												@if ($errors->has('payment_amount_with_tax.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('payment_amount_with_tax.'.($index-1)) }}</strong>
													</span>
												@endif
												<label><span class="attention paymentComment">※税別か税込のどちらかを入力してください。</span></label>
											</div>
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item t5">
											<label>支払予定日</label>
											@php
												$payment_date = "";
												if (isset(old('payment_date')[$index-1])) $payment_date = old('payment_date')[$index-1];
												else if (isset($dataset[$index-1])) $payment_date = $dataset[$index-1]->payment_date;
											@endphp
											<div class="pickerBox paymentDate">
												<div class="pickerBoxWrap">
													<input type="text" placeholder="2022-04-01" name="payment_date[]" class="payment_date date-format {{$errors->has('payment_date.'.($index-1))?' is-invalid':''}}" id="payment_date{{$index}}" value="{{$payment_date}}">
													<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												</div>
											</div>
											@if ($errors->has('payment_date.'.($index-1)))
												<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('payment_date.'.($index-1)) }}</strong>
												</span>
											@endif
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item t5 dynamicHide">
											<div class="input-field">
												<label>売上金額</label>
												@php
													$sales_amount = "";
													if (isset(old('sales_amount')[$index-1])) $sales_amount = old('sales_amount')[$index-1];
													else if (isset($dataset[$index-1])) $sales_amount = $dataset[$index-1]->sales_amount;
												@endphp
												<input type="text" name="sales_amount[]" class="sales_amount {{$errors->has('sales_amount.'.($index-1))?' is-invalid':''}} numeric" id="sales_amount{{$index}}" value="{{$sales_amount}}">
												<span class="unit">円</span><span class="taxLabel">（税別）</span>
												
												@if ($errors->has('sales_amount.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('sales_amount.'.($index-1)) }}</strong>
													</span>
												@endif
											</div>
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item t5 dynamicHide">
											<label>入金予定日</label>
											@php
												$planned_deposit_date = "";
												if (isset(old('planned_deposit_date')[$index-1])) $planned_deposit_date = old('planned_deposit_date')[$index-1];
												else if (isset($dataset[$index-1])) $planned_deposit_date = $dataset[$index-1]->planned_deposit_date;
											@endphp
											<div class="pickerBox">
												<div class="pickerBoxWrap">
													<input type="text" placeholder="2022-04-01" name="planned_deposit_date[]" class="planned_deposit_date date-format {{$errors->has('planned_deposit_date.'.($index-1))?' is-invalid':''}}" id="planned_deposit_date{{$index}}" value="{{$planned_deposit_date}}">
													<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												</div>
											</div>
											@if ($errors->has('planned_deposit_date.'.($index-1)))
												<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('planned_deposit_date.'.($index-1)) }}</strong>
												</span>
											@endif
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item t5">
											<label>契約期間</label>
											@php
												$term_start_date = "";
												if (isset(old('term_start_date')[$index-1])) $term_start_date = old('term_start_date')[$index-1];
												else if (isset($dataset[$index-1])) $term_start_date = $dataset[$index-1]->term_start_date;
											@endphp
											<div class="pickerBox">
												<div class="pickerBoxWrap">
													<input type="text" placeholder="2022-04-01" name="term_start_date[]" class="term_start_date date-format {{$errors->has('term_start_date.'.($index-1))?' is-invalid':''}}" id="term_start_date{{$index}}" value="{{$term_start_date}}">
													<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												</div>
											</div>
											@if ($errors->has('term_start_date.'.($index-1)))
												<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('term_start_date.'.($index-1)) }}</strong>
												</span>
											@endif
											<span>～</span>
											@php
												$term_end_date = "";
												if (isset(old('term_end_date')[$index-1])) $term_end_date = old('term_end_date')[$index-1];
												else if (isset($dataset[$index-1])) $term_end_date = $dataset[$index-1]->term_end_date;
											@endphp
											<div class="pickerBox">
												<div class="pickerBoxWrap">
													<input type="text" placeholder="2023-03-31" name="term_end_date[]" class="term_end_date date-format {{$errors->has('term_end_date.'.($index-1))?' is-invalid':''}}" id="term_end_date{{$index}}" value="{{$term_end_date}}">
													<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
												</div>
											</div>
											@if ($errors->has('term_end_date.'.($index-1)))
												<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('term_end_date.'.($index-1)) }}</strong>
												</span>
											@endif
										</div>
										<!--item end-->

										<!--item start-->
										<div class="item t5">
											<label></label>
											<input type="hidden" name="supplier_number[]" id="supplier_number{{$index}}" value="{{$index}}">
											<a href="javascript:void(0);" class="deleteDynamicRow" tabindex="-1"><img class="rowDelete" src="{{asset('img/icon_delete_line.svg')}}" alt="">申込内容を削除</a>
										</div>
										<!--item end-->

										</div>
									<!--itemWrap end-->

								</div>
								<!-- dynamicRow End -->
							@endfor
							</div>
							<!-- dynamicTable End -->

							<!--item start-->
							<div class="item t5">
								<label></label>
								<a href="javascript:void(0);" class="addDynamicRow" data-max_line="8"><img class="rowAdd" src="{{asset('img/icon_plus.svg')}}" alt="">申込内容を追加</a>
							</div>
							<!--item end-->
						</div>
						<!-- dynamicBlock End -->

						<!--itemWrap start-->
						<div class="itemWrap borderNone paddingHalf">
							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf" style="width:80%">
								<div class="input-field">
									<label>合計・粗利</label>
									<table style="width:750px">
										<thead>
										<th style="background-color:#f0f0f0">支払合計<span class="fixedTaxLabel">（税別）</span></th>
										<th style="background-color:#f0f0f0">売上合計<span class="fixedTaxLabel">（税別）</span></th>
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
											<td nowrap style="padding-right:20px" class="grossProfitCell">
												<input placeholder="" name="gross_profit" id="gross_profit" type="text" class="numeric grossProfit" readonly tabindex="-1" value="{{old('gross_profit')}}">円
											</td>
											<td nowrap style="padding-right:20px">
												<input placeholder="" name="gross_profit_margin" id="gross_profit_margin" type="text" class="numeric short  grossProfit" readonly tabindex="-1" value="{{old('gross_profit_margin')}}">％
											</td>
										</tr>
										<tr style="border-bottom:none">
											<td colspan="4">
											@php
												$standardAmount = number_format(config('common.gross_profit_standard_amount_server'));
												$minimumAmount = number_format(config('common.gross_profit_minimum_amount_server'));
											@endphp
											<span class="profitAttention">（標準利益額 {{$standardAmount}}円　下限利益額 {{$minimumAmount}}円。下限を下回る場合はその理由を特記事項欄に懇切に記載する。）</span>
											</td>
										</tr>
										</tbody>
									</table>
								</div>
							</div>
							<!--item end-->
						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border paddingHalf">
							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
								<label id="forecastLabel">特記事項</label>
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

						</div>
						<!--itemWrap end-->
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

						<div class="item itemFlex border paddingHalf">
						<!-- include upload source start-->
						@include('proj.approvals.upload')
						<!-- include upload source end-->
						</div>
							
						<div class="itemWrap border">
							<div class="title mb">ワークフロー履歴</div>
							<div class="item itemFlex borderNone paddingHalf">
								<label></label>
								<table class="flowTable" style="width:1000px">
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
						<input type="hidden" name="registryType" value="{{$registryType}}">
						<input type="hidden" name="application_type" value="4">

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
							<input type="hidden" name="hidden_row" id="hidden_row" value="">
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


	<input type="hidden" id="searchRow" value="">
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
			setProjectLink();
			$('#application_class').trigger('change');
			$('.service_class').trigger('change');
			$('.payment_method').trigger('change');
			setTotalPrice();
		});

		// 行追加後の後処理
		$(".addDynamicRow").on("click", function () {
			var lastRow = $(this).closest(".dynamicBlock").find(".dynamicRow").length;
			$('#supplier-name'+lastRow).text('');
			$('#supplier_name'+lastRow).css('display','none');
			$(this).closest(".dynamicBlock").find(".service_class").trigger('change');
		});

		function setProjectLink() {
			let projectId = $('#project_id').val();
			let projectDetailNumber = $('#project_detail_number').val();

			if (projectId != "") $('#project-link').attr("href", "{{url('/proj/projects')}}" + '/' + projectId + '/' + projectDetailNumber +'/edit');
		}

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


		$(document).on('click', '.modal_supplier', function(){
			$('#hidden_row').val($(this).closest('.dynamicRow').index()+1); 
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

		$('#application_class').on('change', function() {
			if ($(this).val() != 10) {
				$('#project_id').val('');
				$('#project_full_id').val('');
				$('#project_detail_number').val('');
				$('#project_detail_id').val('');
				$('#project_subject').text('');
				$('#client_id').val('');
				$('#client_name').val('');
				$('#client-name').text('');
				$('.sales_amount').val('');
				$('.planned_deposit_date').val('');
				$('#projectInfo').css('display','none');
				$('.dynamicHide').css('display','none');
				setTotalPrice();
			} else {
				$('#projectInfo').css('display','flex');
				$('.dynamicHide').css('display','flex');
			}
		});

		$('#application_registry').on('change', function() {
			if ($(this).val() == 2) {
				$('#modificationDate').css('display','block');
			} else {
				$('#modification_date').val('');
				$('#modificationDate').css('display','none');
			}
		})
		$('#application_registry').trigger('change');


		$('#client-registry-type').on('click', function() {
			if ($("#client-registry-type").prop("checked") == true) {
				$('#client_registry_type').val('1');
			} else {
				$('#client_registry_type').val('2');
			}
		});
		
		$(document).on('change', '.service_class', function(){
			if ($(this).val() != null && $(this).val() == 9) {
				$(this).closest(".dynamicRow").find(".others").css("display", "block");
			} else {
				$(this).closest(".dynamicRow").find(".service_class_others").val('');
				$(this).closest(".dynamicRow").find(".others").css("display", "none");
			}
		});

		$(document).on('change', '.payment_method', function(){
			if ($(this).val() == 90) {
				$(this).closest(".dynamicRow").find(".payment_amount").val('');
				$(this).closest(".dynamicRow").find(".payment_amount_with_tax").val('');
				$(this).closest(".dynamicRow").find(".payment_date").val('');
				$(this).closest(".dynamicRow").find(".tax_rate").css("visibility", "hidden");
				$(this).closest(".dynamicRow").find(".payment_amount").css("visibility", "hidden");
				$(this).closest(".dynamicRow").find(".payment_amount_with_tax").css("visibility", "hidden");
				$(this).closest(".dynamicRow").find(".paymentAmountUnit").css("visibility", "hidden");
				$(this).closest(".dynamicRow").find(".paymentComment").css("visibility", "hidden");
				$(this).closest(".dynamicRow").find(".pickerBox.paymentDate").css("visibility", "hidden");
				setTotalPrice();
			} else {
				$(this).closest(".dynamicRow").find(".tax_rate").css("visibility", "visible");
				$(this).closest(".dynamicRow").find(".payment_amount").css("visibility", "visible");
				$(this).closest(".dynamicRow").find(".payment_amount_with_tax").css("visibility", "visible");
				$(this).closest(".dynamicRow").find(".paymentAmountUnit").css("visibility", "visible");
				$(this).closest(".dynamicRow").find(".paymentComment").css("visibility", "visible");
				$(this).closest(".dynamicRow").find(".pickerBox.paymentDate").css("visibility", "visible");
			}
		});
		
		$(document).on('change', '.tax_rate', function(){
			$(this).closest(".dynamicRow").find(".payment_amount").val('');
			$(this).closest(".dynamicRow").find(".payment_amount_with_tax").val('');
			setTotalPrice();
		});

		$(document).on('change', '.payment_amount', function(){
			var taxRate = $(this).closest(".dynamicRow").find(".tax_rate").val();
			var tax = calcTax($(this).val(),taxRate,0);
			var withTax = addComma(Number($(this).val()) + tax);
			$(this).closest(".dynamicRow").find(".tax_type").val('0');
			$(this).closest(".dynamicRow").find(".tax_rate").val(taxRate);
			$(this).closest(".dynamicRow").find(".payment_amount_with_tax").val(withTax);

			setTotalPrice();
		});

		$(document).on('change', '.payment_amount_with_tax', function(){
			var taxRate = $(this).closest(".dynamicRow").find(".tax_rate").val();
			var tax = calcTax($(this).val(),taxRate,1);
			var withoutTax = addComma(Number($(this).val()) - tax);
			$(this).closest(".dynamicRow").find(".tax_type").val('1');
			$(this).closest(".dynamicRow").find(".tax_rate").val(taxRate);
			$(this).closest(".dynamicRow").find(".payment_amount").val(withoutTax);
			
			setTotalPrice();
		});

		function calcTax(price,taxRate,taxType) {
			if (taxType==0) {
				var tax = Math.round(price*(taxRate/100));
			} else {
				var withoutTax = Math.round( price / (1 + taxRate/100));
				var tax = price - withoutTax;
			}
			return tax;
		}

		$(document).on('change', '.sales_amount', function(){
			setTotalPrice();
		});

		$(document).on('click', '.deleteDynamicRow', function(event){
			setTimeout(setTotalPrice(), 1);
		});

		function setTotalPrice() {
			let purchasesPrice = 0;
			$('.payment_amount').each(function () {
				purchasesPrice += Number(delComma($(this).val()));
			});
			$('#purchases_price').val(addComma(purchasesPrice));

			let salesPrice = 0;
			$('.sales_amount').each(function () {
				salesPrice += Number(delComma($(this).val()));
			});
			$('#sales_price').val(addComma(salesPrice));

			calcProfit();
		}

		$('#purchases_price').on('change', function() {
			calcProfit();
		});

		$('#sales_price').on('change', function() {
			calcProfit();
		});

		function calcProfit() {
			if ($('#sales_price').val() && $('#purchases_price').val()) {
				var price = delComma($('#sales_price').val());
				var purchases = delComma($('#purchases_price').val());
				var profit = Number(price) - Number(purchases);
				var minimumAmount = {{config('common.gross_profit_minimum_amount_server')}}; 

				if ($.isNumeric(profit)) {
					var margin = profit / price * 100;
					margin = margin.toFixed(2);
					$('#gross_profit').val(addComma(profit));
					price!=0 ? $('#gross_profit_margin').val(margin) : $('#gross_profit_margin').val(0);
					if (profit<minimumAmount) {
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
						$('#project_full_id').val($(this).parents('tr').find('.full_id').text());
						$('#project_id').val($(this).parents('tr').find('.full_id').data('project_id'));
						$('#project_detail_id').val($(this).parents('tr').find('.full_id').data('project_detail_id'));
						$('#project_detail_number').val($(this).parents('tr').find('.full_id').data('detail_number'));
						$('#project_subject').text($(this).parents('tr').find('.subject').text());
						$('#project_subject2').val($(this).parents('tr').find('.subject').text());
						$('#subject').val($(this).parents('tr').find('.subject').text());
						$('#company_name').val($(this).parents('tr').find('.company_name').text());
						$('#client_name').val($(this).parents('tr').find('.company_name').text());
						$('#client-name').text($(this).parents('tr').find('.company_name').text());
						$('#client_id').val($(this).parents('tr').find('.company_name').data('company_id'));
						$('#client_pic').val($(this).parents('tr').find('.company_name').data('pic'));
						M.Modal.getInstance($("#modal_project")).close();
						setProjectLink();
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
					var index = $('#hidden_row').val();
					$('#supplier_id'+index).val($(this).parents('tr').find('.company_id').text());
					$('#supplier_name'+index).val($(this).parents('tr').find('.company_name').text());
					$('#supplier-name'+index).text($(this).parents('tr').find('.company_name').text());
					$('#supplier_pic'+index).val($(this).parents('tr').find('.pic').text());
					if ($('#supplier_id'+index).val() == {{config('common.sundry_company_id')}}) {
						$('#supplier_name'+index).val('');
						$('#supplier_name'+index).css('display','block');
						$('#supplier-name'+index).css('display', 'none');
					} else {
						$('#supplier_name'+index).css('display','none');
						$('#supplier-name'+index).css('display', 'block');
					}
					M.Modal.getInstance($("#modal_supplier")).close();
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
				if ($('#projectInfo').is(':hidden')) {
					$('#project_id').val('');
					$('#project_full_id').val('');
					$('#project_detail_number').val('');
					$('#project_detail_id').val('');
					$('#project_subject').text('');
				}

				if ($('#application_class').val()!=10) {
					$primeCompanyId = {{config('common.primenet_company_id')}};
					$('#client_id').val($primeCompanyId);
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
				window.location.href = '{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/modifyserver')}}';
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
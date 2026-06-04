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
		.grossProfit {
			font-size: 130% !important;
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
		.attachmentInfo {
			width:80%;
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
								<span class="breadcrumb">稟議書追加(一般)</span>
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
							<li><span>稟議書（一般）</span></li>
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

					<form id="form" method="post" action="{{url('/proj/approvals')}}" enctype="multipart/form-data">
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
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalParent->year.'/'.$default->approvalParent->approval_number.'/editserver')}}">{{$approvalNumber}}</a>
									<input type="hidden" name="parent_approval_id" value="{{$default->parent_approval_id}}">
									</p>
								@endisset
								@isset($default->child_approval_id)
									@php
										$approvalNumber = substr($default->approvalChild->year,2,2).' - '.sprintf('%04d',$default->approvalChild->approval_number);
									@endphp
									<p class="approvalChild">
									修正元稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalChild->year.'/'.$default->approvalChild->approval_number.'/editserver')}}">{{$approvalNumber}}</a>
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
									<option value="1" selected>一般</option>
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
								<label class="long">申請区分<span class="attention">※</span></label>
								<select id="application_class" class="browser-default{{$errors->has('application_class')?' is-invalid':''}}" name="application_class">
									<option value="" disabled selected>選択してください。</option>
									@foreach(config('common.application_class') as $index => $name)
									@if (!in_array($index,[11,12,13])) 
										<option value="{{$index}}" @if(old('application_class', $default->application_class)==$index) selected @endif>{{$name}}</option>
									@endif
									@endforeach
								</select>
								<span class="others" style="padding-left:10px;display:none" >
								<input placeholder="内容を入力してください" id="application_class_others" type="text" class="validate" name="application_class_others" value="{{old('application_class_others', $default->application_class_others)}}">
								</span>
								@if ($errors->has('application_class'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('application_class') }}</strong>
								</span>
								@endif

								<div class="help">
									<a href="{{ route('application_class') }}" target="_blank" rel="noopener noreferrer"><span class="helpIcon">？</span></a>
								</div>
							</div>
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
						<div class="itemWrap borderNone paddingHalf" id="projectInfo" style="display:block">

							<div class="title">プロジェクト情報</div>

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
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
							<div class="item itemFlex" style="padding-top:5px">
								<div class="input-field">
									<label>受注先名</label>
									<input id="company_name" type="text" class="companyName" readonly tabindex="-1" name="company_name" value="{{old('company_name', $default->projectDetail->project->company->name)}}">
								</div>
							</div>
							<!--item end-->
						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border">

							<div class="title mb">申請内容</div>

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
									<label>件名</label>
									<input placeholder="〇〇〇〇購入申請" id="subject" type="text" class="validate subject" name="subject" value="{{old('subject', $default->subject)}}">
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
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
									<label>予算</label>
									<input placeholder="" type="text" class="validate numeric" readonly tabindex="-1" style="font-size:150%" name="budget" id="budget" value="{{old('budget', $default->budget)}}">
									<span class="unit">円</span><span class="taxLabel"></span>
									<input type="hidden" name="tax_type" id="tax_type" value="0">
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex paddingHalf borderNone supplierInfo">
								<div class="input-field"">
									<label>購入先</label>
									<table id="suppliersTable">
										<thead>
										<th style="background-color:#f0f0f0;width:40px"></th>
										<th style="background-color:#f0f0f0;width:150px">品目名</th>
										<th style="background-color:#f0f0f0;width:200px">購入先/委託先名</th>
										<th style="background-color:#f0f0f0;width:50px"></th>
										<th style="background-color:#f0f0f0;width:120px">金額<span class="taxLabel"></span></th>
										<th style="background-color:#f0f0f0;width:100px">税区分</th>
										<th style="background-color:#f0f0f0;width:100px">消費税</th>
										<th style="background-color:#f0f0f0;width:150px">支払方法</th>
										<th style="background-color:#f0f0f0;width:150px">支払予定日</th>
										</thead>
										<tbody class="sortable">
										@php
											$dataset = $suppliers;
											$count = isset(old('tax_class')[0]) ? count(old('tax_class')) : count($dataset) ;
											if ($count===0) $count = 1; 
										@endphp
										@for($index=1; $index<=$count; $index++)
										<tr class="dynamicRow">
											<td class="inDeleteBtn" style="min-width:30px">
												<div>
													<input type="hidden" class="rowNo" name="supplier_number[]" id="supplier_number{{$index}}" value="{{$index}}">
													<a href="javascript:void(0);" class="deleteLine2" tabindex="-1"><img src="{{asset('img/icon_delete_line.svg')}}" alt=""></a>
												</div>
											</td>
											<td>
												@php
													$item_name = "";
													if (isset(old('item_name')[$index-1])) $item_name = old('item_name')[$index-1];
													else if (isset($dataset[$index-1])) $item_name = $dataset[$index-1]->item_name;
												@endphp
												<div>
													<input type="text" name="item_name[]" class="item_name{{$errors->has('item_name.'.($index-1))?' is-invalid':''}}" id="item_name{{$index}}" value="{{$item_name}}">
												</div>
												@if ($errors->has('item_name.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('item_name.'.($index-1)) }}</strong>
													</span>
												@endif
											</td>
											<td>
												@php
													$supplier_name = "";
													if (isset(old('supplier_name')[$index-1])) $supplier_name = old('supplier_name')[$index-1];
													else if (isset($dataset[$index-1])) $supplier_name = $dataset[$index-1]->supplier_name;
													$supplier_id = "";

													if (isset(old('supplier_id')[$index-1])) $supplier_id = old('supplier_id')[$index-1];
													else if (isset($dataset[$index-1])) $supplier_id = $dataset[$index-1]->company_id;

													$readonly = $supplier_id == config('common.sundry_company_id') ? '' : 'readonly'; 

												@endphp
												<input type="text" name="supplier_name[]" class="supplier_name{{$errors->has('supplier_name.'.($index-1))?' is-invalid':''}}" {{$readonly}} id="supplier_name{{$index}}" value="{{$supplier_name}}">
												<input type="hidden" name="supplier_id[]" id="supplier_id{{$index}}" value="{{$supplier_id}}">
												@if ($errors->has('supplier_name.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('supplier_name.'.($index-1)) }}</strong>
													</span>
												@endif
											</td>
											<td>
												<a href="" data-target="modal_supplier" data-index="{{$index}}" class="waves-effect waves-light modal-trigger searchCode" style="width:48px">検索</a>
											</td>
											<td>
												@php
													$price = "";
													if (isset(old('price')[$index-1])) $price = old('price')[$index-1];
													else if (isset($dataset[$index-1])) $price = ($dataset[$index-1]->tax_type==0) ? $dataset[$index-1]->price_without_tax : $dataset[$index-1]->price_with_tax;
												@endphp
												<input type="text" name="price[]" class="price {{$errors->has('price.'.($index-1))?' is-invalid':''}} numeric" id="price{{$index}}" value="{{$price}}">
												@if ($errors->has('price.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('price.'.($index-1)) }}</strong>
													</span>
												@endif
											</td>
											<td>
												@php
													$tax_class = 1;
													$tax_rate = '';
													if (isset(old('tax_class')[$index-1])) $tax_class = old('tax_class')[$index-1];
													else if (isset($dataset[$index-1])) $tax_class = $dataset[$index-1]->tax_class;

													if (isset(old('tax_rate')[$index-1])) $tax_rate = old('tax_rate')[$index-1];
													else if (isset($dataset[$index-1])) $tax_rate = $dataset[$index-1]->tax_rate;
												@endphp
												<select class="browser-default{{$errors->has('tax_class')?' is-invalid':''}} tax_class" style="min-width:80px" name="tax_class[]" id="tax_class{{$index}}">
												<option value="" disabled selected>選択してください。</option>
												@foreach(config('common.tax_class') as $key => $value)
													<option value="{{$key}}" data-tax_rate="{{$value['tax_rate']}}" @if($tax_class==$key) selected @endif>{{$value['tax_name']}}</option>
												@endforeach
												<input type="hidden" name="tax_rate[]" id="tax_rate{{$index}}" value="{{$tax_rate}}">
												@if ($errors->has(';.l.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('tax_class.'.($index-1)) }}</strong>
													</span>
												@endif
											</td>
											<td>
												@php
													$tax = "0";
													if (isset(old('tax')[$index-1])) $tax = old('tax')[$index-1];
													else if (isset($dataset[$index-1])) $tax = $dataset[$index-1]->tax;
												@endphp
												<input type="text" name="tax[]" class="tax {{$errors->has('tax.'.($index-1))?' is-invalid':''}} numeric" id="tax{{$index}}" value="{{$tax}}"
												@if($tax_class!=9) readonly style="color:#000000;padding-right:5px" @endif > 

												@if ($errors->has('tax.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('tax.'.($index-1)) }}</strong>
													</span>
												@endif
											</td>
											<td>
												@php
													$payment_method = "";
													if (isset(old('payment_method')[$index-1])) $payment_method = old('payment_method')[$index-1];
													else if (isset($dataset[$index-1])) $payment_method = $dataset[$index-1]->payment_method;
												@endphp
												<select class="browser-default{{$errors->has('payment_method.'.($index-1))?' is-invalid':''}}" name="payment_method[]" id="payment_method{{$index}}">
												<option value="" selected>選択してください。</option>
												@foreach(config('common.payment_method') as $key => $name)
													<option value="{{$key}}" @if($payment_method==$key) selected @endif>{{$name}}</option>
												@endforeach
												</select>
												
												@if ($errors->has('payment_method.'.($index-1)))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('payment_method.'.($index-1)) }}</strong>
													</span>
												@endif
											</td>
											<td>
												@php
													$payment_date = "";
													if (isset(old('payment_date')[$index-1])) $payment_date = old('payment_date')[$index-1];
													else if (isset($dataset[$index-1])) $payment_date = $dataset[$index-1]->payment_date;
												@endphp
												<div class="pickerBox">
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
											</td>
<!--
											<td>
												<a href="javascript:void(0);" tabindex="-1"><img src="{{asset('img/icon_drag_white.svg')}}" alt=""></a>
											</td>
-->
										</tr>
										@endfor
										</tbody>
									</table>
								</div>
								<div class="item itemFlex paddingHalf borderNone">
									<label></label>
									<a href="javascript:void(0);" class="addApprovalGeneralRow" tabindex="-1">行を追加</a>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
									<label>起案理由</label>
									<textarea class="auto-resize {{$errors->has('draft_reason')?'is-invalid':''}}" style="min-height:5em;width:80%" name="draft_reason">{{old('draft_reason', $default->draft_reason)}}</textarea>
								</div>
								@if ($errors->has('draft_reason'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('draft_reason') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf" id="forecast">
								<div class="input-field">
									<label>成果予測</label>
									<table style="width:80%">
										<thead>
										<th style="background-color:#f0f0f0">支払合計<span class="fixedTaxLabel">（税別）<span></th>
										<th style="background-color:#f0f0f0">売上合計<span class="fixedTaxLabel">（税別）<span></th>
										<th style="background-color:#f0f0f0">粗利金額</th>
										<th style="background-color:#f0f0f0">粗利率</th>
<!--
										<th style="background-color:#f0f0f0">備考</th> 
-->
										</thead>
										<tbody>
										<tr>
											<td nowrap style="padding-right:20px">
												<input type="text" placeholder="" name="purchases_price" id="purchases_price" class="numeric" readonly tabindex="-1" value="{{old('purchases_price', $default->purchases_price)}}">円
											</td>
											<td nowrap style="padding-right:20px">
												<input type="text" placeholder="" name="sales_price" id="sales_price" style="max-width:150px" class="numeric{{$errors->has('sales_price')?' is-invalid':''}}" value="{{old('sales_price', $default->sales_price)}}">円
											</td>
											<td nowrap style="padding-right:20px">
												<input placeholder="" name="gross_profit" id="gross_profit" type="text" class="numeric grossProfit" readonly tabindex="-1" value="{{old('gross_profit')}}">円
											</td>
											<td nowrap style="padding-right:20px">
												<input placeholder="" name="gross_profit_margin" id="gross_profit_margin" type="text" class="numeric short  grossProfit" readonly tabindex="-1" value="{{old('gross_profit_margin')}}">％
											</td>
<!--
											<td nowrap>
												<input placeholder="" name="note" id="note" type="text" class="validate" value="{{old('note', $default->note)}}">
												@if ($errors->has('sales_price'))
													<span class="invalid-feedback" role="alert">
													<strong>{{ $errors->first('sales_price') }}</strong>
													</span>
												@endif
											</td>
-->
										</tr>
										</tbody>
									</table>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
								<label id="forecastLabel"></label>
									<textarea class="auto-resize {{$errors->has('results_forecast')?'is-invalid':''}}" style="min-height:5.5em;width:80%" name="results_forecast">{{old('results_forecast', $default->results_forecast)}}</textarea>
								</div>
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item itemFlex borderNone paddingHalf">
								<div class="input-field">
									<label>添付資料</label>
									<textarea class="auto-resize {{$errors->has('attachment')?'is-invalid':''}}" style="min-height:3.5em;width:80%" name="attachment">{{old('attachment', $default->attachment)}}</textarea>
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
						<button type="button" data-flow-status="{{config('const.approval.status.register')}}" class="submit waves-effect waves-light approval-button" id="approval_keep">登録</button>
						<button type="button" class="waves-effect waves-light" onclick="location.href='{{url('proj/approvals/create')}}'">クリア</button>
						<input type="hidden" id="flow_status" name="flow_status" value="0">
						<input type="hidden" name="registryType" value="{{$registryType}}">
						<input type="hidden" name="application_type" value="1">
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
	<!--modal(受注先検索) end-->

	<!--modal(発注先検索) start-->
			<div id="modal_supplier" class="modal">
					<div class="modal-content">
						<div class="title">購入先検索</div>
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
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button link" id="search_sundry">諸口</a>
								<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearSupplierSearch();">クリア</a>
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
							</div>
						<!--btnArea end-->
						</form>
						<div id="modal-suppliers-result"></div>
					</div>
				</div>
				<!--modal(発注先検索) end-->



	<!--scripts start-->
	<script src="{{asset('js/bundle.js?Dec')}}"></script>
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
			$('#application_class').trigger('change');
			$('.price').trigger('change');

		});

		$(document).on('click', '.modal-trigger', function(){
			$('#hidden_row').val($(this).parent().parent().index()+1)
		});

		$('#search_projects').on('click', function() {
			let url = "{{url('/api/proj/projects')}}";
			searchProjects(url);
		});

		$(document).on('click', '#search_suppliers', function(){
			let url="{{url('/api/proj/suppliers')}}";
			searchSuppliers(url);
		});
		
		$(document).on('click', '#search_sundry', function(){
			var index = $('#hidden_row').val();
			$('#supplier_id'+index).val({{config('common.sundry_company_id')}});
			$('#supplier_name'+index).attr('readonly',false);
			M.Modal.getInstance($("#modal_supplier")).close();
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

		/* $('#application_type').on('change', function() {
			var config = @json(config('common.application_type'));
			$('#application_class').val(config[$(this).val()]['class']);
			$('#application_class').trigger('change');
		}); */

		$('#application_class').on('change', function() {
			if ($(this).val() == null || $(this).val().slice(0,1) == 1) {
				$('#tax_type').val(0);
				$('.taxLabel').text('（税別）');
				$("#projectInfo").css("display", "block");
				$("#forecast").css("display", "block");
				$('#forecastLabel').text('');
			}	else {
				$('#tax_type').val(1);
				$('.taxLabel').text('（税込）');
				$("#projectInfo").css("display", "none");
				$("#forecast").css("display", "none");
				$('#forecastLabel').text('成果予測');
			}
			if ($(this).val() != null && $(this).val() == 91) {
				$(".others").css("display", "block");
			} else {
				$(".others").val('');
				$(".others").css("display", "none");
			}
			
		});

		$(document).on('change', '.price', function(){
			setTotalPrice();
			$('.tax_class').trigger('change');
		})
		$('.price').trigger('change');

		$(document).on('click', '.deleteLine2', function(e){
			if ($(this).closest('tbody').find('tr').length < 2) {
				alert('行を1つ未満には出来ません。1つ追加してから不要な行を削除してください。');
			} else {
				$(this).closest('tr').remove();
				// 並び替え時の行番号更新
				var num = 1;
				$('.sortable').children('tr').each(function () {
					$(this).find('input[type=text],input[type=hidden],select').each(function () {
						if ($(this).hasClass('rowNo')) {
							$(this).attr('value', num);
						} else {
							var id = $(this).attr('id');
								id = id.replace(/[0-9]/g, '');
								id = id + num;
								$(this).attr('id', id);
						}
					});
					num++;
				});
				e.stopPropagation();
			}
			setTimeout(setTotalPrice, 1);

		});

		function setTotalPrice() {
			var totalPrice = 0;
			var rowCount = $('.sortable .dynamicRow').length;

			for(var i=1; i<= rowCount; i++){
				if ($.isNumeric(Number(delComma($('#price'+i).val())))) {
					totalPrice = totalPrice + Number(delComma($('#price'+i).val()));
				} 
			}
			if (totalPrice != 0) {
				$('#budget').val(addComma(totalPrice));
				if ($('#purchases_price').is(":visible")) {
					$('#purchases_price').val(addComma(totalPrice));
					$('#purchases_price').trigger('change');
				}

			} else {
				$('#budget').val('');
				$('#purchases_price').val('');
			}
		}

		$(document).on('change', '.tax_class', function(){
			let taxClass = $(this).val();
			let getId = $(this).attr('id'); // id 取得
			
			var index = getId.replace(/[^0-9]/g, ''); //数値取得

			if(taxClass!=9) {
				var taxRate = 10;
				var taxRate = $('#tax_class'+index+' option:selected').data('tax_rate');
				var price = Number(delComma($('#price' + index).val()));
				var taxType = $('#tax_type').val();
				var tax = calcTax(price,taxRate,taxType);
				$('#tax'+index).val(addComma(tax));
				$('#tax_rate'+index).val(taxRate);
				$('#tax'+index).attr('readonly',true);
			} else {
				$('#tax'+index).attr('readonly',false);
			}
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
				if ($.isNumeric(profit)) {
					var margin = profit / price * 100;
					margin = margin.toFixed(2);
					$('#gross_profit').val(addComma(profit));
					price!=0 ? $('#gross_profit_margin').val(margin) : $('#gross_profit_margin').val(0);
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
			
			if ($('#application_class_others').is(':hidden')) {
				$('#application_class_others').val('');
			}
			if ($('#projectInfo').is(':hidden')) {
				$('#project_id').val('');
				$('#project_detail_id').val('');
				$('#company_name').val('');
			}
			if ($('#forecast').is(':hidden')) {
				$('#purchases_price').val('');
				$('#sales_price').val('');
				$('#gross_profit').val('');
				$('#gross_profit_margin').val('');
				$('#note').val('');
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
					var index = $('#hidden_row').val();
					$('#supplier_id'+index).val($(this).parents('tr').find('.company_id').text());
					$('#supplier_name'+index).val($(this).parents('tr').find('.company_name').text());
					if ($('#supplier_id'+index).val() == {{config('common.sundry_company_id')}}) {
						$('#supplier_name'+index).val('');
						$('#supplier_name'+index).attr('readonly',false);
						$('#supplier_name'+index).attr('placeholder', '諸口');
					} else {
						$('#supplier_name'+index).attr('readonly',true);
						$('#supplier_name'+index).removeAttr('placeholder');				
					}
					M.Modal.getInstance($("#modal_supplier")).close();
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
	</script>
	<!--scripts end-->

</body>

</html>
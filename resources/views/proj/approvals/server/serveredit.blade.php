<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>稟議書更新情報 | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
	<style type="text/css">
		<!--
		input[readonly] {
 			 background-color: #ccc;
			color: #000 !important;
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
		p.approvalNext {
			margin:0 0 0 auto;
			float:right;
			color:#7c90a2;
			font-weight: 800;
		}
		.confirmed {
			font-weight: bold;
			font-size: 100%;
			color: #ffffff;
			background-color:#7c90a2;
			padding:3px 10px;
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
		.title {
			margin-bottom:20px;
		}
		.radioBox label{
			margin-right:0px !important;
		}
		.statusMessage {
			padding:1em;
			border:solid 1px #c0c0c0;
			background-color:#fff;
			font-size: 14px!important;
			font-weight:bold!important;
			text-align: center;
			color: #6BC240;
			margin-bottom:15px;d
		}
		.subLabel {
			font-size: 13px;
			margin-right: 10px;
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
								@if(isset($search) && $search['type'] == 'approvals')
									@if($search['type']==$search['sub_type'])
										<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.approval_search_type')[$search['sub_type']]}}</a>
									@else
										<a href="{{url('/proj/'.$search['type'].'/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.approval_server_search_type')[$search['sub_type']]}}</a>
									@endif
								@endif
								<span class="breadcrumb">お知らせメール</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->
				@if (session('status'))
					<div class="statusMessage">{{session('status')}}</div>
				@endif

				<!--prdModHeader start-->
				<div class="prdModHeader">

					<!--tab start-->
					<div class="tab">
						<ul>
							<li><a href="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/editserver')}}">稟議書（レンタルサーバー関連）</a></li>
							<li><span>お知らせメール</span></li>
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

					<form id="form" method="post" action="{{url('/proj/approvals/'.$default->year.'/'.$default->approval_number.'/updateserverinfo')}}" enctype="multipart/form-data">
						@csrf
						@method('PUT')

						<!--itemWrap start-->
						<div class="itemWrap border">
							<div class="currentState">
								@if (isset($default->approvalServerInfo->next_approval_id))
								<span class="confirmed">更新稟議作成済</span>
								@endif
							</div>
							

							<div class="title mb">基本情報</div>

							<!--item start-->
							<div class="item t5">
								<label>稟議No</label>
								@php
									$approvalNumber = $default->approval_code;
									$nextApprovalNumber = '';
								@endphp
								<span>{{$approvalNumber}}</span>
								@isset($default->approvalServerInfo->next_approval_id)
									@php
										$nextApprovalNumber = $default->approvalServerInfo->approvalNext->approval_code;
									@endphp
									<p class="approvalNext">
									更新稟議No：
									<a class="waves-effect waves-light" href="{{url('/proj/approvals/'.$default->approvalServerInfo->approvalNext->year.'/'.$default->approvalServerInfo->approvalNext->approval_number.'/editserver')}}">{{$nextApprovalNumber}}</a>
									</p>
								@endisset

								<input type="hidden" name="next_approval_id" value="{{$nextApprovalNumber}}">
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>責任者（送信先）</label>
								<select id="next_representative_id" class="browser-default select_search {{$errors->has('next_representative_id')?' is-invalid':''}}" name="next_representative_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($users as $user)
										@if ($user['retired']==0||$default->approvalServerInfo->next_representative_id==$user['id'])									
											<option value="{{$user['id']}}" @if(old('representative_id', $default->approvalServerInfo->next_representative_id)==$user['id']) selected @endif>{{$user['name']}}</option>
										@endif
									@endforeach
								</select>
								@if ($errors->has('next_representative_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('next_representative_id') }}</strong>
								</span>
								@endif
								<label>　　部門</label>
								<select id="next_dept_id" class="browser-default{{$errors->has('next_dept_id')?' is-invalid':''}}" name="next_dept_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($depts as $dept)
									@if ($dept->id!=4)
									<option value="{{$dept->id}}" @if(old('next_dept_id', $default->approvalServerInfo->next_dept_id)==$dept->id) selected @endif>{{$dept->name}}</option>
									@endif
									@endforeach
								</select>
								@if ($errors->has('next_dept_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('next_dept_id') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>起案者（送信先）</label>
								<select id="next_voter_id" class="browser-default select_search {{$errors->has('next_voter_id')?' is-invalid':''}}" name="next_voter_id">
									<option value="" disabled selected>選択してください。</option>

									@foreach($users as $user)
										@if ($user['retired']==0||$default->approvalServerInfo->next_voter_id==$user['id'])									
											<option value="{{$user['id']}}" @if(old('next_voter_id', $default->approvalServerInfo->next_voter_id)==$user['id']) selected @endif>{{$user['name']}}</option>
										@endif
									@endforeach
								</select>
								@if ($errors->has('next_voter_id'))
								<span class="invalid-feedback" role="alert">
									<strong>{{ $errors->first('next_voter_id') }}</strong>
								</span>
								@endif
							</div>
							<!--item end-->

							<!--item start-->
							<div class="item t5">
								<label>次回更新</label>
								<!--item start-->
									<div class="input-field">
									<div class="checkbox">
										<label>
										@php
											$stopUpdate = 0;
											if (null!=old('stop_update')) $stopUpdate = old('stop_update');
											else if (isset($default->approvalServerInfo->stop_update)) $stopUpdate = $default->approvalServerInfo->stop_update;
										@endphp
										<input type="hidden" name="stop_update" value="0">
										<input type="checkbox" class="filled-in ctrlCheckBox{{$errors->has('next_dept_id')?' is-invalid':''}}" id="stop_update" name="stop_update" @if($stopUpdate!="0") checked="checked" @endif value="{{$stopUpdate}}">
										<span>なし</span>
										</label>
										@if ($errors->has('stop_update'))
											<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('stop_update') }}</strong>
											</span>
										@endif
									</div>
								</div>
							</div>
							<!--item end-->
						</div>
						<!--itemWrap end-->

						<!--itemWrap start-->
						<div class="itemWrap border">
							<div class="title mb">お知らせメール</div>

							<!--item start-->
							<div class="item t5">
								<label class="titleLabel"></label>
								<!--item start-->
									<div class="input-field">
									<div class="checkbox">
										<label>
										@php
											$prev2M = 0;
											if (null!=old('prev_2M')) $prev2M = old('prev_2M');
											else if (isset($default->approvalServerInfo->prev_2M)) $prev2M = $default->approvalServerInfo->prev_2M;
										@endphp
										<input type="hidden" name="prev_2M" value="0">
										<input type="checkbox" class="filled-in ctrlCheckBox mailOn" id="prev_2M" name="prev_2M" @if($prev2M!="0") checked="checked" @endif value="{{$prev2M}}">
										<span>更新60日前</span>
										</label>
									</div>
									<div class="checkbox">
										<label>
										@php
											$prev1M = 0;
											if (null!=old('prev_1M')) $prev1M = old('prev_1M');
											else if (isset($default->approvalServerInfo->prev_1M)) $prev1M = $default->approvalServerInfo->prev_1M;
										@endphp
										<input type="hidden" name="prev_1M" value="0">
										<input type="checkbox" class="filled-in ctrlCheckBox mailOn" id="prev_1M" name="prev_1M" @if($prev1M!="0") checked="checked" @endif value="{{$prev1M}}">
										<span>更新30日前</span>
										</label>
									</div>
									<div class="checkbox">
										<label>
										@php
											$prev2W = 0;
											if (null!=old('prev_2W')) $prev2W = old('prev_2W');
											else if (isset($default->approvalServerInfo->prev_2W)) $prev2W = $default->approvalServerInfo->prev_2W;
										@endphp
										<input type="hidden" name="prev_2W" value="0">
										<input type="checkbox" class="filled-in ctrlCheckBox mailOn" id="prev_2W" name="prev_2W" @if($prev2W!="0") checked="checked" @endif value="{{$prev2W}}">
										<span>更新14日前~更新日</span>
										</label>
									</div>
									<div class="checkbox">
										<label>
											@php
												$noRequired = 0;
												if (null!=old('no_required')) $noRequired = old('no_required');
												else if (isset($default->approvalServerInfo->no_required)) $noRequired = $default->approvalServerInfo->no_required;
											@endphp
											<input type="hidden" name="no_required" value="0">
											<input type="checkbox" class="filled-in ctrlCheckBox mailOff" id="no_required" name="no_required" @if($noRequired!="0") checked="checked" @endif value="{{$noRequired}}">
											<span>配信不要</span>
										</label>
									</div>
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
								<label id="forecastLabel">備考</label>
									<textarea class="auto-resize {{$errors->has('special_notes')?'is-invalid':''}}" style="min-height:6.5em;width:750px" name="special_notes">{{old('special_notes', $default->approvalServerInfo->special_notes)}}</textarea>
								</div>
								@if ($errors->has('special_notes'))
								<div class="input-field">
								<label></label>
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('special_notes') }}</strong>
									</span>
								</div>
								@endif
							</div>
							<!--item end-->

						</div>
						<!--itemWrap end-->

						<input type="hidden" name="application_type" value="4">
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

		$(document).ready(function(){
			$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
			});
		});
		$('.ctrlCheckBox').on('click', function() {
			if ($(this).prop('checked') == true) {
				$(this).val('1');
			} else {
				$(this).val('0');
			}
			if ($(this).hasClass('mailOff')) {
				$('.mailOn').prop('checked',false);
				$('.mailOn').val('0');
			} else if ($(this).hasClass('mailOn')) {
				$('.mailOff').prop('checked',false);
				$('.mailOff').val('0');
			}
		});

		/* $('input[name="prev_2W"]').on('click', function() {
			$(this).prop('checked',true);
			$(this).val('1');
		}); */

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

		$('#next_representative_id').on('change', function() {
			let users = @json($users);
			for(i=1;i<=Object.keys(users).length;i++) {
				if (users[i].id==$(this).val()) {
					var deptId = users[i].dept_id;
					break;
				}
			}
			$('#next_dept_id').val(deptId);
		});

		$('#submit-button').on('click', function() {
			$('#form').submit();
		});

		</script>
	<!--scripts end-->

</body>

</html>
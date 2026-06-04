<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>納品書 | プロジェクト詳細 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">納品書</span>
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
                <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">プロジェクト情報</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/suppliers')}}">発注管理</a></li>
                <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/tasks')}}">タスク管理</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/cost')}}">コスト管理</a></li>
								@if($projectDetail->project->bill_type != 2 || $projectDetail->detail_number == 1)
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations')}}">見積書</a></li>
								@endif
                <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill')}}">請求書</a></li>
								<li><span>納品書</span></li>
							</ul>
						</div>
						<!--tab end-->

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<!--control start-->
						<div class="control">
							<ul>
								@if(!$default->projectDetail->bill_needless)
								@if($projectDetail->projectBill->exists)
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill/export')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a></li>
								@endif
								@if(isset($default->project_total_bill_id))
								<li><a href="{{url('/proj/totalbills/'.$default->project_total_bill_id.'/delivery')}}" class="waves-effect waves-light">合計納品書表示</a></li>
								@endif
								@endif
							</ul>
						</div>
						<!--control end-->

					</div>
					<!--prdModHeader end-->


						<form id="form" class="makeFile">

							<!--fileWrap start-->
							<div class="fileWrap">

								<!--fileHeader-->
								<div class="fileHeader">

									<div class="fileTitle">納品書</div>

									<div class="fileInfo">
										<span>{{$projectDetail->full_id}}</span>
										<span>No.<span>納{{$projectDetail->full_id}}-01</span></span>
										<div class="pickerBox">
											<label>納品日</label>
											@php $billingDate = isset($default['billing_date']) ? $default['billing_date'] : $projectDetail->billing_date; @endphp
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" readonly name="billing_date" value="{{$billingDate}}">
											</div>
										</div>
									</div>

								</div>
								<!--fileHeader-->

								<!--fileMeta start-->
								<div class="fileMeta">

									<!--fileMetaLeft start-->
									<div class="fileMetaLeft">

										<div class="toName">{{$projectDetail->project->company->name}}御中<span>下記のとおり納品いたしましたので、ご査収ください。</span></div>

										<div class="prjName">
											<div class="name">{{$projectDetail->subject}}</div>
											<div class="price"><span>請求金額</span><strong><span class="unit">&yen;</span>{{number_format($default->total)}}<span class="tax">（消費税込）</span></strong></div>
										</div>

									</div>
									<!--fileMetaLeft end-->

									<!--fileMetaRight start-->
									<div class="fileMetaRight">

										<div class="name">{{$projectDetail->project->groupCompany->full_name}}</div>
                    <address>〒{{$projectDetail->project->groupCompany->postal_code}}<br>{{$projectDetail->project->groupCompany->address1}}{{$projectDetail->project->groupCompany->address2}}<br>TEL:{{$projectDetail->project->groupCompany->tel}} FAX:{{$projectDetail->project->groupCompany->fax}}</address>

										<div class="mark">
											<div></div>
											<div></div>
										</div>

									</div>
									<!--fileMetaRight end-->


								</div>
								<!--fileMeta end-->

								<!--fileContentsTop start-->
								<div class="fileContentsTop">

									<table>
										<thead>
											<tr>
												<th>品名</th>
												<th>数量</th>
												<th>単位</th>
												<th>単価</th>
												<th>金額</th>
											</tr>
										</thead>
										<tbody class="">

                      @php
												$dataset = $default->bill_details_with_index;
												$maxDetailNumber = $default->max_detail_number;
											@endphp
                      @for($index=1; $index<=$maxDetailNumber; $index++)
											<tr>
                        <td>@php $name=isset($dataset[$index])?$dataset[$index]->name:"";@endphp {{$name}}</td>
												<td style="text-align:right;padding-right:20px">@php $quantity=isset($dataset[$index])?$dataset[$index]->quantity:"";@endphp {{$quantity}}</td>
												<td>@php $unit=isset($dataset[$index])?$dataset[$index]->unit:"";@endphp {{$unit}}</td>
												<td style="text-align:right;min-width:100px">@php $unit_price=isset($dataset[$index])?$dataset[$index]->unit_price:"";@endphp @if($unit_price){{number_format($unit_price)}}@endif</td>
												<td style="text-align:right;min-width:100px">@php $price=isset($dataset[$index])?$dataset[$index]->price:"";@endphp @if($price){{number_format($price)}}@endif</td>
											</tr>
                      @endfor

										</tbody>
									</table>
								</div>
								<!--fileContentsTop end-->

								<!--fileContentsBottom start-->
								<div class="fileContentsBottom">
									<div class="textarea">
										<textarea name="" id="" cols="30" rows="10">{{$default->note}}</textarea>
									</div>
									<div class="fileContentsCalc">
										<div class="input-field">
											<label>小計</label>
											<span>{{number_format($default->billing_price)}}</span>
										</div>
										<div class="input-field">
											<label>消費税</label>
											<span>{{number_format($default->tax)}}</span>
										</div>
										<div class="input-field">
											<label>合計</label>
											<span id="total">{{number_format($default->total)}}</span>
										</div>
									</div>
								</div>
								<!--fileContentsBottom end-->

								<div class="fileContentsOrderNumber">注文書番号：{{$default->projectDetail->order_number}}</div>


							</div>
							<!--fileWrap end-->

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
									<div class="item">
										<div class="input-field">
											<label>取引先コード</label>
											<input type="text" class="" name="code">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item">
										<div class="input-field">
											<label>取引先名</label>
											<input type="text" class="" name="code">
										</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light link">検索</a>
								<a href="javascript:void(0);" class="jsClearBtn waves-effect waves-light button">クリア</a>
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
							</div>
							<!--btnArea end-->

							</form>
					</div>
				</div>
				<!--modal(受注先検索) end-->


		<!--scripts start-->
		<script src="{{asset('js/bundle.js')}}"></script>
    <script type="text/javascript">

		</script>
		<!--scripts end-->

	</body>
</html>

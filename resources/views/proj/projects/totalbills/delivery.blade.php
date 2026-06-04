<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>納品書 | プライムグループ社内システム</title>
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
									@if(isset($search) && $search['type'] == 'totalbills')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.totalbill_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">合計納品書</span>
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
								<li><a href="{{url('/proj/totalbills/'.$default->id)}}">合計請求書</a></li>
								<li><span>合計納品書</span></li>
								<li><a href="{{url('/proj/totalbills/'.$default->id.'/info')}}">請求情報</a></li>
								<li><a href="{{url('/proj/totalbills/'.$default->id.'/bills')}}">合計元請求書一覧</a></li>
							</ul>
						</div>
						<!--tab end-->

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

					<!--prdModHeader start-->
					<div class="prdModHeader docHeader">

						<!--control start-->
						<div class="control">
							<ul>
								<li><a href="{{url('/proj/totalbills/'.$default->id.'/export')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a></li>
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
										<span>{{$default->total_bill_code}}</span>
										<span>No.<span>納{{$default->total_bill_code}}</span></span>
										<div class="pickerBox">
											<label>納品日</label>
											<div class="pickerBoxWrap">
												@php $billingDate = isset($default['billing_date']) ? $default['billing_date'] : $projectDetail->billing_date; @endphp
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

										<div class="toName">{{$default->company->name}} 御中<span>下記のとおり納品いたしましたので、ご査収ください。</span></div>

										<div class="prjName">
											<div class="name">{{$default->title}}</div>
											<div class="price"><span>請求金額</span><strong><span class="unit">&yen;</span>{{number_format($default->total)}}<span class="tax">（消費税込）</span></strong></div>
										</div>

									</div>
									<!--fileMetaLeft end-->

									<!--fileMetaRight start-->
									<div class="fileMetaRight">

										<div class="name">{{$default->groupCompany->full_name}}</div>
										<address>〒{{$default->groupCompany->postal_code}}<br>{{$default->groupCompany->address1}}{{$default->groupCompany->address2}}<br>TEL:{{$default->groupCompany->tel}} FAX:{{$default->groupCompany->fax}}</address>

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
											@php
												$name = $quantity = $unit = $unitPrice = $price = "";
												$detailType = 1;
												if(isset($dataset[$index])) {
													$name = $dataset[$index]['name'];
													$quantity = $dataset[$index]['quantity']!=0 ? number_format($dataset[$index]['quantity']) : '';
													$unit = $dataset[$index]['unit'];
													$unitPrice = $dataset[$index]['unit_price']!=0 ? number_format($dataset[$index]['unit_price']) : '';
													$price = $dataset[$index]['price']!=0 ? number_format($dataset[$index]['price']) : '';
													$detailType = $dataset[$index]['detail_type'];
												}
											@endphp

											@if ($detailType == 1 || $detailType == 3)
											@php if ($detailType==3) $name = '　　'.$name; @endphp
											<tr>
                        <td>{{$name}}</td>
												<td>{{$quantity}}</td>
												<td>{{$unit}}</td>
												<td>{{$unitPrice}}</td>
												<td>{{$price}}</td>
											</tr>
											@elseif ($detailType == 2)
											<tr>
												<td></td>
												<td></td>
												<td></td>
												<td>消費税</td>
												<td>{{$price}}</td>
											</tr>
											@endif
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

								<div class="fileContentsOrderNumber">注文書番号：{{$default->order_numbers}}</div>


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

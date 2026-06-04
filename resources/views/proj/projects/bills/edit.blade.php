<!DOCTYPE html>
<html lang="ja">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>請求書 | プロジェクト詳細 | プライムグループ社内システム</title>
	<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
	<script language="javascript" type="text/javascript">
		function OnDownloadClick() {
			alert('Excelファイルが一部破損しますので、修復してからお使いください。\n（Excelでファイルを開くと自動で修復します）\nすみません。');
			return false;
		}
	</script>
	<style>
		.statusMessage {
			padding:1em;
			border:solid 1px #c0c0c0;
			background-color:#fff;
			font-size: 14px!important;
			font-weight:bold!important;
			text-align: center;
			color:#F5667E;
			margin-bottom:20px;
		}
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
								<span class="breadcrumb">請求書</span>
							</div>
						</div>
					</nav>
				</div>
				<!--breadClumnbs end-->
				@if (isset($statusMessage))
					<div class="statusMessage">{{$statusMessage}}</div>
				@endif

				<!--prdModHeader start-->
				<div class="prdModHeader">

					<!--tab start-->
					<div class="tab">
						<input type="hidden" id="parent_id" value="{{$projectDetail->parent_id}}" name="parent_id">
						<ul>
							<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">プロジェクト情報</a></li>
							@if($projectDetail->parent_id=="")
							<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/suppliers')}}">発注管理</a></li>
							<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/tasks')}}">タスク管理</a></li>
							<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/cost')}}">コスト管理</a></li>
							@if($projectDetail->project->bill_type != 2 || $projectDetail->detail_number == 1)
							<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations')}}">見積書</a></li>
							@endif
							@endif
							<li><span>請求書</span></li>
							@if($projectDetail->parent_id=="")
							<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/delivery')}}">納品書</a></li>
							@endif
						</ul>
					</div>
					<!--tab end-->

				</div>
				<!--prdModHeader end-->

				<!--prdMod start-->
				<div class="prdMod prdMod--add">

					@if ($errors->any())
					<div class="errorBox bill">
						<ul>
							@foreach ($errors->keys() as $key)
							@php
							$itemName = '';
							if(strpos($key,'.') !== false){
							list($prefix, $row) = explode('.', $key);
							$itemName = ($row+1).'行目: ';
							}
							@endphp
							<li>
								<div class="inner">{{$itemName}}{{$errors->first($key)}}</div>
							</li>
							@endforeach
						</ul>
					</div>
					@endif
					@php
						$buttonName = $isRegistered==1 ? '更新' : '登録';
						$detail = isset($prev) ? $prev : $default;
					@endphp

					<!--prdModHeader start-->
					<div class="prdModHeader docHeader">

						<!--control start-->
						<div class="control">
							<ul>
								@if(!$default->projectDetail->bill_needless)
								@empty($prev)
								<!--
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill/export')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a></li>
								-->
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill/exportinvoice')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">適格請求書ダウンロード</a></li>
								@can('delete')
								@if(substr($default->projectDetail->bill_status,0,1)==1)
								<li><a href="" class="waves-effect waves-light" id="bill-delete"><img src="{{asset('img/icon_delete_fill.svg')}}" alt="">削除</a></li>
								@endif
								@endcan
								@if(isset($default->project_total_bill_id))
								<li><a href="{{url('/proj/totalbills/'.$default->project_total_bill_id)}}" class="waves-effect waves-light">合計請求書表示</a></li>
								@endif
								@endempty

								@if($projectDetail->detail_number>1&&$projectDetail->bill_status==1&&!isset($prev))
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill/copy')}}" class="waves-effect waves-light" ><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">前回請求書コピー</a></li>
								@endif
								@endif
							</ul>
						</div>
						<!--control end-->

						<!--item start-->
						<div class="item itemFlex">
							<div class="input-field noGrow">
								<div class="selectBox">
									{{config('common.billStatus')[$projectDetail->bill_status]}}
								</div>
							</div>
						</div>
						<!--item end-->

					</div>
					<!--prdModHeader end-->

					<form id="form" class="makeFile" method="post" action="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill')}}">
						@csrf
						@method('PUT')
						<!--fileWrap start-->
						<div class="fileWrap">

							<!--fileHeader-->
							<div class="fileHeader">

								<div class="fileTitle">請求書</div>

								<div class="fileInfo">
									<span>{{$projectDetail->full_id}}</span>
									<span>No.<span>請{{$projectDetail->full_id}}-01</span></span>
									<div class="pickerBox">
										<label>請求日</label>
										<div class="pickerBoxWrap">
											@php
												$initBillingDate = isset($default['billing_date']) ? $default['billing_date'] : Carbon\Carbon::now()->format('Y-m-d');
											@endphp
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('billing_date')?' is-invalid':''}}" id="billing_date" name="billing_date" value="{{old('billing_date', $initBillingDate)}}" data-cut_off_day="{{$projectDetail->cut_off_day}}" data-payment_term="{{$projectDetail->payment_term}}" data-payment_day="{{$projectDetail->payment_day}}" data-planned_deposit_date="{{$projectDetail->planned_deposit_date}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
							</div>
							<!--fileHeader-->

							<!--fileMeta start-->
							<div class="fileMeta">

								<!--fileMetaLeft start-->
								<div class="fileMetaLeft">

									<div class="toName">{{$projectDetail->project->company->name}}御中<span>下記のとおりご請求申し上げます。</span></div>
									<div class="prjName">
										<div class="name">{{$projectDetail->subject}}</div>
										<div class="price"><span>請求金額</span><strong><span class="unit">&yen;</span>
												<div id="total2">{{number_format($detail->total)}}</div><span class="tax">（消費税込）</span>
											</strong></div>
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
											<th></th>
										</tr>
									</thead>
									<tbody class="sortable">

										@php
										$dataset = $detail->bill_details_with_index;
										$count = isset(old('name')[0]) ? count(old('name')) : $detail->max_detail_number;
										@endphp
										@for($index=1; $index<=$count; $index++) <tr>
											<td class="inDeleteBtn">
												@php
												$name = "";
												if (isset(old('name')[$index-1])) $name = old('name')[$index-1];
												else if (isset($dataset[$index])) $name = $dataset[$index]->name;
												@endphp
												<div>
													<input type="hidden" value="1"><a href="javascript:void(0);" class="deleteLine"><img src="{{asset('img/icon_delete_line.svg')}}" alt=""></a><input type="hidden" name="number[]" value="{{$index}}"><input type="text" name="name[]" id="name{{$index}}" value="{{$name}}">
												</div>
											</td>
											<td>
												@php
												$quantity = "";
												if (isset(old('quantity')[$index-1])) $quantity = old('quantity')[$index-1];
												else if (isset($dataset[$index])) $quantity = $dataset[$index]->quantity;
												@endphp
												<input type="text" name="quantity[]" class="numeric quantity{{$errors->has('quantity.'.($index-1))?' is-invalid':''}}" id="quantity{{$index}}" value="{{$quantity}}">
											</td>
											<td>
												@php
												$unit = "";
												if (isset(old('unit')[$index-1])) $unit = old('unit')[$index-1];
												else if (isset($dataset[$index])) $unit = $dataset[$index]->unit;
												@endphp
												<input type="text" name="unit[]" class="unit{{$errors->has('unit.'.($index-1))?' is-invalid':''}}" id="unit{{$index}}" value="{{$unit}}">
											</td>
											<td>
												@php
												$unit_price = "";
												if (isset(old('unit_price')[$index-1])) $unit_price = old('unit_price')[$index-1];
												else if (isset($dataset[$index])) $unit_price = $dataset[$index]->unit_price;
												@endphp
												<input type="text" name="unit_price[]" class="numeric unit_price{{$errors->has('unit_price.'.($index-1))?' is-invalid':''}}" id="unit_price{{$index}}" value="{{$unit_price}}">
											</td>
											<td>
												@php
												$price = "";
												if (isset(old('price')[$index-1])) $price = old('price')[$index-1];
												else if (isset($dataset[$index])) $price = $dataset[$index]->price;
												@endphp
												<input type="text" name="price[]" class="numeric price{{$errors->has('price.'.($index-1))?' is-invalid':''}}" id="price{{$index}}" value="{{$price}}">
											</td>
											<td>
												<a href="javascript:void(0);"><img src="{{asset('img/icon_drag_white.svg')}}" alt=""></a>
											</td>
											</tr>
											@endfor

									</tbody>
								</table>
								<div class="addLine">
									<a href="javascript:void(0);">行を追加</a>
								</div>
							</div>
							<!--fileContentsTop end-->

							<!--fileContentsBottom start-->
							<div class="fileContentsBottom">
								<div class="textarea">
									<textarea name="note" id="" cols="30" rows="10">{{old('note', $detail->note)}}</textarea>
								</div>
								<div class="fileContentsCalc">
									<div class="input-field">
										<label>小計</label>
										<input type="text" id="billing_price" name="billing_price" class="numeric total{{$errors->has('billing_price')?' is-invalid':''}}" tabindex="-1" readonly>
									</div>
									<div class="input-field">
										<label>消費税</label>
										<input type="text" id="tax" name="tax" class="numeric {{$errors->has('tax')?' is-invalid':''}}" value="{{old('tax',$detail['tax'])}}">
									</div>
									<div class="input-field">
										<label>合計</label>
										<input type="text" id="total" name="total" class="numeric total{{$errors->has('total')?' is-invalid':''}}" tabindex="-1" readonly>
									</div>
								</div>
							</div>
							<!--fileContentsBottom end-->

							<div class="fileContentsOrderNumber">注文書番号：{{old('order_number', $default->projectDetail->order_number)}}</div>


						</div>
						<!--fileWrap end-->

						@if(!$default->projectDetail->bill_needless)
						<!--btnArea start-->
						<div class="btnArea">
							@if(!in_array($default->projectDetail->bill_status,[3,31]))
							@can('write')
							<button type="button" class="submit waves-effect waves-light" id="submit-button">{{$buttonName}}</button>
							<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
							@endcan
							@endif
						</div>
						<!--btnArea end-->
						@endif
						<input type="hidden" name="planned_deposit_date" value="{{$projectDetail->planned_deposit_date}}">
						<input type="hidden" name="isRegistered" value="{{$isRegistered}}">

					</form>

				</div>
				<!--prdMod end-->


			</div>
			<!--oneColumn end-->

		</div>
		<!--mainContents end-->

	</div>
	<!--wrap end-->

	<form id="bill-delete-form" method="post" action="{{url('/proj/projects/'.$default->projectDetail->project_id.'/'.$default->projectDetail->detail_number.'/bill')}}" style="display: none;">
		@csrf
		@method('DELETE')
	</form>

	<!--scripts start-->
	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
	<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
	<script type="text/javascript">
		function countLine() {
			var count = $('tr.ui-sortable-handle').length;
			return count;
		}

		function getTaxRate() {
			let date = document.getElementById('billing_date').value;
			let taxes = @json($taxes);
			let tax = taxes.find(tax => tax.start_date <= date);
			if (!tax) return 0;
			return tax.rate;
		}

		$(document).ready(function() {
			$('.numeric').each(function() {
    			var num = addComma($(this).val());
				$(this).val(num);
			});
			setBillingPrice();
		});

		$(document).on('change', 'input.quantity', function(event) {
			var index = $(this).attr('id').substr('quantity'.length);
			calcPrice(index);
			calcBillingPrice();
		});
		$(document).on('change', 'input.unit_price', function(event) {
			var index = $(this).attr('id').substr('unit_price'.length);
			calcPrice(index);
			calcBillingPrice();
		});
		$(document).on('change', 'input.price', function(event) {
			calcBillingPrice();
		});

		$(document).on('click', '.datepicker-done', function() {
			var target = $(this).closest('.modal');
			setTimeout(function() {
				target.siblings('input').change();
			}, 100);
		});

		$('#billing_date').on('change', function(event) {

			let cutOffDay = $(this).data("cut_off_day");
			let paymentTerm = $(this).data("payment_term");
			let paymentDay = $(this).data("payment_day");

			if (!cutOffDay || !paymentTerm || !paymentDay) return;

			if (!$(this).val()) return;

			if(cutOffDay == "0"){
				cutOffDay = "30";
				paymentTerm = "01";
				paymentDay = "30";
			}

			let billingDate = new Date(editDate($(this).val()));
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

			let oldDate = $(this).data("planned_deposit_date");
			let newDate = depositYear+'-'+zeroPadding(depositMonth,2)+'-'+zeroPadding(depositDay,2);
			
			if (oldDate!==''&&oldDate!==newDate) {
				msg = '請求日が変更されたため、入金予定日が変わります。\n入金予定日を変更してよろしいですか？\n\n【変更前】 ' + oldDate + '　⇒　【変更後】 ' + newDate;

				if(confirm(msg)) {
					$('input[name="planned_deposit_date"]').val(newDate);
				}
			}
		});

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
		function zeroPadding(num,length){
		    return ('0000000000' + num).slice(-length);
		}

		$('.deleteLine').on('click', function(event) {
			setTimeout(calcBillingPrice, 1);
		});

		function calcBillingPrice() {
			var billingPrice = 0;
			for (var i = 1; i <= countLine(); i++) {
				var price = delComma($('#price' + i).val());
				if (price != "") {
					billingPrice += parseInt(price);
				}
			}
			$('#billing_price').val(addComma(billingPrice));
			var taxRate = getTaxRate();
			if ($('#parent_id').val() != "") {
				var tax = 0;
			} else {
				var tax = Math.round(billingPrice * taxRate);
			}
			var total = billingPrice + tax;
			$('#tax').val(addComma(tax));
			$('#total').val(addComma(total));
			$('#total2').html(total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
		}

		function setBillingPrice() {
			var billingPrice = 0;
			for (var i = 1; i <= countLine(); i++) {
				var price = delComma($('#price' + i).val());
				if (price != "") {
					billingPrice += parseInt(price);
				}
			}
			var tax = @json(old('tax',$detail['tax']));
			var total = Number(delComma(String(billingPrice))) + Number(delComma(String(tax)));
			$('#billing_price').val(addComma(billingPrice));
			$('#tax').val(addComma(tax));
			$('#total').val(addComma(total));
		}

		function calcPrice(index) {
			var price = "";
			var unitPrice = delComma($('#unit_price' + index).val());
			var quantity = delComma($('#quantity' + index).val());
			if (unitPrice != "" && quantity != "") {
				price = unitPrice * quantity;
			}
			$('#price' + index).val(addComma(price));
		}

		$('#bill-delete').on('click', function() {
			event.preventDefault();
			if (confirm('請求書を削除します。よろしいですか？')) {
				$('#bill-delete-form').submit();
			}
		});
		$('#tax').on('change', function() {
			var billingPrice = delComma($('#billing_price').val());
			var tax = delComma($(this).val());
			var total = Number(billingPrice) + Number(tax);
			$('#total').val(addComma(total));
			$('#total2').html(total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
		});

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
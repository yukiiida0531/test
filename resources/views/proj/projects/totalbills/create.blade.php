<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>合計請求書 | プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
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
									<span class="breadcrumb">合計請求書作成</span>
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
								<li><span>合計請求書</span></li>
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

					<!--prdModHeader start-->
					<div class="prdModHeader docHeader">

						<!--control start-->
						<div class="control">
							<ul>
							</ul>
						</div>
						<!--control end-->

						<!--item start-->
						<div class="item itemFlex">
							<div class="input-field noGrow">
								<div class="selectBox">
									{{config('common.billStatus')[1]}}
								</div>
							</div>
						</div>
						<!--item end-->

					</div>
					<!--prdModHeader end-->



						<form id="form" class="makeFile" method="post" action="{{url('/proj/totalbills')}}">
              @csrf
							<!--fileWrap start-->
							<div class="fileWrap">

								<!--fileHeader-->
								<div class="fileHeader">

									<div class="fileTitle">合計請求書</div>

									<div class="fileInfo">
										<span>xxxxxxxxxxxxxxx</span>
										<span>No.<span>請xxxxxxxxxxxxx-01</span></span>
										<div class="pickerBox">
											<label>請求日</label>
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('billing_date')?' is-invalid':''}}" id="billing_date" name="billing_date" value="{{old('billing_date',  date('Y-m-d'))}}">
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

										<div class="toName">{{$detailData['company']->name}} 御中<span>下記のとおりご請求申し上げます。</span></div>

										<div class="prjName">
											<div class="name">
												<div class="input-field">
													<input type="text" class="long{{$errors->has('title')?' is-invalid':''}}" name="title" value={{old('title', '合計請求書')}}>
												</div>
											</div>
											<div class="price"><span>請求金額</span><strong><span class="unit">&yen;</span><div id="total2">金額</div><span class="tax">（消費税込）</span></strong></div>
										</div>

									</div>
									<!--fileMetaLeft end-->

									<!--fileMetaRight start-->
									<div class="fileMetaRight">

										<div class="name">{{$detailData['groupCompany']->full_name}}</div>
										<address>〒{{$detailData['groupCompany']->postal_code}}<br>{{$detailData['groupCompany']->address1}}{{$detailData['groupCompany']->address2}}<br>TEL:{{$detailData['groupCompany']->tel}} FAX:{{$detailData['groupCompany']->fax}}</address>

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
									<input type="hidden" name="project_bill_id" value="{{$detailData['projectBillIds']}}">
									<input type="hidden" name="merge_type" value="{{$detailData['mergeType']}}">
									<table>
										<thead>
											<tr>
												<th>品名</th>
												<th>数量</th>
												<th>単位</th>
												<th style="width:100px">単価</th>
												<th style="width:100px">金額</th>
											</tr>
										</thead>
										<tbody class="sortable">

											@php
												$details = $detailData['details'];
												$count = isset(old('name')[0]) ? count(old('name')) : $detailData['maxDetailNumber'];
											@endphp
											@for($index=1; $index<=$count; $index++)
											@php
												$detailType = 1;
												if(isset($details[$index])) {
													$detailType = $details[$index]['detail_type'];
												}
											@endphp
											@if ($detailType == 1 || $detailType == 3)
											<tr>
												<td>
													@php
														$name = "";
														if (isset(old('name')[$index-1])) $name = old('name')[$index-1];
														else if (isset($details[$index])) $name = $details[$index]['name'];
														if ($detailType==3) $name = '    '.$name;
													@endphp
													<input type="hidden" name="detail_type[]" value="{{$detailType}}"><input type="hidden" name="number[]" value="{{$index}}"><input type="text" name="name[]" id="name{{$index}}" value="{{$name}}">
												</td>
												<td>
													@php
														$quantity = "";
														if (isset(old('quantity')[$index-1])) $quantity = old('quantity')[$index-1];
														else if (isset($details[$index])) $quantity = $details[$index]['quantity'];
													@endphp
													<input type="text" name="quantity[]" class="numeric quantity{{$errors->has('quantity.'.($index-1))?' is-invalid':''}}" id="quantity{{$index}}" value="{{$quantity}}">
												</td>
												<td>
													@php
														$unit = "";
														if (isset(old('unit')[$index-1])) $unit = old('unit')[$index-1];
														else if (isset($details[$index])) $unit = $details[$index]['unit'];
													@endphp
													<input type="text" name="unit[]" class="unit{{$errors->has('unit.'.($index-1))?' is-invalid':''}}" id="unit{{$index}}" value="{{$unit}}">
												</td>
												<td>
													@php
														$unit_price = "";
														if (isset(old('unit_price')[$index-1])) $unit_price = old('unit_price')[$index-1];
														else if (isset($details[$index])) $unit_price = $details[$index]['unit_price'];
													@endphp
													<input type="text" name="unit_price[]" class="numeric unit_price{{$errors->has('unit_price.'.($index-1))?' is-invalid':''}}" id="unit_price{{$index}}" value="{{$unit_price}}">
												</td>
												<td>
													@php
														$price = "";
														if (isset(old('price')[$index-1])) $price = old('price')[$index-1];
														else if (isset($details[$index])) $price = $details[$index]['price'];
													@endphp
													<input type="text" name="price[]" class="numeric price project_price{{$errors->has('price.'.($index-1))?' is-invalid':''}}" id="price{{$index}}" value="{{$price}}">
												</td>
											</tr>
											@elseif ($detailType == 2)
											<tr>
												<td>
													<input type="hidden" name="detail_type[]" value="{{$detailType}}"><input type="hidden" name="number[]" value="{{$index}}"><input type="hidden" name="name[]" id="name{{$index}}" value="">
												</td>
												<td>
													<input type="hidden" name="quantity[]" class="numeric quantity" value="">
												</td>
												<td>
													<input type="hidden" name="unit[]" class="unit" value="">
												</td>
												<td>
													消費税<input type="hidden" name="unit_price[]" class="numeric unit_price" value="">
												</td>
												<td>
													@php
														$price = "";
														if (isset(old('price')[$index-1])) $price = old('price')[$index-1];
														else if (isset($details[$index])) $price = $details[$index]['price'];
													@endphp
													<input type="text" name="price[]" class="numeric price project_tax{{$errors->has('price.'.($index-1))?' is-invalid':''}}" id="price{{$index}}" data-detail_type="true" value="{{old('price', $price)}}">
												</td>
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
										<textarea name="note" id="" cols="30" rows="10">{{old('note')}}</textarea>
									</div>
									<div class="fileContentsCalc">
										<div class="input-field">
											<label>小計</label>
											<input type="text" class="numeric total{{$errors->has('billing_price')?' is-invalid':''}}" id="billing_price" name="billing_price" readonly tabindex="-1">
										</div>
										<div class="input-field">
											<label>消費税</label>
											<input type="text" class="numeric total{{$errors->has('tax')?' is-invalid':''}}" id="tax" name="tax">
										</div>
										<div class="input-field">
											<label>合計</label>
											<input type="text" class="numeric total{{$errors->has('total')?' is-invalid':''}}" id="total" name="total" readonly tabindex="-1">
										</div>
									</div>
								</div>
								<!--fileContentsBottom end-->

								<div class="fileContentsOrderNumber">注文書番号：{{$detailData['orderNumbers']}}</div>


							</div>
							<!--fileWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<button type="button" class="submit waves-effect waves-light" id="submit-button">登録</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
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
		<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script type="text/javascript">
			$('#submit-button').on('click', function() {
				$('.numeric').each(function() {
					var num = delComma($(this).val());
					$(this).val(num);
				});
				$(this).prop('disabled', true);
				$('#form').submit();
			});

		function countLine() {
			var count = $('tr.ui-sortable-handle').length;
			return count;
		}

		function getTaxRate() {
			let date = document.getElementById('billing_date').value;
			let taxes = @json($taxes);
			let tax = taxes.find(tax => tax.start_date <= date);
			return tax.rate;
		}

		$(document).ready(function(){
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

		$('#billing_date').on('change', function(event) {
			calcBillingPrice();
		});

		function setBillingPrice() {
			var billingPrice = 0;
			for(var i=1; i<=countLine(); i++) {
				var price = delComma($('#price'+i).val());
				if (price != "") {
					billingPrice+=parseInt(price);
				}
			}
			let mergeType = {{$detailData['mergeType']}};
			if (mergeType == 1) {
				let billingPrice = 0;
				let tax = 0;
				$('.project_price').each(function(index, element){
					billingPrice += Number(delComma($(element).val()));
					$('#billing_price').val(addComma(billingPrice));
				});
				$('.project_tax').each(function(index, element){
					tax += Number(delComma($(element).val()));
					$('#tax').val(addComma(tax));
				});
				$('#billing_price').val(addComma(billingPrice));
				let total = billingPrice + tax;
				$('#total').val(addComma(total));
				$('#total2').html($('#total').val());
				$('#tax').attr('readonly',true);
			} else {
				$('#billing_price').val(addComma(billingPrice));
				var tax = @json(old('tax'));
				if (tax===null) {
					var taxRate = getTaxRate();
					var tax = Math.round(billingPrice * taxRate);
				}

				var total = Number(delComma(String(billingPrice))) + Number(delComma(String(tax)));
				$('#tax').val(addComma(tax));
				$('#total').val(addComma(total));
				$('#total2').html($('#total').val());
				$('#tax').attr('readonly',false);
			}
		}

		function calcBillingPrice() {
			var billingPrice = 0;
			for(var i=1; i<=countLine(); i++) {
				var price = delComma($('#price'+i).val());
				if (price != "") {
					billingPrice+=parseInt(price);
				}
			}
			let mergeType = {{$detailData['mergeType']}};
			if (mergeType == 1) {
				let billingPrice = 0;
				let tax = 0;
				$('.project_price').each(function(index, element){
					billingPrice += Number(delComma($(element).val()));
					$('#billing_price').val(addComma(billingPrice));
				});
				$('.project_tax').each(function(index, element){
					tax += Number(delComma($(element).val()));
					$('#tax').val(addComma(tax));
				});
				$('#billing_price').val(addComma(billingPrice));
				let total = billingPrice + tax;
				$('#total').val(addComma(total));
				$('#total2').html($('#total').val());
				$('#tax').attr('readonly',true);
			} else {
				$('#billing_price').val(addComma(billingPrice));
				var taxRate = getTaxRate();
				var tax = Math.round(billingPrice * taxRate);
				var total = billingPrice + tax;
				$('#tax').val(addComma(tax));
				$('#total').val(addComma(total));
				$('#total2').html($('#total').val());
				$('#tax').attr('readonly',false);
			}
		}

		function calcPrice(index) {
			var price = "";
			var unitPrice = delComma($('#unit_price'+index).val());
			var quantity = delComma($('#quantity'+index).val());
			if (unitPrice != "" && quantity != "") {
			price = unitPrice * quantity;
			}
			$('#price'+index).val(addComma(price));
		}

		$('#tax').on('change', function() {
			var billingPrice = delComma($('#billing_price').val());
			var tax = delComma($(this).val());
			var total = Number(billingPrice) + Number(tax);
			$('#total').val(addComma(total));
			$('#total2').html($('#total').val());
		});

		</script>
		<!--scripts end-->

	</body>
</html>

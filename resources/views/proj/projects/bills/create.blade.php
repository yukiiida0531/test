<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>請求書追加 | プロジェクト詳細 |  プライムグループ社内システム</title>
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
									@if(isset($search) && $search['type'] == 'projects')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">請求書作成</span>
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
								<li><span>請求書</span></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/delivery')}}">納品書</a></li>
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
								@if($projectDetail->detail_number>1&&$projectDetail->bill_status==1&&!isset($prev))
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill/copy')}}" class="waves-effect waves-light" ><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">前回請求書コピー</a></li>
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
													$initBillingDate = isset($projectDetail->billing_date) ? $projectDetail->billing_date : Carbon\Carbon::now()->format('Y-m-d');
												@endphp
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('billing_date')?' is-invalid':''}}" id="billing_date" name="billing_date" value="{{old('billing_date', $initBillingDate)}}">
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
											<div class="price"><span>請求金額</span><strong><span class="unit">&yen;</span><div id="total2">{{number_format($default->total)}}</div><span class="tax">（消費税込）</span></strong></div>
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
												$dataset = $default->quotation_details_with_index;
												$count = isset(old('name')[0]) ? count(old('name')) : $default->max_detail_number;
											@endphp
                      @for($index=1; $index<=$count; $index++)
											<tr>
												<td  class="inDeleteBtn">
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
													<a href="javascript:void(0);"><img src="{{asset('img/icon_drag_white.svg')}}" alt=""></a></td>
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
										<textarea name="note" id="" cols="30" rows="10">{{old('note', $default->note)}}</textarea>
									</div>
									<div class="fileContentsCalc">
									<div class="input-field">
										<label>小計</label>
										<input type="text" id="billing_price" name="billing_price" class="numeric total{{$errors->has('billing_price')?' is-invalid':''}}" tabindex="-1" readonly>
									</div>
									<div class="input-field">
										<label>消費税</label>
										<input type="text" id="tax" name="tax" class="numeric{{$errors->has('tax')?' is-invalid':''}}" value="{{old('tax')}}">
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

							<!--btnArea start-->
							<div class="btnArea">
								@can('write')
								<button type="button" class="submit waves-effect waves-light" id="submit-button">登録</button>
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

		<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script type="text/javascript">
			$('#submit-button').on('click', function() {
				$bill_status = {{$default->projectDetail->bill_status}};
				if ({{$default->projectDetail->bill_status}}==19) {
					alert ('請求状態が「請求なし」の時は、請求書を登録できません。\n請求書を登録するには、請求状態を「未請求」に変更してから登録してください。');
					return false;
				} else {
					$(this).prop('disabled', true);
					$('.numeric').each(function() {
    					var num = delComma($(this).val());
						$(this).val(num);
					});
					$('#form').submit();
				}
			});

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

			$(document).on('click', '.datepicker-done', function(){
					var target = $(this).closest('.modal');
					setTimeout(function(){
						target.siblings('input').change();
					},100);
			});

			$('#billing_date').on('change', function(event) {
				calcBillingPrice();
			});
			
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
				var tax = Math.round(billingPrice * taxRate);
				var total = billingPrice + tax;
				$('#tax').val(addComma(tax));
				$('#total').val(addComma(total));
				$('#total2').html($('#total').val());
			}

			function setBillingPrice() {
				var billingPrice = 0;
				for (var i = 1; i <= countLine(); i++) {
					var price = delComma($('#price' + i).val());
					if (price != "") {
						billingPrice += parseInt(price);
					}
				}
				var tax = @json(old('tax',$default['tax']));
				if (tax===null) tax = 0;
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

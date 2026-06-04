<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>見積書 | プロジェクト詳細 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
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
									@if(isset($search) && $search['type'] == 'projects')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									@if(isset($search) && $search['type'] == 'bills_shipping')
									<a href="{{url('/proj/bills/shipping')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">見積書</span>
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
								<li><span>見積書</span></li>
                <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill')}}">請求書</a></li>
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
								@can('write')
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">新規作成</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations/'.$default->quotation_number.'/duplicate')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_copy_stroke.svg')}}" alt="">複製</a></li>
								@endcan
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations/'.$default->quotation_number.'/export')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations/'.$default->quotation_number.'/export/1')}}" class="waves-effect waves-light" onClick="javascript:OnDownloadClick();"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード(件名あり)</a></li>
								@can('delete')
								<li><a href="" class="waves-effect waves-light" id="quotation-delete"><img src="{{asset('img/icon_delete_fill.svg')}}" alt="">削除</a></li>
								@endcan
							</ul>
						</div>
						<!--control end-->

						<div class="fileConfirm">
							<div class="checkbox">
								<label>
									@php $confirm = $projectDetail->confirmed_quotation_id == $default->id; @endphp
									<input type="checkbox" class="filled-in" name="confirm" {{old('confirm', $confirm) ? 'checked' : ''}} form="form">
									<span>見積確定</span>
								</label>
							</div>
						</div>

					</div>
					<!--prdModHeader end-->

						<form id="form" class="makeFile" method="post" action="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations/'.$default->quotation_number)}}">
							@csrf

							<!--fileWrap start-->
							<div class="fileWrap">

								<!--fileHeader-->
								<div class="fileHeader">

									<div class="fileTitle">見積書</div>

									<div class="fileInfo">
										<span>{{$projectDetail->full_id}}</span>
										<span>No.<span>見{{$projectDetail->full_id}}-{{$default->quotation_number}}</span></span>
										<div class="pickerBox">
											<label style="min-width:6em">見積日</label>
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('quoted_date')?' is-invalid':''}}" id="quoted_date" name="quoted_date" value="{{old('quoted_date', $default->quoted_date)}}">
												<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
											</div>
										</div>
										<div class="pickerBox">
											<label style="min-width:6em">見積有効期限</label>
											<div class="pickerBoxWrap">
												<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('quoted_limit_date')?' is-invalid':''}}" id="quoted_limit_date" name="quoted_limit_date" value="{{old('quoted_limit_date',$default->quoted_limit_date)}}">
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

										<div class="toName">{{$projectDetail->project->company->name}}御中<span>下記の通りお見積り申し上げます。</span></div>

										<div class="prjName">
											<div class="name">{{$projectDetail->subject}}</div>
											<div class="price"><span>御見積金額</span><strong><span class="unit">&yen;</span><div id="total2">{{number_format($default->total)}}</div><span class="tax">（消費税込）</span></strong></div>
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
											<input type="text" id="quoted_price" name="quoted_price" class="numeric total{{$errors->has('quoted_price')?' is-invalid':''}}" tabindex="-1" readonly>
										</div>
										<div class="input-field">
											<label>消費税</label>
											<input type="text" id="tax" name="tax" class="numeric {{$errors->has('tax')?' is-invalid':''}}" value="{{old('tax',$default['tax'])}}">
									</div>
										<div class="input-field">
											<label>合計</label>
											<input type="text" id="total" name="total" class="numeric total{{$errors->has('total')?' is-invalid':''}}" tabindex="-1" readonly>
										</div>
									</div>

								</div>
								<!--fileContentsBottom end-->


							</div>
							<!--fileWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								@can('write')
								<button type="button" class="submit waves-effect waves-light" id="submit-button">更新</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
								@endcan
							</div>
							<!--btnArea end-->

						</form>

						<div class="searchResult fullWidth">

						<!--searchResultContents start-->
						<div class="searchResultContents">
							<table class="highlight">
								<thead>
									<tr class="centered">
										<th></th>
										<th>見積コード</th>
										<th>件名</th>
										<th>合計金額</th>
										<th>見積日</th>
										<th>ステータス</th>
									</tr>
								</thead>
								<tbody>

									@foreach($projectDetail->projectQuotations as $quotation)
									<tr data-href="{{url('/proj/projects/'.$quotation->projectDetail->project_id.'/'.$quotation->projectDetail->detail_number.'/quotations/'.$quotation->quotation_number.'/edit')}}">
										<td>
											<div class="radioBox toggleTrigger">
												<label>
													<input class="with-gap" name="payMonth" type="radio" disabled @if($quotation->quotation_number==$default->quotation_number) checked @endif/>
													<span></span>
												</label>
											</div>
										</td>
										<td>{{$quotation->full_quotation_number}}</td>
										<td class="alignLeft">{{$projectDetail->subject}}</td>
										<td class="alignRight">{{number_format($quotation->quoted_price)}}</td>
										<td>{{$quotation->quoted_date}}</td>
										<td>@if($quotation->id == $projectDetail->confirmed_quotation_id)見積確定@endif</td>
									</tr>
									@endforeach

								</tbody>
							</table>
						</div>
						<!--searchResultContents end-->
					</div>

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

		<form id="quotation-delete-form" method="post" action="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations/'.$default->quotation_number)}}" style="display: none;">
			@csrf
			@method('DELETE')
		</form>

	<!--scripts start-->
	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
    <script type="text/javascript">

		function countLine() {
			var count = $('tr.ui-sortable-handle').length;
			return count;
		}

		function getTaxRate() {
			let date = document.getElementById('quoted_date').value;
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
			setQuotedPrice();
		});

		$(document).on('change', 'input.quantity', function(event) {
			var index = $(this).attr('id').substr('quantity'.length);
			calcPrice(index);
			calcQuotedPrice();
		});
		$(document).on('change', 'input.unit_price', function(event) {
			var index = $(this).attr('id').substr('unit_price'.length);
			calcPrice(index);
			calcQuotedPrice();
		});
		$(document).on('change', 'input.price', function(event) {
			calcQuotedPrice();
		});

		$(document).on('click', '.datepicker-done', function(){
				var target = $(this).closest('.modal');
				setTimeout(function(){
					target.siblings('input').change();
				},100);
		});

		$('#quoted_date').on('change', function(event) {
			calcQuotedPrice();
			setQuotedLimitDate();
		});
	  
		$('.deleteLine').on('click', function(event) {
			setTimeout(calcQuotedPrice, 1);
		});

		function calcQuotedPrice() {
			var quotedPrice = 0;
			for(var i=1; i<=countLine(); i++) {
				var price = delComma($('#price' + i).val());
				if (price != "") {
					quotedPrice+=parseInt(price);
				}
			}
			$('#quoted_price').val(addComma(quotedPrice));
			var taxRate = getTaxRate();
			var tax = Math.round(quotedPrice * taxRate);
			var total = quotedPrice + tax;
			$('#tax').val(addComma(tax));
			$('#total').val(addComma(total));
			$('#total2').html($('#total').val());
		}

		function setQuotedPrice() {
			var quotedPrice = 0;
			for(var i=1; i<=countLine(); i++) {
				var price = delComma($('#price' + i).val());
				if (price != "") {
					quotedPrice+=parseInt(price);
				}
			}
			var tax = @json(old('tax',$default['tax']));
			if (tax===null) tax = 0;
			var total = Number(delComma(String(quotedPrice))) + Number(delComma(String(tax)));
			$('#quoted_price').val(addComma(quotedPrice));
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
			var quotedPrice = delComma($('#quoted_price').val());
			var tax = delComma($(this).val());
			var total = Number(quotedPrice) + Number(tax);
			$('#total').val(addComma(total));
			$('#total2').html($('#total').val());
		});

		function getNextMonthDate(date) {
			let baseDate = new Date(date);
			let targetDate = new Date(date);
			if (isNaN(baseDate)) return false;
			targetDate.setMonth(baseDate.getMonth() + 1);
			if (targetDate.getDate() < baseDate.getDate()) {
				targetDate.setDate(0);
			}
			targetDate = targetDate.getFullYear() + '-' + ('00' + (targetDate.getMonth() +1)).slice(-2)  + '-' + ('00' + targetDate.getDate()).slice(-2);
			return targetDate;
		}
		function setQuotedLimitDate() {
			let nextMonthDate = getNextMonthDate(editDate($('#quoted_date').val()));
			if (nextMonthDate != false) {
				$('#quoted_limit_date').val(nextMonthDate);
			}
		}

		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
    			var num = delComma($(this).val());
				$(this).val(num);
			});
			
			$('#form').submit();
		});

		$('#quotation-delete').on('click', function() {
			event.preventDefault();
			if(confirm('見積書を削除します。よろしいですか？')) {
				$('#quotation-delete-form').submit();
			}
		});

    </script>
	<!--scripts end-->

	</body>
</html>

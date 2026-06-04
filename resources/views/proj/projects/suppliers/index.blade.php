<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>発注管理 | プロジェクト詳細 |  プライムグループ社内システム</title>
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
									@if(isset($search) && $search['type'] == 'bills_shipping')
									<a href="{{url('/proj/bills/shipping')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">発注管理</span>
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
								<li><span>発注管理</span></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/tasks')}}">タスク管理</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/cost')}}">コスト管理</a></li>
								@if($projectDetail->project->bill_type != 0)
								@if($projectDetail->project->bill_type != 2 || $projectDetail->detail_number == 1)
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations')}}">見積書</a></li>
								@endif
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill')}}">請求書</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/delivery')}}">納品書</a></li>
								@endif
							</ul>
						</div>
						<!--tab end-->

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<div class="bgFillTitle">
							<span>{{$projectDetail->full_id}}</span>
							<span>{{$projectDetail->subject}}</span>
						</div>


					<!--searchResult start-->
					<div class="searchResult fullWidth">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--rightContents start-->
								<div class="rightContents">
									@can('write')
									<a href="javascript:void(0);" data-target="modal1" class="waves-effect waves-light modal-trigger"><img src="{{url('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
									@endcan
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

							@if(count($suppliers) > 0)

							<!--searchResultContents start-->
							<div class="searchResultContents">
								<table class="highlight">
									<thead>
										<tr class="centered">
											<th>番号</th>
											<th>取引先コード</th>
											<th>発注先</th>
											<th>発注種別</th>
											<th>担当者</th>
											<th>契約更新日</th>
											<th>発注予算(税抜)</th>
											<th>支払予定日</th>
											<th>支払状態</th>
										</tr>
									</thead>
									<tbody>

										@foreach ($suppliers as $supplier)

										<tr class="modal-trigger" data-target="modal3">
											<td class="supplier_number" data-approval_code="{{$supplier->approval_code}}" data-note="{{$supplier->note}}" data-original="{{$supplier->original}}">{{$supplier->supplier_number}}</td>
											<td class="company_id">{{str_pad($supplier->company_id, 5, 0, STR_PAD_LEFT)}}</td>
											<td class="alignLeft">{{$supplier->company->name}}
												@isset($supplier->sundry_company_name)
												（{{$supplier->sundry_company_name}}）
												@endisset
												<input type="hidden" class="company_name" value="{{$supplier->company->name}}">
												<input type="hidden" class="sundry_company_name" value="{{$supplier->sundry_company_name}}">
											</td>
											<td class="order_id" data-order_id="{{$supplier->order_id}}">{{$supplier->order->name}}</td>
											<td class="user_id" data-user_id="{{$supplier->user_id}}">{{$supplier->user->last_name}}</td>
											<td class="renewal_date" data-started_date="{{$supplier->started_date}}" data-ended_date="{{$supplier->ended_date}}">{{$supplier->order->renew ? $supplier->renewal_date : 'ー'}}</td>
											<td class="alignRight order_price" data-order_price="{{$supplier->order_price}}">{{number_format($supplier->order_price)}} 円</td>
											<td class="payment_date">{{$supplier->payment_date}}</td>
											<td class="payment_status" data-payment_status="{{$supplier->payment_status}}">{{config('common.paymentStatus')[$supplier->payment_status]}}</td>
										</tr>

                    @endforeach

									</tbody>
								</table>
							</div>
							<!--searchResultContents end-->
							@endif

					</div>
					<!--searchResult end-->


					</div>
					<!--prdMod end-->


				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

				  <!-- modal(新規追加) start -->
					<div id="modal1" class="modal">
							<div class="modal-content">
								<div class="title">発注先情報追加</div>

								<form action="">

								<!--item start-->
								<div class="item itemFlex paddingHalf">
									<div class="input-field">
										<label for="orderPerson">発注先</label>
										<div class="orderPersonWrap">
											<input placeholder="取引先コード" readonly type="text" class="short" name="company_id" id="company-id" >
											<span id="company-name"></span>
										</div>
										<input type="text" id="sundry-company-name" style="display:none" name="sundry_company_name" value=""}}>
										<a href="" data-target="modal2" class="waves-effect waves-light modal-trigger searchCode">検索</a>
										<input type="hidden" id="company-name2" readonly name="company_name" value=""}}>
										<input type="hidden" id="cut-off-day" readonly value=""}}>
										<input type="hidden" id="payment-term" readonly value=""}}>
										<input type="hidden" id="payment-day" readonly value=""}}>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex paddingHalf">
										<label>発注種別</label>
										<select class="browser-default" name="order_id" id="order_id">
											<option value="" disabled selected>選択してください。</option>
											@foreach($orders as $index => $order)
	                    <option value="{{$index}}">{{$order['name']}}</option>
	                    @endforeach
										</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex paddingHalf">
										<label>担当者</label>
										<select class="browser-default" name="user_id" id="user_id">
											<option value="" disabled selected>選択してください。</option>
											@foreach($users as $pic)
											@if ($pic['retired']=='0')
						                    <option value="{{$pic['id']}}">{{$pic['name']}}</option>
	                					    @endif
											@endforeach
										</select>
								</div>
								<!--item end-->

								<div class="item" id="extra"></div>

								<!--item start-->
								<div class="item itemFlex paddingHalf">
									<div class="input-field">
										<label>発注予算(税抜)</label>
										<input type="text" class="numeric" name="order_price" id="order_price">
										<span class="unit">円</span>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex paddingHalf">
									<div class="title">支払予定日</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format" id="payment_date" name="payment_date">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex paddingHalf">
									<label>支払状態</label>
									<select class="browser-default" name="payment_status" id="payment_status">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.paymentStatus') as $index => $value)
										<option value="{{$index}}">{{$value}}</option>
										@endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex paddingHalf">
									<div class="input-field">
										<label>稟議書番号</label>
										<input type="text" id="approval_code" name="approval_code" >
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex paddingHalf">
									<div class="title">備考</div>
									<div class="input-field">
										<textarea class name="note" id="note" cols="30" rows="10"></textarea>
									</div>
								</div>
								<!--item end-->

								<!--btnArea start-->
								<div class="btnArea">
									<a href="" class="waves-effect waves-light link" id="supplier-add">登録</a>
									<a href="" class="modal-close waves-effect waves-light button">閉じる</a>
								</div>
								<!--btnArea end-->


								</form>
							</div>
						</div>
						<!--modal(新規追加) end-->



			<!--modal(発注先検索) start-->
			<div id="modal2" class="modal">
					<div class="modal-content">
							<div class="title">発注先検索</div>
							<form action="">

								<!--itemWrap start-->
								<div class="itemWrap">

									<!--item start-->
									<div class="item t5">
										<div class="input-field">
											<label>取引先コード</label>
											<input type="text" class="" name="code" id="search_company_id">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item t5">
										<div class="input-field">
											<label>取引先名</label>
											<input type="text" class="long" name="code" id="search_company_name">
										</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light link" id="search_suppliers">検索</a>
								<a href="javascript:void(0);" class="waves-effect waves-light button" onclick="clearSupplierSearch();">クリア</a>
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
							</div>
							<!--btnArea end-->

							</form>

							<div id="modal-result"></div>

					</div>
				</div>
				<!--modal(発注先検索) end-->

				<!-- modal(新規追加) start -->
				<div id="modal3" class="modal">
					<div class="modal-content">
						<div class="title">発注先情報編集</div>

						<form action="">

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label for="orderPerson">発注先</label>
								<input placeholder="コード" type="text" class="short" name="company_id" id="update_company_id" readonly value="">
								<span id="update_company_name"></span>
								<input type="text" id="update_sundry_company_name" value="">
								<input type="hidden" id="update_supplier_number" value="">
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
								<label>発注種別</label>
								<select class="browser-default" name="order_id" id="update_order_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($orders as $index => $order)
									<option value="{{$index}}">{{$order['name']}}</option>
									@endforeach
								</select>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
								<label>担当者</label>
								<select class="browser-default" name="user_id" id="update_user_id">
									<option value="" disabled selected>選択してください。</option>
									@foreach($users as $pic)
									<option value="{{$pic['id']}}">{{$pic['name']}}</option>
									@endforeach
								</select>
						</div>
						<!--item end-->

						<div class="item" id="update_extra"></div>

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>発注予算(税抜)</label>
								<input type="text" class="numeric" name="order_price" id="update_order_price">
								<span class="unit">円</span>
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="title">支払予定日</div>
							<div class="pickerBox">
								<div class="pickerBoxWrap">
									<input placeholder="2020-04-01" type="text" class="date-format" id="update_payment_date" name="payment_date">
									<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
								</div>
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<label>支払状態</label>
							<select class="browser-default" name="payment_status" id="update_payment_status">
								<option value="" disabled selected>選択してください。</option>
								@foreach(config('common.paymentStatus') as $index => $value)
								<option value="{{$index}}">{{$value}}</option>
								@endforeach
							</select>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="input-field">
								<label>稟議書番号</label>
								<input type="text" id="update_approval_code" name="approval_code" >
							</div>
						</div>
						<!--item end-->

						<!--item start-->
						<div class="item itemFlex paddingHalf">
							<div class="title">備考</div>
							<div class="input-field">
								<textarea class name="note" id="update_note" cols="30" rows="10"></textarea>
							</div>
						</div>
						<!--item end-->

						<!--btnArea start-->
						<div class="btnArea">
							@can('write')
							<a href="" class="waves-effect waves-light link" id="supplier-update">更新</a>
							@endcan
							@can('delete')
							<a href="" class="waves-effect waves-light button" id="supplier-delete">削除</a>
							@endcan
							<a href="" class="modal-close waves-effect waves-light button">閉じる</a>
						</div>
						<!--btnArea end-->

						</form>
					</div>
				</div>
				<!--modal(新規追加) end-->

		<!--scripts start-->
	    <script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
			$('.modal-trigger').on('click', function() {
				if ($(this).data('target') == 'modal3') {
					let orderId = $(this).find('td.order_id').data('order_id');
					changeOrder(orderId, true);

					let users = @json($users);
					$('#update_user_id').children().remove();
					option = $('<option>').val('').prop('selected', true).text("{{config('common.select_caption')['']}}");
					$('#update_user_id').append(option);

					for(userId in users) {
						if(users[userId].retired==0||users[userId].id == $(this).find('td.user_id').data('user_id')) {
							option = $('<option>').val(users[userId].id).text(users[userId].name);
							$('#update_user_id').append(option);
						}
					}

					$('#update_supplier_number').val($(this).find('td.supplier_number').text());
					$('#update_company_id').val($(this).find('td.company_id').text());
					$('#update_company_name').text($(this).find('input.company_name').val());
					if ($('#update_company_id').val() == {{config('common.sundry_company_id')}}) {
						$('#update_sundry_company_name').val($(this).find('input.sundry_company_name').val());
						$('#update_sundry_company_name').css('display', 'block');
					} else {
						$('#update_sundry_company_name').css('display', 'none');
					}
					$('#update_user_id').val($(this).find('td.user_id').data('user_id'));
					$('#update_order_id').val(orderId);
					$('#update_order_price').val(addComma($(this).find('td.order_price').data('order_price')));
					$('#update_payment_date').val($(this).find('td.payment_date').text());
					$('#update_payment_status').val($(this).find('td.payment_status').data('payment_status'));
					$('#update_approval_code').val($(this).find('td.supplier_number').data('approval_code'));
					$('#update_started_date').val($(this).find('td.renewal_date').data('started_date'));
					$('#update_ended_date').val($(this).find('td.renewal_date').data('ended_date'));
					$('#update_renewal_date').val($(this).find('td.renewal_date').text());
					$('#update_note').val($(this).find('td.supplier_number').data('note'));

					let original = $(this).find('td.supplier_number').data('original');
					for(let key in original) {
						$('#update_'+key).val(original[key]);
					}


				}
			});

			let isSubmit = false;
			let isFailure = false;

			$('#supplier-add').on('click', function(){
				if (!isSubmit||isFailure) {
					buttonEnabled = false;
					let url="{{url('/api/projects/suppliers/add')}}";
					let order = orders[$('#order_id').val()];
					let data = {
						project_id : "{{$projectDetail->project_id}}",
						detail_number : "{{$projectDetail->detail_number}}",
						company_id : $('#company-id').val(),
						sundry_company_name : $('#sundry-company-name').val(),
						order_id : $('#order_id').val(),
						order_price : delComma($('#order_price').val()),
						payment_date : $('#payment_date').val(),
						payment_status : $('#payment_status').val(),
						user_id : $('#user_id').val(),
						approval_code : $('#approval_code').val(),
						note : $('#note').val(),
						started_date : $('#started_date').val(),
						ended_date : $('#ended_date').val(),
						renewal_date : $('#renewal_date').val(),
					};

					let items = typeof order === 'undefined' ? {} : JSON.parse(order.items);
					for(let key in items) {
							data[key] = $('#'+key).val();
					}
					$.ajax(url, {
							type:'post',
							dataType:'json',
							data: data
						})
					.done(function(data) {
							buttonEnabled = true;
							$('.is-invalid').removeClass('is-invalid');
							$('span.invalid-feedback').remove();
							if (data.header.status == 'failure') {
								for (let key in data.response.errors) {
									let target = $('#modal1').find('[name="'+key+'"]');
									target.addClass('is-invalid');
									let html = '<span class="invalid-feedback" role="alert"><strong>' + data.response.errors[key] + '</strong></span>';
									target = target.next().length ? target.next() : target;
									if (target.hasClass('datepicker-modal')) target = target.parent();
									target.after(html);
								}
								isFailure = true;
							} else {
								window.location.href = "{{request()->fullUrl()}}";
							}
					})
					isSubmit = true;
				}
				return false;
			});

			$('#supplier-update').on('click', function(){
				if (!isSubmit||isFailure) {
					let url="{{url('/api/projects/suppliers/update')}}";
					let order = orders[$('#update_order_id').val()];
					let data = {
						project_id : "{{$projectDetail->project_id}}",
						detail_number : "{{$projectDetail->detail_number}}",
						supplier_number : $('#update_supplier_number').val(),
						company_id : $('#update_company_id').val(),
						sundry_company_name : $('#update_sundry_company_name').val(),
						order_id : $('#update_order_id').val(),
						order_price : delComma($('#update_order_price').val()),
						payment_date : $('#update_payment_date').val(),
						payment_status : $('#update_payment_status').val(),
						user_id : $('#update_user_id').val(),
						approval_code : $('#update_approval_code').val(),
						note : $('#update_note').val(),
						started_date : $('#update_started_date').val(),
						ended_date : $('#update_ended_date').val(),
						renewal_date : $('#update_renewal_date').val(),
					};
					let items = JSON.parse(order.items);
					for(let key in items) {
							data[key] = $('#update_'+key).val();
					}
					$.ajax(url, {
						type:'post',
						dataType:'json',
						data: data
					})
					.done(function(data) {
						buttonEnabled = true;
						$('.is-invalid').removeClass('is-invalid');
						$('span.invalid-feedback').remove();
						if (data.header.status == 'failure') {
							for (let key in data.response.errors) {
								let target = $('#modal3').find('[name="'+key+'"]');
								target.addClass('is-invalid');
								let html = '<span class="invalid-feedback" role="alert"><strong>' + data.response.errors[key] + '</strong></span>';
								target = target.next().length ? target.next() : target;
								if (target.hasClass('datepicker-modal')) target = target.parent();
								target.after(html);
							}
							isFailure = true;
						} else {
							window.location.href = "{{request()->fullUrl()}}";
						}
					})
					isSubmit = true;
				}
				return false;
			});

			$('#supplier-delete').on('click', function(){
				if (!isSubmit) {
					if(!confirm('発注先を削除します。よろしいですか？')) return false;
					let url="{{url('/api/projects/suppliers/delete')}}";
					$.ajax(url, {
						type:'post',
						dataType:'json',
						data: {
							project_id : "{{$projectDetail->project_id}}",
							detail_number : "{{$projectDetail->detail_number}}",
							supplier_number : $('#update_supplier_number').val(),
						}})
					.done(function(data) {
						buttonEnabled = true;
						$('.is-invalid').removeClass('is-invalid');
						$('span.invalid-feedback').remove();
						if (data.header.status == 'failure') {
							for (let key in data.response.errors) {
								let target = $('#modal3').find('[name="'+key+'"]');
								target.addClass('is-invalid');
								let html = '<span class="invalid-feedback" role="alert"><strong>' + data.response.errors[key] + '</strong></span>';
								target = target.next().length ? target.next() : target;
								if (target.hasClass('datepicker-modal')) target = target.parent();
								target.after(html);
							}
						} else {
							window.location.href = "{{request()->fullUrl()}}";
						}
					})
					isSubmit = true;
				}
				return false;
			});

			$('#search_suppliers').on('click', function(){
				let url="{{url('/api/proj/suppliers')}}";
				searchsuppliers(url);
			});

			function searchsuppliers(url) {
				$('#modal-result').html();
				$.ajax(url, {
					type:'get',
					dataType:'html',
					data: {
						company_id: $('#search_company_id').val(),
						company_name: $('#search_company_name').val(),
					}})
				.done(function(data) {
					$('#modal-result').html(data);
					$('.page-link').on('click', function(){
						let apiUrl = $(this).attr('href');
						searchsuppliers(apiUrl);
						return false;
					});
					$('.btn-select').on('click', function(){
						$('#company-id').val($(this).parents('tr').find('.company_id').text());
						$('#company-name2').val($(this).parents('tr').find('.company_name').text());
						$('#company-name').text($(this).parents('tr').find('.company_name').text());
						$('#cut-off-day').val($(this).parents('tr').find('.company_id').data('cut_off_day'));
						$('#payment-term').val($(this).parents('tr').find('.company_id').data('payment_term'));
						$('#payment-day').val($(this).parents('tr').find('.company_id').data('payment_day'));
						if ($('#company-id').val() == {{config('common.sundry_company_id')}}) {
							$('#sundry-company-name').css('display', 'block');

						} else {
							$('#sundry-company-name').css('display', 'none');
							$('#sundry-company-name').val('');
						}

						M.Modal.getInstance($("#modal2")).close();
						if ($('#company-id').val() == {{config('common.sundry_company_id')}}) {
							$('#payment_date').val('');
						} else {
							initPaymentDate();
						}
					});
				})
			}

			function initPaymentDate() {
				let acceptanceDateText = @json($projectDetail->acceptance_date);
				let cutOffDay = $('#cut-off-day').val();
				let paymentTerm = $('#payment-term').val();
				let paymentDay = $('#payment-day').val();

				if (!acceptanceDateText) return false;

				if(cutOffDay == "0"){
					cutOffDay = "30";
					paymentTerm = "01";
					paymentDay = "30";
				}

				let acceptanceDate = new Date(acceptanceDateText);
				let acceptancegYear = acceptanceDate.getFullYear();
				let acceptanceMonth = acceptanceDate.getMonth()+1;
				let acceptanceDay = acceptanceDate.getDate();

				var lastDay = getLastDay(acceptancegYear, acceptanceMonth);

				if(parseInt(lastDay) == parseInt(acceptanceDay)){
					acceptanceDay = 30;
				}

				if(parseInt(acceptanceDay) > parseInt(cutOffDay)){
					paymentTerm = parseInt(paymentTerm, 10) + 1;
				}

				let paymentYear = acceptancegYear;
				let paymentMonth = parseInt(acceptanceMonth, 10) + parseInt(paymentTerm, 10);

				if(parseInt(paymentMonth) > 12){
					paymentMonth = parseInt(paymentMonth, 10) - 12;
					paymentYear  = parseInt(paymentYear, 10) + 1;
				}

				let depositDay = 0;
				if(parseInt(paymentDay) >= 30){
					lastDay = getLastDay(paymentYear, paymentMonth);
					paymentDateDay = lastDay;
				}else{
					paymentDateDay = paymentDay;
				}

				$('input[name="payment_date"]').val(paymentYear+'-'+zeroPadding(paymentMonth,2)+'-'+zeroPadding(paymentDateDay,2));
			}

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

			let orders = @json($orders);

			$('#order_id').on('change', function() {
				changeOrder($(this).val(), false);
			});

			$('#update_order_id').on('change', function() {
				changeOrder($(this).val(), true);
			});

			$('#update_company_id').on('change', function() {
				if ($('#update_company_id').val() == {{config('common.sundry_company_id')}}) {
					$('#update_sundry_company_name').css('display', 'block');
				} else {
					$('#update_sundry_company_name').css('display', 'none');
					$('#update_sundry_company_name').val('');
				}
			});

			function changeOrder(orderId, isUpdate) {
				let extra = isUpdate ? '#update_extra' : '#extra';
				let startedDate = isUpdate ? 'update_started_date' : 'started_date';
				let endedDate = isUpdate ? 'update_ended_date' : 'ended_date';
				let renewalDate = isUpdate ? 'update_renewal_date' : 'renewal_date';
				$(extra).html('');
				let html = "";
				let order = orders[orderId];
				let renew = order.renew == 1;
				if (renew) {
					let src = '{{asset('img/icon_calender.svg')}}';
					html += '<div class="item itemFlex paddingHalf">';
					html += '	<div class="title">契約開始日</div>';
					html += '	<div class="pickerBox">';
					html += '		<div class="pickerBoxWrap">';
					html += '			<input placeholder="2020-04-01" type="text" class="date-format" id="' + startedDate + '" name="started_date" >';
					html += '			<span class="datepicker"><img src="' + src + '" alt=""></span>';
					html += '		</div>';
					html += '	</div>';
					html += '</div>';
					html += '<div class="item itemFlex paddingHalf">';
					html += '	<div class="title">契約終了日</div>';
					html += '	<div class="pickerBox">';
					html += '		<div class="pickerBoxWrap">';
					html += '			<input placeholder="2020-04-01" type="text" class="date-format" id="' + endedDate + '" name="ended_date" >';
					html += '			<span class="datepicker"><img src="' + src + '" alt=""></span>';
					html += '		</div>';
					html += '	</div>';
					html += '</div>';
					html += '<div class="item itemFlex paddingHalf">';
					html += '	<div class="title">契約更新日</div>';
					html += '	<div class="pickerBox">';
					html += '		<div class="pickerBoxWrap">';
					html += '			<input placeholder="2020-04-01" type="text" class="date-format" id="' + renewalDate + '" name="renewal_date" >';
					html += '			<span class="datepicker"><img src="' + src + '" alt=""></span>';
					html += '		</div>';
					html += '	</div>';
					html += '</div>';
				}
				let items = JSON.parse(order.items);
				for(let key in items) {
					let name = isUpdate ? 'update_' + key : key;
					html += '<div class="item itemFlex paddingHalf">';
					html += '	<div class="input-field">';
					html += '		<label>' + items[key] + '</label>';
					html += '		<input type="text" class="long" id="' + name + '" name="' + key + '">';
					html += '	</div>';
					html += '</div>';
				}
				$(extra).html(html);
				$(extra).find('.datepicker').each(function(){
					M.Datepicker.init(this);
				});
			}

			function clearSupplierSearch() {
				$('#search_company_id').val('');
				$('#search_company_name').val('');
			}

		</script>
		<!--scripts end-->

	</body>
</html>

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>取引先一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css?Dec2022')}}" rel="stylesheet">
		<link href="{{asset('css/select2.min.css')}}" rel="stylesheet">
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
				<div class="oneColumn">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									<span class="breadcrumb">取引先一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">取引先一覧</div>

						@if ($errors->any())
						<div class="errorBox">
							<ul>
								@php $errorList = []; @endphp
								@foreach ($errors->all() as $error)
								@if (!in_array($error, $errorList))
								@php $errorList[] = $error; @endphp
								<li>
									<div class="inner">{{$error}}</div>
								</li>
								@endif
								@endforeach
							</ul>
						</div>
						@endif
						
						<form class="serchForm" id="form" method="get" action="{{url('/proj/companies')}}">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="company_id">取引先コード</label>
										<input placeholder="99999" id="company_id" type="text" class="validate" name="company_id" value="{{old('company_id')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="company_name">取引先名</label>
										<input placeholder="株式会社〇〇〇〇" id="company_name" type="text" class="long" name="company_name" value="{{old('company_name')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="kana">フリガナ</label>
										<input placeholder="カブシキガイシャマルマルマルマル" id="kana" type="text" class="long" name="kana" value="{{old('kana')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="company_note">備考</label>
										<input id="company_note" type="text" class="long" name="company_note" value="{{old('company_note')}}">
									</div>
								</div>
								<!--item end-->

							<!--hiddenArea start-->
							<div class="hiddenArea{{$extraSearch ? ' openArea' : ''}}">

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="corporate_number">法人番号</label>
										<input placeholder="1234567890123" id="corporate_number" type="text" class="validate " name="corporate_number" value="{{old('corporate_number')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>担当者名</label>
									<select id="user_select" class="browser-default select_search" name="user_id">
									</select>
									<div class="checkbox">
										<label style="margin-left:20px">
										<input type="checkbox" class="filled-in including_retirees" name="including_retirees" id="including_retirees" @if ( (null != old('including_retirees'))&&old('including_retirees')=='on')  checked="checked" @endif>
										<span>退職者を含む</span>
										</label>
									</div>
								</div>
								<!--item end-->

								<input type="hidden" name="extra_search" value="{{$extraSearch ? '1' : '0'}}">

							</div>
							<!--hiddenArea end-->

							<!--more start-->
							<div class="more{{$extraSearch ? ' open' : ''}}">
								<a href="javascript:void(0)">もっと詳しく<img src="{{asset('img/icon_toggle_arrow_double.svg')}}" alt=""></a>
							</div>
							<!--more end-->



							</div>
							<!--contents end-->

							<!--btnArea start-->
							<div class="btnArea">
								<button type="button" class="submit waves-effect waves-light" id="submit-button">検索</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
							</div>
							<!--btnArea end-->
							<input type="hidden" id="old_user_id" name="old_user_id"  value="{{old('old_user_id')}}">

						</form>

					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult fullWidth">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--leftContents start-->
								@php $total = count($companies)>0 ? $companies->total() : 0; @endphp
								<div class="leftContents">
									<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
									<div class="resultPagination">
	                  @if(count($companies)>0) {{$companies->appends(request()->input())->links()}} @endif
									</div>
								</div>
								<!--leftContents end-->

								<!--rightContents start-->
								<div class="rightContents">
									@can('write')
<!--
									<a href="{{url('/proj/companies/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
-->
									@endcan
									<a href="{{url('/proj/companies/export?').http_build_query(request()->query())}}" class="waves-effect waves-light"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">データダウンロード</a>
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

							@if($total > 0)

							<!--searchResultContents start-->
							<div class="searchResultContents">
								<table class="highlight">
									<thead>
										<tr class="centered">
											<th width="120px">取引先コード</th>
											<th width="100px">受発注</th>
											<th>取引先名</th>
											<th width="100px">法人番号</th>
											<th width="100px">適格請求書<br>発行事業者</th>
											<th>備考</th>
										</tr>
									</thead>
									<tbody>

										@foreach ($companies as $company)
										<tr data-href="{{url('/proj/companies/'.$company->id.'/edit')}}">
											<td>{{str_pad($company->id, 5, 0, STR_PAD_LEFT)}}</td>
											<td>{{$company->cs}}</td>
											<td class="left-align" style="max-width:250px">{{$company->name}}</td>
											<td class="left-align">{{$company->corporate_number}}</td>
											<td class="center">@isset(config('common.qualified_invoice')[$company->qualified_invoice]) {{config('common.qualified_invoice')[$company->qualified_invoice]}} @endisset</td>
											<td class="left-align">{{$company->note}}</td>
										</tr>
							      @endforeach

									</tbody>
								</table>

							</div>
							<!--searchResultContents end-->

							<!--searchResultHeader start-->
							<div class="searchResultFooter">

									<!--leftContents start-->
									<div class="leftContents">
                    <span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
										<div class="resultPagination">
		                  @if(count($companies)>0) {{$companies->appends(request()->input())->links()}} @endif
										</div>
									</div>
									<!--leftContents end-->

								</div>
								<!--searchResultFooter end-->
								@endif

					</div>
					<!--searchResult end-->

				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->

		<!--scripts start-->
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/select2.min.js')}}"></script>
		<!--scripts end-->
		<script>
			var isLoad = true;
			$(function(){
				$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
				});
				$('#including_retirees').trigger('change');
			});
			$('#including_retirees').on('change', function() {
				
				let users = @json($users);
				$('.select_search').each(function() {
					var selectedVal = $(this).val();
					$(this).children().remove();
					option = $('<option>').val('').prop('selected', true).text("{{config('common.select_caption')['']}}");
					$(this).append(option);

					for(userId in users) {
						if(users[userId].retired==0||$('#including_retirees').prop("checked") == true) {
							option = $('<option>').val(users[userId].id).text(users[userId].name);
							$(this).append(option);
						}
					}
					$(this).val(selectedVal).trigger("change");
					if($(this).prop("selectedIndex")<1) $(this).prop("selectedIndex", 0);
				});

				if(isLoad) {
					$('#user_select').find('option').each(function() {
						if ($(this).val() == $('#old_user_id').val()) {
							$('#user_select').val($('#old_user_id').val()).trigger("change");
						}
					});
					isLoad = false;
				}
			});
			$('#submit-button').on('click', function() {
				$(this).prop('disabled', true);
				$('#old_user_id').val($('#user_select').val());
				$('#form').submit();
			});
		</script>
	</body>
</html>

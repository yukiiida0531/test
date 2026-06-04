<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>システム設定一覧 |  プライムグループ社内システム</title>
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
				<div class="oneColumn">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									<span class="breadcrumb">システム設定一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">システム設定一覧</div>

						<form method="get" action="{{url('/mng/settings')}}" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="setting_key">キー</label>
										<input placeholder="" id="setting_key" type="text" class="long" name="setting_key" value="{{old('setting_key')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="key_name">キー名</label>
										<input placeholder="" id="key_name" type="text" class="long" name="key_name" value="{{old('key_name')}}">
									</div>
								</div>
								<!--item end-->
								
							</div>
							<!--contents end-->

							<!--btnArea start-->
							<div class="btnArea">
								<input type="submit" value="検索" class="waves-effect waves-light">
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
							</div>
							<!--btnArea end-->
							<input type="hidden" name="extra_search" value="0">
							</form>
					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult fullWidth">

						<!--searchResultHeader start-->
						<div class="searchResultHeader">
							<!--leftContents start-->
							@php $total = count($settings)>0 ? $settings->total() : 0; @endphp
							<div class="leftContents">
								<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
								@if(count($settings)>0) {{$settings->appends(request()->input())->links()}} @endif
								</div>
							</div>
							<!--leftContents end-->

							<!--rightContents start-->
							<div class="rightContents">
								<a href="{{url('/mng/settings/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
							</div>
							<!--rightContents end-->

						</div>
						<!--searchResultHeader end-->

						@if($total > 0)

						<table class="shkTable">

							<thead>
								<tr>
									<th>ID</th>
									<th>キー</th>
									<th>キー名</th>
									<th>設定値</th>
									<th>適用開始日</th>
									<th>適用終了日</th>
									<th></th>
								</tr>
							</thead>

							<tbody>
		                    @foreach ($settings as $setting)
								<tr>
									<td>{{$setting->id}}</td>
									<td>{{$setting->setting_key}}</td>
									<td>{{$setting->key_name}}</td>
									<td>{{$setting->setting_value}}</td>
									<td>{{$setting->effective_start_date}}</td>
									<td>{{$setting->effective_end_date}}</td>
									<td><a href="{{url('/mng/settings/'.$setting->id.'/edit')}}" class="button waves-effect waves-light">確認</a></td>
								</tr>
		                    @endforeach
							</tbody>

						</table>

						<!--searchResultHeader start-->
						<div class="searchResultFooter">

							<!--leftContents start-->
							<div class="leftContents">
								<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
									@if(count($settings)>0) {{$settings->appends(request()->input())->links()}} @endif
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
    <script src="{{asset('js/bundle.js')}}"></script>
		<!--scripts end-->

	</body>
</html>

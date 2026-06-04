<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>セグメント一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<style type="text/css">
			<!--
			.titleButton {
				display: flex;
				float:right;
				padding: 8px 10px;
				background-color: #8894a2;
				color: #fff;
				border-radius: 3px;
				text-align: center;
				font-size: 13px;
				border: none;
				align-items: center; /* 垂直方向の中央揃え */
				justify-content: center; /* 水平方向の中央揃え */
				text-decoration: none; /* リンクの下線を除去 */
			}
			.titleButton:active,
			.titleButton:focus {
				background-color: #8894a2;
			}
			.titleButton img {
				margin-right: 5px; /* 画像とテキストの間にスペースを追加 */
				width:18px;
				height:18px;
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
				<div class="oneColumn">

				<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									<span class="breadcrumb">セグメント管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">
							<span>セグメント一覧</span>
							<span><a href="{{url('/mng/deptsegments')}}" class="titleButton waves-effect waves-light"><img src="{{asset('img/icon_arrow_right.svg')}}" alt="">部署別セグメント一覧</a></span>
						</div>						

						<form method="get" action="{{url('/mng/segments')}}" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="segment_id">セグメントID</label>
										<input placeholder="" type="text" class="short" name="segment_id" value="{{old('segment_id')}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<div class="input-field">
										<label for="segment_name">セグメント名</label>
										<input placeholder="" type="text" class="long" name="segment_name" value="{{old('segment_name')}}">
									</div>
								</div>
								<!--item end-->
								
								<!--item start-->
								<div class="item">
									<label for="is_enabled">使用区分</label>
									<select class="browser-default" name="is_enabled">
										<option value="0" @if(old('is_enabled')==0) selected @endif>すべて</option>
										<option value="1" @if(old('is_enabled')==1) selected @endif>使用中</option>
										<option value="2" @if(old('is_enabled')==2) selected @endif>削除済</option>
									</select>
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
					<div class="searchResult">

						<!--searchResultHeader start-->
						<div class="searchResultHeader">
							<!--leftContents start-->
							@php $total = count($segments)>0 ? $segments->total() : 0; @endphp
							<div class="leftContents">
								<span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
								<div class="resultPagination">
								@if(count($segments)>0) {{$segments->appends(request()->input())->links()}} @endif
								</div>
							</div>
							<!--leftContents end-->

							<!--rightContents start-->
							<div class="rightContents">
								<a href="{{url('/mng/segments/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
							</div>
							<!--rightContents end-->

						</div>
						<!--searchResultHeader end-->

						@if($total > 0)

						<!--searchResultContents start-->
						<div class="searchResultContents">

						<table class="shkTable">

							<thead>
								<tr>
									<th style="width:150px">ID</th>
									<th style="width:250px">セグメント名</th>
									<th style="width:300px">セグメント正式名</th>
									<th style="width:150px">表示順</th>
									<th style="width:150px">操作</th>
								</tr>
							</thead>

							<tbody>
		                    @foreach ($segments as $segment)

							<tr @if($segment->is_deleted)class="cancel"@else data-href="{{url('/mng/segments/'.$segment->id.'/edit')}}" @endif>
								<td>{{$segment->id}}</td>
								<td>{{$segment->segment_name}}</td>
								<td>{{$segment->segment_full_name}}</td>
								<td>{{$segment->segment_order}}</td>
								<td>@if($segment->is_deleted) 削除済
									@else <a href="{{url('/mng/segments/'.$segment->id.'/edit')}}" class="button waves-effect waves-light">確認</a>
									@endif
								</td>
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
									@if(count($segments)>0) {{$segments->appends(request()->input())->links()}} @endif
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

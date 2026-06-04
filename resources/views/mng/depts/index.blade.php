<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>部署一覧 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">部署マスタ管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">部署一覧</div>

						<form action="" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<label>部署</label>
									<select class="browser-default" name="dept_id">
										<option value="" selected>選択してください。</option>
                    @foreach($depts as $dept)
                    @php $deptId = str_pad($dept->id, 3, 0, STR_PAD_LEFT);@endphp
                    <option value="{{$deptId}}" @if(old('dept_id')==$deptId) selected @endif>{{$dept->name}}</option>
                    @endforeach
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

						</form>

					</div>
					<!--searchPrd end-->

					<!--searchResult start-->
					<div class="searchResult">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--leftContents start-->
                @php $total = count($resultDepts)>0 ? $resultDepts->total() : 0; @endphp
                <div class="leftContents">
                  <span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
									<div class="resultPagination">
	                  @if(count($resultDepts)>0) {{$resultDepts->appends(request()->input())->links()}} @endif
									</div>
                </div>
								<!--leftContents end-->

								<!--rightContents start-->
								<div class="rightContents">
									<a href="{{url('/mng/depts/create')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
								</div>
								<!--rightContents end-->


							</div>
							<!--searchResultHeader end-->

							@if($total > 0)

							<table class="shkTable">

									<thead>
										<tr>
											<th>部署コード</th>
											<th>部署名</th>
											<th>カラー</th>
											<th>部署レベル</th>
											<th>経費Pコード開始</th>
											<th>リスト表示順</th>
											<th>操作</th>
										</tr>
									</thead>

									<tbody>

                    @foreach($resultDepts as $dept)
										<tr>
											<td>{{str_pad($dept->id, 3, 0, STR_PAD_LEFT)}}</td>
											<td>{{$dept->name}}</td>
											<td><div style="background-color: {{$dept->color}};">{{$dept->color}}</div></td>
											<td>{{$dept->dept_level}}</td>
											<td>{{$dept->start_number}}</td>
											<td>{{$dept->sort_number}}</td>
											<td><a href="{{url('/mng/depts/'.$dept->id.'/edit')}}" class="button waves-effect waves-light">確認</a></td>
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
		                  @if(count($resultDepts)>0) {{$resultDepts->appends(request()->input())->links()}} @endif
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

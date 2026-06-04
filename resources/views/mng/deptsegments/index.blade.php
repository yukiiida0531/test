<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>部署別セグメント一覧 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
	</head>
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
			#form-update .btnArea {
			display: -webkit-box;
			display: -ms-flexbox;
			display: flex;
			-webkit-box-align: center;
			-ms-flex-align: center;
			align-items: center;
			-webkit-box-pack: center;
			-ms-flex-pack: center;
			justify-content: center;
			margin-top: 20px;
		}
		.submit-button {
			cursor: pointer;
			display: block;
			border-radius: 9999px;
			color: #fff;
			min-width: 113px;
			height: 36px;
			padding: 0 16px;
			line-height: 36px;
			text-align: center;
			font-size: 14px;
			font-weight: 700;
			border: none;
			background-color: #6bc240;
		}
		.submit-button:active,
		.submit-button:focus {
			background-color: #6bc240;
		}
		.toggle-button-1 {
			display: inline-block;
			position: relative;
			width: 60px;
			height: 30px;
			border-radius: 30px;
			background-color: #dddddd;
			cursor: pointer;
			transition: background-color .4s;
		}

		.toggle-button-1:has(:checked) {
			background-color: #4bdd66;
		}

		.toggle-button-1::after {
			position: absolute;
			top: 0;
			left: 0;
			width: 30px;
			height: 30px;
			border-radius: 30px;
			box-shadow: 0 0 5px rgb(0 0 0 / 20%);
			background-color: #fff;
			content: '';
			transition: left .4s;
		}

		.toggle-button-1:has(:checked)::after {
			left: 30px;
		}

		.toggle-button-1 input {
			display: none;
		}	
	-->
	</style>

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
						<div class="title">部署別セグメント一覧
						<span><a href="{{url('/mng/segments')}}" class="titleButton waves-effect waves-light"><img src="{{asset('img/icon_arrow_right.svg')}}" alt="">セグメント一覧</a></span>
						</div>

						<form method="get" action="{{url('/mng/deptsegments')}}" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<label>部署</label>
									<select class="browser-default{{$errors->has('segment_id')?' is-invalid':''}}" name="dept_id" id="dept_id">
									<option value="0" selected disabled>選択してください。</option>
					@foreach($depts as $dept)
                    @php $deptId = str_pad($dept->id, 3, 0, STR_PAD_LEFT);@endphp
                    <option value="{{$deptId}}" @if(old('dept_id')==$deptId) selected @endif>{{$dept->name}}</option>
                    @endforeach
									</select>
									@if ($errors->has('dept_id'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('dept_id') }}</strong>
										</span>
										@endif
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
							<input type="hidden" name="is_load" value="0">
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
							</div>
							<!--rightContents end-->

						</div>
						<!--searchResultHeader end-->

						@if($total > 0)
					<form method="post" action="{{url('/mng/deptsegments/')}}" class="updateForm" id="form-update">
						@csrf
						@method('PATCH')
						<input type="hidden" name="dept_id" value="{{$deptid}}">
						<table class="shkTable">

							<thead>
								<tr>
									<th style="width:150px">ID</th>
									<th style="width:250px">セグメント名</th>
									<th style="width:150px">有効</th>
								</tr>
							</thead>

							<tbody>
							@php $currentIndex=0;@endphp
		                    @foreach ($segments as $segment)
							<tr data-rowno="{{$currentIndex}}">
								<td>{{$segment->id}}</td>
								<td>{{$segment->segment_name}}</td>
								<td>
									<label class="toggle-button-1">
									<input type="checkbox" class="isEnabled" name="is_enabled[]" id="is_enabled{{$currentIndex}}" @if (old('is_enabled[$currentIndex]',$segment->is_enabled)==1) checked @endif>
									@php
										$isEnabled = isset($segment->is_enabled) ? 1 : 0 ;
									@endphp
									<input type="hidden" name="isEnabled[]" id="isEnabled{{$currentIndex}}" value="{{$isEnabled}}";
									</td>
							</tr>
							<input type="hidden" name="segment_id[]" value="{{$segment->id}}">
							@php $currentIndex++;@endphp
							@endforeach
							</tbody>

						</table>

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
						<!--btnArea start-->
						<div class="btnArea" style="text-align:center">
							<button type="button" class="submit-button waves-effect waves-light" id="submit-button">更新</button>
						</div>
						<!--btnArea end-->
					@endif


					</form>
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
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="{{asset('js/select2.min.js')}}"></script>
	<script src="{{asset('js/prime-net.common.js')}}"></script>
		<!--scripts end-->
		<script>
		$('#submit-button').on('click', function() {
			event.preventDefault();
			$(this).prop('disabled', true);
			$('#form-update').submit();
		});
		$('.isEnabled').on('change', function() {
			$rowNo = $(this).parents('tr').data('rowno');
			if ($(this).is(':checked')) {
				$('#isEnabled'+$rowNo).val('1');
			} else {
				$('#isEnabled'+$rowNo).val('0');
			}
		});
		</script>
	</body>
</html>

<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>部署更新 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
		<style type="text/css">
		<!--
		.description {
			color:blue;
			font-size:90%;
			padding-left:10px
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
									@if($search['type'] == 'depts')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.dept_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">部署更新</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">部署更新</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<form id="form" method="post" action="{{url('/mng/depts/'.$dept->id)}}">
              @csrf

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">部署コード</label>
										<input type="text" readonly class="" name="dept_id" value="{{str_pad(old('dept_id', $dept->id), 3, 0, STR_PAD_LEFT)}}">
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">部署名</label>
										<input type="text" class="{{$errors->has('dept_name')?' is-invalid':''}}" name="dept_name" value="{{old('dept_name', $dept->name)}}">
										@if ($errors->has('dept_name'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('dept_name') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">カラー</label>
										<input type="text" class="short{{$errors->has('color')?' is-invalid':''}}" name="color" value="{{old('color', $dept->color)}}">
										@if ($errors->has('color'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('color') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">部署レベル</label>
										<input type="text" class="short numeric{{$errors->has('dept_level')?' is-invalid':''}}" name="dept_level" value="{{old('dept_level', $dept->dept_level)}}">
										<span class="description">※ 0：組織／1:グループ／9:未使用</span>
										@if ($errors->has('dept_level'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('dept_level') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">経費Pコード開始</label>
										<input type="text" class="short numeric {{$errors->has('start_number')?' is-invalid':''}}" name="start_number" value="{{old('start_number', $dept->start_number)}}">
										<span class="description">※経費で使用するプロジェクトコードの開始番号</span>
										@if ($errors->has('start_number'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('start_number') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">リスト表示順</label>
										<input type="text" class="short numeric{{$errors->has('sort_number')?' is-invalid':''}}" name="sort_number" value="{{old('sort_number', $dept->sort_number)}}">
										<span class="description">※リストの表示順</span>
										@if ($errors->has('sort_number'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('sort_number') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<input type="submit" value="更新" class="waves-effect waves-light">
								<button type="button" class="jsClearBtn waves-effect waves-light" onclick="submitDeleteAction()">削除</button>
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

		<!--scripts start-->
    <script src="{{asset('js/bundle.js')}}"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <script>
      function submitDeleteAction() {
				if (!confirm('部署を削除しますが、よろしいですか？')) return false;
        let url = "{{url('/mng/depts/'.$dept->id)}}";
        $('form').attr('action', url);
        $('form').append('@method("DELETE")');
        $('form').submit();
      }
    </script>
		<!--scripts end-->

	</body>
</html>

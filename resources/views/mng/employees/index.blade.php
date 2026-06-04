<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>社員一覧 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">社員マスタ管理</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">社員一覧</div>

						<form method="get" action="{{url('/mng/employees')}}" class="serchForm" id="form">

							<!--contents start-->
							<div class="contents">

								<!--item start-->
								<div class="item">
									<label>所属会社</label>
									<select class="browser-default" name="search_group_company_id">
										<option value="" selected>選択してください。</option>
                    @foreach($groupCompanies as $groupCompany)
                    <option value="{{$groupCompany->id}}" @if(old('search_group_company_id')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
                    @endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>部署</label>
									<select class="browser-default" name="search_dept_id">
										<option value="" selected>選択してください。</option>
                    @foreach($depts as $dept)
                    @php $deptId = str_pad($dept->id, 3, 0, STR_PAD_LEFT);@endphp
                    <option value="{{$deptId}}" @if(old('search_dept_id')==$deptId) selected @endif>{{$dept->name}}</option>
                    @endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>在職者／退職者</label>
									<select class="browser-default" name="enrollment_type">
										@foreach(config('common.enrollment_type') as $index => $value)
										<option value="{{$index}}" @if(old('enrollment_type')==$index) selected @endif>{{$value}}</option>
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
					<div class="searchResult fullWidth">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--leftContents start-->
                @php $total = count($employees)>0 ? $employees->total() : 0; @endphp
                <div class="leftContents">
                  <span class="resultLength">検索結果<strong>{{$total}}</strong>件</span>
									<div class="resultPagination">
	                  @if(count($employees)>0) {{$employees->appends(request()->input())->links()}} @endif
									</div>
                </div>
								<!--leftContents end-->

								<!--rightContents start-->
								<div class="rightContents">
									<a href="{{url('/mng/employees/register')}}" class="waves-effect waves-light"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

							@if($total > 0)

							<table class="shkTable">

									<thead>
										<tr>
											<th>社員コード</th>
											<th>社員名</th>
											<th>メールアドレス</th>
											<th>所属部署</th>
											<th>上長</th>
											<th>所属会社</th>
											<th>作業場所</th>
											<th>ロール</th>
											<th>承認ランク</th>
											<th>稟議書ランク</th>
											<th>操作</th>
											<th>基準時間</th>
										</tr>
									</thead>

									<tbody>

                    @foreach ($employees as $employee)
										<tr>
											<td>{{$employee->employee_code}}</td>
											<td>{{$employee->name}}</td>
											<td>{{$employee->email}}</td>
											<td>{{$employee->dept->name}}</td>
											<td>{{$employee->boss->name}}</td>
											<td>{{$employee->groupCompany->name}}</td>
											<td>{{config('common.work_place')[$employee->work_place]}}</td>
											<td>{{__($employee->roles[0]->name)}}</td>
											<td>{{__(config('common.approval_rank')[$employee->approval_rank]['name'])}}</td>
											<td>@isset(config('common.flow_rank')[$employee->flow_rank]){{config('common.flow_rank')[$employee->flow_rank]}} @endisset</td>
											<td><a href="{{url('/mng/employees/'.$employee->employee_code.'/edit')}}" class="button waves-effect waves-light">確認</a></td>
											<td><a href="{{url('/mng/basetimes/'.$employee->employee_code)}}" class="button waves-effect waves-light">確認</a></td>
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
		                  @if(count($employees)>0) {{$employees->appends(request()->input())->links()}} @endif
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

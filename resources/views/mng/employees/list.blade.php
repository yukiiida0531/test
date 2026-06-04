<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>勤務報告書管理 |  プライムグループ社内システム</title>
		<link href="{{asset('css/style.min.css')}}" rel="stylesheet">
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
									<span class="breadcrumb">社員一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">基準時間変更</div>

						<form method="get" action="{{url('/mng/employees/list')}}" class="serchForm" id="form">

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
									<select class="browser-default" name="search_dept_id" id="dept">
										<option value="" selected>選択してください。</option>
                    @foreach($depts as $dept)
                    @php $deptId = str_pad($dept->id, 3, 0, STR_PAD_LEFT);@endphp
                    <option value="{{$deptId}}" @if(old('search_dept_id',$user->dept_id)==$deptId) selected @endif>{{$dept->name}}</option>
                    @endforeach
									</select>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item">
									<label>社員</label>
									<select id="user_select" class="browser-default select_search" name="search_user_id">
									</select>
									<div class="checkbox">
										<label style="margin-left:20px">
											<input type="checkbox" class="filled-in including_retirees" name="including_retirees" id="including_retirees" @if ( (null != old('including_retirees'))&&old('including_retirees')=='on')  checked="checked" @endif>
											<span>退職者含む</span>
										</label>
									</div>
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
								<input type="submit" value="検索" class="waves-effect waves-light" id="submit-button">
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
							</div>
							<!--btnArea end-->
							<input type="hidden" id="old_employee" name="old_employee"  value="{{old('old_employee')}}">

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
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/select2.min.js')}}"></script>
		<!--scripts end-->
		<script>
			var isLoad = true;
			$(document).ready(function() {
				$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
				});
				$('#including_retirees').trigger('change');
			});

			$('#dept').on('change', function(){
				let users = @json($users);
				userSelect = $('#user_select');
				userSelect.children().remove();
				option = $('<option>')
					.val('')
					.prop('selected', true)
					.text("{{config('common.select_caption')['']}}");
					userSelect.append(option);

				for(userId in users) {
					if($('#dept').val()==''||users[userId].dept_id==parseInt($('#dept').val())) {
						if(users[userId].retired==0||$('#including_retirees').prop("checked")==true) {
							option = $('<option>')
								.val(users[userId].id)
								.text(users[userId].name);
								userSelect.append(option);
						}
					}
				}
				$('#user_select').find('option').each(function() {
					if ($(this).val() == "{{old('search_user_id')}}") {
						$(this).attr("selected", "selected");
					}
				});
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
							if($('#dept').val()==''||users[userId].dept_id==parseInt($('#dept').val())) {
								option = $('<option>').val(users[userId].id).text(users[userId].name);
								$(this).append(option);
							}
						}
					}

					$(this).val(selectedVal).trigger("change");
					if($(this).prop("selectedIndex")<1) $(this).prop("selectedIndex", 0);
				});

				if (isLoad) {
					$('#user_select').find('option').each(function() {
						if ($(this).val() == $('#old_employee').val()) {
							$('#user_select').val($('#old_employee').val()).trigger("change");
						}
					});
					isLoad = false;
				}
			});

			$('#submit-button').on('click', function() {
				$('#old_employee').val($('#user_select').val());
				$('#form').submit();
			});
		</script>
		<!--scripts end-->

	</body>
</html>

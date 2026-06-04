<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>社員情報追加 | 社員情報一覧 |  プライムグループ社内システム</title>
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
				<div class="oneColumn">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									@if($search['type'] == 'employees')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.employee_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">社員情報追加</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<div class="subpageTitle">社員情報追加</div>

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						@if ($errors->any())
						<div class="errorBox">
							<ul>
								<li>
									<div class="inner">入力エラーがあります。</div>
								</li>
							</ul>
						</div>
						@endif

						<form id="form" method="post" action="{{url('/mng/employees')}}">
              @csrf

							<!--itemWrap start-->
							<div class="itemWrap">

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">社員コード</label>
										<input type="text" class="{{$errors->has('employee_code')?' is-invalid':''}}" name="employee_code" value="{{old('employee_code')}}">
										@if ($errors->has('employee_code'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('employee_code') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>氏名</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<label for="">姓</label>
											<input type="text" class="long{{$errors->has('last_name')?' is-invalid':''}}" name="last_name" value="{{old('last_name')}}">
											@if ($errors->has('last_name'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('last_name') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label for="">名</label>
											<input type="text" class="long{{$errors->has('first_name')?' is-invalid':''}}" name="first_name" value="{{old('first_name')}}">
											@if ($errors->has('first_name'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('first_name') }}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">愛称</label>
										<input type="text" class="long{{$errors->has('nickname')?' is-invalid':''}}" name="nickname" value="{{old('nickname')}}">
										@if ($errors->has('nickname'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('nickname') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">メールアドレス</label>
										<input type="text" class="long{{$errors->has('email')?' is-invalid':''}}" name="email" value="{{old('email')}}">
										@if ($errors->has('email'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('email') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">パスワード</label>
										<input type="password" class="{{$errors->has('password')?' is-invalid':''}}" name="password" value="">
										@if ($errors->has('password'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('password') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">確認パスワード</label>
										<input type="password" class="{{$errors->has('password_confirmation')?' is-invalid':''}}" name="password_confirmation" value="">
										@if ($errors->has('password_confirmation'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('password_confirmation') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field noGrow">
										<label>所属</label>
									</div>
									<div class="itemFlexInner">
										<div class="input-field">
											<label for="">会社</label>
											<select class="browser-default{{$errors->has('group_company_id')?' is-invalid':''}}" name="group_company_id">
												<option value="" disabled selected>選択してください。</option>
                        @foreach($groupCompanies as $groupCompany)
                        <option value="{{$groupCompany->id}}" @if(old('group_company_id')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
                        @endforeach
											</select>
											@if ($errors->has('group_company_id'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('group_company_id') }}</strong>
											</span>
											@endif
										</div>
										<div class="input-field">
											<label for="">部署</label>
											<select class="browser-default{{$errors->has('dept_id')?' is-invalid':''}}" name="dept_id">
												<option value="" disabled selected>選択してください。</option>
                        @foreach($depts as $dept)
                        <option value="{{$dept->id}}" @if(old('dept_id')==$dept->id) selected @endif>{{$dept->name}}</option>
                        @endforeach
											</select>
											@if ($errors->has('dept_id'))
											<span class="invalid-feedback" role="alert">
												<strong>{{ $errors->first('dept_id') }}</strong>
											</span>
											@endif
										</div>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">社内単価</label>
										<input type="text" class="numeric {{$errors->has('cost')?' is-invalid':''}}" name="cost" value="{{old('cost')}}">
										@if ($errors->has('cost'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('cost') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label for="orderPerson">目標単価</label>
										<input type="text" class="numeric {{$errors->has('target_price')?' is-invalid':''}}" name="target_price" value="{{old('target_price')}}">
										@if ($errors->has('target_price'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('target_price') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>原価ランク</label>
									<select class="browser-default{{$errors->has('cost_rank')?' is-invalid':''}}" name="cost_rank">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.cost_rank') as $rank => $data)
										<option value="{{$rank}}" @if(old('cost_rank')==$rank) selected @endif>{{$data['name']}}</option>
										@endforeach
									</select>
									@if ($errors->has('cost_rank'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('cost_rank') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>作業場所</label>
									<select class="browser-default{{$errors->has('work_place')?' is-invalid':''}}" name="work_place">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.work_place') as $index => $value)
										<option value="{{$index}}" @if(old('work_place')==$index) selected @endif>{{$value}}</option>
										@endforeach
									</select>
									@if ($errors->has('work_place'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('work_place') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>雇用形態</label>
									<select class="browser-default{{$errors->has('status')?' is-invalid':''}}" name="status">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.employee_statuses') as $index => $value)
										<option value="{{$index}}" @if(old('status')==$index) selected @endif>{{$value}}</option>
										@endforeach
									</select>
									@if ($errors->has('status'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('status') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>上司</label>
									<select class="browser-default{{$errors->has('boss_id')?' is-invalid':''}}" name="boss_id">
										<option value="" disabled selected>選択してください。</option>
                    <option value="" selected>なし</option>
                    @foreach($users as $user)
                    <option value="{{$user['id']}}" @if(old('boss_id')==$user['id']) selected @endif>{{$user['name']}}</option>
                    @endforeach
									</select>
									@if ($errors->has('boss_id'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('boss_id') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>ロール</label>
									<select class="browser-default{{$errors->has('role')?' is-invalid':''}}" name="role">
										<option value="" disabled selected>選択してください。</option>
                    @foreach($roles as $role)
                    <option value="{{$role->id}}" @if(old('role')==$role->id) selected @endif>{{__($role->name)}}</option>
                    @endforeach
									</select>
									@if ($errors->has('role'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('role') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

                <!--item start-->
								<div class="item itemFlex">
									<label>承認用役職</label>
									<select class="browser-default{{$errors->has('approval_rank')?' is-invalid':''}}" name="approval_rank">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.approval_rank') as $index => $value)
										<option value="{{$index}}" @if(old('approval_rank')==$index) selected @endif>{{__($value['name'])}}</option>
										@endforeach
									</select>
									@if ($errors->has('approval_rank'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('approval_rank') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>稟議書承認用役職</label>
									<select class="browser-default{{$errors->has('flow_rank')?' is-invalid':''}}" name="flow_rank">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.flow_rank') as $index => $value)
										<option value="{{$index}}" @if(old('flow_rank')==$index) selected @endif>{{$value}}</option>
										@endforeach
									</select>
									@if ($errors->has('flow_rank'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('flow_rank') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>出退勤登録</label>
									<select class="browser-default{{$errors->has('attendance_registration')?' is-invalid':''}}" name="attendance_registration">
										<option value="" disabled selected>選択してください。</option>
										<option value="1" @if(old('attendance_registration',1)==1) selected @endif>登録要</option>
										<option value="0" @if(old('attendance_registration',1)==0) selected @endif>登録不要</option>
									</select>
									@if ($errors->has('attendance_registration'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('attendance_registration') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>勤務報告書入力</label>
									<select class="browser-default{{$errors->has('report_entry')?' is-invalid':''}}" name="report_entry" id="report_entry">
										<option value="" disabled selected>選択してください。</option>
										<option value="1" @if(old('report_entry',1)==1) selected @endif>入力要</option>
										<option value="0" @if(old('report_entry',1)==0) selected @endif>入力不要</option>
									</select>
									@if ($errors->has('report_entry'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('report_entry') }}</strong>
									</span>
									@endif
									<div class="dailyReportCheck itemFlex" style="margin-left:30px;white-space:nowrap;display:none;" >
										<label>入力チェックメール</label>
										<select class="browser-default{{$errors->has('daily_report_check')?' is-invalid':''}}" name="daily_report_check">
											<option value="" disabled selected>選択してください。</option>
											<option value="1" @if(old('daily_report_check',1)==1) selected @endif>送信する</option>
											<option value="0" @if(old('daily_report_check',1)==0) selected @endif>送信しない</option>
										</select>
										@if ($errors->has('daily_report_check'))
										<span class="invalid-feedback" role="alert">
											<strong>{{ $errors->first('daily_report_check') }}</strong>
										</span>
										@endif
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>在宅勤務申請許可</label>
									<select class="browser-default{{$errors->has('remote')?' is-invalid':''}}" name="remote">
										<option value="" disabled selected>選択してください。</option>
										<option value="1" @if(old('remote',0)==1) selected @endif>許可する</option>
										<option value="0" @if(old('remote',0)==0) selected @endif>許可しない</option>
									</select>
									@if ($errors->has('remote'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('remote') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>{{config('common.web_payslip_label')}}</label>
									<select class="browser-default{{$errors->has('web_payslip')?' is-invalid':''}}" name="web_payslip">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.web_payslip') as $index => $value)
										<option value="{{$index}}" @if(old('web_payslip',1)==$index) selected @elseif($value['default']==1) selected @endif>{{$value['name']}}</option>
										@endforeach
									</select>
									@if ($errors->has('web_payslip'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('web_payslip') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="title">入社日</div>
									<div class="pickerBox">
										<div class="pickerBoxWrap">
											<input placeholder="2020-04-01" type="text" class="date-format {{$errors->has('hire_date')?' is-invalid':''}}" name="hire_date" value="{{old('hire_date')}}">
											<span class="datepicker"><img src="{{asset('img/icon_calender.svg')}}" alt=""></span>
										</div>
										@if ($errors->has('hire_date'))
										<span class="invalid-feedback" role="alert">
											<strong>{{$errors->first('hire_date')}}</strong>
										</span>
										@endif
										<span style="color:red;font-size: 13px;">※入社日は、登録後は変更できません。</span>
									</div>
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>出勤率算定方法</label>
									<select class="browser-default{{$errors->has('attendance_calculation')?' is-invalid':''}}" name="attendance_calculation">
										<option value="" disabled selected>選択してください。</option>
										@foreach(config('common.attendance_calculation') as $index => $value)
										<option value="{{$index}}" @if(old('attendance_calculation',1)==$index) selected @endif>{{$value}}</option>
										@endforeach
									</select>
									@if ($errors->has('attendance_calculation'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('attendance_calculation') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label>週勤務日数</label>
									<select class="browser-default{{$errors->has('employment_class')?' is-invalid':''}}" name="employment_class">
										<option value="" selected>選択してください。</option>
										@foreach(config('common.employment_class') as $index => $value)
										<option value="{{$index}}" @if(old('employment_class',5)==$index) selected @endif>{{$value}}</option>
										@endforeach
									</select>
									@if ($errors->has('workweek'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('employment_class') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<label style="white-space:nowrap">勤務報告書入力単位</label>
									<select class="browser-default{{$errors->has('working_style')?' is-invalid':''}}" name="working_style">
										<option value="" disabled selected>選択してください。</option>
										<option value="0" @if(old('working_style',0)==0) selected @endif>通常</option>
										<option value="1" @if(old('working_style',0)==1) selected @endif>分単位</option>
									</select>
									@if ($errors->has('working_style'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('working_style') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

								<!--item start-->
								<div class="item itemFlex">
									<div class="input-field">
										<label>備考</label>
										<textarea class="auto-resize {{$errors->has('note')?' is-invalid':''}}" name="note" id="" cols="30" rows="10">{{old('note')}}</textarea>
									</div>
									@if ($errors->has('note'))
									<span class="invalid-feedback" role="alert">
										<strong>{{ $errors->first('note') }}</strong>
									</span>
									@endif
								</div>
								<!--item end-->

							</div>
							<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<button type="button" class="submit waves-effect waves-light" id="submit-button">登録</button>
								<button type="button" class="jsClearBtn waves-effect waves-light">クリア</button>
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
    	<script src="{{asset('js/bundle.js?Dec2022')}}"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="{{asset('js/prime-net.common.js')}}"></script>
		<script>
		$(document).ready(function(){
			$('.numeric').each(function() {
				var num = addComma($(this).val());
				$(this).val(num);
			});
			$('#report_entry').trigger('change');
		});
		$('#report_entry').on('change', function() {
			if ($(this).val() == 1) {
				$('.dailyReportCheck').css("display", "flex");
			} else {
				$(".daily_report_check").val('0');
				$('.dailyReportCheck').css("display", "none");
			}
		});
		$('#submit-button').on('click', function() {
			$('.numeric').each(function() {
				var num = delComma($(this).val());
				$(this).val(num);
			});
			$(this).prop('disabled', true);
			$('#form').submit();
		});
		</script>
		<!--scripts end-->

	</body>
</html>

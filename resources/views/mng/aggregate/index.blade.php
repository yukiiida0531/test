<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>作業時間集計 |  プライムグループ社内システム</title>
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
									<span class="breadcrumb">データダウンロード</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<div class="subpageTitle">データ集計（エクセルダウンロード）</div>
						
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

							<!--aggregateBox start-->
							<div class="aggregateBox">

								<div class="title">作業時間データ出力（日単位）</div>

								<form class="contents form" name="form_worktime" method="get" action="{{url('/mng/aggregate/worktimes')}}" >

									<!--contentsLeft start-->
									<div class="contentsLeft">
								@php 
									$y = date('Y');
									$m = date('m');
									$biginningMonth = config('common.biginning_month');
									$startFiscalYear = $m <= $biginningMonth ? $y - 1 : $y;
									$startFiscalMonth = sprintf('%02d',$biginningMonth);
									if ($m == $biginningMonth) {
										if ($biginningMonth > 1) {
											$endFiscalYear = $y;
											$endFiscalMonth = sprintf('%02d',$biginningMonth - 1);
										} else {
											$endFiscalYear = $y - 1;
											$endFiscalMonth = 12;
										}					
									} else {
										$endFiscalYear = $y;
										$endFiscalMonth = sprintf('%02d',date('m'));
									}
								@endphp

										<div class="searchDate input-field">
											<span>年月</span>
											<input class="short" type="text" name="start_year" value="{{old('start_year', date('Y'))}}">
											<span>年</span>
											<input class="short" type="text" name="start_month" value="{{old('start_month', date('m'))}}">
											<span>月</span>
											<span>～</span>
											<input class="short" type="text" name="end_year" value="{{old('end_year', date('Y'))}}">
											<span>年</span>
											<input class="short" type="text" name="end_month" value="{{old('end_month', date('m'))}}">
											<span>月</span>
										</div>

										<div class="searchData item">
											<label>所属会社</label>
											<select class="browser-default" name="group_company">
												<option value="" selected>選択してください。</option>
												@foreach($groupCompanies as $groupCompany)
												<option value="{{$groupCompany->id}}" @if(old('group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
												@endforeach
											</select>
											<span class="title">所属部署</span>
											<select class="browser-default" name="dept">
												<option value="" selected>選択してください。</option>
												@foreach($depts as $dept)
												<option value="{{$dept->id}}" @if(old('dept')==$dept->id) selected @endif>{{$dept->name}}</option>
												@endforeach
											</select>
										</div>
										<div class="searchData item">
											<label>プロジェクトコード</label>
											<div class="input-field">
												<input type="text" name="project_id" placeholder="20P0001" value="{{old('project_id')}}">
											</div>
										</div>


									</div>
									<!--contentsLeft end-->

									<!--contentsRight start-->
									<div class="contentsRight">
										<a href="javascript:document.form_worktime.submit();" class="waves-effect waves-light dlBtn"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a>
									</div>
									<!--contentsRight end-->

								</form>

							</div>
							<!--aggregateBox end-->

							<!--aggregateBox start-->
							<div class="aggregateBox">

								<div class="title">作業時間データ出力（月単位）</div>

								<form class="contents form" name="form_monthlyworktime" method="get" action="{{url('/mng/aggregate/monthlyworktimes')}}" >

									<!--contentsLeft start-->
									<div class="contentsLeft">

										<div class="searchDate input-field">
											<span>年月</span>
											<input class="short" type="text" name="monthly_start_year" value="{{old('monthly_start_year',  $startFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="monthly_start_month" value="{{old('monthly_start_month', $startFiscalMonth)}}">
											<span>月</span>
											<span>～</span>
											<input class="short" type="text" name="monthly_end_year" value="{{old('monthly_end_year', $endFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="monthly_end_month" value="{{old('monthly_end_month', $endFiscalMonth)}}">
											<span>月</span>
										</div>

										<div class="searchData item">
											<label>所属会社</label>
											<select class="browser-default" name="monthly_group_company">
												<option value="" selected>選択してください。</option>
												@foreach($groupCompanies as $groupCompany)
												<option value="{{$groupCompany->id}}" @if(old('monthly_group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
												@endforeach
											</select>
											<span class="title" style="white-space:nowrap">所属部署</span>
											<select class="browser-default dept" name="monthly_dept">
												<option value="" selected>選択してください。</option>
												@foreach($depts as $dept)
												<option value="{{$dept->id}}" @if(old('monthly_dept')==$dept->id) selected @endif>{{$dept->name}}</option>
												@endforeach
											</select>
										</div>

										<div class="searchData item">
											<label>社員名</label>
											<select class="browser-default select_search" name="monthly_pic">
												<option value="" selected>選択してください。</option>
												@foreach($users as $user)
												<option value="{{$user['id']}}" @if(old('monthly_pic')==$user['id']) selected @endif>{{$user['name']}}</option>
												@endforeach
											</select>
											<div class="checkbox">
												<label style="margin-left:20px">
												<input type="checkbox" class="filled-in including_retirees" name="including_retirees" @if ( (null != old('including_retirees'))&&old('including_retirees')=='on')  checked="checked" @endif>
												<span>退職者含む</span>
												</label>
											</div>
										</div>
										<div class="searchData item">
											<label>プロジェクトコード</label>
											<div class="input-field">
												<input type="text" name="monthly_project_id" placeholder="20P0001" value="{{old('monthly_project_id')}}">
											</div>
										</div>

									</div>
									<!--contentsLeft end-->

									<!--contentsRight start-->
									<div class="contentsRight">
										<a href="javascript:document.form_monthlyworktime.submit();" class="waves-effect waves-light dlBtn"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a>
									</div>
									<!--contentsRight end-->

								</form>

							</div>
							<!--aggregateBox end-->

							<!--aggregateBox start-->
							<div class="aggregateBox">

								<div class="title">原価管理集計用データ出力</div>

								<form class="contents form" name="form_cost" method="get" action="{{url('/mng/aggregate/costs')}}" >

									<!--contentsLeft start-->
									<div class="contentsLeft">

										<div class="searchDate input-field">
											<span>年月</span>
											<input class="short" type="text" name="cost_start_year" value="{{old('cost_start_year', date('Y'))}}">
											<span>年</span>
											<input class="short" type="text" name="cost_start_month" value="{{old('cost_start_month', date('m'))}}">
											<span>月</span>
											<span>～</span>
											<input class="short" type="text" name="cost_end_year" value="{{old('cost_end_year', date('Y'))}}">
											<span>年</span>
											<input class="short" type="text" name="cost_end_month" value="{{old('cost_end_month', date('m'))}}">
											<span>月</span>
										</div>

										<div class="searchData item">
											<label>会社</label>
											<select class="browser-default" name="cost_group_company">
												<option value="" selected>選択してください。</option>
												@foreach($groupCompanies as $groupCompany)
												<option value="{{$groupCompany->id}}" @if(old('cost_group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
												@endforeach
											</select>
											<span class="title">部門</span>
											<select class="browser-default" name="cost_dept">
												<option value="" selected>選択してください。</option>
												@foreach($groupDepts as $dept)
												<option value="{{$dept->id}}" @if(old('cost_dept')==$dept->id) selected @endif>{{$dept->name}}</option>
												@endforeach
											</select>
										</div>
										<div class="searchData item">
											<label>プロジェクトコード</label>
											<div class="input-field">
												<input type="text" name="cost_project_id" placeholder="20P0001" value="{{old('cost_project_id')}}">
											</div>
										</div>


									</div>
									<!--contentsLeft end-->

									<!--contentsRight start-->
									<div class="contentsRight">
										<a href="javascript:document.form_cost.submit();" class="waves-effect waves-light dlBtn"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a>
									</div>
									<!--contentsRight end-->

								</form>

							</div>
							<!--aggregateBox end-->

							@role('system|officer')
							<!--aggregateBox start-->
							<div class="aggregateBox">

								<div class="title">プロジェクト収支データ出力</div>

								<form class="contents form" name="form_project" method="get" action="{{url('/mng/aggregate/projects')}}" >

									<!--contentsLeft start-->
									<div class="contentsLeft">

										<div class="searchDate input-field">
											<span>年月</span>
											<input class="short" type="text" name="project_start_year" value="{{old('project_start_year', $startFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="project_start_month" value="{{old('project_start_month', $startFiscalMonth)}}">
											<span>月</span>
											<span>～</span>
											<input class="short" type="text" name="project_end_year" value="{{old('project_end_year', $endFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="project_end_month" value="{{old('project_end_month', $endFiscalMonth)}}">
											<span>月</span>
										</div>

										<div class="searchData item">
											<label>取引先コード</label>
											<div class="input-field">
												<input type="text" name="project_company_id" placeholder="00025,00384" value="{{old('project_company_id')}}">
											</div>
										</div>
										<div class="searchData item">
											<label>取引先名</label>
											<div class="input-field">
												<input type="text" class="long" name="project_company_name" placeholder="株式会社〇〇〇,株式会社△△△,＊△△△＊" value="{{old('project_company_name')}}">
											</div>
										</div>

										<div class="searchData item">
											<label>プロジェクトコード</label>
											<div class="input-field">
												<input type="text" name="project_project_id" placeholder="20P0001,20M00*" value="{{old('project_project_id')}}">
											</div>
										</div>
										<div class="searchData">
											<span style="color:red;white-space:pre-wrap;font-size: 13px;">※取引先名とプロジェクトコードはワイルドカード「*」（半角全角どちらでもOK）を指定して部分一致検索が可能です。<br>【例】前方一致：プライム＊、後方一致：＊ネット、部分一致：*プライム* </span>
										</div>


									</div>
									<!--contentsLeft end-->

									<!--contentsRight start-->
									<div class="contentsRight">
										<a href="javascript:document.form_project.submit();" class="waves-effect waves-light dlBtn"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a>
									</div>
									<!--contentsRight end-->

								</form>

							</div>
							<!--aggregateBox end-->

							<!--aggregateBox start-->
							<div class="aggregateBox">

								<div class="title">社員別労働時間一覧表</div>

								<form class="contents form" name="form_workingreport" method="get" action="{{url('/mng/aggregate/workingreport')}}" >

									<!--contentsLeft start-->
									<div class="contentsLeft">

										<div class="searchDate input-field">
											<span>年月</span>
											<input class="short" type="text" name="report_start_year" value="{{old('report_start_year',  $startFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="report_start_month" value="{{old('report_start_month', $startFiscalMonth)}}">
											<span>月</span>
											<span>～</span>
											<input class="short" type="text" name="report_end_year" value="{{old('report_end_year', $endFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="report_end_month" value="{{old('report_end_month', $endFiscalMonth)}}">
											<span>月</span>
										</div>
										<div class="searchData item">
											<label>所属会社</label>
											<select class="browser-default" name="report_group_company">
												<option value="" selected>選択してください。</option>
												@foreach($groupCompanies as $groupCompany)
												<option value="{{$groupCompany->id}}" @if(old('report_group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
												@endforeach
											</select>
											<span class="title" style="white-space:nowrap">所属部署</span>
											<select class="browser-default" name="report_dept">
												<option value="" selected>選択してください。</option>
												@foreach($depts as $dept)
												<option value="{{$dept->id}}" @if(old('report_dept')==$dept->id) selected @endif>{{$dept->name}}</option>
												@endforeach
											</select>
										</div>

									</div>
									<!--contentsLeft end-->

									<!--contentsRight start-->
									<div class="contentsRight">
										<a href="javascript:document.form_workingreport.submit();" class="waves-effect waves-light dlBtn"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a>
									</div>
									<!--contentsRight end-->

								</form>

							</div>
							<!--aggregateBox end-->

							<!--aggregateBox start-->
							<div class="aggregateBox">

								<div class="title">社員別労働時間一覧表②</div>

								<form class="contents form" name="form_attendancesummary" method="get" action="{{url('/mng/aggregate/attendancesummary')}}" >

									<!--contentsLeft start-->
									<div class="contentsLeft">

										<div class="searchDate input-field">
											<span>年月</span>
											<input class="short" type="text" name="summary_start_year" value="{{old('summary_start_year', $startFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="summary_start_month" value="{{old('summary_start_month', $startFiscalMonth)}}">
											<span>月</span>
											<span>～</span>
											<input class="short" type="text" name="summary_end_year" value="{{old('summary_end_year', $endFiscalYear)}}">
											<span>年</span>
											<input class="short" type="text" name="summary_end_month" value="{{old('summary_end_month', $endFiscalMonth)}}">
											<span>月</span>
										</div>
										<div class="searchData item">
											<label>所属会社</label>
											<select class="browser-default" name="summary_group_company">
												<option value="" selected>選択してください。</option>
												@foreach($groupCompanies as $groupCompany)
												<option value="{{$groupCompany->id}}" @if(old('summary_group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
												@endforeach
											</select>
											<span class="title" style="white-space:nowrap">所属部署</span>
											<select class="browser-default" name="summary_dept">
												<option value="" selected>選択してください。</option>
												@foreach($depts as $dept)
												<option value="{{$dept->id}}" @if(old('summary_dept')==$dept->id) selected @endif>{{$dept->name}}</option>
												@endforeach
											</select>
										</div>

									</div>
									<!--contentsLeft end-->

									<!--contentsRight start-->
									<div class="contentsRight">
										<a href="javascript:document.form_attendancesummary.submit();" class="waves-effect waves-light dlBtn"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a>
									</div>
									<!--contentsRight end-->

								</form>

							</div>
							<!--aggregateBox end-->

							<!--aggregateBox start-->
							<div class="aggregateBox">

								<div class="title">出勤簿</div>

								<form class="contents form" name="form_attendancebook" method="get" action="{{url('/mng/aggregate/attendancebook')}}" >

									<!--contentsLeft start-->
									<div class="contentsLeft">

										<div class="searchDate input-field">
											<span>年</span>
											<input class="short" type="text" name="book_year" value="{{old('book_year',  $startFiscalYear)}}">
											<span>年</span>
										</div>
										<div class="searchData item">
											<label>所属会社</label>
											<select class="browser-default" name="book_group_company">
												<option value="" selected>選択してください。</option>
												@foreach($groupCompanies as $groupCompany)
												<option value="{{$groupCompany->id}}" @if(old('book_group_company')==$groupCompany->id) selected @endif>{{$groupCompany->name}}</option>
												@endforeach
											</select>
											<span class="title" style="white-space:nowrap">所属部署</span>
											<select class="browser-default dept" name="book_dept">
												<option value="" selected>選択してください。</option>
												@foreach($depts as $dept)
												<option value="{{$dept->id}}" @if(old('book_dept')==$dept->id) selected @endif>{{$dept->name}}</option>
												@endforeach
											</select>
											</div>
										<div class="searchData item">
										<label>社員名</label>
										<select class="browser-default select_search" name="book_pic">
										<option value="" selected>選択してください。</option>
												@foreach($users as $user)
												<option value="{{$user['id']}}" @if(old('book_pic')==$user['id']) selected @endif>{{$user['name']}}</option>
												@endforeach
											</select>
											<div class="checkbox">
												<label style="margin-left:20px">
												<input type="checkbox" class="filled-in including_retirees" name="including_retirees"  @if ( (null != old('including_retirees'))&&old('including_retirees')=='on')  checked="checked" @endif>
												<span>退職者含む</span>
												</label>
											</div>
										</div>

									</div>
									<!--contentsLeft end-->

									<!--contentsRight start-->
									<div class="contentsRight">
										<a href="javascript:document.form_attendancebook.submit();" class="waves-effect waves-light dlBtn"><img src="{{asset('img/icon_dl_fill_white.svg')}}" alt="">ダウンロード</a>
									</div>
									<!--contentsRight end-->

								</form>

							</div>
							<!--aggregateBox end-->
							@endrole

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
		<script src="{{asset('js/select2.min.js')}}"></script>
		<script>
			$(document).ready(function(){
				$('.select_search').select2({
					language: 'ja',
					dropdownAutoWidth: true,
					width: '160px'
				});
				$('.including_retirees').each(function() {
					$(this).trigger('change');
				});
			});

			$('.dept').on('change', function(){
				let users = @json($users);
				isChecked = $(this).parents('.contentsLeft').find('.including_retirees').prop("checked");
				userSelect = $(this).parents('.contentsLeft').find('.select_search');

				userSelect = $(this).parent().parent().find('.select_search');
				userSelect.children().remove();
				option = $('<option>').val('').prop('selected', true).text("{{config('common.select_caption')['']}}");
				userSelect.append(option);

				for(userId in users) {
					if($(this).val()==''||users[userId].dept_id==parseInt($(this).val())) {
						if(users[userId].retired==0||isChecked) {
							option = $('<option>').val(users[userId].id).text(users[userId].name);
							userSelect.append(option);
						}
					}
				}
			});


			$('.including_retirees').on('change', function() {
				let isChecked = $(this).prop("checked");
				let users = @json($users);
				deptSelect = $(this).parents('.contentsLeft').find('.dept');
				userSelect = $(this).parents('.contentsLeft').find('.select_search');

				userSelect.each(function() {
					var selectedVal = $(this).val();
					$(this).children().remove();
					option = $('<option>').val('').prop('selected', true).text("{{config('common.select_caption')['']}}");
					$(this).append(option);

					for(userId in users) {
						if(users[userId].retired==0||isChecked) {
							
							if(deptSelect.val()==''||users[userId].dept_id==parseInt(deptSelect.val())) {
								option = $('<option>').val(users[userId].id).text(users[userId].name);
								$(this).append(option);
							}
						}
					}
					$(this).val(selectedVal).trigger("change");
					if($(this).prop("selectedIndex")<1) $(this).prop("selectedIndex", 0);
				});

			});

		</script>
		<!--scripts end-->

	</body>
</html>

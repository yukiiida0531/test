<!--header start-->
<div class="header z-depth-2">
		<div class="logo">
			<a href="{{url('/')}}" class="waves-effect waves-light"><img src="{{asset('img/logo_cmn.svg')}}" alt=""></a>
		</div>
		<div class="contents">
			<div class="date">{{date('Y/m/d')}}</div>
			<div class="nav">
				<ul>
					<li class="message">
							<a href="javascript:void(0);" class="jsHasChild waves-effect waves-light"><img src="{{asset('img/icon_app_stroke.svg')}}" alt=""><span>メッセージ</span></a>
							<div class="childMenu collection z-depth-2">
							<!--
									<a href="{{url('/user/notice/create')}}" class="collection-item waves-effect waves-light">新規投稿</a>
							-->
								<a href="{{url('/user/notice')}}" class="collection-item waves-effect waves-light">投稿一覧</a>
							</div>
						</li>
					<li class="app">
						<a href="javascript:void(0);" class="jsHasChild waves-effect waves-light"><img src="{{asset('img/icon_app_stroke.svg')}}" alt=""><span>各種申請</span></a>
						<div class="childMenu collection z-depth-2">
							<a href="{{url('/user/webreq/holiday/create')}}" class="collection-item waves-effect waves-light">休暇申請</a>
							<a href="{{url('/user/webreq/holiday')}}" class="collection-item waves-effect waves-light">休暇申請一覧</a>
							<a href="{{url('/user/webreq/tardy/create')}}" class="collection-item waves-effect waves-light">遅刻・早退申請</a>
							<a href="{{url('/user/webreq/tardy')}}" class="collection-item waves-effect waves-light">遅刻・早退申請一覧</a>
							@if ($user->remote==1)
								<a href="{{url('/user/webreq/remote/create')}}" class="collection-item waves-effect waves-light">在宅勤務申請</a>
								<a href="{{url('/user/webreq/remote')}}" class="collection-item waves-effect waves-light">在宅勤務申請一覧</a>
							@endif
							<a href="{{url('/user/webreq/travel/create')}}" class="collection-item waves-effect waves-light">旅費・仮払申請</a>
							<a href="{{url('/user/webreq/travel')}}" class="collection-item waves-effect waves-light">旅費・仮払申請 一覧</a>
							<a href="{{url('/user/webreq/card/create')}}" class="collection-item waves-effect waves-light">名刺申請</a>
							<a href="{{url('/user/reports')}}" class="collection-item waves-effect waves-light mobileMenu">報告書スマホ入力</a>
							@if ($user->web_payslip==1)
								@php
									$URL = config('common.web_payslip_URL');
								@endphp
								<a href="{{$URL}}" target="_blank" class="collection-item waves-effect waves-light">{{config('common.web_payslip_label')}}</a>
							@endif
							</div>
					</li>
					<li class="report">
						<a href="javascript:void(0);" class="jsHasChild waves-effect waves-light"><img src="{{asset('img/icon_report_stroke.svg')}}" alt=""><span>勤務報告書</span></a>
						<div class="childMenu collection z-depth-2">
							<a href="{{url('/user/reports/edit')}}" class="collection-item waves-effect waves-light">報告書入力</a>
							@php
								$ym = date('Ym');
								$day = str_pad(date('d'), 2, 0, STR_PAD_LEFT);
							@endphp
							<a href="{{url('/user/reports/edit?ym='.$ym.'&day='.$day)}}" class="collection-item waves-effect waves-light">報告書本日分入力</a>
							<a href="{{url('/user/reports')}}" class="collection-item waves-effect waves-light">報告書確認</a>
						</div>
					</li>
					<li class="gtw"><a href="javascript:void(0);" class="waves-effect waves-light" id="jsOpenGtwBox"><img src="{{asset('img/icon_gtw_stroke.svg')}}" alt=""><span>出退勤</span></a></li>
					<li class="name">
						<a href="javascript:void(0);" class="jsHasChild waves-effect waves-light"><span>{{isset($user) ? $user->employee_code : ''}}</span><span>{{isset($user) ? $user->name : ''}}</span><img src="{{asset('img/icon_member_stroke.svg')}}" alt=""></a>
						<div class="childMenu collection z-depth-2">
						@unlessrole('guest')
						<a href="https://niconsul.com/afwkji/ni/niware/" class="collection-item waves-effect waves-light">NI Collabo 360</a>
						@endunless
						<a href="{{url('/auth/password')}}" class="collection-item waves-effect waves-light">パスワード変更</a>
							<a href="{{ route('logout') }}" class="collection-item waves-effect waves-light" onclick="event.preventDefault();document.getElementById('logout-form').submit();">ログアウト</a>
						</div>
					</li>
				</ul>
				<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
						@csrf
				</form>
			</div>
		</div>
	</div>
	<!--header end-->

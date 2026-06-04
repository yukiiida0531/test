			<!--sidebar start-->
			<div class="sidebar @cannot('read') guest @endcannot">
					<ul>
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_prd_fill.svg')}}" alt=""><span>プロジェクト管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/proj/projects')}}" class="waves-effect waves-light">プロジェクト一覧</a>
								@can('write')
								<a href="{{url('/proj/projects/create')}}" class="waves-effect waves-light">プロジェクト追加</a>
								@endcan
								<a href="{{url('/proj/suppliers')}}" class="waves-effect waves-light">発注一覧</a>
								<a href="{{url('/proj/tasks')}}" class="waves-effect waves-light">タスク一覧</a>
								<a href="{{url('/proj/quotations')}}" class="waves-effect waves-light">見積書一覧</a>
								<a href="{{url('/proj/bills')}}" class="waves-effect waves-light">請求書一覧</a>
								<a href="{{url('/proj/bills/shipping')}}" class="waves-effect waves-light">請求書発送日入力</a>
								<a href="{{url('/proj/totalbills')}}" class="waves-effect waves-light">合計請求書一覧</a>
								@role('system')
								<a href="{{url('/proj/depositlist')}}" class="waves-effect waves-light">入金予定一覧</a>
								@endrole
							</div>
						</li>
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_app_stroke.svg')}}" alt=""><span>稟議書管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/proj/approvals')}}" class="waves-effect waves-light">稟議書一覧</a>
								<a href="{{url('/proj/approvals/server')}}" class="waves-effect waves-light">稟議書明細一覧<br>(ﾚﾝﾀﾙｻｰﾊﾞｰ関連)</a>
								@can('write')
								<a href="{{url('/proj/approvals/create')}}" class="waves-effect waves-light">稟議書追加(一般)</a>
								<a href="{{url('/proj/approvals/createoutsource')}}" class="waves-effect waves-light">稟議書追加(外注)</a>
								<a href="{{url('/proj/approvals/createserver')}}" class="waves-effect waves-light">稟議書追加<br>(ﾚﾝﾀﾙｻｰﾊﾞｰ関連)</a>
								<a href="{{url('/proj/approvals/createcompany')}}" class="waves-effect waves-light">稟議書追加<br>(新規取引口座)</a>
								@endcan
							</div>
						</li>
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_suppliers_fill.svg')}}" alt=""><span>取引先管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/proj/companies')}}" class="waves-effect waves-light">取引先一覧</a>
<!--
								@can('write')
								<a href="{{url('/proj/companies/create')}}" class="waves-effect waves-light">取引先追加</a>
								@endcan
-->
							</div>
						</li>
						@role('system|officer|manager')
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_gtw_stroke.svg')}}" alt=""><span>出退勤管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/mng/attendance')}}" class="waves-effect waves-light">出退勤管理</a>
							</div>
						</li>
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_prd_fill.svg')}}" alt=""><span>データ集計</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/mng/aggregate')}}" class="waves-effect waves-light">データダウンロード</a>
							</div>
						</li>
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_report_stroke.svg')}}" alt=""><span>勤務報告書管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/mng/reports')}}" class="waves-effect waves-light">勤務報告書管理</a>
								@if($user->dept_id==2||$user->roles[0]->name=='system')
								<a href="{{url('/mng/employees/list')}}" class="waves-effect waves-light">基準時間変更</a>
								@endif
							</div>
						</li>
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_app_stroke.svg')}}" alt=""><span>申請管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/mng/holidayreq')}}" class="waves-effect waves-light">休暇申請管理</a>
								<a href="{{url('/mng/tardyreq')}}" class="waves-effect waves-light">遅刻・早退申請管理</a>
								<a href="{{url('/mng/travelreq')}}" class="waves-effect waves-light">旅費・仮払申請管理</a>
								<a href="{{url('/mng/cardreq')}}" class="waves-effect waves-light">名刺申請管理</a>
								<a href="{{url('/mng/remotereq')}}" class="waves-effect waves-light">在宅勤務申請管理</a>
							</div>
						</li>
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_app_stroke.svg')}}" alt=""><span>有給休暇管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/mng/paidholidays')}}" class="waves-effect waves-light">有給休暇管理台帳</a>
								@role('system|officer')
								<a href="{{url('/mng/leaves')}}" class="waves-effect waves-light">休業休職一覧</a>
								@endrole
							</div>
						</li>
						@endrole
						@role('system')
						<li>
							<a href="javascript:void(0);" class="hasChild"><img src="{{asset('img/icon_manage_fill.svg')}}" alt=""><span>マスタ管理</span></a>
							<div class="childMenu initOpen">
								<a href="{{url('/mng/employees')}}" class="waves-effect waves-light">社員マスタ管理</a>
								<a href="{{url('/mng/depts')}}" class="waves-effect waves-light">部署マスタ管理</a>
								<a href="{{url('/mng/holidays')}}" class="waves-effect waves-light">休業日マスタ管理</a>
								<a href="{{url('/mng/settings')}}" class="waves-effect waves-light">システム設定</a>
								<a href="{{url('/mng/segments')}}" class="waves-effect waves-light">セグメント管理</a>
							</div>
						</li>
						@endrole
					</ul>
					<a href="javascript:void(0);" class="toggleSidebar jsToggleSidebar"><img src="{{asset('img/icon_toggle_arrow.svg')}}" alt=""></a>
				</div>
				<!--sidebar end-->

				<!--gtwContents start-->
				<div class="gtwContents" id="jsGtwBox">

					<!--inner start-->
					<div class="inner">

						<!--today start-->
						<div class="today">
							<div class="date" id="jsNowDate"></div>
							<div class="time">
								<strong id="jsNowTime"></strong>
								<span id="current_attendance"></span>
							</div>
						</div>
						<!--today end-->

						<!--statusBtn start-->
						<div class="statusBtn">
							@if(isset($user)&&$user->is_remote)
							<span class="z-depth-2" style="padding:5px 25px;background-color:orange;border-radius:5px;color:#ffffff;font-size:13px;">本日は在宅勤務です</span>
							@endif
							<ul>

								<li><a href="javascript:void(0);" class="z-depth-3 waves-effect" id="start_work">出勤</a><span id="start_time"></span></li>
								<li><a href="javascript:void(0);" class="z-depth-3 waves-effect" id="end_work">退勤</a><span id="end_time"></span></li>
								<li><a href="javascript:void(0);" class="z-depth-3 waves-effect" id="out_work">外出</a><span id="out_time"></span></li>
								<li><a href="javascript:void(0);" class="z-depth-3 waves-effect" id="in_work">入室</a><span id="in_time"></span></li>
								<li><a href="javascript:void(0);" class="z-depth-3 waves-effect" id="start_direct">直行</a><span id="start_direct_time"></span></li>
								<li><a href="javascript:void(0);" class="z-depth-3 waves-effect" id="end_direct">直帰</a><span id="end_direct_time"></span></li>

							</ul>
						</div>
						<!--statusBtn end-->

					</div>
					<!--inner end-->

				</div>
				<!--gtwBox end-->

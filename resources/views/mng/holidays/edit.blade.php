<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>休業日一覧 |  プライムグループ社内システム</title>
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
									@if($search['type'] == 'holidays')
									<a href="{{url('/mng/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.holiday_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">休業日更新</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--searchPrd start-->
					<div class="searchPrd">
						<div class="title">休業日一覧</div>
					</div>
					<!--searchPrd end-->

					@if ($errors->any())
					<div class="errorBox holiday">
						<ul>
							@foreach ($errors->keys() as $key)
							@php
								$itemName = '';
								if(strpos($key,'.') !== false){
									list($prefix, $row) = explode('.', $key);
									$itemName = ($row+1).'行目: ';
								}
							@endphp
							<li>
								<div class="inner">{{$itemName}}{{$errors->first($key)}}</div>
							</li>
							@endforeach
						</ul>
					</div>
					@endif

					<form method="post" action="{{url('/mng/holidays/'.$year)}}" id="form">
            @csrf
            @method('PUT')

					<!--searchResult start-->
					<div class="searchResult">

							<!--searchResultHeader start-->
							<div class="searchResultHeader">

								<!--leftContents start-->
								<div class="leftContents">
									<span class="year">{{$year}}年</span>
								</div>
								<!--leftContents end-->

                <input type="hidden" name="year" value={{$year}}

								<!--rightContents start-->
								<div class="rightContents">
									<a href="javascript:void(0);" class="waves-effect waves-light" id="holiday-add"><img src="{{asset('img/icon_toggle_white.svg')}}" alt="">新規追加</a>
								</div>
								<!--rightContents end-->

							</div>
							<!--searchResultHeader end-->

								<table class="shkTable" id="holiday_tbl">

									<thead>
										<tr>
											<th style="width: 70px;">月</th>
											<th style="width: 70px;">日</th>
											<th style="width: 420px;">備考</th>
											<th style="width: 97px;">操作</th>
										</tr>
									</thead>

									<tbody>

										@php
											$tempMonths = $tempDays = $tempNotes = [];
											if(!empty(old('month', []))) {
												$tempMonths = old('month', []);
												$tempDays = old('day', []);
												$tempNotes = old('note', []);
											} else {
												foreach($holidays as $holiday) {
													$tempMonths[] = $holiday->month;
													$tempDays[] = $holiday->day;
													$tempNotes[] = $holiday->note;
												}
											}
										@endphp

										@foreach($tempMonths as $index => $value)
										<tr>
											<td>
												<input class="{{$errors->has('month.'.$index)?' is-invalid':''}}" type="text" name="month[]" value="{{isset($tempMonths[$index]) ? $tempMonths[$index] : ''}}">
											</td>
											<td>
												<input class="{{$errors->has('day.'.$index)?' is-invalid':''}}" type="text" name="day[]" value="{{isset($tempDays[$index]) ? $tempDays[$index] : ''}}">
											</td>
											<td>
												<input class="{{$errors->has('note.'.$index)?' is-invalid':''}}" type="text" name="note[]" value="{{isset($tempNotes[$index]) ? $tempNotes[$index] : ''}}">
											</td>
											<td>
												<a href="javascript:void(0);" class="button waves-effect waves-light" onclick="deleteHolidayRow(this)">削除</a>
											</td>
										</tr>
                    @endforeach
									</tbody>

								</table>

                <!--btnArea start-->
                <div class="btnArea">
                  <input type="submit" value="更新" class="waves-effect waves-light">
                </div>
                <!--btnArea end-->

					</div>
					<!--searchResult end-->
				</form>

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
      function insertHolidayRow() {
          var index = $("[name^='month']").length;
          var table = document.getElementById('holiday_tbl');
          var row = table.insertRow(-1);
          var cell1 = row.insertCell(-1);
          var cell2 = row.insertCell(-1);
          var cell3 = row.insertCell(-1);
          var cell4 = row.insertCell(-1);
          cell1.innerHTML = '<input type="text" name="month[]" value="" />';
          cell2.innerHTML = '<input type="text" name="day[]" value="" />';
          cell3.innerHTML = '<input type="text" name="note[]" value="" />';
          cell4.innerHTML = '<a href="" class="button waves-effect waves-light" onclick="deleteHolidayRow(this)">削除</a>';
      }

      $('#holiday-add').on('click', function(){
        insertHolidayRow();
        return false;
      });

      function deleteHolidayRow(obj) {
          tr = obj.parentNode.parentNode;
          tr.parentNode.deleteRow(tr.sectionRowIndex);
          return false;
      }
    </script>
		<!--scripts end-->

	</body>
</html>

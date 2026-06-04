<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>合計請求書 |  プライムグループ社内システム</title>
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
				<div class="oneColumn oneColumnBgColor">

					<!--breadClumnbs start-->
					<div class="breadClumnbs">
						<nav>
							<div class="nav-wrapper">
								<div>
									<a href="{{url('/')}}" class="breadcrumb">ホーム</a>
									@if(isset($search) && $search['type'] == 'totalbills')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.totalbill_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">合計元請求書一覧</span>
								</div>
							</div>
						</nav>
					</div>
					<!--breadClumnbs end-->

					<!--prdModHeader start-->
					<div class="prdModHeader">

						<!--tab start-->
						<div class="tab">
							<ul>
								<li><a href="{{url('/proj/totalbills/'.$totalBill->id)}}">合計請求書</a></li>
								<li><a href="{{url('/proj/totalbills/'.$totalBill->id.'/delivery')}}">合計納品書</a></li>
								<li><a href="{{url('/proj/totalbills/'.$totalBill->id.'/info')}}">請求情報</a></li>
								<li><span>合計元請求書一覧</span></li>
							</ul>
						</div>
						<!--tab end-->

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--add">

						<div class="bgFillTitle">
							<span>{{$totalBill->total_bill_code}}</span>
							<span>{{$totalBill->company->name}}合計請求書</span>
						</div>

						<div class="searchResult fullWidth">

						<!--searchResultContents start-->
						<div class="searchResultContents">
							<table class="highlight">
								<thead>
									<tr class="centered">
										<th>コード</th>
										<th>請求コード</th>
										<th>件名</th>
										<th>責任者</th>
										<th>担当者</th>
										<th>請求種別</th>
										<th>請求日</th>
										<th>請求金額</th>
										<th>請求書発送日</th>
										<th>入金予定日</th>
										<th>請求状態</th>
									</tr>
								</thead>
								<tbody>

									@foreach ($totalBill->projectBills as $bill)

									<tr data-href="{{url('/proj/projects/'.$bill->projectDetail->project_id.'/'.$bill->projectDetail->detail_number.'/bill')}}">
										<td>{{$bill->projectDetail->full_id}}</td>
										<td>{{$bill->full_bill_number}}</td>
										<td class="left-align">{{$bill->projectDetail->subject}}</td>
										<td>{{$bill->projectDetail->representative->nickname}}</td>
										<td>{{$bill->projectDetail->getPics()}}</td>
										<td>{{config('common.bill_type')[$bill->projectDetail->project->bill_type]}}</td>
										<td>{{$bill->billing_date}}</td>
										<td class="alignRight">{{number_format($bill->billing_price)}}</td>
										<td>{{$bill->projectDetail->bill_sent_date}}</td>
										<td>{{$bill->projectDetail->planned_deposit_date}}</td>
										<td>@if($bill->projectDetail->project->bill_type != 0) {{config('common.billStatus')[$bill->projectDetail->bill_status]}} @else ー @endif</td>
									</tr>

									@endforeach

								</tbody>
							</table>
						</div>
						<!--searchResultContents end-->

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
		<!--scripts end-->

	</body>
</html>

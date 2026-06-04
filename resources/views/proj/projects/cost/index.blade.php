<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>コスト管理 | プロジェクト詳細 |  プライムグループ社内システム</title>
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
									@if(isset($search) && $search['type'] == 'projects')
									<a href="{{url('/proj/'.$search['sub_type'])}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									@if(isset($search) && $search['type'] == 'bills_shipping')
									<a href="{{url('/proj/bills/shipping')}}{{isset($search['query']) ? '?'.$search['query'] : ''}}" class="breadcrumb">{{config('common.project_search_type')[$search['sub_type']]}}</a>
									@endif
									<span class="breadcrumb">コスト管理</span>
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
                <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/edit')}}">プロジェクト情報</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/suppliers')}}">発注管理</a></li>
                <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/tasks')}}">タスク管理</a></li>
								<li><span>コスト管理</span></li>
								@if($projectDetail->project->bill_type != 0)
								@if($projectDetail->project->bill_type != 2 || $projectDetail->detail_number == 1)
                <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/quotations')}}">見積書</a></li>
								@endif
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/bill')}}">請求書</a></li>
								<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/delivery')}}">納品書</a></li>
								@endif
							</ul>
						</div>
						<!--tab end-->

					</div>
					<!--prdModHeader end-->

					<!--prdMod start-->
					<div class="prdMod prdMod--cost">

						<!--costBox start-->
						<div class="costBox">

							<div class="costContents">
								<div>
	            		<ul>
										@if($evmType==1)
	              		<li><span>見積ベース</span></li>
										@role('system|admin|officer')
	                  <li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/cost/cost')}}">社内単価ベース</a></li>
										@endrole
										@else
										<li><a href="{{url('/proj/projects/'.$projectDetail->project_id.'/'.$projectDetail->detail_number.'/cost')}}">見積ベース</a></li>
										<li><span>社内単価ベース</span></li>
										@endif
			            </ul>
								</div>
							</div>

							<!--title start-->
							<div class="title">
								<div class="name"><span>{{$projectDetail->full_id}}</span><span>{{$projectDetail->subject}}</span></div>
								<div class="span">
									<span>{{$projectDetail->started_date}}</span><span class="unit">～</span><span>{{$projectDetail->acceptance_date}}</span>
								</div>
							</div>
							<!--title end-->

							<!--info start-->
							<div class="info">
								<div class="infoTitle"><span>全体（{{config('common.evm_type')[$evmType]}}）</span></div>
								<div class="colors">
									<ul>
										<li><span style="background-color: #249F00; opacity: .3;"></span>PV:計画値</li>
										<li><span style="background-color: #FEE1E5; opacity: 1;"></span>AC：実コスト</li>
										<li><span style="background-color: #C8DCEF; opacity: 1;"></span>EV:出来高</li>
									</ul>
								</div>
							</div>
							<!--info end-->

							<!--canvas start-->
							<canvas id="myChart_total"></canvas>
							<!--canvas end-->

							@php
								$bac = isset($evm['pv']['total'][count($evm['pv']['total'])-1]) ? number_format($evm['pv']['total'][count($evm['pv']['total'])-1]) : '-';
              @endphp

							<!--infoBottom start-->
							<div class="infoBottom">
								<div class="infoBottomTitle">本日時点の状況分析</div>
								<ul>
									<li>完了時予算：{{$bac}}円</li>
									<li>出来高　　：<span id="ev_total"></span> 円</li>
									<li>計画値　　：<span id="pv_total"></span> 円  /  進捗状況： <span id="spi_total"></span></li>
									<li>実コスト　：<span id="ac_total"></span> 円  /  コスト状況： <span id="cpi_total"></span></li>
								</ul>
							</div>
							<!--infoBottom end-->

						</div>
						<!--costBox end-->


            @foreach($projectDetail->projectTasks as $task)

						<!--costBox start-->
						<div class="costBox">

							<!--info start-->
							<div class="info">
								<div class="infoTitle"><span>タスク{{$task->task_number}}：{{$task->task->name}}</span><span>担当：{{$task->user->name}}（{{config('common.evm_type')[$evmType]}}）</span></div>
                <div class="span">
									<span>{{$task->started_date}}</span><span class="unit">～</span><span>{{$task->ended_date}}</span>
								</div>
                <div class="colors">
									<ul>
										<li><span style="background-color: #249F00; opacity: .3;"></span>PV:計画値</li>
										<li><span style="background-color: #FEE1E5; opacity: 1;"></span>AC：実コスト</li>
										<li><span style="background-color: #C8DCEF; opacity: 1;"></span>EV:出来高</li>
									</ul>
								</div>
							</div>
							<!--info end-->

							<!--canvas start-->
							<canvas id="myChart_{{$task->task_number}}"></canvas>
							<!--canvas end-->

              @php
                $pv = $evm['pv'][$task->task_number][$evm['today']];
                $ev = $evm['ev'][$task->task_number][$evm['today']];
                $ac = $evm['ac'][$task->task_number][$evm['today']];
                $spi = $pv!=0 ? $ev/$pv : 0;
                $cpi = $ac!=0 ? $ev/$ac : 0;

								if ($evmType==1) {
									$unitPrice = $task->unit_price;
								} else {
									$unitPrice = $task->cost;
								}
								$bac = isset($task->quoted_man_days_cost) ? number_format($unitPrice * $task->quoted_man_days_cost) : '-';
								$daysCost = isset($task->quoted_man_days_cost) ? $task->quoted_man_days_cost : '-';
              @endphp

							<!--infoBottom start-->
							<div class="infoBottom">
								<div class="infoBottomTitle">本日時点の状況分析</div>
								<ul>
									<li>完了時予算：{{$bac}} 円 ({{$daysCost}} 人日)</li>
									<li>出来高　　：<span id="ev_{{$task->task_number}}"></span> 円 (<span data-unit_price="{{$unitPrice}}" id="ev_h_{{$task->task_number}}"></span> 人日)</li>
									<li>計画値　　：<span id="pv_{{$task->task_number}}"></span> 円 (<span id="pv_h_{{$task->task_number}}"></span> 人日) /  進捗状況： <span id="spi_{{$task->task_number}}"></span></li>
									<li>実コスト　：<span id="ac_{{$task->task_number}}"></span> 円 (<span id="ac_h_{{$task->task_number}}"></span> 人日) /  コスト状況： <span id="cpi_{{$task->task_number}}"></span></li>
								</ul>
							</div>
							<!--infoBottom end-->

						</div>
						<!--costBox end-->

            @endforeach

					</div>
					<!--prdMod end-->


				</div>
				<!--oneColumn end-->

			</div>
			<!--mainContents end-->

		</div>
		<!--wrap end-->


			<!--modal(受注先検索) start-->
			<div id="modal2" class="modal">
					<div class="modal-content">
							<div class="title">受注先検索</div>
							<form action="">

								<!--itemWrap start-->
								<div class="itemWrap">

									<!--item start-->
									<div class="item">
										<div class="input-field">
											<label>取引先コード</label>
											<input type="text" class="" name="code">
										</div>
									</div>
									<!--item end-->

									<!--item start-->
									<div class="item">
										<div class="input-field">
											<label>取引先名</label>
											<input type="text" class="" name="code">
										</div>
									</div>
									<!--item end-->

								</div>
								<!--itemWrap end-->

							<!--btnArea start-->
							<div class="btnArea">
								<a href="javascript:void(0);" class="waves-effect waves-light link">検索</a>
								<a href="javascript:void(0);" class="jsClearBtn waves-effect waves-light button">クリア</a>
								<a href="javascript:void(0);" class="modal-close waves-effect waves-light button">閉じる</a>
							</div>
							<!--btnArea end-->

							</form>
					</div>
				</div>
				<!--modal(受注先検索) end-->


		<!--scripts start-->
		<script src="{{asset('js/bundle.js')}}"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
    <script>

    var ctx_total = document.getElementById('myChart_total').getContext('2d');

    new Chart(ctx_total, {
        type: 'line',
        data: {
          "labels":@json($evm['labels']),
          "datasets":[
            {
              "label":"計画値（PV）",
              "data":@json($evm['pv']['total']),
              "backgroundColor":"rgba(153,255,51,0.2)",
              "borderColor":"rgba(153,255,51,0.4)",
              "borderWidth":2,
              "lineTension":0,
            },
            {
              "label":"実コスト（AC）",
              "data":@json($evm['ac']['total']),
              "backgroundColor":"rgba(200,0,205,0.2)",
              "borderColor":"rgba(200,0,205,0.4)",
              "borderWidth":2,
              "lineTension":0,
            },
            {
              "label":"出来高（EV）",
              "data":@json($evm['ev']['total']),
              "backgroundColor":"rgba(30,30,225,0.2)",
              "borderColor":"rgba(30,30,225,0.4)",
              "borderWidth":2,
              "lineTension":0,
            },
            {
              "label":"見積り金額",
              "data":@json($evm['quotedPrices']),
              "borderColor":"rgba(235,10,20,0.4)",
              "fill":false,
              "borderWidth":2,
            }
          ]
        },
        options: {
          scales: {
            xAxes: [
              {
                ticks: {}
              }
            ],
            yAxes: [
              {
                ticks: {
                  callback: function(label, index, labels) {
                    return label.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') +' 円';
                  },
                  max: {{$evm['max']}},
                }
              }
            ]
          }
        },
        lineAtIndex: [{{$evm['today']}}],
    })

    @foreach($projectDetail->projectTasks as $task)

    var ctx_{{$task->task_number}} = document.getElementById('myChart_{{$task->task_number}}').getContext('2d');

    new Chart(ctx_{{$task->task_number}}, {
        type: 'line',
        data: {
          "labels":@json($evm['labels']),
          "datasets":[
            {
              "label":"計画値（PV）",
              "data":@json($evm['pv'][$task->task_number]),
              "backgroundColor":"rgba(153,255,51,0.2)",
              "borderColor":"rgba(153,255,51,0.4)",
              "borderWidth":2,
              "lineTension":0,
            },
            {
              "label":"実コスト（AC）",
              "data":@json($evm['ac'][$task->task_number]),
              "backgroundColor":"rgba(200,0,205,0.2)",
              "borderColor":"rgba(200,0,205,0.4)",
              "borderWidth":2,
              "lineTension":0,
            },
            {
              "label":"出来高（EV）",
              "data":@json($evm['ev'][$task->task_number]),
              "backgroundColor":"rgba(30,30,225,0.2)",
              "borderColor":"rgba(30,30,225,0.4)",
              "borderWidth":2,
              "lineTension":0,
            },
            {
              "label":"見積り金額",
              "data":@json($evm['quotedPrices']),
              "borderColor":"rgba(235,10,20,0.4)",
              "fill":false,
              "borderWidth":2,
            }
          ]
        },
        options: {
          scales: {
            xAxes: [
              {
                ticks: {}
              }
            ],
            yAxes: [
              {
                ticks: {
                  callback: function(label, index, labels) {
                    return label.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',') +' 円';
                  },
                  max: {{$evm['max']}},
                  min: 0,
                }
              }
            ]
          }
        },
        lineAtIndex: [{{$evm['today']}}],
    })

    @endforeach

    const verticalLinePlugin = {
      getLinePosition: function (chart, pointIndex) {
        const meta = chart.getDatasetMeta(0); // first dataset is used to discover X coordinate of a point
        const data = meta.data;
        return data[pointIndex]._model.x;
      },
      renderVerticalLine: function (chartInstance, pointIndex) {
        if (pointIndex == 0) return;
        const lineLeftOffset = this.getLinePosition(chartInstance, pointIndex);
        const scale = chartInstance.scales['y-axis-0'];
        const context = chartInstance.chart.ctx;

				@if(!$evm['finished'])

        // render vertical line
        context.beginPath();
        context.strokeStyle = 'rgba(255,50,51,0.4)';
        context.moveTo(lineLeftOffset, scale.top + 30);
        context.lineTo(lineLeftOffset, scale.bottom);
        context.stroke();

        // write label
        context.fillStyle = "#ff0000";
        context.textAlign = 'center';
        context.fillText('TODAY', lineLeftOffset, scale.top + 20);

				@endif

      },
      afterDatasetsDraw: function (chart, easing) {
        if (chart.config.lineAtIndex) {
          chart.config.lineAtIndex.forEach(pointIndex => this.renderVerticalLine(chart, pointIndex));
        }
      }
    };

    Chart.plugins.register(verticalLinePlugin);

		$(document).ready(function(){
			@php
				$emvDataset = [];
				foreach($evm['pv'] as $taskNumber => $value) {
					$data = [];
					$data['ev'] = $evm['ev'][$taskNumber][$evm['today']];
					$data['pv'] = $evm['pv'][$taskNumber][$evm['today']];
					$data['ac'] = $evm['ac'][$taskNumber][$evm['today']];
					$evmDataset[$taskNumber] = $data;
				}
			@endphp

			let evmDataset = @json($evmDataset);

			for(let task in evmDataset) {
				let result = analyzeEvm(evmDataset[task]);
				$('#ev_'+task).text(String(evmDataset[task]['ev']).replace( /(\d)(?=(\d\d\d)+(?!\d))/g, '$1,'));
				$('#pv_'+task).text(String(evmDataset[task]['pv']).replace( /(\d)(?=(\d\d\d)+(?!\d))/g, '$1,'));
				$('#ac_'+task).text(String(evmDataset[task]['ac']).replace( /(\d)(?=(\d\d\d)+(?!\d))/g, '$1,'));
				$('#spi_'+task).text(result['spi']);
				$('#cpi_'+task).text(result['cpi']);

				let unitPrice = $('#ev_h_'+task).data('unit_price');
				let ev_per_day = unitPrice!="" ? Math.round(evmDataset[task]['ev']/unitPrice*10)/10 : "-";
				let pv_per_day = unitPrice!="" ? Math.round(evmDataset[task]['pv']/unitPrice*10)/10 : "-";
				let ac_per_day = unitPrice!="" ? Math.round(evmDataset[task]['ac']/unitPrice*10)/10 : "-";

				$('#ev_h_'+task).text(ev_per_day);
				$('#pv_h_'+task).text(pv_per_day);
				$('#ac_h_'+task).text(ac_per_day);			}
		});

		function analyzeEvm(dataset) {
			let data = {};
			let ev = dataset['ev'];
			let pv = dataset['pv'];
			let ac = dataset['ac'];
			if (pv==0) {
				if (ev==0)
					data['spi'] = "-";
				else {
					data['spi'] = "計画よりも早くタスクが進んでいます。";
				}
			} else {
				let spi = ev / pv;
				if (spi > 1.0)
					data['spi'] = "計画よりも早くタスクが進んでいます。";
				else
					data['spi'] = "計画よりも進捗が遅れています。改善策を検討してください。";
			}

			if (ac==0) {
				if (ev==0)
					data['cpi'] = "-";
				else {
					data['cpi'] = "出来高に対して実コストが少なくなっています。品質面に問題がないか確認してください。";
				}
			} else {
				let cpi = ev / ac;
				if (cpi > 1.0)
					data['cpi'] = "出来高に対して実コストが少なくなっています。品質面に問題がないか確認してください。";
				else
					data['cpi'] = "出来高に対して実コストが超過しています。改善策を検討してください。";
			}
			return data;
		}
    </script>
		<!--scripts end-->

	</body>
</html>

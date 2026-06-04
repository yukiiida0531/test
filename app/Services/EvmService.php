<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Yasumi\Yasumi;
use Carbon\Carbon;

use App\ProjectWorkingTime;
use App\ProjectTask;
use App\ProjectSupplier;
use App\Holiday;

class EvmService
{
  private $holidaysDataset = [];

  /**
   * 見積ベースのEVMデータ取得
   * @param  [type] $projectDetail [description]
   * @param  [type] $evmType
   * @return [type]                [description]
   */
  public function getEvmData($projectDetail, $evmType) {
    $evm = [];

    // プロジェクトの開始日と検収予定日(終了日)を設定
    $projectStartDate = new Carbon($projectDetail->started_date);
    $projectEndDate = isset($projectDetail->acceptance_date) ? new Carbon($projectDetail->acceptance_date) : $projectStartDate->clone()->addDay(30);

    $projectTasks = $projectDetail->projectTasks;

    // タスク番号のリスト生成
    $taskNumbers = [];
    foreach($projectTasks as $task) {
      $taskNumbers[] = $task->task_number;
    }

    // PV
    $pv = [];
    foreach($projectTasks as $task) {
      // タスクの開始日と終了日を取得
      $date = new Carbon($task->started_date);
      $taskEndDate = new Carbon($task->ended_date);
      // プロジェクトの開始/終了日より前/後ならプロジェクトの開始日/終了日を更新
      if ($date->lt($projectStartDate)) $projectStartDate = $date->clone();
      if ($taskEndDate->gt($projectEndDate)) $projectEndDate = $taskEndDate->clone();

      // タスク作業期間の間の営業日日数を取得
      $numberOfDay = $this->getNumberOfWorkingDay($date, $taskEndDate);
      // 一日当たりの出来高を算出
      $basePrice = $evmType == 1 ? $task->unit_price : $task->cost;
      $manDayCost = $basePrice * $task->quoted_man_days_cost / $numberOfDay;

      do {
        // タスク終了日なら処理を抜ける
        if ($date->diffInDays($taskEndDate)==0) break;
        $dateKey = $date->format('Y-m-d');
        if (!isset($pv[$dateKey])) $pv[$dateKey]['total'] = 0;

        // 祝日取得
        $holidays = $this->getHolidays($date->year);
        // 平日と休日の予定出来高を設定
        if ($date->IsWeekDay() && !$holidays->isHoliday($date) && !$this->isHoliday($date)) {
          // 平日
          $pv[$dateKey][$task->task_number] = $manDayCost;
          $pv[$dateKey]['total'] += $manDayCost;
        } else {
          // 休日
          $pv[$dateKey][$task->task_number] = 0;
          $pv[$dateKey]['total'] = 0;
        }
        // 翌日へ
        $date = $date->addDay();
      } while(true);
    }
    ksort($pv);

    // 予定出来高リスト初期化（前日データ保存用）
    $totals['total'] = 0;
    foreach($taskNumbers as $taskNumber) {
      $totals[$taskNumber] = 0;
    }
    // PVの出来高の累計を作成
    // 日付ごとの出来高で回す
    foreach($pv as $date => $tasks) {
      // 予定出来高リスト分回す
      foreach($totals as $index => $value) {
        // pvに出来高が設定されているか判定
        if (isset($tasks[$index])) {
          // 今日の値と前日の値を足す
          $totals[$index] += $tasks[$index];
          $tasks[$index] = round($totals[$index]);
          $pv[$date][$index] = $tasks[$index];
        } else {
          // 前日の値を入れる
          $pv[$date][$index] = $totals[$index];
        }
      }
    }

    // AC
    $ac = [];
    foreach($projectTasks as $task) {
      foreach($task->projectWorkingTimes as $workingTime) {
        // 作業日取得
        $date = new Carbon($workingTime->worked_date);

        $dateKey = $date->format('Y-m-d');
        if (!isset($ac[$dateKey])) $ac[$dateKey]['total'] = 0;
        // コスト算出
        $basePrice = $evmType == 1 ? $task->unit_price : $task->cost;
        $cost = $basePrice * $workingTime->working_time / 60 / 8;
        $ac[$dateKey][$task->task_number] = $cost;
        $ac[$dateKey]['total'] += $cost;
      }
    }
    ksort($ac);

    // 実コストリスト初期化（前日データ保存用）
    $totals['total'] = 0;
    foreach($taskNumbers as $taskNumber) {
      $totals[$taskNumber] = 0;
    }
    // ACのコストの累計を作成
    // 日付ごとのコストで回す
    foreach($ac as $date => $tasks) {
      // 実コストリスト分回す
      foreach($totals as $index => $value) {
        // acにコストが設定されているか判定
        if (isset($tasks[$index])) {
          // 今日の値と前日の値を足す
          $totals[$index] += $tasks[$index];
          $tasks[$index] = round($totals[$index]);
          $ac[$date][$index] = $tasks[$index];
        } else {
          // 前日の値を入れる
          $ac[$date][$index] = $totals[$index];
        }
      }
    }

    // EV
    $ev = [];
    foreach($projectTasks as $task) {
      // プロジェクト開始日から回す
      $date = $projectStartDate->clone();

      $workingTimes = $task->projectWorkingTimes;
      $prevWorkingTime = null;

      do {
        $dateKey = $date->format('Y-m-d');
        if (!isset($ev[$dateKey])) $ev[$dateKey]['total'] = 0;
        // // 作業時間を取得
        $workingTime = null;
        foreach($workingTimes as $tempWorkingTime) {
          if ($tempWorkingTime->worked_date == $dateKey) {
            $workingTime = $tempWorkingTime;
            break;
          }
        }
        if (!isset($workingTime)){
          $workingTime = $prevWorkingTime;
        }

        // 進捗率を取得
        $progressRate = isset($workingTime) ? $workingTime->progress_rate : 0;
        $prevWorkingTime = $workingTime;

        // 出来高を算出
        $basePrice = $evmType == 1 ? $task->unit_price : $task->cost;
        $value = $basePrice * $task->quoted_man_days_cost * $progressRate / 100;
        $ev[$dateKey][$task->task_number] = $value;
        $ev[$dateKey]['total'] += $value;
        // プロジェクト終了日なら抜ける
        if ($date->diffInDays($projectEndDate)==0) break;
        // また明日
        $date = $date->addDay();
      } while(true);
    }
    ksort($ev);

    $prevPvTotals['total'] = $prevAcTotals['total'] = $prevEvTotals['total'] = 0;
    foreach($taskNumbers as $taskNumber) {
      $prevPvTotals[$taskNumber] = 0;
      $prevAcTotals[$taskNumber] = 0;
      $prevEvTotals[$taskNumber] = 0;
    }

    $today = Carbon::now()->format('Y-m-d');
    $todayIndex = $projectEndDate->diffInDays($projectStartDate);
    $finished = true;
    $date = $projectStartDate->clone();
    $labels = [];
    $pvData = $acData = $evData = [];
    $prevPvTotal = $prevAcTotal = $prevEvTotal = 0;

    do {
      $dateKey = $date->format('Y-m-d');
      if ($dateKey == $today) {
        $todayIndex = $date->diffInDays($projectStartDate);
        $finished = false;
      }
      $labels[] = $dateKey;
      foreach($prevPvTotals as $index => $value) {
        if (isset($pv[$dateKey])) {
          $pvData[$index][] = round($pv[$dateKey][$index], -2);
          $prevPvTotals[$index] = $pv[$dateKey][$index];
        } else {
          $pvData[$index][] = round($prevPvTotals[$index], -2);
        }
      }
      foreach($prevAcTotals as $index => $value) {
        if (isset($ac[$dateKey])) {
          $acData[$index][] = round($ac[$dateKey][$index], -2);
          $prevAcTotals[$index] = $ac[$dateKey][$index];
        } else {
          $acData[$index][] = round($prevAcTotals[$index], -2);
        }
      }
      foreach($prevEvTotals as $index => $value) {
        if (isset($ev[$dateKey])) {
          $evData[$index][] = $ev[$dateKey][$index];
          $prevEvTotals[$index] = $ev[$dateKey][$index];
        } else {
          $evData[$index][] = $prevEvTotals[$index];
        }
      }

      if ($date->diffInDays($projectEndDate)==0) break;
      $date = $date->addDay();
    } while(true);

    // 発注先予算
    $orderPrices = ProjectSupplier::where('project_detail_id', $projectDetail->id)
      ->sum('order_price');

    $quotedPrice = 0;
    $total = 0;

    if ($projectDetail->confirmedQuotation->exists) $quotedPrice = $projectDetail->confirmedQuotation->quoted_price;
    else if (isset($projectDetail->budget)) $quotedPrice = $projectDetail->budget;

    $pvTotal = $acTotal = $evTotal = 0;
    if (isset($pvData['total'])) $pvTotal = $pvData['total'][count($pvData['total'])-1];
    if (isset($acData['total'])) $acTotal = $acData['total'][count($acData['total'])-1];
    if (isset($evData['total'])) $evTotal = $evData['total'][count($evData['total'])-1];

    $total = max([$pvTotal, $acTotal, $evTotal]);

    $max = $total > $quotedPrice ? $total : $quotedPrice;
    $max = $max != 0 ? round($max * 1.1, -strlen($max)+2) : 100000;

    $quotedPrices = array_fill(0, count($pvData['total']), $quotedPrice);
    $remainingBudget = array_fill(0, count($pvData['total']), $quotedPrice-$orderPrices);

    $data = ['labels' => $labels, 'quotedPrices' => $quotedPrices, 'remainingBudget' => $remainingBudget, 'pv' => $pvData, 'ev' => $evData, 'ac' => $acData, 'max' => $max, 'today' => $todayIndex, 'finished' => $finished];

    return $data;
  }

  private function getHolidays($year) {
    if (isset($this->holidaysDataset[$year])) {
      return $this->holidaysDataset[$year];
    } else {
      $holidays = Yasumi::create('Japan', $year, 'ja_JP');
      $this->holidaysDataset[$year] = $holidays;
      return $holidays;
    }
  }

  private function getNumberOfWorkingDay($startDate, $endDate) {

    // 開始日と終了日から開始年と終了年を取得
    $startYear = $startDate->year;
    $endYear = $endDate->year;

    // 終了日補正
    $endDate = $endDate->addDay();

    // 土日を除く平日を取得
    $days = $startDate->diffInWeekDays($endDate);

    // 開始日と終了日の年跨ぎを考慮して、年別の日付情報に変換
    $daysByYear = [];
    for($i=$startYear; $i<=$endYear; $i++) {
      $temp = [];
      // 開始年なら開始日から、開始年以外なら1/1から
      $temp['firstDate'] = $i==$startYear ? $startDate : Carbon::createFromDate($i, 1, 1);
      // 終了年なら終了日まで、終了年以外なら12/31(補正後翌年1/1)まで
      $temp['lastDate'] = $i==$endYear ? $endDate : Carbon::createFromDate($i+1, 1, 1);
      $daysByYear[$i] = $temp;
    }

    $numberOfHoliday = 0;
    // 年別日付情報を年ごとに繰返す
    foreach($daysByYear as $year => $array) {
      // その年の祝日情報取得
      $holidays = $this->getHolidays($year);
      // 該当期間の祝日情報を取得
      $holidaysInBetweenDays = $holidays->between(
          \DateTime::createFromFormat('m/d/Y', $array['firstDate']->format('m/d/Y')),
          \DateTime::createFromFormat('m/d/Y', $array['lastDate']->format('m/d/Y'))
      );

      foreach ($holidaysInBetweenDays as $holiday) {
        // 祝日と土日の重複チェック
        if ((new Carbon($holiday))->isWeekend() === false) {
            $numberOfHoliday++;
        }
      }

      // 祝日マスタの祝日数取得
      $numberOfHoliday += $this->getNumbersOfHolidays($array['firstDate'], $array['lastDate']);
    }

    // さらに祝日の数を引いた平日の日数を取得
    $numberOfDay = $days - $numberOfHoliday;

    return $numberOfDay;
  }

  private function isHoliday($date) {
    $exists = Holiday::whereDate('date', $date)
      ->where('is_weekday', true)
      ->exists();

    return $exists;
  }

  private function getNumbersOfHolidays($startDate, $endDate) {
    $numbersOfHolidays = Holiday::whereDate('date', '>=', $startDate)
      ->whereDate('date', '<=', $endDate)
      ->where('is_weekday', true)
      ->count();

    return $numbersOfHolidays;
  }

}

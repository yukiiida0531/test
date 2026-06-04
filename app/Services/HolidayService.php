<?php

namespace App\Services;

use Carbon\Carbon;
use Yasumi\Yasumi;
use App\Holiday;

class HolidayService
{
  public function existsYear($year) {
    $exists = Holiday::where('year', $year)
      ->exists();
    return $exists;
  }

  public function getYears() {
    $years = Holiday::groupBy('year')
      ->orderBy('year', 'desc')
      ->get(['year']);
    return $years;
  }

  public function getHolidays($year) {
    $holidays = Holiday::where('year', $year)
      ->orderBy('date', 'asc')
      ->get();
    return $holidays;
  }

  public function addHolidays($data) {
    $year = $data['year'];
    $holidayDataList = $this->convertToHolidayData($data, $year);
    $this->storeHolidays($year, $holidayDataList);
  }

  public function updateHolidays($year, $data) {
    $holidayDataList = $this->convertToHolidayData($data, $year);
    Holiday::where('year', $year)->delete();
    $this->storeHolidays($year, $holidayDataList);
  }

  private function convertToHolidayData($data, $year) {
    $holidays = Yasumi::create('Japan', $year, 'ja_JP');

    $datasets = [];
    for($i=0; $i<count($data['month']); $i++) {
      $date = Carbon::createFromDate($year, $data['month'][$i], $data['day'][$i]);
      $dataset = [];
      $dataset['date'] = $date;
      $dataset['note'] = $data['note'][$i];
      $dataset['is_weekday'] = $date->isWeekDay() && !$holidays->isHoliday($date);
      $datasets[] = $dataset;
    }
    return $datasets;
  }

  private function storeHolidays($year, $dataList) {
    $holidays = [];
    foreach($dataList as $data) {
      $holiday = new Holiday;
      $holiday->year = $year;
      $holiday = $this->storeHoliday($holiday, $data);
      $holidays[] = $holiday;
    }
    return $holidays;
  }

  private function storeHoliday(Holiday $holiday, $data) {
    $holiday->date = $data['date'];
    $holiday->note = $data['note'];
    $holiday->is_weekday = $data['is_weekday'];
    $holiday->save();
    return $holiday;
  }
}

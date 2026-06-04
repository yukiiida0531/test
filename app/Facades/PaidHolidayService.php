<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class PaidHolidayService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'PaidHolidayService';
    }
}

<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class HolidayService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'HolidayService';
    }
}

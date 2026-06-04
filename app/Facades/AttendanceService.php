<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class AttendanceService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'AttendanceService';
    }
}

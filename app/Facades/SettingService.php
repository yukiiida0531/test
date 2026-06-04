<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class SettingService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'SettingService';
    }
}

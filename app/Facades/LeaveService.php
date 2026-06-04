<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class LeaveService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'LeaveService';
    }
}

<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class WebRequestService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'WebRequestService';
    }
}

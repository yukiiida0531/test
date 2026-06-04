<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class AggregateService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'AggregateService';
    }
}

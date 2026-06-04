<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class EvmService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'EvmService';
    }
}

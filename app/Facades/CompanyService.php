<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class CompanyService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'CompanyService';
    }
}

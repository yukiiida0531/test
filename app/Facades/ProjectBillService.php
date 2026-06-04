<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class ProjectBillService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'ProjectBillService';
    }
}

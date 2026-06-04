<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class ProjectQuotationService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'ProjectQuotationService';
    }
}

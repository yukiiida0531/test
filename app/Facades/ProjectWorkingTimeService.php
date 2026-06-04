<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class ProjectWorkingTimeService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'ProjectWorkingTimeService';
    }
}

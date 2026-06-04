<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class ProjectTaskService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'ProjectTaskService';
    }
}

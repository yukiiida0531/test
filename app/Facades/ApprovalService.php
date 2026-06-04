<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class ApprovalService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'ApprovalService';
    }
}

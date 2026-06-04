<?php
namespace App\Facades;
use Illuminate\Support\Facades\Facade;
class SegmentService extends Facade
{
    protected static function getFacadeAccessor() {
        return 'SegmentService';
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlowCategory extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'flow_categories';
    
    public function flowRoutes() {
        return $this->hasMany('App\FlowRoute');
    }

}

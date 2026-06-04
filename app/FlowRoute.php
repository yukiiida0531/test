<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FlowRoute extends Model
{
    use SoftDeletes;

    // テーブル名
    protected $table = 'flow_routes';
    
    public function flowCategory() {
        return $this->belongsTo('App\FlowCategory')->withTrashed()->withDefault();
    }
}

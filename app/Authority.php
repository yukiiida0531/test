<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Authority extends Model
{
    // リレーション

    /**
     * 権限に関連する社員レコードを取得
     */
    public function users()
    {
        return $this->hasMany('App\User');
    }
}

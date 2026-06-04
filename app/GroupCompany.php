<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GroupCompany extends Model
{
    // テーブル名
    protected $table = 'group_companies';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $appends = ['full_name'];

    // 独自定義プロパティ
    public function getFullNameAttribute()
    {
        return '株式会社 '.$this->name;
    }
    /**
     * グループ会社に関連する社員レコードを取得
     */
    public function users()
    {
        return $this->hasMany('App\User');
    }

    public function projects()
    {
      return $this->hasMany('App\Project');
    }

    public function cardWebRequest()
    {
      return $this->hasMany('App\CardWebreq');
    }
}

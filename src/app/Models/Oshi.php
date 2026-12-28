<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oshi extends Model
{
    protected $fillable = ['name'];

    public function user()
    {
        return $this->belongsTo(User::class);   // 推しは1人のユーザーのもの
    }

    public function events()
    {
        return $this->hasMany(Event::class);   // 推しはイベントをたくさん持つ
    }
}

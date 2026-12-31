<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['oshi_id', 'title', 'starts_at', 'location', 'description', 'image_path', 'comment'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',     // 画面で日時の形を変えられるようにする
            'is_attended' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);   // イベントは1人のユーザーのもの
    }

    public function oshi()
    {
        return $this->belongsTo(Oshi::class);   // イベントは1人の推しのもの
    }
}

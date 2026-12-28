<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');    // 退会したら一緒に消す
            $table->foreignId('oshi_id')->constrained()->onDelete('restrict');   // イベントが残る推しは消せない
            $table->string('title', 100);                    // イベント名
            $table->dateTime('starts_at');                   // 開催日時
            $table->string('location', 100)->nullable();     // 場所
            $table->text('description')->nullable();         // 詳細
            $table->text('comment')->nullable();             // 感想（参加後に書き足す）
            $table->string('image_path')->nullable();        // 写真の保存場所
            $table->boolean('is_attended')->default(false);  // false: 参加予定、true: 参加済み
            $table->timestamps();

            $table->index(['user_id', 'starts_at']);         // 自分のイベントを日時順に並べるため
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

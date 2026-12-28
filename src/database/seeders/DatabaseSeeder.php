<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'テストユーザー',
            'email' => 'seed@example.com',
        ]);

        $oshi = $user->oshis()->create(['name' => '推しA']);

        // 終わったイベントを5件（1日前〜5日前）
        foreach (range(1, 5) as $i) {
            $user->events()->create([
                'oshi_id' => $oshi->id,
                'title' => "終わったイベント{$i}",
                'starts_at' => now()->subDays($i),
            ]);
        }

        // これからの予定を20件（1日後〜20日後）
        // 上の形をまねして書く。subDays の反対は addDays
        foreach (range(1, 20) as $i) {
            $user->events()->create([
                'oshi_id' => $oshi->id,
                'title' => "これからイベント{$i}",
                'starts_at' => now()->addDays($i),
            ]);
        }
    }
}

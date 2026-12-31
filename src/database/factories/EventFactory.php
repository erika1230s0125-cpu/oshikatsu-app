<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Oshi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            // イベントと同じ人の推しを作る
            'oshi_id' => fn (array $attributes) => Oshi::factory()->create(['user_id' => $attributes['user_id']])->id,
            'title' => 'ライブ',
            'starts_at' => now()->addWeek(),
        ];
    }
}

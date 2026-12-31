<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Oshi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OshiTest extends TestCase
{
    use RefreshDatabase;   // テストごとにDBを空にする

    public function test_推しを登録できる(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/oshis', ['name' => '推しB']);

        $response->assertRedirect('/oshis');
        $this->assertDatabaseHas('oshis', ['user_id' => $user->id, 'name' => '推しB']);
    }

    public function test_名前が空だと登録できない(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/oshis', ['name' => '']);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('oshis', 0);   // 1件も登録されていない
    }

    public function test_推しを編集できる(): void
    {
        $oshi = Oshi::factory()->create();

        $response = $this->actingAs($oshi->user)->put("/oshis/{$oshi->id}", ['name' => '新しい名前']);

        $response->assertRedirect('/oshis');
        $this->assertDatabaseHas('oshis', ['id' => $oshi->id, 'name' => '新しい名前']);
    }

    public function test_イベントのない推しは削除できる(): void
    {
        $oshi = Oshi::factory()->create();

        $response = $this->actingAs($oshi->user)->delete("/oshis/{$oshi->id}");

        $response->assertRedirect('/oshis');
        $this->assertDatabaseMissing('oshis', ['id' => $oshi->id]);
    }

    public function test_イベントが残っている推しは削除できない(): void
    {
        $event = Event::factory()->create();

        $response = $this->actingAs($event->user)->delete("/oshis/{$event->oshi_id}");

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('oshis', ['id' => $event->oshi_id]);
    }

    public function test_他人の推しは編集も削除もできない(): void
    {
        $oshi = Oshi::factory()->create();       // 持ち主の推し
        $otherUser = User::factory()->create();  // 別のユーザー

        $this->actingAs($otherUser)->put("/oshis/{$oshi->id}", ['name' => '書きかえ'])->assertForbidden();
        $this->actingAs($otherUser)->delete("/oshis/{$oshi->id}")->assertForbidden();

        // 名前が変わらず、残っている
        $this->assertDatabaseHas('oshis', ['id' => $oshi->id, 'name' => $oshi->name]);
    }
}

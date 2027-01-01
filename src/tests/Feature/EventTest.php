<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Oshi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    // フォームに入力する内容。$override で一部だけ変えられる
    private function eventData(Oshi $oshi, array $override = []): array
    {
        return array_merge([
            'oshi_id' => $oshi->id,
            'title' => '夏ライブ',
            'starts_at' => '2027-08-01 18:00',
        ], $override);
    }

    public function test_予定を登録できる(): void
    {
        $oshi = Oshi::factory()->create();

        $response = $this->actingAs($oshi->user)->post('/events', $this->eventData($oshi));

        $response->assertRedirect('/events');
        $this->assertDatabaseHas('events', ['user_id' => $oshi->user_id, 'title' => '夏ライブ']);
    }

    public function test_写真つきで登録できる(): void
    {
        Storage::fake('public');   // 本物のフォルダを使わない
        $oshi = Oshi::factory()->create();
        $photo = UploadedFile::fake()->create('photo.jpg', 100);   // 100KBのにせの写真

        $this->actingAs($oshi->user)->post('/events', $this->eventData($oshi, ['image' => $photo]));

        Storage::disk('public')->assertExists(Event::first()->image_path);
    }

    public function test_これからの予定が近い順で上に並ぶ(): void
    {
        $user = User::factory()->create();
        Event::factory()->for($user)->create(['title' => '先月のライブ', 'starts_at' => now()->subMonth()]);
        Event::factory()->for($user)->create(['title' => '来月のライブ', 'starts_at' => now()->addMonth()]);
        Event::factory()->for($user)->create(['title' => '昨日のライブ', 'starts_at' => now()->subDay()]);
        Event::factory()->for($user)->create(['title' => '明日のライブ', 'starts_at' => now()->addDay()]);

        $response = $this->actingAs($user)->get('/events');

        // 画面に出てくる順番を確かめる
        $response->assertSeeInOrder(['明日のライブ', '来月のライブ', '昨日のライブ', '先月のライブ']);
    }

    public function test_他人の推しでは登録できない(): void
    {
        $oshi = Oshi::factory()->create();       // 持ち主の推し
        $otherUser = User::factory()->create();  // 別のユーザー

        $response = $this->actingAs($otherUser)->post('/events', $this->eventData($oshi));

        $response->assertSessionHasErrors('oshi_id');
        $this->assertDatabaseCount('events', 0);   // 1件も登録されていない
    }

    public function test_写真以外のファイルは登録できない(): void
    {
        Storage::fake('public');
        $oshi = Oshi::factory()->create();
        $file = UploadedFile::fake()->create('memo.pdf', 100);

        $response = $this->actingAs($oshi->user)->post('/events', $this->eventData($oshi, ['image' => $file]));

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_推しで絞り込める(): void
    {
        $user = User::factory()->create();
        // Factoryがイベントごとに別の推しを作る
        $event = Event::factory()->for($user)->create(['title' => 'Aのライブ']);
        Event::factory()->for($user)->create(['title' => 'Bのライブ']);

        $response = $this->actingAs($user)->get('/events?oshi_id='.$event->oshi_id);

        $response->assertSee('Aのライブ');
        $response->assertDontSee('Bのライブ');
    }

    public function test_予定を編集できる(): void
    {
        $event = Event::factory()->create();   // タイトルは「ライブ」

        $response = $this->actingAs($event->user)->put("/events/{$event->id}", $this->eventData($event->oshi));

        $response->assertRedirect("/events/{$event->id}");
        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => '夏ライブ']);
    }

    public function test_予定を削除できる(): void
    {
        $event = Event::factory()->create();

        $response = $this->actingAs($event->user)->delete("/events/{$event->id}");

        $response->assertRedirect('/events');
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_参加済みに切り替えられる(): void
    {
        $event = Event::factory()->create();   // 最初は「参加予定」

        $response = $this->actingAs($event->user)->patchJson("/events/{$event->id}/toggle");

        $response->assertOk();
        $response->assertJson(['is_attended' => true]);
        $this->assertTrue($event->fresh()->is_attended);   // DBから読み直して確かめる
    }

    public function test_他人の予定は見られず変更もできない(): void
    {
        $event = Event::factory()->create();
        $otherUser = User::factory()->create();
        $otherOshi = Oshi::factory()->for($otherUser)->create();   // 入力チェックを通すため

        $this->actingAs($otherUser)->get("/events/{$event->id}")->assertForbidden();
        $this->actingAs($otherUser)->get("/events/{$event->id}/edit")->assertForbidden();
        $this->actingAs($otherUser)->put("/events/{$event->id}", $this->eventData($otherOshi))->assertForbidden();
        $this->actingAs($otherUser)->patchJson("/events/{$event->id}/toggle")->assertForbidden();
        $this->actingAs($otherUser)->delete("/events/{$event->id}")->assertForbidden();

        // タイトルが変わらず、残っている
        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => $event->title]);
    }
}

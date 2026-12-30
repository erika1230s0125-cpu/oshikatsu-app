<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $now = now();

        $oshis = auth()->user()->oshis;   // プルダウン用

        $query = auth()->user()->events()->with('oshi');

        if ($request->filled('oshi_id')) {   // 推しが選ばれているときだけ
            $query->where('oshi_id', $request->integer('oshi_id'));
        }

        $events = $query
            ->orderByRaw('starts_at < ?', [$now])                                    // これからの予定を上に
            ->orderByRaw('CASE WHEN starts_at >= ? THEN starts_at END ASC', [$now])  // その中は近い順
            ->orderByDesc('starts_at')                                               // 終わったものは新しい順
            ->paginate(20)
            ->withQueryString();   // 2ページ目でも絞り込みを残す

        return view('events.index', compact('events', 'oshis'));
    }

    public function create()
    {
        $oshis = auth()->user()->oshis;   // 自分の推しを全部取得する

        return view('events.create', compact('oshis'));
    }

    public function store(StoreEventRequest $request)
    {
        $data = $request->safe()->except('image');   // image という列はないので外す

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('events', 'public');
        }

        auth()->user()->events()->create($data);

        return redirect()->route('events.index')->with('success', '予定を登録しました。');
    }

    public function show(Event $event)
    {
        $this->authorize('view', $event);

        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        $oshis = auth()->user()->oshis;   // プルダウン用

        return view('events.edit', compact('event', 'oshis'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);   // 古い写真を消す
            }
            $data['image_path'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('events.show', $event)->with('success', '予定を更新しました。');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        if ($event->image_path) {
            Storage::disk('public')->delete($event->image_path);    // 写真のファイルを消す（update と同じ書き方）
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', '予定を削除しました。');
    }

    public function toggle(Event $event)
    {
        $this->authorize('update', $event);

        $event->is_attended = ! $event->is_attended;   // true と false を入れかえる
        $event->save();   // DBに保存する

        return response()->json(['is_attended' => $event->is_attended]);
    }
}

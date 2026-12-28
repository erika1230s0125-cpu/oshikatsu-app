<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $now = now();

        $events = auth()->user()->events()
            ->with('oshi')   // 推しも一緒に読み込む（N+1対策）
            ->orderByRaw('starts_at < ?', [$now])                                    // これからの予定を上に
            ->orderByRaw('CASE WHEN starts_at >= ? THEN starts_at END ASC', [$now])  // その中は近い順
            ->orderByDesc('starts_at')                                               // 終わったものは新しい順
            ->paginate(20);

        return view('events.index', compact('events'));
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
        abort_unless($event->user_id === auth()->id(), 403);   // 自分のイベントだけ見られる

        return view('events.show', compact('event'));
    }
}

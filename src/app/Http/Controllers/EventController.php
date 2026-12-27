<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;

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
        auth()->user()->events()->create($request->validated());   // チェック済みの値だけ使う

        return redirect()->route('events.index')->with('success', '予定を登録しました。');
    }
}

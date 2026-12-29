<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOshiRequest;
use App\Http\Requests\UpdateOshiRequest;
use App\Models\Oshi;

class OshiController extends Controller
{
    public function index()
    {
        $oshis = auth()->user()->oshis()->latest()->paginate(20);

        return view('oshis.index', compact('oshis'));
    }

    public function create()
    {
        return view('oshis.create');
    }

    public function store(StoreOshiRequest $request)
    {
        auth()->user()->oshis()->create($request->validated());   // チェック済みの値だけ使う

        return redirect()->route('oshis.index')->with('success', '推しを登録しました。');
    }

    public function edit(Oshi $oshi)
    {
        $this->authorize('update', $oshi);

        return view('oshis.edit', compact('oshi'));
    }

    public function update(UpdateOshiRequest $request, Oshi $oshi)
    {
        $this->authorize('update', $oshi);

        $oshi->update($request->validated());

        return redirect()->route('oshis.index')->with('success', '推しを更新しました。');
    }

    public function destroy(Oshi $oshi)
    {
        $this->authorize('delete', $oshi);

        if ($oshi->events()->exists()) {   // イベントが1件でも残っているか
            return redirect()->route('oshis.index')
                ->with('error', 'イベントが残っているため、この推しは削除できません。');
        }

        $oshi->delete();

        return redirect()->route('oshis.index')->with('success', '推しを削除しました。');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOshiRequest;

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
}

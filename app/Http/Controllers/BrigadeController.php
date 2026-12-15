<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBrigadeRequest;
use App\Models\Brigade;

class BrigadeController extends Controller
{
    public function index()
    {
        return Brigade::with(['users', 'constructionObjects'])->latest()->get();
    }

    public function store(StoreBrigadeRequest $request)
    {
        $brigade = Brigade::create($request->validated());

        return ['id' => $brigade->id];
    }

    public function show(Brigade $brigade)
    {
        $brigade->load(['users', 'constructionObjects']);

        return $brigade;
    }

    public function update(StoreBrigadeRequest $request, Brigade $brigade)
    {
        $brigade->update($request->validated());

        return ['id' => $brigade->id];
    }

    public function destroy(Brigade $brigade)
    {
        $brigade->delete();

        return ['message' => 'ok'];
    }
}

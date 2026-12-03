<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGenreRequest;
use App\Models\InternalGenre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GenreSettingController extends Controller
{
    public function index(): View
    {
        return view('admin.genres', [
            'genres' => InternalGenre::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreGenreRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $slug = Str::slug($validated['name']);

        InternalGenre::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $validated['name'],
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => true,
                'sort_order' => $validated['sort_order'] ?? 0,
            ]
        );

        return back()->with('success', 'Genre internal berhasil disimpan.');
    }

    public function toggle(InternalGenre $genre): RedirectResponse
    {
        $genre->update(['is_active' => ! $genre->is_active]);

        return back()->with('success', "Status genre {$genre->name} diperbarui.");
    }

    public function destroy(InternalGenre $genre): RedirectResponse
    {
        $genre->delete();

        return back()->with('success', "Genre {$genre->name} dihapus.");
    }
}

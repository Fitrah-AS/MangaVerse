<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLocalChapterRequest;
use App\Http\Requests\Admin\StoreLocalComicRequest;
use App\Models\InternalGenre;
use App\Models\LocalChapter;
use App\Models\LocalChapterPage;
use App\Models\LocalComic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LocalComicController extends Controller
{
    public function index(): View
    {
        $comics = LocalComic::query()
            ->withCount('chapters')
            ->latest()
            ->paginate(15);

        return view('admin.local-comics.index', [
            'comics' => $comics,
        ]);
    }

    public function create(): View
    {
        return view('admin.local-comics.create', [
            'genres' => InternalGenre::active()->get(),
        ]);
    }

    public function store(StoreLocalComicRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $baseSlug = Str::slug($validated['title']) ?: 'komik-lokal';
        $slug = $baseSlug;
        $counter = 1;
        while (LocalComic::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('local-comics/covers', 'public');
        }

        $comic = LocalComic::create([
            'slug' => $slug,
            'title' => $validated['title'],
            'alt_titles_json' => $this->splitCommaList($validated['alt_titles'] ?? null),
            'synopsis' => $validated['synopsis'] ?? null,
            'cover_path' => $coverPath,
            'comic_type' => $validated['comic_type'],
            'status' => $validated['status'],
            'release_year' => $validated['release_year'] ?? null,
            'rating' => $validated['rating'] ?? null,
            'genres_json' => $this->splitCommaList($validated['genres'] ?? null),
            'authors_json' => $this->splitCommaList($validated['authors'] ?? null),
            'artists_json' => $this->splitCommaList($validated['artists'] ?? null),
            'is_published' => $request->boolean('is_published', true),
            'created_by' => $request->user()?->id,
        ]);

        return redirect()
            ->route('admin.local-comics.show', $comic)
            ->with('success', 'Komik lokal berhasil dibuat! Silakan unggah chapter pertamanya di bawah.');
    }

    public function show(LocalComic $localComic): View
    {
        $chapters = $localComic->chapters()
            ->withCount('pages')
            ->get()
            ->sort(function (LocalChapter $a, LocalChapter $b) {
                $cmp = strnatcasecmp((string) $a->chapter_number, (string) $b->chapter_number);

                return $cmp === 0 ? ($b->id <=> $a->id) : -$cmp;
            })
            ->values();

        return view('admin.local-comics.show', [
            'comic' => $localComic,
            'chapters' => $chapters,
            'genres' => InternalGenre::active()->get(),
        ]);
    }

    public function update(StoreLocalComicRequest $request, LocalComic $localComic): RedirectResponse
    {
        $validated = $request->validated();
        $coverPath = $localComic->cover_path;

        if ($request->hasFile('cover')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover')->store('local-comics/covers', 'public');
        }

        $localComic->update([
            'title' => $validated['title'],
            'alt_titles_json' => $this->splitCommaList($validated['alt_titles'] ?? null),
            'synopsis' => $validated['synopsis'] ?? null,
            'cover_path' => $coverPath,
            'comic_type' => $validated['comic_type'],
            'status' => $validated['status'],
            'release_year' => $validated['release_year'] ?? null,
            'rating' => $validated['rating'] ?? null,
            'genres_json' => $this->splitCommaList($validated['genres'] ?? null),
            'authors_json' => $this->splitCommaList($validated['authors'] ?? null),
            'artists_json' => $this->splitCommaList($validated['artists'] ?? null),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Informasi komik lokal berhasil diperbarui.');
    }

    public function destroy(LocalComic $localComic): RedirectResponse
    {
        $localComic->load('chapters.pages');

        if ($localComic->cover_path) {
            Storage::disk('public')->delete($localComic->cover_path);
        }

        foreach ($localComic->chapters as $chapter) {
            foreach ($chapter->pages as $page) {
                Storage::disk('public')->delete($page->image_path);
            }
        }

        $localComic->delete();

        return redirect()
            ->route('admin.local-comics.index')
            ->with('success', 'Komik lokal beserta seluruh chapternya berhasil dihapus.');
    }

    public function storeChapter(StoreLocalChapterRequest $request, LocalComic $localComic): RedirectResponse
    {
        $validated = $request->validated();
        $uploadedFiles = $request->file('pages', []);

        usort($uploadedFiles, fn ($a, $b) => strnatcasecmp(
            $a->getClientOriginalName(),
            $b->getClientOriginalName()
        ));

        DB::transaction(function () use ($request, $localComic, $validated, $uploadedFiles) {
            $chapter = LocalChapter::create([
                'local_comic_id' => $localComic->id,
                'chapter_number' => trim((string) $validated['chapter_number']),
                'volume' => ! empty($validated['volume']) ? trim((string) $validated['volume']) : null,
                'title' => ! empty($validated['title']) ? trim((string) $validated['title']) : null,
                'language' => $validated['language'],
                'scanlation_group' => ! empty($validated['scanlation_group'])
                    ? trim((string) $validated['scanlation_group'])
                    : 'MangaVerse Studio',
                'is_published' => $request->boolean('is_published', true),
                'published_at' => now(),
            ]);

            foreach ($uploadedFiles as $index => $file) {
                $path = $file->store("local-comics/chapters/{$localComic->id}", 'public');

                LocalChapterPage::create([
                    'local_chapter_id' => $chapter->id,
                    'page_number' => $index + 1,
                    'image_path' => $path,
                ]);
            }

            $localComic->touch();
        });

        $pageCount = count($uploadedFiles);

        return back()->with('success', "Chapter {$validated['chapter_number']} ({$pageCount} halaman) berhasil diunggah!");
    }

    public function destroyChapter(LocalComic $localComic, LocalChapter $chapter): RedirectResponse
    {
        if ($chapter->local_comic_id !== $localComic->id) {
            abort(403, 'Chapter tidak termasuk dalam komik ini.');
        }

        $chapter->load('pages');
        foreach ($chapter->pages as $page) {
            Storage::disk('public')->delete($page->image_path);
        }

        $chapter->delete();

        return back()->with('success', "Chapter {$chapter->chapter_number} berhasil dihapus.");
    }

    private function splitCommaList(?string $raw): array
    {
        if (! $raw) {
            return [];
        }

        return array_values(array_filter(array_unique(array_map('trim', explode(',', $raw)))));
    }
}

<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\AddReadingListItemRequest;
use App\Http\Requests\Member\StoreReadingListRequest;
use App\Models\ReadingList;
use App\Models\ReadingListItem;
use App\Services\ComicApi\ComicNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReadingListController extends Controller
{
    public function __construct(
        private readonly ComicNormalizer $normalizer
    ) {}

    public function index(Request $request): View
    {
        $lists = $request->user()
            ->readingLists()
            ->withCount('items')
            ->get();

        return view('member.lists', [
            'lists' => $lists,
        ]);
    }

    public function store(StoreReadingListRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $baseSlug = Str::slug($validated['name']) ?: 'list';
        $slug = $baseSlug;
        $counter = 1;

        while (ReadingList::query()->where('user_id', $user->id)->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        ReadingList::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_public' => $request->boolean('is_public'),
        ]);

        return back()->with('success', 'Reading List baru berhasil dibuat.');
    }

    public function show(Request $request, ReadingList $readingList): View
    {
        if ($readingList->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke Reading List ini.');
        }

        $readingList->load('items');

        return view('member.list-detail', [
            'list' => $readingList,
        ]);
    }

    public function update(StoreReadingListRequest $request, ReadingList $readingList): RedirectResponse
    {
        if ($readingList->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengubah Reading List ini.');
        }

        $validated = $request->validated();

        $readingList->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_public' => $request->boolean('is_public'),
        ]);

        return back()->with('success', 'Reading List berhasil diperbarui.');
    }

    public function destroy(Request $request, ReadingList $readingList): RedirectResponse
    {
        if ($readingList->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak menghapus Reading List ini.');
        }

        $readingList->delete();

        return redirect()
            ->route('member.lists.index')
            ->with('success', 'Reading List berhasil dihapus.');
    }

    public function addItem(AddReadingListItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $list = ReadingList::query()->findOrFail($validated['reading_list_id']);
        if ($list->user_id !== $request->user()->id) {
            abort(403, 'Reading List tujuan bukan milik Anda.');
        }

        $alreadyExists = ReadingListItem::query()
            ->where('reading_list_id', $list->id)
            ->where('provider', $validated['provider'])
            ->where('external_id', $validated['external_id'])
            ->exists();

        if ($alreadyExists) {
            return back()->with('error', 'Komik tersebut sudah ada di dalam Reading List "' . $list->name . '".');
        }

        ReadingListItem::create([
            'reading_list_id' => $list->id,
            'provider' => $validated['provider'],
            'external_id' => $validated['external_id'],
            'comic_title' => $validated['comic_title'],
            'cover_url' => $this->normalizer->sanitizeImageUrl($validated['cover_url'] ?? null),
            'comic_type' => $validated['comic_type'] ?? 'manga',
            'sort_order' => $list->items()->count() + 1,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Komik ditambahkan ke Reading List "' . $list->name . '".');
    }

    public function removeItem(Request $request, ReadingList $readingList, ReadingListItem $item): RedirectResponse
    {
        if ($readingList->user_id !== $request->user()->id || $item->reading_list_id !== $readingList->id) {
            abort(403, 'Anda tidak berhak menghapus item ini.');
        }

        $item->delete();

        return back()->with('success', 'Komik dihapus dari Reading List.');
    }
}

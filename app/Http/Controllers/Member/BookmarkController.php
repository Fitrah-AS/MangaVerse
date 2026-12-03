<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\StoreBookmarkRequest;
use App\Models\Bookmark;
use App\Services\ComicApi\ComicNormalizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function __construct(
        private readonly ComicNormalizer $normalizer
    ) {}

    public function index(Request $request): View
    {
        $type = $request->query('type');

        $query = $request->user()->bookmarks();
        if (in_array($type, ['manga', 'manhwa', 'manhua'], true)) {
            $query->where('comic_type', $type);
        }

        return view('member.bookmarks', [
            'bookmarks' => $query->paginate(18)->withQueryString(),
            'activeType' => $type,
        ]);
    }

    public function toggle(StoreBookmarkRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $existing = Bookmark::query()
            ->where('user_id', $user->id)
            ->where('provider', $validated['provider'])
            ->where('external_id', $validated['external_id'])
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Komik dihapus dari Bookmark.');
        }

        Bookmark::create([
            'user_id' => $user->id,
            'provider' => $validated['provider'],
            'external_id' => $validated['external_id'],
            'comic_title' => $validated['comic_title'],
            'cover_url' => $this->normalizer->sanitizeImageUrl($validated['cover_url'] ?? null),
            'comic_type' => $validated['comic_type'] ?? 'manga',
            'comic_status' => $validated['comic_status'] ?? null,
        ]);

        return back()->with('success', 'Komik ditambahkan ke Bookmark!');
    }

    public function destroy(Request $request, Bookmark $bookmark): RedirectResponse
    {
        if ($bookmark->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak menghapus bookmark ini.');
        }

        $bookmark->delete();

        return back()->with('success', 'Bookmark berhasil dihapus.');
    }
}

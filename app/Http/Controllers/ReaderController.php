<?php

namespace App\Http\Controllers;

use App\Models\ReadingHistory;
use App\Models\SiteSetting;
use App\Services\ComicApi\ComicApiManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReaderController extends Controller
{
    public function __construct(
        private readonly ComicApiManager $comicApi
    ) {}

    public function show(Request $request, string $provider, string $externalId, string $chapterId): View|RedirectResponse
    {
        $allowGuestReading = (bool) SiteSetting::getValue('allow_guest_reading', true);
        if (! $allowGuestReading && ! $request->user()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk membaca chapter.');
        }

        $preference = $request->user()?->preference;
        $quality = in_array($request->query('quality'), ['data', 'data-saver'], true)
            ? (string) $request->query('quality')
            : ($preference?->image_quality ?? 'data');

        $readingMode = $preference?->reading_mode ?? 'vertical';

        $detailResult = $this->comicApi->getComicDetail($provider, $externalId);
        $comic = $detailResult['comic'];

        $pagesResult = $this->comicApi->getChapterPages($provider, $chapterId, $quality);
        $chapter = $pagesResult['chapter'];

        $comicMatches = empty($pagesResult['comic_id']) || $pagesResult['comic_id'] === $externalId;
        $allowed = (bool) ($pagesResult['allowed'] ?? false) && $comicMatches;
        $blockReason = ! $comicMatches
            ? 'Chapter tidak sesuai dengan judul komik yang dipilih.'
            : ($pagesResult['reason'] ?? null);

        $pages = $allowed ? ($pagesResult['pages'] ?? []) : [];

        $chapterList = [];
        $prevChapterUrl = null;
        $nextChapterUrl = null;

        if ($comic && ! empty($comic['supports_in_app_reader'])) {
            $chaptersResult = $this->comicApi->getComicChapters($provider, $externalId, [
                'language' => $chapter['language'] ?? ($preference?->preferred_language ?? 'en'),
                'order' => 'asc',
                'limit' => 100,
                'page' => 1,
            ]);

            $readableChapters = array_values(array_filter(
                $chaptersResult['chapters'] ?? [],
                fn (array $ch) => ! empty($ch['is_readable'])
            ));

            $chapterList = $readableChapters;

            foreach ($readableChapters as $idx => $item) {
                if (($item['chapter_id'] ?? '') === $chapterId) {
                    if ($idx > 0) {
                        $prev = $readableChapters[$idx - 1];
                        $prevChapterUrl = route('reader.show', [
                            'provider' => $provider,
                            'externalId' => $externalId,
                            'chapterId' => $prev['chapter_id'],
                        ]);
                    }
                    if ($idx < count($readableChapters) - 1) {
                        $next = $readableChapters[$idx + 1];
                        $nextChapterUrl = route('reader.show', [
                            'provider' => $provider,
                            'externalId' => $externalId,
                            'chapterId' => $next['chapter_id'],
                        ]);
                    }
                    break;
                }
            }
        }

        $initialPage = 1;
        if ($request->user() && $allowed && $comic && $chapter) {
            $existing = ReadingHistory::query()
                ->where('user_id', $request->user()->id)
                ->where('provider', $provider)
                ->where('external_id', $externalId)
                ->first();

            if ($existing && $existing->chapter_id === $chapterId) {
                $initialPage = max(1, min($existing->last_page, max(count($pages), 1)));
            }

            ReadingHistory::updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'provider' => $provider,
                    'external_id' => $externalId,
                ],
                [
                    'comic_title' => $comic['title'],
                    'cover_url' => $comic['cover_url'],
                    'comic_type' => $comic['comic_type'] ?? 'manga',
                    'chapter_id' => $chapterId,
                    'chapter_number' => $chapter['chapter_number'] ?? null,
                    'chapter_title' => $chapter['title'] ?? null,
                    'last_page' => $initialPage,
                    'total_pages' => count($pages),
                    'last_read_at' => now(),
                ]
            );
        }

        return view('pages.reader', [
            'provider' => $provider,
            'externalId' => $externalId,
            'chapterId' => $chapterId,
            'comic' => $comic,
            'chapter' => $chapter,
            'allowed' => $allowed,
            'blockReason' => $blockReason,
            'apiError' => $pagesResult['error'] ?? $detailResult['error'] ?? null,
            'pages' => $pages,
            'quality' => $quality,
            'readingMode' => $readingMode,
            'initialPage' => $initialPage,
            'chapterList' => $chapterList,
            'prevChapterUrl' => $prevChapterUrl,
            'nextChapterUrl' => $nextChapterUrl,
        ]);
    }

    public function updateProgress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'provider' => ['required', 'string', 'max:32'],
            'external_id' => ['required', 'string', 'max:128'],
            'chapter_id' => ['required', 'string', 'max:128'],
            'last_page' => ['required', 'integer', 'min:1', 'max:1000'],
            'total_pages' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        ReadingHistory::query()
            ->where('user_id', $request->user()->id)
            ->where('provider', $validated['provider'])
            ->where('external_id', $validated['external_id'])
            ->where('chapter_id', $validated['chapter_id'])
            ->update([
                'last_page' => $validated['last_page'],
                'total_pages' => $validated['total_pages'] ?? null,
                'last_read_at' => now(),
            ]);

        return response()->json(['status' => 'ok']);
    }
}

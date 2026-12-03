<?php

namespace App\Http\Controllers;

use App\Models\ComicComment;
use App\Services\ComicApi\ComicApiManager;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComicDetailController extends Controller
{
    public function __construct(
        private readonly ComicApiManager $comicApi
    ) {}

    public function show(Request $request, string $provider, string $externalId): View
    {
        $detailResult = $this->comicApi->getComicDetail($provider, $externalId);
        $comic = $detailResult['comic'];
        $apiError = $detailResult['error'];

        $chapters = [];
        $chaptersError = null;
        $firstReadableChapter = null;

        $defaultLang = $provider === 'local'
            ? 'all'
            : ($request->user()?->preference?->preferred_language ?? 'en');
        $chapterLang = in_array($request->query('lang'), ['en', 'id', 'all'], true)
            ? (string) $request->query('lang')
            : $defaultLang;
        $chapterOrder = $request->query('order') === 'asc' ? 'asc' : 'desc';

        if ($comic && ! empty($comic['supports_in_app_reader'])) {
            $chaptersResult = $this->comicApi->getComicChapters($provider, $externalId, [
                'language' => $chapterLang,
                'order' => $chapterOrder,
                'limit' => 100,
                'page' => 1,
            ]);

            $chapters = $chaptersResult['chapters'];
            $chaptersError = $chaptersResult['error'];

            $readableChapters = array_values(array_filter(
                $chapters,
                fn (array $ch) => ! empty($ch['is_readable'])
            ));

            if (count($readableChapters) > 0) {
                $firstReadableChapter = $chapterOrder === 'asc'
                    ? $readableChapters[0]
                    : end($readableChapters);
            }
        }

        $isBookmarked = false;
        $lastHistory = null;
        $userReadingLists = collect();

        if ($request->user()) {
            $isBookmarked = $request->user()->bookmarks()
                ->where('provider', $provider)
                ->where('external_id', $externalId)
                ->exists();

            $lastHistory = $request->user()->readingHistories()
                ->where('provider', $provider)
                ->where('external_id', $externalId)
                ->first();

            $userReadingLists = $request->user()->readingLists()->orderBy('name')->get();
        }

        $commentsQuery = ComicComment::query()->forComic($provider, $externalId);
        $commentsCount = (clone $commentsQuery)->count();
        $ratingCount = (clone $commentsQuery)->whereNotNull('rating')->count();
        $avgRating = $ratingCount > 0
            ? round((float) (clone $commentsQuery)->whereNotNull('rating')->avg('rating'), 1)
            : null;

        $comments = $commentsQuery
            ->with('user:id,name,role')
            ->latest()
            ->paginate(10, ['*'], 'comments_page')
            ->withQueryString();

        return view('pages.detail', [
            'provider' => $provider,
            'externalId' => $externalId,
            'comic' => $comic,
            'apiError' => $apiError,
            'chapters' => $chapters,
            'chaptersError' => $chaptersError,
            'chapterLang' => $chapterLang,
            'chapterOrder' => $chapterOrder,
            'firstReadableChapter' => $firstReadableChapter,
            'isBookmarked' => $isBookmarked,
            'lastHistory' => $lastHistory,
            'userReadingLists' => $userReadingLists,
            'comments' => $comments,
            'commentStats' => [
                'total' => $commentsCount,
                'rating_count' => $ratingCount,
                'avg_rating' => $avgRating,
            ],
        ]);
    }
}

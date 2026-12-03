<?php

namespace App\Services\ComicApi;

use App\Models\LocalChapter;
use App\Models\LocalComic;
use Illuminate\Support\Facades\Storage;

class LocalComicProvider implements ComicProviderInterface
{
    public function __construct(
        private readonly ComicNormalizer $normalizer
    ) {}

    public function getCode(): string
    {
        return 'local';
    }

    public function getName(): string
    {
        return 'Komik Lokal';
    }

    public function supportsReading(): bool
    {
        return true;
    }

    public function search(array $filters = [], int $page = 1, int $perPage = 24): array
    {
        $limit = min(max($perPage, 1), 40);
        $currentPage = max($page, 1);

        $query = LocalComic::published()->withCount([
            'chapters' => fn ($q) => $q->where('is_published', true),
        ]);

        if (! empty($filters['q'])) {
            $keyword = '%' . trim((string) $filters['q']) . '%';
            $query->where(function ($sub) use ($keyword) {
                $sub->where('title', 'like', $keyword)
                    ->orWhere('synopsis', 'like', $keyword);
            });
        }

        if (! empty($filters['type'])) {
            $type = strtolower((string) $filters['type']);
            if (in_array($type, ['manga', 'manhwa', 'manhua'], true)) {
                $query->where('comic_type', $type);
            }
        }

        if (! empty($filters['status'])) {
            $status = strtolower((string) $filters['status']);
            if (in_array($status, ['ongoing', 'completed', 'hiatus', 'cancelled'], true)) {
                $query->where('status', $status);
            }
        }

        if (! empty($filters['year']) && is_numeric($filters['year'])) {
            $query->where('release_year', (int) $filters['year']);
        }

        $sort = $filters['sort'] ?? 'popular';
        if ($sort === 'latest') {
            $query->orderByDesc('updated_at')->orderByDesc('id');
        } elseif ($sort === 'rating') {
            $query->orderByDesc('rating')->orderByDesc('id');
        } else {
            $query->orderByDesc('chapters_count')->orderByDesc('id');
        }

        $all = $query->get();

        if (! empty($filters['genre'])) {
            $needle = strtolower(trim((string) $filters['genre']));
            $all = $all->filter(function (LocalComic $comic) use ($needle) {
                $genres = array_map(fn ($g) => strtolower(trim((string) $g)), $comic->genres_json ?? []);

                return in_array($needle, $genres, true);
            })->values();
        }

        $total = $all->count();
        $sliced = $all->slice(($currentPage - 1) * $limit, $limit)->values();

        $items = $sliced->map(fn (LocalComic $comic) => $this->mapComicToNormalized($comic))->all();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $currentPage,
            'per_page' => $limit,
            'error' => null,
        ];
    }

    public function getCuratedList(string $category = 'popular', int $limit = 12): array
    {
        $sort = match ($category) {
            'latest' => 'latest',
            'rating', 'recommended' => 'rating',
            default => 'popular',
        };

        $response = $this->search(['sort' => $sort], 1, $limit);

        return [
            'items' => $response['items'],
            'error' => $response['error'],
        ];
    }

    public function getDetail(string $externalId): array
    {
        $comic = LocalComic::published()
            ->where('slug', $externalId)
            ->first();

        if (! $comic) {
            return [
                'comic' => null,
                'error' => 'Komik lokal tidak ditemukan atau belum dipublikasikan.',
            ];
        }

        return [
            'comic' => $this->mapComicToNormalized($comic),
            'error' => null,
        ];
    }

    public function getChapters(string $externalId, array $options = []): array
    {
        $comic = LocalComic::published()
            ->where('slug', $externalId)
            ->first();

        if (! $comic) {
            return [
                'chapters' => [],
                'total' => 0,
                'error' => null,
            ];
        }

        $language = $options['language'] ?? 'all';
        $order = ($options['order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $query = $comic->chapters()
            ->where('is_published', true)
            ->withCount('pages');

        if ($language && $language !== 'all') {
            $query->where('language', $language);
        }

        $rows = $query->get()->sort(function (LocalChapter $a, LocalChapter $b) use ($order) {
            $cmp = strnatcasecmp((string) $a->chapter_number, (string) $b->chapter_number);
            if ($cmp === 0) {
                $cmp = $a->id <=> $b->id;
            }

            return $order === 'asc' ? $cmp : -$cmp;
        })->values();

        $chapters = $rows->map(fn (LocalChapter $ch) => $this->mapChapterToNormalized($ch, $comic->slug))->all();

        return [
            'chapters' => $chapters,
            'total' => count($chapters),
            'error' => null,
        ];
    }

    public function getChapterPages(string $chapterId, string $quality = 'data'): array
    {
        if (! is_numeric($chapterId)) {
            return [
                'allowed' => false,
                'reason' => 'ID chapter lokal tidak valid.',
                'pages' => [],
                'chapter' => null,
                'comic_id' => null,
                'error' => null,
            ];
        }

        $chapter = LocalChapter::query()
            ->where('id', (int) $chapterId)
            ->where('is_published', true)
            ->with(['comic', 'pages'])
            ->first();

        if (! $chapter || ! $chapter->comic || ! $chapter->comic->is_published) {
            return [
                'allowed' => false,
                'reason' => 'Chapter lokal tidak ditemukan atau belum dipublikasikan.',
                'pages' => [],
                'chapter' => null,
                'comic_id' => null,
                'error' => null,
            ];
        }

        $comicSlug = $chapter->comic->slug;
        $normalizedChapter = $this->mapChapterToNormalized($chapter, $comicSlug);

        $pages = [];
        foreach ($chapter->pages as $page) {
            $candidateUrl = $this->mediaUrl($page->image_path);
            $validated = $candidateUrl ? $this->normalizer->sanitizeReaderImageUrl($candidateUrl) : null;
            if ($validated !== null) {
                $pages[] = $validated;
            }
        }

        if (count($pages) === 0) {
            return [
                'allowed' => false,
                'reason' => 'Chapter ini belum memiliki gambar halaman.',
                'pages' => [],
                'chapter' => $normalizedChapter,
                'comic_id' => $comicSlug,
                'error' => null,
            ];
        }

        return [
            'allowed' => true,
            'reason' => null,
            'pages' => $pages,
            'chapter' => $normalizedChapter,
            'comic_id' => $comicSlug,
            'error' => null,
        ];
    }

    public function healthCheck(): array
    {
        $started = microtime(true);
        $count = LocalComic::published()->count();
        Storage::disk('public')->makeDirectory('local-comics');
        $durationMs = (int) round((microtime(true) - $started) * 1000);

        return [
            'status' => 'online',
            'http_status' => 200,
            'duration_ms' => $durationMs,
            'message' => "Penyimpanan Komik Lokal aktif ({$count} judul terpublikasi).",
        ];
    }

    private function mapComicToNormalized(LocalComic $comic): array
    {
        return $this->normalizer->normalizeComic([
            'provider' => $this->getCode(),
            'external_id' => $comic->slug,
            'title' => $comic->title,
            'alt_titles' => $comic->alt_titles_json ?? [],
            'synopsis' => $comic->synopsis,
            'cover_url' => $this->mediaUrl($comic->cover_path),
            'comic_type' => $comic->comic_type,
            'status' => $comic->status,
            'release_year' => $comic->release_year,
            'rating' => $comic->rating,
            'genres' => $comic->genres_json ?? [],
            'authors' => $comic->authors_json ?? [],
            'artists' => $comic->artists_json ?? [],
            'supports_in_app_reader' => true,
            'official_url' => null,
            'source_name' => 'Komik Lokal',
            'attribution_text' => 'Diunggah langsung oleh administrator pada server lokal MangaVerse.',
        ]);
    }

    private function mapChapterToNormalized(LocalChapter $chapter, string $comicSlug): array
    {
        $pagesCount = (int) ($chapter->pages_count ?? $chapter->pages()->count());

        return $this->normalizer->normalizeChapter([
            'provider' => $this->getCode(),
            'chapter_id' => (string) $chapter->id,
            'comic_id' => $comicSlug,
            'chapter_number' => $chapter->chapter_number,
            'volume' => $chapter->volume,
            'title' => $chapter->title ?? '',
            'language' => $chapter->language ?: 'id',
            'scanlation_group' => $chapter->scanlation_group ?: 'MangaVerse Studio',
            'pages_count' => $pagesCount,
            'published_at' => $chapter->published_at?->toIso8601String() ?? $chapter->created_at?->toIso8601String(),
            'external_url' => null,
            'is_readable' => $pagesCount > 0,
        ]);
    }

    private function mediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $clean = ltrim(str_replace('\\', '/', $path), '/');

        return route('local.media', ['path' => $clean]);
    }
}

<?php

namespace App\Services\ComicApi;

use App\Models\ApiProvider;
use App\Models\ApiSyncLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class MangaDexProvider implements ComicProviderInterface
{
    public function __construct(
        private readonly ComicNormalizer $normalizer
    ) {}

    public function getCode(): string
    {
        return 'mangadex';
    }

    public function getName(): string
    {
        return 'MangaDex';
    }

    public function supportsReading(): bool
    {
        return true;
    }

    public function search(array $filters = [], int $page = 1, int $perPage = 24): array
    {
        $limit = min(max($perPage, 1), 40);
        $offset = max(($page - 1) * $limit, 0);

        $query = [
            'limit' => $limit,
            'offset' => $offset,
            'includes' => ['cover_art', 'author', 'artist'],
            'hasAvailableChapter' => 'true',
        ];

        $contentFilter = $filters['content_filter'] ?? 'safe';
        $query['contentRating'] = $contentFilter === 'all'
            ? ['safe', 'suggestive', 'erotica']
            : ['safe', 'suggestive'];

        if (! empty($filters['q'])) {
            $query['title'] = trim((string) $filters['q']);
        }

        if (! empty($filters['type'])) {
            $langMap = [
                'manga' => ['ja'],
                'manhwa' => ['ko'],
                'manhua' => ['zh', 'zh-hk'],
            ];
            $type = strtolower((string) $filters['type']);
            if (isset($langMap[$type])) {
                $query['originalLanguage'] = $langMap[$type];
            }
        }

        if (! empty($filters['status'])) {
            $status = strtolower((string) $filters['status']);
            if (in_array($status, ['ongoing', 'completed', 'hiatus', 'cancelled'], true)) {
                $query['status'] = [$status];
            }
        }

        if (! empty($filters['year']) && is_numeric($filters['year'])) {
            $query['year'] = (int) $filters['year'];
        }

        if (! empty($filters['genre'])) {
            $tagId = $this->resolveTagId((string) $filters['genre']);
            if ($tagId) {
                $query['includedTags'] = [$tagId];
            }
        }

        $sort = $filters['sort'] ?? 'popular';
        $query['order'] = match ($sort) {
            'latest' => ['latestUploadedChapter' => 'desc'],
            'rating' => ['rating' => 'desc'],
            default => ['followedCount' => 'desc'],
        };

        $cacheKey = 'mangadex:search:' . md5(json_encode($query));
        $ttl = $this->getCacheTtl();

        return Cache::remember($cacheKey, $ttl, function () use ($query, $page, $limit) {
            $result = $this->request('get', '/manga', $query, 'search');

            if (! $result['ok']) {
                return [
                    'items' => [],
                    'total' => 0,
                    'page' => $page,
                    'per_page' => $limit,
                    'error' => $result['error'],
                ];
            }

            $payload = $result['data'];
            $items = array_map(
                fn (array $item) => $this->mapMangaToNormalized($item),
                $payload['data'] ?? []
            );

            return [
                'items' => $items,
                'total' => (int) ($payload['total'] ?? count($items)),
                'page' => $page,
                'per_page' => $limit,
                'error' => null,
            ];
        });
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
        $cacheKey = "mangadex:detail:{$externalId}";
        $ttl = $this->getCacheTtl();

        return Cache::remember($cacheKey, $ttl, function () use ($externalId) {
            $result = $this->request('get', "/manga/{$externalId}", [
                'includes' => ['cover_art', 'author', 'artist'],
            ], 'detail');

            if (! $result['ok'] || empty($result['data']['data'])) {
                return [
                    'comic' => null,
                    'error' => $result['error'] ?? 'Detail komik tidak ditemukan di MangaDex.',
                ];
            }

            return [
                'comic' => $this->mapMangaToNormalized($result['data']['data']),
                'error' => null,
            ];
        });
    }

    public function getChapters(string $externalId, array $options = []): array
    {
        $language = $options['language'] ?? 'en';
        $page = max((int) ($options['page'] ?? 1), 1);
        $limit = min(max((int) ($options['limit'] ?? 100), 1), 100);
        $offset = ($page - 1) * $limit;
        $order = ($options['order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $query = [
            'limit' => $limit,
            'offset' => $offset,
            'includes' => ['scanlation_group'],
            'order' => ['chapter' => $order, 'publishAt' => $order],
            'contentRating' => ['safe', 'suggestive', 'erotica'],
        ];

        if ($language && $language !== 'all') {
            $query['translatedLanguage'] = [$language];
        } else {
            $query['translatedLanguage'] = ['en', 'id'];
        }

        $cacheKey = "mangadex:chapters:{$externalId}:" . md5(json_encode($query));

        return Cache::remember($cacheKey, 300, function () use ($externalId, $query) {
            $result = $this->request('get', "/manga/{$externalId}/feed", $query, 'chapters');

            if (! $result['ok']) {
                return [
                    'chapters' => [],
                    'total' => 0,
                    'error' => $result['error'],
                ];
            }

            $payload = $result['data'];
            $chapters = array_map(
                fn (array $item) => $this->mapChapterToNormalized($item, $externalId),
                $payload['data'] ?? []
            );

            return [
                'chapters' => $chapters,
                'total' => (int) ($payload['total'] ?? count($chapters)),
                'error' => null,
            ];
        });
    }

    public function getChapterPages(string $chapterId, string $quality = 'data'): array
    {
        $metaCacheKey = "mangadex:chapter_meta:{$chapterId}";
        $metaResult = Cache::remember($metaCacheKey, 300, function () use ($chapterId) {
            return $this->request('get', "/chapter/{$chapterId}", [
                'includes' => ['scanlation_group', 'manga'],
            ], 'chapter_meta');
        });

        if (! $metaResult['ok'] || empty($metaResult['data']['data'])) {
            return [
                'allowed' => false,
                'reason' => 'Chapter tidak ditemukan atau telah dihapus oleh sumber.',
                'pages' => [],
                'chapter' => null,
                'comic_id' => null,
                'error' => $metaResult['error'],
            ];
        }

        $rawChapter = $metaResult['data']['data'];
        $comicId = $this->extractRelationshipId($rawChapter['relationships'] ?? [], 'manga');
        $normalizedChapter = $this->mapChapterToNormalized($rawChapter, $comicId ?? '');

        if (! $normalizedChapter['is_readable']) {
            return [
                'allowed' => false,
                'reason' => $normalizedChapter['external_url']
                    ? 'Chapter ini hanya tersedia di situs penerbit resmi eksternal.'
                    : 'Chapter ini tidak memiliki halaman yang dapat dibaca.',
                'pages' => [],
                'chapter' => $normalizedChapter,
                'comic_id' => $comicId,
                'error' => null,
            ];
        }

        $atHomeTtl = (int) config('comic_api.providers.mangadex.chapter_pages_cache_ttl', 600);
        $atHomeKey = "mangadex:at_home:{$chapterId}";

        $atHomeResult = Cache::remember($atHomeKey, $atHomeTtl, function () use ($chapterId) {
            return $this->request('get', "/at-home/server/{$chapterId}", [], 'pages');
        });

        if (! $atHomeResult['ok'] || empty($atHomeResult['data']['baseUrl']) || empty($atHomeResult['data']['chapter'])) {
            return [
                'allowed' => false,
                'reason' => 'Server gambar chapter sedang tidak tersedia.',
                'pages' => [],
                'chapter' => $normalizedChapter,
                'comic_id' => $comicId,
                'error' => $atHomeResult['error'],
            ];
        }

        $baseUrl = rtrim((string) $atHomeResult['data']['baseUrl'], '/');
        $chapterData = $atHomeResult['data']['chapter'];
        $hash = (string) ($chapterData['hash'] ?? '');
        $useDataSaver = $quality === 'data-saver';
        $files = $useDataSaver
            ? ($chapterData['dataSaver'] ?? [])
            : ($chapterData['data'] ?? []);
        $modeSegment = $useDataSaver ? 'data-saver' : 'data';

        $pages = [];
        foreach ($files as $filename) {
            $safeFilename = rawurlencode(basename((string) $filename));
            $candidateUrl = "{$baseUrl}/{$modeSegment}/{$hash}/{$safeFilename}";
            $validatedUrl = $this->normalizer->sanitizeReaderImageUrl($candidateUrl);
            if ($validatedUrl !== null) {
                $pages[] = $validatedUrl;
            }
        }

        if (count($pages) === 0) {
            return [
                'allowed' => false,
                'reason' => 'URL gambar chapter gagal melewati validasi keamanan.',
                'pages' => [],
                'chapter' => $normalizedChapter,
                'comic_id' => $comicId,
                'error' => null,
            ];
        }

        return [
            'allowed' => true,
            'reason' => null,
            'pages' => $pages,
            'chapter' => $normalizedChapter,
            'comic_id' => $comicId,
            'error' => null,
        ];
    }

    public function healthCheck(): array
    {
        $started = microtime(true);
        $result = $this->request('get', '/ping', [], 'healthcheck', bypassRateLimiter: true);
        $durationMs = (int) round((microtime(true) - $started) * 1000);

        return [
            'status' => $result['ok'] ? 'online' : 'offline',
            'http_status' => $result['http_status'],
            'duration_ms' => $durationMs,
            'message' => $result['ok'] ? 'MangaDex API merespons normal.' : ($result['error'] ?? 'Gagal terhubung ke MangaDex.'),
        ];
    }

    private function resolveTagId(string $genreName): ?string
    {
        $tags = Cache::remember('mangadex:tags_map', 86400, function () {
            $result = $this->request('get', '/manga/tag', [], 'tags');
            if (! $result['ok']) {
                return [];
            }

            $map = [];
            foreach ($result['data']['data'] ?? [] as $tag) {
                $name = strtolower(trim((string) ($tag['attributes']['name']['en'] ?? '')));
                if ($name !== '' && ! empty($tag['id'])) {
                    $map[$name] = $tag['id'];
                }
            }

            return $map;
        });

        return $tags[strtolower(trim($genreName))] ?? null;
    }

    private function mapMangaToNormalized(array $raw): array
    {
        $id = (string) ($raw['id'] ?? '');
        $attrs = $raw['attributes'] ?? [];
        $relationships = $raw['relationships'] ?? [];

        $titles = $attrs['title'] ?? [];
        $primaryTitle = $titles['en'] ?? $titles['ja-ro'] ?? (reset($titles) ?: 'Tanpa Judul');

        $altTitles = [];
        foreach ($attrs['altTitles'] ?? [] as $alt) {
            if (is_array($alt)) {
                foreach ($alt as $val) {
                    if (is_string($val)) {
                        $altTitles[] = $val;
                    }
                }
            }
        }

        $descriptions = $attrs['description'] ?? [];
        $synopsis = $descriptions['id'] ?? $descriptions['en'] ?? (reset($descriptions) ?: null);

        $coverFile = null;
        $authors = [];
        $artists = [];

        foreach ($relationships as $rel) {
            $type = $rel['type'] ?? '';
            if ($type === 'cover_art' && ! empty($rel['attributes']['fileName'])) {
                $coverFile = $rel['attributes']['fileName'];
            } elseif ($type === 'author' && ! empty($rel['attributes']['name'])) {
                $authors[] = $rel['attributes']['name'];
            } elseif ($type === 'artist' && ! empty($rel['attributes']['name'])) {
                $artists[] = $rel['attributes']['name'];
            }
        }

        $coverBase = rtrim((string) config('comic_api.providers.mangadex.cover_base_url', 'https://uploads.mangadex.org'), '/');
        $coverUrl = $coverFile ? "{$coverBase}/covers/{$id}/{$coverFile}.512.jpg" : null;

        $genres = [];
        foreach ($attrs['tags'] ?? [] as $tag) {
            $tagName = $tag['attributes']['name']['en'] ?? null;
            if ($tagName) {
                $genres[] = $tagName;
            }
        }

        return $this->normalizer->normalizeComic([
            'provider' => $this->getCode(),
            'external_id' => $id,
            'title' => $primaryTitle,
            'alt_titles' => $altTitles,
            'synopsis' => $synopsis,
            'cover_url' => $coverUrl,
            'comic_type' => $attrs['originalLanguage'] ?? 'ja',
            'status' => $attrs['status'] ?? 'unknown',
            'release_year' => $attrs['year'] ?? null,
            'rating' => null,
            'genres' => $genres,
            'authors' => $authors,
            'artists' => $artists,
            'supports_in_app_reader' => true,
            'official_url' => "https://mangadex.org/title/{$id}",
            'source_name' => 'MangaDex',
            'attribution_text' => 'Data & chapter disediakan oleh MangaDex API beserta grup penerjemah terkait.',
        ]);
    }

    private function mapChapterToNormalized(array $raw, string $comicId): array
    {
        $attrs = $raw['attributes'] ?? [];
        $groupNames = [];

        foreach ($raw['relationships'] ?? [] as $rel) {
            if (($rel['type'] ?? '') === 'scanlation_group' && ! empty($rel['attributes']['name'])) {
                $groupNames[] = $rel['attributes']['name'];
            }
        }

        return $this->normalizer->normalizeChapter([
            'provider' => $this->getCode(),
            'chapter_id' => (string) ($raw['id'] ?? ''),
            'comic_id' => $comicId,
            'chapter_number' => $attrs['chapter'] ?? null,
            'volume' => $attrs['volume'] ?? null,
            'title' => $attrs['title'] ?? '',
            'language' => $attrs['translatedLanguage'] ?? 'en',
            'scanlation_group' => implode(', ', $groupNames),
            'pages_count' => (int) ($attrs['pages'] ?? 0),
            'published_at' => $attrs['publishAt'] ?? null,
            'external_url' => $attrs['externalUrl'] ?? null,
            'is_readable' => empty($attrs['externalUrl']) && (int) ($attrs['pages'] ?? 0) > 0,
        ]);
    }

    private function extractRelationshipId(array $relationships, string $type): ?string
    {
        foreach ($relationships as $rel) {
            if (($rel['type'] ?? '') === $type && ! empty($rel['id'])) {
                return (string) $rel['id'];
            }
        }

        return null;
    }

    private function request(string $method, string $endpoint, array $query, string $action, bool $bypassRateLimiter = false): array
    {
        $providerConfig = $this->getProviderConfig();
        $baseUrl = rtrim($providerConfig['base_url'], '/');
        $rateLimit = max($providerConfig['rate_limit_per_minute'], 30);

        if (! $bypassRateLimiter && ! RateLimiter::attempt('outbound_api:mangadex', $rateLimit, fn () => true, 60)) {
            $this->recordLog($action, $endpoint, 'rate_limited', 429, 0, 'Batas request internal ke MangaDex tercapai.');

            return [
                'ok' => false,
                'http_status' => 429,
                'data' => null,
                'error' => 'Permintaan ke MangaDex sedang dibatasi sementara. Silakan coba sesaat lagi.',
            ];
        }

        $started = microtime(true);

        try {
            /** @var Response $response */
            $response = $this->httpClient($providerConfig['timeout_seconds'])
                ->{$method}("{$baseUrl}{$endpoint}", $query);

            $durationMs = (int) round((microtime(true) - $started) * 1000);
            $status = $response->status();

            if ($status === 429) {
                $this->recordLog($action, $endpoint, 'rate_limited', 429, $durationMs, 'MangaDex mengembalikan HTTP 429.');

                return [
                    'ok' => false,
                    'http_status' => 429,
                    'data' => null,
                    'error' => 'Server MangaDex sedang sibuk (rate limit).',
                ];
            }

            if ($response->failed()) {
                $this->recordLog($action, $endpoint, 'failed', $status, $durationMs, "HTTP error {$status}");

                return [
                    'ok' => false,
                    'http_status' => $status,
                    'data' => null,
                    'error' => 'Gagal memuat data dari MangaDex.',
                ];
            }

            $this->recordLog($action, $endpoint, 'success', $status, $durationMs);

            $decoded = $response->json();
            if (! is_array($decoded)) {
                $decoded = ['raw' => $response->body()];
            }

            return [
                'ok' => true,
                'http_status' => $status,
                'data' => $decoded,
                'error' => null,
            ];
        } catch (Throwable $e) {
            $durationMs = (int) round((microtime(true) - $started) * 1000);
            $this->recordLog($action, $endpoint, 'failed', null, $durationMs, mb_substr($e->getMessage(), 0, 450));

            return [
                'ok' => false,
                'http_status' => null,
                'data' => null,
                'error' => 'Koneksi ke MangaDex mengalami gangguan atau timeout.',
            ];
        }
    }

    private function httpClient(int $timeout): PendingRequest
    {
        return Http::withHeaders([
            'User-Agent' => config('comic_api.user_agent', 'MangaVerse/1.0'),
            'Accept' => 'application/json',
        ])
            ->connectTimeout((int) config('comic_api.http.connect_timeout', 5))
            ->timeout($timeout)
            ->retry(
                (int) config('comic_api.http.retry_times', 2),
                (int) config('comic_api.http.retry_sleep_ms', 400),
                fn (Throwable $e) => $e instanceof ConnectionException,
                throw: false
            );
    }

    private function getProviderConfig(): array
    {
        $dbProvider = ApiProvider::query()->where('code', 'mangadex')->first();

        return [
            'base_url' => $dbProvider?->base_url ?: config('comic_api.providers.mangadex.base_url', 'https://api.mangadex.org'),
            'timeout_seconds' => $dbProvider?->timeout_seconds ?: (int) config('comic_api.http.timeout', 10),
            'rate_limit_per_minute' => $dbProvider?->rate_limit_per_minute ?: (int) config('comic_api.providers.mangadex.rate_limit_per_minute', 240),
            'cache_ttl_seconds' => $dbProvider?->cache_ttl_seconds ?: (int) config('comic_api.providers.mangadex.cache_ttl_seconds', 900),
        ];
    }

    private function getCacheTtl(): int
    {
        return $this->getProviderConfig()['cache_ttl_seconds'];
    }

    private function recordLog(string $action, string $endpoint, string $status, ?int $httpStatus, int $durationMs, ?string $error = null): void
    {
        try {
            ApiSyncLog::create([
                'provider_code' => $this->getCode(),
                'action' => $action,
                'endpoint' => $endpoint,
                'status' => $status,
                'http_status' => $httpStatus,
                'duration_ms' => $durationMs,
                'error_summary' => $error,
            ]);
        } catch (Throwable) {
        }
    }
}

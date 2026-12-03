<?php

namespace App\Services\ComicApi;

use App\Models\ApiProvider;
use App\Models\ApiSyncLog;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class AniListProvider implements ComicProviderInterface
{
    public function __construct(
        private readonly ComicNormalizer $normalizer
    ) {}

    public function getCode(): string
    {
        return 'anilist';
    }

    public function getName(): string
    {
        return 'AniList';
    }

    public function supportsReading(): bool
    {
        return false;
    }

    public function search(array $filters = [], int $page = 1, int $perPage = 24): array
    {
        $limit = min(max($perPage, 1), 40);
        $variables = [
            'page' => max($page, 1),
            'perPage' => $limit,
            'isAdult' => false,
        ];

        if (! empty($filters['q'])) {
            $variables['search'] = trim((string) $filters['q']);
        }

        if (! empty($filters['type'])) {
            $countryMap = [
                'manga' => 'JP',
                'manhwa' => 'KR',
                'manhua' => 'CN',
            ];
            $type = strtolower((string) $filters['type']);
            if (isset($countryMap[$type])) {
                $variables['countryOfOrigin'] = $countryMap[$type];
            }
        }

        if (! empty($filters['genre'])) {
            $variables['genre'] = trim((string) $filters['genre']);
        }

        if (! empty($filters['status'])) {
            $statusMap = [
                'ongoing' => 'RELEASING',
                'completed' => 'FINISHED',
                'hiatus' => 'HIATUS',
                'cancelled' => 'CANCELLED',
            ];
            $status = strtolower((string) $filters['status']);
            if (isset($statusMap[$status])) {
                $variables['status'] = $statusMap[$status];
            }
        }

        if (! empty($filters['year']) && is_numeric($filters['year'])) {
            $variables['seasonYear'] = (int) $filters['year'];
        }

        $sort = $filters['sort'] ?? 'popular';
        $variables['sort'] = match ($sort) {
            'latest' => ['UPDATED_AT_DESC'],
            'rating', 'recommended' => ['SCORE_DESC'],
            default => ['POPULARITY_DESC'],
        };

        $graphql = <<<'GQL'
query ($page: Int, $perPage: Int, $search: String, $countryOfOrigin: CountryCode, $genre: String, $status: MediaStatus, $seasonYear: Int, $sort: [MediaSort], $isAdult: Boolean) {
  Page(page: $page, perPage: $perPage) {
    pageInfo {
      total
      currentPage
      lastPage
    }
    media(type: MANGA, search: $search, countryOfOrigin: $countryOfOrigin, genre: $genre, status: $status, seasonYear: $seasonYear, sort: $sort, isAdult: $isAdult) {
      id
      title { romaji english native }
      synonyms
      description(asHtml: false)
      coverImage { large extraLarge }
      countryOfOrigin
      status
      startDate { year }
      averageScore
      genres
      siteUrl
      staff(perPage: 6) {
        edges {
          role
          node { name { full } }
        }
      }
    }
  }
}
GQL;

        $cacheKey = 'anilist:search:' . md5(json_encode($variables));
        $ttl = $this->getProviderConfig()['cache_ttl_seconds'];

        return Cache::remember($cacheKey, $ttl, function () use ($graphql, $variables, $page, $limit) {
            $result = $this->executeGraphQL($graphql, $variables, 'search');

            if (! $result['ok']) {
                return [
                    'items' => [],
                    'total' => 0,
                    'page' => $page,
                    'per_page' => $limit,
                    'error' => $result['error'],
                ];
            }

            $pageData = $result['data']['data']['Page'] ?? [];
            $items = array_map(
                fn (array $media) => $this->mapMediaToNormalized($media),
                $pageData['media'] ?? []
            );

            return [
                'items' => $items,
                'total' => (int) ($pageData['pageInfo']['total'] ?? count($items)),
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
        if (! is_numeric($externalId)) {
            return ['comic' => null, 'error' => 'ID komik AniList tidak valid.'];
        }

        $graphql = <<<'GQL'
query ($id: Int) {
  Media(id: $id, type: MANGA, isAdult: false) {
    id
    title { romaji english native }
    synonyms
    description(asHtml: false)
    coverImage { large extraLarge }
    countryOfOrigin
    status
    startDate { year }
    averageScore
    genres
    siteUrl
    staff(perPage: 10) {
      edges {
        role
        node { name { full } }
      }
    }
  }
}
GQL;

        $cacheKey = "anilist:detail:{$externalId}";
        $ttl = $this->getProviderConfig()['cache_ttl_seconds'];

        return Cache::remember($cacheKey, $ttl, function () use ($graphql, $externalId) {
            $result = $this->executeGraphQL($graphql, ['id' => (int) $externalId], 'detail');

            if (! $result['ok'] || empty($result['data']['data']['Media'])) {
                return [
                    'comic' => null,
                    'error' => $result['error'] ?? 'Detail komik tidak ditemukan di AniList.',
                ];
            }

            return [
                'comic' => $this->mapMediaToNormalized($result['data']['data']['Media']),
                'error' => null,
            ];
        });
    }

    public function getChapters(string $externalId, array $options = []): array
    {
        return [
            'chapters' => [],
            'total' => 0,
            'error' => null,
        ];
    }

    public function getChapterPages(string $chapterId, string $quality = 'data'): array
    {
        return [
            'allowed' => false,
            'reason' => 'AniList hanya menyediakan metadata katalog dan tidak menyediakan halaman baca chapter.',
            'pages' => [],
            'chapter' => null,
            'comic_id' => null,
            'error' => null,
        ];
    }

    public function healthCheck(): array
    {
        $started = microtime(true);
        $result = $this->executeGraphQL('query { Page(page: 1, perPage: 1) { media(type: MANGA) { id } } }', [], 'healthcheck', bypassRateLimiter: true);
        $durationMs = (int) round((microtime(true) - $started) * 1000);

        return [
            'status' => $result['ok'] ? 'online' : 'offline',
            'http_status' => $result['http_status'],
            'duration_ms' => $durationMs,
            'message' => $result['ok'] ? 'AniList GraphQL API merespons normal.' : ($result['error'] ?? 'Gagal terhubung ke AniList.'),
        ];
    }

    private function mapMediaToNormalized(array $media): array
    {
        $titleObj = $media['title'] ?? [];
        $primaryTitle = $titleObj['english'] ?? $titleObj['romaji'] ?? $titleObj['native'] ?? 'Tanpa Judul';

        $altTitles = array_filter([
            $titleObj['romaji'] ?? null,
            $titleObj['native'] ?? null,
            ...($media['synonyms'] ?? []),
        ], fn ($item) => is_string($item) && $item !== $primaryTitle);

        $authors = [];
        $artists = [];
        foreach ($media['staff']['edges'] ?? [] as $edge) {
            $role = strtolower((string) ($edge['role'] ?? ''));
            $name = $edge['node']['name']['full'] ?? null;
            if (! $name) {
                continue;
            }
            if (str_contains($role, 'art')) {
                $artists[] = $name;
            }
            if (str_contains($role, 'story') || str_contains($role, 'original')) {
                $authors[] = $name;
            }
        }

        $score = isset($media['averageScore']) ? round(((float) $media['averageScore']) / 10, 2) : null;

        return $this->normalizer->normalizeComic([
            'provider' => $this->getCode(),
            'external_id' => (string) ($media['id'] ?? ''),
            'title' => $primaryTitle,
            'alt_titles' => $altTitles,
            'synopsis' => $media['description'] ?? null,
            'cover_url' => $media['coverImage']['extraLarge'] ?? $media['coverImage']['large'] ?? null,
            'comic_type' => $media['countryOfOrigin'] ?? 'JP',
            'status' => $media['status'] ?? 'unknown',
            'release_year' => $media['startDate']['year'] ?? null,
            'rating' => $score,
            'genres' => $media['genres'] ?? [],
            'authors' => $authors,
            'artists' => $artists,
            'supports_in_app_reader' => false,
            'official_url' => $media['siteUrl'] ?? null,
            'source_name' => 'AniList',
            'attribution_text' => 'Metadata disediakan oleh AniList GraphQL API. Bacaan tersedia melalui sumber resmi terkait.',
        ]);
    }

    private function executeGraphQL(string $query, array $variables, string $action, bool $bypassRateLimiter = false): array
    {
        $config = $this->getProviderConfig();
        $endpoint = $config['base_url'];
        $rateLimit = max($config['rate_limit_per_minute'], 20);

        if (! $bypassRateLimiter && ! RateLimiter::attempt('outbound_api:anilist', $rateLimit, fn () => true, 60)) {
            $this->recordLog($action, $endpoint, 'rate_limited', 429, 0, 'Batas request internal ke AniList tercapai.');

            return [
                'ok' => false,
                'http_status' => 429,
                'data' => null,
                'error' => 'Permintaan ke AniList dibatasi sementara demi menjaga kepatuhan rate limit.',
            ];
        }

        $started = microtime(true);

        try {
            $response = $this->httpClient($config['timeout_seconds'])
                ->post($endpoint, [
                    'query' => $query,
                    'variables' => $variables,
                ]);

            $durationMs = (int) round((microtime(true) - $started) * 1000);
            $status = $response->status();

            if ($status === 429) {
                $this->recordLog($action, $endpoint, 'rate_limited', 429, $durationMs, 'AniList mengembalikan HTTP 429.');

                return [
                    'ok' => false,
                    'http_status' => 429,
                    'data' => null,
                    'error' => 'Server AniList sedang membatasi request.',
                ];
            }

            if ($response->failed()) {
                $this->recordLog($action, $endpoint, 'failed', $status, $durationMs, "HTTP error {$status}");

                return [
                    'ok' => false,
                    'http_status' => $status,
                    'data' => null,
                    'error' => 'Gagal memuat metadata dari AniList.',
                ];
            }

            $this->recordLog($action, $endpoint, 'success', $status, $durationMs);

            return [
                'ok' => true,
                'http_status' => $status,
                'data' => $response->json(),
                'error' => null,
            ];
        } catch (Throwable $e) {
            $durationMs = (int) round((microtime(true) - $started) * 1000);
            $this->recordLog($action, $endpoint, 'failed', null, $durationMs, mb_substr($e->getMessage(), 0, 450));

            return [
                'ok' => false,
                'http_status' => null,
                'data' => null,
                'error' => 'Koneksi ke AniList mengalami gangguan atau timeout.',
            ];
        }
    }

    private function httpClient(int $timeout): PendingRequest
    {
        return Http::withHeaders([
            'User-Agent' => config('comic_api.user_agent', 'MangaVerse/1.0'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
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
        $dbProvider = ApiProvider::query()->where('code', 'anilist')->first();

        return [
            'base_url' => $dbProvider?->base_url ?: config('comic_api.providers.anilist.base_url', 'https://graphql.anilist.co'),
            'timeout_seconds' => $dbProvider?->timeout_seconds ?: (int) config('comic_api.http.timeout', 10),
            'rate_limit_per_minute' => $dbProvider?->rate_limit_per_minute ?: (int) config('comic_api.providers.anilist.rate_limit_per_minute', 60),
            'cache_ttl_seconds' => $dbProvider?->cache_ttl_seconds ?: (int) config('comic_api.providers.anilist.cache_ttl_seconds', 1800),
        ];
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

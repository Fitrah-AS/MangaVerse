<?php

namespace App\Services\ComicApi;

use App\Models\ApiProvider;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ComicApiManager
{
    private array $adapters = [];

    public function __construct(
        MangaDexProvider $mangaDex,
        AniListProvider $aniList,
        LocalComicProvider $localComic
    ) {
        $this->adapters[$mangaDex->getCode()] = $mangaDex;
        $this->adapters[$aniList->getCode()] = $aniList;
        $this->adapters[$localComic->getCode()] = $localComic;
    }

    public function getOperationalAdapters(): Collection
    {
        $providers = ApiProvider::operational()->get();

        return $providers
            ->map(fn (ApiProvider $row) => $this->adapters[$row->code] ?? null)
            ->filter()
            ->values();
    }

    public function getAdapterIfOperational(string $code): ?ComicProviderInterface
    {
        $provider = ApiProvider::query()->where('code', $code)->first();

        if (! $provider || ! $provider->isOperational()) {
            return null;
        }

        return $this->adapters[$code] ?? null;
    }

    public function searchCatalog(array $filters = [], int $page = 1, int $perPage = 24): array
    {
        $adapters = $this->getOperationalAdapters();

        if ($adapters->isEmpty()) {
            $empty = new LengthAwarePaginator([], 0, $perPage, $page);

            return [
                'paginator' => $empty,
                'items' => [],
                'errors' => ['Tidak ada provider API yang aktif atau disetujui kepatuhannya.'],
            ];
        }

        $mergedItems = [];
        $errors = [];
        $maxTotal = 0;

        foreach ($adapters as $adapter) {
            $res = $adapter->search($filters, $page, $perPage);
            if (! empty($res['error'])) {
                $errors[] = "[{$adapter->getName()}] {$res['error']}";
            }

            foreach ($res['items'] as $item) {
                $mergedItems[] = $item;
            }

            $maxTotal = max($maxTotal, (int) ($res['total'] ?? 0));
        }

        $deduped = $this->deduplicateComics($mergedItems);
        $sliced = array_slice($deduped, 0, $perPage);

        $paginator = new LengthAwarePaginator(
            $sliced,
            max($maxTotal, count($deduped)),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return [
            'paginator' => $paginator,
            'items' => $sliced,
            'errors' => $errors,
        ];
    }

    public function getHomeSections(int $limit = 6): array
    {
        $adapters = $this->getOperationalAdapters();

        if ($adapters->isEmpty()) {
            return [
                'popular' => [],
                'latest' => [],
                'recommended' => [],
                'errors' => ['Belum ada provider API yang diaktifkan oleh Admin.'],
            ];
        }

        $errors = [];
        $popular = [];
        $latest = [];
        $recommended = [];

        foreach ($adapters as $adapter) {
            $popRes = $adapter->getCuratedList('popular', $limit);
            $latRes = $adapter->getCuratedList('latest', $limit);
            $recRes = $adapter->getCuratedList('rating', $limit);

            foreach ([$popRes, $latRes, $recRes] as $res) {
                if (! empty($res['error'])) {
                    $errors[] = "[{$adapter->getName()}] {$res['error']}";
                }
            }

            $popular = array_merge($popular, $popRes['items']);
            $latest = array_merge($latest, $latRes['items']);
            $recommended = array_merge($recommended, $recRes['items']);
        }

        return [
            'popular' => array_slice($this->deduplicateComics($popular), 0, $limit),
            'latest' => array_slice($this->deduplicateComics($latest), 0, $limit),
            'recommended' => array_slice($this->deduplicateComics($recommended), 0, $limit),
            'errors' => array_values(array_unique($errors)),
        ];
    }

    public function getComicDetail(string $providerCode, string $externalId): array
    {
        $adapter = $this->getAdapterIfOperational($providerCode);

        if (! $adapter) {
            return [
                'comic' => null,
                'error' => 'Provider komik ini sedang dinonaktifkan atau belum disetujui kepatuhannya.',
            ];
        }

        return $adapter->getDetail($externalId);
    }

    public function getComicChapters(string $providerCode, string $externalId, array $options = []): array
    {
        $adapter = $this->getAdapterIfOperational($providerCode);

        if (! $adapter) {
            return [
                'chapters' => [],
                'total' => 0,
                'error' => 'Provider komik ini sedang tidak aktif.',
            ];
        }

        return $adapter->getChapters($externalId, $options);
    }

    public function getChapterPages(string $providerCode, string $chapterId, string $quality = 'data'): array
    {
        $adapter = $this->getAdapterIfOperational($providerCode);

        if (! $adapter) {
            return [
                'allowed' => false,
                'reason' => 'Provider ini sedang dinonaktifkan.',
                'pages' => [],
                'chapter' => null,
                'comic_id' => null,
                'error' => null,
            ];
        }

        return $adapter->getChapterPages($chapterId, $quality);
    }

    public function checkHealthAndPersist(string $providerCode): array
    {
        $provider = ApiProvider::query()->where('code', $providerCode)->first();
        $adapter = $this->adapters[$providerCode] ?? null;

        if (! $provider || ! $adapter) {
            return ['status' => 'unknown', 'message' => 'Provider tidak ditemukan.'];
        }

        if (! $provider->isOperational()) {
            $provider->update([
                'last_status' => 'disabled',
                'last_checked_at' => now(),
                'last_error' => null,
            ]);

            return ['status' => 'disabled', 'message' => 'Provider dinonaktifkan / menunggu persetujuan kepatuhan.'];
        }

        $health = $adapter->healthCheck();

        $provider->update([
            'last_status' => $health['status'],
            'last_checked_at' => now(),
            'last_error' => $health['status'] === 'online' ? null : $health['message'],
        ]);

        return $health;
    }

    private function deduplicateComics(array $items): array
    {
        $unique = [];

        foreach ($items as $item) {
            $slugKey = $item['slug_key'] ?? '';
            $dedupeKey = $item['dedupe_key'] ?? $slugKey;

            if ($dedupeKey === '') {
                continue;
            }

            if (! isset($unique[$dedupeKey])) {
                $unique[$dedupeKey] = $item;
                continue;
            }

            $existingSupportsRead = (bool) ($unique[$dedupeKey]['supports_in_app_reader'] ?? false);
            $candidateSupportsRead = (bool) ($item['supports_in_app_reader'] ?? false);

            if (! $existingSupportsRead && $candidateSupportsRead) {
                $unique[$dedupeKey] = $item;
            }
        }

        return array_values($unique);
    }
}

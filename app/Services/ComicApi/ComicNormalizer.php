<?php

namespace App\Services\ComicApi;

class ComicNormalizer
{
    public function normalizeComic(array $data): array
    {
        $provider = (string) ($data['provider'] ?? 'unknown');
        $externalId = (string) ($data['external_id'] ?? '');
        $title = trim((string) ($data['title'] ?? 'Tanpa Judul'));

        return [
            'provider' => $provider,
            'external_id' => $externalId,
            'slug_key' => "{$provider}:{$externalId}",
            'title' => $title !== '' ? $title : 'Tanpa Judul',
            'alt_titles' => array_values(array_filter(array_unique(array_map('trim', $data['alt_titles'] ?? [])))),
            'synopsis' => $this->cleanText($data['synopsis'] ?? null),
            'cover_url' => $this->sanitizeImageUrl($data['cover_url'] ?? null),
            'comic_type' => $this->normalizeType($data['comic_type'] ?? 'manga'),
            'status' => $this->normalizeStatus($data['status'] ?? 'unknown'),
            'release_year' => isset($data['release_year']) && is_numeric($data['release_year'])
                ? (int) $data['release_year']
                : null,
            'rating' => isset($data['rating']) && is_numeric($data['rating'])
                ? round((float) $data['rating'], 2)
                : null,
            'genres' => array_values(array_filter(array_unique(array_map('trim', $data['genres'] ?? [])))),
            'authors' => array_values(array_filter(array_unique(array_map('trim', $data['authors'] ?? [])))),
            'artists' => array_values(array_filter(array_unique(array_map('trim', $data['artists'] ?? [])))),
            'supports_in_app_reader' => (bool) ($data['supports_in_app_reader'] ?? false),
            'official_url' => $this->sanitizeOfficialUrl($data['official_url'] ?? null),
            'source_name' => (string) ($data['source_name'] ?? ucfirst($provider)),
            'attribution_text' => (string) ($data['attribution_text'] ?? ''),
            'dedupe_key' => $this->buildDedupeKey($title, $data['release_year'] ?? null),
        ];
    }

    public function normalizeChapter(array $data): array
    {
        $externalUrl = $this->sanitizeExternalChapterUrl($data['external_url'] ?? null);
        $pagesCount = (int) ($data['pages_count'] ?? 0);
        $isReadable = (bool) ($data['is_readable'] ?? false) && $externalUrl === null && $pagesCount > 0;

        return [
            'provider' => (string) ($data['provider'] ?? 'mangadex'),
            'chapter_id' => (string) ($data['chapter_id'] ?? ''),
            'comic_id' => (string) ($data['comic_id'] ?? ''),
            'chapter_number' => $data['chapter_number'] !== null && $data['chapter_number'] !== ''
                ? (string) $data['chapter_number']
                : null,
            'volume' => $data['volume'] !== null && $data['volume'] !== ''
                ? (string) $data['volume']
                : null,
            'title' => trim((string) ($data['title'] ?? '')),
            'language' => strtolower((string) ($data['language'] ?? 'en')),
            'scanlation_group' => trim((string) ($data['scanlation_group'] ?? '')) ?: 'Grup Penerjemah Tidak Tercantum',
            'pages_count' => $pagesCount,
            'published_at' => $data['published_at'] ?? null,
            'external_url' => $externalUrl,
            'is_readable' => $isReadable,
        ];
    }

    public function sanitizeImageUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if ($this->isSafeLocalMediaUrl($url)) {
            return $url;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);
        if (! $parts || strtolower($parts['scheme'] ?? '') !== 'https') {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $allowedHosts = config('comic_api.allowed_image_hosts', []);

        return in_array($host, $allowedHosts, true) ? $url : null;
    }

    public function sanitizeReaderImageUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if ($this->isSafeLocalMediaUrl($url)) {
            return $url;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);
        if (! $parts || strtolower($parts['scheme'] ?? '') !== 'https') {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $suffixes = config('comic_api.allowed_reader_host_suffixes', []);

        foreach ($suffixes as $suffix) {
            if ($host === $suffix || str_ends_with($host, $suffix)) {
                return $url;
            }
        }

        return null;
    }

    private function isSafeLocalMediaUrl(string $url): bool
    {
        if (str_contains($url, '..') || str_contains($url, '\\')) {
            return false;
        }

        if (str_starts_with($url, '/local-media/local-comics/') || str_starts_with($url, '/storage/local-comics/')) {
            return true;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $parts = parse_url($url);
        if (! $parts) {
            return false;
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $path = (string) ($parts['path'] ?? '');
        if (! str_starts_with($path, '/local-media/local-comics/') && ! str_starts_with($path, '/storage/local-comics/')) {
            return false;
        }

        $host = strtolower($parts['host'] ?? '');
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $reqHost = strtolower((string) (request()?->getHost() ?? ''));

        return in_array($host, array_filter([$appHost, $reqHost, 'localhost', '127.0.0.1']), true);
    }

    public function sanitizeOfficialUrl(?string $url): ?string
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);
        if (! $parts || strtolower($parts['scheme'] ?? '') !== 'https') {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $allowedHosts = config('comic_api.allowed_official_hosts', []);

        foreach ($allowedHosts as $allowed) {
            if ($host === $allowed || str_ends_with($host, '.' . $allowed)) {
                return $url;
            }
        }

        return null;
    }

    public function sanitizeExternalChapterUrl(?string $url): ?string
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);
        if (! $parts || strtolower($parts['scheme'] ?? '') !== 'https') {
            return null;
        }

        return $url;
    }

    private function cleanText(?string $text): ?string
    {
        if (! $text) {
            return null;
        }

        $stripped = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $text));
        $decoded = html_entity_decode($stripped, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace("/\n{3,}/", "\n\n", $decoded) ?? $decoded);
    }

    private function normalizeType(?string $type): string
    {
        $normalized = strtolower(trim((string) $type));

        return match ($normalized) {
            'manga', 'ja', 'jp' => 'manga',
            'manhwa', 'ko', 'kr' => 'manhwa',
            'manhua', 'zh', 'zh-hk', 'cn', 'tw' => 'manhua',
            default => 'manga',
        };
    }

    private function normalizeStatus(?string $status): string
    {
        $normalized = strtolower(trim((string) $status));

        return match ($normalized) {
            'ongoing', 'releasing' => 'ongoing',
            'completed', 'finished' => 'completed',
            'hiatus' => 'hiatus',
            'cancelled', 'not_yet_released' => 'cancelled',
            default => 'unknown',
        };
    }

    private function buildDedupeKey(string $title, mixed $year): string
    {
        $cleanTitle = preg_replace('/[^a-z0-9]/', '', strtolower($title)) ?? '';
        $yearPart = is_numeric($year) ? (string) $year : 'na';

        return "{$cleanTitle}:{$yearPart}";
    }
}

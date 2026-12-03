<?php

namespace App\Services\ComicApi;

interface ComicProviderInterface
{
    public function getCode(): string;

    public function getName(): string;

    public function supportsReading(): bool;

    public function search(array $filters = [], int $page = 1, int $perPage = 24): array;

    public function getCuratedList(string $category = 'popular', int $limit = 12): array;

    public function getDetail(string $externalId): array;

    public function getChapters(string $externalId, array $options = []): array;

    public function getChapterPages(string $chapterId, string $quality = 'data'): array;

    public function healthCheck(): array;
}

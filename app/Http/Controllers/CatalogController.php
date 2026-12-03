<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\ApiProvider;
use App\Models\InternalGenre;
use App\Models\SiteSetting;
use App\Services\ComicApi\ComicApiManager;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        private readonly ComicApiManager $comicApi
    ) {}

    public function index(CatalogFilterRequest $request): View
    {
        $validated = $request->validated();

        $configuredPerPage = (int) SiteSetting::getValue(
            'catalog_per_page',
            config('comic_api.pagination.per_page', 24)
        );
        $maxPerPage = (int) config('comic_api.pagination.max_per_page', 40);
        $perPage = min(max($configuredPerPage, 6), $maxPerPage);
        $page = (int) ($validated['page'] ?? 1);

        $userPreference = $request->user()?->preference;

        $filters = [
            'q' => $validated['q'] ?? null,
            'type' => $validated['type'] ?? null,
            'genre' => $validated['genre'] ?? null,
            'status' => $validated['status'] ?? null,
            'year' => $validated['year'] ?? null,
            'sort' => $validated['sort'] ?? 'popular',
            'content_filter' => $userPreference?->content_filter ?? 'safe',
        ];

        $result = $this->comicApi->searchCatalog($filters, $page, $perPage);

        return view('pages.catalog', [
            'genres' => InternalGenre::active()->get(),
            'activeProviders' => ApiProvider::operational()->get(),
            'comics' => $result['items'],
            'paginator' => $result['paginator'],
            'apiErrors' => $result['errors'],
            'showSkeleton' => $request->boolean('skeleton'),
        ]);
    }
}

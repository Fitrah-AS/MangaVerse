<?php

namespace App\Http\Controllers;

use App\Models\InternalGenre;
use App\Services\ComicApi\ComicApiManager;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ComicApiManager $comicApi
    ) {}

    public function __invoke(Request $request): View
    {
        $popularGenres = InternalGenre::featured()->limit(12)->get();
        $sections = $this->comicApi->getHomeSections(6);

        $continueReading = collect();
        if ($request->user()) {
            $continueReading = $request->user()
                ->readingHistories()
                ->limit(4)
                ->get();
        }

        return view('pages.home', [
            'popularGenres' => $popularGenres,
            'popularComics' => $sections['popular'],
            'latestComics' => $sections['latest'],
            'recommendedComics' => $sections['recommended'],
            'continueReading' => $continueReading,
            'apiErrors' => $sections['errors'],
            'showSkeleton' => $request->boolean('skeleton'),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LocalMediaController extends Controller
{
    public function show(string $path): StreamedResponse
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

        if (
            str_contains($cleanPath, '..') ||
            str_contains($cleanPath, chr(0)) ||
            (! str_starts_with($cleanPath, 'local-comics/covers/') && ! str_starts_with($cleanPath, 'local-comics/chapters/'))
        ) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($cleanPath)) {
            abort(404);
        }

        return Storage::disk('public')->response($cleanPath, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}

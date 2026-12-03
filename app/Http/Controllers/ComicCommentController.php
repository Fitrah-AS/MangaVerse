<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComicCommentRequest;
use App\Models\ComicComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ComicCommentController extends Controller
{
    public function store(StoreComicCommentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ComicComment::create([
            'user_id' => $request->user()->id,
            'provider' => $validated['provider'],
            'external_id' => $validated['external_id'],
            'comic_title' => $validated['comic_title'] ?? null,
            'rating' => $validated['rating'] ?? null,
            'body' => trim((string) $validated['body']),
            'is_spoiler' => $request->boolean('is_spoiler'),
        ]);

        return redirect()
            ->route('comics.show', [
                'provider' => $validated['provider'],
                'externalId' => $validated['external_id'],
            ])
            ->withFragment('comments-section')
            ->with('success', 'Komentar dan ulasan Anda berhasil ditambahkan.');
    }

    public function destroy(Request $request, ComicComment $comment): RedirectResponse
    {
        $user = $request->user();
        if (! $user || ($comment->user_id !== $user->id && ! $user->isAdmin())) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus komentar ini.');
        }

        $provider = $comment->provider;
        $externalId = $comment->external_id;
        $comment->delete();

        return redirect()
            ->route('comics.show', [
                'provider' => $provider,
                'externalId' => $externalId,
            ])
            ->withFragment('comments-section')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}

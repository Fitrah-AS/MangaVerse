<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\ReadingHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReadingHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $histories = $request->user()
            ->readingHistories()
            ->paginate(15);

        return view('member.history', [
            'histories' => $histories,
        ]);
    }

    public function destroy(Request $request, ReadingHistory $history): RedirectResponse
    {
        if ($history->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak menghapus riwayat ini.');
        }

        $history->delete();

        return back()->with('success', 'Item riwayat baca dihapus.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->user()->readingHistories()->delete();

        return back()->with('success', 'Seluruh riwayat baca berhasil dibersihkan.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiProvider;
use App\Models\ApiSyncLog;
use App\Models\Bookmark;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $since24h = now()->subDay();

        $stats = [
            'total_users' => User::query()->count(),
            'active_users' => User::query()->where('is_active', true)->count(),
            'total_bookmarks' => Bookmark::query()->count(),
            'total_histories' => ReadingHistory::query()->count(),
            'operational_providers' => ApiProvider::operational()->count(),
            'api_success_24h' => ApiSyncLog::query()->where('created_at', '>=', $since24h)->where('status', 'success')->count(),
            'api_failed_24h' => ApiSyncLog::query()->where('created_at', '>=', $since24h)->where('status', '!=', 'success')->count(),
        ];

        $providers = ApiProvider::query()->orderBy('priority')->get();
        $recentLogs = ApiSyncLog::query()->latest('created_at')->limit(10)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'providers' => $providers,
            'recentLogs' => $recentLogs,
        ]);
    }
}

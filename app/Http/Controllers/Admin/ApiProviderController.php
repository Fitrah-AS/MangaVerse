<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProviderRequest;
use App\Models\ApiProvider;
use App\Models\ApiSyncLog;
use App\Services\ComicApi\ComicApiManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ApiProviderController extends Controller
{
    public function __construct(
        private readonly ComicApiManager $comicApi
    ) {}

    public function index(): View
    {
        $providers = ApiProvider::query()->orderBy('priority')->get();

        return view('admin.providers', [
            'providers' => $providers,
        ]);
    }

    public function update(UpdateProviderRequest $request, ApiProvider $provider): RedirectResponse
    {
        $validated = $request->validated();
        $isEnabled = $request->boolean('is_enabled');
        $complianceApproved = $request->boolean('compliance_approved');

        $provider->update([
            'is_enabled' => $isEnabled,
            'compliance_approved' => $complianceApproved,
            'priority' => $validated['priority'],
            'rate_limit_per_minute' => $validated['rate_limit_per_minute'],
            'cache_ttl_seconds' => $validated['cache_ttl_seconds'],
            'timeout_seconds' => $validated['timeout_seconds'],
            'compliance_notes' => $validated['compliance_notes'] ?? $provider->compliance_notes,
            'last_status' => ($isEnabled && $complianceApproved) ? $provider->last_status : 'disabled',
        ]);

        return back()->with('success', "Pengaturan provider {$provider->name} berhasil diperbarui.");
    }

    public function checkHealth(ApiProvider $provider): RedirectResponse
    {
        $result = $this->comicApi->checkHealthAndPersist($provider->code);

        $statusLabel = strtoupper((string) ($result['status'] ?? 'unknown'));

        return back()->with('success', "Status {$provider->name}: {$statusLabel} — " . ($result['message'] ?? ''));
    }

    public function clearCache(): RedirectResponse
    {
        Cache::flush();

        return back()->with('success', 'Cache API dan pengaturan berhasil dibersihkan.');
    }

    public function logs(Request $request): View
    {
        $providerCode = $request->query('provider');
        $status = $request->query('status');

        $query = ApiSyncLog::query()->latest('created_at');

        if ($providerCode && in_array($providerCode, ['mangadex', 'anilist', 'local'], true)) {
            $query->where('provider_code', $providerCode);
        }

        if ($status && in_array($status, ['success', 'failed', 'rate_limited'], true)) {
            $query->where('status', $status);
        }

        return view('admin.logs', [
            'logs' => $query->paginate(30)->withQueryString(),
            'activeProvider' => $providerCode,
            'activeStatus' => $status,
        ]);
    }
}

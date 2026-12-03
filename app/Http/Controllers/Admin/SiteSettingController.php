<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => [
                'site_name' => SiteSetting::getValue('site_name', 'MangaVerse'),
                'site_tagline' => SiteSetting::getValue('site_tagline', 'Katalog & Reader Manga, Manhwa, dan Manhua'),
                'catalog_per_page' => SiteSetting::getValue('catalog_per_page', 24),
                'allow_guest_reading' => (bool) SiteSetting::getValue('allow_guest_reading', true),
                'maintenance_banner' => SiteSetting::getValue('maintenance_banner', ''),
            ],
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        SiteSetting::setValue('site_name', $validated['site_name'], 'string');
        SiteSetting::setValue('site_tagline', $validated['site_tagline'], 'string');
        SiteSetting::setValue('catalog_per_page', $validated['catalog_per_page'], 'integer');
        SiteSetting::setValue('allow_guest_reading', $request->boolean('allow_guest_reading') ? 'true' : 'false', 'boolean');
        SiteSetting::setValue('maintenance_banner', $validated['maintenance_banner'] ?? '', 'string');

        return back()->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\UpdatePreferenceRequest;
use App\Models\UserPreference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PreferenceController extends Controller
{
    public function edit(Request $request): View
    {
        $preference = UserPreference::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'reading_mode' => 'vertical',
                'image_quality' => 'data',
                'preferred_language' => 'en',
                'default_comic_type' => 'all',
                'content_filter' => 'safe',
            ]
        );

        return view('member.preferences', [
            'preference' => $preference,
        ]);
    }

    public function update(UpdatePreferenceRequest $request): RedirectResponse
    {
        UserPreference::updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->validated()
        );

        return back()->with('success', 'Preferensi membaca berhasil disimpan.');
    }
}

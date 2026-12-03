<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $newUser = User::create([
                'name' => $request->string('name')->trim()->toString(),
                'email' => $request->string('email')->lower()->trim()->toString(),
                'password' => Hash::make($request->string('password')->toString()),
                'role' => 'member',
                'is_active' => true,
            ]);

            UserPreference::create([
                'user_id' => $newUser->id,
                'reading_mode' => 'vertical',
                'image_quality' => 'data',
                'preferred_language' => 'en',
                'default_comic_type' => 'all',
                'content_filter' => 'safe',
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', 'Akun berhasil dibuat. Selamat membaca di MangaVerse!');
    }
}

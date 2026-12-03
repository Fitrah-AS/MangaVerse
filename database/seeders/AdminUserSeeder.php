<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@mangaverse.test'],
            [
                'name' => 'Admin MangaVerse',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        UserPreference::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'reading_mode' => 'vertical',
                'image_quality' => 'data',
                'preferred_language' => 'en',
                'default_comic_type' => 'all',
                'content_filter' => 'safe',
            ]
        );

        $member = User::updateOrCreate(
            ['email' => 'member@mangaverse.test'],
            [
                'name' => 'Member Demo',
                'password' => Hash::make('Member12345!'),
                'role' => 'member',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        UserPreference::firstOrCreate(
            ['user_id' => $member->id],
            [
                'reading_mode' => 'vertical',
                'image_quality' => 'data',
                'preferred_language' => 'en',
                'default_comic_type' => 'all',
                'content_filter' => 'safe',
            ]
        );
    }
}

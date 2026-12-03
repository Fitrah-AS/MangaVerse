<?php

namespace Database\Seeders;

use App\Models\ApiProvider;
use Illuminate\Database\Seeder;

class ApiProviderSeeder extends Seeder
{
    public function run(): void
    {
        ApiProvider::updateOrCreate(
            ['code' => 'local'],
            [
                'name' => 'Komik Lokal (Self-Hosted)',
                'base_url' => config('app.url', 'http://mangaverse.test'),
                'is_enabled' => true,
                'compliance_approved' => true,
                'supports_reading' => true,
                'priority' => 0,
                'rate_limit_per_minute' => 600,
                'cache_ttl_seconds' => 60,
                'timeout_seconds' => 5,
                'last_status' => 'online',
                'compliance_notes' => 'Komik dan halaman chapter lokal yang diunggah langsung oleh Admin di server MangaVerse.',
                'config_json' => [
                    'self_hosted' => true,
                ],
            ]
        );

        ApiProvider::updateOrCreate(
            ['code' => 'mangadex'],
            [
                'name' => 'MangaDex REST API',
                'base_url' => config('comic_api.providers.mangadex.base_url', 'https://api.mangadex.org'),
                'is_enabled' => (bool) config('comic_api.providers.mangadex.enabled', true),
                'compliance_approved' => (bool) config('comic_api.providers.mangadex.compliance_approved', true),
                'supports_reading' => true,
                'priority' => 1,
                'rate_limit_per_minute' => 240,
                'cache_ttl_seconds' => 900,
                'timeout_seconds' => 10,
                'last_status' => 'unknown',
                'compliance_notes' => 'Wajib mencantumkan kredit MangaDex & Scanlation Group, non-komersial tanpa iklan, menghormati takedown & externalUrl.',
                'config_json' => [
                    'cover_base_url' => config('comic_api.providers.mangadex.cover_base_url', 'https://uploads.mangadex.org'),
                    'default_languages' => ['en', 'id'],
                ],
            ]
        );

        ApiProvider::updateOrCreate(
            ['code' => 'anilist'],
            [
                'name' => 'AniList GraphQL API',
                'base_url' => config('comic_api.providers.anilist.base_url', 'https://graphql.anilist.co'),
                'is_enabled' => (bool) config('comic_api.providers.anilist.enabled', false),
                'compliance_approved' => (bool) config('comic_api.providers.anilist.compliance_approved', false),
                'supports_reading' => false,
                'priority' => 2,
                'rate_limit_per_minute' => 60,
                'cache_ttl_seconds' => 1800,
                'timeout_seconds' => 10,
                'last_status' => 'disabled',
                'compliance_notes' => 'Hanya metadata (tanpa gambar chapter). Nonaktif secara default hingga penggunaan disetujui sesuai Terms of Service AniList.',
                'config_json' => [
                    'metadata_only' => true,
                ],
            ]
        );
    }
}

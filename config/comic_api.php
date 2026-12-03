<?php

return [
    'user_agent' => env('COMIC_API_USER_AGENT', 'MangaVerse/1.0'),

    'http' => [
        'timeout' => (int) env('COMIC_API_DEFAULT_TIMEOUT', 10),
        'connect_timeout' => 5,
        'retry_times' => (int) env('COMIC_API_RETRY_TIMES', 2),
        'retry_sleep_ms' => (int) env('COMIC_API_RETRY_SLEEP_MS', 400),
    ],

    'allowed_image_hosts' => [
        'uploads.mangadex.org',
        'mangadex.org',
        's4.anilist.co',
        'anilist.co',
    ],

    'allowed_reader_host_suffixes' => [
        '.mangadex.network',
        'uploads.mangadex.org',
    ],

    'allowed_official_hosts' => [
        'mangadex.org',
        'anilist.co',
        'mangaplus.shueisha.co.jp',
        'www.viz.com',
        'kodansha.us',
        'www.webtoons.com',
        'tapas.io',
        'global.bookwalker.jp',
        'www.manga-up.com',
        'comikey.com',
    ],

    'providers' => [
        'mangadex' => [
            'name' => 'MangaDex',
            'base_url' => env('COMIC_API_MANGADEX_URL', 'https://api.mangadex.org'),
            'cover_base_url' => env('COMIC_API_MANGADEX_COVER_URL', 'https://uploads.mangadex.org'),
            'enabled' => (bool) env('COMIC_API_MANGADEX_ENABLED', true),
            'compliance_approved' => (bool) env('COMIC_API_MANGADEX_COMPLIANCE_APPROVED', true),
            'supports_reading' => true,
            'rate_limit_per_minute' => 240,
            'cache_ttl_seconds' => (int) env('COMIC_API_MANGADEX_CACHE_TTL', 900),
            'chapter_pages_cache_ttl' => 600,
        ],

        'anilist' => [
            'name' => 'AniList',
            'base_url' => env('COMIC_API_ANILIST_URL', 'https://graphql.anilist.co'),
            'enabled' => (bool) env('COMIC_API_ANILIST_ENABLED', false),
            'compliance_approved' => (bool) env('COMIC_API_ANILIST_COMPLIANCE_APPROVED', false),
            'supports_reading' => false,
            'rate_limit_per_minute' => 60,
            'cache_ttl_seconds' => (int) env('COMIC_API_ANILIST_CACHE_TTL', 1800),
        ],

        'local' => [
            'name' => 'Komik Lokal',
            'enabled' => true,
            'compliance_approved' => true,
            'supports_reading' => true,
            'rate_limit_per_minute' => 600,
            'cache_ttl_seconds' => 60,
        ],
    ],

    'pagination' => [
        'per_page' => 24,
        'max_per_page' => 40,
    ],
];

<?php

namespace Database\Seeders;

use App\Models\InternalGenre;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'MangaVerse', 'type' => 'string', 'description' => 'Nama platform yang tampil di header dan title.'],
            ['key' => 'site_tagline', 'value' => 'Katalog & Reader Manga, Manhwa, dan Manhua Terintegrasi API', 'type' => 'string', 'description' => 'Tagline pada hero section homepage.'],
            ['key' => 'catalog_per_page', 'value' => '24', 'type' => 'integer', 'description' => 'Jumlah komik per halaman di katalog.'],
            ['key' => 'allow_guest_reading', 'value' => 'true', 'type' => 'boolean', 'description' => 'Mengizinkan tamu membaca chapter publik yang diizinkan provider.'],
            ['key' => 'maintenance_banner', 'value' => '', 'type' => 'string', 'description' => 'Pesan pengumuman opsional di bagian atas situs.'],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(
                ['key' => $item['key']],
                [
                    'value' => $item['value'],
                    'type' => $item['type'],
                    'description' => $item['description'],
                ]
            );
        }

        $genres = [
            ['name' => 'Action', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Adventure', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Comedy', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Drama', 'is_featured' => true, 'sort_order' => 4],
            ['name' => 'Fantasy', 'is_featured' => true, 'sort_order' => 5],
            ['name' => 'Mystery', 'is_featured' => true, 'sort_order' => 6],
            ['name' => 'Romance', 'is_featured' => true, 'sort_order' => 7],
            ['name' => 'Sci-Fi', 'is_featured' => true, 'sort_order' => 8],
            ['name' => 'Slice of Life', 'is_featured' => false, 'sort_order' => 9],
            ['name' => 'Sports', 'is_featured' => false, 'sort_order' => 10],
            ['name' => 'Supernatural', 'is_featured' => true, 'sort_order' => 11],
            ['name' => 'Thriller', 'is_featured' => false, 'sort_order' => 12],
        ];

        foreach ($genres as $genre) {
            InternalGenre::updateOrCreate(
                ['slug' => Str::slug($genre['name'])],
                [
                    'name' => $genre['name'],
                    'is_featured' => $genre['is_featured'],
                    'is_active' => true,
                    'sort_order' => $genre['sort_order'],
                ]
            );
        }
    }
}

# Panduan Instalasi MangaVerse di Laragon (Windows)

1. Pastikan Laragon menjalankan **PHP 8.3+** dan **MySQL 8.0+**.
2. Buka Terminal Laragon di `C:\laragon\www` lalu buat kerangka Laravel 13 baru:
   ```bash
   composer create-project laravel/laravel mangaverse
   ```
3. Ekstrak seluruh isi **mangaverse-laravel13.zip** ke dalam `C:\laragon\www\mangaverse` (pilih **Replace/Timpa** file yang sama).
4. Masuk ke folder `C:\laragon\www\mangaverse` lalu jalankan:
   ```bash
   copy /Y .env.example .env
   php artisan key:generate
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS mangaverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm install
   npm run build
   ```
   *(Atau jalankan file `setup-laragon.bat` dari Terminal Laragon).*
5. Klik **Reload** di Laragon lalu buka `http://mangaverse.test`.

Akun Seeder Default:
- Admin: `admin@mangaverse.test` / `Admin12345!`
- Member: `member@mangaverse.test` / `Member12345!`

@echo off
echo === Setup MangaVerse di Laragon ===
if not exist .env (
    copy /Y .env.example .env
) else (
    findstr /C:"COMIC_API_MANGADEX_ENABLED" .env >nul 2>&1 || copy /Y .env.example .env
)
php artisan key:generate
mysql -u root -e "CREATE DATABASE IF NOT EXISTS mangaverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate:fresh --seed
php artisan storage:link
call npm install
call npm run build
echo === Selesai! Buka http://mangaverse.test di browser Anda ===
pause

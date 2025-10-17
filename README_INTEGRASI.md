# Integrasi Template ke Laravel (websiteInformatika)

Langkah-langkah sesuai instruksi UTS:

1) Buat proyek Laravel:
   ```bash
   composer create-project laravel/laravel websiteInformatika
   cd websiteInformatika
   ```

2) Salin `resources/views`:
   - Copy folder `resources/views` dari zip ini ke proyek Laravel Anda.

3) Salin assets ke `public/`:
   - Copy folder `assets` dari zip ini ke `public/assets` pada proyek Laravel.
   - Semua link lokal pada `<head>` telah diubah ke `{{ asset('assets/...') }}` di `resources/views/layout/head.blade.php`.

4) Tambah route di `routes/web.php`:
   ```php
<?php
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('pages.beranda'));
Route::get('/profil', fn() => view('pages.profil'));
Route::get('/pendidikan', fn() => view('pages.pendidikan'));
Route::get('/riset', fn() => view('pages.riset'));
Route::get('/mahasiswa', fn() => view('pages.mahasiswa'));
Route::get('/berita', fn() => view('pages.berita'));
Route::get('/lainnya', fn() => view('pages.lainnya'));

   ```

5) Jalankan server publik:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

6) Commit & push ke GitHub (opsional):
   ```bash
   git init
   git add .
   git commit -m "UTS - Website Informatika (inject template Black & White)"
   git branch -M main
   git remote add origin https://github.com/USERNAME/websiteInformatika.git
   git push -u origin main
   ```
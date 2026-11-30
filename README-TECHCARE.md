# TechCare — Laravel 12 MVP

Source overlay lengkap untuk fitur TechCare. BUKAN instalasi Laravel mandiri: buat proyek Laravel 12 kosong dengan Composer, lalu salin seluruh isi ZIP ke root proyek tersebut. Tidak ada vendor, .env, atau database pribadi di ZIP.

## Windows CMD

```bat
php -v
composer -V
cd /d C:\xampp2\htdocs
composer create-project laravel/laravel techcare "^12.0"
cd techcare
code .
```

Gunakan folder XAMPP yang benar di komputer Anda. PHP 8.2+ diperlukan. Ekstrak ZIP lalu salin folder app, config, database, public, resources, routes, tests dan file README ke folder techcare. Izinkan replace file yang sama pada proyek baru (jangan pada SmartDorm).

Pastikan .env yang dihasilkan Composer ada. Edit baris yang sudah ada menjadi berikut; jangan mengganti APP_KEY yang sudah dihasilkan.

```dotenv
APP_NAME=TechCare
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
TECHCARE_AI_ENABLED=false
TECHCARE_AI_MODEL=gemma3:1b
```

Hapus atau komentari DB_DATABASE jika menunjuk database lama. Bila file database belum ada, CMD:

```bat
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan key:generate
php artisan optimize:clear
php artisan migrate --seed
php artisan techcare:admin
php artisan serve --host=127.0.0.1 --port=8000
```

Masukkan email admin yang Anda pilih sendiri dan password unik (minimal 10 karakter). Jangan memakai password asli dari akun lain. Akses http://127.0.0.1:8000. Daftar akun mahasiswa dari halaman /register. Untuk berganti akun, logout dahulu. Admin membuat/mengubah/menonaktifkan layanan, memperbarui status pesanan dan melihat daftar pelanggan. Tidak ada pembayaran online, upload berkas, atau WhatsApp API pada MVP ini.

## AI lokal

Unduh Ollama resmi: https://ollama.com/download/windows. Buka aplikasi Ollama, kemudian CMD kedua:

```bat
ollama --version
ollama pull gemma3:1b
ollama list
```

Jika Ollama belum berjalan, gunakan `ollama serve` pada terminal terpisah. Ubah TECHCARE_AI_ENABLED=true di .env, jalankan `php artisan optimize:clear`, restart artisan serve, lalu buka /assistant. Model melakukan klasifikasi keluhan; harga dan jawaban diambil dari katalog, bukan dikarang model. Model 1B mungkin salah; teknisi tetap harus memverifikasi. Jika tidak tersedia, mode bot aturan diberi label jelas. Chat tidak menyimpan pesan ke database; jangan masukkan informasi sensitif. Jangan membuka port Ollama ke internet.

## Uji

`php artisan route:list` dan `php artisan test`. Pengujian fitur menggunakan database tes bawaan Laravel (periksa phpunit.xml: DB_CONNECTION=sqlite, DB_DATABASE=:memory:). Jangan menjalankan RefreshDatabase pada database yang berisi data penting. Tes AI memakai HTTP mock, bukan menjalankan Ollama sungguhan. Lakukan tes manual untuk AI lokal dan catat label mode yang tampil.

1. Register, login, logout mahasiswa.
2. Konsultasi laptop lemot, klik rekomendasi, buat booking.
3. Logout; login admin, ubah status pending → confirmed → in_progress → completed.
4. Login kembali sebagai mahasiswa, periksa riwayat.
5. Uji akun mahasiswa tidak dapat membuka /admin.
6. Uji AI lokal dan matikan Ollama untuk memeriksa fallback.

## Catatan project UTS

Harga seed adalah asumsi contoh, bukan hasil survei. Tidak ada data wawancara atau hasil validasi asli di paket. Dokumentasikan hasil pengujian dan wawancara nyata serta penggunaan AI sebagai alat bantu sesuai instruksi UTS. Paket untuk demo lokal, belum siap produksi publik (perlu email verification, reset password, audit, kebijakan privasi, HTTPS, backup dan pengujian keamanan).

## Dokumentasi
- Laravel 12: https://laravel.com/docs/12.x/installation
- Ollama: https://ollama.com/library/gemma3:1b

# Portofolio Dimas Nur Septiyanto

Laravel 13. Tanpa database dan tanpa npm.

## Yang perlu dipasang
- PHP 8.3 sampai 8.6 (disarankan versi terbaru), ekstensi mbstring, xml, curl, fileinfo
- Composer 2
- VS Code

## Menjalankan
Buka folder ini di VS Code, lalu di Terminal:

    composer setup
    php artisan serve

Buka http://localhost:8000. `composer setup` butuh internet (mengunduh Laravel).

## Mengubah isi
Semua teks ada di `config/portfolio.php`.

## File yang masih perlu ditambahkan (public/images)
| Nama file | Isi |
|---|---|
| foto.jpg | Foto diri, tampak depan, rasio 4:3 |
| proyek-ecounseling.png | Screenshot E-Counseling, rasio 16:10 |
| proyek-sekawan.png | Screenshot Sekawan Outdoor, rasio 16:10 |

Kotak "belum ada" hanya muncul saat `APP_ENV=local`.
Jangan tampilkan data asli siswa di screenshot; pakai data contoh.

Link demo dan repo: isi `demo` dan `repo` di `config/portfolio.php`.

## Privasi
- PDF di `public/files` memuat nomor HP dan bisa diunduh siapa saja. Ganti dengan versi tanpa nomor bila perlu.
- Tombol WhatsApp mati secara bawaan. Aktifkan dengan `PORTFOLIO_WHATSAPP=62812xxxxxxx` di `.env`.

## Sebelum online
Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=` alamat domain, dan arahkan document root ke folder `public`.

# GayoRasa – Eksplorasi Kuliner dan Warisan Budaya Gayo

Project Laravel 12 lengkap (kecuali folder `vendor`, yang dibuat oleh Composer).

## Kebutuhan
PHP 8.2+, Composer, MySQL (XAMPP/Laragon juga bisa).

## Menjalankan
```bash
cd gayorasa
composer install
cp .env.example .env          # Windows: copy .env.example .env
# buat database kosong bernama "gayorasa" di MySQL, sesuaikan DB_USERNAME / DB_PASSWORD di .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
- Situs: http://localhost:8000
- Admin: http://localhost:8000/admin  (admin@gayorasa.test / Gayo@12345, segera ganti)

Tidak perlu `npm`: Tailwind dimuat lewat CDN. Foto ilustrasi lokal tersedia untuk konten contoh dan ditandai di halaman; foto yang diunggah lewat panel admin akan ditampilkan sebagai gantinya. Slider hero otomatis memakai hingga lima foto konten yang ditampilkan di beranda.

Rancangan ERD, UML, DFD, dan panduan Figma ada di `DOKUMENTASI.md`.

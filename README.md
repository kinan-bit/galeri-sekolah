# Galeri Sekolah Kinan

Website dokumentasi foto dan video kegiatan sekolah. Dibangun dengan **Laravel 13**, **Inertia.js 3**, **Vue 3**, **TypeScript**, dan **Tailwind CSS 4**.

Halaman publik menampilkan beranda, galeri foto dengan filter, album, video YouTube, profil sekolah, dan kontak. Panel admin menyediakan CRUD album/foto/kategori/video serta unggah banyak foto sekaligus dengan kompresi dan thumbnail otomatis.

## Fitur utama

- Beranda: hero, foto unggulan, album terbaru, video, statistik foto/album/video.
- Galeri foto: filter kategori, tahun, pencarian, pagination, lazy loading.
- Album: daftar album dengan cover, tanggal, jumlah foto; detail album dengan lightbox (next/prev, keyboard, unduh).
- Video: embed YouTube (mode privasi), modal pemutar, tautan kanal YouTube.
- Tentang & Kontak: profil, visi/misi, fasilitas, alamat, telepon, email, peta, media sosial.
- Panel admin: dashboard statistik, CRUD album/foto/kategori/video, cover album, foto unggulan.
- Upload banyak foto (drag & drop, maks. 20 file sekaligus), validasi JPG/PNG/WebP maks. 5 MB, resize otomatis ke WebP, dan thumbnail.
- SEO dasar: title/description per halaman, alt text gambar, Open Graph untuk album.
- Desain mobile-first, dark mode mengikuti preferensi sistem, animasi halus yang menghormati `prefers-reduced-motion`.

## Persyaratan

- PHP 8.3+ dengan ekstensi `gd` dan `fileinfo`
- Composer 2
- Node.js 20+ dan npm
- SQLite (default) atau MySQL/PostgreSQL

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed   # sekaligus mengimpor 91 foto & 12 video resmi (butuh internet)
php artisan storage:link
npm install
npm run build
```

Jalankan server:

```bash
php artisan serve
```

Atau jalankan semuanya sekaligus (server, Vite, queue, log):

```bash
composer dev
```

### Akun admin contoh

Dibuat oleh seeder:

| Email                | Password   |
| -------------------- | ---------- |
| `admin@sekolah.test` | `password` |

Login melalui `/login`. Admin otomatis diarahkan ke `/admin`; pengguna biasa tetap ke `/dashboard`.

> Ganti password akun admin setelah instalasi. `php artisan migrate:fresh --seed` menghapus seluruh data dan mengimpor ulang dokumentasi resmi.

## Konfigurasi identitas sekolah

Semua identitas ada di `.env` dan dibaca melalui `config/school.php`:

```dotenv
SCHOOL_NAME="SMK TI Dwiguna"
SCHOOL_SHORT_NAME="SMK TI Dwiguna"
SCHOOL_TAGLINE="Simple, Smart, Success & Bertaqwa"
SCHOOL_ADDRESS="Jl. Raya Citayam, Gg. H. Dul No. 100, Cipayung"
SCHOOL_CITY="Kota Depok, Jawa Barat 16444"
SCHOOL_PHONE="(021) 22762733"
SCHOOL_EMAIL=smk.dwiguna@gmail.com
SCHOOL_MAPS_EMBED_URL="https://www.google.com/maps?q=SMK+TI+Dwiguna+Depok&output=embed"
SCHOOL_INSTAGRAM=https://www.instagram.com/smktidwiguna
SCHOOL_FACEBOOK=https://www.facebook.com/smk405
SCHOOL_YOUTUBE=https://www.youtube.com/@smkdwiguna
```

Warna utama diatur di `resources/css/app.css` (`--primary`, `--brand-gold`). Logo sekolah tersedia di `public/images/logo-smk-ti-dwiguna-512.png` dan dipakai melalui `resources/js/components/public/SchoolLogo.vue`; favicon memakai versi 64 px.

## Konten dokumentasi

Galeri berisi dokumentasi resmi SMK TI Dwiguna: **11 album, 91 foto, dan 12 video** (MPLS, LDKS, Hari Pahlawan, TKA, Maulid, Qurban, PIK-R, serta praktik MPLB/PPLG/TBSM/TKRO). Sumber foto dan video: [situs resmi](https://smkdwiguna.sch.id/galeri/) dan [YouTube SMK TI Dwiguna](https://www.youtube.com/@smkdwiguna). Gunakan konten ini atas izin sekolah dan cantumkan kredit **Media Center DG-BI**.

Impor ulang hanya konten dokumentasi (tanpa menghapus album buatan admin):

```bash
php artisan db:seed --class=DwigunaContentSeeder
```

Daftar URL sumber tersimpan di `database/seeders/data/dwiguna-gallery.json`. Proses ini mengunduh gambar, mengompresinya ke WebP, dan membuat thumbnail; pastikan `php artisan storage:link` sudah dijalankan.

### Menggunakan MySQL

Ubah `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=galeri_sekolah
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan `php artisan migrate --seed`.

## Struktur proyek

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php          # beranda
│   │   ├── GalleryController.php       # galeri + filter
│   │   ├── AlbumController.php         # album publik
│   │   ├── VideoController.php         # video publik
│   │   ├── PageController.php          # tentang & kontak
│   │   └── Admin/                      # dashboard, album, foto, kategori, video
│   ├── Middleware/EnsureUserIsAdmin.php
│   └── Requests/Admin/                 # validasi form admin
├── Models/
│   ├── Album.php  Category.php  Photo.php  Video.php  User.php
└── Services/ImageUploadService.php     # resize, kompresi WebP, thumbnail

config/school.php                        # identitas sekolah
database/
├── migrations/                          # users, categories, albums, photos, videos
└── seeders/                             # admin + impor dokumentasi resmi Dwiguna
resources/js/
├── components/public/                   # kartu foto/album, lightbox, pagination, logo
├── components/admin/                    # form album, uploader drag & drop, form video
├── layouts/PublicLayout.vue             # header/footer publik
├── layouts/AdminLayout.vue              # sidebar admin
└── pages/
    ├── Home.vue  About.vue  Contact.vue
    ├── gallery/Index.vue
    ├── albums/Index.vue  albums/Show.vue
    ├── videos/Index.vue
    └── admin/…                          # semua halaman panel
routes/
├── web.php                              # route publik
├── admin.php                            # route admin (auth + admin)
└── settings.php                         # pengaturan akun starter kit
```

## Skema database

- `users`: ditambah kolom `is_admin` (boolean).
- `categories`: `name`, `slug`, `description`.
- `albums`: `category_id`, `title`, `slug`, `description`, `event_date`, `cover_photo_id`, `is_featured`.
- `photos`: `album_id`, `title`, `caption`, `alt_text`, `file_path`, `thumb_path`, `width`, `height`, `file_size`, `is_featured`.
- `videos`: `title`, `youtube_url`, `youtube_id`, `description`, `published_at`, `is_featured`.

File foto disimpan di `storage/app/public/gallery/…` dan diakses melalui `public/storage` (jalankan `php artisan storage:link`).

## Keamanan & validasi

- CSRF otomatis melalui Inertia/Laravel.
- Route admin dilindungi middleware `auth`, `verified`, dan `admin`; setiap FormRequest juga memeriksa `is_admin`.
- Validasi upload: hanya `jpg/jpeg/png/webp`, maksimal 5 MB, maksimal 20 file per unggahan, nama unik UUID.
- Input dibatasi panjangnya dan di-escape oleh Vue; tidak ada HTML mentah dari pengguna.
- Video hanya menerima URL YouTube yang valid (ID 11 karakter).
- Hapus foto/album juga menghapus file asli dan thumbnail dari storage.

## Perintah berguna

```bash
php artisan test                 # 46 tes
php artisan db:seed --class=DwigunaContentSeeder  # impor/refresh konten resmi
npm run types:check              # vue-tsc
npm run check                    # format + lint (vite-plus)
npm run build                    # build produksi + generate Wayfinder
vendor/bin/pint                  # format PHP
vendor/bin/phpstan analyse --memory-limit=1G
```

## Saran pengembangan lanjutan

1. **Komentar & like** pada foto/album dengan moderasi komentar.
2. **Watermark otomatis** logo sekolah saat upload (GD/Imagick).
3. **Multi-admin & hak akses** (editor hanya boleh unggah, super admin kelola pengguna).
4. **Album privat** atau tautan berbagi khusus orang tua.
5. **Pencarian lanjutan** (tag, wajah, rentang tanggal) dan infinite scroll.
6. **Optimasi gambar responsif** (`srcset`) serta konversi AVIF.
7. **Notifikasi email** saat album baru dipublikasikan.
8. **Integrasi media sosial** untuk berbagi album otomatis.
9. **Sitemap & structured data** (schema.org ImageGallery) untuk SEO lebih baik.
10. **Panel analitik** kunjungan dan foto paling populer.

## Lisensi

Kode aplikasi dibangun di atas Laravel starter kit (MIT). Silakan sesuaikan untuk kebutuhan sekolah.

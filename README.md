# SeakuNovel

Portal membaca dan menulis novel daring berbahasa Indonesia: jelajahi novel, baca bab, beri komentar dan apresiasi, ikuti penulis, simpan ke perpustakaan, dan terbitkan karya lewat Studio.

## Stack

- PHP + Laravel (Blade, Eloquent, session & cache database)
- SQLite secara bawaan (`.env` contoh memakai SQLite)
- Tailwind CSS via Vite

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
# Atur DB_CONNECTION=sqlite di .env, lalu buat berkas sqlite bila belum ada:
#   (Windows PowerShell) New-Item -ItemType File database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000` (dialihkan ke halaman login).

## Akun Demo (setelah seed)

| Peran | Email / ID | Kata sandi |
|---|---|---|
| Pembaca demo | `pembaca.setia@seakunovel.id` | `seakunovel2026` |
| Penulis Alya | `alya@seakunovel.id` | `password123` |
| Penulis Bagas | `bagas@seakunovel.id` | `password123` |
| Administrator | `admin@seakunovel.id` | `admin12345` |

Tombol login demo hanya aktif di lingkungan `local`. Login juga menerima `member_code` (misalnya `19260842`) sebagai ganti email, dengan captcha server-side.

## Route Utama

| Method | URI | Nama | Keterangan |
|---|---|---|---|
| GET | `/` | — | Alih ke login |
| GET/POST | `/login`, `/register`, `/demo-login` | `login`, `login.submit`, `register.submit`, `login.demo` | Tamu; throttle berlaku |
| POST | `/captcha/refresh` | `captcha.refresh` | Target captcha baru (JSON) |
| POST | `/logout` | `logout` | Keluar |
| GET | `/explore`, `/ranking` | `explore`, `ranking` | Katalog & peringkat |
| GET | `/novels/{novel:slug}` | `novels.show` | Detail novel |
| GET | `/novels/{novel:slug}/read/{chapterNumber?}` | `novels.read` | Baca bab (404 bila bab tidak ada) |
| POST | `/novels/{novel:slug}/chapters/{chapter}/comments` | `chapters.comments.store` | Komentar |
| POST | `/chapters/{chapter}/appreciate` | `chapters.appreciate` | Toggle apresiasi bab |
| POST | `/authors/{author}/follow` | `authors.follow` | Toggle mengikuti penulis |
| GET / POST | `/library`, `/library/{novel}/toggle` | `library`, `library.toggle` | Perpustakaan pribadi |
| GET / POST | `/studio`, `/studio/novels`, `/studio/novels/{novel}/chapters` | `studio.create`, `studio.store`, `studio.chapters.store` | Studio penulis |
| POST | `/studio/novels/{novel}/cover` | `studio.novels.cover` | Unggah/ganti sampul novel |
| POST | `/studio/request-writer` | `studio.request-writer` | Ajukan diri menjadi penulis (throttle 5/menit) |

Sampul unggahan (JPG/JPEG/PNG/WebP, maks 2 MB) disimpan di `public/images/covers/users/` dan disajikan lewat aksesori `cover_url` pada model `Novel` (fallback foto genre statis bila belum ada unggahan).
| GET / PUT | `/settings` | `settings`, `settings.update` | Profil |
| GET/POST/PUT/DELETE | `/admin`, `/admin/users`, `/admin/users/{user}/role`, `/admin/comments`, `/admin/novels`, `/admin/novels/{novel}/edit`, `/admin/chapters/{chapter}/edit` | `admin.dashboard`, `admin.users`, `admin.users.role`, `admin.users.destroy`, `admin.comments`, `admin.comments.destroy`, `admin.novels`, `admin.novels.edit`, `admin.novels.update`, `admin.novels.destroy`, `admin.chapters.edit`, `admin.chapters.update`, `admin.chapters.destroy` | Panel admin (khusus role `admin`) |
| GET / POST | `/admin/writer-requests`, `/admin/writer-requests/{writerRequest}/approve`, `/admin/writer-requests/{writerRequest}/reject` | `admin.writer-requests`, `admin.writer-requests.approve`, `admin.writer-requests.reject` | Tinjau pengajuan penulis (khusus `admin`) |

Alur pengajuan penulis: pembaca biasa yang membuka `/studio` diarahkan ke formulir pengajuan (`studio.request`, opsional pesan maks 500 karakter) dan hanya bisa menerbitkan setelah disetujui; pengajuan disimpan di `writer_requests` (satu per pengguna, status `pending`/`approved`/`rejected`). Admin meninjau daftar pengajuan di `/admin/writer-requests` (filter `?status=`) lalu menyetujui (role pengguna menjadi `writer`) atau menolak (role tidak berubah). Role `writer` dan `admin` sama-sama dapat memakai Studio; Alya & Bagas seed sebagai `writer`.

## Pengujian

```bash
php artisan test
```

# Akun Login SeakuNovel

Login di halaman `/login`. Tidak ada captcha — isi email + password, klik **Masuk**.

| Akun | Email | Password | Peran |
|---|---|---|---|
| Admin | `admin@seakunovel.id` | `admin12345` | Panel Admin: statistik, kelola pengguna/novel/bab/komentar, setujui pengajuan penulis |
| Demo | `pembaca.setia@seakunovel.id` | `seakunovel2026` | Pembaca. Bisa juga klik tombol **Masuk Cepat (Akun Demo)**, tidak perlu isi form |
| Alya Maharani | `alya@seakunovel.id` | `password123` | Penulis (sudah disetujui) |
| Bagas Adiwangsa | `bagas@seakunovel.id` | `password123` | Penulis (sudah disetujui) |

## Jalankan server

Di folder proyek `seakunovel`:

```
php artisan serve
```

Lalu buka `http://127.0.0.1:8000/login`.

## Data ter-reset?

Akun di atas dibuat oleh seeder. Bila database kosong / akun tidak bisa login,
jalankan ulang:

```
php artisan migrate:fresh --seed
```

Perhatian: perintah itu menghapus semua data dan mengembalikan ke keadaan awal
(15 novel contoh, akun di atas). Pengajuan penulis yang tertunda juga terhapus.

## Alur demo presentasi (pengajuan penulis)

1. Login sebagai akun **Demo** → buka menu **Studio Penulis** → tampil halaman
   "Menjadi Penulis" → isi alasan → **Ajukan sebagai Penulis**.
2. Login sebagai **Admin** → sidebar **Panel Admin → Pengajuan Penulis** →
   **Setujui**.
3. Kembali ke akun Demo → buka **Studio Penulis** → form terbit novel sudah terbuka.

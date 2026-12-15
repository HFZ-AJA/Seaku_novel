# Panduan Presentasi SeakuNovel — Peta Fitur & Jawaban Cepat

Dokumen ini pegangan kamu saat presentasi: di mana letak setiap fitur, urutan demo yang enak, dan jawaban atas pertanyaan dosen yang paling mungkin muncul.

**Jalankan dulu:** di folder `seakunovel` jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000/login`. Akun lengkap ada di `AKUN_LOGIN.md`. Bila data berubah karena percobaan, kembalikan ke keadaan awal dengan `php artisan migrate:fresh --seed`.

## 1. Gambaran aplikasi (kalimat pembuka presentasi)

> SeakuNovel adalah platform baca-tulis novel online berbasis web: pembaca menjelajahi katalog, membaca bab dengan tampilan yang bisa diatur, menyimpan bacaan ke perpustakaan pribadi, berkomentar, dan mengikuti penulis. Pengguna yang ingin menulis harus mengajukan izin dulu dan disetujui admin. Admin mengelola seluruh data lewat panel admin.

- Stack: Laravel 11 (PHP), Blade + Tailwind CSS (CDN) + Alpine.js, database SQLite (file lokal), server Laragon.
- Bahasa antarmuka: Bahasa Indonesia.
- Desain mengikuti referensi Stitch ("SeakuNovel Reader View Experience") — sebut ini bila dosen bertanya soal tampilan.

## 2. Peta fitur per halaman (di mana letaknya)

Menu utama ada di **sidebar kiri** (di HP: ikon menu di kiri atas): **Beranda, Perpustakaan, Studio Penulis, Peringkat, Pengaturan**. Di bawahnya ada kartu streak membaca dan tombol keluar (logout) — logout selalu terlihat, termasuk di mobile.

### 2.1 Halaman Login (`/login`)
- Dua tab: **Masuk** dan **Daftar**. Panel kiri berisi branding + foto rak buku.
- Login bisa pakai **email** atau **ID Anggota** (member_code, format `1926xxxxxx`) — sebut ini, ini fitur khas di PRD.
- Tombol **Masuk Cepat (Akun Demo)**: form terpisah, sekali klik langsung masuk sebagai pembaca demo. Ini tombol untuk demo live.
- Password tersembunyi bisa ditampilkan (ikon mata), ada loading state saat submit, error validasi tampil per field.
- Register: nama, email, password (minimal 8 karakter). Server membuatkan member_code unik otomatis.
- Belum login membuka `/` akan diarahkan ke `/login` (302).

### 2.2 Beranda / Jelajah (`/explore`, menu "Beranda")
- **Hero featured** di atas: novel unggulan + progres baca kamu bila novel itu pernah kamu baca.
- **Pencarian**: kotak cari di header atas (judul/penulis). **Filter genre**: pill di atas grid — Semua, Fantasi, Romansa, Sci-Fi, Misteri, Slice of Life.
- **Kartu novel**: sampul, judul, penulis, genre, jumlah bab, rating, pembaca. Dua tombol: **Baca Sekarang** dan **+ Perpustakaan** (berubah jadi "✓ Tersimpan" bila sudah disimpan).
- "Baca Sekarang" cerdas: bila kamu sudah menyimpan & membaca novel itu, tombolnya mengarah ke **bab terakhir yang dibaca**, bukan bab 1.
- Pagination 9 novel per halaman.

### 2.3 Detail Novel (`/novels/{slug}`, klik kartu novel)
- Hero besar: sampul, judul, penulis, genre, sinopsis, statistik (bab/pembaca/rating).
- Tombol **Ikuti Penulis / Mengikuti** (tersimpan sungguhan, ada jumlah pengikut) dan **Mulai/Lanjutkan Membaca**.
- **Daftar bab** lengkap dengan status: centang hijau = sudah dibaca, ikon play = sedang dibaca, lingkaran kosong = belum. Tiap bab ada estimasi "±N mnt baca".
- **Novel Terkait**: 4 novel se-genre di bawah.

### 2.4 Halaman Baca (`/novels/{slug}/read/{bab}`)
- Panel **Tampilan Baca** (ikon pengaturan di bar baca): tema **Terang / Sepia / Gelap**, ukuran font **A− / A+**, jarak baris. Pengaturan ini **tersimpan di browser** (localStorage) — ganti bab tidak reset.
- **Dropdown bab** di atas untuk loncat bab (bab aktif ditandai).
- Ikon hati = simpan ke perpustakaan; bintang = **Beri Apresiasi** (tersimpan, ada hitungannya).
- Format tulisan penulis: `**tebal**`, `*miring*`, baris diawali `>` jadi kutipan — ter-render aman (teks lain tetap di-escape).
- **Komentar** di bawah: tulis komentar (terbaru di atas), terhitung per bab, ada pagination 15 komentar/halaman.
- Progres perpustakaan otomatis terbarui saat kamu membaca bab ("Bab terakhir" + persen).

### 2.5 Perpustakaan (`/library`, menu "Perpustakaan")
- Semua novel yang kamu simpan, dengan **bar progres %** dan tombol **Lanjut Baca** (ke bab terakhir dibaca).
- Tombol **Hapus** memakai dialog konfirmasi ("Hapus? Ya/Batal") supaya tidak salah sentuh.
- Tab navigasi bisa digerakkan keyboard (panah kiri/kanan).

### 2.6 Peringkat (`/ranking`, menu "Peringkat")
- 10 novel terpopuler berdasarkan jumlah pembaca (`views_count`).
- Angka pembaca dihitung sekali per pengguna per novel per 6 jam (pakai cache) — jadi tidak bisa dimanipulasi dengan refresh berulang. Ini poin_plus bila dosen tanya soal ranking.

### 2.7 Studio Penulis (`/studio`, menu "Studio Penulis") — khusus penulis
Halaman ini punya dua rupa:
- **Pembaca biasa**: melihat halaman **"Menjadi Penulis"** — penjelasan + form pengajuan (alasan opsional). Setelah mengajukan, tampil status **"Pengajuan Menunggu Persetujuan"**. Menulis adalah aksi yang dijaga server: POST terbit dari akun yang belum disetujui ditolak (403).
- **Penulis yang disetujui / admin**: form terbit novel baru:
  - Judul, genre (5 pilihan tetap — divalidasi server dengan `in:`), sinopsis, judul bab 1, isi bab 1.
  - **Unggah sampul**: klik area dropzone, JPG/PNG/WebP maks 2 MB. Boleh dikosongkan → sampul otomatis dari foto genre.
  - **Toolbar** Bold/Italic/Kutipan berfungsi membungkus teks yang diseleksi.
  - **Autosave draf** ke browser: isi form tersimpan otomatis (badge "Draf tersimpan otomatis") dan pulih bila halaman dimuat ulang.
  - Novel baru langsung tampil di katalog Beranda.
  - Di bawah: **Karya Saya** — tiap kartu ada form **Tambah Bab**, form **Ganti Sampul**, dan sampulnya.
- Jadi role itu tiga: `user` (pembaca) → `writer` (disetujui) → `admin`. Semua dicek middleware/kontroler, bukan hanya tampilan.

### 2.8 Pengaturan (`/settings`, menu "Pengaturan")
- Ubah nama, email, bio. Email harus unik (tidak bisa meniru akun lain).
- Yang **belum ada** (sebut jujur bila ditanya): ganti password, foto profil (avatar inisial), hapus akun.

### 2.9 Panel Admin (menu sidebar "Panel Admin" — hanya terlihat oleh admin)
- **Dashboard** (`/admin`): 5 kartu statistik (pengguna, novel, bab, komentar, total pembaca) + novel terpopuler + pengguna terbaru + komentar terbaru. Bila ada pengajuan penulis pending, muncul banner pengingat.
- **Pengguna** (`/admin/users`): cari pengguna, lihat role & jumlah novel, **Jadikan Admin/Jadikan User**, **Hapus pengguna** (semua karya/komentarnya ikut terhapus). Akun sendiri dan admin terakhir tidak bisa diubah/dihapus.
- **Novel** (`/admin/novels`): cari/filter genre; **Edit** = ubah judul, genre, sinopsis, jumlah pembaca, rating, dan **ganti sampul** (slug tidak berubah supaya link lama tetap jalan); **Hapus** novel beserta bab & komentarnya.
- **Edit Bab**: dari halaman edit novel — ubah judul/isi bab atau hapus bab.
- **Komentar** (`/admin/comments`): moderasi — hapus komentar yang tidak pantas, lengkap dengan konteks novel & babnya.
- **Pengajuan Penulis** (`/admin/writer-requests`): daftar pengajuan (bisa difilter status), **Setujui** (akun jadi penulis) / **Tolak** (dengan konfirmasi; pengguna bisa mengajukan lagi).

## 3. Sampul novel — dari mana gambarnya?

- Bila penulis/admin mengunggah sampul, file itu yang tampil di semua tempat (Beranda, detail, perpustakaan, peringkat, studio, panel admin). File tersimpan di `public/images/covers/users/`.
- Bila tidak diunggah, tampil foto genre default dari Wikimedia Commons (bebas lisensi): Fantasi = Kastil Neuschwanstein, Romansa = pelabuhan senja, Sci-Fi = Bumi dari ISS, Misteri = mercusuar badai, Slice of Life = kafe trotoar. File di `public/images/covers/`.
- Di atas foto selalu ada gradasi genre + efek tulang buku + judul, supaya teks tetap terbaca.

## 4. Data contoh (untuk demo — tidak perlu dijelaskan panjang)

- 4 akun (lihat `AKUN_LOGIN.md`): 1 admin, 2 penulis, 1 pembaca demo.
- 15 novel (3 per genre), masing-masing 5 bab berisi cerita utuh Bahasa Indonesia = 75 bab, 14 komentar diskusi, perpustakaan demo berisi 3 novel dengan progres 100%/60%/20%.
- Unggulan presentasi: "Sang Penjaga Arsip Langit" (Fantasi) — bab 1 paling panjang; "Hotel Tanpa Lantai Tujuh" (Misteri) dan "Orbit Terakhir Nusantara-1" (Sci-Fi) juga bagus untuk dibaca live.
- Reset total kapan pun: `php artisan migrate:fresh --seed` (menghapus data percobaan, mengembalikan keadaan di atas).

## 5. Urutan demo yang disarankan (±10 menit)

1. **Login demo** — klik "Masuk Cepat (Akun Demo)". Cerita: pembaca.
2. **Beranda** — tunjukkan hero, filter genre (klik Misteri), cari judul di header. Klik "+ Perpustakaan" pada satu novel → berubah "✓ Tersimpan".
3. **Baca novel** — buka "Sang Penjaga Arsip Langit" bab 1: ganti tema ke Sepia lalu Gelap, perbesar font, loncat bab lewat dropdown, kasih komentar, klik apresiasi bintang. Pergi ke Perpustakaan: progresnya sudah bergerak.
4. **Peringkat** — tunjukkan top 10.
5. **Jadi penulis (alur izin)** — masih sebagai demo: buka Studio Penulis → halaman pengajuan → kirim pengajuan dengan alasan singkat. (Di sinilah poin "fitur tidak bisa diakses sembarang pengguna".)
6. **Persetujuan admin** — logout, login admin → banner di Dashboard → Panel Admin → Pengajuan Penulis → **Setujui**. Melihat juga menu Pengguna/Novel/Komentar sebentar.
7. **Terbit karya** — login balik sebagai demo (sekarang sudah penulis): Studio → terbitkan novel baru dengan sampul unggahan (siapkan 1 file JPG) → tunjukkan novel barunya muncul di Beranda dengan sampul itu. Tambah bab kedua dari kartu Karya Saya.
8. **Penutup**: kartu streak di sidebar (hari beruntun membaca terhitung dari aktivitas asli), Pengaturan profil.

Tips: siapkan 1 foto contoh di Desktop untuk langkah 7. Hard refresh `Ctrl+F5` bila gambar lama masih terlihat.

## 6. Tanya-jawab antisipasi dosen

**"Bagaimana keamanan login?"**
Password di-hash bcrypt via fitur Laravel (`hashed` cast). Login bisa pakai email atau ID anggota; pesan error sengaja generik (tidak membocorkan akun mana yang terdaftar). Session di-regenerate setiap login/logout (anti session fixation). Semua form POST memakai token CSRF. Route sensitif dibatasi throttle (login 10×/menit, register & demo 5×/menit, komentar/studio 10×/menit). Kolom `role` tidak bisa diisi dari form registrasi (mass-assignment ditutup).

**"Bagaimana pembagian aksesnya?"**
Tiga role: pembaca, penulis, admin. Studio diblokir server (403) untuk yang belum disetujui — bukan sekadar disembunyikan. Panel admin dilindungi middleware khusus (non-admin → 403, tamu → redirect login). Penulis hanya bisa menambah bab/mengganti sampul karyanya sendiri (cek kepemilikan). Admin terakhir & akun sendiri tidak bisa dihapus/diturunkan rolenya.

**"Data tersimpan di mana? Apa basis datanya?"**
SQLite (file lokal) untuk demo — migrasi Laravel membuatnya portabel; struktur tabelnya relasional: users, novels, chapters, comments, libraries (pivot progres), follows, appreciations, writer_requests. Pindah ke MySQL cukup ganti `.env`.

**"Fitur apa yang paling menonjol secara teknis?"**
(a) Alur persetujuan penulis end-to-end (request → review admin → role berubah → akses terbuka). (b) Progres baca persisten: pivot perpustakaan menyimpan bab terakhir + persen, dipakai tombol "Lanjut Baca" dan status bab di detail. (c) Sampul unggahan dengan fallback otomatis per genre (accessor `cover_url`). (d) Anti-manipulasi ranking: views dihitung sekali per pengguna per 6 jam via cache. (e) Tema/font reader persisten di browser. (f) Desain mengikuti referensi Stitch per halaman.

**"Apa yang belum dikerjakan / keterbatasannya?"** (jawab jujur, ini poin plus)
Belum ada: ganti password di Pengaturan, edit novel oleh penulis sendiri (saat ini edit novel penuh di Panel Admin; penulis bisa tambah bab + ganti sampul), notifikasi real-time, pembayaran/premium, aplikasi mobile (web responsif dulu). Komentar tidak bisa diedit/dihapus pemiliknya (admin yang memoderasi). Tema reader tersimpan per browser/perangkat, belum per akun.

**"Streak membaca itu dari mana?"**
Dihitung server dari tanggal unik aktivitas (pembaruan progres perpustakaan + komentar), dihitung mundur dari hari ini/kemarin — bukan angka hiasan.

**"Kenapa ada tombol Masuk Cepat demo?"**
Untuk keperluan evaluasi/demo: evaluator langsung masuk tanpa registrasi. Di luar demo, tombol itu bisa dimatikan lewat env — sebut hanya bila ditanya.

**"Struktur kodenya bagaimana?"**
Pola Laravel standar: route di `routes/web.php`, controller per domain (Auth, Novel, Chapter, Library, Writer, Profile, Admin\*), model Eloquent dengan relasi, view Blade di `resources/views`, 38 route terdaftar. Ada test otomatis: `php artisan test` → 17 test hijau (auth tanpa bypass, komentar mismatch 404, genre whitelist, unggah sampul + ownership, alur persetujuan penulis, otorisasi admin).

## 7. Di mana semua file penting?

| Kebutuhan | Lokasi |
|---|---|
| Akun & password | `AKUN_LOGIN.md` |
| Panduan ini | `PANDUAN_PRESENTASI.md` |
| Daftar route | `php artisan route:list` |
| Jalankan test | `php artisan test` |
| Reset data demo | `php artisan migrate:fresh --seed` |
| Sampul unggahan pengguna | `public/images/covers/users/` |
| Sampul default per genre | `public/images/covers/` |
| Kode backend | `app/Http/Controllers/`, `app/Models/` |
| Tampilan | `resources/views/` |

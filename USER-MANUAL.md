# Buku Panduan Pengguna — Website SMP Negeri 3 Wonogiri

**Versi:** 1.0  
**Tanggal:** Juni 2026  
**Dipersiapkan untuk:** Tim Admin dan Operator Sekolah

---

## 1. Cara Login ke Dashboard

1. Buka browser (Chrome, Firefox, atau Edge).
2. Ketik alamat berikut di bilah alamat:  
   `https://spega-wonogiri.onigirispace.web.id/wp-admin`
3. Anda akan melihat halaman login WordPress.
4. Masukkan **Username** dan **Password** yang sudah diberikan oleh tim pengembang:
   - **Username:** `admin`
   - **Password:** *(lihat catatan dari tim pengembang)*
5. Klik tombol **Masuk**.
6. Setelah berhasil, Anda akan masuk ke **Dashboard** (halaman utama admin).

> **Peringatan Keamanan:** Jangan pernah membagikan username dan password kepada siapapun. Selalu logout setelah selesai, terutama jika menggunakan komputer bersama.

---

## 2. Mengubah Halaman Beranda (Visi, Misi, dan Gambar)

### 2.1. Mengubah Visi & Misi

1. Di menu samping kiri, arahkan ke **Halaman** → **Semua Halaman**.
2. Cari halaman yang berjudul **"Beranda"**.
3. Klik judul halaman tersebut untuk membuka editor.
4. Gulir ke bawah hingga menemukan bagian **"Homepage Data"** (ini adalah field khusus dari ACF).
5. Anda akan melihat dua kolom:
   - **Visi** — Kotak teks biasa. Tulis visi sekolah di sini.
   - **Misi** — Editor teks kaya (seperti Microsoft Word). Tulis misi sekolah di sini. Anda bisa menggunakan bullet points (poin-poin) dengan menekan tombol daftar di toolbar.
6. Setelah selesai, klik tombol **Perbarui** di pojok kanan atas.
7. Buka website di tab baru untuk melihat perubahannya.

### 2.2. Mengubah Gambar di Halaman Beranda

Gambar-gambar di halaman beranda saat ini menggunakan gambar dari Unsplash (layanan gambar gratis). Untuk menggantinya:

**Hero Section (gambar besar di samping tulisan "Beriman, Disiplin, Cerdas"):**
- Gambar ini saat ini menggunakan URL langsung dari Unsplash.
- Untuk menggantinya, buka file `front-page.php` (di folder tema) dan cari baris yang mengandung `src="https://images.unsplash.com/...`.
- Ganti URL tersebut dengan URL gambar baru. Anda bisa mengunggah gambar ke **Media** → **Perpustakaan** di dashboard, lalu salin URL file.
- **Catatan:** Perubahan ini memerlukan akses ke editor file tema. Hubungi tim teknis jika perlu bantuan.

**Tips:** Untuk gambar hero, gunakan foto dengan resolusi minimal 1200x800px dan pastikan memiliki lisensi yang boleh digunakan untuk website sekolah.

> **Catatan:** Jika kolom "Homepage Data" tidak muncul, pastikan plugin **Advanced Custom Fields (ACF)** sudah aktif. Cek di menu **Plugins** → **Plugins Terpasang**.

---

## 3. Mengelola Berita Sekolah

### Menambahkan Berita Baru

1. Di menu samping kiri, arahkan ke **Tulisan** → **Tambah Baru**.
2. Isi **Judul** berita (contoh: "Upacara Hari Kemerdekaan di SMPN 3 Wonogiri").
3. Tulis isi berita di kotak editor.
4. **Menambahkan Gambar Unggulan (Featured Image):**
   - Di panel kanan, cari bagian **Gambar Unggulan**.
   - Klik **Atur Gambar Unggulan**.
   - Pilih file gambar dari komputer, atau dari galeri media.
   - Klik **Atur Gambar Unggulan**.
5. **Menambahkan Kategori:**
   - Di panel kanan, cari bagian **Kategori**.
   - Centang kategori yang sesuai (misalnya: Kesiswaan, Prestasi, Pengumuman).
   - Jika belum ada kategori yang cocok, klik **Tambah Kategori Baru**.
6. Klik **Terbitkan** untuk mempublikasikan berita.

### Melihat Daftar Berita

- Di menu samping kiri, arahkan ke **Tulisan** → **Semua Tulisan**.
- Di sini Anda bisa melihat, mengedit, atau menghapus berita yang sudah ada.

---

## 4. Mengelola Data Sekolah

Website memiliki tiga menu khusus untuk data sekolah: **Prestasi**, **Guru & Staf**, dan **Ekstrakurikuler**. Masing-masing memiliki field dan kategori tersendiri.

### 4.1. Prestasi Siswa

**Menambahkan Prestasi Baru:**

1. Di menu samping kiri, arahkan ke **Prestasi** → **Tambah Baru**.
2. Isi **Judul** (contoh: "Muhammad Daud Ramadhan").
3. Di bagian **Detail Prestasi**, isi:
   - **Nama Siswa** — Nama lengkap siswa.
   - **Tahun** — Tahun pencapaian (contoh: 2025).
   - **Judul Prestasi** — Nama prestasi (contoh: "5 Besar OSN IPS Tingkat Kabupaten").
4. **Menambahkan Kategori Prestasi:**
   - Di panel kanan, cari bagian **Kategori**.
   - Pilih kategori (Akademik, Olahraga, Seni, dll).
5. **Menambahkan Foto Siswa:**
   - Gunakan **Gambar Unggulan** seperti pada berita.
6. Klik **Terbitkan**.

### 4.2. Guru & Staf

**Menambahkan Guru Baru:**

1. Di menu samping kiri, arahkan ke **Guru & Staf** → **Tambah Baru**.
2. Isi **Judul** dengan nama lengkap guru (contoh: "Budi Santoso, S.Pd.").
3. Di bagian **Profil Guru**, isi:
   - **Mata Pelajaran** — Mapel yang diampu (contoh: Matematika).
   - **Jabatan** — Posisi di sekolah (contoh: Guru Kelas, Wali Kelas).
4. **Menambahkan Kategori Mata Pelajaran:**
   - Di panel kanan, cari bagian **Mata Pelajaran**.
   - Pilih atau tambahkan mapel yang sesuai.
5. **Menambahkan Foto Guru:**
   - Gunakan **Gambar Unggulan**.
6. Klik **Terbitkan**.

### 4.3. Ekstrakurikuler

**Menambahkan Ekskul Baru:**

1. Di menu samping kiri, arahkan ke **Ekstrakurikuler** → **Tambah Baru**.
2. Isi **Judul** dengan nama ekskul (contoh: "Pramuka").
3. Di kotak **Editor**, tulis deskripsi singkat tentang ekskul tersebut.
4. **Menambahkan Kategori Ekskul:**
   - Di panel kanan, cari bagian **Kategori**.
   - Pilih kategori (Wajib, Olahraga, Sosial, dll).
5. **Menambahkan Foto Ekskul:**
   - Gunakan **Gambar Unggulan**.
6. Klik **Terbitkan**.

---

## 5. Memeriksa Pendaftaran PPDB

Data pendaftaran PPDB yang masuk melalui formulir di halaman PPDB tersimpan dengan aman di area khusus admin. Data ini **tidak bisa dilihat oleh pengunjung website** — hanya admin yang bisa mengaksesnya.

### Langkah-langkah:

1. Di menu samping kiri, arahkan ke **PPDB Entries**.
2. Anda akan melihat daftar semua pendaftar yang sudah mengirimkan formulir.
3. Setiap entry menampilkan:
   - **Judul** — Nama lengkap pendaftar dan NISN.
   - Anda bisa mengklik judul untuk melihat detail lengkap.
4. Untuk melihat data lengkap, klik judul entry, lalu gulir ke bawah ke bagian **Field Kustom** (Custom Fields) untuk melihat:
   - `nama_lengkap` — Nama lengkap siswa.
   - `nisn` — Nomor Induk Siswa Nasional.
   - `asal_sekolah` — Asal sekolah SD/MI.
   - `no_telepon` — Nomor HP orang tua/wali.
5. Anda bisa mengekspor data ini dengan cara:
   - Install plugin **"Export All URLs"** atau **"WP All Export"** (minta bantuan tim teknis).
   - Atau salin manual satu per satu.

> **Catatan Penting:** Data pendaftar bersifat sensitif. Jangan pernah membagikan data ini ke pihak yang tidak berwenang. Pastikan hanya admin yang bertanggung jawab yang memiliki akses ke menu **PPDB Entries**.

---

## Tips & Trik

- **Mengganti Password:** Di pojok kanan atas, arahkan ke nama pengguna → **Edit Profil** → gulir ke **Konfirmasi Kata Sandi Baru**.
- **Melihat Website:** Klik judul website di pojok kiri atas dashboard untuk membuka website di tab baru.
- **Butuh Bantuan:** Hubungi tim pengembang atau operator sekolah jika mengalami kendala teknis.

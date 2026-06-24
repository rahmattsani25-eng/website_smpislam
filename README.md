# Panduan Instalasi Website + Admin SMP Islam NW Kumbung

Paket ini berisi website sekolah yang **bisa diedit sendiri** lewat halaman admin: ubah teks, tambah berita, tambah foto galeri, tambah/ubah data guru, dan unggah file (PDF/Word/dll) untuk Pusat Unduhan.

Website ini berbasis **PHP + MySQL**, jadi butuh hosting yang mendukung PHP & MySQL (semua hosting cPanel Indonesia seperti Niagahoster, Hostinger, Rumahweb, IDwebhost, dll sudah mendukung ini — biasanya mulai Rp10–25 ribu/bulan, atau gratis kalau sekolah punya domain `.sch.id` lewat program PANDI/Diskominfo).

---

## 1. Beli/siapkan hosting + domain

1. Pilih salah satu hosting cPanel (Niagahoster, Hostinger, Rumahweb, dll). Pilih paket yang menyertakan **PHP** dan **MySQL Database**.
2. Beli atau arahkan domain (misalnya `smpislamnwkumbung.sch.id` atau `.com`/`.id`) ke hosting tersebut.
3. Catat **link login cPanel** yang diberikan penyedia hosting (biasanya `namadomain.com/cpanel` atau dikirim lewat email).

> Jika belum punya domain, sekolah negeri/swasta bisa mengajukan domain **.sch.id gratis** lewat Dinas Pendidikan/PANDI.

---

## 2. Buat database MySQL di cPanel

1. Login ke cPanel.
2. Cari menu **"MySQL Databases"**.
3. Buat database baru, contoh nama: `sekolah` &rarr; nanti otomatis jadi `namauser_sekolah`.
4. Buat user database baru, contoh: `admin` &rarr; nanti otomatis jadi `namauser_admin`, beri password yang kuat (catat baik-baik!).
5. Hubungkan user tersebut ke database (centang **All Privileges**).
6. **Catat 3 hal ini**, akan dipakai di langkah 4:
   - Nama database lengkap (contoh: `namauser_sekolah`)
   - Nama user lengkap (contoh: `namauser_admin`)
   - Password yang dibuat

---

## 3. Import file `database.sql`

1. Di cPanel, buka **phpMyAdmin**.
2. Klik database yang baru dibuat di langkah 2.
3. Klik tab **Import**.
4. Klik **Choose File**, pilih file `database.sql` dari paket ini.
5. Klik **Go / Import**. Tunggu sampai muncul tanda sukses (beberapa tabel akan otomatis terisi data contoh seperti yang ada di website sekarang).

---

## 4. Isi `config.php`

1. Buka file `config.php` dengan Notepad (atau editor teks apa saja).
2. Isi sesuai catatan dari langkah 2:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'namauser_sekolah');
   define('DB_USER', 'namauser_admin');
   define('DB_PASS', 'password_yang_anda_buat');
   ```
3. Simpan file.

---

## 5. Unggah semua file ke hosting

1. Di cPanel, buka **File Manager**.
2. Masuk ke folder `public_html` (ini folder utama website).
3. Unggah **semua isi** folder paket ini (bukan folder `sekolah-website` itu sendiri, tapi isi di dalamnya: `index.php`, `config.php`, `database.sql`, folder `admin/`, `includes/`, `uploads/`, dst) ke dalam `public_html`.
   - Cara termudah: kompres semua isi paket jadi `.zip`, unggah satu file zip itu ke `public_html`, lalu klik kanan &rarr; **Extract**.
4. Pastikan folder `uploads/` (dan semua sub-foldernya: `berita`, `galeri`, `guru`, `files`) memiliki izin tulis. Klik kanan folder `uploads` &rarr; **Permissions** &rarr; set ke **755** (atau 775 jika 755 belum berhasil saat upload foto).

---

## 6. Coba akses website & login admin

1. Buka `https://namadomain-anda.com/` &rarr; website sekolah seharusnya sudah tampil dengan data contoh.
2. Buka `https://namadomain-anda.com/admin/login.php` &rarr; halaman login admin.
3. Login dengan akun default:
   - **Username:** `admin`
   - **Password:** `admin123`
4. **PENTING — langkah wajib:** segera buka menu **"Ganti Password"** di sidebar admin dan ganti password default tersebut dengan password baru yang kuat.

---

## 7. Mulai edit website

Dari panel admin, Anda bisa:

| Menu | Fungsi |
|---|---|
| **Konten Teks** | Ubah judul hero, sambutan kepala sekolah, info PPDB, kontak, footer |
| **Berita** | Tambah/edit/hapus berita beserta foto |
| **Galeri Foto** | Unggah/hapus foto kegiatan sekolah |
| **Guru & Staf** | Tambah/edit/hapus data guru beserta foto |
| **Pusat Unduhan** | Unggah file PDF/Word/Excel untuk diunduh pengunjung (tampil di `unduhan.php`) |
| **Fasilitas / Prestasi / dll** | Kelola daftar fasilitas, prestasi, ekstrakurikuler, testimoni alumni, dan mitra |
| **Ganti Password** | Ganti password login admin |

Semua foto dan file yang diunggah akan otomatis tersimpan di server dan langsung tampil di website — tidak perlu edit kode apa pun.

---

## Catatan keamanan

- Jangan bagikan username/password admin ke sembarang orang.
- Selalu ganti password default setelah instalasi pertama.
- Jika lupa password, password bisa direset manual lewat phpMyAdmin: buka tabel `admin_users`, edit kolom `password` dengan hash baru. Hubungi pengembang/teknisi jika butuh bantuan reset.
- Backup folder `uploads/` dan database secara berkala (lewat menu **Backup** di cPanel) agar foto, berita, dan file tidak hilang.

---

## Kebutuhan teknis minimum

- PHP versi 8.0 atau lebih baru (cek di cPanel &rarr; "MultiPHP Manager" / "Select PHP Version")
- MySQL / MariaDB
- Ekstensi PHP: `pdo_mysql` (hampir selalu sudah aktif secara default di hosting cPanel)

Jika ada error setelah upload, langkah pertama cek: isi `config.php` sudah benar, dan database sudah ter-import dengan sukses.

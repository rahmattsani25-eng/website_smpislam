-- =========================================================
-- DATABASE: Website SMP Islam NW Kumbung
-- Import file ini melalui phpMyAdmin (cPanel) sebelum website
-- bisa digunakan. Lihat README.md untuk langkah lengkap.
-- =========================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------
-- Tabel admin (user yang bisa login ke panel admin)
-- ---------------------------------------------------------
CREATE TABLE admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- User default: username = admin , password = admin123
-- !!! WAJIB diganti setelah login pertama kali (menu "Ganti Password") !!!
INSERT INTO admin_users (username, password, nama) VALUES
('admin', '$2y$10$37yKNkSCcpNBxhFo7l93mOWJXY2aQ6eoCm14.g.ijTngahYe8YFAG', 'Administrator');
-- hash di atas = "admin123"

-- ---------------------------------------------------------
-- Tabel konten teks (semua teks yang bisa diedit dari admin)
-- ---------------------------------------------------------
CREATE TABLE site_content (
  id INT AUTO_INCREMENT PRIMARY KEY,
  content_key VARCHAR(80) NOT NULL UNIQUE,
  content_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO site_content (content_key, content_value) VALUES
('site_title','SMP Islam NW Kumbung'),
('site_tagline','Maju dalam Prestasi, Kokoh dalam Iman'),
('site_phone','0285-7395-60794'),
('site_email','smpislamnwkumbung1@gmail.com'),
('site_address','Jl. Lintas Laskar 45, Kumbung, Desa Kumbang, Masbagik, Lombok Timur, NTB'),

('hero_eyebrow','Akreditasi B &middot; Tahun Ajaran 2026/2027'),
('hero_title_pre','Membentuk generasi'),
('hero_title_em','berakhlak'),
('hero_title_post',', berilmu, dan berdaya saing'),
('hero_lede','SMP Islam NW Kumbung memadukan kurikulum nasional dengan nilai-nilai keislaman, membekali setiap siswa untuk tumbuh menjadi pribadi yang cerdas dan berakhlak mulia.'),
('hero_image','https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=900&auto=format&fit=crop'),
('hero_image_tag','Lingkungan belajar yang aman &amp; islami'),
('hero_stat1_num','457+'),('hero_stat1_label','Siswa terdaftar'),
('hero_stat2_num','32'),('hero_stat2_label','Tenaga pendidik'),
('hero_stat3_num','18'),('hero_stat3_label','Tahun beroperasi'),
('hero_stat4_num','24'),('hero_stat4_label','Prestasi diraih'),

('sambutan_photo','https://images.unsplash.com/photo-1580894732444-8ecded7900cd?q=80&w=700&auto=format&fit=crop'),
('sambutan_quote','Pendidikan terbaik lahir dari sinergi antara ilmu pengetahuan dan akhlak. Di SMP Islam NW Kumbung, kami berkomitmen mendampingi setiap siswa untuk menemukan potensi terbaiknya, dibimbing oleh guru-guru yang berdedikasi dan lingkungan yang penuh keteladanan.'),
('sambutan_nama','Rahmat Gufron Tsani, S.Pd.'),
('sambutan_jabatan','Kepala Sekolah SMP Islam NW Kumbung'),

('ppdb_periode_label','Gelombang 1'),
('ppdb_periode_tanggal','1 Jun &ndash; 31 Jul 2026'),
('ppdb_kuota','120 siswa'),
('ppdb_biaya','Gratis'),

('popup_title','PPDB 2026/2027 Resmi Dibuka!'),
('popup_text','Pendaftaran peserta didik baru gelombang 1 telah dibuka mulai 1 Juni hingga 31 Juli 2026. Kuota terbatas untuk 120 siswa.'),

('kontak_jam','Senin &ndash; Sabtu, 07.00 &ndash; 14.00 WITA'),
('kontak_map_embed','https://maps.google.com/maps?q=Kumbung,Masbagik,Lombok%20Timur&t=&z=14&ie=UTF8&iwloc=&output=embed'),

('footer_desc','Lembaga pendidikan formal tingkat menengah pertama berlandaskan nilai-nilai keislaman Nahdlatul Wathan, berlokasi di Kumbung, Masbagik, Lombok Timur.');

-- ---------------------------------------------------------
-- Tabel berita / artikel
-- ---------------------------------------------------------
CREATE TABLE berita (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori VARCHAR(60) NOT NULL,
  judul VARCHAR(255) NOT NULL,
  tanggal DATE NOT NULL,
  gambar VARCHAR(255),
  featured TINYINT(1) DEFAULT 0,
  urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO berita (kategori, judul, tanggal, gambar, featured, urutan) VALUES
('Prestasi','Siswa SMP Islam NW Kumbung raih juara 1 lomba MTQ tingkat kabupaten','2026-06-18','https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=800&auto=format&fit=crop',1,1),
('Kegiatan','Pesantren kilat ramadhan tahun ini diikuti seluruh siswa','2026-06-12','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=600&auto=format&fit=crop',0,2),
('Akademik','Pembukaan PPDB tahun ajaran 2026/2027 resmi dimulai','2026-06-05','https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=600&auto=format&fit=crop',0,3);

-- ---------------------------------------------------------
-- Tabel galeri foto
-- ---------------------------------------------------------
CREATE TABLE galeri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  gambar VARCHAR(255) NOT NULL,
  keterangan VARCHAR(255),
  besar TINYINT(1) DEFAULT 0,
  urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO galeri (gambar, keterangan, besar, urutan) VALUES
('https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=700&auto=format&fit=crop','Kegiatan 1',1,1),
('https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=400&auto=format&fit=crop','Kegiatan 2',0,2),
('https://images.unsplash.com/photo-1564981797816-1043664bf78d?q=80&w=400&auto=format&fit=crop','Kegiatan 3',0,3),
('https://images.unsplash.com/photo-1571260899304-425eee4c7efc?q=80&w=400&auto=format&fit=crop','Kegiatan 4',0,4),
('https://images.unsplash.com/photo-1588072432836-e10032774350?q=80&w=400&auto=format&fit=crop','Kegiatan 5',0,5);

-- ---------------------------------------------------------
-- Tabel guru & staf
-- ---------------------------------------------------------
CREATE TABLE guru (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jabatan VARCHAR(150),
  foto VARCHAR(255),
  urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO guru (nama, jabatan, foto, urutan) VALUES
('Rahmat Gufron Tsani, S.Pd.','Kepala Sekolah','https://images.unsplash.com/photo-1580894732444-8ecded7900cd?q=80&w=300&auto=format&fit=crop',1),
('Siti Aminah, S.Pd.I.','Wakil Kepala Sekolah','https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?q=80&w=300&auto=format&fit=crop',2),
('Muhammad Yusuf, S.Pd.','Guru Matematika','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=300&auto=format&fit=crop',3),
('Baiq Nurul Hidayah, S.Pd.','Guru Bahasa Indonesia','https://images.unsplash.com/photo-1607746882042-944635dfe10e?q=80&w=300&auto=format&fit=crop',4),
('Lalu Abdul Hadi, S.Pd.','Guru IPA','https://images.unsplash.com/photo-1622896526460-eb6b1c69ed42?q=80&w=300&auto=format&fit=crop',5),
('Hendra Setiawan, S.Pd.','Guru Penjas &amp; Olahraga','https://images.unsplash.com/photo-1633332755192-727a05c4013d?q=80&w=300&auto=format&fit=crop',6);

-- ---------------------------------------------------------
-- Tabel file unduhan (Pusat Unduhan)
-- ---------------------------------------------------------
CREATE TABLE unduhan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  kategori VARCHAR(80),
  file_path VARCHAR(255) NOT NULL,
  ukuran_file VARCHAR(20),
  tanggal_upload DATE NOT NULL,
  urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Tabel generik untuk daftar pendek: fasilitas, prestasi,
-- ekskul, alumni, mitra (semua dikelola lewat 1 halaman admin)
-- ---------------------------------------------------------
CREATE TABLE list_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipe VARCHAR(20) NOT NULL,
  judul VARCHAR(255) NOT NULL,
  subjudul VARCHAR(255),
  deskripsi TEXT,
  icon VARCHAR(60),
  urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO list_items (tipe, judul, subjudul, deskripsi, icon, urutan) VALUES
-- fasilitas
('fasilitas','Ruang Kelas Modern',NULL,'12 ruang kelas representatif dengan media pembelajaran interaktif untuk mendukung proses belajar yang efektif.','ti-book-2',1),
('fasilitas','Laboratorium IPA',NULL,'Fasilitas praktikum sains lengkap untuk menumbuhkan minat siswa terhadap ilmu pengetahuan secara langsung.','ti-flask',2),
('fasilitas','Musholla Sekolah',NULL,'Tempat ibadah yang nyaman sebagai pusat pembinaan rohani dan praktik ibadah harian siswa.','ti-building-mosque',3),
('fasilitas','Perpustakaan',NULL,'Koleksi buku pelajaran dan bacaan umum untuk menumbuhkan budaya literasi sejak dini.','ti-books',4),
('fasilitas','Lapangan Olahraga',NULL,'Area multifungsi untuk kegiatan olahraga, upacara, dan kegiatan ekstrakurikuler outdoor.','ti-ball-basketball',5),
('fasilitas','Lab Komputer',NULL,'Mendukung literasi digital siswa sesuai kebutuhan pembelajaran abad ke-21.','ti-device-desktop',6),
-- prestasi
('prestasi','Juara 1 MTQ Tingkat Kabupaten Lombok Timur','2026',NULL,'ti-trophy',1),
('prestasi','Juara 2 Olimpiade Sains Tingkat Kecamatan','2025',NULL,'ti-medal',2),
('prestasi','Juara 3 Lomba Pidato Bahasa Inggris','2025',NULL,'ti-award',3),
-- ekskul
('ekskul','Hadroh &amp; Seni Islami','Setiap Sabtu',NULL,'ti-microphone',1),
('ekskul','Olahraga Futsal','Setiap Jumat',NULL,'ti-ball-basketball',2),
('ekskul','Pramuka','Setiap Sabtu',NULL,'ti-shield',3),
('ekskul','Tahfidz Qur''an','Setiap hari, pagi',NULL,'ti-book',4),
('ekskul','Klub Sains','Setiap Rabu',NULL,'ti-flask-2',5),
-- alumni
('alumni','Rian Ahmadi','Alumni 2022, kini di MA Unggulan NW','Bekal akhlak dan ilmu yang saya dapat di SMP Islam NW Kumbung jadi pondasi saya melanjutkan pendidikan ke pesantren favorit.','RA',1),
('alumni','Nia Hartati','Alumni 2021, kini di SMA Negeri 1 Masbagik','Guru-guru sangat perhatian, bukan hanya soal akademik tapi juga membentuk karakter kami sejak dini.','NH',2),
-- mitra
('mitra','Pemkab Lombok Timur',NULL,NULL,NULL,1),
('mitra','PCNW Kumbung',NULL,NULL,NULL,2),
('mitra','Puskesmas Masbagik',NULL,NULL,NULL,3),
('mitra','Yayasan NW',NULL,NULL,NULL,4);

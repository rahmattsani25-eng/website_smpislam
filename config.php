<?php
/**
 * KONFIGURASI DATABASE
 * -----------------------------------------------------------
 * Isi 4 baris di bawah ini sesuai data dari cPanel hosting Anda
 * (menu "MySQL Databases" saat membuat database & user).
 * Lihat README.md untuk panduan lengkap.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'namauser_sekolah');   // contoh: smpislam_sekolah
define('DB_USER', 'namauser_admin');     // contoh: smpislam_admin
define('DB_PASS', 'password_database_anda');

/**
 * URL dasar website (tanpa garis miring / di akhir).
 * Contoh: https://smpislamnwkumbung.sch.id
 * Boleh dibiarkan kosong jika belum tahu, isi nanti setelah online.
 */
define('BASE_URL', '');

// ----------------------------------------------------------------
// Jangan ubah bagian di bawah ini.
// ----------------------------------------------------------------
date_default_timezone_set('Asia/Makassar'); // WITA
error_reporting(E_ALL);
ini_set('display_errors', '0'); // ganti ke '1' sementara jika perlu debug error

<?php

/**
 * Konfigurasi umum aplikasi SIPELA.
 *
 * Berisi identitas aplikasi, nomor WhatsApp admin, pengaturan SMTP untuk
 * PHPMailer, dan saklar mode debug. Ubah nilai di berkas ini saja bila
 * aplikasi dipindahkan ke server lain; kode fungsi tidak perlu diubah.
 *
 * @package    SIPELA
 * @subpackage Config
 * @author     Tim Pelatihan Junior Web Programmer
 * @version    1.0.0
 * @since      2026-12-01
 */

/** Nama aplikasi yang tampil di judul, email, dan PDF. */
const APP_NAMA    = 'SIPELA';
/** Alamat dasar aplikasi, dipakai untuk tautan di dalam email. */
const APP_URL     = 'http://localhost/sipela';
/** Nomor WhatsApp admin: format internasional tanpa + dan 0 di depan. */
const ADMIN_WA    = '6281234567890';
/** Server SMTP. Untuk uji coba dapat diganti sandbox Mailtrap. */
const SMTP_HOST   = 'smtp.gmail.com';
/** Port SMTP: 587 untuk STARTTLS. */
const SMTP_PORT   = 587;
/** Alamat email pengirim (akun SMTP). */
const SMTP_USER   = 'alamat.pengirim@gmail.com';
/** App Password 16 karakter, BUKAN kata sandi utama Gmail. */
const SMTP_PASS   = 'xxxx xxxx xxxx xxxx';

// Mode pengembangan: tampilkan semua galat.
// UBAH ke false sebelum aplikasi dipasang di server produksi.
const MODE_DEBUG = true;

if (MODE_DEBUG) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', __DIR__ . '/../logs/php-error.log');
}

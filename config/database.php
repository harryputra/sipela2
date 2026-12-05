<?php

/**
 * Konfigurasi dan koneksi basis data SIPELA.
 *
 * Menyimpan parameter koneksi di satu tempat (praktik "pisahkan konfigurasi
 * dari logika") dan menyediakan fungsi getKoneksi() yang mengembalikan satu
 * objek PDO yang sama selama satu permintaan halaman.
 *
 * @package    SIPELA
 * @subpackage Config
 * @author     Tim Pelatihan Junior Web Programmer
 * @version    1.0.0
 * @since      2026-12-01
 */

declare(strict_types=1);

/** Nama host server basis data. */
const DB_HOST = 'localhost';
/** Nama pengguna basis data (bawaan XAMPP: root). */
const DB_USER = 'root';
/** Kata sandi basis data (bawaan XAMPP: kosong). */
const DB_PASS = '';
/** Nama basis data aplikasi. */
const DB_NAME = 'db_sipela';

/**
 * Membuat dan mengembalikan koneksi PDO ke basis data.
 *
 * Koneksi disimpan pada variabel static sehingga hanya dibuat sekali per
 * permintaan halaman (ukuran performansi: tidak membuka koneksi berulang).
 *
 * @return PDO Objek koneksi yang siap dipakai.
 */
function getKoneksi(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Koneksi gagal: ' . $e->getMessage());
            exit('Maaf, layanan sedang tidak tersedia. Silakan coba beberapa saat lagi.');
        }
    }

    return $pdo;
}

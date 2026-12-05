<?php

/**
 * Modul pengolahan data pelatihan SIPELA.
 *
 * Berisi fungsi untuk mengambil daftar pelatihan (dengan pencarian kata
 * kunci) dan mengambil satu pelatihan berdasarkan id.
 *
 * @package    SIPELA
 * @subpackage Functions
 * @author     Tim Pelatihan Junior Web Programmer
 * @version    1.0.0
 * @since      2026-12-01
 */

// functions/pelatihan.php
require_once __DIR__ . '/../config/database.php';

/**
 * Mengambil daftar pelatihan, opsional disaring dengan kata kunci.
 *
 * Kata kunci dikirim sebagai parameter prepared statement sehingga aman
 * dari SQL Injection. Hanya kolom yang dibutuhkan yang diambil.
 *
 * @param string $kataKunci Kata kunci nama atau kategori; kosong = semua.
 *
 * @return array Array multidimensi baris pelatihan (id, nama, kategori,
 *               durasi, biaya), terurut menurut nama.
 *
 * @throws PDOException Jika kueri gagal dijalankan.
 */
function ambilPelatihan(string $kataKunci = ''): array
{
    $sql    = 'SELECT id, nama, kategori, durasi, biaya FROM pelatihan';
    $params = [];

    if ($kataKunci !== '') {
        $sql     .= ' WHERE nama LIKE ? OR kategori LIKE ?';
        $params   = ["%$kataKunci%", "%$kataKunci%"];
    }
    $sql .= ' ORDER BY nama ASC';

    $stmt = getKoneksi()->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

/**
 * Mengambil satu pelatihan berdasarkan id.
 *
 * @param int $id Id pelatihan.
 *
 * @return array|null Data pelatihan atau null bila tidak ditemukan.
 *
 * @see ambilPelatihan()
 */
function ambilPelatihanById(int $id): ?array
{
    $stmt = getKoneksi()->prepare(
        'SELECT id, nama, kategori, durasi, biaya FROM pelatihan WHERE id = ?'
    );
    $stmt->execute([$id]);
    $hasil = $stmt->fetch();

    return $hasil ?: null;
}

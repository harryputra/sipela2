<?php

/**
 * Data contoh pelatihan sebelum memakai basis data (Bab 3 dan Bab 5).
 *
 * Array multidimensi: setiap elemen adalah array asosiatif dengan lima kunci
 * yang sama (id, nama, kategori, durasi, biaya). Pada versi final, data
 * pelatihan diambil dari tabel `pelatihan`; berkas ini tetap disimpan untuk
 * latihan struktur data.
 *
 * @package    SIPELA
 * @subpackage Config
 */

// config/data.php - Data contoh sebelum memakai basis data
$daftarPelatihan = [
    ['id' => 1, 'nama' => 'Junior Web Programmer', 'kategori' => 'Pemrograman',
     'durasi' => 2, 'biaya' => 2500000],
    ['id' => 2, 'nama' => 'Junior Network Administrator', 'kategori' => 'Jaringan',
     'durasi' => 3, 'biaya' => 3000000],
    ['id' => 3, 'nama' => 'Desainer Grafis Muda', 'kategori' => 'Desain',
     'durasi' => 2, 'biaya' => 2000000],
    ['id' => 4, 'nama' => 'Programmer Basis Data', 'kategori' => 'Pemrograman',
     'durasi' => 3, 'biaya' => 3500000],
    ['id' => 5, 'nama' => 'Teknisi Jaringan Nirkabel', 'kategori' => 'Jaringan',
     'durasi' => 2, 'biaya' => 2750000],
    ['id' => 6, 'nama' => 'Desainer UI/UX Muda', 'kategori' => 'Desain',
     'durasi' => 3, 'biaya' => 3250000],
];

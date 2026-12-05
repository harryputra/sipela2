<?php

/**
 * Modul fungsi umum SIPELA.
 *
 * Berisi fungsi kecil yang dipakai di banyak halaman: format rupiah, warna
 * label status, dan perhitungan biaya kelompok (contoh struktur kontrol
 * pada Bab 6 dan studi kasus debugging pada Bab 9).
 *
 * @package    SIPELA
 * @subpackage Functions
 * @author     Tim Pelatihan Junior Web Programmer
 * @version    1.0.0
 * @since      2026-12-01
 */

declare(strict_types=1);

/**
 * Memformat angka menjadi teks rupiah sesuai kaidah Indonesia.
 *
 * @param float $nilai Nominal dalam rupiah.
 *
 * @return string Teks seperti "Rp 2.500.000".
 *
 * @example formatRupiah(2500000); // "Rp 2.500.000"
 */
function formatRupiah(float $nilai): string
{
    return 'Rp ' . number_format($nilai, 0, ',', '.');
}

/**
 * Mengembalikan kelas warna Bootstrap untuk status pendaftar.
 *
 * @param string $status Status pendaftar: Menunggu, Lunas, atau Batal.
 *
 * @return string Nama warna Bootstrap (success, warning, danger, secondary).
 */
function warnaStatus(string $status): string
{
    return match ($status) {
        'Lunas'    => 'success',
        'Menunggu' => 'warning',
        'Batal'    => 'danger',
        default    => 'secondary',
    };
}

/**
 * Menghitung biaya akhir pelatihan setelah diskon kelompok.
 *
 * Diskon diberikan bertingkat: 10% untuk 5-9 peserta dan 15% untuk
 * 10 peserta atau lebih dari satu instansi. Kondisi paling ketat (>= 10)
 * sengaja diperiksa lebih dulu; lihat studi kasus Bab 9.7.
 *
 * @param float $biaya         Biaya per orang dalam rupiah. Harus >= 0.
 * @param int   $jumlahPeserta Jumlah peserta dari satu instansi. Harus >= 1.
 *
 * @return float Total biaya setelah diskon dalam rupiah.
 *
 * @throws InvalidArgumentException Jika biaya negatif atau peserta < 1.
 *
 * @example hitungBiayaAkhir(2500000, 5); // 11250000.0
 */
function hitungBiayaAkhir(float $biaya, int $jumlahPeserta): float
{
    if ($biaya < 0 || $jumlahPeserta < 1) {
        throw new InvalidArgumentException('Biaya atau jumlah peserta tidak valid.');
    }

    if ($jumlahPeserta >= 10) {
        $diskon = 0.15;
    } elseif ($jumlahPeserta >= 5) {
        $diskon = 0.10;
    } else {
        $diskon = 0.0;
    }

    return $biaya * $jumlahPeserta * (1 - $diskon);
}

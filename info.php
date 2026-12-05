<?php
// info.php - Script uji lingkungan kerja SIPELA
$namaAplikasi = "SIPELA";
$versiPhp = phpversion();
$waktuServer = date("d-m-Y H:i:s");

echo "<h1>Selamat datang di $namaAplikasi</h1>";
echo "<p>Versi PHP : $versiPhp</p>";
echo "<p>Waktu server : $waktuServer</p>";

// Uji koneksi ke MariaDB/MySQL
$koneksi = @mysqli_connect("localhost", "root", "");
if ($koneksi) {
    echo "<p style='color:green'>Koneksi basis data BERHASIL.</p>";
    mysqli_close($koneksi);
} else {
    echo "<p style='color:red'>Koneksi basis data GAGAL: "
        . mysqli_connect_error() . "</p>";
}

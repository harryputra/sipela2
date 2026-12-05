<?php
// includes/header.php
// Bagian kepala dokumen dan navbar yang dipakai di semua halaman.
// Variabel $judulHalaman diisi oleh halaman pemanggil.
// Variabel $base berisi awalan jalur relatif: '' untuk halaman di akar
// proyek dan '../' untuk halaman di folder admin.
$judulHalaman = $judulHalaman ?? 'SIPELA';
$base         = $base ?? '';
$halamanAktif = basename($_SERVER['PHP_SELF']);
// Komponen aktif-nonaktif sesuai alur (subbab 2.6): menu Dasbor dan Keluar
// hanya muncul bila admin sudah login, menu Login hanya muncul bila belum.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judulHalaman) ?> | SIPELA</title>
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primer sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">
      <i class="bi bi-mortarboard-fill"></i> SIPELA
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#menuUtama" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuUtama">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link <?= $halamanAktif === 'index.php' && $base === '' ? 'active' : '' ?>"
             href="<?= $base ?>index.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $halamanAktif === 'katalog.php' ? 'active' : '' ?>"
             href="<?= $base ?>katalog.php">Katalog</a>
        </li>
        <?php if ($sudahLogin): ?>
          <li class="nav-item">
            <a class="nav-link <?= $halamanAktif === 'index.php' && $base !== '' ? 'active' : '' ?>"
               href="<?= $base ?>admin/index.php"><i class="bi bi-speedometer2"></i> Dasbor</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= $base ?>admin/logout.php">
              <i class="bi bi-box-arrow-right"></i> Keluar</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link <?= $halamanAktif === 'login.php' ? 'active' : '' ?>"
               href="<?= $base ?>admin/login.php"><i class="bi bi-person-lock"></i> Login</a>
          </li>
        <?php endif; ?>
        <li class="nav-item">
          <a class="btn btn-sekunder ms-lg-3" href="<?= $base ?>daftar.php">Daftar Sekarang</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<main>

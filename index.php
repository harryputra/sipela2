<?php
// index.php - Halaman Beranda
// Pada Bab 3 data diambil dari config/data.php; mulai Bab 6 data diambil
// dari tabel pelatihan melalui fungsi ambilPelatihan().
$judulHalaman = 'Beranda';
require_once 'functions/init.php';
$daftarPelatihan = ambilPelatihan();
include 'includes/header.php';
$unggulan = array_slice($daftarPelatihan, 0, 3);
?>
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-12 col-lg-7">
        <h1 class="fw-bold">Tingkatkan Kompetensi, Raih Sertifikasi</h1>
        <p class="lead">Pelatihan berbasis SKKNI dengan instruktur bersertifikat.</p>
        <a href="katalog.php" class="btn btn-light btn-lg me-2">Lihat Pelatihan</a>
        <a href="daftar.php" class="btn btn-sekunder btn-lg">Daftar Sekarang</a>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <img src="assets/img/hero.svg" alt="Ilustrasi peserta pelatihan">
      </div>
    </div>
  </div>
</section>

<section class="container py-5">
  <h2 class="mb-4">Pelatihan Unggulan</h2>
  <div class="row g-4">
    <?php foreach ($unggulan as $p): ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card kartu-pelatihan h-100">
          <div class="card-body">
            <span class="badge bg-info mb-2"><?= htmlspecialchars($p['kategori']) ?></span>
            <h5 class="card-title"><?= htmlspecialchars($p['nama']) ?></h5>
            <p class="card-text text-muted"><?= $p['durasi'] ?> hari</p>
            <a href="daftar.php?id=<?= $p['id'] ?>" class="btn btn-sekunder w-100">Daftar</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container pb-4">
  <div class="row g-4 text-center">
    <div class="col-12 col-md-4">
      <i class="bi bi-patch-check fs-1 text-primer"></i>
      <h5 class="mt-2">Berbasis SKKNI</h5>
      <p class="text-muted">Materi disusun dari unit kompetensi resmi.</p>
    </div>
    <div class="col-12 col-md-4">
      <i class="bi bi-person-video3 fs-1 text-primer"></i>
      <h5 class="mt-2">Instruktur Bersertifikat</h5>
      <p class="text-muted">Dibimbing praktisi yang berpengalaman.</p>
    </div>
    <div class="col-12 col-md-4">
      <i class="bi bi-file-earmark-pdf fs-1 text-primer"></i>
      <h5 class="mt-2">Bukti Pendaftaran Instan</h5>
      <p class="text-muted">PDF, email, dan WhatsApp setelah mendaftar.</p>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>

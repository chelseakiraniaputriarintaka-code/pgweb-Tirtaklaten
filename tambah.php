<?php
session_start();
require_once 'config/koneksi.php';


$ADMIN_PIN = '1234';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $pin = trim($_POST['pin'] ?? '');
    if ($pin === $ADMIN_PIN) {
        $_SESSION['tirta_admin'] = true;
        header('Location: tambah.php');
        exit;
    }
    $loginError = 'PIN salah. Coba lagi.';
}

if (isset($_GET['logout'])) {
    unset($_SESSION['tirta_admin']);
    header('Location: tambah.php');
    exit;
}

$isAdmin = !empty($_SESSION['tirta_admin']);
$pesan = $_SESSION['flash_msg'] ?? null;
$tipePesan = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Destinasi - TirtaKlaten WebGIS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-tirta sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.html">
        <span class="brand-dot"><i class="bi bi-droplet-fill"></i></span>
        TirtaKlaten WebGIS
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
<div class="navbar-nav ms-auto gap-1 align-items-lg-center">
          <a class="nav-link d-inline-flex align-items-center gap-1" href="index.html">
            <i class="bi bi-house-door-fill"></i> Beranda
          </a>
          <a class="nav-link d-inline-flex align-items-center gap-1" href="map.html">
            <i class="bi bi-map-fill"></i> Peta
          </a>
          <a class="nav-link active d-inline-flex align-items-center gap-1" href="table.php">
            <i class="bi bi-table"></i> Data Tabel
          </a>

          <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-inline-flex align-items-center gap-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-three-dots"></i> Menu Lain
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3">
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="destinasi.php">
                  <i class="bi bi-grid-3x3-gap-fill"></i> Destinasi
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="tambah.php">
                  <i class="bi bi-plus-circle-fill"></i> Tambah Data
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="tentang.php">
                  <i class="bi bi-info-circle-fill"></i> Tentang
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <main>
    <header class="page-hero">
      <div class="container position-relative">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
          <div>
            <span class="hero-badge mb-2"><i class="bi bi-plus-circle-fill"></i> Kelola Data <code>wisata_air</code></span>
            <h1 class="fw-bold mb-1">Tambah Postingan Wisata Air</h1>
            <p class="mb-0 opacity-90">Simpan destinasi baru langsung ke MySQL <code>web_gis</code> tanpa mengubah struktur tabel.</p>
          </div>
          <?php if ($isAdmin): ?>
            <a href="tambah.php?logout=1" class="btn btn-coral-soft btn-sm">
              <i class="bi bi-box-arrow-right me-1"></i> Keluar Mode Edit
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
          <path fill="#F8F8FF" d="M0,64 C240,120 480,0 720,56 C960,112 1200,24 1440,72 L1440,120 L0,120 Z"></path>
        </svg>
      </div>
    </header>

    <div class="container my-4" style="max-width: 820px;">
      <?php if ($pesan): ?>
        <div class="alert alert-<?= htmlspecialchars($tipePesan) ?> rounded-4 shadow-sm mb-4">
          <?= htmlspecialchars($pesan) ?>
        </div>
      <?php endif; ?>

      <?php if (!$isAdmin): ?>
        <div class="card-tirta p-4 p-md-5">
          <h4 class="fw-bold mb-2"><i class="bi bi-shield-lock-fill text-marine me-2"></i>Verifikasi PIN Responsi</h4>
          <p class="text-water-muted small mb-3">
            Masukkan PIN akses singkat agar data <code>wisata_air</code> aman saat demo berlangsung.
          </p>
          <?php if (!empty($loginError)): ?>
            <div class="alert alert-danger py-2 small"><?= htmlspecialchars($loginError) ?></div>
          <?php endif; ?>
          <form method="post" class="row g-2 align-items-center">
            <input type="hidden" name="action" value="login">
            <div class="col-sm-8">
              <input type="password" name="pin" class="form-control rounded-pill" placeholder="Masukkan PIN (default: 1234)" required>
            </div>
            <div class="col-sm-4 d-grid">
              <button type="submit" class="btn btn-koi rounded-pill">Masuk</button>
            </div>
          </form>
        </div>
      <?php else: ?>
        <div class="card-tirta p-4 p-md-5">
          <form action="proses_tambah.php" method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
              <label for="nama_tempat" class="form-label fw-semibold">Nama Tempat *</label>
              <input type="text" id="nama_tempat" name="nama_tempat" class="form-control rounded-3" placeholder="Contoh: Umbul Sigedang" required>
            </div>
            <div class="col-md-6">
              <label for="jenis" class="form-label fw-semibold">Jenis Wisata *</label>
              <select id="jenis" name="jenis" class="form-select rounded-3" required>
                <option value="">Pilih jenis</option>
                <option value="Umbul">Umbul</option>
                <option value="Waterpark">Waterpark</option>
                <option value="River Tubing">River Tubing</option>
                <option value="Waduk">Waduk</option>
              </select>
            </div>

            <div class="col-md-4">
              <label for="kecamatan" class="form-label fw-semibold">Kecamatan *</label>
              <input type="text" id="kecamatan" name="kecamatan" class="form-control rounded-3" placeholder="Contoh: Polanharjo" required>
            </div>
            <div class="col-md-4">
              <label for="tiket_masuk" class="form-label fw-semibold">Tiket Masuk *</label>
              <input type="text" id="tiket_masuk" name="tiket_masuk" class="form-control rounded-3" placeholder="Contoh: Rp 10.000" required>
            </div>
            <div class="col-md-4">
              <label for="jam_buka" class="form-label fw-semibold">Jam Buka *</label>
              <input type="text" id="jam_buka" name="jam_buka" class="form-control rounded-3" placeholder="Contoh: 06.00 - 17.00" required>
            </div>

            <div class="col-md-6">
              <label for="latitude" class="form-label fw-semibold">Latitude *</label>
              <input type="number" step="any" id="latitude" name="latitude" class="form-control rounded-3" placeholder="-7.612345" required>
            </div>
            <div class="col-md-6">
              <label for="longitude" class="form-label fw-semibold">Longitude *</label>
              <input type="number" step="any" id="longitude" name="longitude" class="form-control rounded-3" placeholder="110.645678" required>
            </div>

            <div class="col-12">
              <label for="foto" class="form-label fw-semibold">Foto Destinasi (JPG, PNG, WEBP &bull; maks 3 MB)</label>
              <input type="file" id="foto" name="foto" class="form-control rounded-3" accept=".jpg,.jpeg,.png,.webp">
              <div class="form-text">Kosongkan bila ingin memakai <code>default-umbul.jpg</code>.</div>
            </div>

            <div class="col-12">
              <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
              <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control rounded-3" placeholder="Ceritakan kejernihan air, ikan, bebatuan, atau fasilitas..."></textarea>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
              <button type="submit" class="btn btn-koi px-4">
                <i class="bi bi-cloud-upload me-1"></i> Simpan Destinasi
              </button>
              <a href="table.php" class="btn btn-aqua px-4">Lihat di Tabel</a>
              <a href="map.html" class="btn btn-coral-soft px-4">Cek di Peta</a>
            </div>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
require_once 'config/koneksi.php';

$totalDestinasi = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM wisata_air");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $totalDestinasi = (int) ($row['jml'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Proyek - TirtaKlaten WebGIS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    .footer-tirta {
      width: 100%;
      max-width: 100% !important;
      margin-left: 0 !important;
      margin-right: 0 !important;
      border-radius: 0 !important;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
  <!-- Navbar Glassmorphism -->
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
          <a class="nav-link d-inline-flex align-items-center gap-1" href="table.php">
            <i class="bi bi-table"></i> Data Tabel
          </a>

          <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active d-inline-flex align-items-center gap-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                <a class="dropdown-item active d-flex align-items-center gap-2" href="tentang.php">
                  <i class="bi bi-info-circle-fill"></i> Tentang
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <main class="flex-grow-1">
    <!-- Header Halaman -->
    <header class="page-hero">
      <div class="container position-relative">
        <span class="hero-badge mb-2"><i class="bi bi-info-circle-fill"></i> Dokumentasi &amp; Arsitektur</span>
        <h1 class="fw-bold mb-1">Tentang TirtaKlaten WebGIS</h1>
        <p class="mb-0 opacity-90">Ringkasan tema pariwisata air, tumpukan teknologi, layer spasial, dan sumber data.</p>
      </div>
      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
          <path fill="#F8F8FF" d="M0,64 C240,120 480,0 720,56 C960,112 1200,24 1440,72 L1440,120 L0,120 Z"></path>
        </svg>
      </div>
    </header>

    <div class="container my-4">
      <!-- Latar Belakang -->
      <div class="card-tirta p-4 p-md-5 mb-4">
        <span class="badge-kategori badge-umbul mb-2"><i class="bi bi-water"></i> Latar Belakang</span>
        <h2 class="fw-bold mb-3">Berawal dari Rencana Liburan ke &ldquo;Kota Seribu Umbul&rdquo;</h2>
        <p class="text-water-muted">
          Proyek ini berawal dari rencana liburan akhir tahun saya yang membuat saya ingin punya cara
          lebih praktis untuk memilih destinasi air. Demi menyusunnya, saya menelusuri potensi sumber
          mata air alami di Kabupaten Klaten yang dijuluki &ldquo;Kota Seribu Umbul&rdquo;, mulai dari
          umbul berbatu, kolam pemandian, <em>waterpark</em>, susur sungai, hingga waduk.
        </p>
        <p class="text-water-muted mb-0">
          Karena informasinya sering tersebar, saya merangkum <strong><?= $totalDestinasi ?> destinasi
          wisata air</strong> ke dalam TirtaKlaten WebGIS dengan basis data MySQL, Leaflet JS, dan layer
          WMS GeoServer (batas kecamatan, sungai, serta jalan) agar pemilihan lokasi, cek tiket, dan
          navigasi rute lebih mudah.
        </p>
      </div>

      <!-- Teknologi & Layer WMS -->
      <div class="row g-4 mb-4">
        <div class="col-lg-6">
          <div class="card-tirta p-4 h-100">
            <h4 class="fw-bold mb-3"><i class="bi bi-cpu-fill text-sapphire me-2"></i>Teknologi Pembangun</h4>
            <ul class="list-unstyled mb-0 vstack gap-2 text-water-muted">
              <li><i class="bi bi-check-circle-fill text-turquoise me-2"></i><strong>Frontend:</strong> HTML5, CSS3 kustom, Bootstrap 5, Bootstrap Icons, Chart.js, DataTables.</li>
              <li><i class="bi bi-check-circle-fill text-turquoise me-2"></i><strong>Pemetaan:</strong> Leaflet JS dengan marker bernomor ID database, legenda dinamis WMS, serta basemap OpenStreetMap &amp; Citra Satelit Esri.</li>
              <li><i class="bi bi-check-circle-fill text-turquoise me-2"></i><strong>Backend &amp; API:</strong> PHP Native (<code>config/koneksi.php</code>, <code>api/get_wisata.php</code>, &amp; CRUD aman POST) + MySQL (<code>web_gis</code>).</li>
              <li><i class="bi bi-check-circle-fill text-turquoise me-2"></i><strong>Map Server:</strong> GeoServer WMS (workspace <code>pgweb_uas</code>) aktif otomatis dengan pengaturan transparansi.</li>
            </ul>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card-tirta p-4 h-100">
            <h4 class="fw-bold mb-3"><i class="bi bi-layers-fill text-koi me-2"></i>Layer Spasial &amp; Sumber Data</h4>
            <div class="table-responsive">
              <table class="table table-sm align-middle mb-0">
                <thead>
                  <tr>
                    <th>Layer / Dataset</th>
                    <th>Tipe</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody class="text-water-muted small">
                  <tr>
                    <td class="fw-semibold text-marine">wisata_air</td>
                    <td>MySQL / JSON</td>
                    <td>Titik koordinat, jenis, tiket, jam buka, foto</td>
                  </tr>
                  <tr>
                    <td class="fw-semibold text-marine">batasadmin_kec_klaten</td>
                    <td>GeoServer WMS</td>
                    <td>Batas administrasi kecamatan Klaten yang diambil dari Ina-Geoportal</td>
                  </tr>
                  <tr>
                    <td class="fw-semibold text-marine">sungai</td>
                    <td>GeoServer WMS</td>
                    <td>Jaringan sungai sebagai sumber mata air yang diambil dari website geoportal Klaten </td>
                  </tr>
                  <tr>
                    <td class="fw-semibold text-marine">jalan</td>
                    <td>GeoServer WMS</td>
                    <td>Jaringan jalan akses menuju destinasi dari website geoportal Klaten</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p class="small text-water-muted mt-3 mb-0">
              <em>Sumber data:</em> Data spasial (batas administrasi kecamatan, jaringan jalan, dan sungai) bersumber dari Ina-Geoportal, sedangkan data titik koordinat dan informasi destinasi wisata air bersumber dari Google Maps.
            </p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="footer-tirta mt-auto">
    <div class="container py-4 text-center">
      <p class="mb-1 fw-semibold">TirtaKlaten WebGIS &mdash; Persebaran Wisata Air Kabupaten Klaten</p>
      <p class="small mb-0">
        <a href="index.html">Beranda</a> &middot;
        <a href="destinasi.php">Destinasi</a> &middot;
        <a href="map.html">Peta Interaktif</a> &middot;
        <a href="table.php">Data Tabel</a> &middot;
        <a href="tentang.php">Tentang</a>
      </p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
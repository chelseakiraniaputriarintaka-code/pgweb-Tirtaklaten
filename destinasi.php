<?php
require_once 'config/koneksi.php';

$rows = [];
$query = mysqli_query($conn, "SELECT * FROM wisata_air ORDER BY jenis, nama_tempat");
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $rows[] = $row;
    }
}

$jenisList = [];
foreach ($rows as $r) {
    $jns = trim($r['jenis'] ?? '');
    if ($jns !== '') {
        $jenisList[$jns] = ($jenisList[$jns] ?? 0) + 1;
    }
}
ksort($jenisList);

$jenisAktif = trim($_GET['jenis'] ?? '');

function badgeKategoriClass(string $jenis): string
{
    $key = strtolower($jenis);
    if (str_contains($key, 'waterpark')) return 'badge-waterpark';
    if (str_contains($key, 'tubing')) return 'badge-tubing';
    if (str_contains($key, 'waduk')) return 'badge-waduk';
    if (str_contains($key, 'umbul')) return 'badge-umbul';
    return 'badge-default';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Destinasi - TirtaKlaten WebGIS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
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
    <!-- Header Halaman -->
    <header class="page-hero">
      <div class="container position-relative">
        <span class="hero-badge mb-2"><i class="bi bi-grid-3x3-gap-fill"></i> Galeri Wisata Air</span>
        <h1 class="fw-bold mb-1">Katalog Destinasi Wisata Air Klaten</h1>
        <p class="mb-0 opacity-90">Pilih berdasarkan karakter wisata air, cari nama tempat, lalu langsung arahkan ke peta interaktif.</p>
      </div>
      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
          <path fill="#F8F8FF" d="M0,64 C240,120 480,0 720,56 C960,112 1200,24 1440,72 L1440,120 L0,120 Z"></path>
        </svg>
      </div>
    </header>

    <div class="container my-4">
      <!-- Bar Pencarian & Filter Pill -->
      <div class="glass-panel p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-center">
          <div class="col-lg-4">
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0 rounded-start-pill" style="border-color: var(--border-aqua);">
                <i class="bi bi-search text-turquoise"></i>
              </span>
              <input type="text" id="cariDestinasi" class="form-control border-start-0 rounded-end-pill"
                     placeholder="Cari umbul, tubing, waduk..." style="border-color: var(--border-aqua);">
            </div>
          </div>
          <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2 justify-content-lg-end" id="filterPills">
              <button type="button" class="filter-pill <?= $jenisAktif === '' ? 'active' : '' ?>" data-jenis="">
                Semua (<?= count($rows) ?>)
              </button>
              <?php foreach ($jenisList as $jns => $jml): ?>
                <button type="button"
                        class="filter-pill <?= $jenisAktif === $jns ? 'active' : '' ?>"
                        data-jenis="<?= htmlspecialchars($jns) ?>">
                  <?= htmlspecialchars($jns) ?> (<?= $jml ?>)
                </button>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Info Jumlah Hasil -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="small text-water-muted fw-semibold">
          Menampilkan <span id="hasilCount" class="text-marine fw-bold"><?= count($rows) ?></span> destinasi
        </div>
        <a href="map.html" class="btn btn-aqua btn-sm">
          <i class="bi bi-map me-1"></i> Lihat Semua di Peta
        </a>
      </div>

      <!-- Grid Kartu Destinasi -->
      <div class="row g-4" id="gridDestinasi">
        <?php foreach ($rows as $row):
          $id = (int) $row['id'];
          $nama = htmlspecialchars($row['nama_tempat'] ?? '');
          $jenis = htmlspecialchars($row['jenis'] ?? '');
          $kec = htmlspecialchars($row['kecamatan'] ?? '');
          $tiket = htmlspecialchars($row['tiket_masuk'] ?? '-');
          $jam = htmlspecialchars($row['jam_buka'] ?? '-');
          $desk = htmlspecialchars($row['deskripsi'] ?? '');
          $lat = (float) ($row['latitude'] ?? 0);
          $lon = (float) ($row['longitude'] ?? 0);
          $fotoFile = rawurlencode(trim($row['foto'] ?: 'default-umbul.jpg'));
          $badgeCls = badgeKategoriClass($row['jenis'] ?? '');
          $ruteUrl = "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lon}";
          $tersembunyi = ($jenisAktif !== '' && ($row['jenis'] ?? '') !== $jenisAktif) ? 'd-none' : '';
        ?>
          <div class="col-sm-6 col-lg-4 item-destinasi <?= $tersembunyi ?>"
               data-nama="<?= strtolower($nama) ?>"
               data-kecamatan="<?= strtolower($kec) ?>"
               data-jenis="<?= $jenis ?>">
            <div class="card-tirta h-100 d-flex flex-column">
              <div class="position-relative">
                <img src="assets/img/<?= $fotoFile ?>" alt="<?= $nama ?>" class="card-img-cover"
                     onerror="this.src='assets/img/default-umbul.jpg'">
                <span class="badge-kategori <?= $badgeCls ?> position-absolute top-0 start-0 m-3 shadow-sm">
                  <?= $jenis ?>
                </span>
              </div>
              <div class="p-4 flex-grow-1 d-flex flex-column">
                <h5 class="fw-bold mb-1"><?= $nama ?></h5>
                <div class="small text-water-muted mb-2">
                  <i class="bi bi-geo-alt text-turquoise me-1"></i> Kec. <?= $kec ?>
                </div>
                <p class="small text-water-muted flex-grow-1 mb-3">
                  <?= $desk !== '' ? $desk : 'Destinasi wisata air di Kabupaten Klaten.' ?>
                </p>

                <div class="bg-light rounded-3 p-2 mb-3 small">
                  <div class="d-flex justify-content-between mb-1">
                    <span class="text-water-muted"><i class="bi bi-ticket-perforated me-1"></i> Tiket</span>
                    <span class="fw-semibold text-marine"><?= $tiket ?></span>
                  </div>
                  <div class="d-flex justify-content-between">
                    <span class="text-water-muted"><i class="bi bi-clock me-1"></i> Jam Buka</span>
                    <span class="fw-semibold text-marine"><?= $jam ?></span>
                  </div>
                </div>

                <div class="d-flex gap-2">
                  <a href="map.html?id=<?= $id ?>" class="btn btn-koi btn-sm flex-fill">
                    <i class="bi bi-pin-map-fill me-1"></i> Peta
                  </a>
                  <a href="<?= $ruteUrl ?>" target="_blank" rel="noopener" class="btn btn-coral-soft btn-sm flex-fill">
                    <i class="bi bi-sign-turn-right me-1"></i> Rute
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Pesan Kosong -->
      <div id="pesanKosong" class="glass-panel p-5 text-center mt-4 d-none">
        <i class="bi bi-droplet fs-1 text-turquoise mb-2 d-block"></i>
        <h5 class="fw-bold">Destinasi tidak ditemukan</h5>
        <p class="text-water-muted small mb-0">Coba kata kunci lain atau pilih kategori <b>Semua</b>.</p>
      </div>
    </div>
  </main>

  <footer class="footer-tirta">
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
  <script>
    const inputCari = document.getElementById('cariDestinasi');
    const pillButtons = document.querySelectorAll('#filterPills .filter-pill');
    const cards = document.querySelectorAll('.item-destinasi');
    const hasilCount = document.getElementById('hasilCount');
    const pesanKosong = document.getElementById('pesanKosong');

    let jenisDipilih = <?= json_encode($jenisAktif) ?>;

    function filterKatalog() {
      const q = inputCari.value.trim().toLowerCase();
      let tampil = 0;

      cards.forEach(card => {
        const nama = card.dataset.nama || '';
        const kec = card.dataset.kecamatan || '';
        const jenis = card.dataset.jenis || '';

        const cocokJenis = !jenisDipilih || jenis === jenisDipilih;
        const cocokCari = !q || nama.includes(q) || kec.includes(q);

        if (cocokJenis && cocokCari) {
          card.classList.remove('d-none');
          tampil++;
        } else {
          card.classList.add('d-none');
        }
      });

      hasilCount.textContent = tampil;
      pesanKosong.classList.toggle('d-none', tampil > 0);
    }

    pillButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        pillButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        jenisDipilih = btn.dataset.jenis || '';
        filterKatalog();
      });
    });

    inputCari.addEventListener('input', filterKatalog);
    filterKatalog();
  </script>
</body>
</html>
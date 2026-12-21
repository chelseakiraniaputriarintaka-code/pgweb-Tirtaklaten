<?php
// Mengaktifkan session untuk membaca pesan notifikasi (flash message) setelah tambah/hapus data
session_start();
// Menghubungkan halaman ke database MySQL ($conn)
require_once __DIR__ . '/config/koneksi.php';

// Mengambil pesan notifikasi sekali pakai lalu menghapusnya agar tidak muncul lagi saat refresh
$flashMsg = $_SESSION['flash_msg'] ?? null;
$flashType = $_SESSION['flash_type'] ?? 'info';
unset($_SESSION['flash_msg'], $_SESSION['flash_type']);

// Mengambil seluruh data destinasi wisata air dari tabel wisata_air diurutkan berdasarkan ID
$rows = [];
$sql = 'SELECT id, nama_tempat, jenis, kecamatan, tiket_masuk, jam_buka, latitude, longitude, foto
        FROM wisata_air
        ORDER BY id ASC';
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);
}

// Menentukan kelas warna badge sesuai kategori wisata air
function kelasBadgeJenis(string $jenis): string
{
    $k = strtolower(trim($jenis));
    if (str_contains($k, 'waterpark')) {
        return 'badge-waterpark';
    }
    if (str_contains($k, 'tubing')) {
        return 'badge-tubing';
    }
    if (str_contains($k, 'waduk')) {
        return 'badge-waduk';
    }
    return 'badge-umbul';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Tabel - TirtaKlaten WebGIS</title>
  <!-- Memuat Bootstrap 5, Bootstrap Icons, dan stylesheet tema TirtaKlaten -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    /* Styling input pencarian, tabel responsif, badge kategori, dan tombol aksi */
    .search-pill {
      border: 1.5px solid #bfe6e1;
      border-radius: 999px;
      padding: 6px 16px;
      font-size: 0.92rem;
      min-width: 220px;
      background: #ffffff;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .search-pill:focus {
      border-color: #003893;
      box-shadow: 0 0 0 3px rgba(0, 56, 147, 0.12);
    }
    .table-full-wrap {
      width: 100%;
      overflow-x: auto;
    }
    .table-tirta {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 0;
    }
    .table-tirta thead th {
      background-color: #003893;
      color: #ffffff;
      font-weight: 700;
      font-size: 0.92rem;
      padding: 13px 14px;
      white-space: nowrap;
      border: none;
      vertical-align: middle;
    }
    .table-tirta tbody td {
      padding: 14px 14px;
      font-size: 0.92rem;
      color: #1f2937;
      border-bottom: 1px solid #dce8f2;
      vertical-align: middle;
      background-color: transparent;
    }
    .table-tirta tbody tr:hover td {
      background-color: rgba(255, 255, 255, 0.65);
    }
    .table-foto {
      width: 72px;
      height: 50px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 47, 108, 0.14);
    }
    .nama-destinasi {
      color: #003893;
      font-weight: 700;
      line-height: 1.3;
    }
    .badge-jenis {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      line-height: 1.25;
      text-align: center;
    }
    .badge-waterpark {
      background-color: #f9e4d4;
      color: #8a4b26;
    }
    .badge-umbul {
      background-color: #dcf2ee;
      color: #19695e;
    }
    .badge-tubing {
      background-color: #dcf5e6;
      color: #1c6b43;
    }
    .badge-waduk {
      background-color: #dce9fa;
      color: #0b4a99;
    }
    .btn-peta-pill {
      background-color: #2aa79b;
      color: #ffffff;
      border: none;
      border-radius: 999px;
      padding: 6px 14px;
      font-size: 0.82rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      text-decoration: none;
      white-space: nowrap;
      transition: background-color 0.2s;
    }
    .btn-peta-pill:hover {
      background-color: #218a80;
      color: #ffffff;
    }
    .btn-hapus-pill {
      background-color: #fff1f2;
      color: #dc2626;
      border: 1px solid #fecdd3;
      border-radius: 999px;
      padding: 5px 12px;
      font-size: 0.82rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
      transition: all 0.2s;
    }
    .btn-hapus-pill:hover {
      background-color: #dc2626;
      color: #ffffff;
      border-color: #dc2626;
    }
    .coord-text {
      font-size: 0.84rem;
      color: #374151;
      white-space: nowrap;
    }
    .dropdown-menu {
      min-width: 185px;
      border: 1px solid rgba(0, 47, 108, 0.12);
    }
    .dropdown-menu .dropdown-item {
      font-size: 0.95rem;
      color: #1f2937;
    }
    .dropdown-menu .dropdown-item:hover,
    .dropdown-menu .dropdown-item:focus {
      background-color: #f0f7ff;
      color: #002F6C;
    }
  </style>
</head>
<body>
  <!-- Navbar navigasi utama antar halaman WebGIS -->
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
            <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3 py-2">
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="destinasi.php">
                  <i class="bi bi-grid-3x3-gap-fill"></i> Destinasi
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="tambah.php">
                  <i class="bi bi-plus-circle-fill"></i> Tambah Data
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="tentang.php">
                  <i class="bi bi-info-circle-fill"></i> Tentang
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <!-- Header halaman & tombol pintas menuju form tambah data -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h1 class="h4 fw-bold mb-1" style="color:#002F6C;">Daftar Destinasi Wisata Air Klaten</h1>
        <p class="text-muted mb-0">
          Rekap titik umbul, waterpark, river tubing, dan waduk yang terhubung dengan basis data serta peta interaktif.
        </p>
      </div>
      <a href="tambah.php" class="btn btn-koi rounded-pill px-4">
        <i class="bi bi-plus-circle me-1"></i> Tambah Data
      </a>
    </div>

    <!-- Alert notifikasi hasil operasi tambah/hapus data -->
    <?php if ($flashMsg): ?>
      <div class="alert alert-<?= htmlspecialchars($flashType, ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show rounded-3" role="alert">
        <?= htmlspecialchars($flashMsg, ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    <?php endif; ?>

    <!-- Info jumlah baris & kolom pencarian cepat -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div class="small text-muted fw-semibold" id="rowCountText">
        Menampilkan <?= count($rows) ?> destinasi
      </div>
      <div class="d-flex align-items-center gap-2">
        <label for="searchTable" class="mb-0 fw-semibold" style="color:#002F6C; font-size:0.92rem;">Cari:</label>
        <input type="text" id="searchTable" class="search-pill" placeholder="Ketik nama atau kecamatan...">
      </div>
    </div>

    <!-- Tabel rekap data wisata air -->
    <div class="table-full-wrap">
      <table class="table-tirta" id="wisataTable">
        <thead>
          <tr>
            <th style="width:58px;">No</th>
            <th style="width:96px;">Foto</th>
            <th style="min-width:170px;">Nama Tempat</th>
            <th style="min-width:130px;">Jenis</th>
            <th style="min-width:115px;">Kecamatan</th>
            <th style="min-width:155px;">Tiket Masuk</th>
            <th style="min-width:120px;">Jam Buka</th>
            <th style="min-width:210px;">Koordinat (Lat, Lon)</th>
            <th class="text-center" style="width:175px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr class="empty-row">
              <td colspan="9" class="text-center py-4 text-muted">Belum ada data destinasi tersimpan.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $idx => $r): ?>
              <?php
                // Sanitasi field & format koordinat 5 desimal khusus tampilan tabel
                $id = (int) $r['id'];
                $nama = (string) ($r['nama_tempat'] ?? '-');
                $jenis = trim((string) ($r['jenis'] ?? ''));
                $kecamatan = (string) ($r['kecamatan'] ?? '-');
                $tiket = (string) ($r['tiket_masuk'] ?? '-');
                $jamBuka = (string) ($r['jam_buka'] ?? '-');
                $latText = is_numeric($r['latitude'] ?? null)
                    ? number_format((float) $r['latitude'], 5, '.', '')
                    : '-';
                $lonText = is_numeric($r['longitude'] ?? null)
                    ? number_format((float) $r['longitude'], 5, '.', '')
                    : '-';
                $foto = basename((string) ($r['foto'] ?? 'default-umbul.jpg'));
                if ($foto === '') {
                    $foto = 'default-umbul.jpg';
                }
              ?>
              <tr class="data-row">
                <td class="fw-bold text-center"><?= $idx + 1 ?></td>
                <td>
                  <img src="assets/img/<?= rawurlencode($foto) ?>"
                       alt="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                       class="table-foto"
                       onerror="this.src='assets/img/default-umbul.jpg'">
                </td>
                <td class="nama-destinasi"><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <?php if ($jenis !== ''): ?>
                    <span class="badge-jenis <?= kelasBadgeJenis($jenis) ?>">
                      <?= htmlspecialchars($jenis, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($kecamatan, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($tiket, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($jamBuka, ENT_QUOTES, 'UTF-8') ?></td>
                <td class="coord-text">
                  <?= htmlspecialchars($latText, ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars($lonText, ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td class="text-center">
                  <div class="d-inline-flex align-items-center justify-content-center gap-1">
                    <!-- Arahkan ke peta dengan fokus ID & nama destinasi -->
                    <a href="map.html?id=<?= $id ?>&amp;fokus=<?= rawurlencode($nama) ?>"
                       class="btn-peta-pill" title="Lihat di Peta">
                      <i class="bi bi-geo-alt-fill"></i> Peta
                    </a>
                    <!-- Hapus data via POST ke hapus.php dengan konfirmasi browser -->
                    <form method="POST" action="hapus.php" class="m-0"
                          onsubmit="return confirm('Hapus destinasi ini dari basis data?');">
                      <input type="hidden" name="id" value="<?= $id ?>">
                      <button type="submit" class="btn-hapus-pill" title="Hapus Data">
                        <i class="bi bi-trash-fill"></i> Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Pencarian baris tabel secara real-time di sisi klien tanpa reload halaman
    const searchInput = document.getElementById('searchTable');
    const dataRows = Array.from(document.querySelectorAll('#wisataTable tbody .data-row'));
    const rowCountText = document.getElementById('rowCountText');

    searchInput.addEventListener('input', function () {
      const q = this.value.trim().toLowerCase();
      let visible = 0;

      dataRows.forEach(row => {
        const match = row.textContent.toLowerCase().includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
      });

      rowCountText.textContent = q
        ? `Menampilkan ${visible} dari ${dataRows.length} destinasi`
        : `Menampilkan ${dataRows.length} destinasi`;
    });
  </script>
</body>
</html>
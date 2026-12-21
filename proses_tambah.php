<?php
session_start();
require_once 'config/koneksi.php';

if (empty($_SESSION['tirta_admin'])) {
    header('Location: tambah.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

function kembaliTambah(string $msg, string $type = 'danger'): void
{
    $_SESSION['flash_msg'] = $msg;
    $_SESSION['flash_type'] = $type;
    header('Location: tambah.php');
    exit;
}

$nama = trim($_POST['nama_tempat'] ?? '');
$jenis = trim($_POST['jenis'] ?? '');
$kecamatan = trim($_POST['kecamatan'] ?? '');
$tiket = trim($_POST['tiket_masuk'] ?? '');
$jam = trim($_POST['jam_buka'] ?? '');
$latRaw = trim($_POST['latitude'] ?? '');
$lonRaw = trim($_POST['longitude'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($nama === '' || $jenis === '' || $kecamatan === '' || $tiket === '' || $jam === '' || $latRaw === '' || $lonRaw === '') {
    kembaliTambah('Semua kolom bertanda * wajib diisi.');
}

if (!is_numeric($latRaw) || !is_numeric($lonRaw)) {
    kembaliTambah('Latitude dan Longitude harus berupa angka valid.');
}

$lat = (float) $latRaw;
$lon = (float) $lonRaw;

$fotoNama = 'default-umbul.jpg';
$imgDir = __DIR__ . '/assets/img';

if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        kembaliTambah('Gagal mengunggah file foto.');
    }

    if ($_FILES['foto']['size'] > 3 * 1024 * 1024) {
        kembaliTambah('Ukuran foto maksimal 3 MB.');
    }

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        kembaliTambah('Format foto harus JPG, JPEG, PNG, atau WEBP.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $_FILES['foto']['tmp_name']) : '';
    if ($finfo) {
        finfo_close($finfo);
    }
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMime, true)) {
        kembaliTambah('File yang diunggah bukan gambar valid.');
    }

    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($nama));
    $slug = trim($slug, '-') ?: 'umbul';
    $fotoNama = $slug . '-' . time() . '.' . $ext;
    $tujuan = $imgDir . '/' . $fotoNama;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
        kembaliTambah('Gagal memindahkan foto ke folder assets/img/.');
    }
}

$sql = "INSERT INTO wisata_air
        (nama_tempat, jenis, kecamatan, tiket_masuk, jam_buka, latitude, longitude, deskripsi, foto)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    kembaliTambah('Gagal menyiapkan query database.');
}

mysqli_stmt_bind_param(
    $stmt,
    'sssssddss',
    $nama,
    $jenis,
    $kecamatan,
    $tiket,
    $jam,
    $lat,
    $lon,
    $deskripsi,
    $fotoNama
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    kembaliTambah("Destinasi \"$nama\" berhasil ditambahkan dan langsung tampil di peta, katalog, serta tabel.", 'success');
}

$err = mysqli_error($conn);
mysqli_stmt_close($stmt);
kembaliTambah('Gagal menyimpan data: ' . $err);
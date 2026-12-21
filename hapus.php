<?php
// Mengaktifkan session untuk mengirim pesan notifikasi (flash message) ke table.php
session_start();
require_once __DIR__ . '/config/koneksi.php';

// Menolak akses langsung via GET agar hapus data hanya lewat form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: table.php');
    exit;
}

// Validasi ID harus berupa bilangan bulat positif
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    $_SESSION['flash_msg'] = 'ID destinasi tidak valid.';
    $_SESSION['flash_type'] = 'danger';
    header('Location: table.php');
    exit;
}

// Mengambil nama file foto terlebih dahulu sebelum record dihapus dari database
$foto = null;
$cek = mysqli_prepare($conn, 'SELECT foto FROM wisata_air WHERE id = ?');
if ($cek) {
    mysqli_stmt_bind_param($cek, 'i', $id);
    mysqli_stmt_execute($cek);
    mysqli_stmt_bind_result($cek, $foto);
    mysqli_stmt_fetch($cek);
    mysqli_stmt_close($cek);
}

// Menghapus baris data memakai prepared statement (mencegah SQL injection)
$del = mysqli_prepare($conn, 'DELETE FROM wisata_air WHERE id = ?');
if (!$del) {
    $_SESSION['flash_msg'] = 'Gagal menyiapkan query hapus: ' . mysqli_error($conn);
    $_SESSION['flash_type'] = 'danger';
    header('Location: table.php');
    exit;
}

mysqli_stmt_bind_param($del, 'i', $id);
$ok = mysqli_stmt_execute($del);
$affected = mysqli_stmt_affected_rows($del);
$err = mysqli_stmt_error($del);
mysqli_stmt_close($del);

// Jika penghapusan sukses, hapus file foto unggahan (kecuali aset bawaan yang dilindungi)
if ($ok && $affected > 0) {
    $protectedFiles = [
        '',
        'default-umbul.jpg',
        'hero-umbul.jpg',
        'umbul-ponggok.jpg',
        'umbul-manten.jpg',
        'umbul-cokro.jpg',
    ];
    $namaFoto = $foto ? basename($foto) : '';
    if ($namaFoto !== '' && !in_array($namaFoto, $protectedFiles, true)) {
        $filePath = __DIR__ . '/assets/img/' . $namaFoto;
        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }
    $_SESSION['flash_msg'] = 'Data destinasi berhasil dihapus.';
    $_SESSION['flash_type'] = 'success';
} elseif ($ok && $affected === 0) {
    $_SESSION['flash_msg'] = 'Data tidak ditemukan atau sudah terhapus.';
    $_SESSION['flash_type'] = 'warning';
} else {
    $_SESSION['flash_msg'] = 'Gagal menghapus data destinasi: ' . $err;
    $_SESSION['flash_type'] = 'danger';
}

// Kembali ke halaman tabel dengan status notifikasi
header('Location: table.php');
exit;
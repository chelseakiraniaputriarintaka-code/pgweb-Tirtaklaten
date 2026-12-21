<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/koneksi.php';

$sql = 'SELECT id, nama_tempat, jenis, kecamatan, tiket_masuk, jam_buka, latitude, longitude, foto
        FROM wisata_air
        ORDER BY id DESC';
$res = mysqli_query($conn, $sql);

if (!$res) {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal mengambil data wisata']);
    exit;
}

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $row['id'] = (int) $row['id'];
    $data[] = $row;
}
mysqli_free_result($res);

echo json_encode($data, JSON_UNESCAPED_UNICODE);
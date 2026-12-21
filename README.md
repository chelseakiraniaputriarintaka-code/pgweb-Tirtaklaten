# TirtaKlaten WebGIS

Aplikasi Sistem Informasi Geografis (WebGIS) berbasis web untuk memetakan, menelusuri, dan mengelola data destinasi wisata air di Kabupaten Klaten (umbul, *waterpark*, *river tubing*, dan waduk), terintegrasi dengan basis data MySQL, API PHP (`api/get_wisata.php`), peta interaktif LeafletJS, serta layanan *layer* spasial GeoServer WMS.

> Proyek akhir mata kuliah Pemrograman Geospasial Web (PGWEB) — D4 Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada.

## Fitur Utama

- **Beranda (`index.html`)**: Ringkasan profil TirtaKlaten WebGIS dan navigasi cepat ke fitur utama.
- **Peta Interaktif (`map.html`)**: Visualisasi sebaran titik wisata air, dukungan fokus destinasi berdasarkan parameter URL (`id` dan `fokus`), serta integrasi *layer* spasial (batas administrasi, sungai, jalan, dan GeoServer WMS).
- **Data Tabel (`table.php`)**: Rekap data wisata air dengan pencarian cepat di sisi klien, *badge* kategori, tautan fokus ke peta, notifikasi *flash message*, dan aksi hapus berbasis `POST` (`hapus.php`).
- **Katalog & Input Data (`destinasi.php`, `tambah.php`, `proses_tambah.php`, `tentang.php`)**: Tampilan daftar destinasi, formulir penambahan data, pemrosesan input ke basis data, serta informasi sumber data geospasial.
- **Endpoint API (`api/get_wisata.php`)**: Penyedia data wisata air untuk kebutuhan sinkronisasi tampilan dan peta.

## Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, Bootstrap 5, Bootstrap Icons, JavaScript, LeafletJS
- **Backend**: PHP, MySQL / MariaDB (`mysqli`)
- **Geospasial**: GeoServer WMS, data batas administrasi/sungai/jalan (Ina-Geoportal & Geoportal Klaten)
- **Lingkungan Lokal**: XAMPP (Apache & MySQL), Visual Studio Code, Git & GitHub

## Struktur Proyek

```text
project_uas/
├── api/
│   └── get_wisata.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── img/
│       ├── default-umbul.jpg
│       ├── hero-umbul.jpg
│       ├── new-river-moon.jpg
│       ├── rowo-jombor.jpg
│       └── ...
├── config/
│   └── koneksi.php
├── docs/
│   ├── beranda1.png
│   ├── beranda2.png
│   ├── beranda3.png
│   ├── destinasi1.png
│   ├── destinasi2.png
│   ├── destinasi3.png
│   ├── destinasi4.png
│   ├── peta.png
│   ├── tabeldata1.png
│   ├── tabeldata2.png
│   ├── tambahdata.png
│   ├── tentangweb1.png
│   └── tentangweb2.png
├── destinasi.php
├── hapus.php
├── index.html
├── map.html
├── proses_tambah.php
├── table.php
├── tambah.php
└── tentang.php
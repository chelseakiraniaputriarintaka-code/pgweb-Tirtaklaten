# 🌊 TirtaKlaten WebGIS — Jelajahi Kesegaran Wisata Air Kabupaten Klaten!

## 1. Nama dan Deskripsi Produk
**TirtaKlaten WebGIS** adalah aplikasi Sistem Informasi Geografis berbasis web yang dirancang buat memetakan, menelusuri, dan mengelola berbagai destinasi wisata air seru di Kabupaten Klaten—mulai dari umbul mata air jernih, *waterpark*, *river tubing*, hingga waduk! Setiap titik destinasi dilengkapi informasi jenis wisata, kecamatan, harga tiket masuk, jam operasional, foto destinasi, serta titik koordinat akurat yang terhubung langsung dengan peta interaktif.

Produk ini dibuat sebagai **Proyek Akhir Responsi Praktikum Pemrograman Geospasial: Web (2026/2027)**, Program Studi **D4 (Sarjana Terapan) Sistem Informasi Geografis**, Departemen Teknologi Kebumian, Sekolah Vokasi, **Universitas Gadjah Mada**.

Halaman dan fitur seru yang tersedia:
- **Beranda (`index.html`)**: Halaman pembuka yang menampilkan profil singkat TirtaKlaten WebGIS, sorotan destinasi wisata air, dan navigasi cepat ke seluruh fitur.
- **Peta Interaktif (`map.html`)**: Visualisasi sebaran titik wisata air dengan *basemap* interaktif, fitur fokus otomatis ke lokasi tertentu lewat parameter URL (`id` dan `fokus`), serta integrasi *layer* spasial GeoServer WMS (batas administrasi kecamatan, jaringan sungai, dan jaringan jalan).
- **Data Tabel (`table.php`)**: Rekap lengkap seluruh destinasi dari database MySQL, lengkap dengan fitur **pencarian cepat *real-time***, *badge* kategori warna-warni, tombol pintas **Peta**, notifikasi *flash message*, serta aksi **Hapus** yang aman menggunakan metode `POST` (`hapus.php`).
- **Katalog Destinasi (`destinasi.php`)**: Tampilan daftar destinasi wisata air yang lebih visual dan nyaman dijelajahi beserta fotonya.
- **Tambah Data (`tambah.php` & `proses_tambah.php`)**: Formulir praktis untuk menambahkan destinasi wisata air baru agar langsung tersimpan ke database MySQL dan tampil di tabel maupun peta.
- **Tentang Web (`tentang.php`)**: Informasi latar belakang pembuatan aplikasi serta rincian sumber data spasial yang digunakan.

## 2. Teknologi Pembangun
| Komponen | Teknologi |
| :--- | :--- |
| Tampilan | HTML5 & CSS3 |
| Kerangka UI | Bootstrap 5.3 & Bootstrap Icons |
| Peta Interaktif | Leaflet JS |
| Logika Sisi Klien | JavaScript (DOM & pencarian *real-time*) |
| Backend & API | PHP (`api/get_wisata.php`) |
| Database | MySQL / MariaDB (`mysqli`) |
| Layanan Peta | GeoServer (WMS) |
| Lingkungan Lokal | XAMPP (Apache & MySQL), Visual Studio Code, Git & GitHub |

## 3. Sumber Data
- **Data destinasi wisata air:** Data titik lokasi, jam buka, tiket masuk, dan foto destinasi wisata air di Kabupaten Klaten yang dikelola di tabel `wisata_air` pada database MySQL.
- **Batas administrasi kecamatan:** Data spasial batas kecamatan Kabupaten Klaten dari **Ina-Geoportal** (disajikan melalui GeoServer WMS).
- **Jaringan sungai & jalan:** Data spasial jaringan sungai (sumber mata air) dan jaringan jalan dari **Geoportal Kabupaten Klaten** (disajikan melalui GeoServer WMS).
- **Peta dasar:** *Basemap* web interaktif pada Leaflet JS.

## 4. Tangkapan Layar

**Beranda (`index.html`)**

| Beranda 1 | Beranda 2 | Beranda 3 |
| :---: | :---: | :---: |
| ![Beranda 1](docs/beranda1.png) | ![Beranda 2](docs/beranda2.png) | ![Beranda 3](docs/beranda3.png) |

**Katalog Destinasi (`destinasi.php`)**

| Destinasi 1 | Destinasi 2 |
| :---: | :---: |
| ![Destinasi 1](docs/destinasi1.png) | ![Destinasi 2](docs/destinasi2.png) |
| ![Destinasi 3](docs/destinasi3.png) | ![Destinasi 4](docs/destinasi4.png) |

**Peta Interaktif (`map.html`)**

![Peta Interaktif](docs/peta.png)

**Data Tabel (`table.php`)**

| Tabel Data 1 | Tabel Data 2 |
| :---: | :---: |
| ![Tabel Data 1](docs/tabeldata1.png) | ![Tabel Data 2](docs/tabeldata2.png) |

**Tambah Data (`tambah.php`)**

![Tambah Data](docs/tambahdata.png)

**Tentang Web (`tentang.php`)**

| Tentang 1 | Tentang 2 |
| :---: | :---: |
| ![Tentang 1](docs/tentangweb1.png) | ![Tentang 2](docs/tentangweb2.png) |

> *Catatan: Pastikan ekstensi file (`.png`/`.jpg`) di atas sama persis dengan yang ada di folder `docs/` ya!*

## 5. Cara Menjalankan
1. Pasang **XAMPP**, lalu nyalakan layanan **Apache** dan **MySQL**.
2. Pastikan folder proyek berada di `C:\xampp\htdocs\pgweb\project_uas`.
3. Buka `http://localhost/phpmyadmin`, buat database, lalu siapkan tabel `wisata_air`.
4. Sesuaikan pengaturan koneksi database pada `config/koneksi.php` bila MySQL memakai *password*.
5. Nyalakan **GeoServer** lokal agar *layer* WMS (batas kecamatan, sungai, dan jalan) dapat tampil dengan sempurna di peta.
6. Buka `http://localhost/pgweb/project_uas/index.html` di peramban.

## 6. Struktur Folder
```text
project_uas/
├── api/
│   └── get_wisata.php        # Endpoint data wisata air untuk peta
├── assets/
│   ├── css/
│   │   └── style.css         # Gaya tampilan kustom TirtaKlaten
│   └── img/                  # Koleksi foto destinasi wisata air
├── config/
│   └── koneksi.php           # Konfigurasi koneksi database MySQL
├── docs/                     # Tangkapan layar dokumentasi README
├── destinasi.php             # Halaman katalog destinasi
├── hapus.php                 # Proses hapus data destinasi (POST)
├── index.html                # Halaman beranda (landing page)
├── map.html                  # Peta interaktif (Leaflet + GeoServer WMS)
├── proses_tambah.php         # Proses simpan destinasi baru ke database
├── table.php                 # Tabel rekap data + pencarian cepat
├── tambah.php                # Formulir tambah destinasi baru
├── tentang.php               # Halaman informasi aplikasi & sumber data
└── README.md

## 7. Poster Proyek
- **Poster TirtaKlaten WebGIS:** [Buka Poster di Canva](https://canva.link/r1mf72tzd5pz624)

## 8. Keterbatasan
- Formulir tambah dan hapus data belum dilengkapi sistem *login* atau autentikasi pengguna, sehingga paling aman digunakan untuk lingkungan lokal atau demonstrasi tugas.
- Harga tiket masuk, jam buka, dan ketersediaan fasilitas dapat berubah sewaktu-waktu sesuai kebijakan pengelola masing-masing destinasi.
- Tampilan *layer* WMS bergantung pada ketersediaan serta aksesibilitas layanan GeoServer yang aktif.

## 9. Identitas Penyusun
- **Nama:** Chelsea Kirania Putri Arintaka
- **NIM:** 25/557897/SV/26251
- **Program Studi:** D4 (Sarjana Terapan) Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada
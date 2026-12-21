# 🌊 TirtaKlaten WebGIS — Jelajahi Kesegaran Wisata Air Kabupaten Klaten!

Aplikasi Sistem Informasi Geografis (WebGIS) berbasis web untuk memetakan, menelusuri, dan mengelola destinasi wisata air seru di Kabupaten Klaten—mulai dari umbul mata air jernih, *waterpark*, *river tubing*, hingga waduk. Setiap titik destinasi terhubung dengan basis data MySQL, API PHP (`api/get_wisata.php`), peta interaktif Leaflet JS, serta *layer* GeoServer WMS.

> Proyek Akhir Responsi Praktikum Pemrograman Geospasial: Web (2026/2027) — D4 (Sarjana Terapan) Sistem Informasi Geografis, Departemen Teknologi Kebumian, Sekolah Vokasi, Universitas Gadjah Mada.

## Fitur Utama

- **Beranda (`index.html`)**: Profil singkat TirtaKlaten WebGIS, sorotan destinasi, dan navigasi cepat.
- **Peta Interaktif (`map.html`)**: Sebaran titik wisata air, fokus lokasi via parameter URL (`id` dan `fokus`), serta *layer* GeoServer WMS (batas administrasi kecamatan, sungai, dan jalan)[cite: 1, 7, 8].
- **Data Tabel (`table.php`)**: Rekap data dengan pencarian *real-time*, *badge* kategori, tombol fokus peta, *flash message*, dan hapus berbasis `POST` (`hapus.php`)[cite: 1, 8].
- **Katalog & Input Data (`destinasi.php`, `tambah.php`, `proses_tambah.php`, `tentang.php`)**: Tampilan katalog foto, formulir tambah destinasi, penyimpanan ke database, dan informasi sumber data[cite: 1, 7, 8].

## Teknologi Pembangun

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

## Sumber Data

- **Data destinasi wisata air**: Lokasi, jenis, tiket masuk, jam buka, koordinat, dan foto di tabel `wisata_air` (MySQL)[cite: 1, 8].
- **Batas administrasi kecamatan**: Ina-Geoportal (via GeoServer WMS)[cite: 7, 8].
- **Jaringan sungai & jalan**: Geoportal Kabupaten Klaten (via GeoServer WMS)[cite: 7, 8].
- **Peta dasar**: *Basemap* web interaktif pada Leaflet JS[cite: 1, 8].

## Tangkapan Layar

### Beranda (`index.html`)

![Beranda 1](docs/beranda1.png)

![Beranda 2](docs/beranda2.png)

![Beranda 3](docs/beranda3.png)

### Katalog Destinasi (`destinasi.php`)

![Destinasi 1](docs/destinasi1.png)

![Destinasi 2](docs/destinasi2.png)

![Destinasi 3](docs/destinasi3.png)

![Destinasi 4](docs/destinasi4.png)

### Peta Interaktif (`map.html`)

![Peta Interaktif](docs/peta.png)

### Data Tabel (`table.php`)

![Tabel Data 1](docs/tabeldata1.png)

![Tabel Data 2](docs/tabeldata2.png)

### Tambah Data (`tambah.php`)

![Tambah Data](docs/tambahdata.png)

### Tentang Web (`tentang.php`)

![Tentang 1](docs/tentangweb1.png)

![Tentang 2](docs/tentangweb2.png)

> Sesuaikan ekstensi (`.png`/`.jpg`) dengan nama file asli di folder `docs/`[cite: 9].

## Poster Proyek

- **Poster TirtaKlaten WebGIS**: [Buka Poster di Canva](https://canva.link/r1mf72tzd5pz624)[cite: 10]

## Cara Menjalankan

1. Nyalakan **Apache** dan **MySQL** di XAMPP.
2. Letakkan proyek di `C:\xampp\htdocs\pgweb\project_uas`[cite: 5, 6].
3. Siapkan database dan tabel `wisata_air` di phpMyAdmin sesuai `config/koneksi.php`[cite: 1, 5, 8].
4. Aktifkan **GeoServer** bila ingin menampilkan *layer* WMS[cite: 7, 8].
5. Buka `http://localhost/pgweb/project_uas/index.html`[cite: 1, 5].

## Struktur Folder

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

```

## Poster Proyek

- **Poster TirtaKlaten WebGIS**: [Buka Poster di Canva](https://canva.link/r1mf72tzd5pz624)

## Kelebihan & Kekurangan

### Kelebihan
- Terhubung langsung antara database MySQL, tabel CRUD (`tambah.php`, `table.php`, `hapus.php`), dan peta interaktif (`map.html`).
- Menggabungkan titik wisata air dengan *layer* spasial pendukung (administrasi, sungai, jalan) lewat GeoServer WMS.
- Pencarian tabel *real-time*, *badge* kategori, dan navigasi fokus ke titik peta memudahkan presentasi.

### Kekurangan
- Belum ada sistem *login* atau autentikasi pada form tambah/hapus data, sehingga paling aman dipakai untuk lokal atau demo.
- Tarif tiket, jam buka, dan ketersediaan *layer* WMS bergantung pada pembaruan pengelola serta layanan GeoServer yang aktif.

## Identitas Penyusun

- **Nama**: Chelsea Kirania Putri Arintaka
- **NIM**: 25/557897/SV/26251
- **Program Studi**: D4 (Sarjana Terapan) Sistem Informasi Geografis, Sekolah Vokasi, Universitas Gadjah Mada
# Website Informasi Sulawesi Selatan

Website ini berisi informasi lengkap tentang Sulawesi Selatan, meliputi perkenalan singkat, sejarah, dan kebudayaan daerah.

## Fitur

- **Beranda**: Halaman utama dengan informasi singkat tentang Sulawesi Selatan
- **Sejarah**: Timeline sejarah Sulawesi Selatan dengan data dari database MySQL
- **Kebudayaan**: Koleksi kebudayaan lokal termasuk seni, tradisi, kuliner, dan warisan maritim
- **Database Integration**: Terkoneksi langsung dengan MySQL dan dapat dikelola melalui PhpMyAdmin

## Struktur Folder

```
web sulsel/
├── index.php              # Halaman utama
├── history.php            # Halaman sejarah
├── culture.php            # Halaman kebudayaan
├── tourism.php            # Halaman wisata
├── config.php             # Konfigurasi database
├── css/
│   └── style.css          # Stylesheet utama
├── js/
│   └── script.js          # Script JavaScript
├── api/
│   ├── get-sejarah.php    # API untuk data sejarah (JSON)
│   ├── get-kebudayaan.php # API untuk data kebudayaan (JSON)
│   └── get-wisata.php     # API untuk data wisata (JSON)
└── database/
    └── db.sql             # File SQL untuk setup database
```

## Cara Instalasi

### 1. Setup Database

- Buka PhpMyAdmin (http://localhost/phpmyadmin)
- Buat database baru atau import file `database/db.sql`
- Pastikan database bernama `web_sulsel`

Atau jalankan query berikut di PhpMyAdmin:
```sql
-- Salin semua isi dari file database/db.sql dan jalankan di PhpMyAdmin
```

### 2. Konfigurasi Koneksi

Edit file `config.php` jika diperlukan:
```php
$localhost = "localhost";
$username = "root";
$password = "";  // Sesuaikan dengan password MySQL Anda
$database = "web_sulsel";
```

### 3. Akses Website

Buka browser dan akses:
```
http://localhost/web%20sulsel/
```

## Tabel Database

### Tabel `sejarah`
- id: PRIMARY KEY, AUTO_INCREMENT
- judul: Judul peristiwa sejarah
- konten: Isi/penjelasan peristiwa
- tahun: Tahun terjadinya peristiwa
- created_at: Timestamp pembuatan record

### Tabel `kebudayaan`
- id: PRIMARY KEY, AUTO_INCREMENT
- nama_budaya: Nama budaya/tradisi
- deskripsi: Penjelasan budaya
- kategori: Kategori (Seni Pertunjukan, Kuliner, Arsitektur, dll)
- asal_daerah: Daerah asal budaya
- created_at: Timestamp pembuatan record

### Tabel `wisata`
- id: PRIMARY KEY, AUTO_INCREMENT
- nama_wisata: Nama destinasi wisata
- deskripsi: Penjelasan detail tentang wisata
- lokasi: Lokasi geografis wisata
- kategori: Kategori wisata (Alam & Satwa Liar, Pantai & Rekreasi, Bahari & Snorkeling, dll)
- jam_buka: Jam operasional wisata
- harga_tiket: Harga tiket masuk
- rating: Rating wisata (1-5 bintang)
- created_at: Timestamp pembuatan record

## API Endpoints

###

### Dapatkan Data Wisata
```
GET /api/get-wisata.php
GET /api/get-wisata.php?kategori=Pantai%20%26%20Rekreasi
Response: JSON array dengan data wisata (terurut berdasarkan rating)
```

## Daftar Destinasi Wisata

Website mencakup 10 destinasi wisata utama Sulawesi Selatan:

1. **Taman Nasional Komodo** - Alam & Satwa Liar, Rating: 4.8/5
2. **Pantai Losari Makassar** - Pantai & Rekreasi, Rating: 4.7/5
3. **Pulau Samalona** - Bahari & Snorkeling, Rating: 4.6/5
4. **Benteng Rotterdam** - Bersejarah & Budaya, Rating: 4.5/5
5. **Kepulauan Spermonde** - Bahari & Diving, Rating: 4.7/5
6. **Tana Toraja** - Budaya &  dan wisata
- Filter wisata berdasarkan kategori
- Rating dan informasi lengkap untuk setiap destinasi
- Saran paket wisata dengan harga estimasi
- Tips berwisata yang bergunaAlam, Rating: 4.8/5
7. **Makam Syekh Yusuf** - Religius & Sejarah, Rating: 4.4/5
8. **Taman Laut Ujung Pandang** - Bahari & Konservasi, Rating: 4.6/5
9. **Cagar Alam Pulau Buton** - Alam & Geologi, Rating: 4.3/5
10. **Pulau Butung** - Alam & Petualangan, Rating: 4.5/5 Dapatkan Data Sejarah
```
GET /api/get-sejarah.php
Response: JSON array dengan semua data sejarah
```

### Dapatkan Data Kebudaya/hapus data sejarah, kebudayaan, dan wisata
- Sistem pencarian destinasi wisata
- Galeri foto destinasi wisata
- Sistem rating dan ulasan dari pengunjung
- Peta interaktif untuk lokasi wisata
- Booking online untuk paket wisata
- User authentication dan login
- Export data ke PDF
- Integrasi dengan Google Maps

## Fitur Teknis

- Responsive design untuk desktop, tablet, dan mobile
- Smooth scrolling dan animasi
- Timeline interaktif untuk sejarah
- Grid layout untuk kebudayaan
- Integrasi MySQL dengan PHP
- REST API untuk data retrieval
- CSS Grid dan Flexbox

## Persyaratan

- XAMPP atau server lokal dengan PHP 7.0+
- MySQL 5.7+
- Browser modern dengan JavaScript enabled

## Pengembangan Lebih Lanjut

Anda dapat menambahkan fitur berikut:
- Form untuk menambah/edit data sejarah dan kebudayaan
- Sistem pencarian
- Galeri foto
- Sistem komentar
- User authentication
- Export data ke PDF

## Catatan

Semua data awal sudah tersedia dalam file `database/db.sql`. Setelah import, website siap digunakan.

## Kontak & Support

Untuk pertanyaan atau perbaikan, silakan hubungi pengembang website.

---
**Created**: 2024
**Last Updated**: 2024

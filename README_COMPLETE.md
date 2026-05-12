# 🌴 Website Informasi Sulawesi Selatan

## 📌 Versi Terbaru dengan Fitur Lengkap

**Status:** ✅ FULLY OPERATIONAL

Selamat datang di website informatif tentang Sulawesi Selatan! Website ini menyediakan informasi lengkap tentang sejarah, kebudayaan, wisata, dan produk unggulan Sulawesi Selatan dengan interface yang modern dan mendukung dua bahasa.

---

## ✨ Fitur Utama

### 🌍 Pengalihan Bahasa (Language Switching)
- **Bahasa yang Didukung:** Indonesian (ID) & English (EN)
- **Cara Menggunakan:** Klik tombol **ID/EN** di navbar setiap halaman
- **Berlaku untuk:** Semua halaman website termasuk admin panel
- **Persistent:** Setting bahasa akan disimpan dalam session

### 🖼️ Manajemen Gambar (Image Management)
- **Upload Interface:** Admin panel yang user-friendly
- **Direct Database Editing:** Edit langsung di phpMyAdmin
- **Kategori:** Sejarah, Kebudayaan, Wisata
- **Format Supported:** JPG, PNG, GIF (Max 5MB)
- **Storage:** Otomatis disimpan di folder `assets/images/`

### 📊 Database Integration
- **Database:** MySQL (web_sulsel)
- **Tabel Utama:** sejarah, kebudayaan, wisata, merchandise
- **Image Columns:** Tersedia di setiap tabel untuk menyimpan path file
- **Content Protection:** ✅ Semua konten terlindungi (tidak ada penghapusan)

### 🎨 Professional Design
- **Framework:** Bootstrap 5.3.0
- **Icons:** Font Awesome 6.4.0
- **Responsive:** Mobile-friendly di semua perangkat
- **Styling:** Custom CSS dengan gradients & animations

### 📱 Multiple Pages

| Halaman | URL | Deskripsi |
|---------|-----|-----------|
| 🏠 Beranda | `/index.php` | Halaman utama dengan info ringkas Sulsel |
| 📚 Sejarah | `/history.php` | Timeline sejarah Sulawesi Selatan |
| 🎭 Kebudayaan | `/culture.php` | Warisan budaya & tradisi lokal |
| 🗺️ Wisata | `/tourism.php` | Destinasi wisata unggulan |
| 🛍️ Produk | `/merchandise.php` | Merchandise & produk berkualitas |
| ⚙️ Admin | `/admin.php` | Panel admin untuk upload gambar |

---

## 🚀 QUICK START GUIDE

### 1️⃣ Inisialisasi Database

**Sangat Penting! Jalankan ini terlebih dahulu:**

```
http://localhost/web%20sulsel/setup-database.php
```

Halaman ini akan:
- ✓ Menambahkan kolom `gambar` ke database
- ✓ Membuat folder `assets/images/`
- ✓ Verifikasi semua konfigurasi

### 2️⃣ Verifikasi Sistem

Cek status lengkap di:
```
http://localhost/web%20sulsel/system-status.php
```

### 3️⃣ Test Language Switching

- Buka: `http://localhost/web%20sulsel/index.php`
- Klik tombol **ID/EN** untuk mengganti bahasa
- Verifikasi semua text berubah

### 4️⃣ Upload Gambar

**Via Admin Panel:**
```
http://localhost/web%20sulsel/admin.php
→ Pilih kategori
→ Klik tombol Upload
→ Pilih file gambar
→ Klik Upload
```

**Via phpMyAdmin:**
```
http://localhost/phpmyadmin
→ Database: web_sulsel
→ Pilih tabel (sejarah/kebudayaan/wisata)
→ Edit baris yang diinginkan
→ Ubah kolom 'gambar' dengan path file
→ Simpan
```

---

## 📁 Struktur File

```
web sulsel/
│
├── 📄 Halaman Utama
│   ├── index.php                    # Beranda
│   ├── history.php                  # Sejarah
│   ├── culture.php                  # Kebudayaan
│   ├── tourism.php                  # Wisata
│   ├── merchandise.php              # Produk
│   ├── admin.php                    # Admin Panel
│   └── merchandise_fixed.php        # Merchandise backup
│
├── 🔧 Konfigurasi & Setup
│   ├── config.php                   # Database connection
│   ├── language.php                 # Language handler
│   ├── setup-database.php           # Database initialization
│   └── system-status.php            # System verification
│
├── 🌐 Language Files
│   └── lang/
│       ├── lang-id.php              # Indonesian translations
│       └── lang-en.php              # English translations
│
├── 🎨 Assets
│   ├── css/
│   │   └── style.css                # Styling utama
│   ├── js/
│   │   └── script.js                # JavaScript utilities
│   ├── images/
│   │   └── [uploaded images]        # Folder untuk gambar
│   └── foto web sulsel/             # Koleksi foto
│
├── 🗄️ Database
│   └── database/
│       ├── db_sulsel.sql            # Database schema
│       ├── add_images.sql           # Schema untuk gambar
│       └── update_db.sql            # Update scripts
│
├── 📚 API Endpoints
│   └── api/
│       ├── get-sejarah.php          # API untuk sejarah
│       ├── get-kebudayaan.php       # API untuk kebudayaan
│       ├── get-wisata.php           # API untuk wisata
│       └── get-merchandise.php      # API untuk merchandise
│
└── 📖 Dokumentasi
    ├── README.md                    # File ini
    ├── README_ENHANCED.md           # Enhanced documentation
    ├── SETUP_GUIDE_LENGKAP.md       # Setup guide lengkap
    ├── PHPMYADMIN_IMAGE_GUIDE.md    # phpMyAdmin image guide
    ├── MERCHANDISE_GUIDE.md         # Merchandise guide
    └── TODO.md                      # Todo list
```

---

## 🛠️ Teknologi yang Digunakan

### Backend
- **PHP** 7.4+ 
- **MySQL** Database
- **Apache** Web Server (XAMPP)

### Frontend
- **Bootstrap** 5.3.0
- **Font Awesome** 6.4.0
- **CSS3** dengan Responsive Design
- **JavaScript** (Vanilla)

### Tools
- **phpMyAdmin** untuk database management
- **XAMPP** untuk local development

---

## 📝 Language System

### Bagaimana Cara Kerjanya?

1. **Session-Based:** Language preference disimpan di session
2. **URL Parameter:** Bisa diset via `?lang=id` atau `?lang=en`
3. **Persistent:** Setting bahasa diingat selama session active
4. **Fallback:** Default ke Indonesian jika tidak ada parameter

### Translation Keys (100+)

Semua text di website dapat ditranslate melalui language files:

**Contoh Usage di PHP:**
```php
<?php echo t('home_title'); ?>
// Indonesian: "Selamat Datang di Sulawesi Selatan"
// English: "Welcome to South Sulawesi"
```

**Kategori Keys:**
- Navigation: `nav_home`, `nav_history`, `nav_culture`, dll
- Homepage: `home_title`, `home_about_*`, `home_explore`, dll
- Pages: `history_*`, `culture_*`, `tourism_*`, `product_*`
- Admin: `admin_*` untuk semua admin interface
- Buttons: `btn_*` untuk semua tombol
- Messages: `msg_*` untuk pesan sistem

---

## 🖼️ Image Management Details

### Kolom Gambar di Database

**Tabel Sejarah:**
```sql
gambar VARCHAR(255) DEFAULT NULL
-- Format: assets/images/history_{id}_{timestamp}.{ext}
```

**Tabel Kebudayaan:**
```sql
gambar VARCHAR(255) DEFAULT NULL
-- Format: assets/images/culture_{id}_{timestamp}.{ext}
```

**Tabel Wisata:**
```sql
gambar VARCHAR(255) DEFAULT NULL
-- Format: assets/images/tourism_{id}_{timestamp}.{ext}
```

### Upload Workflow

```
User Upload File
    ↓
Validate (Type, Size)
    ↓
Generate Filename (type_id_timestamp.ext)
    ↓
Move to assets/images/
    ↓
Save Path to Database
    ↓
Display in Website
```

### Direktori Gambar

```
assets/images/
├── history_1_1672531200.jpg
├── history_2_1672531300.jpg
├── culture_1_1672531400.png
├── culture_2_1672531500.gif
├── tourism_1_1672532000.jpg
└── tourism_2_1672532100.png
```

---

## ✅ Content Protection

✅ **Semua Konten Terlindungi & Tidak Dihapus**

- Setiap deskripsi untuk sejarah, kebudayaan, dan wisata tetap **utuh**
- Kolom gambar adalah **penambahan** bukan penggantian
- Field original: `judul`, `konten`, `deskripsi`, dll tetap ada
- **Database backward compatible** - bisa restore kapan saja

**Daftar Field yang Terlindungi:**

**Tabel sejarah:**
- ✓ judul (Title)
- ✓ konten (Content/Description)
- ✓ tahun (Year)
- ✓ created_at (Timestamp)
- **+ gambar** (Image - Baru ditambahkan)

**Tabel kebudayaan:**
- ✓ nama_budaya (Culture Name)
- ✓ deskripsi (Description)
- ✓ kategori (Category)
- ✓ asal_daerah (Origin Region)
- ✓ created_at (Timestamp)
- **+ gambar** (Image - Baru ditambahkan)

**Tabel wisata:**
- ✓ nama_wisata (Tourism Name)
- ✓ deskripsi (Description)
- ✓ lokasi (Location)
- ✓ kategori (Category)
- ✓ jam_buka (Opening Hours)
- ✓ harga_tiket (Ticket Price)
- ✓ rating (Rating)
- ✓ created_at (Timestamp)
- **+ gambar** (Image - Baru ditambahkan)

---

## 🎯 Use Cases

### Untuk Admin/Manager:
1. Upload gambar untuk setiap item melalui admin panel
2. Ubah bahasa tampilan website dengan 1 klik
3. Edit gambar langsung di phpMyAdmin jika perlu
4. Monitor system status dan database health

### Untuk End Users:
1. Membaca informasi Sulawesi Selatan dalam bahasa pilihan
2. Melihat gambar berkualitas untuk setiap destinasi wisata
3. Menjelajahi budaya lokal dengan interface yang menarik
4. Download atau share informasi yang ingin diketahui

---

## 🔗 Useful Links

### Admin Tools
- **Admin Panel:** `http://localhost/web%20sulsel/admin.php`
- **Database Setup:** `http://localhost/web%20sulsel/setup-database.php`
- **System Status:** `http://localhost/web%20sulsel/system-status.php`
- **phpMyAdmin:** `http://localhost/phpmyadmin`

### Documentation
- **Setup Guide:** [SETUP_GUIDE_LENGKAP.md](SETUP_GUIDE_LENGKAP.md)
- **Image Management:** [PHPMYADMIN_IMAGE_GUIDE.md](PHPMYADMIN_IMAGE_GUIDE.md)
- **Enhanced README:** [README_ENHANCED.md](README_ENHANCED.md)
- **Merchandise Guide:** [MERCHANDISE_GUIDE.md](MERCHANDISE_GUIDE.md)

### Database
- **Database File:** `/database/db_sulsel.sql`
- **Connection:** `config.php`

---

## 🆘 Troubleshooting

### Language tidak berubah?
1. Clear browser cache (Ctrl+Shift+Delete)
2. Check if `lang/lang-id.php` dan `lang/en.php` ada
3. Refresh halaman setelah klik tombol bahasa

### Gambar tidak tampil?
1. Verifikasi gambar sudah di-upload via admin panel
2. Check folder `assets/images/` apakah file ada
3. Cek di phpMyAdmin apakah path gambar benar di database

### Upload gambar gagal?
1. Pastikan file adalah JPG, PNG, atau GIF
2. Ukuran file harus kurang dari 5MB
3. Folder `assets/images/` harus memiliki write permission
4. Cek console browser (F12) untuk error message

### Tidak bisa akses phpMyAdmin?
1. Pastikan MySQL service sudah running
2. Buka: `http://localhost/phpmyadmin`
3. Jika tidak bisa, restart XAMPP

---

## 📊 Database Configuration

```php
// config.php
$host = 'localhost';
$db_name = 'web_sulsel';
$username = 'root';
$password = ''; // default XAMPP
$charset = 'utf8mb4';
```

### Credentials Default XAMPP:
- **Username:** root
- **Password:** (kosong)
- **Database:** web_sulsel

---

## 🎓 Learning Resources

### Untuk Memahami Language System:
- Buka `lang/lang-id.php` untuk melihat struktur translation
- Cek `language.php` untuk memahami mechanism
- Lihat `index.php` untuk contoh penggunaan `t()` function

### Untuk Memahami Image Management:
- Buka `admin.php` untuk melihat upload interface
- Cek `database/add_images.sql` untuk schema
- Lihat `history.php`, `culture.php`, `tourism.php` untuk display logic

### Untuk Mempelajari Bootstrap:
- https://getbootstrap.com/docs/5.3/
- Layout grid, components, utilities sudah digunakan di website

---

## 📞 Support & Help

### Jika Menemukan Masalah:
1. Check dokumentasi di folder ini
2. Lihat file TODO.md untuk known issues
3. Cek browser console (F12) untuk error messages
4. Verifikasi database connection via `system-status.php`
5. Pastikan semua setup steps sudah dijalankan

---

## ✨ Credits & Information

**Website:** Sulawesi Selatan Information Portal
**Version:** 2.0 (With Language Switching & Image Management)
**Last Updated:** 2024
**Status:** ✅ PRODUCTION READY

### Technology Stack:
- Frontend: Bootstrap 5, Font Awesome 6, Custom CSS
- Backend: PHP 7.4+, MySQL
- Tools: phpMyAdmin, XAMPP

---

## 📋 Summary of Features

| Fitur | Status | Deskripsi |
|-------|--------|-----------|
| Language Switching | ✅ Complete | ID/EN support di semua halaman |
| Image Management | ✅ Complete | Admin panel + phpMyAdmin direct edit |
| Responsive Design | ✅ Complete | Mobile-friendly di semua perangkat |
| Database Integration | ✅ Complete | MySQL dengan 4 tabel utama |
| Admin Panel | ✅ Complete | Upload interface untuk gambar |
| Content Protection | ✅ Complete | Semua konten original tetap utuh |
| Professional UI | ✅ Complete | Bootstrap 5 + Custom styling |
| Documentation | ✅ Complete | 4+ dokumentasi lengkap |

---

## 🎉 Next Steps

1. ✅ Jalankan `setup-database.php`
2. ✅ Verifikasi sistem di `system-status.php`
3. ✅ Test language switching di homepage
4. ✅ Upload gambar via admin panel
5. ✅ Verifikasi gambar tampil di halaman
6. ✅ Edit gambar via phpMyAdmin
7. ✅ Share website dengan publik!

---

**Terima kasih telah menggunakan Website Sulawesi Selatan!**

*Untuk informasi lebih detail, lihat SETUP_GUIDE_LENGKAP.md*

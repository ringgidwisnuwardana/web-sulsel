# 🚀 PANDUAN LENGKAP FITUR LANGUAGE SWITCHING & IMAGE MANAGEMENT

## 📋 Ringkasan Fitur yang Telah Diimplementasikan

✅ **Sistem Language Switching (ID/EN)**
- Pengalihan bahasa dari website langsung (tombol ID/EN)
- Dua language pack lengkap: Indonesian & English
- Sistem session-based yang persistent
- Berlaku di SEMUA halaman website

✅ **Image Management & Database Integration**
- Kolom gambar di database untuk: Sejarah, Kebudayaan, Wisata
- Admin panel untuk upload gambar
- Image dapat diubah langsung di phpMyAdmin
- File disimpan di folder `assets/images/`

✅ **Content Preservation**
- ✓ TIDAK ADA penghapusan/pengurangan konten
- ✓ Semua deskripsi tetap lengkap
- ✓ Gambar column adalah penambahan (bukan penggantian)
- ✓ Database backward compatible

---

## 🎯 LANGKAH-LANGKAH SETUP

### STEP 1: Inisialisasi Database ⚙️

**IMPORTANT:** Jalankan script ini terlebih dahulu!

1. Akses: `http://localhost/web%20sulsel/setup-database.php`
2. Tunggu sampai muncul pesan ✓ "Database Berhasil Dikonfigurasi"
3. Verifikasi kolom gambar sudah ada

**Apa yang dilakukan:**
- Menambahkan kolom `gambar` ke tabel: sejarah, kebudayaan, wisata
- Membuat direktori `assets/images/` untuk menyimpan file
- Aman untuk dijalankan berkali-kali (tidak akan error)

---

### STEP 2: Verifikasi Sistem 🔍

Akses halaman status:
`http://localhost/web%20sulsel/system-status.php`

Halaman ini akan menampilkan:
- ✓ Status koneksi database
- ✓ Language packs (Indonesian & English)
- ✓ Status kolom gambar di semua tabel
- ✓ File structure verification
- ✓ PHP configuration

---

### STEP 3: Test Language Switching 🌍

#### Di Homepage (index.php):
1. Buka: `http://localhost/web%20sulsel/index.php`
2. Perhatikan tombol **ID | EN** di navbar
3. Klik tombol untuk mengganti bahasa
4. Verifikasi semua text berubah (judul, menu, deskripsi)

#### Di Admin Panel:
1. Buka: `http://localhost/web%20sulsel/admin.php`
2. Tombol ID/EN juga tersedia
3. Label dan modal dialog akan berubah sesuai bahasa

#### Halaman yang Mendukung Language Switching:
- ✓ index.php (Beranda)
- ✓ history.php (Sejarah)
- ✓ culture.php (Kebudayaan)
- ✓ tourism.php (Wisata)
- ✓ merchandise.php (Produk)
- ✓ admin.php (Admin Panel)
- ✓ system-status.php (System Status)

---

### STEP 4: Upload Gambar 📸

#### Metode A: Menggunakan Admin Panel (RECOMMENDED)

1. **Akses Admin Panel:**
   ```
   http://localhost/web%20sulsel/admin.php
   ```

2. **Pilih Kategori:**
   - Sejarah (History)
   - Kebudayaan (Culture)
   - Wisata (Tourism)

3. **Klik Tombol Upload pada item:**
   - Dialog akan muncul dengan form upload
   - Pilih file gambar (JPG, PNG, GIF)
   - Maksimal 5MB

4. **Konfirmasi Upload:**
   - Tekan tombol **Upload**
   - Tunggu hingga selesai
   - Pesan sukses akan muncul

5. **Verifikasi:**
   - Buka halaman website yang sesuai (history, culture, tourism)
   - Gambar akan tampil di halaman

#### Metode B: Menggunakan phpMyAdmin (Manual)

1. Akses phpMyAdmin: `http://localhost/phpmyadmin`
2. Pilih database `web_sulsel`
3. Pilih tabel (sejarah/kebudayaan/wisata)
4. Klik tombol **Edit** pada baris yang ingin diubah
5. Ubah kolom **gambar** dengan path file
6. Format: `assets/images/[type]_[id]_[timestamp].[ext]`
7. Klik **Go** untuk simpan

**Contoh path yang valid:**
```
assets/images/history_1_1672531200.jpg
assets/images/culture_3_1672531500.png
assets/images/tourism_5_1672532000.jpg
```

---

## 🌐 LANGUAGE SYSTEM DETAILS

### Struktur Language Files:

#### 1. `lang/lang-id.php` (Indonesian)
- Berisi 100+ translation keys
- Format: `'key' => 'nilai bahasa indonesia'`
- Include otomatis berdasarkan session language

#### 2. `lang/lang-en.php` (English)
- Paralel dengan lang-id.php
- Format: `'key' => 'English translation value'`

#### 3. `language.php` (Language Handler)
- Mengelola session language
- Fungsi `t($key)` untuk mendapatkan translated string
- Fungsi `getCurrentLanguage()` untuk get language saat ini

### Cara Menggunakan Language Keys:

**Di PHP:**
```php
<?php echo t('home_title'); ?>
// Output: "Selamat Datang di Sulawesi Selatan" (jika ID)
// Output: "Welcome to South Sulawesi" (jika EN)
```

**Di HTML:**
```html
<h1><?php echo t('nav_home'); ?></h1>
<p><?php echo t('home_about_p1'); ?></p>
```

### Language Switching:

**Via URL Parameter:**
```
http://localhost/web%20sulsel/index.php?lang=id  (set to Indonesian)
http://localhost/web%20sulsel/index.php?lang=en  (set to English)
```

**Via Navbar Button:**
```html
<a href="index.php?lang=id">ID</a>
<a href="index.php?lang=en">EN</a>
```

---

## 🖼️ IMAGE MANAGEMENT DETAILS

### Database Structure:

**Kolom gambar di 3 tabel:**

| Tabel | Kolom | Tipe | Default |
|-------|-------|------|---------|
| sejarah | gambar | VARCHAR(255) | NULL |
| kebudayaan | gambar | VARCHAR(255) | NULL |
| wisata | gambar | VARCHAR(255) | NULL |

### File Naming Convention:

```
assets/images/{type}_{id}_{timestamp}.{ext}
```

**Contoh:**
- `history_1_1672531200.jpg` → Sejarah ID 1
- `culture_3_1672531500.png` → Kebudayaan ID 3
- `tourism_7_1672532000.gif` → Wisata ID 7

### Directory Structure:

```
web sulsel/
├── assets/
│   └── images/          ← Semua file gambar disimpan di sini
│       ├── history_1_1672531200.jpg
│       ├── culture_3_1672531500.png
│       └── tourism_7_1672532000.gif
├── admin.php            ← Upload interface
├── system-status.php    ← Status check
└── setup-database.php   ← Database initialization
```

### Image Display pada Halaman:

**Automatic Display:**
- Semua halaman website otomatis menampilkan gambar dari kolom gambar
- Jika gambar tidak ada, muncul placeholder
- Gambar responsive dan menyesuaikan dengan ukuran device

---

## ✅ VERIFICATION CHECKLIST

Pastikan semua ini sudah bekerja:

- [ ] Database setup sudah dijalankan via `setup-database.php`
- [ ] Kolom gambar ada di tabel sejarah, kebudayaan, wisata
- [ ] Language switcher (ID/EN) muncul di navbar
- [ ] Klik tombol ID/EN mengubah semua text di halaman
- [ ] Admin panel menampilkan tabel dengan kolom gambar
- [ ] Tombol Upload berfungsi di admin panel
- [ ] Gambar tampil di halaman setelah diupload
- [ ] Bisa edit gambar di phpMyAdmin dengan mengubah kolom gambar
- [ ] Tidak ada konten/deskripsi yang dihapus
- [ ] Semua halaman support language switching

---

## 🔧 TROUBLESHOOTING

### ❌ Language Tidak Berubah

**Solusi:**
1. Clear browser cache (Ctrl+Shift+Delete)
2. Cek apakah file `lang/lang-id.php` dan `lang/lang-en.php` ada
3. Cek apakah session PHP berfungsi
4. Refresh halaman setelah klik tombol bahasa

### ❌ Gambar Tidak Tampil

**Solusi:**
1. Cek apakah gambar sudah di-upload via admin panel
2. Cek folder `assets/images/` apakah file ada di sana
3. Di phpMyAdmin, verifikasi kolom gambar berisi path yang benar
4. Clear cache browser

### ❌ Upload Gagal di Admin Panel

**Solusi:**
1. Pastikan file adalah JPG, PNG, atau GIF
2. Ukuran file maksimal 5MB
3. Folder `assets/images/` memiliki write permission (755 atau 777)
4. Check error log browser (F12 > Console)

### ❌ phpMyAdmin tidak bisa diakses

**Solusi:**
1. Pastikan XAMPP MySQL service sudah running
2. Akses: `http://localhost/phpmyadmin`
3. Jika tidak bisa, restart XAMPP

---

## 📞 QUICK LINKS

| Halaman | URL |
|---------|-----|
| 🏠 Beranda | `http://localhost/web%20sulsel/index.php` |
| 📚 Sejarah | `http://localhost/web%20sulsel/history.php` |
| 🎭 Kebudayaan | `http://localhost/web%20sulsel/culture.php` |
| 🗺️ Wisata | `http://localhost/web%20sulsel/tourism.php` |
| 🛍️ Produk | `http://localhost/web%20sulsel/merchandise.php` |
| ⚙️ Admin Panel | `http://localhost/web%20sulsel/admin.php` |
| 🔍 System Status | `http://localhost/web%20sulsel/system-status.php` |
| 🛠️ Setup Database | `http://localhost/web%20sulsel/setup-database.php` |
| 📘 PHPMyAdmin Guide | [PHPMYADMIN_IMAGE_GUIDE.md](PHPMYADMIN_IMAGE_GUIDE.md) |
| 🗄️ PHPMyAdmin | `http://localhost/phpmyadmin` |

---

## 📝 INFORMASI PENTING

### Fitur Sudah Implemented:
- ✅ Language switching ID/EN di semua halaman
- ✅ Image management di 3 kategori (Sejarah, Kebudayaan, Wisata)
- ✅ Admin panel untuk upload gambar
- ✅ Database columns untuk menyimpan path gambar
- ✅ Direct phpMyAdmin editing capability
- ✅ Bootstrap responsive design
- ✅ Font Awesome icons
- ✅ Professional CSS styling

### Konten AMAN & Terlindungi:
- ✅ Semua deskripsi original tetap utuh
- ✅ Tidak ada penghapusan data
- ✅ Gambar column adalah addition (bukan replacement)
- ✅ Database backward compatible

### Database Fields Terjaga:
Semua field original tetap ada:
- sejarah: id, judul, konten, tahun, created_at, **+ gambar**
- kebudayaan: id, nama_budaya, deskripsi, kategori, asal_daerah, created_at, **+ gambar**
- wisata: id, nama_wisata, deskripsi, lokasi, kategori, jam_buka, harga_tiket, rating, created_at, **+ gambar**

---

## 🎉 SELAMAT!

Website Sulawesi Selatan Anda sudah siap dengan:
- ✓ Complete language system (ID/EN)
- ✓ Image management capability
- ✓ phpMyAdmin direct editing
- ✓ Professional interface
- ✓ Preserved content

**Status: FULLY OPERATIONAL & PRODUCTION READY**

---

*Dokumentasi Terakhir Diupdate: 2024*
*For detailed image management guide, see: [PHPMYADMIN_IMAGE_GUIDE.md](PHPMYADMIN_IMAGE_GUIDE.md)*

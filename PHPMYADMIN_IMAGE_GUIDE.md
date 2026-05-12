# 📘 Panduan Mengelola Gambar di phpMyAdmin

## Daftar Isi
1. [Akses phpMyAdmin](#akses-phpmyadmin)
2. [Memahami Struktur Gambar](#memahami-struktur-gambar)
3. [Cara Mengubah Gambar Melalui Admin Panel](#cara-mengubah-gambar-melalui-admin-panel)
4. [Cara Mengubah Gambar Langsung di phpMyAdmin](#cara-mengubah-gambar-langsung-di-phpmyadmin)
5. [Troubleshooting](#troubleshooting)

---

## Akses phpMyAdmin

### Cara Membuka phpMyAdmin:
1. Buka browser Anda
2. Ketik URL: `http://localhost/phpmyadmin`
3. Login dengan username dan password MySQL Anda
   - Default: Username = `root`, Password = (kosong)

### Atau Melalui XAMPP Control Panel:
1. Buka XAMPP Control Panel
2. Klik tombol **Admin** pada modul MySQL
3. Halaman phpMyAdmin akan terbuka otomatis

---

## Memahami Struktur Gambar

### Tabel dan Kolom Gambar:

#### 1️⃣ Tabel `sejarah` (Halaman Sejarah)
```
Kolom: gambar (VARCHAR 255)
Contoh Path: assets/images/history_1_1672531200.jpg
```

#### 2️⃣ Tabel `kebudayaan` (Halaman Kebudayaan)
```
Kolom: gambar (VARCHAR 255)
Contoh Path: assets/images/culture_2_1672531300.png
```

#### 3️⃣ Tabel `wisata` (Halaman Wisata)
```
Kolom: gambar (VARCHAR 255)
Contoh Path: assets/images/tourism_5_1672531400.jpg
```

### Format Penyimpanan Path Gambar:
```
assets/images/{type}_{id}_{timestamp}.{extension}
```

**Keterangan:**
- `type` = tipe konten (history, culture, tourism)
- `id` = ID record di database
- `timestamp` = Unix timestamp saat file diupload
- `extension` = ekstensi file (jpg, png, gif)

**Contoh yang Valid:**
- `assets/images/history_1_1672531200.jpg`
- `assets/images/culture_3_1672531500.png`
- `assets/images/tourism_7_1672532000.gif`

---

## Cara Mengubah Gambar Melalui Admin Panel

### ✅ Metode Termudah - Menggunakan Admin Panel

1. **Buka Admin Panel:**
   - Akses: `http://localhost/web%20sulsel/admin.php`

2. **Pilih Kategori:**
   - Sejarah (History)
   - Kebudayaan (Culture)
   - Wisata (Tourism)

3. **Klik Tombol Upload:**
   - Tekan tombol **Upload** pada baris item yang ingin ditambah gambar

4. **Pilih File Gambar:**
   - Jendela dialog akan muncul
   - Klik **Pilih Gambar** atau **Select Image**
   - Pilih file dari komputer Anda
   - Format yang didukung: JPG, PNG, GIF
   - Ukuran maksimal: 5MB

5. **Konfirmasi Upload:**
   - Tekan tombol **Upload**
   - Tunggu hingga proses selesai
   - Pesan sukses akan muncul: "Gambar berhasil diupload"

6. **Verifikasi:**
   - Gambar akan muncul di kolom "Gambar" pada tabel
   - Gambar juga dapat dilihat di halaman website secara real-time

---

## Cara Mengubah Gambar Langsung di phpMyAdmin

### 🔧 Metode Manual - Jika Ingin Edit Path Langsung di Database

#### Langkah 1: Masuk ke Database
1. Buka phpMyAdmin
2. Di sebelah kiri, klik database **`web_sulsel`**
3. Daftar tabel akan muncul

#### Langkah 2: Pilih Tabel
Pilih salah satu:
- **sejarah** (untuk konten Sejarah)
- **kebudayaan** (untuk konten Kebudayaan)  
- **wisata** (untuk konten Wisata)

#### Langkah 3: Edit Row
1. Klik tombol **Edit** (ikon pensil) pada baris yang ingin diubah
2. Halaman edit akan terbuka

#### Langkah 4: Ubah Kolom Gambar
1. Cari kolom **gambar**
2. Ubah value (nilai) dengan path gambar baru
3. Format path: `assets/images/[type]_[id]_[timestamp].[ext]`

**Contoh:**
```
Sebelum: assets/images/history_1_1672531200.jpg
Sesudah: assets/images/history_1_1673800000.png
```

#### Langkah 5: Simpan Perubahan
1. Scroll ke bawah
2. Klik tombol **Go** atau **Save**
3. Pesan konfirmasi akan muncul

#### Langkah 6: Verifikasi
1. Buka halaman website yang sesuai
2. Periksa apakah gambar sudah tampil dengan benar

---

## Troubleshooting

### ❌ Gambar Tidak Tampil

**Masalah 1: Path File Salah**
- **Gejala:** Gambar tidak muncul meski sudah diupload
- **Solusi:** 
  1. Cek path di phpMyAdmin
  2. Pastikan format path benar: `assets/images/[type]_[id]_[timestamp].[ext]`
  3. Verifikasi file benar-benar ada di folder `assets/images/`

**Masalah 2: File Tidak Ada**
- **Gejala:** Kolom gambar kosong atau menampilkan "Belum ada"
- **Solusi:**
  1. Upload gambar melalui admin panel
  2. Atau upload file secara manual ke folder `assets/images/`
  3. Masukkan path ke database

**Masalah 3: Ekstensi File Salah**
- **Gejala:** Admin panel menolak file yang diupload
- **Solusi:** Gunakan format yang didukung: JPG, PNG, atau GIF

### ❌ Upload Gagal di Admin Panel

**Masalah: Pesan Error saat Upload**
- **Solusi:**
  1. Pastikan folder `assets/images/` memiliki permission write (755 atau 777)
  2. Ukuran file tidak lebih dari 5MB
  3. Format file adalah JPG, PNG, atau GIF
  4. Nama file tidak mengandung karakter khusus

### ✅ Tips untuk Mengubah Permission Folder:

Jika mendapat error permission, jalankan command di terminal:
```bash
chmod -R 755 assets/images/
```

---

## Langkah Cepat untuk Upload Gambar

### 📋 Checklist Upload Gambar:

- [ ] File gambar sudah disiapkan (JPG, PNG, atau GIF)
- [ ] Ukuran file maksimal 5MB
- [ ] Akses Admin Panel: `http://localhost/web%20sulsel/admin.php`
- [ ] Pilih kategori (Sejarah/Kebudayaan/Wisata)
- [ ] Klik tombol Upload pada item yang diinginkan
- [ ] Pilih file dan klik Upload
- [ ] Tunggu pesan sukses
- [ ] Verifikasi di halaman website
- [ ] Gambar berhasil ditampilkan ✓

---

## Informasi Tambahan

### Tentang Kolom Gambar:
- **Tipe Data:** VARCHAR(255)
- **Default:** NULL (kosong)
- **Bersifat:** Opsional (tidak wajib diisi)

### Path Gambar Diatur Otomatis:
Ketika Anda mengupload melalui admin panel, sistem akan otomatis:
1. Membuat nama file dengan format: `{type}_{id}_{timestamp}.{ext}`
2. Memindahkan file ke folder: `assets/images/`
3. Menyimpan path ke database

### Kompatibilitas:
- Semua halaman website otomatis menampilkan gambar dari kolom `gambar`
- Admin panel dapat mengelola gambar untuk ketiga kategori
- Gambar dapat diubah kapan saja tanpa mempengaruhi data lainnya

---

## Kontak & Support

Jika ada masalah:
1. Cek console browser untuk error message
2. Cek file permission di folder `assets/images/`
3. Verifikasi database connection di `config.php`
4. Pastikan MySQL service sudah running

---

**Terakhir Diupdate:** 2024 | **Status:** ✓ Ready to Use

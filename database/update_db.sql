-- Update database untuk menambahkan kolom gambar dan konten multi-bahasa

-- Update Tabel Sejarah
ALTER TABLE sejarah ADD COLUMN gambar VARCHAR(255) AFTER konten;
ALTER TABLE sejarah ADD COLUMN judul_en VARCHAR(255) AFTER judul;
ALTER TABLE sejarah ADD COLUMN konten_en LONGTEXT AFTER konten_gambar;

-- Update Tabel Kebudayaan
ALTER TABLE kebudayaan ADD COLUMN gambar VARCHAR(255) AFTER asal_daerah;
ALTER TABLE kebudayaan ADD COLUMN nama_budaya_en VARCHAR(255) AFTER nama_budaya;
ALTER TABLE kebudayaan ADD COLUMN deskripsi_en LONGTEXT AFTER deskripsi;

-- Update Tabel Wisata
ALTER TABLE wisata ADD COLUMN gambar VARCHAR(255) AFTER rating;
ALTER TABLE wisata ADD COLUMN nama_wisata_en VARCHAR(255) AFTER nama_wisata;
ALTER TABLE wisata ADD COLUMN deskripsi_en LONGTEXT AFTER deskripsi;
ALTER TABLE wisata ADD COLUMN lokasi_en VARCHAR(150) AFTER lokasi;
ALTER TABLE wisata ADD COLUMN kategori_en VARCHAR(100) AFTER kategori;
ALTER TABLE wisata ADD COLUMN jam_buka_en VARCHAR(100) AFTER jam_buka;

-- Update Tabel Merchandise
ALTER TABLE merchandise ADD COLUMN deskripsi_en LONGTEXT AFTER deskripsi;
ALTER TABLE merchandise ADD COLUMN nama_produk_en VARCHAR(255) AFTER nama_produk;
ALTER TABLE merchandise ADD COLUMN kategori_en VARCHAR(100) AFTER kategori;

-- Update data sejarah dengan gambar placeholder
UPDATE sejarah SET gambar = 'assets/images/history-1.jpg' WHERE id = 1;
UPDATE sejarah SET gambar = 'assets/images/history-2.jpg' WHERE id = 2;
UPDATE sejarah SET gambar = 'assets/images/history-3.jpg' WHERE id = 3;
UPDATE sejarah SET gambar = 'assets/images/history-4.jpg' WHERE id = 4;

-- Update data kebudayaan dengan gambar placeholder
UPDATE kebudayaan SET gambar = 'assets/images/culture-batik.jpg' WHERE id = 1;
UPDATE kebudayaan SET gambar = 'assets/images/culture-pakarena.jpg' WHERE id = 2;
UPDATE kebudayaan SET gambar = 'assets/images/culture-kipas.jpg' WHERE id = 3;
UPDATE kebudayaan SET gambar = 'assets/images/culture-coto.jpg' WHERE id = 4;
UPDATE kebudayaan SET gambar = 'assets/images/culture-tinutuan.jpg' WHERE id = 5;
UPDATE kebudayaan SET gambar = 'assets/images/culture-rumah.jpg' WHERE id = 6;
UPDATE kebudayaan SET gambar = 'assets/images/culture-songkok.jpg' WHERE id = 7;
UPDATE kebudayaan SET gambar = 'assets/images/culture-maritim.jpg' WHERE id = 8;

-- Update data wisata dengan gambar placeholder
UPDATE wisata SET gambar = 'assets/images/tourism-komodo.jpg' WHERE id = 1;
UPDATE wisata SET gambar = 'assets/images/tourism-losari.jpg' WHERE id = 2;
UPDATE wisata SET gambar = 'assets/images/tourism-samalona.jpg' WHERE id = 3;
UPDATE wisata SET gambar = 'assets/images/tourism-benteng.jpg' WHERE id = 4;
UPDATE wisata SET gambar = 'assets/images/tourism-spermonde.jpg' WHERE id = 5;
UPDATE wisata SET gambar = 'assets/images/tourism-toraja.jpg' WHERE id = 6;
UPDATE wisata SET gambar = 'assets/images/tourism-syekh.jpg' WHERE id = 7;
UPDATE wisata SET gambar = 'assets/images/tourism-laut.jpg' WHERE id = 8;
UPDATE wisata SET gambar = 'assets/images/tourism-pulau-buton.jpg' WHERE id = 9;
UPDATE wisata SET gambar = 'assets/images/tourism-butung.jpg' WHERE id = 10;

-- Tambah tabel untuk konfigurasi gambar admin
CREATE TABLE IF NOT EXISTS image_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type VARCHAR(50),
    item_id INT,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

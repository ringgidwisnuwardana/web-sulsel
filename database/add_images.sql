-- Add image columns to existing tables
ALTER TABLE sejarah ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER konten;
ALTER TABLE kebudayaan ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER deskripsi;
ALTER TABLE wisata ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER deskripsi;

-- Add translations for culture names
ALTER TABLE kebudayaan ADD COLUMN nama_budaya_en VARCHAR(255) AFTER nama_budaya;
ALTER TABLE kebudayaan ADD COLUMN deskripsi_en LONGTEXT AFTER deskripsi;
ALTER TABLE kebudayaan ADD COLUMN asal_daerah_en VARCHAR(150) AFTER asal_daerah;

-- Add translations for history
ALTER TABLE sejarah ADD COLUMN judul_en VARCHAR(255) AFTER judul;
ALTER TABLE sejarah ADD COLUMN konten_en LONGTEXT AFTER konten;

-- Add translations for tourism
ALTER TABLE wisata ADD COLUMN nama_wisata_en VARCHAR(255) AFTER nama_wisata;
ALTER TABLE wisata ADD COLUMN deskripsi_en LONGTEXT AFTER deskripsi;
ALTER TABLE wisata ADD COLUMN lokasi_en VARCHAR(150) AFTER lokasi;
ALTER TABLE wisata ADD COLUMN kategori_en VARCHAR(100) AFTER kategori;
ALTER TABLE wisata ADD COLUMN jam_buka_en VARCHAR(100) AFTER jam_buka;
ALTER TABLE wisata ADD COLUMN harga_tiket_en VARCHAR(150) AFTER harga_tiket;

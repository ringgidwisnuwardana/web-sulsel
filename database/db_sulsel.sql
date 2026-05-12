-- Database untuk Website Sulawesi Selatan
CREATE DATABASE IF NOT EXISTS web_sulsel;
USE web_sulsel;

-- Tabel untuk Sejarah
CREATE TABLE IF NOT EXISTS sejarah (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    konten LONGTEXT NOT NULL,
    tahun INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk Kebudayaan
CREATE TABLE IF NOT EXISTS kebudayaan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_budaya VARCHAR(255) NOT NULL,
    deskripsi LONGTEXT NOT NULL,
    kategori VARCHAR(100),
    asal_daerah VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data Sejarah
INSERT INTO sejarah (judul, konten, tahun) VALUES
('Asal Mula Sulawesi Selatan', 'Sulawesi Selatan memiliki sejarah panjang yang kaya dengan berbagai peradaban. Wilayah ini telah dihuni oleh manusia sejak zaman prasejarah dan berkembang menjadi kerajaan-kerajaan besar seperti Kerajaan Gowa dan Kerajaan Bone.', 1500),
('Kerajaan Gowa dan Bone', 'Kerajaan Gowa dan Kerajaan Bone adalah dua kerajaan terbesar di Sulawesi Selatan. Kerajaan Gowa didirikan pada abad ke-14 dan menjadi pusat perdagangan maritim yang kuat di kawasan timur Indonesia. Kerajaan Bone juga memiliki pengaruh besar dalam sejarah regional.', 1600),
('Masa Penjajahan Belanda', 'Belanda mulai masuk ke Sulawesi Selatan pada abad ke-16. Proses penjajahan berlangsung bertahun-tahun hingga akhirnya Kerajaan Gowa dan Bone menyerah pada abad ke-17. Masa penjajahan berlangsung hingga Indonesia merdeka.', 1667),
('Kemerdekaan Indonesia', 'Sulawesi Selatan memainkan peran penting dalam perjuangan kemerdekaan Indonesia. Banyak pahlawan nasional yang berasal dari wilayah ini, termasuk Sultan Hasanuddin yang dikenal sebagai tokoh perlawanan terhadap penjajah Belanda.', 1945);

-- Data Kebudayaan
INSERT INTO kebudayaan (nama_budaya, deskripsi, kategori, asal_daerah) VALUES
('Batik Sulsel', 'Batik Sulawesi Selatan memiliki motif unik yang menggambarkan kekayaan alam dan budaya lokal. Dengan warna-warna cerah dan pola-pola khas, batik sulsel menjadi simbol kebanggaan budaya daerah.', 'Kerajinan', 'Sulawesi Selatan'),
('Tari Pakarena', 'Tari Pakarena adalah tari tradisional yang berasal dari Makassar. Tari ini ditampilkan oleh sekelompok penari perempuan dengan gerakan yang lembut dan anggun, menggambarkan keindahan serta keanggunan budaya Makassar.', 'Seni Pertunjukan', 'Makassar'),
('Tari Kipas', 'Tari Kipas adalah tari tradisional yang menggunakan kipas sebagai properti utama. Gerakan-gerakannya yang dinamis mencerminkan keberagaman dan kekayaan budaya Sulawesi Selatan.', 'Seni Pertunjukan', 'Sulawesi Selatan'),
('Coto Makassar', 'Coto Makassar adalah makanan tradisional berupa sup dengan rempah-rempah khas yang kaya cita rasa. Makanan ini menjadi simbol kuliner Makassar yang terkenal di seluruh Indonesia.', 'Kuliner', 'Makassar'),
('Tinutuan', 'Tinutuan adalah bubur tradisional Makassar yang disajikan dengan berbagai lauk pauk. Makanan ini sering dimakan sebagai sarapan dan menjadi bagian dari budaya makan pagi masyarakat Makassar.', 'Kuliner', 'Makassar'),
('Rumah Panggung Bugis', 'Rumah panggung merupakan arsitektur tradisional yang diadopsi oleh masyarakat Bugis. Desain rumah ini disesuaikan dengan kondisi alam Sulawesi Selatan yang sering mengalami banjir.', 'Arsitektur', 'Bugis'),
('Songkok Makassar', 'Songkok Makassar adalah topi tradisional yang menjadi bagian dari pakaian adat masyarakat Makassar. Songkok ini biasanya dipakai dalam acara-acara resmi dan adat istiadat.', 'Pakaian Adat', 'Makassar'),
('Warisan Maritim Bugis', 'Masyarakat Bugis dikenal sebagai pelayar handal dengan kemampuan navigasi yang luar biasa. Warisan maritim ini terlihat dari kapal-kapal tradisional seperti pinisi yang masih digunakan hingga saat ini.', 'Maritim', 'Bugis');

-- Tabel untuk Wisata
CREATE TABLE IF NOT EXISTS wisata (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_wisata VARCHAR(255) NOT NULL,
    deskripsi LONGTEXT NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    kategori VARCHAR(100),
    jam_buka VARCHAR(100),
    harga_tiket VARCHAR(150),
    rating DECIMAL(3, 1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data Wisata Sulawesi Selatan
INSERT INTO wisata (nama_wisata, deskripsi, lokasi, kategori, jam_buka, harga_tiket, rating) VALUES
('Taman Nasional Komodo', 'Taman Nasional Komodo adalah kawasan lindung yang terletak di Kepulauan Komodo, dekat dengan Sulawesi Selatan. Tempat ini adalah habitat asli komodo (hewan purba yang masih hidup) dan menawarkan pengalaman safari yang tak terlupakan dengan pemandangan alam yang menakjubkan.', 'Kepulauan Komodo (dekat Sulsel)', 'Alam & Satwa Liar', '08:00 - 17:00', 'Rp 150.000 - Rp 225.000', 4.8),

('Pantai Losari Makassar', 'Pantai Losari adalah pantai terkenal di Makassar yang menawarkan pemandangan sunset yang spektakuler. Dengan panjang pantai sekitar 1 km, pantai ini menjadi destinasi populer untuk bersantai, berfoto, dan menikmati kuliner tepi pantai. Pantai Losari juga memiliki nilai sejarah yang penting bagi kota Makassar.', 'Makassar', 'Pantai & Rekreasi', 'Terbuka 24 jam', 'Gratis', 4.7),

('Pulau Samalona', 'Pulau Samalona adalah pulau kecil yang terletak di lepas pantai Makassar dengan pasir putih yang indah dan air laut yang jernih. Pulau ini cocok untuk snorkeling, diving, dan menikmati keindahan alam bawah laut dengan biota yang beragam.', 'Kepulauan Spermonde, Makassar', 'Bahari & Snorkeling', '06:00 - 17:00', 'Rp 50.000 - Rp 100.000', 4.6),

('Benteng Rotterdam', 'Benteng Rotterdam adalah peninggalan bersejarah dari masa Belanda yang kini menjadi museum. Benteng ini didirikan pada tahun 1545 dan merupakan saksi bisu perjuangan bangsa Indonesia. Pengunjung dapat melihat berbagai koleksi sejarah, senjata kuno, dan mempelajari sejarah Makassar.', 'Makassar', 'Bersejarah & Budaya', '09:00 - 17:00', 'Rp 25.000', 4.5),

('Kepulauan Spermonde', 'Kepulauan Spermonde adalah gugusan pulau-pulau kecil yang memiliki kekayaan laut yang luar biasa. Dengan lebih dari 90 pulau, kepulauan ini menawarkan pengalaman diving dan snorkeling yang tak tertandingi dengan pemandangan terumbu karang yang indah dan flora fauna laut yang melimpah.', 'Makassar', 'Bahari & Diving', '06:00 - 17:00', 'Rp 75.000 - Rp 150.000', 4.7),

('Tana Toraja', 'Tana Toraja adalah daerah dengan budaya dan tradisi yang unik dan masih sangat kuat. Terkenal dengan rumah tradisional berbentuk perahu yang disebut "Tongkonan", Tana Toraja menawarkan pengalaman budaya yang otentik termasuk upacara adat "Rambu Solonyo" (pesta kematian) yang meriah dan meriah.', 'Tana Toraja', 'Budaya & Alam', '08:00 - 17:00', 'Rp 50.000 - Rp 100.000', 4.8),

('Makam Syekh Yusuf', 'Makam Syekh Yusuf adalah situs bersejarah dan keagamaan yang penting bagi masyarakat Sulawesi Selatan. Syekh Yusuf adalah tokoh penyebar Islam di kawasan ini pada abad ke-17. Kompleks makam ini menawarkan suasana spiritual yang tenang dengan arsitektur tradisional yang indah.', 'Makassar', 'Religius & Sejarah', '08:00 - 17:00', 'Gratis (sumbangan)', 4.4),

('Taman Laut Ujung Pandang', 'Taman Laut Ujung Pandang adalah area konservasi laut yang melindungi ekosistem terumbu karang dan keanekaragaman hayati laut. Tempat ini menawarkan pengalaman diving dan snorkeling yang mengagumkan dengan kesempatan melihat ikan-ikan tropis yang beragam dan terumbu karang yang indah.', 'Makassar', 'Bahari & Konservasi', '07:00 - 17:00', 'Rp 100.000 - Rp 200.000', 4.6),

('Cagar Alam Pulau Buton', 'Pulau Buton adalah pulau yang kaya akan fosil dan menawarkan pengalaman geological yang unik. Dengan batu kapur yang berlapis-lapis dan gua-gua yang menakjubkan, pulau ini menjadi destinasi menarik bagi para peneliti dan pecinta alam.', 'Buton, Sulawesi Selatan', 'Alam & Geologi', '08:00 - 17:00', 'Rp 50.000', 4.3),

('Pulau Butung', 'Pulau Butung menawarkan keindahan alam yang masih asri dengan pantai berpasir putih dan hutan tropis yang lebat. Pulau ini cocok untuk trekking, camping, dan menikmati kesunyian alam dengan jauh dari keramaian kota.', 'Butung, Sulawesi Selatan', 'Alam & Petualangan', '06:00 - 18:00', 'Rp 30.000 - Rp 50.000', 4.5);

-- Tabel untuk Merchandise/Produk
CREATE TABLE IF NOT EXISTS merchandise (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_produk VARCHAR(255) NOT NULL,
    deskripsi LONGTEXT NOT NULL,
    harga INT NOT NULL,
    gambar VARCHAR(255),
    kategori VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data Merchandise Sulawesi Selatan
INSERT INTO merchandise (nama_produk, deskripsi, harga, gambar, kategori) VALUES
('Custom Mug Inspired by Tongkonan House', 'This ceramic mug features a design inspired by the traditional Tongkonan house of Toraja. The illustration highlights its unique roof shape along with natural elements like trees and sky. A traditional pattern is added on the side to strengthen the cultural feel. The design reflects the architectural heritage and identity of South Sulawesi while remaining suitable for everyday use.', 65000, 'assets/images/custom-mug-tongkonan.jpg', 'Drinkware'),
('Screen-Printed Shirt with Regional Symbols', 'This t-shirt features a screen-printed design inspired by the cultural identity of South Sulawesi. The front design includes a badik (traditional dagger) as the main symbol, along with a Tongkonan house and a hornbill bird, representing local traditions and wildlife. It is combined with elements of mountains, plants, and ocean waves to show the region’s natural richness. The back side is plain to create a clean and balanced design.', 120000, 'assets/images/screen-printed-shirt-sulsel.jpg', 'Apparel'),
('Traditional Pattern Coaster Set', 'This coaster set features a collection of designs inspired by the rich culture of South Sulawesi. Each piece showcases different elements such as traditional geometric patterns, a Tongkonan house, local plants, and a hornbill bird, representing the region’s heritage and natural diversity. The use of red, black, and yellow colors carries cultural meanings, symbolizing courage, respect, and nobility. Combining functionality with artistic value, these coasters serve as both practical items and representations of South Sulawesi’s cultural identity.', 55000, 'assets/images/coaster-set-traditional.jpg', 'Home Decor'),
('Keychain Featuring Cultural Heritage', 'This metal keychain features a design inspired by the traditional Tongkonan house from South Sulawesi. The detailed form highlights its distinctive curved roof, which symbolizes ancestral values, cultural identity, and architectural uniqueness. The addition of the word “Indonesia” reinforces its national identity and makes it recognizable as a cultural souvenir. The metallic material and engraved details give the keychain a classic and durable look. As a small and portable item, it serves not only as a practical everyday accessory but also as a representation of South Sulawesi’s rich cultural heritage that can be easily carried and shared.', 25000, 'assets/images/keychain-tongkonan.jpg', 'Accessories'),
('South Sulawesi Memories Frame', 'The wooden photo frame featuring "Tana Toraja" lettering and traditional house imagery serves as a beautiful tribute to South Sulawesi heritage. Designed to preserve cherished memories, this frame celebrates the distinctive Toraja culture known for its elaborate ceremonies and iconic architecture. The carved traditional house motifs along the frame border reflect the sacred Tongkonan design, symbolizing family unity and ancestral connection. With warm earth tones and authentic cultural elements, this frame becomes more than a simple decoration—it transforms any space into a celebration of cultural pride and heritage preservation.', 175000, 'assets/images/memories-frame-tana-toraja.jpg', 'Home Decor');

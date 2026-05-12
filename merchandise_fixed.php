<?php
include 'config.php';

$merchandise = [];

$selectedProduct = null;
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($selectedId > 0) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, nama_produk, deskripsi, harga, gambar, kategori, created_at, penjelasan_panjang FROM merchandise WHERE id = ? LIMIT 1"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $selectedId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $selectedProduct = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    } else {
        // fallback bila prepare gagal
        $query = "SELECT id, nama_produk, deskripsi, harga, gambar, kategori, created_at, penjelasan_panjang FROM merchandise WHERE id = " . (int)$selectedId . " LIMIT 1";
        $result = mysqli_query($conn, $query);
        if ($result) {
            $selectedProduct = mysqli_fetch_assoc($result);
        }
    }
} else {
    // Ambil merchandise dari database untuk listing
    $query = "SELECT id, nama_produk, deskripsi, harga, gambar, kategori, created_at, penjelasan_panjang FROM merchandise ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $merchandise[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk & Merchandise - Sulawesi Selatan</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .intro-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 10px;
            margin: 30px 0;
        }
        .intro-title {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .intro-subtitle {
            font-size: 18px;
            opacity: 0.95;
            line-height: 1.6;
        }
        .merchandise-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        .merchandise-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        .merchandise-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        .merchandise-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            overflow: hidden;
            position: relative;
        }
        .merchandise-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .merchandise-image::before {
            content: '📦';
            position: absolute;
            font-size: 60px;
            opacity: 0.3;
        }
        .merchandise-content { padding: 25px; }
        .merchandise-category {
            display: inline-block;
            background: #e8f4f8;
            color: #0288d1;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .merchandise-name {
            font-size: 22px;
            font-weight: bold;
            color: #333;
            margin-bottom: 12px;
        }
        .merchandise-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow-y: auto;
        }
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 40px;
            border-radius: 12px;
            width: 90%;
            max-width: 700px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        .close-modal {
            float: right;
            font-size: 28px;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
            line-height: 1;
        }
        .close-modal:hover { color: #000; }
        .modal-header {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            padding-right: 30px;
        }
        .modal-category {
            display: inline-block;
            background: #e8f4f8;
            color: #0288d1;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .modal-body {
            color: #555;
            line-height: 1.8;
            font-size: 15px;
        }
        .modal-body p { margin-bottom: 15px; text-align: justify; }

        .filter-container {
            margin: 30px 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 14px;
        }
        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .filter-btn:hover { border-color: #667eea; color: #667eea; }
        .filter-btn.active:hover { color: white; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand"><h1>🌴 Sulawesi Selatan</h1></div>
            <ul class="nav-menu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="index.php#tentang">Tentang</a></li>
                <li><a href="history.php">Sejarah</a></li>
                <li><a href="culture.php">Kebudayaan</a></li>
                <li><a href="tourism.php">Wisata</a></li>
                <li><a href="merchandise.php" class="active">Produk</a></li>
            </ul>
        </div>
    </nav>

    <main class="container page-section">
        <div class="intro-section">
            <div class="intro-title">🛍️ Produk & Merchandise Sulawesi Selatan</div>
            <div class="intro-subtitle">
                Jelajahi koleksi merchandise eksklusif yang menampilkan warisan budaya dan keindahan alam Sulawesi Selatan.
                <br>
                <strong>Cultural Heritage Inspiring Creative Merchandise</strong> - Setiap produk adalah cerminan dari tradisi dan inovasi lokal yang kaya.
            </div>
        </div>

        <section class="page-section">
            <h2 class="section-title">Tentang Koleksi Kami</h2>
            <div class="section-divider"></div>
            <p style="text-align: center; color: #666; font-size: 16px; line-height: 1.8; max-width: 800px; margin: 0 auto;">
                Koleksi merchandise kami dirancang khusus untuk menghadirkan keindahan budaya Sulawesi Selatan ke dalam kehidupan sehari-hari Anda.
                Setiap produk dipilih dengan cermat untuk menggabungkan kualitas premium, desain yang elegant, dan sentuhan tradisional yang autentik.
                Kami berkomitmen untuk mendukung pengrajin lokal dan melestarikan warisan budaya melalui produk-produk berkualitas tinggi.
            </p>
        </section>

        <div class="filter-container">
            <button class="filter-btn active" onclick="filterCategory('semua')">Semua Produk</button>
            <button class="filter-btn" onclick="filterCategory('Drinkware')">Drinkware</button>
            <button class="filter-btn" onclick="filterCategory('Apparel')">Apparel</button>
            <button class="filter-btn" onclick="filterCategory('Home Decor')">Home Decor</button>
            <button class="filter-btn" onclick="filterCategory('Accessories')">Accessories</button>
        </div>

        <div id="merchandiseContainer">
            <?php if (!empty($selectedProduct)) { ?>
                <div class="merchandise-single" style="max-width:900px; margin:0 auto;">
                    <div style="display:grid; grid-template-columns: 1fr 1.2fr; gap:30px; align-items:start;">
                        <div class="merchandise-image" style="height:320px; border-radius:12px; overflow:hidden;">
                            <?php
                                $gambar = $selectedProduct['gambar'] ?? '';
                                if (!empty($gambar) && file_exists($gambar)) {
                                    echo '<img src="'.htmlspecialchars($gambar).'" alt="'.htmlspecialchars($selectedProduct['nama_produk'] ?? '').'">';
                                } else {
                                    echo '<span style="text-align:center;width:100%;">📦 Gambar tidak tersedia</span>';
                                }
                            ?>
                        </div>
                        <div class="merchandise-content" style="padding:0;">
                            <div class="merchandise-category"><?php echo htmlspecialchars($selectedProduct['kategori'] ?? ''); ?></div>
                            <div class="merchandise-name"><?php echo htmlspecialchars($selectedProduct['nama_produk'] ?? ''); ?></div>
                            <p class="merchandise-desc" style="margin-bottom:10px;"> <?php echo htmlspecialchars($selectedProduct['deskripsi'] ?? ''); ?> </p>

                            <div style="margin-top:25px;">

                                <a class="btn btn-secondary" href="merchandise.php" style="text-decoration:none;">
                                    ← Kembali ke Produk
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
                <?php if (empty($merchandise)) { ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📦</div>
                        <p>Belum ada produk yang tersedia.</p>
                    </div>
                <?php } else { ?>
                    <div class="merchandise-grid" id="merchandiseGrid">
                        <?php foreach ($merchandise as $item) { ?>
                            <div class="merchandise-card" data-category="<?php echo htmlspecialchars($item['kategori'] ?? ''); ?>" onclick="openModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <div class="merchandise-image">
                                    <?php
                                        $gambar = $item['gambar'] ?? '';
                                        if (!empty($gambar) && file_exists($gambar)) {
                                            echo '<img src="'.htmlspecialchars($gambar).'" alt="'.htmlspecialchars($item['nama_produk'] ?? '').'">';
                                        } else {
                                            echo '<span style="text-align:center;width:100%;">📦 Gambar tidak tersedia</span>';
                                        }
                                    ?>
                                </div>
                                <div class="merchandise-content">
                                    <div class="merchandise-category"><?php echo htmlspecialchars($item['kategori'] ?? ''); ?></div>
                                    <div class="merchandise-name"><?php echo htmlspecialchars($item['nama_produk'] ?? ''); ?></div>
                                    <p class="merchandise-desc"><?php echo htmlspecialchars($item['deskripsi'] ?? ''); ?></p>
                                    <button class="read-more-btn" onclick="event.stopPropagation(); openModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">Lihat Selengkapnya →</button>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </main>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div class="modal-category" id="modalCategory"></div>
            <h2 class="modal-header" id="modalTitle"></h2>
            <div class="modal-body">
                <p id="modalDescription"></p>
                <p id="modalFullDescription" style="font-style: italic; color: #777;"></p>
            </div>
        </div>
    </div>

    <script>
        function openModal(item) {
            document.getElementById('modalCategory').textContent = item.kategori || '';
            document.getElementById('modalTitle').textContent = item.nama_produk || '';
            document.getElementById('modalDescription').textContent = item.deskripsi || '';
            document.getElementById('modalFullDescription').textContent = item.penjelasan_panjang || item.deskripsi || '';

            document.getElementById('productModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        function filterCategory(category) {
            const cards = document.querySelectorAll('.merchandise-card');
            cards.forEach(card => {
                if (category === 'semua' || card.dataset.category === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });

            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }

        window.onclick = (event) => {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };
    </script>
</body>
</html>


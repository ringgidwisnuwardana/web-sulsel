<?php
include 'language.php';
include 'config.php';

// Ambil data wisata dari database
$query = "SELECT * FROM wisata ORDER BY rating DESC";
$result = mysqli_query($conn, $query);
$wisata = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $wisata[] = $row;
    }
}

// Pisahkan berdasarkan kategori
$categories = [];
foreach ($wisata as $w) {
    $cat = $w['kategori'];
    if (!isset($categories[$cat])) {
        $categories[$cat] = [];
    }
    $categories[$cat][] = $w;
}
?>

<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('tourism_title'); ?> - Sulawesi Selatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-mountain"></i> Sulawesi Selatan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><?php echo t('nav_home'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#tentang"><?php echo t('nav_about'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="history.php"><?php echo t('nav_history'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="culture.php"><?php echo t('nav_culture'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="tourism.php"><?php echo t('nav_tourism'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="merchandise.php"><?php echo t('nav_product'); ?></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-globe"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
                            <li>
                                <a class="dropdown-item <?php echo getCurrentLanguage() === 'id' ? 'active' : ''; ?>" 
                                   href="tourism.php?lang=id">
                                    <i class="fas fa-check"></i> Bahasa Indonesia
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?php echo getCurrentLanguage() === 'en' ? 'active' : ''; ?>" 
                                   href="tourism.php?lang=en">
                                    <i class="fas fa-check"></i> English
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1><i class="fas fa-map"></i> <?php echo t('tourism_title'); ?></h1>
            <p><?php echo t('tourism_subtitle'); ?></p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container">
            <!-- Intro -->
            <div class="tourism-intro">
                <h2><?php echo t('tourism_intro_title'); ?></h2>
                <p><?php echo t('tourism_intro_text'); ?></p>
            </div>

            <!-- Filter by Category -->
            <div class="category-filter">
                <button class="filter-btn active" onclick="filterCategory('all')"><?php echo t('tourism_all'); ?></button>
                <?php foreach (array_keys($categories) as $cat): ?>
                    <button class="filter-btn" onclick="filterCategory('<?php echo urlencode($cat); ?>')"><?php echo htmlspecialchars($cat); ?></button>
                <?php endforeach; ?>
            </div>

            <!-- Wisata Grid -->
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category => $items): ?>
                    <div class="tourism-section" data-category="<?php echo urlencode($category); ?>">
                        <h2><?php echo htmlspecialchars($category); ?></h2>
                        <div class="tourism-grid">
                            <?php foreach ($items as $w): ?>
                                <div class="tourism-card">
                                    <div class="tourism-image">
                                        <?php if (!empty($w['gambar']) && file_exists($w['gambar'])): ?>
                                            <img src="<?php echo htmlspecialchars($w['gambar']); ?>" alt="<?php echo htmlspecialchars($w['nama_wisata']); ?>">
                                        <?php else: ?>
                                            <i class="fas fa-image"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="tourism-header">
                                        <h3><?php echo htmlspecialchars($w['nama_wisata']); ?></h3>
                                        <div class="rating">
                                            <span class="stars">
                                                <?php 
                                                    $rating = (int)$w['rating'];
                                                    for ($i = 0; $i < 5; $i++) {
                                                        echo ($i < $rating) ? '★' : '☆';
                                                    }
                                                ?>
                                            </span>
                                            <span class="rating-value"><?php echo number_format($w['rating'], 1); ?>/5</span>
                                        </div>
                                    </div>
                                    
                                    <div class="tourism-details">
                                        <p class="description"><?php echo htmlspecialchars($w['deskripsi']); ?></p>
                                        
                                        <div class="info-grid">
                                            <div class="info-item">
                                                <span class="info-label"><i class="fas fa-map-pin"></i> <?php echo t('tourism_location'); ?>:</span>
                                                <span class="info-value"><?php echo htmlspecialchars($w['lokasi']); ?></span>
                                            </div>
                                            <div class="info-item">
                                                <span class="info-label"><i class="fas fa-clock"></i> <?php echo t('tourism_hours'); ?>:</span>
                                                <span class="info-value"><?php echo htmlspecialchars($w['jam_buka']); ?></span>
                                            </div>

                                        </div>
                                    </div>
                                    <span class="category-badge"><?php echo htmlspecialchars($category); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-data"><?php echo t('nav_tourism'); ?> data tidak ditemukan dalam database.</p>
            <?php endif; ?>

            <!-- Tips Wisata -->
            <div class="tourism-tips">
                <h2><?php echo t('tourism_tips'); ?></h2>
                <div class="tips-grid">
                    <div class="tip-card">
                        <h3><i class="fas fa-sun"></i> <?php echo t('tourism_best_time'); ?></h3>
                        <p><?php echo t('tourism_best_time_desc'); ?></p>
                    </div>
                    <div class="tip-card">
                        <h3><i class="fas fa-luggage"></i> <?php echo t('tourism_preparation'); ?></h3>
                        <p><?php echo t('tourism_preparation_desc'); ?></p>
                    </div>
                    <div class="tip-card">
                        <h3><i class="fas fa-utensils"></i> <?php echo t('tourism_culinary'); ?></h3>
                        <p><?php echo t('tourism_culinary_desc'); ?></p>
                    </div>
                    <div class="tip-card">
                        <h3><i class="fas fa-car"></i> <?php echo t('tourism_transport'); ?></h3>
                        <p><?php echo t('tourism_transport_desc'); ?></p>
                    </div>
                    <div class="tip-card">
                        <h3><i class="fas fa-camera"></i> <?php echo t('tourism_photography'); ?></h3>
                        <p><?php echo t('tourism_photography_desc'); ?></p>
                    </div>
                    <div class="tip-card">
                        <h3><i class="fas fa-hotel"></i> <?php echo t('tourism_accommodation'); ?></h3>
                        <p><?php echo t('tourism_accommodation_desc'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-mountain text-danger"></i> Sulawesi Selatan
                    </h5>
                    <p class="text-muted"><?php echo t('footer_copy'); ?></p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3"><?php echo t('nav_home'); ?></h5>
                    <ul class="list-unstyled text-muted">
                        <li><a href="history.php" class="text-decoration-none text-muted"><?php echo t('nav_history'); ?></a></li>
                        <li><a href="culture.php" class="text-decoration-none text-muted"><?php echo t('nav_culture'); ?></a></li>
                        <li><a href="tourism.php" class="text-decoration-none text-muted"><?php echo t('nav_tourism'); ?></a></li>
                        <li><a href="merchandise.php" class="text-decoration-none text-muted"><?php echo t('nav_product'); ?></a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3"><?php echo t('lang_select'); ?></h5>
                    <div class="btn-group" role="group">
                        <a href="?lang=id" class="btn btn-outline-danger btn-sm <?php echo getCurrentLanguage() === 'id' ? 'active' : ''; ?>">
                            ID
                        </a>
                        <a href="?lang=en" class="btn btn-outline-danger btn-sm <?php echo getCurrentLanguage() === 'en' ? 'active' : ''; ?>">
                            EN
                        </a>
                    </div>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-muted">
                <p><?php echo t('footer_db'); ?></p>
            </div>
        </div>
    </footer>

    <script>
        function filterCategory(category) {
            const sections = document.querySelectorAll('.tourism-section');
            const buttons = document.querySelectorAll('.filter-btn');

            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            sections.forEach(section => {
                if (category === 'all') {
                    section.style.display = 'block';
                } else {
                    section.style.display = section.dataset.category === category ? 'block' : 'none';
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>

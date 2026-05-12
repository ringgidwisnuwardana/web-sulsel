<?php
include 'language.php';
include 'config.php';

// Ambil data kebudayaan dari database
$query = "SELECT * FROM kebudayaan ORDER BY id ASC";
$result = mysqli_query($conn, $query);
$cultures = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cultures[] = $row;
    }
}

// Pisahkan berdasarkan kategori
$categories = [];
foreach ($cultures as $culture) {
    $cat = $culture['kategori'];
    if (!isset($categories[$cat])) {
        $categories[$cat] = [];
    }
    $categories[$cat][] = $culture;
}
?>

<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('culture_title'); ?> - Sulawesi Selatan</title>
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
                        <a class="nav-link active" href="culture.php"><?php echo t('nav_culture'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tourism.php"><?php echo t('nav_tourism'); ?></a>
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
                                   href="culture.php?lang=id">
                                    <i class="fas fa-check"></i> Bahasa Indonesia
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?php echo getCurrentLanguage() === 'en' ? 'active' : ''; ?>" 
                                   href="culture.php?lang=en">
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
            <h1><i class="fas fa-theater-masks"></i> <?php echo t('culture_title'); ?></h1>
            <p><?php echo t('culture_subtitle'); ?></p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category => $items): ?>
                    <div class="culture-section">
                        <h2><?php echo htmlspecialchars($category); ?></h2>
                        <div class="culture-grid">
                            <?php foreach ($items as $culture): ?>
                                <div class="culture-card">
                                    <div class="culture-image">
                                        <?php if (!empty($culture['gambar']) && file_exists($culture['gambar'])): ?>
                                            <img src="<?php echo htmlspecialchars($culture['gambar']); ?>" alt="<?php echo htmlspecialchars($culture['nama_budaya']); ?>">
                                        <?php else: ?>
                                            <i class="fas fa-image"></i>
                                        <?php endif; ?>
                                    </div>
                                    <h3><?php echo htmlspecialchars($culture['nama_budaya']); ?></h3>
                                    <p class="origin">
                                        <i class="fas fa-map-pin"></i> <?php echo t('culture_origin'); ?>: <?php echo htmlspecialchars($culture['asal_daerah']); ?>
                                    </p>
                                    <p class="description"><?php echo htmlspecialchars($culture['deskripsi']); ?></p>
                                    <span class="category-badge"><?php echo htmlspecialchars($category); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-data"><?php echo t('nav_culture'); ?> data tidak ditemukan dalam database.</p>
            <?php endif; ?>

            <div class="culture-intro">
                <h2><i class="fas fa-lightbulb"></i> <?php echo t('culture_diversity_title'); ?></h2>
                <p><?php echo t('culture_diversity_p1'); ?></p>
                <p><?php echo t('culture_diversity_p2'); ?></p>
                <p><?php echo t('culture_diversity_p3'); ?></p>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>

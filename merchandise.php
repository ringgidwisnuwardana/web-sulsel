<?php
include 'language.php';
include 'config.php';

$merchandise = [];
$queryError = null;

// Ambil merchandise dari database
$query = "SELECT id, nama_produk, deskripsi, harga, gambar, kategori FROM merchandise ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    $queryError = mysqli_error($conn);
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $merchandise[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('product_title'); ?> - Sulawesi Selatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .product-card {
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2) !important;
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 3rem;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-body {
            padding: 25px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-category {
            display: inline-block;
            background: #e8f4f8;
            color: #0288d1;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 12px;
            width: fit-content;
            text-transform: uppercase;
        }
        
        .product-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 12px;
        }
        
        .product-description {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 15px;
            flex: 1;
            overflow: visible;
        }

        

        
        .intro-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 12px;
            margin-bottom: 50px;
        }
        
        .intro-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .intro-section p {
            font-size: 1.1rem;
            opacity: 0.95;
        }
    </style>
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
                        <a class="nav-link" href="tourism.php"><?php echo t('nav_tourism'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="merchandise.php"><?php echo t('nav_product'); ?></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-globe"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
                            <li>
                                <a class="dropdown-item <?php echo getCurrentLanguage() === 'id' ? 'active' : ''; ?>" 
                                   href="merchandise.php?lang=id">
                                    <i class="fas fa-check"></i> Bahasa Indonesia
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?php echo getCurrentLanguage() === 'en' ? 'active' : ''; ?>" 
                                   href="merchandise.php?lang=en">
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
            <h1><i class="fas fa-shopping-bag"></i> <?php echo t('product_title'); ?></h1>
            <p><?php echo t('product_subtitle'); ?></p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container">
            <!-- Intro -->
            <div class="intro-section">
                <h2><?php echo t('product_title'); ?></h2>
                <p><?php echo t('product_description'); ?></p>
            </div>

            <!-- Products Grid -->
            <?php if (!empty($merchandise)): ?>
                <div class="row g-4">
                    <?php foreach ($merchandise as $product): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow product-card h-100">
                                <div class="product-image">
                                    <?php if (!empty($product['gambar']) && file_exists($product['gambar'])): ?>
                                        <img src="<?php echo htmlspecialchars($product['gambar']); ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                                    <?php else: ?>
                                        <i class="fas fa-image"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="product-body">
                                    <span class="product-category"><?php echo htmlspecialchars($product['kategori']); ?></span>
                                    <h5 class="product-name"><?php echo htmlspecialchars($product['nama_produk']); ?></h5>
                                    <p class="product-description"><?php echo htmlspecialchars($product['deskripsi']); ?></p>







                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center py-5" role="alert">
                    <i class="fas fa-info-circle"></i> <?php echo t('msg_no_data'); ?>
                </div>
            <?php endif; ?>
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

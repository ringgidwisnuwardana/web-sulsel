<?php
include 'config.php';
include 'language.php';
?>

<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sulawesi Selatan - <?php echo t('home_title'); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🌴 Sulawesi Selatan</h1>
            </div>
            <div class="nav-controls">
                <ul class="nav-menu">
                    <li><a href="index.php" class="active"><?php echo t('nav_home'); ?></a></li>
                    <li><a href="#tentang"><?php echo t('nav_about'); ?></a></li>
                    <li><a href="history.php"><?php echo t('nav_history'); ?></a></li>
                    <li><a href="culture.php"><?php echo t('nav_culture'); ?></a></li>
                    <li><a href="tourism.php"><?php echo t('nav_tourism'); ?></a></li>
                    <li><a href="merchandise.php"><?php echo t('nav_product'); ?></a></li>
                </ul>
                <div class="language-switcher">
                    <a href="index.php?lang=id" class="lang-btn <?php echo getCurrentLanguage() === 'id' ? 'active' : ''; ?>">ID</a>
                    <a href="index.php?lang=en" class="lang-btn <?php echo getCurrentLanguage() === 'en' ? 'active' : ''; ?>">EN</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2><?php echo t('home_title'); ?></h2>
            <p><?php echo t('home_subtitle'); ?></p>
            <a href="#tentang" class="btn btn-primary btn-lg"><?php echo t('home_learn_more'); ?></a>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="about">
        <div class="container">
            <h2 class="section-title"><?php echo t('home_about_title'); ?></h2>
            <div class="about-content">
                <div class="about-text">
                    <p><?php echo t('home_about_p1'); ?></p>
                    <p><?php echo t('home_about_p2'); ?></p>
                    <p><?php echo t('home_about_p3'); ?></p>
                </div>
                <div class="about-stats">
                    <div class="stat-card">
                        <h3>27,686 km²</h3>
                        <p><?php echo t('home_area'); ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>8+ <?php echo t('home_population'); ?></h3>
                        <p><?php echo t('home_population'); ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>4</h3>
                        <p><?php echo t('home_ethnic'); ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>400+</h3>
                        <p><?php echo t('home_history_years'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Access -->
    <section class="quick-access">
        <div class="container">
            <h2 class="section-title"><?php echo t('home_explore'); ?></h2>
            <div class="access-grid">
                <div class="access-card">
                    <h3>📚 <?php echo t('home_history_label'); ?></h3>
                    <p><?php echo t('home_history_desc'); ?></p>
                    <a href="history.php" class="btn btn-secondary"><?php echo t('home_read_history'); ?></a>
                </div>
                <div class="access-card">
                    <h3>🎭 <?php echo t('home_culture_label'); ?></h3>
                    <p><?php echo t('home_culture_desc'); ?></p>
                    <a href="culture.php" class="btn btn-secondary"><?php echo t('home_view_culture'); ?></a>
                </div>
                <div class="access-card">
                    <h3>🏛️ <?php echo t('home_heritage_label'); ?></h3>
                    <p><?php echo t('home_heritage_desc'); ?></p>
                    <a href="culture.php" class="btn btn-secondary"><?php echo t('home_learn_more_lang'); ?></a>
                </div>
                <div class="access-card">
                    <h3>🗺️ <?php echo t('home_tourism_label'); ?></h3>
                    <p><?php echo t('home_tourism_desc'); ?></p>
                    <a href="tourism.php" class="btn btn-secondary"><?php echo t('home_learn_more_lang'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p><?php echo t('footer_copy'); ?></p>
            <p><?php echo t('footer_db'); ?></p>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

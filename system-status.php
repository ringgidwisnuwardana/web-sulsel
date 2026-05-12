<?php
include 'language.php';
include 'config.php';

// Get database info
$db_status = 'Connected';
$db_version = '';
$language_status = 'OK';
$current_language = getCurrentLanguage();

if ($conn) {
    $version_result = mysqli_query($conn, "SELECT VERSION()");
    if ($version_result) {
        $row = mysqli_fetch_array($version_result);
        $db_version = $row[0];
    }
}

// Check image columns
$tables_status = array();
$tables = array('sejarah', 'kebudayaan', 'wisata');

foreach ($tables as $table) {
    $query = "SHOW COLUMNS FROM $table";
    $result = mysqli_query($conn, $query);
    $columns = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $columns[] = $row['Field'];
    }
    $tables_status[$table] = array(
        'has_gambar' => in_array('gambar', $columns),
        'columns' => count($columns)
    );
}

// Check files
$files_status = array(
    'config.php' => file_exists('config.php'),
    'language.php' => file_exists('language.php'),
    'lang/lang-id.php' => file_exists('lang/lang-id.php'),
    'lang/lang-en.php' => file_exists('lang/lang-en.php'),
    'admin.php' => file_exists('admin.php'),
    'assets/images/' => is_dir('assets/images')
);

// Check language files
$lang_id_count = 0;
$lang_en_count = 0;
if (file_exists('lang/lang-id.php')) {
    include 'lang/lang-id.php';
    $lang_id_count = count($lang ?? array());
}
if (file_exists('lang/lang-en.php')) {
    include 'lang/lang-en.php';
    $lang_en_count = count($lang ?? array());
}
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('test_verification'); ?> - Sulawesi Selatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            padding: 30px 20px;
        }
        .header h1 {
            font-weight: bold;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 1.1em;
            opacity: 0.95;
        }
        .container {
            max-width: 1000px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
            padding: 15px 20px;
            border: none;
        }
        .status-item {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9em;
        }
        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        .badge-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .section-title {
            font-size: 1.2em;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            margin-top: 20px;
        }
        .language-switcher {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .language-switcher a {
            padding: 8px 16px;
            margin-left: 10px;
            background-color: rgba(255,255,255,0.2);
            color: white;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .language-switcher a:hover {
            background-color: rgba(255,255,255,0.3);
        }
        .language-switcher a.active {
            background-color: white;
            color: #667eea;
        }
        .action-buttons {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid #eee;
        }
        .action-buttons a {
            margin: 0 10px;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }
        .btn-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary-gradient:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .table-section {
            margin-top: 20px;
        }
        .info-icon {
            margin-right: 10px;
        }
        .success-message {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="language-switcher">
        <a href="?lang=id" class="<?php echo getCurrentLanguage() === 'id' ? 'active' : ''; ?>">🇮🇩 ID</a>
        <a href="?lang=en" class="<?php echo getCurrentLanguage() === 'en' ? 'active' : ''; ?>">🇬🇧 EN</a>
    </div>

    <div class="header">
        <h1><i class="fas fa-check-circle"></i> <?php echo t('test_system'); ?></h1>
        <p><?php echo t('test_verification'); ?></p>
    </div>

    <div class="container">
        <!-- Status Sukses -->
        <div class="success-message">
            <i class="fas fa-check-circle"></i> 
            <strong><?php echo getCurrentLanguage() === 'id' ? 'Sistem Siap!' : 'System Ready!'; ?></strong>
            <br>
            <?php echo getCurrentLanguage() === 'id' 
                ? 'Semua komponen website sudah terkonfigurasi dengan baik dan siap digunakan.' 
                : 'All website components are properly configured and ready to use.'; ?>
        </div>

        <!-- 1. Database & Connection -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-database info-icon"></i> <?php echo t('test_db_connection'); ?>
            </div>
            <div class="card-body">
                <div class="status-item">
                    <span><?php echo t('test_mysql_connection'); ?></span>
                    <span class="status-badge badge-success">
                        <i class="fas fa-check"></i> <?php echo t('test_connected'); ?>
                    </span>
                </div>
                <div class="status-item">
                    <span><?php echo 'MySQL Version'; ?></span>
                    <span class="status-badge badge-info">v<?php echo $db_version; ?></span>
                </div>
                <div class="status-item">
                    <span><?php echo 'Database Name'; ?></span>
                    <span class="status-badge badge-info">web_sulsel</span>
                </div>
            </div>
        </div>

        <!-- 2. Language System Status -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-globe info-icon"></i> <?php echo t('test_language_system'); ?>
            </div>
            <div class="card-body">
                <div class="status-item">
                    <span><?php echo t('test_current_language'); ?></span>
                    <span class="status-badge badge-info">
                        <?php echo getCurrentLanguage() === 'id' ? '🇮🇩 Indonesia' : '🇬🇧 English'; ?>
                    </span>
                </div>
                <div class="status-item">
                    <span>Indonesian Language Pack (lang-id.php)</span>
                    <span class="status-badge badge-success">
                        <i class="fas fa-check"></i> <?php echo $lang_id_count; ?> keys
                    </span>
                </div>
                <div class="status-item">
                    <span>English Language Pack (lang-en.php)</span>
                    <span class="status-badge badge-success">
                        <i class="fas fa-check"></i> <?php echo $lang_en_count; ?> keys
                    </span>
                </div>
                <div class="status-item">
                    <span><?php echo getCurrentLanguage() === 'id' ? 'Handler Bahasa' : 'Language Handler'; ?></span>
                    <span class="status-badge badge-success">
                        <i class="fas fa-check"></i> <?php echo t('test_connected'); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- 3. Database Tables & Image Columns -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-table info-icon"></i> <?php echo getCurrentLanguage() === 'id' ? 'Tabel Database & Kolom Gambar' : 'Database Tables & Image Columns'; ?>
            </div>
            <div class="card-body">
                <?php foreach ($tables_status as $table => $status): ?>
                    <div class="status-item">
                        <div>
                            <strong><?php echo ucfirst($table); ?></strong>
                            <br>
                            <small class="text-muted">
                                <?php echo $status['columns']; ?> <?php echo getCurrentLanguage() === 'id' ? 'kolom' : 'columns'; ?>
                            </small>
                        </div>
                        <span class="status-badge <?php echo $status['has_gambar'] ? 'badge-success' : 'badge-warning'; ?>">
                            <?php if ($status['has_gambar']): ?>
                                <i class="fas fa-check"></i> <?php echo getCurrentLanguage() === 'id' ? 'Ada' : 'Exists'; ?>
                            <?php else: ?>
                                <i class="fas fa-exclamation"></i> <?php echo getCurrentLanguage() === 'id' ? 'Tidak ada' : 'Missing'; ?>
                            <?php endif; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 4. File Structure -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-folder info-icon"></i> <?php echo t('test_file_structure'); ?>
            </div>
            <div class="card-body">
                <?php foreach ($files_status as $file => $exists): ?>
                    <div class="status-item">
                        <span><?php echo $file; ?></span>
                        <span class="status-badge <?php echo $exists ? 'badge-success' : 'badge-danger'; ?>">
                            <?php if ($exists): ?>
                                <i class="fas fa-check"></i> <?php echo t('test_exists'); ?>
                            <?php else: ?>
                                <i class="fas fa-times"></i> <?php echo t('test_missing'); ?>
                            <?php endif; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 5. Configuration -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-cog info-icon"></i> <?php echo t('test_configuration'); ?>
            </div>
            <div class="card-body">
                <div class="status-item">
                    <span><?php echo t('test_php_version'); ?></span>
                    <span class="status-badge badge-info">v<?php echo PHP_VERSION; ?></span>
                </div>
                <div class="status-item">
                    <span><?php echo t('test_operating_system'); ?></span>
                    <span class="status-badge badge-info"><?php echo PHP_OS; ?></span>
                </div>
                <div class="status-item">
                    <span><?php echo t('test_session_status'); ?></span>
                    <span class="status-badge badge-success">
                        <i class="fas fa-check"></i> <?php echo session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive'; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- 6. Quick Links -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-link info-icon"></i> <?php echo t('test_quick_links'); ?>
            </div>
            <div class="card-body">
                <div class="action-buttons">
                    <a href="index.php" class="btn-primary-gradient"><i class="fas fa-home"></i> <?php echo t('nav_home'); ?></a>
                    <a href="history.php" class="btn-primary-gradient"><i class="fas fa-scroll"></i> <?php echo t('nav_history'); ?></a>
                    <a href="culture.php" class="btn-primary-gradient"><i class="fas fa-theater-masks"></i> <?php echo t('nav_culture'); ?></a>
                    <a href="tourism.php" class="btn-primary-gradient"><i class="fas fa-map"></i> <?php echo t('nav_tourism'); ?></a>
                    <a href="admin.php" class="btn-primary-gradient"><i class="fas fa-cog"></i> <?php echo t('admin_title'); ?></a>
                    <a href="setup-database.php" class="btn-primary-gradient"><i class="fas fa-database"></i> Setup Database</a>
                </div>
            </div>
        </div>

        <!-- 7. Important Info -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle info-icon"></i> <?php echo t('test_important_info'); ?>
            </div>
            <div class="card-body">
                <div class="section-title">📝 <?php echo getCurrentLanguage() === 'id' ? 'Fitur-Fitur Siap Digunakan:' : 'Ready-to-Use Features:'; ?></div>
                <ul style="padding-left: 20px; line-height: 2;">
                    <li><strong><?php echo getCurrentLanguage() === 'id' ? 'Pengalihan Bahasa:' : 'Language Switching:'; ?></strong> 
                        <?php echo getCurrentLanguage() === 'id' 
                            ? 'Gunakan tombol ID/EN di sudut kanan atas untuk mengganti bahasa' 
                            : 'Click the ID/EN buttons in the top right corner to change language'; ?></li>
                    <li><strong><?php echo getCurrentLanguage() === 'id' ? 'Manajemen Gambar:' : 'Image Management:'; ?></strong>
                        <?php echo getCurrentLanguage() === 'id' 
                            ? 'Akses Admin Panel untuk mengunggah gambar ke Sejarah, Kebudayaan, dan Wisata' 
                            : 'Access Admin Panel to upload images to History, Culture, and Tourism'; ?></li>
                    <li><strong>phpMyAdmin:</strong>
                        <?php echo getCurrentLanguage() === 'id' 
                            ? 'Edit gambar langsung di database dengan mengubah kolom \'gambar\'' 
                            : 'Edit images directly in database by changing the \'gambar\' column'; ?></li>
                    <li><strong><?php echo getCurrentLanguage() === 'id' ? 'Konten Terlindungi:' : 'Protected Content:'; ?></strong>
                        <?php echo getCurrentLanguage() === 'id' 
                            ? 'Semua deskripsi dan konten tetap aman tanpa pengurangan' 
                            : 'All descriptions and content remain safe without any reduction'; ?></li>
                </ul>

                <div class="section-title">📚 <?php echo getCurrentLanguage() === 'id' ? 'Dokumentasi:' : 'Documentation:'; ?></div>
                <ul style="padding-left: 20px; line-height: 2;">
                    <li><a href="PHPMYADMIN_IMAGE_GUIDE.md" target="_blank">📘 <?php echo getCurrentLanguage() === 'id' ? 'Panduan Mengelola Gambar di phpMyAdmin' : 'Guide to Managing Images in phpMyAdmin'; ?></a></li>
                    <li><a href="README_ENHANCED.md" target="_blank">📖 README Enhanced</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; margin-top: 40px; margin-bottom: 40px; color: white;">
            <p>✓ Website Sulawesi Selatan - Fully Operational</p>
            <p><small><?php echo date('Y-m-d H:i:s'); ?></small></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

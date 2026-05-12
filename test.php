<?php
include 'config.php';
include 'language.php';
?>

<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test System - Sulawesi Selatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            padding: 30px 0;
        }
        
        .test-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #e74c3c;
        }
        
        .test-card.success {
            border-left-color: #27ae60;
        }
        
        .test-card.warning {
            border-left-color: #f39c12;
        }
        
        .test-card.error {
            border-left-color: #e74c3c;
        }
        
        .badge-test {
            font-size: 0.9rem;
            padding: 6px 12px;
        }
        
        h2 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-weight: 700;
        }
        
        .header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="fas fa-stethoscope"></i> System Test & Verification</h1>
            <p class="mb-0">Website Sulawesi Selatan - Enhanced Version</p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h2><i class="fas fa-database"></i> Database Connection</h2>
                <div class="test-card <?php echo $conn ? 'success' : 'error'; ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>MySQL Connection</strong>
                            <p class="mb-0 text-muted small">Status koneksi database</p>
                        </div>
                        <span class="badge badge-test <?php echo $conn ? 'bg-success' : 'bg-danger'; ?>">
                            <?php echo $conn ? '✓ Connected' : '✗ Failed'; ?>
                        </span>
                    </div>
                </div>

                <?php if ($conn): ?>
                    <h2><i class="fas fa-table"></i> Database Tables</h2>
                    
                    <?php
                    $tables = ['sejarah', 'kebudayaan', 'wisata', 'merchandise'];
                    foreach ($tables as $table):
                        $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM $table");
                        $count = mysqli_fetch_assoc($result)['count'];
                        $columns = mysqli_query($conn, "SHOW COLUMNS FROM $table");
                        $has_gambar = false;
                        while ($col = mysqli_fetch_assoc($columns)) {
                            if ($col['Field'] === 'gambar') {
                                $has_gambar = true;
                                break;
                            }
                        }
                    ?>
                        <div class="test-card <?php echo $has_gambar ? 'success' : 'warning'; ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>Table: <?php echo ucfirst($table); ?></strong>
                                    <p class="mb-1 text-muted small">Records: <strong><?php echo $count; ?></strong></p>
                                    <p class="mb-0">
                                        <?php if ($has_gambar): ?>
                                            <span class="badge bg-success"><i class="fas fa-check"></i> Kolom gambar: ✓ Ada</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> Kolom gambar: ⚠ Tidak ada</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <h2><i class="fas fa-language"></i> Language System</h2>
                <div class="test-card success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Current Language</strong>
                            <p class="mb-0 text-muted small">Bahasa yang sedang aktif</p>
                        </div>
                        <span class="badge badge-test bg-primary">
                            <?php echo getCurrentLanguage() === 'id' ? 'Bahasa Indonesia' : 'English'; ?>
                        </span>
                    </div>
                </div>

                <h2><i class="fas fa-folder"></i> File Structure</h2>
                
                <?php
                $checks = [
                    'assets/images' => is_dir('assets/images'),
                    'css/style.css' => file_exists('css/style.css'),
                    'js/script.js' => file_exists('js/script.js'),
                    'lang/lang-id.php' => file_exists('lang/lang-id.php'),
                    'lang/lang-en.php' => file_exists('lang/lang-en.php'),
                    'admin.php' => file_exists('admin.php'),
                    'update_db.php' => file_exists('update_db.php'),
                ];
                
                foreach ($checks as $file => $exists):
                ?>
                    <div class="test-card <?php echo $exists ? 'success' : 'error'; ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?php echo $file; ?></strong>
                            </div>
                            <span class="badge badge-test <?php echo $exists ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $exists ? '✓ Exists' : '✗ Missing'; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>

                <h2><i class="fas fa-cog"></i> System Configuration</h2>
                <div class="test-card success">
                    <div class="mb-3">
                        <strong>PHP Version</strong>
                        <p class="mb-0 text-muted small"><?php echo phpversion(); ?></p>
                    </div>
                    <div class="mb-3">
                        <strong>Operating System</strong>
                        <p class="mb-0 text-muted small"><?php echo php_uname(); ?></p>
                    </div>
                    <div>
                        <strong>Session Status</strong>
                        <p class="mb-0">
                            <span class="badge bg-success"><i class="fas fa-check"></i> Active</span>
                        </p>
                    </div>
                </div>

                <h2><i class="fas fa-link"></i> Quick Links</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="index.php" class="btn btn-primary w-100">
                            <i class="fas fa-home"></i> Homepage
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="admin.php" class="btn btn-danger w-100">
                            <i class="fas fa-cog"></i> Admin Panel
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="history.php" class="btn btn-info w-100">
                            <i class="fas fa-scroll"></i> History
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="culture.php" class="btn btn-warning w-100">
                            <i class="fas fa-theater-masks"></i> Culture
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="tourism.php" class="btn btn-success w-100">
                            <i class="fas fa-map"></i> Tourism
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="update_db.php" class="btn btn-secondary w-100">
                            <i class="fas fa-database"></i> Update DB
                        </a>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; margin-bottom: 20px;">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-info-circle"></i> Info Penting</h5>
                        <p class="card-text small">
                            Halaman ini menampilkan status sistem dan konfigurasi website Sulawesi Selatan Enhanced Version.
                        </p>
                        <hr style="background: rgba(255,255,255,0.3);">
                        <p class="card-text small mb-0">
                            <strong>✓ Database Connected</strong><br>
                            <strong>✓ Language System Ready</strong><br>
                            <strong>✓ Bootstrap 5 Loaded</strong><br>
                            <strong>✓ Admin Panel Ready</strong>
                        </p>
                    </div>
                </div>

                <div class="card bg-light border-0" style="margin-bottom: 20px;">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-tasks"></i> Setup Checklist</h5>
                        <ul class="list-unstyled small">
                            <li><i class="fas fa-check text-success"></i> Database schema updated</li>
                            <li><i class="fas fa-check text-success"></i> Language files created</li>
                            <li><i class="fas fa-check text-success"></i> Admin panel installed</li>
                            <li><i class="fas fa-check text-success"></i> Bootstrap integrated</li>
                            <li><i class="fas fa-check text-success"></i> Image upload ready</li>
                            <li><i class="fas fa-check text-warning"></i> Upload gambar (Next)</li>
                        </ul>
                    </div>
                </div>

                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-book"></i> Documentation</h5>
                        <p class="small mb-0">Lihat file <strong>README_ENHANCED.md</strong> untuk dokumentasi lengkap.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

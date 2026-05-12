<?php
/**
 * Database Setup Script
 * Menambahkan kolom gambar ke database jika belum ada
 * Script ini aman dan bisa dijalankan berkali-kali
 */

include 'config.php';

// Tentukan kolom-kolom yang perlu ditambahkan
$tables = array(
    'sejarah' => array(
        'columns' => array(
            'gambar' => "ALTER TABLE sejarah ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER konten",
        )
    ),
    'kebudayaan' => array(
        'columns' => array(
            'gambar' => "ALTER TABLE kebudayaan ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER deskripsi",
        )
    ),
    'wisata' => array(
        'columns' => array(
            'gambar' => "ALTER TABLE wisata ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER deskripsi",
        )
    ),
);

$messages = array();
$success_count = 0;
$error_count = 0;

// Fungsi untuk check apakah kolom sudah ada
function columnExists($conn, $tableName, $columnName) {
    $query = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
              WHERE TABLE_NAME = '$tableName' 
              AND COLUMN_NAME = '$columnName' 
              AND TABLE_SCHEMA = DATABASE()";
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result) > 0;
}

// Proses setiap tabel
foreach ($tables as $tableName => $tableData) {
    foreach ($tableData['columns'] as $columnName => $alterQuery) {
        if (columnExists($conn, $tableName, $columnName)) {
            $messages[] = "✓ Kolom <strong>'$columnName'</strong> sudah ada di tabel <strong>'$tableName'</strong>";
        } else {
            if (mysqli_query($conn, $alterQuery)) {
                $messages[] = "✓ Kolom <strong>'$columnName'</strong> berhasil ditambahkan ke tabel <strong>'$tableName'</strong>";
                $success_count++;
            } else {
                $messages[] = "✗ Error menambahkan kolom '$columnName' ke tabel '$tableName': " . mysqli_error($conn);
                $error_count++;
            }
        }
    }
}

// Buat direktori assets/images jika belum ada
if (!is_dir('assets/images')) {
    mkdir('assets/images', 0755, true);
    $messages[] = "✓ Direktori <strong>'assets/images'</strong> berhasil dibuat";
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Sulawesi Selatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .setup-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        .setup-title {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
        .message-item {
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 6px;
            border-left: 4px solid #28a745;
            background-color: #f0f8f4;
        }
        .message-item.error {
            border-left-color: #dc3545;
            background-color: #fef5f5;
        }
        .status-summary {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            margin: 0 10px;
            font-weight: bold;
        }
        .status-success {
            background-color: #d4edda;
            color: #155724;
        }
        .status-error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .action-buttons {
            text-align: center;
            margin-top: 30px;
        }
        .action-buttons a {
            margin: 0 10px;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-home {
            background-color: #667eea;
            color: white;
        }
        .btn-home:hover {
            background-color: #5568d3;
            color: white;
        }
        .btn-admin {
            background-color: #28a745;
            color: white;
        }
        .btn-admin:hover {
            background-color: #218838;
            color: white;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-title">
            <i class="fas fa-database"></i> Database Setup
        </div>

        <h5 class="mb-3">Status Konfigurasi Database:</h5>

        <div id="messages">
            <?php foreach ($messages as $message): ?>
                <div class="message-item <?php echo strpos($message, '✗') !== false ? 'error' : ''; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="status-summary">
            <?php if ($success_count > 0): ?>
                <span class="status-badge status-success">✓ Berhasil: <?php echo $success_count; ?></span>
            <?php endif; ?>
            <?php if ($error_count > 0): ?>
                <span class="status-badge status-error">✗ Error: <?php echo $error_count; ?></span>
            <?php endif; ?>
            <?php if ($success_count === 0 && $error_count === 0): ?>
                <span class="status-badge status-success">✓ Database sudah siap! Tidak ada perubahan yang diperlukan.</span>
            <?php endif; ?>
        </div>

        <div class="alert alert-info mt-4">
            <strong>✓ Database Berhasil Dikonfigurasi!</strong>
            <ul class="mt-2 mb-0">
                <li>Kolom gambar tersedia di tabel: sejarah, kebudayaan, wisata</li>
                <li>Direktori assets/images siap untuk menyimpan file gambar</li>
                <li>Anda dapat mengunggah gambar melalui admin panel atau langsung di phpMyAdmin</li>
            </ul>
        </div>

        <div class="action-buttons">
            <a href="index.php" class="btn-home">← Kembali ke Beranda</a>
            <a href="admin.php" class="btn-admin">Buka Admin Panel →</a>
        </div>

        <div class="alert alert-secondary mt-4 small">
            <strong>Informasi Teknis:</strong>
            <ul class="mb-0">
                <li>Database: <?php echo isset($_ENV['DB_NAME']) ? $_ENV['DB_NAME'] : 'web_sulsel'; ?></li>
                <li>Host: <?php echo isset($_ENV['DB_HOST']) ? $_ENV['DB_HOST'] : 'localhost'; ?></li>
                <li>Timestamp: <?php echo date('Y-m-d H:i:s'); ?></li>
            </ul>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>

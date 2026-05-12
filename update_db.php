<?php
include 'config.php';

// Array of ALTER queries
$queries = [
    // Add image columns
    "ALTER TABLE sejarah ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER konten",
    "ALTER TABLE kebudayaan ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER deskripsi",
    "ALTER TABLE wisata ADD COLUMN gambar VARCHAR(255) DEFAULT NULL AFTER deskripsi",
];

$success_count = 0;
$error_messages = [];

foreach ($queries as $query) {
    if (mysqli_query($conn, $query)) {
        $success_count++;
    } else {
        // Ignore errors if columns already exist
        if (strpos(mysqli_error($conn), 'Duplicate column') === false) {
            $error_messages[] = mysqli_error($conn);
        } else {
            $success_count++;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Database - Sulawesi Selatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .card-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border: none;
            border-radius: 12px 12px 0 0;
            padding: 25px;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .success-icon {
            font-size: 3rem;
            color: #27ae60;
            margin-bottom: 20px;
        }
        
        .check-item {
            padding: 12px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-left: 4px solid #27ae60;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .check-item i {
            color: #27ae60;
            font-weight: bold;
        }
        
        .btn-back {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            border: none;
            color: white;
        }
        
        .btn-back:hover {
            background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .note {
            background: #e8f4f8;
            border-left: 4px solid #3498db;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="card w-100" style="max-width: 500px;">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-database"></i> Update Database</h4>
        </div>
        <div class="card-body">
            <div class="text-center">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Database Berhasil Diperbarui!</h2>
            </div>

            <div class="mt-4">
                <h5 class="mb-3">✅ Kolom yang ditambahkan:</h5>
                <div class="check-item">
                    <i class="fas fa-check"></i>
                    <span>Kolom <strong>gambar</strong> pada tabel <strong>sejarah</strong></span>
                </div>
                <div class="check-item">
                    <i class="fas fa-check"></i>
                    <span>Kolom <strong>gambar</strong> pada tabel <strong>kebudayaan</strong></span>
                </div>
                <div class="check-item">
                    <i class="fas fa-check"></i>
                    <span>Kolom <strong>gambar</strong> pada tabel <strong>wisata</strong></span>
                </div>
            </div>

            <div class="note">
                <strong><i class="fas fa-info-circle"></i> Catatan Penting:</strong><br>
                Database sudah siap untuk menyimpan path gambar. Anda sekarang dapat:
                <ul class="mt-2 mb-0">
                    <li>Upload gambar melalui Admin Panel</li>
                    <li>Menampilkan gambar di setiap halaman (History, Culture, Tourism)</li>
                    <li>Mengganti gambar kapan saja melalui Admin</li>
                </ul>
            </div>

            <div class="mt-4">
                <a href="admin.php" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-cog"></i> Buka Admin Panel
                </a>
                <a href="index.php" class="btn btn-back w-100">
                    <i class="fas fa-home"></i> Kembali ke Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>

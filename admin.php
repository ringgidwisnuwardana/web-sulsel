<?php
include 'language.php';
include 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Handle file upload untuk sejarah
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['type'])) {
    $type = $_POST['type'];
    $id = $_POST['id'];
    
    if ($type == 'history' && isset($_FILES['image'])) {
        $file = $_FILES['image'];
        $filename = 'assets/images/history_' . $id . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        
        // Create directory if not exists
        if (!is_dir('assets/images')) {
            mkdir('assets/images', 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $filename)) {
            $query = "UPDATE sejarah SET gambar = '$filename' WHERE id = $id";
            mysqli_query($conn, $query);
            $success = "Gambar berhasil diupload";
        }
    } elseif ($type == 'culture' && isset($_FILES['image'])) {
        $file = $_FILES['image'];
        $filename = 'assets/images/culture_' . $id . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        
        if (!is_dir('assets/images')) {
            mkdir('assets/images', 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $filename)) {
            $query = "UPDATE kebudayaan SET gambar = '$filename' WHERE id = $id";
            mysqli_query($conn, $query);
            $success = "Gambar berhasil diupload";
        }
    } elseif ($type == 'tourism' && isset($_FILES['image'])) {
        $file = $_FILES['image'];
        $filename = 'assets/images/tourism_' . $id . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        
        if (!is_dir('assets/images')) {
            mkdir('assets/images', 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $filename)) {
            $query = "UPDATE wisata SET gambar = '$filename' WHERE id = $id";
            mysqli_query($conn, $query);
            $success = "Gambar berhasil diupload";
        }
    }
}

// Get all data
$histories = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM sejarah ORDER BY tahun ASC"), MYSQLI_ASSOC);
$cultures = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM kebudayaan ORDER BY id ASC"), MYSQLI_ASSOC);
$wisatas = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM wisata ORDER BY rating DESC"), MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="<?php echo getCurrentLanguage(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sulawesi Selatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e74c3c;
            --secondary-color: #2c3e50;
            --accent-color: #f39c12;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #34495e 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: var(--accent-color);
        }
        
        .content-area {
            padding: 30px;
        }
        
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #c0392b 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }
        
        .image-preview {
            max-width: 100px;
            max-height: 100px;
            border-radius: 4px;
            object-fit: cover;
        }
        
        .table-responsive {
            margin-top: 20px;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .badge {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        h2 {
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <div class="p-3 mb-4 text-white">
                <h4 class="mb-0"><i class="fas fa-cog"></i> <?php echo t('admin_title'); ?></h4>
                <small><?php echo t('admin_manage'); ?></small>
            </div>
            <nav>
                <a href="#" onclick="showTab('history')" class="active" data-tab="history">
                    <i class="fas fa-scroll me-2"></i> <?php echo t('admin_history'); ?>
                </a>
                <a href="#" onclick="showTab('culture')" data-tab="culture">
                    <i class="fas fa-theater-masks me-2"></i> <?php echo t('admin_culture'); ?>
                </a>
                <a href="#" onclick="showTab('tourism')" data-tab="tourism">
                    <i class="fas fa-map me-2"></i> <?php echo t('admin_tourism'); ?>
                </a>
                <a href="index.php">
                    <i class="fas fa-home me-2"></i> <?php echo t('admin_back_website'); ?>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="content-area">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo t('admin_upload_success'); ?>
                    </div>
                <?php endif; ?>

                <!-- History Tab -->
                <div id="history-tab" class="tab-content">
                    <h2><i class="fas fa-scroll"></i> <?php echo t('admin_manage_history'); ?></h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th><?php echo t('admin_year'); ?></th>
                                    <th><?php echo t('admin_title_label'); ?></th>
                                    <th><?php echo t('admin_image'); ?></th>
                                    <th><?php echo t('admin_action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($histories as $h): ?>
                                    <tr>
                                        <td><span class="badge bg-primary"><?php echo $h['tahun']; ?></span></td>
                                        <td><?php echo htmlspecialchars($h['judul']); ?></td>
                                        <td>
                                            <?php if (!empty($h['gambar']) && file_exists($h['gambar'])): ?>
                                                <img src="<?php echo $h['gambar']; ?>" class="image-preview" alt="">
                                            <?php else: ?>
                                            <span class="text-muted small"><i class="fas fa-image"></i> <?php echo t('admin_no_image'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal<?php echo $h['id']; ?>">
                                                <i class="fas fa-upload"></i> <?php echo t('admin_upload_btn'); ?>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Upload Modal -->
                                    <div class="modal fade" id="uploadModal<?php echo $h['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title"><i class="fas fa-image"></i> <?php echo t('admin_upload_dialog'); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <p><strong><?php echo htmlspecialchars($h['judul']); ?></strong></p>
                                                        <input type="hidden" name="type" value="history">
                                                        <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label"><?php echo t('admin_select_image'); ?></label>
                                                            <input type="file" class="form-control" name="image" accept="image/*" required>
                                                            <small class="text-muted"><?php echo t('admin_format_info'); ?></small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo t('admin_cancel'); ?></button>
                                                        <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> <?php echo t('admin_upload_btn'); ?></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Culture Tab -->
                <div id="culture-tab" class="tab-content" style="display: none;">
                    <h2><i class="fas fa-theater-masks"></i> <?php echo t('admin_manage_culture'); ?></h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th><?php echo t('admin_name'); ?></th>
                                    <th><?php echo t('admin_category'); ?></th>
                                    <th><?php echo t('admin_image'); ?></th>
                                    <th><?php echo t('admin_action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cultures as $c): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($c['nama_budaya']); ?></td>
                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($c['kategori']); ?></span></td>
                                        <td>
                                            <?php if (!empty($c['gambar']) && file_exists($c['gambar'])): ?>
                                                <img src="<?php echo $c['gambar']; ?>" class="image-preview" alt="">
                                            <?php else: ?>
                                            <span class="text-muted small"><i class="fas fa-image"></i> <?php echo t('admin_no_image'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModalCulture<?php echo $c['id']; ?>">
                                                <i class="fas fa-upload"></i> <?php echo t('admin_upload_btn'); ?>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Upload Modal -->
                                    <div class="modal fade" id="uploadModalCulture<?php echo $c['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title"><i class="fas fa-image"></i> <?php echo t('admin_upload_dialog'); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <p><strong><?php echo htmlspecialchars($c['nama_budaya']); ?></strong></p>
                                                        <input type="hidden" name="type" value="culture">
                                                        <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label"><?php echo t('admin_select_image'); ?></label>
                                                            <input type="file" class="form-control" name="image" accept="image/*" required>
                                                            <small class="text-muted"><?php echo t('admin_format_info'); ?></small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo t('admin_cancel'); ?></button>
                                                        <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> <?php echo t('admin_upload_btn'); ?></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tourism Tab -->
                <div id="tourism-tab" class="tab-content" style="display: none;">
                    <h2><i class="fas fa-map"></i> <?php echo t('admin_manage_tourism'); ?></h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th><?php echo t('admin_name'); ?></th>
                                    <th><?php echo t('admin_location'); ?></th>
                                    <th><?php echo t('admin_image'); ?></th>
                                    <th><?php echo t('admin_action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($wisatas as $w): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($w['nama_wisata']); ?></td>
                                        <td><small><?php echo htmlspecialchars($w['lokasi']); ?></small></td>
                                        <td>
                                            <?php if (!empty($w['gambar']) && file_exists($w['gambar'])): ?>
                                                <img src="<?php echo $w['gambar']; ?>" class="image-preview" alt="">
                                            <?php else: ?>
                                            <span class="text-muted small"><i class="fas fa-image"></i> <?php echo t('admin_no_image'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModalTourism<?php echo $w['id']; ?>">
                                                <i class="fas fa-upload"></i> <?php echo t('admin_upload_btn'); ?>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Upload Modal -->
                                    <div class="modal fade" id="uploadModalTourism<?php echo $w['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title"><i class="fas fa-image"></i> <?php echo t('admin_upload_dialog'); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <p><strong><?php echo htmlspecialchars($w['nama_wisata']); ?></strong></p>
                                                        <input type="hidden" name="type" value="tourism">
                                                        <input type="hidden" name="id" value="<?php echo $w['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label"><?php echo t('admin_select_image'); ?></label>
                                                            <input type="file" class="form-control" name="image" accept="image/*" required>
                                                            <small class="text-muted"><?php echo t('admin_format_info'); ?></small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo t('admin_cancel'); ?></button>
                                                        <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> <?php echo t('admin_upload_btn'); ?></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showTab(tabName) {
            event.preventDefault();
            
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.style.display = 'none';
            });
            
            // Remove active class from all links
            document.querySelectorAll('.sidebar a').forEach(link => {
                link.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-tab').style.display = 'block';
            
            // Add active class to clicked link
            event.target.closest('a').classList.add('active');
        }
    </script>
</body>
</html>

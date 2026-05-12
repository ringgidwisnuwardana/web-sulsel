<?php
// API untuk mendapatkan data wisata dalam format JSON
header('Content-Type: application/json');
include '../config.php';

try {
    // Optional: filter berdasarkan kategori
    $kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';
    
    if ($kategori) {
        $query = "SELECT * FROM wisata WHERE kategori = '$kategori' ORDER BY rating DESC";
    } else {
        $query = "SELECT * FROM wisata ORDER BY rating DESC";
    }
    
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        throw new Exception("Error: " . mysqli_error($conn));
    }
    
    $wisata = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $wisata[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $wisata,
        'count' => count($wisata)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

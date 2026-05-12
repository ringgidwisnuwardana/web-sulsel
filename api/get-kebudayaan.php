<?php
// API untuk mendapatkan data kebudayaan dalam format JSON
header('Content-Type: application/json');
include '../config.php';

try {
    // Optional: filter berdasarkan kategori
    $kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';
    
    if ($kategori) {
        $query = "SELECT * FROM kebudayaan WHERE kategori = '$kategori' ORDER BY id ASC";
    } else {
        $query = "SELECT * FROM kebudayaan ORDER BY id ASC";
    }
    
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        throw new Exception("Error: " . mysqli_error($conn));
    }
    
    $kebudayaan = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $kebudayaan[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $kebudayaan,
        'count' => count($kebudayaan)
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

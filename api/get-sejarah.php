<?php
// API untuk mendapatkan data sejarah dalam format JSON
header('Content-Type: application/json');
include '../config.php';

try {
    $query = "SELECT * FROM sejarah ORDER BY tahun ASC";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        throw new Exception("Error: " . mysqli_error($conn));
    }
    
    $sejarah = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $sejarah[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $sejarah,
        'count' => count($sejarah)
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

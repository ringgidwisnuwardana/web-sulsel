<?php
header('Content-Type: application/json');
include '../config.php';

// GET - Ambil semua merchandise atau merchandise dengan ID tertentu
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        // Ambil merchandise berdasarkan ID
        $id = intval($_GET['id']);
        $query = "SELECT * FROM merchandise WHERE id = $id";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $merchandise = mysqli_fetch_assoc($result);
            echo json_encode(['success' => true, 'data' => $merchandise]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Merchandise tidak ditemukan']);
        }
    } else {
        // Ambil semua merchandise
        $query = "SELECT * FROM merchandise ORDER BY created_at DESC";
        $result = mysqli_query($conn, $query);
        
        if ($result) {
            $merchandise = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $merchandise[] = $row;
            }
            echo json_encode(['success' => true, 'data' => $merchandise]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error query: ' . mysqli_error($conn)]);
        }
    }
}

// POST - Tambah merchandise baru
else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['nama_produk']) || !isset($data['deskripsi']) || !isset($data['harga'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Field wajib diisi: nama_produk, deskripsi, harga']);
        exit;
    }
    
    $nama_produk = mysqli_real_escape_string($conn, $data['nama_produk']);
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);
    $harga = intval($data['harga']);
    $gambar = isset($data['gambar']) ? mysqli_real_escape_string($conn, $data['gambar']) : null;
    $kategori = isset($data['kategori']) ? mysqli_real_escape_string($conn, $data['kategori']) : null;
    
    $query = "INSERT INTO merchandise (nama_produk, deskripsi, harga, gambar, kategori) 
              VALUES ('$nama_produk', '$deskripsi', $harga, " . ($gambar ? "'$gambar'" : "NULL") . ", " . ($kategori ? "'$kategori'" : "NULL") . ")";
    
    if (mysqli_query($conn, $query)) {
        $id = mysqli_insert_id($conn);
        echo json_encode(['success' => true, 'message' => 'Merchandise berhasil ditambahkan', 'id' => $id]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
    }
}

// PUT - Update merchandise
else if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID merchandise wajib diisi']);
        exit;
    }
    
    $id = intval($data['id']);
    $updates = [];
    
    if (isset($data['nama_produk'])) {
        $nama_produk = mysqli_real_escape_string($conn, $data['nama_produk']);
        $updates[] = "nama_produk = '$nama_produk'";
    }
    if (isset($data['deskripsi'])) {
        $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);
        $updates[] = "deskripsi = '$deskripsi'";
    }
    if (isset($data['harga'])) {
        $harga = intval($data['harga']);
        $updates[] = "harga = $harga";
    }
    if (isset($data['gambar'])) {
        $gambar = mysqli_real_escape_string($conn, $data['gambar']);
        $updates[] = "gambar = '$gambar'";
    }
    if (isset($data['kategori'])) {
        $kategori = mysqli_real_escape_string($conn, $data['kategori']);
        $updates[] = "kategori = '$kategori'";
    }
    
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Tidak ada data yang diupdate']);
        exit;
    }
    
    $query = "UPDATE merchandise SET " . implode(", ", $updates) . " WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Merchandise berhasil diupdate']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
    }
}

// DELETE - Hapus merchandise
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID merchandise wajib diisi']);
        exit;
    }
    
    $id = intval($data['id']);
    $query = "DELETE FROM merchandise WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo json_encode(['success' => true, 'message' => 'Merchandise berhasil dihapus']);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Merchandise tidak ditemukan']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($conn)]);
    }
}

else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method tidak didukung']);
}
?>

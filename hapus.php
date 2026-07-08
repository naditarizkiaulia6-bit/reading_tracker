<?php

require_once 'koneksi.php';

// Header untuk mengirim response sebagai JSON
header('Content-Type: application/json');

// Ambil parameter id dari GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Validasi id
if ($id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID buku tidak valid!'
    ]);
    exit;
}

try {
    // Gunakan prepared statement untuk keamanan
    $query = $pdo->prepare("DELETE FROM buku WHERE id = :id");
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    
    // Execute query
    $query->execute();
    
    // Cek apakah ada baris yang terhapus (jika rowCount > 0, berarti buku berhasil dihapus)
    if ($query->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Buku berhasil dihapus!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Buku tidak ditemukan!'
        ]);
    }
    
} catch (PDOException $e) {
    // Jika terjadi error database
    echo json_encode([
        'success' => false,
        'message' => 'Error database: ' . $e->getMessage()
    ]);
}
?>

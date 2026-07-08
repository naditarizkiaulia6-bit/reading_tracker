<?php

require_once 'koneksi.php';

// Cek apakah request method POST (form submitted)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ===== VALIDASI INPUT =====
    $errors = [];
    
    // Validasi judul (wajib diisi)
    $judul = isset($_POST['judul']) ? sanitasi($_POST['judul']) : '';
    if (empty($judul)) {
        $errors[] = 'Judul buku wajib diisi!';
    }
    
    // Validasi penulis (wajib diisi)
    $penulis = isset($_POST['penulis']) ? sanitasi($_POST['penulis']) : '';
    if (empty($penulis)) {
        $errors[] = 'Penulis wajib diisi!';
    }
    
    // Ambil data lainnya dan sanitasi
    $genre = isset($_POST['genre']) ? sanitasi($_POST['genre']) : '';
    $status = isset($_POST['status']) ? sanitasi($_POST['status']) : '';
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $jumlah_halaman = isset($_POST['jumlah_halaman']) && !empty($_POST['jumlah_halaman']) 
        ? (int)$_POST['jumlah_halaman'] 
        : NULL;
    $cover_url = isset($_POST['cover_url']) ? trim($_POST['cover_url']) : '';
    $catatan = isset($_POST['catatan']) ? sanitasi($_POST['catatan']) : '';
    
    // Validasi genre harus ada dalam enum
    $genre_valid = ['Fiksi', 'Non-Fiksi', 'Biografi', 'Sains', 'Sejarah', 'Lainnya'];
    if (empty($genre) || !in_array($genre, $genre_valid)) {
        $errors[] = 'Genre tidak valid!';
    }
    
    // Validasi status harus ada dalam enum
    $status_valid = ['Belum Dibaca', 'Sedang Dibaca', 'Selesai'];
    if (empty($status) || !in_array($status, $status_valid)) {
        $errors[] = 'Status tidak valid!';
    }
    
    // Validasi rating (0-5)
    if ($rating < 0 || $rating > 5) {
        $errors[] = 'Rating harus antara 0-5!';
    }
    
    // ===== JIKA ADA ERROR, RETURN JSON RESPONSE =====
    if (!empty($errors)) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => implode(' | ', $errors)
        ]);
        exit;
    }
    
    // ===== PROSES INSERT KE DATABASE =====
    try {
        // Gunakan prepared statement untuk keamanan SQL Injection
        $query = $pdo->prepare("
            INSERT INTO buku (judul, penulis, genre, status, rating, jumlah_halaman, cover_url, catatan)
            VALUES (:judul, :penulis, :genre, :status, :rating, :jumlah_halaman, :cover_url, :catatan)
        ");
        
        // Bind parameter (: digunakan untuk named placeholders)
        $query->bindParam(':judul', $judul, PDO::PARAM_STR);
        $query->bindParam(':penulis', $penulis, PDO::PARAM_STR);
        $query->bindParam(':genre', $genre, PDO::PARAM_STR);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':rating', $rating, PDO::PARAM_INT);
        $query->bindParam(':jumlah_halaman', $jumlah_halaman, PDO::PARAM_INT);
        $query->bindParam(':cover_url', $cover_url, PDO::PARAM_STR);
        $query->bindParam(':catatan', $catatan, PDO::PARAM_STR);
        
        // Execute query
        $query->execute();
        
        // Return JSON response success
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan!'
        ]);
        
    } catch (PDOException $e) {
        // Jika query gagal, return error
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error database: ' . $e->getMessage()
        ]);
    }
    
} else {
    // Jika bukan POST request, redirect ke index.php
    header('Location: index.php');
    exit;
}
?>

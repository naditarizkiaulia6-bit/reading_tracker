<?php

// Konfigurasi koneksi database
$host = 'localhost';        
$db_name = 'db_buku';       
$user = 'root';             
$password = '';             
try {
    // Membuat koneksi fPDO
    // DSN (Data Source Name) format: mysql:host=hostname;dbname=database_name;charset=utf8mb4
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
        $user,
        $password,
        [
            // Set error mode ke exception agar error ditangani dengan try-catch
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Fetch data sebagai associative array secara default
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Set default charset ke utf8mb4 untuk support karakter Indonesia
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    );

} catch (PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error
    die("Koneksi database gagal: " . $e->getMessage());
}

function sanitasi($input) {
    $input = trim($input);  // Hapus whitespace di awal dan akhir
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

function buatBintang($rating) {
    $rating = (int)$rating;
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $html .= '★'; 
        } else {
            $html .= '☆'; 
        }
    }
    return $html;
}

function getBadgeClass($status) {
    switch ($status) {
        case 'Belum Dibaca':
            return 'badge-secondary';   // Abu-abu
        case 'Sedang Dibaca':
            return 'badge-warning';     // Kuning/Orange
        case 'Selesai':
            return 'badge-success';     // Hijau
        default:
            return 'badge-dark';
    }
}
?>

<?php

require_once 'koneksi.php';

// ===== AMBIL DATA BUKU JIKA REQUEST GET =====
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil parameter id dari URL
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id <= 0) {
        die('ID buku tidak valid!');
    }
    
    try {
        // Query mengambil data buku berdasarkan id
        // Gunakan prepared statement untuk keamanan
        $query = $pdo->prepare("SELECT * FROM buku WHERE id = :id");
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        
        // Fetch hasil query (getSingle row)
        $buku = $query->fetch();
        
        // Jika data tidak ditemukan
        if (!$buku) {
            die('Buku tidak ditemukan!');
        }
        
    } catch (PDOException $e) {
        die('Error database: ' . $e->getMessage());
    }
}

// ===== PROSES UPDATE DATA JIKA REQUEST POST =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil ID dari POST (tersembunyi di form)
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if ($id <= 0) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'ID buku tidak valid!'
        ]);
        exit;
    }
    
    // ===== VALIDASI INPUT =====
    $errors = [];
    
    $judul = isset($_POST['judul']) ? sanitasi($_POST['judul']) : '';
    if (empty($judul)) {
        $errors[] = 'Judul buku wajib diisi!';
    }
    
    $penulis = isset($_POST['penulis']) ? sanitasi($_POST['penulis']) : '';
    if (empty($penulis)) {
        $errors[] = 'Penulis wajib diisi!';
    }
    
    $genre = isset($_POST['genre']) ? sanitasi($_POST['genre']) : '';
    $status = isset($_POST['status']) ? sanitasi($_POST['status']) : '';
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $jumlah_halaman = isset($_POST['jumlah_halaman']) && !empty($_POST['jumlah_halaman']) 
        ? (int)$_POST['jumlah_halaman'] 
        : NULL;
    $cover_url = isset($_POST['cover_url']) ? trim($_POST['cover_url']) : '';
    $catatan = isset($_POST['catatan']) ? sanitasi($_POST['catatan']) : '';
    
    // Validasi genre
    $genre_valid = ['Fiksi', 'Non-Fiksi', 'Biografi', 'Sains', 'Sejarah', 'Lainnya'];
    if (empty($genre) || !in_array($genre, $genre_valid)) {
        $errors[] = 'Genre tidak valid!';
    }
    
    // Validasi status
    $status_valid = ['Belum Dibaca', 'Sedang Dibaca', 'Selesai'];
    if (empty($status) || !in_array($status, $status_valid)) {
        $errors[] = 'Status tidak valid!';
    }
    
    // Validasi rating
    if ($rating < 0 || $rating > 5) {
        $errors[] = 'Rating harus antara 0-5!';
    }
    
    if (!empty($errors)) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => implode(' | ', $errors)
        ]);
        exit;
    }
    
    // ===== PROSES UPDATE KE DATABASE =====
    try {
        $query = $pdo->prepare("
            UPDATE buku 
            SET 
                judul = :judul,
                penulis = :penulis,
                genre = :genre,
                status = :status,
                rating = :rating,
                jumlah_halaman = :jumlah_halaman,
                cover_url = :cover_url,
                catatan = :catatan
            WHERE id = :id
        ");
        
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->bindParam(':judul', $judul, PDO::PARAM_STR);
        $query->bindParam(':penulis', $penulis, PDO::PARAM_STR);
        $query->bindParam(':genre', $genre, PDO::PARAM_STR);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':rating', $rating, PDO::PARAM_INT);
        $query->bindParam(':jumlah_halaman', $jumlah_halaman, PDO::PARAM_INT);
        $query->bindParam(':cover_url', $cover_url, PDO::PARAM_STR);
        $query->bindParam(':catatan', $catatan, PDO::PARAM_STR);
        
        $query->execute();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Buku berhasil diperbarui!'
        ]);
        
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Error database: ' . $e->getMessage()
        ]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Reading Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-final.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- ===== LIBRARY HEADER ===== -->
    <header class="library-header">
        <div class="container">
            <div class="header">
                <h1 class="app-title"> Reading Tracker</h1>
                <p class="app-subtitle">Edit Informasi Buku</p>
            </div>
        </div>
    </header>
    
    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">
        <div class="container">
            <div class="back-button">
                <a href="index.php">&larr; Kembali ke Koleksi</a>
            </div>
            
            <div class="form-wrapper">
            <h1>Edit Buku</h1>
            
            <form id="editForm" method="POST">
                <input type="hidden" name="id" value="<?= $buku['id'] ?>">
                
                <!-- Input Judul -->
                <div class="form-group">
                    <label for="judul">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required>
                </div>
                
                <!-- Input Penulis -->
                <div class="form-group">
                    <label for="penulis">Penulis *</label>
                    <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required>
                </div>
                
                <!-- Input Genre -->
                <div class="form-group">
                    <label for="genre">Genre *</label>
                    <select id="genre" name="genre" required>
                        <option value="">-- Pilih Genre --</option>
                        <option value="Fiksi" <?= $buku['genre'] === 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                        <option value="Non-Fiksi" <?= $buku['genre'] === 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                        <option value="Biografi" <?= $buku['genre'] === 'Biografi' ? 'selected' : '' ?>>Biografi</option>
                        <option value="Sains" <?= $buku['genre'] === 'Sains' ? 'selected' : '' ?>>Sains</option>
                        <option value="Sejarah" <?= $buku['genre'] === 'Sejarah' ? 'selected' : '' ?>>Sejarah</option>
                        <option value="Lainnya" <?= $buku['genre'] === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                    </select>
                </div>
                
                <!-- Input Status -->
                <div class="form-group">
                    <label for="status">Status Baca *</label>
                    <select id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Belum Dibaca" <?= $buku['status'] === 'Belum Dibaca' ? 'selected' : '' ?>>Belum Dibaca</option>
                        <option value="Sedang Dibaca" <?= $buku['status'] === 'Sedang Dibaca' ? 'selected' : '' ?>>Sedang Dibaca</option>
                        <option value="Selesai" <?= $buku['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>
                
                <!-- Input Rating -->
                <div class="form-group">
                    <label for="rating">Rating (1-5)</label>
                    <div class="rating-input">
                        <input type="number" id="rating" name="rating" min="0" max="5" value="<?= $buku['rating'] ?>">
                        <span class="rating-display" id="ratingDisplay"><?= buatBintang($buku['rating']) ?></span>
                    </div>
                </div>
                
                <!-- Input Jumlah Halaman -->
                <div class="form-group">
                    <label for="jumlah_halaman">Jumlah Halaman (opsional)</label>
                    <input type="number" id="jumlah_halaman" name="jumlah_halaman" value="<?= $buku['jumlah_halaman'] ?: '' ?>">
                </div>
                
                <!-- Input Cover URL -->
                <div class="form-group">
                    <label for="cover_url">URL Cover (opsional)</label>
                    <input type="url" id="cover_url" name="cover_url" value="<?= htmlspecialchars($buku['cover_url'] ?: '') ?>">
                </div>
                
                <!-- Input Catatan -->
                <div class="form-group">
                    <label for="catatan">Catatan (opsional)</label>
                    <textarea id="catatan" name="catatan" rows="4"><?= htmlspecialchars($buku['catatan'] ?: '') ?></textarea>
                </div>
                
                <!-- Button Submit -->
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Perbarui Buku</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
            </div>
        </div>
    </div>
    
    <!-- ===== TOAST NOTIFICATION ===== -->
    <div id="toast" class="toast"></div>
    
    <!-- ===== JAVASCRIPT ===== -->
    <script src="script.js"></script>
    
    <script>
        // Handle form submit dengan AJAX
        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = '⏳ Menyimpan...';
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            
            fetch('edit.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    // Redirect ke halaman utama setelah 1 detik
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1000);
                } else {
                    showToast('Error: ' + data.message, 'error');
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi error: ' + error, 'error');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Update rating display saat input berubah
        document.getElementById('rating').addEventListener('change', function() {
            const rating = parseInt(this.value) || 0;
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                stars += i <= rating ? '★' : '☆';
            }
            document.getElementById('ratingDisplay').textContent = stars;
        });
        
        // Toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast show ' + type;
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
    </script>
</body>
</html>

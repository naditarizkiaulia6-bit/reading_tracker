<?php

require_once 'koneksi.php';

// ===== AMBIL PARAMETER FILTER DAN SORTING =====
$filter_status = isset($_GET['status']) ? sanitasi($_GET['status']) : '';
$filter_genre = isset($_GET['genre']) ? sanitasi($_GET['genre']) : '';
$search = isset($_GET['search']) ? sanitasi($_GET['search']) : '';
$sort = isset($_GET['sort']) ? sanitasi($_GET['sort']) : 'judul_asc';

// ===== BUILD QUERY DINAMIS =====
$where_conditions = [];
$params = [];

// Filter berdasarkan status
if (!empty($filter_status)) {
    $where_conditions[] = "status = :status";
    $params[':status'] = $filter_status;
}

// Filter berdasarkan genre
if (!empty($filter_genre)) {
    $where_conditions[] = "genre = :genre";
    $params[':genre'] = $filter_genre;
}

// Search berdasarkan judul atau penulis
if (!empty($search)) {
    $where_conditions[] = "(judul LIKE :search OR penulis LIKE :search)";
    $search_param = "%$search%";
    $params[':search'] = $search_param;
}

// Build WHERE clause
$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Determine ORDER BY berdasarkan sort parameter
$order_by = "ORDER BY judul ASC";
switch ($sort) {
    case 'judul_desc':
        $order_by = "ORDER BY judul DESC";
        break;
    case 'rating_desc':
        $order_by = "ORDER BY rating DESC";
        break;
    case 'halaman_desc':
        $order_by = "ORDER BY jumlah_halaman DESC";
        break;
    case 'terbaru':
        $order_by = "ORDER BY created_at DESC";
        break;
    default:
        $order_by = "ORDER BY judul ASC";
}

try {
    // Query untuk mengambil data buku dengan filter dan sorting
    $query_buku = $pdo->prepare("
        SELECT * FROM buku 
        $where_clause 
        $order_by
    ");
    $query_buku->execute($params);
    $buku_list = $query_buku->fetchAll();
    
    // Query untuk dashboard statistics (tanpa filter, total keseluruhan)
    $query_stats = $pdo->query("
        SELECT 
            COUNT(*) as total_buku,
            SUM(CASE WHEN status = 'Sedang Dibaca' THEN 1 ELSE 0 END) as sedang_dibaca,
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as selesai,
            ROUND(AVG(rating), 1) as rata_rata_rating
        FROM buku
    ");
    $stats = $query_stats->fetch();
    
    // Query untuk mendapatkan list genre yang unik
    $query_genre = $pdo->query("SELECT DISTINCT genre FROM buku ORDER BY genre ASC");
    $genre_list = $query_genre->fetchAll();
    
} catch (PDOException $e) {
    die('Error database: ' . $e->getMessage());
}

// Hitung persentase buku selesai
$percentage_selesai = ($stats['total_buku'] > 0) 
    ? round(($stats['selesai'] / $stats['total_buku']) * 100, 1) 
    : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reading Tracker - Manajemen Buku Bacaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-final.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- ===== LIBRARY HEADER ===== -->
    <header class="library-header">
        <div class="container">
            <div class="header">
                <p class="header-subtitle">Perpustakaan pribadi · </p>
                <h1 class="app-title">Katalog Bacaan</h1>
                <p class="header-description">Rak buku digital untuk mencatat apa yang sedang, sudah, dan belum kamu baca — lengkap dengan kartu katalog untuk tiap judul.</p>
            </div>
        </div>
    </header>
    
    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">
        <div class="container">
        
        <!-- ===== DASHBOARD STATISTICS ===== -->
        <section class="dashboard">
            <div class="stat-card">
                <div class="stat-label">Total buku</div>
                <div class="stat-number"><?= $stats['total_buku'] ?? 0 ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Sedang dibaca</div>
                <div class="stat-number"><?= $stats['sedang_dibaca'] ?? 0 ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Selesai</div>
                <div class="stat-number"><?= $stats['selesai'] ?? 0 ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Rata-rata rating</div>
                <div class="stat-number"><?= $stats['rata_rata_rating'] ?? 0 ?></div>
            </div>
        </section>
        
        <!-- ===== PROGRESS BAR ===== -->
        <div class="progress-section">
            <div class="progress-bar-container">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $percentage_selesai ?>%"></div>
                </div>
                <div class="progress-text"><?= $percentage_selesai ?>% selesai</div>
            </div>
        </div>
        
        <!-- ===== FORM TAMBAH BUKU ===== -->
        <section class="form-section">
            <h2>Tambah Buku Baru</h2>
            
            <form id="formTambah" class="form-grid">
                <!-- Input Judul -->
                <div class="form-group">
                    <label for="judul">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" placeholder="Masukkan judul buku" required>
                </div>
                
                <!-- Input Penulis -->
                <div class="form-group">
                    <label for="penulis">Penulis *</label>
                    <input type="text" id="penulis" name="penulis" placeholder="Masukkan nama penulis" required>
                </div>
                
                <!-- Input Genre -->
                <div class="form-group">
                    <label for="genre">Genre *</label>
                    <select id="genre" name="genre" required>
                        <option value="">-- Pilih Genre --</option>
                        <option value="Fiksi">Fiksi</option>
                        <option value="Non-Fiksi">Non-Fiksi</option>
                        <option value="Biografi">Biografi</option>
                        <option value="Sains">Sains</option>
                        <option value="Sejarah">Sejarah</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                
                <!-- Input Status -->
                <div class="form-group">
                    <label for="status">Status Baca *</label>
                    <select id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Belum Dibaca">Belum Dibaca</option>
                        <option value="Sedang Dibaca">Sedang Dibaca</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
                
                <!-- Input Rating -->
                <div class="form-group">
                    <label for="rating">Rating (1-5)</label>
                    <div class="rating-input">
                        <input type="number" id="rating" name="rating" min="0" max="5" value="0">
                        <span class="rating-display" id="ratingDisplay">☆☆☆☆☆</span>
                    </div>
                </div>
                
                <!-- Input Jumlah Halaman -->
                <div class="form-group">
                    <label for="jumlah_halaman">Jumlah Halaman</label>
                    <input type="number" id="jumlah_halaman" name="jumlah_halaman" placeholder="Opsional">
                </div>
                
                <!-- Input Cover URL -->
                <div class="form-group">
                    <label for="cover_url">URL Cover</label>
                    <input type="url" id="cover_url" name="cover_url" placeholder="https://...">
                </div>
                
                <!-- Input Catatan -->
                <div class="form-group full-width">
                    <label for="catatan">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="3" placeholder="Catatan pribadi tentang buku (opsional)"></textarea>
                </div>
                
                <!-- Button Submit -->
                <div class="form-buttons full-width">
                    <button type="submit" class="btn btn-primary"> Tambah Buku</button>
                    <button type="reset" class="btn btn-secondary">Bersihkan Form</button>
                </div>
            </form>
        </section>
        
        <!-- ===== FILTER & SEARCH ===== -->
        <section class="filter-section">
            <h2>Filter & Cari</h2>
            
            <div class="filter-wrapper">
                <!-- Search Input -->
                <div class="filter-group">
                    <label for="searchInput">Cari Judul/Penulis</label>
                    <input type="text" id="searchInput" placeholder="Ketik untuk mencari..." value="<?= htmlspecialchars($search) ?>">
                </div>
                
                <!-- Filter Status -->
                <div class="filter-group">
                    <label for="filterStatus">Filter Status</label>
                    <select id="filterStatus">
                        <option value="">-- Semua Status --</option>
                        <option value="Belum Dibaca" <?= $filter_status === 'Belum Dibaca' ? 'selected' : '' ?>>Belum Dibaca</option>
                        <option value="Sedang Dibaca" <?= $filter_status === 'Sedang Dibaca' ? 'selected' : '' ?>>Sedang Dibaca</option>
                        <option value="Selesai" <?= $filter_status === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>
                
                <!-- Filter Genre -->
                <div class="filter-group">
                    <label for="filterGenre">Filter Genre</label>
                    <select id="filterGenre">
                        <option value="">-- Semua Genre --</option>
                        <?php foreach ($genre_list as $g): ?>
                            <option value="<?= $g['genre'] ?>" <?= $filter_genre === $g['genre'] ? 'selected' : '' ?>>
                                <?= $g['genre'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Sort -->
                <div class="filter-group">
                    <label for="sortSelect">Urutkan</label>
                    <select id="sortSelect">
                        <option value="judul_asc" <?= $sort === 'judul_asc' ? 'selected' : '' ?>>Judul (A-Z)</option>
                        <option value="judul_desc" <?= $sort === 'judul_desc' ? 'selected' : '' ?>>Judul (Z-A)</option>
                        <option value="rating_desc" <?= $sort === 'rating_desc' ? 'selected' : '' ?>>Rating Tertinggi</option>
                        <option value="halaman_desc" <?= $sort === 'halaman_desc' ? 'selected' : '' ?>>Halaman Terbanyak</option>
                        <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Terbaru Ditambahkan</option>
                    </select>
                </div>
                
                <button class="btn btn-secondary" onclick="resetFilters()">Reset Filters</button>
            </div>
        </section>
        
        <!-- ===== GRID BUKU ===== -->
        <section class="books-section">
            <h2>Koleksi Buku Saya</h2>
            
            <?php if (empty($buku_list)): ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>Belum ada buku</h3>
                    <p>Mulai tambahkan buku ke koleksi Anda!</p>
                </div>
            <?php else: ?>
                <div class="books-grid" id="booksGrid">
                    <?php foreach ($buku_list as $buku): ?>
                        <div class="book-card" data-id="<?= $buku['id'] ?>">
                            <!-- Cover Buku -->
                            <div class="book-cover">
                                <?php if (!empty($buku['cover_url'])): ?>
                                    <img src="<?= htmlspecialchars($buku['cover_url']) ?>" alt="<?= htmlspecialchars($buku['judul']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="no-cover">
                                        <span>📖</span>
                                        <p><?= htmlspecialchars($buku['judul']) ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Info Buku -->
                            <div class="book-info">
                                <h3 class="book-title"><?= htmlspecialchars($buku['judul']) ?></h3>
                                <p class="book-author">by <?= htmlspecialchars($buku['penulis']) ?></p>
                                
                                <!-- Genre Badge -->
                                <div class="book-meta">
                                    <span class="badge badge-genre"><?= $buku['genre'] ?></span>
                                </div>
                                
                                <!-- Status Badge -->
                                <div class="status-badge badge <?= getBadgeClass($buku['status']) ?>">
                                    <?= $buku['status'] ?>
                                </div>
                                
                                <!-- Rating -->
                                <div class="book-rating">
                                    <span class="stars"><?= buatBintang($buku['rating']) ?></span>
                                    <span class="rating-value"><?= $buku['rating'] ?>/5</span>
                                </div>
                                
                                <!-- Halaman Info -->
                                <?php if ($buku['jumlah_halaman']): ?>
                                    <p class="book-pages">📄 <?= $buku['jumlah_halaman'] ?> halaman</p>
                                <?php endif; ?>
                                
                                <!-- Catatan Preview -->
                                <?php if (!empty($buku['catatan'])): ?>
                                    <p class="book-note" title="<?= htmlspecialchars($buku['catatan']) ?>">
                                        📝 <?= substr(htmlspecialchars($buku['catatan']), 0, 50) ?>...
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="book-actions">
                                <a href="edit.php?id=<?= $buku['id'] ?>" class="btn btn-small btn-edit">✏️ Edit</a>
                                <button class="btn btn-small btn-delete" onclick="hapusBuku(<?= $buku['id'] ?>)">🗑️ Hapus</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
        
    </div>
        
        </div>
    </div>
    
    <!-- ===== TOAST NOTIFICATION ===== -->
    <div id="toast" class="toast"></div>
    
    <!-- ===== JAVASCRIPT ===== -->
    <script src="script.js"></script>
    
    <script>
        // Handle form submit dengan AJAX
        document.getElementById('formTambah').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('tambah.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    this.reset();
                    // Reload halaman setelah 1 detik
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi error: ' + error, 'error');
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
        
        // Fungsi hapus buku dengan konfirmasi
        function hapusBuku(id) {
            if (confirm('Apakah Anda yakin ingin menghapus buku ini?')) {
                fetch('hapus.php?id=' + id)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message, 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            showToast('Error: ' + data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Terjadi error: ' + error, 'error');
                    });
            }
        }
        
        // Toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast show ' + type;
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
        
        // Reset Filters
        function resetFilters() {
            window.location.href = 'index.php';
        }
        
        // Filter & Sort handlers
        document.getElementById('filterStatus').addEventListener('change', applyFilters);
        document.getElementById('filterGenre').addEventListener('change', applyFilters);
        document.getElementById('sortSelect').addEventListener('change', applyFilters);
        
        let searchTimeout;
        document.getElementById('searchInput').addEventListener('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(applyFilters, 500);
        });
        
        function applyFilters() {
            const status = document.getElementById('filterStatus').value;
            const genre = document.getElementById('filterGenre').value;
            const search = document.getElementById('searchInput').value;
            const sort = document.getElementById('sortSelect').value;
            
            let url = 'index.php?';
            if (status) url += 'status=' + encodeURIComponent(status) + '&';
            if (genre) url += 'genre=' + encodeURIComponent(genre) + '&';
            if (search) url += 'search=' + encodeURIComponent(search) + '&';
            if (sort) url += 'sort=' + encodeURIComponent(sort);
            
            window.location.href = url;
        }
    </script>
</body>
</html>

-- Database: db_buku
-- Deskripsi: Database untuk aplikasi Manajemen Buku Bacaan (Reading Tracker)

-- Membuat database
CREATE DATABASE IF NOT EXISTS db_buku;
USE db_buku;

-- Tabel: buku
-- Menyimpan data seluruh buku yang ditambahkan pengguna
CREATE TABLE IF NOT EXISTS buku (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    genre ENUM('Fiksi', 'Non-Fiksi', 'Biografi', 'Sains', 'Sejarah', 'Lainnya') NOT NULL,
    status ENUM('Belum Dibaca', 'Sedang Dibaca', 'Selesai') NOT NULL,
    rating INT CHECK (rating >= 0 AND rating <= 5),
    jumlah_halaman INT,
    cover_url VARCHAR(500),
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data sampel untuk testing
INSERT INTO buku (judul, penulis, genre, status, rating, jumlah_halaman, cover_url, catatan) VALUES
('The Hobbit', 'J.R.R. Tolkien', 'Fiksi', 'Selesai', 5, 310, 'https://images-na.ssl-images-amazon.com/images/P/054792822X.01.L.jpg', 'Petualangan seru yang menghibur'),
('Sapiens', 'Yuval Noah Harari', 'Non-Fiksi', 'Sedang Dibaca', 4, 498, 'https://images-na.ssl-images-amazon.com/images/P/0062316095.01.L.jpg', 'Membuka pandangan tentang sejarah manusia'),
('Steve Jobs', 'Walter Isaacson', 'Biografi', 'Selesai', 4, 656, 'https://images-na.ssl-images-amazon.com/images/P/1451648537.01.L.jpg', 'Inspiratif dan mengingatkan akan visi Steve Jobs'),
('A Brief History of Time', 'Stephen Hawking', 'Sains', 'Belum Dibaca', 0, 256, 'https://images-na.ssl-images-amazon.com/images/P/0553380168.01.L.jpg', NULL),
('Laskar Pelangi', 'Andrea Hirata', 'Fiksi', 'Selesai', 5, 529, 'https://upload.wikimedia.org/wikipedia/id/5/55/Laskar_Pelangi.jpg', 'Novel Indonesia terbaik, sangat menginspirasi'),
('1984', 'George Orwell', 'Fiksi', 'Sedang Dibaca', 4, 328, 'https://images-na.ssl-images-amazon.com/images/P/0451524934.01.L.jpg', 'Distopia yang menarik dan memicu pemikiran');

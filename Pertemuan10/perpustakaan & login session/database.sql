CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4;
USE perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    edisi VARCHAR(50) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    cover VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO buku (judul, penulis, penerbit, edisi, tahun_terbit, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 'Edisi 1', 2005, 5),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 'Edisi 2', 1980, 3);

-- Tabel user untuk login & register (session)
CREATE TABLE IF NOT EXISTS user (
    username VARCHAR(100) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

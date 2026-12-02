CREATE DATABASE IF NOT EXISTS db_ruang_kampus;
USE db_ruang_kampus;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Akun admin default (Username: admin | Password: 123)
INSERT INTO admin (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$8K1p/a0dR1xN8kU2.vX5/.yH7a1W8Z6tO9E3b4C5d6E7f8G9h0I1j', 'Admin Akademik BAAK');

-- Tabel Ruangan Kampus
CREATE TABLE IF NOT EXISTS ruangan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    gedung VARCHAR(100) NOT NULL,
    kapasitas VARCHAR(50) NOT NULL,
    status ENUM('Kosong', 'Digunakan') DEFAULT 'Kosong',
    jadwal_berikutnya VARCHAR(150) NOT NULL,
    fasilitas VARCHAR(255) NOT NULL,
    gambar VARCHAR(255) NOT NULL
);

INSERT INTO ruangan (kode, nama, kategori, gedung, kapasitas, status, jadwal_berikutnya, fasilitas, gambar) VALUES
('R.301', 'Ruang Kelas Teori 301', 'Ruang Kelas', 'Gedung Fakultas Teknik, Lt. 3', '45 Mahasiswa', 'Kosong', 'Kosong hingga 13:00 WIB', 'Proyektor LCD, AC, Papan Tulis, Wi-Fi Kampus', 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=600&q=80'),
('LAB-KOM2', 'Laboratorium Rekayasa Perangkat Lunak', 'Laboratorium', 'Gedung ICT Center, Lt. 2', '35 Mahasiswa', 'Digunakan', 'Selesai pukul 11:30 WIB', '35 PC Core i7, LAN & Wi-Fi, Smart TV, AC', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80'),
('AUD-UTAMA', 'Auditorium Prof. Soedarto', 'Auditorium', 'Gedung Rektorat, Lt. 1', '300 Orang', 'Kosong', 'Tersedia seharian', 'Sound System, Videotron, Panggung, AC Sentral', 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=600&q=80'),
('R.SIDANG-A', 'Ruang Sidang Skripsi & Rapat A', 'Ruang Sidang', 'Gedung Dekanat, Lt. 2', '15 Orang', 'Kosong', 'Kosong hingga 15:00 WIB', 'Meja Konferensi, TV Presentasi, Mic Meja, AC', 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&q=80');

-- Tabel Peminjaman Ruangan
CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ruangan_id INT NOT NULL,
    nama_peminjam VARCHAR(100) NOT NULL,
    nim_nidn VARCHAR(30) NOT NULL,
    unit_prodi VARCHAR(100) NOT NULL,
    tanggal_pakai DATE NOT NULL,
    jam_pakai VARCHAR(50) NOT NULL,
    keperluan VARCHAR(200) NOT NULL,
    status_pengajuan ENUM('Menunggu', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ruangan_id) REFERENCES ruangan(id) ON DELETE CASCADE
);

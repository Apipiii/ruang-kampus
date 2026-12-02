<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode      = mysqli_real_escape_string($conn, $_POST['kode']);
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $gedung    = mysqli_real_escape_string($conn, $_POST['gedung']);
    $kapasitas = mysqli_real_escape_string($conn, $_POST['kapasitas']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);
    $jadwal    = mysqli_real_escape_string($conn, $_POST['jadwal_berikutnya']);
    $fasilitas = mysqli_real_escape_string($conn, $_POST['fasilitas']);
    $gambar    = mysqli_real_escape_string($conn, $_POST['gambar']);

    $sql = "INSERT INTO ruangan (kode, nama, kategori, gedung, kapasitas, status, jadwal_berikutnya, fasilitas, gambar) 
            VALUES ('$kode', '$nama', '$kategori', '$gedung', '$kapasitas', '$status', '$jadwal', '$fasilitas', '$gambar')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Ruangan - SIMRUANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container admin-container" style="max-width: 650px;">
        <div class="form-card">
            <h2>Tambah Ruangan Kampus</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Kode Ruangan</label>
                        <input type="text" name="kode" required placeholder="Contoh: R.402">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="Ruang Kelas">Ruang Kelas</option>
                            <option value="Laboratorium">Laboratorium</option>
                            <option value="Auditorium">Auditorium</option>
                            <option value="Ruang Sidang">Ruang Sidang</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nama Ruangan</label>
                    <input type="text" name="nama" required placeholder="Contoh: Ruang Kuliah Multimedia 402">
                </div>
                <div class="form-group">
                    <label>Lokasi Gedung & Lantai</label>
                    <input type="text" name="gedung" required placeholder="Contoh: Gedung Teknik, Lt. 4">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kapasitas</label>
                        <input type="text" name="kapasitas" required placeholder="Contoh: 40 Mahasiswa">
                    </div>
                    <div class="form-group">
                        <label>Status Saat Ini</label>
                        <select name="status" class="form-select">
                            <option value="Kosong">Kosong</option>
                            <option value="Digunakan">Digunakan</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Info Jadwal Berikutnya</label>
                    <input type="text" name="jadwal_berikutnya" required placeholder="Contoh: Kosong hingga 14:00 WIB">
                </div>
                <div class="form-group">
                    <label>Fasilitas (Pisahkan dengan koma)</label>
                    <input type="text" name="fasilitas" required placeholder="Proyektor, AC, Wi-Fi, Papan Tulis">
                </div>
                <div class="form-group">
                    <label>URL Foto Ruangan</label>
                    <input type="url" name="gambar" required value="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=600&q=80">
                </div>
                <div style="display:flex; gap:10px; margin-top:15px;">
                    <button type="submit" class="btn-primary">Simpan Ruangan</button>
                    <a href="dashboard.php" class="btn-secondary" style="padding:10px 18px; text-decoration:none;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

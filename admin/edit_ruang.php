<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id = (int) $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ruangan WHERE id = $id"));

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

    $sql = "UPDATE ruangan SET 
            kode='$kode', nama='$nama', kategori='$kategori', gedung='$gedung', 
            kapasitas='$kapasitas', status='$status', jadwal_berikutnya='$jadwal', 
            fasilitas='$fasilitas', gambar='$gambar' 
            WHERE id = $id";
    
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
    <title>Edit Ruangan - SIMRUANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container admin-container" style="max-width: 650px;">
        <div class="form-card">
            <h2>Edit Data Ruangan</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Kode Ruangan</label>
                        <input type="text" name="kode" required value="<?= htmlspecialchars($data['kode']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="Ruang Kelas" <?= $data['kategori'] == 'Ruang Kelas' ? 'selected' : ''; ?>>Ruang Kelas</option>
                            <option value="Laboratorium" <?= $data['kategori'] == 'Laboratorium' ? 'selected' : ''; ?>>Laboratorium</option>
                            <option value="Auditorium" <?= $data['kategori'] == 'Auditorium' ? 'selected' : ''; ?>>Auditorium</option>
                            <option value="Ruang Sidang" <?= $data['kategori'] == 'Ruang Sidang' ? 'selected' : ''; ?>>Ruang Sidang</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nama Ruangan</label>
                    <input type="text" name="nama" required value="<?= htmlspecialchars($data['nama']); ?>">
                </div>
                <div class="form-group">
                    <label>Lokasi Gedung & Lantai</label>
                    <input type="text" name="gedung" required value="<?= htmlspecialchars($data['gedung']); ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kapasitas</label>
                        <input type="text" name="kapasitas" required value="<?= htmlspecialchars($data['kapasitas']); ?>">
                    </div>
                    <div class="form-group">
                        <label>Status Saat Ini</label>
                        <select name="status" class="form-select">
                            <option value="Kosong" <?= $data['status'] == 'Kosong' ? 'selected' : ''; ?>>Kosong</option>
                            <option value="Digunakan" <?= $data['status'] == 'Digunakan' ? 'selected' : ''; ?>>Digunakan</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Info Jadwal Berikutnya</label>
                    <input type="text" name="jadwal_berikutnya" required value="<?= htmlspecialchars($data['jadwal_berikutnya']); ?>">
                </div>
                <div class="form-group">
                    <label>Fasilitas (Pisahkan dengan koma)</label>
                    <input type="text" name="fasilitas" required value="<?= htmlspecialchars($data['fasilitas']); ?>">
                </div>
                <div class="form-group">
                    <label>URL Foto Ruangan</label>
                    <input type="url" name="gambar" required value="<?= htmlspecialchars($data['gambar']); ?>">
                </div>
                <div style="display:flex; gap:10px; margin-top:15px;">
                    <button type="submit" class="btn-primary">Update Ruangan</button>
                    <a href="dashboard.php" class="btn-secondary" style="padding:10px 18px; text-decoration:none;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

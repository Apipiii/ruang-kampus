<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Proses verifikasi peminjaman (Setujui / Tolak)
if (isset($_GET['aksi_pinjam']) && isset($_GET['id'])) {
    $id_pinjam = (int) $_GET['id'];
    $aksi      = $_GET['aksi_pinjam'];

    if ($aksi === 'setujui') {
        mysqli_query($conn, "UPDATE peminjaman SET status_pengajuan = 'Disetujui' WHERE id = $id_pinjam");
        $q = mysqli_query($conn, "SELECT ruangan_id, jam_pakai FROM peminjaman WHERE id = $id_pinjam");
        if ($d = mysqli_fetch_assoc($q)) {
            $r_id = $d['ruangan_id'];
            $jam  = mysqli_real_escape_string($conn, $d['jam_pakai']);
            mysqli_query($conn, "UPDATE ruangan SET status = 'Digunakan', jadwal_berikutnya = 'Dipinjam ($jam)' WHERE id = $r_id");
        }
    } elseif ($aksi === 'tolak') {
        mysqli_query($conn, "UPDATE peminjaman SET status_pengajuan = 'Ditolak' WHERE id = $id_pinjam");
    }
    header("Location: dashboard.php");
    exit;
}

$ruangan = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY id DESC");
$peminjaman = mysqli_query($conn, "SELECT peminjaman.*, ruangan.kode, ruangan.nama AS nama_ruang 
                                   FROM peminjaman 
                                   JOIN ruangan ON peminjaman.ruangan_id = ruangan.id 
                                   ORDER BY peminjaman.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SIMRUANG</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-content">
            <a href="dashboard.php" class="logo">ADMIN SIM<span>RUANG</span></a>
            <div style="display:flex; gap:15px; align-items:center;">
                <span>Halo, <strong><?= htmlspecialchars($_SESSION['admin_nama']); ?></strong></span>
                <a href="../index.php" class="btn-secondary" style="padding:8px 14px; text-decoration:none;">Lihat Web</a>
                <a href="logout.php" class="btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container admin-container">
        <div class="admin-header">
            <h2>Manajemen Data Ruangan Kampus</h2>
            <a href="tambah_ruang.php" class="btn-primary">+ Tambah Ruangan Baru</a>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Ruangan</th>
                        <th>Kategori & Gedung</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = mysqli_fetch_assoc($ruangan)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($r['kode']); ?></strong></td>
                        <td><?= htmlspecialchars($r['nama']); ?></td>
                        <td><?= htmlspecialchars($r['kategori']); ?><br><small><?= htmlspecialchars($r['gedung']); ?></small></td>
                        <td><?= htmlspecialchars($r['kapasitas']); ?></td>
                        <td>
                            <span class="badge-pill <?= $r['status'] === 'Kosong' ? 'bg-green' : 'bg-red'; ?>">
                                <?= $r['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_ruang.php?id=<?= $r['id']; ?>" class="btn-edit">Edit</a>
                            <a href="hapus_ruang.php?id=<?= $r['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus ruangan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="admin-header" style="margin-top: 50px;">
            <h2>Daftar Pengajuan Peminjaman Ruangan</h2>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Ruangan</th>
                        <th>Peminjam (NIM/NIDN)</th>
                        <th>Prodi / Unit</th>
                        <th>Waktu & Keperluan</th>
                        <th>Status</th>
                        <th>Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($peminjaman) === 0): ?>
                        <tr><td colspan="6" style="text-align:center;">Belum ada pengajuan peminjaman.</td></tr>
                    <?php endif; ?>
                    <?php while ($p = mysqli_fetch_assoc($peminjaman)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($p['kode']); ?></strong> - <?= htmlspecialchars($p['nama_ruang']); ?></td>
                        <td><?= htmlspecialchars($p['nama_peminjam']); ?><br><small><?= htmlspecialchars($p['nim_nidn']); ?></small></td>
                        <td><?= htmlspecialchars($p['unit_prodi']); ?></td>
                        <td><?= $p['tanggal_pakai']; ?> (<?= htmlspecialchars($p['jam_pakai']); ?>)<br><small><?= htmlspecialchars($p['keperluan']); ?></small></td>
                        <td>
                            <span class="badge-pill <?= $p['status_pengajuan'] === 'Disetujui' ? 'bg-green' : ($p['status_pengajuan'] === 'Ditolak' ? 'bg-red' : 'bg-yellow'); ?>">
                                <?= $p['status_pengajuan']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($p['status_pengajuan'] === 'Menunggu'): ?>
                                <a href="?aksi_pinjam=setujui&id=<?= $p['id']; ?>" class="btn-edit">Setujui</a>
                                <a href="?aksi_pinjam=tolak&id=<?= $p['id']; ?>" class="btn-delete">Tolak</a>
                            <?php else: ?>
                                <small>Selesai diproses</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

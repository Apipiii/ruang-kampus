<?php
require 'config/koneksi.php';

// Proses simpan pengajuan peminjaman dari modal
$pesan_sukses = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_pinjam'])) {
    $ruangan_id = (int) $_POST['ruangan_id'];
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
    $nim        = mysqli_real_escape_string($conn, $_POST['nim_nidn']);
    $unit       = mysqli_real_escape_string($conn, $_POST['unit_prodi']);
    $tanggal    = mysqli_real_escape_string($conn, $_POST['tanggal_pakai']);
    $jam        = mysqli_real_escape_string($conn, $_POST['jam_pakai']);
    $keperluan  = mysqli_real_escape_string($conn, $_POST['keperluan']);

    $sql = "INSERT INTO peminjaman (ruangan_id, nama_peminjam, nim_nidn, unit_prodi, tanggal_pakai, jam_pakai, keperluan) 
            VALUES ('$ruangan_id', '$nama', '$nim', '$unit', '$tanggal', '$jam', '$keperluan')";
    
    if (mysqli_query($conn, $sql)) {
        $pesan_sukses = "Pengajuan peminjaman berhasil dikirim! Menunggu verifikasi Admin Akademik.";
    }
}

$query_ruang = mysqli_query($conn, "SELECT * FROM ruangan ORDER BY id DESC");
$total_ruang = mysqli_num_rows($query_ruang);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMRUANG - Sistem Informasi Pencarian & Peminjaman Ruang Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">SIM<span>RUANG</span> <small>Kampus</small></a>
            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#daftar-ruangan">Cek Ruangan</a></li>
                <li><a href="#alur">Alur Peminjaman</a></li>
            </ul>
            <a href="admin/login.php" class="btn-primary">Login Admin</a>
        </div>
    </nav>

    <?php if ($pesan_sukses): ?>
        <div class="alert-banner">
            <div class="container">✅ <?= $pesan_sukses; ?></div>
        </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <header id="beranda" class="hero">
        <div class="container hero-content">
            <span class="badge-hero">Sistem Informasi Sarana & Prasarana Akademik</span>
            <h1>Cek Ketersediaan & Ajukan Peminjaman Ruang Kampus</h1>
            <p>Pantau ruangan kelas yang sedang kosong, jadwal laboratorium, hingga peminjaman auditorium secara real-time.</p>
            
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Cari kode ruang (misal: R.301) atau nama gedung...">
                <select id="categoryFilter">
                    <option value="all">Semua Jenis Ruang</option>
                    <option value="Ruang Kelas">Ruang Kelas</option>
                    <option value="Laboratorium">Laboratorium</option>
                    <option value="Auditorium">Auditorium</option>
                    <option value="Ruang Sidang">Ruang Sidang</option>
                </select>
                <select id="statusFilter">
                    <option value="all">Semua Status</option>
                    <option value="Kosong">Hanya yang Kosong</option>
                    <option value="Digunakan">Sedang Digunakan</option>
                </select>
                <button type="button" id="resetBtn" class="btn-secondary">Reset</button>
            </div>
        </div>
    </header>

    <!-- Daftar Ruangan -->
    <section id="daftar-ruangan" class="rooms-section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2>Daftar Ruangan Kampus</h2>
                    <span class="sub-info">Data terhubung langsung dengan database akademik</span>
                </div>
                <p id="roomCount" class="count-badge">Menampilkan <?= $total_ruang; ?> ruangan</p>
            </div>

            <div class="room-grid" id="roomGrid">
                <?php while ($item = mysqli_fetch_assoc($query_ruang)): ?>
                    <?php $fasilitas_arr = explode(',', $item['fasilitas']); ?>
                    <div class="room-card" 
                         data-nama="<?= strtolower($item['kode'] . ' ' . $item['nama']); ?>" 
                         data-gedung="<?= strtolower($item['gedung']); ?>" 
                         data-kategori="<?= $item['kategori']; ?>"
                         data-status="<?= $item['status']; ?>">
                        
                        <div class="card-image">
                            <img src="<?= htmlspecialchars($item['gambar']); ?>" alt="<?= htmlspecialchars($item['nama']); ?>">
                            <span class="status-badge <?= $item['status'] === 'Kosong' ? 'available' : 'in-use'; ?>">
                                ● <?= $item['status']; ?>
                            </span>
                            <span class="code-tag"><?= htmlspecialchars($item['kode']); ?></span>
                        </div>

                        <div class="card-body">
                            <span class="category-label"><?= htmlspecialchars($item['kategori']); ?></span>
                            <h3><?= htmlspecialchars($item['nama']); ?></h3>
                            <p class="location">🏛️ <?= htmlspecialchars($item['gedung']); ?></p>
                            <p class="capacity">👥 Kapasitas: <strong><?= htmlspecialchars($item['kapasitas']); ?></strong></p>
                            
                            <div class="facilities">
                                <?php foreach ($fasilitas_arr as $fas): ?>
                                    <span><?= htmlspecialchars(trim($fas)); ?></span>
                                <?php endforeach; ?>
                            </div>

                            <div class="card-footer">
                                <div class="schedule-info">
                                    <small>Info Jadwal:</small>
                                    <strong><?= htmlspecialchars($item['jadwal_berikutnya']); ?></strong>
                                </div>
                                <button class="btn-book" 
                                        <?= $item['status'] !== 'Kosong' ? 'disabled' : ''; ?>
                                        onclick="openBookingModal(<?= $item['id']; ?>, '<?= htmlspecialchars($item['kode'] . ' - ' . $item['nama'], ENT_QUOTES); ?>')">
                                    <?= $item['status'] === 'Kosong' ? 'Pinjam Ruang' : 'Terpakai'; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div id="emptyState" class="empty-state" style="display: none;">
                <h3>Ruangan tidak ditemukan</h3>
                <p>Tidak ada ruangan kampus yang sesuai dengan filter pencarian Anda.</p>
            </div>
        </div>
    </section>

    <!-- Alur Peminjaman -->
    <section id="alur" class="features">
        <div class="container">
            <h2 class="center-title">Alur Peminjaman Ruangan Akademik</h2>
            <div class="feature-grid">
                <div class="feature-item">
                    <div class="icon">1️⃣</div>
                    <h4>Cek Status Ruangan</h4>
                    <p>Cari ruangan kosong sesuai kapasitas dan gedung fakultas yang dibutuhkan.</p>
                </div>
                <div class="feature-item">
                    <div class="icon">2️⃣</div>
                    <h4>Isi Form & NIM/NIDN</h4>
                    <p>Masukkan identitas mahasiswa/dosen beserta keperluan perkuliahan atau kegiatan UKM.</p>
                </div>
                <div class="feature-item">
                    <div class="icon">3️⃣</div>
                    <h4>Verifikasi BAAK</h4>
                    <p>Admin akademik memverifikasi pengajuan dan memperbarui status ruangan secara langsung.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Form Peminjaman Kampus -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeBookingModal()">&times;</span>
            <h3>Form Peminjaman Ruang Kampus</h3>
            <p id="modalRoomTitle" class="modal-subtitle"></p>
            <form method="POST" action="">
                <input type="hidden" name="ruangan_id" id="modalRoomId">
                <div class="form-group">
                    <label>Nama Peminjam (Mahasiswa / Dosen)</label>
                    <input type="text" name="nama_peminjam" required placeholder="Contoh: Budi Santoso">
                </div>
                <div class="form-group">
                    <label>NIM / NIDN</label>
                    <input type="text" name="nim_nidn" required placeholder="Contoh: 210411100123">
                </div>
                <div class="form-group">
                    <label>Unit / Organisasi / Prodi</label>
                    <input type="text" name="unit_prodi" required placeholder="Contoh: Teknik Informatika / HMJ">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Pakai</label>
                        <input type="date" name="tanggal_pakai" required>
                    </div>
                    <div class="form-group">
                        <label>Jam Mulai - Selesai</label>
                        <input type="text" name="jam_pakai" required placeholder="09:00 - 11:00">
                    </div>
                </div>
                <div class="form-group">
                    <label>Keperluan Peminjaman</label>
                    <input type="text" name="keperluan" required placeholder="Contoh: Kelas Pengganti / Rapat Kerja UKM">
                </div>
                <button type="submit" name="ajukan_pinjam" class="btn-primary full-width">Ajukan Peminjaman</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; <?= date('Y'); ?> SIMRUANG - Bagian Akademik & Kemahasiswaan Kampus.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>

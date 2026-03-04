<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Dashboard';

// Query statistik
$query_siswa = "SELECT COUNT(*) as total FROM tbl_siswa";
$result_siswa = mysqli_query($conn, $query_siswa);
$total_siswa = mysqli_fetch_assoc($result_siswa)['total'];

$query_obat = "SELECT COUNT(*) as total FROM tbl_obat";
$result_obat = mysqli_query($conn, $query_obat);
$total_obat = mysqli_fetch_assoc($result_obat)['total'];

$query_kunjungan_hari_ini = "SELECT COUNT(*) as total FROM tbl_kunjungan WHERE DATE(tanggal_kunjungan) = CURDATE()";
$result_kunjungan_hari_ini = mysqli_query($conn, $query_kunjungan_hari_ini);
$total_kunjungan_hari_ini = mysqli_fetch_assoc($result_kunjungan_hari_ini)['total'];

$query_kunjungan_bulan_ini = "SELECT COUNT(*) as total FROM tbl_kunjungan WHERE MONTH(tanggal_kunjungan) = MONTH(CURDATE()) AND YEAR(tanggal_kunjungan) = YEAR(CURDATE())";
$result_kunjungan_bulan_ini = mysqli_query($conn, $query_kunjungan_bulan_ini);
$total_kunjungan_bulan_ini = mysqli_fetch_assoc($result_kunjungan_bulan_ini)['total'];

// Query obat menipis
$query_obat_menipis = "SELECT * FROM tbl_obat WHERE stok <= stok_minimal ORDER BY stok ASC LIMIT 5";
$result_obat_menipis = mysqli_query($conn, $query_obat_menipis);

// Query kunjungan terbaru
$query_kunjungan_terbaru = "SELECT k.*, s.nama_siswa, s.kelas, u.nama_lengkap as petugas 
                             FROM tbl_kunjungan k 
                             JOIN tbl_siswa s ON k.id_siswa = s.id_siswa 
                             JOIN tbl_user u ON k.id_petugas = u.id_user 
                             ORDER BY k.tanggal_kunjungan DESC LIMIT 5";
$result_kunjungan_terbaru = mysqli_query($conn, $query_kunjungan_terbaru);

// Query penyakit terbanyak bulan ini
$query_penyakit = "SELECT diagnosa, COUNT(*) as jumlah 
                   FROM tbl_kunjungan 
                   WHERE diagnosa IS NOT NULL 
                   AND MONTH(tanggal_kunjungan) = MONTH(CURDATE()) 
                   AND YEAR(tanggal_kunjungan) = YEAR(CURDATE())
                   GROUP BY diagnosa 
                   ORDER BY jumlah DESC LIMIT 5";
$result_penyakit = mysqli_query($conn, $query_penyakit);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-home"></i> Dashboard</h1>
                <p class="text-muted mb-0">Selamat datang kembali, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>! 👋</p>
            </div>
            <div class="text-end d-none d-md-block">
                <small class="text-muted d-block">Hari ini</small>
                <strong style="font-size: 1.1rem;" class="text-gradient"><?php echo format_tanggal(date('Y-m-d')); ?></strong>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-uppercase text-muted mb-1" style="font-size: 0.85rem; font-weight: 600; letter-spacing: 1px;">
                                Total Siswa
                            </div>
                            <div class="h2 mb-0 font-weight-bold text-gradient"><?php echo $total_siswa; ?></div>
                            <small class="text-muted"><i class="fas fa-user-friends"></i> Terdaftar</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users stats-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-uppercase text-muted mb-1" style="font-size: 0.85rem; font-weight: 600; letter-spacing: 1px;">
                                Kunjungan Hari Ini
                            </div>
                            <div class="h2 mb-0 font-weight-bold" style="color: #00d4aa;"><?php echo $total_kunjungan_hari_ini; ?></div>
                            <small class="text-muted"><i class="fas fa-calendar-day"></i> Pasien</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-notes-medical stats-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-uppercase text-muted mb-1" style="font-size: 0.85rem; font-weight: 600; letter-spacing: 1px;">
                                Kunjungan Bulan Ini
                            </div>
                            <div class="h2 mb-0 font-weight-bold" style="color: #feca57;"><?php echo $total_kunjungan_bulan_ini; ?></div>
                            <small class="text-muted"><i class="fas fa-chart-line"></i> Total</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt stats-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card danger">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-uppercase text-muted mb-1" style="font-size: 0.85rem; font-weight: 600; letter-spacing: 1px;">
                                Jenis Obat
                            </div>
                            <div class="h2 mb-0 font-weight-bold" style="color: #ff6b9d;"><?php echo $total_obat; ?></div>
                            <small class="text-muted"><i class="fas fa-capsules"></i> Tersedia</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-pills stats-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Kunjungan Terbaru -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-premium">
                <div class="card-header" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%); border-bottom: 3px solid #667eea;">
                    <i class="fas fa-list"></i> <strong>Kunjungan Terbaru</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody style="background: #1e293b !important;">
                                <?php if (mysqli_num_rows($result_kunjungan_terbaru) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result_kunjungan_terbaru)): ?>
                                        <tr style="background: #1e293b !important;">
                                            <td style="color: #f8fafc !important;"><?php echo date('d/m/Y H:i', strtotime($row['tanggal_kunjungan'])); ?></td>
                                            <td style="color: #f8fafc !important;"><?php echo $row['nama_siswa']; ?></td>
                                            <td style="color: #f8fafc !important;"><?php echo $row['kelas']; ?></td>
                                            <td style="color: #f8fafc !important;"><?php echo substr($row['keluhan'], 0, 50) . '...'; ?></td>
                                            <td>
                                                <?php
                                                $badge_class = '';
                                                switch($row['status_kunjungan']) {
                                                    case 'berobat':
                                                        $badge_class = 'bg-success';
                                                        break;
                                                    case 'istirahat':
                                                        $badge_class = 'bg-warning';
                                                        break;
                                                    case 'rujuk':
                                                        $badge_class = 'bg-danger';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <?php echo ucfirst($row['status_kunjungan']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="../kunjungan/detail.php?id=<?php echo $row['id_kunjungan']; ?>" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr style="background: #1e293b !important;">
                                        <td colspan="6" class="text-center" style="color: #94a3b8 !important;">Belum ada data kunjungan</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3">
                        <a href="../kunjungan/index.php" class="btn btn-primary btn-sm">
                            Lihat Semua <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Obat Menipis -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-premium" style="border-top: 4px solid #feca57;">
                <div class="card-header" style="background: linear-gradient(135deg, rgba(254, 202, 87, 0.1) 0%, rgba(250, 112, 154, 0.1) 100%); border-bottom: 3px solid #feca57;">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Stok Obat Menipis</strong>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if (mysqli_num_rows($result_obat_menipis) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result_obat_menipis)): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><?php echo $row['nama_obat']; ?></h6>
                                            <small class="text-muted"><?php echo $row['jenis_obat']; ?></small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-danger"><?php echo $row['stok']; ?> <?php echo $row['satuan']; ?></span>
                                            <br>
                                            <small class="text-muted">Min: <?php echo $row['stok_minimal']; ?></small>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                                <p class="mb-0">Semua stok obat aman</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="text-end mt-3">
                        <a href="../obat/index.php" class="btn btn-warning btn-sm">
                            Kelola Obat <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Penyakit Terbanyak Bulan Ini -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-premium">
                <div class="card-header" style="background: linear-gradient(135deg, rgba(255, 107, 157, 0.1) 0%, rgba(245, 87, 108, 0.1) 100%); border-bottom: 3px solid #ff6b9d;">
                    <i class="fas fa-chart-bar"></i> <strong>Penyakit Terbanyak Bulan Ini</strong>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result_penyakit) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_penyakit)): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span><?php echo $row['diagnosa']; ?></span>
                                    <span class="badge bg-primary"><?php echo $row['jumlah']; ?> kasus</span>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: <?php echo ($row['jumlah'] / $total_kunjungan_bulan_ini * 100); ?>%">
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-info-circle fa-3x text-info mb-2"></i>
                            <p class="mb-0">Belum ada data penyakit bulan ini</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-premium">
                <div class="card-header" style="background: linear-gradient(135deg, rgba(79, 172, 254, 0.1) 0%, rgba(0, 242, 254, 0.1) 100%); border-bottom: 3px solid #4facfe;">
                    <i class="fas fa-bolt"></i> <strong>Quick Actions</strong>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="../kunjungan/tambah.php" class="btn btn-success btn-lg">
                            <i class="fas fa-plus-circle"></i> Tambah Kunjungan Baru
                        </a>
                        <a href="../siswa/tambah.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i> Tambah Data Siswa
                        </a>
                        <a href="../obat/stok.php" class="btn btn-info btn-lg">
                            <i class="fas fa-boxes"></i> Tambah Stok Obat
                        </a>
                        <a href="../laporan/index.php" class="btn btn-secondary btn-lg">
                            <i class="fas fa-file-alt"></i> Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
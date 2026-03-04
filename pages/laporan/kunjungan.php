<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Laporan Kunjungan';

// Default periode (bulan ini)
$dari = isset($_GET['dari']) ? $_GET['dari'] : date('Y-m-01');
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : date('Y-m-d');

// Query data kunjungan
$where = "WHERE DATE(k.tanggal_kunjungan) BETWEEN '$dari' AND '$sampai'";

$query = "SELECT k.*, s.nama_siswa, s.nis, s.kelas, u.nama_lengkap as petugas 
          FROM tbl_kunjungan k 
          JOIN tbl_siswa s ON k.id_siswa = s.id_siswa 
          JOIN tbl_user u ON k.id_petugas = u.id_user 
          $where
          ORDER BY k.tanggal_kunjungan DESC";
$result = mysqli_query($conn, $query);

// Statistik
$query_total = "SELECT COUNT(*) as total FROM tbl_kunjungan k $where";
$total = mysqli_fetch_assoc(mysqli_query($conn, $query_total))['total'];

$query_berobat = "SELECT COUNT(*) as total FROM tbl_kunjungan k $where AND k.status_kunjungan = 'berobat'";
$total_berobat = mysqli_fetch_assoc(mysqli_query($conn, $query_berobat))['total'];

$query_istirahat = "SELECT COUNT(*) as total FROM tbl_kunjungan k $where AND k.status_kunjungan = 'istirahat'";
$total_istirahat = mysqli_fetch_assoc(mysqli_query($conn, $query_istirahat))['total'];

$query_rujuk = "SELECT COUNT(*) as total FROM tbl_kunjungan k $where AND k.status_kunjungan = 'rujuk'";
$total_rujuk = mysqli_fetch_assoc(mysqli_query($conn, $query_rujuk))['total'];

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-notes-medical"></i> Laporan Kunjungan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Laporan</a></li>
                <li class="breadcrumb-item active">Kunjungan</li>
            </ol>
        </nav>
    </div>

    <!-- Filter -->
    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" name="dari" value="<?php echo $dari; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="sampai" value="<?php echo $sampai; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-2">Total Kunjungan</h5>
                    <h2 class="mb-0 text-primary"><?php echo $total; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-2">Berobat</h5>
                    <h2 class="mb-0 text-success"><?php echo $total_berobat; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-2">Istirahat</h5>
                    <h2 class="mb-0 text-warning"><?php echo $total_istirahat; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-2">Rujuk</h5>
                    <h2 class="mb-0 text-danger"><?php echo $total_rujuk; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="mb-3 no-print">
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="export.php?type=kunjungan&dari=<?php echo $dari; ?>&sampai=<?php echo $sampai; ?>" 
           class="btn btn-success">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header">
            <strong>Periode: <?php echo format_tanggal($dari); ?> s/d <?php echo format_tanggal($sampai); ?></strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tableLaporan">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if (mysqli_num_rows($result) > 0):
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo format_datetime($row['tanggal_kunjungan']); ?></td>
                                <td><?php echo $row['nis']; ?></td>
                                <td><?php echo $row['nama_siswa']; ?></td>
                                <td><?php echo $row['kelas']; ?></td>
                                <td><?php echo $row['keluhan']; ?></td>
                                <td><?php echo $row['diagnosa'] ?: '-'; ?></td>
                                <td><?php echo ucfirst($row['status_kunjungan']); ?></td>
                                <td><?php echo $row['petugas']; ?></td>
                            </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Laporan Obat';

// Query stok obat
$query_obat = "SELECT * FROM tbl_obat ORDER BY nama_obat ASC";
$result_obat = mysqli_query($conn, $query_obat);

// Query obat menipis
$query_menipis = "SELECT * FROM tbl_obat WHERE stok <= stok_minimal ORDER BY stok ASC";
$result_menipis = mysqli_query($conn, $query_menipis);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-pills"></i> Laporan Stok Obat</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Laporan</a></li>
                <li class="breadcrumb-item active">Obat</li>
            </ol>
        </nav>
    </div>

    <!-- Buttons -->
    <div class="mb-3 no-print">
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="export.php?type=obat" class="btn btn-success">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <!-- Obat Menipis -->
    <?php if (mysqli_num_rows($result_menipis) > 0): ?>
        <div class="alert alert-warning no-print">
            <i class="fas fa-exclamation-triangle"></i> 
            <strong>Perhatian!</strong> Ada <?php echo mysqli_num_rows($result_menipis); ?> jenis obat yang stoknya menipis atau habis!
        </div>
    <?php endif; ?>

    <!-- Table Stok Obat -->
    <div class="card">
        <div class="card-header">
            <strong>Stok Obat per <?php echo format_tanggal(date('Y-m-d')); ?></strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Nama Obat</th>
                            <th>Jenis</th>
                            <th>Satuan</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Minimal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        mysqli_data_seek($result_obat, 0);
                        while ($row = mysqli_fetch_assoc($result_obat)): 
                            $status = '';
                            $status_class = '';
                            if ($row['stok'] == 0) {
                                $status = 'Habis';
                                $status_class = 'text-danger fw-bold';
                            } elseif ($row['stok'] <= $row['stok_minimal']) {
                                $status = 'Menipis';
                                $status_class = 'text-warning fw-bold';
                            } else {
                                $status = 'Aman';
                                $status_class = 'text-success';
                            }
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row['nama_obat']; ?></td>
                                <td><?php echo $row['jenis_obat'] ?: '-'; ?></td>
                                <td><?php echo ucfirst($row['satuan']); ?></td>
                                <td class="text-center"><strong><?php echo $row['stok']; ?></strong></td>
                                <td class="text-center"><?php echo $row['stok_minimal']; ?></td>
                                <td class="<?php echo $status_class; ?>"><?php echo $status; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
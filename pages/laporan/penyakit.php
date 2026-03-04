<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Laporan Penyakit';

// Default periode (bulan ini)
$dari = isset($_GET['dari']) ? $_GET['dari'] : date('Y-m-01');
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : date('Y-m-d');

// Query penyakit terbanyak
$query = "SELECT diagnosa, COUNT(*) as jumlah 
          FROM tbl_kunjungan 
          WHERE diagnosa IS NOT NULL 
          AND diagnosa != ''
          AND DATE(tanggal_kunjungan) BETWEEN '$dari' AND '$sampai'
          GROUP BY diagnosa 
          ORDER BY jumlah DESC";
$result = mysqli_query($conn, $query);

// Total kunjungan
$query_total = "SELECT COUNT(*) as total FROM tbl_kunjungan 
                WHERE DATE(tanggal_kunjungan) BETWEEN '$dari' AND '$sampai'";
$total_kunjungan = mysqli_fetch_assoc(mysqli_query($conn, $query_total))['total'];

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-viruses"></i> Laporan Penyakit</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Laporan</a></li>
                <li class="breadcrumb-item active">Penyakit</li>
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

    <!-- Buttons -->
    <div class="mb-3 no-print">
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="export.php?type=penyakit&dari=<?php echo $dari; ?>&sampai=<?php echo $sampai; ?>" 
           class="btn btn-success">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <div class="row">
        <!-- Table -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <strong>Data Penyakit/Diagnosa</strong><br>
                    <small>Periode: <?php echo format_tanggal($dari); ?> s/d <?php echo format_tanggal($sampai); ?></small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-danger">
                                <tr>
                                    <th width="10%">No</th>
                                    <th>Diagnosa</th>
                                    <th width="20%">Jumlah</th>
                                    <th width="20%">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if (mysqli_num_rows($result) > 0):
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($result)): 
                                        $persentase = ($total_kunjungan > 0) ? 
                                                     round(($row['jumlah'] / $total_kunjungan) * 100, 1) : 0;
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['diagnosa']; ?></td>
                                        <td class="text-center"><strong><?php echo $row['jumlah']; ?></strong></td>
                                        <td class="text-center"><?php echo $persentase; ?>%</td>
                                    </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <strong>Grafik Penyakit Terbanyak</strong>
                </div>
                <div class="card-body">
                    <?php 
                    mysqli_data_seek($result, 0);
                    if (mysqli_num_rows($result) > 0):
                        $max_jumlah = mysqli_fetch_assoc($result)['jumlah'];
                        mysqli_data_seek($result, 0);
                        
                        while ($row = mysqli_fetch_assoc($result)): 
                            $persentase = ($total_kunjungan > 0) ? 
                                         round(($row['jumlah'] / $total_kunjungan) * 100, 1) : 0;
                            $width = ($max_jumlah > 0) ? 
                                    round(($row['jumlah'] / $max_jumlah) * 100, 1) : 0;
                    ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><strong><?php echo $row['diagnosa']; ?></strong></span>
                                <span class="badge bg-danger"><?php echo $row['jumlah']; ?> kasus (<?php echo $persentase; ?>%)</span>
                            </div>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-danger" role="progressbar" 
                                     style="width: <?php echo $width; ?>%">
                                </div>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <div class="text-center py-4">
                            <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data untuk periode ini</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Info -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="mb-3"><i class="fas fa-info-circle"></i> Ringkasan</h6>
                    <p class="mb-2">Total Kunjungan: <strong><?php echo $total_kunjungan; ?></strong></p>
                    <p class="mb-0">Jenis Penyakit: <strong><?php echo mysqli_num_rows($result); ?></strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
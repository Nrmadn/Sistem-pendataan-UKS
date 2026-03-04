<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Data Kunjungan';

// Query data kunjungan dengan join
$query = "SELECT k.*, s.nama_siswa, s.kelas, s.nis, u.nama_lengkap as petugas 
          FROM tbl_kunjungan k 
          JOIN tbl_siswa s ON k.id_siswa = s.id_siswa 
          JOIN tbl_user u ON k.id_petugas = u.id_user 
          ORDER BY k.tanggal_kunjungan DESC";
$result = mysqli_query($conn, $query);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-notes-medical"></i> Data Kunjungan</h1>
            <p class="text-muted mb-0">Kelola rekam medis kunjungan siswa ke UKS</p>
        </div>
        <div>
            <a href="tambah.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Kunjungan
            </a>
        </div>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Filter Card -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" name="dari" value="<?php echo $_GET['dari'] ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="sampai" value="<?php echo $_GET['sampai'] ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="berobat" <?php echo (isset($_GET['status']) && $_GET['status'] == 'berobat') ? 'selected' : ''; ?>>Berobat</option>
                        <option value="istirahat" <?php echo (isset($_GET['status']) && $_GET['status'] == 'istirahat') ? 'selected' : ''; ?>>Istirahat</option>
                        <option value="rujuk" <?php echo (isset($_GET['status']) && $_GET['status'] == 'rujuk') ? 'selected' : ''; ?>>Rujuk</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Card Table -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-table"></i> Daftar Kunjungan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal/Waktu</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <th>Status</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo format_datetime($row['tanggal_kunjungan']); ?></td>
                                <td><?php echo $row['nis']; ?></td>
                                <td><strong><?php echo $row['nama_siswa']; ?></strong></td>
                                <td><?php echo $row['kelas']; ?></td>
                                <td><?php echo substr($row['keluhan'], 0, 50) . '...'; ?></td>
                                <td><?php echo $row['diagnosa'] ?: '-'; ?></td>
                                <td>
                                    <?php
                                    $badge_class = '';
                                    switch($row['status_kunjungan']) {
                                        case 'berobat':
                                            $badge_class = 'bg-success';
                                            break;
                                        case 'istirahat':
                                            $badge_class = 'bg-warning text-dark';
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
                                <td><?php echo $row['petugas']; ?></td>
                                <td>
                                    <a href="detail.php?id=<?php echo $row['id_kunjungan']; ?>" 
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $row['id_kunjungan']; ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="cetak.php?id=<?php echo $row['id_kunjungan']; ?>" 
                                       class="btn btn-sm btn-secondary" title="Cetak" target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a href="javascript:void(0)" 
                                       onclick="confirmDelete('hapus.php?id=<?php echo $row['id_kunjungan']; ?>')"
                                       class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
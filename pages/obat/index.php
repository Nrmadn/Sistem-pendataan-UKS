<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Data Obat';

// Query data obat
$query = "SELECT * FROM tbl_obat ORDER BY nama_obat ASC";
$result = mysqli_query($conn, $query);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-pills"></i> Data Obat</h1>
            <p class="text-muted mb-0">Kelola data obat-obatan UKS</p>
        </div>
        <div>
            <a href="stok.php" class="btn btn-success me-2">
                <i class="fas fa-boxes"></i> Tambah Stok
            </a>
            <a href="form.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Obat Baru
            </a>
        </div>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Card Table -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-table"></i> Daftar Obat
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Obat</th>
                            <th>Jenis</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Stok Minimal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                            // Cek status stok
                            $status_class = '';
                            $status_text = '';
                            if ($row['stok'] == 0) {
                                $status_class = 'bg-dark';
                                $status_text = 'Habis';
                            } elseif ($row['stok'] <= $row['stok_minimal']) {
                                $status_class = 'bg-danger';
                                $status_text = 'Menipis';
                            } else {
                                $status_class = 'bg-success';
                                $status_text = 'Aman';
                            }
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo $row['nama_obat']; ?></strong></td>
                                <td><?php echo $row['jenis_obat'] ?: '-'; ?></td>
                                <td><?php echo ucfirst($row['satuan']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['stok'] <= $row['stok_minimal'] ? 'bg-danger' : 'bg-primary'; ?>">
                                        <?php echo $row['stok']; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['stok_minimal']; ?></td>
                                <td>
                                    <span class="badge <?php echo $status_class; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </td>
                                <td><?php echo $row['keterangan'] ?: '-'; ?></td>
                                <td>
                                    <a href="form.php?id=<?php echo $row['id_obat']; ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" 
                                       onclick="confirmDelete('proses.php?action=delete&id=<?php echo $row['id_obat']; ?>')"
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
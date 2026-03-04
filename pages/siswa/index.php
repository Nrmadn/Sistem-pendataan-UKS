<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Data Siswa';

// Query data siswa
$query = "SELECT * FROM tbl_siswa ORDER BY nama_siswa ASC";
$result = mysqli_query($conn, $query);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-users"></i> Data Siswa</h1>
            <p class="text-muted mb-0">Kelola data siswa yang terdaftar</p>
        </div>
        <div>
            <a href="tambah.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Siswa
            </a>
        </div>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Card Table -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-table"></i> Daftar Siswa
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th>Tanggal Lahir</th>
                            <th>Umur</th>
                            <th>No. Telp Ortu</th>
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
                                <td><?php echo $row['nis']; ?></td>
                                <td>
                                    <strong><?php echo $row['nama_siswa']; ?></strong>
                                </td>
                                <td>
                                    <?php if($row['jenis_kelamin'] == 'L'): ?>
                                        <span class="badge bg-info">Laki-laki</span>
                                    <?php else: ?>
                                        <span class="badge bg-pink" style="background-color: #e83e8c;">Perempuan</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $row['kelas']; ?></td>
                                <td><?php echo $row['tanggal_lahir'] ? format_tanggal($row['tanggal_lahir']) : '-'; ?></td>
                                <td>
                                    <?php 
                                    if ($row['tanggal_lahir']) {
                                        echo hitung_umur($row['tanggal_lahir']) . ' tahun';
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td><?php echo $row['no_telp_ortu'] ?: '-'; ?></td>
                                <td>
                                    <a href="detail.php?id=<?php echo $row['id_siswa']; ?>" 
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $row['id_siswa']; ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="javascript:void(0)" 
                                       onclick="confirmDelete('hapus.php?id=<?php echo $row['id_siswa']; ?>')"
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
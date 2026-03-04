<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Detail Siswa';

// Get ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get data siswa
$query = "SELECT * FROM tbl_siswa WHERE id_siswa = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    set_alert('danger', 'Data siswa tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$data = mysqli_fetch_assoc($result);

// Get riwayat kunjungan
$query_kunjungan = "SELECT k.*, u.nama_lengkap as petugas 
                    FROM tbl_kunjungan k 
                    LEFT JOIN tbl_user u ON k.id_petugas = u.id_user 
                    WHERE k.id_siswa = $id 
                    ORDER BY k.tanggal_kunjungan DESC";
$result_kunjungan = mysqli_query($conn, $query_kunjungan);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-user"></i> Detail Siswa</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Siswa</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <!-- Data Siswa -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-id-card"></i> Informasi Siswa
                </div>
                <div class="card-body text-center">
                    <img src="../../uploads/siswa/<?php echo $data['foto']; ?>" 
                         alt="Foto Siswa" class="img-thumbnail mb-3" style="max-width: 200px;">
                    
                    <h4><?php echo $data['nama_siswa']; ?></h4>
                    <p class="text-muted"><?php echo $data['nis']; ?></p>
                    
                    <div class="text-start mt-4">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Jenis Kelamin</strong></td>
                                <td>: <?php echo $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Kelas</strong></td>
                                <td>: <?php echo $data['kelas']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Lahir</strong></td>
                                <td>: <?php echo $data['tanggal_lahir'] ? format_tanggal($data['tanggal_lahir']) : '-'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Umur</strong></td>
                                <td>: <?php echo $data['tanggal_lahir'] ? hitung_umur($data['tanggal_lahir']) . ' tahun' : '-'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>No. Telp Ortu</strong></td>
                                <td>: <?php echo $data['no_telp_ortu'] ?: '-'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Alamat</strong></td>
                                <td>: <?php echo $data['alamat'] ?: '-'; ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="edit.php?id=<?php echo $data['id_siswa']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Data
                        </a>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Kunjungan -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history"></i> Riwayat Kunjungan
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result_kunjungan) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keluhan</th>
                                        <th>Diagnosa</th>
                                        <th>Status</th>
                                        <th>Petugas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result_kunjungan)): ?>
                                        <tr>
                                            <td><?php echo format_datetime($row['tanggal_kunjungan']); ?></td>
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
                                            <td><?php echo $row['petugas']; ?></td>
                                            <td>
                                                <a href="../kunjungan/detail.php?id=<?php echo $row['id_kunjungan']; ?>" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada riwayat kunjungan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
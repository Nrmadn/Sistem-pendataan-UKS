<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Detail Kunjungan';

// Get ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get data kunjungan
$query = "SELECT k.*, s.nama_siswa, s.nis, s.kelas, s.jenis_kelamin, s.tanggal_lahir, 
          s.alamat, s.no_telp_ortu, u.nama_lengkap as petugas 
          FROM tbl_kunjungan k 
          JOIN tbl_siswa s ON k.id_siswa = s.id_siswa 
          JOIN tbl_user u ON k.id_petugas = u.id_user 
          WHERE k.id_kunjungan = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    set_alert('danger', 'Data kunjungan tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$data = mysqli_fetch_assoc($result);

// Get obat yang digunakan
$query_obat = "SELECT po.*, o.nama_obat, o.satuan 
               FROM tbl_penggunaan_obat po 
               JOIN tbl_obat o ON po.id_obat = o.id_obat 
               WHERE po.id_kunjungan = $id";
$result_obat = mysqli_query($conn, $query_obat);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-file-medical"></i> Detail Kunjungan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Kunjungan</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>

    <!-- Buttons -->
    <div class="mb-3 no-print">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="cetak.php?id=<?php echo $id; ?>" class="btn btn-primary" target="_blank">
            <i class="fas fa-print"></i> Cetak
        </a>
    </div>

    <div class="row">
        <!-- Data Siswa -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-user"></i> Data Siswa
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="40%"><strong>NIS</strong></td>
                            <td>: <?php echo $data['nis']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Nama</strong></td>
                            <td>: <?php echo $data['nama_siswa']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Kelamin</strong></td>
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
                            <td><strong>Alamat</strong></td>
                            <td>: <?php echo $data['alamat'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>No. Telp Ortu</strong></td>
                            <td>: <?php echo $data['no_telp_ortu'] ?: '-'; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Data Kunjungan -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-notes-medical"></i> Data Kunjungan
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Tanggal/Waktu Kunjungan:</strong><br>
                            <span class="text-muted"><?php echo format_datetime($data['tanggal_kunjungan']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Petugas:</strong><br>
                            <span class="text-muted"><?php echo $data['petugas']; ?></span>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <strong>Keluhan:</strong>
                        <p class="mb-0"><?php echo nl2br($data['keluhan']); ?></p>
                    </div>

                    <hr>

                    <h6 class="mb-3"><i class="fas fa-heartbeat"></i> Pemeriksaan Fisik</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Suhu Tubuh:</strong><br>
                            <span class="badge bg-info"><?php echo $data['suhu_tubuh'] ? $data['suhu_tubuh'] . '°C' : '-'; ?></span>
                        </div>
                        <div class="col-md-4">
                            <strong>Tekanan Darah:</strong><br>
                            <span class="badge bg-info"><?php echo $data['tekanan_darah'] ?: '-'; ?></span>
                        </div>
                        <div class="col-md-4">
                            <strong>Status:</strong><br>
                            <?php
                            $badge_class = '';
                            switch($data['status_kunjungan']) {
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
                                <?php echo ucfirst($data['status_kunjungan']); ?>
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Diagnosa:</strong>
                            <p class="mb-0"><?php echo $data['diagnosa'] ?: '-'; ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Tindakan:</strong>
                            <p class="mb-0"><?php echo $data['tindakan'] ?: '-'; ?></p>
                        </div>
                    </div>

                    <?php if ($data['keterangan']): ?>
                        <hr>
                        <div class="mb-3">
                            <strong>Keterangan Tambahan:</strong>
                            <p class="mb-0"><?php echo nl2br($data['keterangan']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Obat yang Diberikan -->
            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-pills"></i> Obat yang Diberikan
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($result_obat) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Obat</th>
                                        <th>Jumlah</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    while ($row_obat = mysqli_fetch_assoc($result_obat)): 
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $row_obat['nama_obat']; ?></td>
                                            <td><?php echo $row_obat['jumlah']; ?> <?php echo $row_obat['satuan']; ?></td>
                                            <td><?php echo $row_obat['keterangan'] ?: '-'; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-info-circle fa-2x text-muted mb-2"></i>
                            <p class="mb-0">Tidak ada obat yang diberikan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
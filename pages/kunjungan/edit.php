<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Edit Kunjungan';

// Get ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get data kunjungan
$query = "SELECT k.*, s.nama_siswa, s.nis, s.kelas 
          FROM tbl_kunjungan k 
          JOIN tbl_siswa s ON k.id_siswa = s.id_siswa 
          WHERE k.id_kunjungan = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    set_alert('danger', 'Data kunjungan tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$data = mysqli_fetch_assoc($result);

// Get obat yang sudah digunakan
$query_obat_used = "SELECT po.*, o.nama_obat, o.satuan 
                    FROM tbl_penggunaan_obat po 
                    JOIN tbl_obat o ON po.id_obat = o.id_obat 
                    WHERE po.id_kunjungan = $id";
$result_obat_used = mysqli_query($conn, $query_obat_used);

// Query data siswa untuk dropdown
$query_siswa = "SELECT * FROM tbl_siswa ORDER BY nama_siswa ASC";
$result_siswa = mysqli_query($conn, $query_siswa);

// Query data obat untuk pilihan
$query_obat = "SELECT * FROM tbl_obat WHERE stok > 0 ORDER BY nama_obat ASC";
$result_obat = mysqli_query($conn, $query_obat);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-edit"></i> Edit Kunjungan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Kunjungan</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-edit"></i> Form Edit Kunjungan
        </div>
        <div class="card-body">
            <form method="POST" action="proses.php" id="formKunjungan">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id_kunjungan" value="<?php echo $id; ?>">

                <!-- Data Siswa -->
                <h5 class="mb-3"><i class="fas fa-user"></i> Data Siswa</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="id_siswa" class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_siswa" name="id_siswa" required disabled>
                                <option value="">-- Pilih Siswa --</option>
                                <?php while ($row = mysqli_fetch_assoc($result_siswa)): ?>
                                    <option value="<?php echo $row['id_siswa']; ?>" 
                                            <?php echo ($row['id_siswa'] == $data['id_siswa']) ? 'selected' : ''; ?>>
                                        <?php echo $row['nama_siswa']; ?> - <?php echo $row['kelas']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="hidden" name="id_siswa" value="<?php echo $data['id_siswa']; ?>">
                            <small class="text-muted">Siswa tidak dapat diubah</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_kunjungan" class="form-label">Tanggal/Waktu Kunjungan <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" 
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($data['tanggal_kunjungan'])); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>Info Siswa:</strong><br>
                    NIS: <?php echo $data['nis']; ?> | 
                    Nama: <?php echo $data['nama_siswa']; ?> | 
                    Kelas: <?php echo $data['kelas']; ?>
                </div>

                <hr>

                <!-- Keluhan & Pemeriksaan -->
                <h5 class="mb-3"><i class="fas fa-stethoscope"></i> Keluhan & Pemeriksaan</h5>
                <div class="mb-3">
                    <label for="keluhan" class="form-label">Keluhan <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="keluhan" name="keluhan" rows="3" required><?php echo $data['keluhan']; ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="suhu_tubuh" class="form-label">Suhu Tubuh (°C)</label>
                            <input type="number" step="0.1" class="form-control" id="suhu_tubuh" name="suhu_tubuh" 
                                   value="<?php echo $data['suhu_tubuh']; ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="tekanan_darah" class="form-label">Tekanan Darah (mmHg)</label>
                            <input type="text" class="form-control" id="tekanan_darah" name="tekanan_darah" 
                                   value="<?php echo $data['tekanan_darah']; ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status_kunjungan" class="form-label">Status Kunjungan <span class="text-danger">*</span></label>
                            <select class="form-select" id="status_kunjungan" name="status_kunjungan" required>
                                <option value="berobat" <?php echo ($data['status_kunjungan'] == 'berobat') ? 'selected' : ''; ?>>Berobat</option>
                                <option value="istirahat" <?php echo ($data['status_kunjungan'] == 'istirahat') ? 'selected' : ''; ?>>Istirahat</option>
                                <option value="rujuk" <?php echo ($data['status_kunjungan'] == 'rujuk') ? 'selected' : ''; ?>>Rujuk</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="diagnosa" class="form-label">Diagnosa</label>
                            <input type="text" class="form-control" id="diagnosa" name="diagnosa" 
                                   value="<?php echo $data['diagnosa']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tindakan" class="form-label">Tindakan</label>
                            <input type="text" class="form-control" id="tindakan" name="tindakan" 
                                   value="<?php echo $data['tindakan']; ?>">
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Obat yang Sudah Diberikan -->
                <h5 class="mb-3"><i class="fas fa-pills"></i> Obat yang Sudah Diberikan</h5>
                <?php if (mysqli_num_rows($result_obat_used) > 0): ?>
                    <div class="alert alert-warning">
                        <strong>Catatan:</strong> Obat yang sudah diberikan tidak dapat diubah. Untuk mengubah obat, hapus kunjungan ini dan buat kunjungan baru.
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row_obat = mysqli_fetch_assoc($result_obat_used)): ?>
                                    <tr>
                                        <td><?php echo $row_obat['nama_obat']; ?></td>
                                        <td><?php echo $row_obat['jumlah']; ?> <?php echo $row_obat['satuan']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        Tidak ada obat yang diberikan pada kunjungan ini.
                    </div>
                <?php endif; ?>

                <hr>

                <!-- Keterangan -->
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="2"><?php echo $data['keterangan']; ?></textarea>
                </div>

                <hr>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Kunjungan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Tambah Stok Obat';

// Query data obat untuk dropdown
$query_obat = "SELECT * FROM tbl_obat ORDER BY nama_obat ASC";
$result_obat = mysqli_query($conn, $query_obat);

// Query riwayat stok masuk
$query_riwayat = "SELECT sm.*, o.nama_obat, u.nama_lengkap 
                  FROM tbl_stok_masuk sm 
                  JOIN tbl_obat o ON sm.id_obat = o.id_obat 
                  LEFT JOIN tbl_user u ON sm.id_petugas = u.id_user 
                  ORDER BY sm.created_at DESC 
                  LIMIT 10";
$result_riwayat = mysqli_query($conn, $query_riwayat);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-boxes"></i> Tambah Stok Obat</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Obat</a></li>
                <li class="breadcrumb-item active">Tambah Stok</li>
            </ol>
        </nav>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <div class="row">
        <!-- Form Tambah Stok -->
        <div class="col-lg-5 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-plus-circle"></i> Form Tambah Stok
                </div>
                <div class="card-body">
                    <form method="POST" action="proses.php">
                        <input type="hidden" name="action" value="tambah_stok">

                        <div class="mb-3">
                            <label for="id_obat" class="form-label">Pilih Obat <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_obat" name="id_obat" required onchange="showStokInfo(this.value)">
                                <option value="">-- Pilih Obat --</option>
                                <?php while ($row = mysqli_fetch_assoc($result_obat)): ?>
                                    <option value="<?php echo $row['id_obat']; ?>" 
                                            data-stok="<?php echo $row['stok']; ?>" 
                                            data-satuan="<?php echo $row['satuan']; ?>">
                                        <?php echo $row['nama_obat']; ?> - Stok: <?php echo $row['stok']; ?> <?php echo $row['satuan']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div id="stok-info" class="alert alert-info d-none mb-3">
                            <strong>Stok Saat Ini:</strong> <span id="stok-current">0</span> <span id="satuan-current"></span>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="sumber" class="form-label">Sumber <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="sumber" name="sumber" 
                                   placeholder="Contoh: Pembelian, Donasi, dll" required>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="2"></textarea>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Tambah Stok
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Riwayat Stok Masuk -->
        <div class="col-lg-7 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history"></i> Riwayat Stok Masuk (10 Terakhir)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Obat</th>
                                    <th>Jumlah</th>
                                    <th>Sumber</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result_riwayat) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result_riwayat)): ?>
                                        <tr>
                                            <td><?php echo format_tanggal($row['tanggal_masuk']); ?></td>
                                            <td><?php echo $row['nama_obat']; ?></td>
                                            <td>
                                                <span class="badge bg-success">+<?php echo $row['jumlah']; ?></span>
                                            </td>
                                            <td><?php echo $row['sumber']; ?></td>
                                            <td><?php echo $row['nama_lengkap']; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada riwayat stok masuk</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showStokInfo(id_obat) {
    if (id_obat) {
        var select = document.getElementById('id_obat');
        var option = select.options[select.selectedIndex];
        var stok = option.getAttribute('data-stok');
        var satuan = option.getAttribute('data-satuan');
        
        document.getElementById('stok-current').innerText = stok;
        document.getElementById('satuan-current').innerText = satuan;
        document.getElementById('stok-info').classList.remove('d-none');
    } else {
        document.getElementById('stok-info').classList.add('d-none');
    }
}
</script>

<?php include '../../includes/footer.php'; ?>
<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Tambah Kunjungan';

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
        <h1><i class="fas fa-notes-medical"></i> Tambah Kunjungan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Kunjungan</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-edit"></i> Form Tambah Kunjungan
        </div>
        <div class="card-body">
            <form method="POST" action="proses.php" id="formKunjungan">
                <input type="hidden" name="action" value="insert">

                <!-- Data Siswa -->
                <h5 class="mb-3"><i class="fas fa-user"></i> Data Siswa</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="id_siswa" class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_siswa" name="id_siswa" required onchange="showSiswaInfo(this.value)">
                                <option value="">-- Pilih Siswa --</option>
                                <?php while ($row = mysqli_fetch_assoc($result_siswa)): ?>
                                    <option value="<?php echo $row['id_siswa']; ?>" 
                                            data-nis="<?php echo $row['nis']; ?>"
                                            data-kelas="<?php echo $row['kelas']; ?>"
                                            data-jk="<?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>">
                                        <?php echo $row['nama_siswa']; ?> - <?php echo $row['kelas']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_kunjungan" class="form-label">Tanggal/Waktu Kunjungan <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" 
                                   value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                        </div>
                    </div>
                </div>

                <div id="siswa-info" class="alert alert-info d-none mb-3">
                    <strong>Info Siswa:</strong><br>
                    NIS: <span id="info-nis"></span> | 
                    Kelas: <span id="info-kelas"></span> | 
                    Jenis Kelamin: <span id="info-jk"></span>
                </div>

                <hr>

                <!-- Keluhan & Pemeriksaan -->
                <h5 class="mb-3"><i class="fas fa-stethoscope"></i> Keluhan & Pemeriksaan</h5>
                <div class="mb-3">
                    <label for="keluhan" class="form-label">Keluhan <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="keluhan" name="keluhan" rows="3" 
                              placeholder="Deskripsikan keluhan siswa..." required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="suhu_tubuh" class="form-label">Suhu Tubuh (°C)</label>
                            <input type="number" step="0.1" class="form-control" id="suhu_tubuh" name="suhu_tubuh" 
                                   placeholder="36.5">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="tekanan_darah" class="form-label">Tekanan Darah (mmHg)</label>
                            <input type="text" class="form-control" id="tekanan_darah" name="tekanan_darah" 
                                   placeholder="120/80">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="status_kunjungan" class="form-label">Status Kunjungan <span class="text-danger">*</span></label>
                            <select class="form-select" id="status_kunjungan" name="status_kunjungan" required>
                                <option value="berobat">Berobat</option>
                                <option value="istirahat">Istirahat</option>
                                <option value="rujuk">Rujuk</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="diagnosa" class="form-label">Diagnosa</label>
                            <input type="text" class="form-control" id="diagnosa" name="diagnosa" 
                                   placeholder="Contoh: Demam, Sakit Kepala, dll">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tindakan" class="form-label">Tindakan</label>
                            <input type="text" class="form-control" id="tindakan" name="tindakan" 
                                   placeholder="Tindakan yang dilakukan">
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Obat yang Diberikan -->
                <h5 class="mb-3"><i class="fas fa-pills"></i> Obat yang Diberikan</h5>
                <div id="obat-container">
                    <div class="obat-item mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Pilih Obat</label>
                                <select class="form-select obat-select" name="obat[]">
                                    <option value="">-- Pilih Obat (Optional) --</option>
                                    <?php 
                                    mysqli_data_seek($result_obat, 0);
                                    while ($row = mysqli_fetch_assoc($result_obat)): 
                                    ?>
                                        <option value="<?php echo $row['id_obat']; ?>">
                                            <?php echo $row['nama_obat']; ?> (Stok: <?php echo $row['stok']; ?> <?php echo $row['satuan']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah</label>
                                <input type="number" class="form-control" name="jumlah_obat[]" min="1" placeholder="Jumlah">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn btn-danger w-100" onclick="removeObat(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="button" class="btn btn-success btn-sm mb-3" onclick="addObat()">
                    <i class="fas fa-plus"></i> Tambah Obat
                </button>

                <hr>

                <!-- Keterangan -->
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="2"></textarea>
                </div>

                <hr>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Kunjungan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Show Siswa Info
function showSiswaInfo(id_siswa) {
    if (id_siswa) {
        var select = document.getElementById('id_siswa');
        var option = select.options[select.selectedIndex];
        
        document.getElementById('info-nis').innerText = option.getAttribute('data-nis');
        document.getElementById('info-kelas').innerText = option.getAttribute('data-kelas');
        document.getElementById('info-jk').innerText = option.getAttribute('data-jk');
        document.getElementById('siswa-info').classList.remove('d-none');
    } else {
        document.getElementById('siswa-info').classList.add('d-none');
    }
}

// Add Obat
function addObat() {
    var container = document.getElementById('obat-container');
    var obatItem = document.querySelector('.obat-item').cloneNode(true);
    
    // Reset values
    obatItem.querySelector('.obat-select').value = '';
    obatItem.querySelector('input[name="jumlah_obat[]"]').value = '';
    
    container.appendChild(obatItem);
}

// Remove Obat
function removeObat(button) {
    var container = document.getElementById('obat-container');
    if (container.querySelectorAll('.obat-item').length > 1) {
        button.closest('.obat-item').remove();
    } else {
        alert('Minimal harus ada 1 baris obat!');
    }
}
</script>

<?php include '../../includes/footer.php'; ?>
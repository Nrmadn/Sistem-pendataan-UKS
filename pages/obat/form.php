<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Form Obat';
$is_edit = false;
$data = null;

// Cek apakah edit mode
if (isset($_GET['id'])) {
    $is_edit = true;
    $id = intval($_GET['id']);
    
    $query = "SELECT * FROM tbl_obat WHERE id_obat = $id";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        set_alert('danger', 'Data obat tidak ditemukan!');
        header("Location: index.php");
        exit();
    }
}

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1>
            <i class="fas fa-pills"></i> <?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Obat
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Obat</a></li>
                <li class="breadcrumb-item active"><?php echo $is_edit ? 'Edit' : 'Tambah'; ?></li>
            </ol>
        </nav>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-edit"></i> Form <?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Obat
        </div>
        <div class="card-body">
            <form method="POST" action="proses.php">
                <input type="hidden" name="action" value="<?php echo $is_edit ? 'update' : 'insert'; ?>">
                <?php if ($is_edit): ?>
                    <input type="hidden" name="id_obat" value="<?php echo $data['id_obat']; ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_obat" class="form-label">Nama Obat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_obat" name="nama_obat" 
                                   value="<?php echo $data['nama_obat'] ?? ''; ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jenis_obat" class="form-label">Jenis Obat</label>
                            <input type="text" class="form-control" id="jenis_obat" name="jenis_obat" 
                                   value="<?php echo $data['jenis_obat'] ?? ''; ?>"
                                   placeholder="Contoh: Analgesik, Antibiotik, dll">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select class="form-select" id="satuan" name="satuan" required>
                                <option value="">-- Pilih Satuan --</option>
                                <option value="tablet" <?php echo (isset($data['satuan']) && $data['satuan'] == 'tablet') ? 'selected' : ''; ?>>Tablet</option>
                                <option value="kapsul" <?php echo (isset($data['satuan']) && $data['satuan'] == 'kapsul') ? 'selected' : ''; ?>>Kapsul</option>
                                <option value="botol" <?php echo (isset($data['satuan']) && $data['satuan'] == 'botol') ? 'selected' : ''; ?>>Botol</option>
                                <option value="strip" <?php echo (isset($data['satuan']) && $data['satuan'] == 'strip') ? 'selected' : ''; ?>>Strip</option>
                                <option value="tube" <?php echo (isset($data['satuan']) && $data['satuan'] == 'tube') ? 'selected' : ''; ?>>Tube</option>
                                <option value="sachet" <?php echo (isset($data['satuan']) && $data['satuan'] == 'sachet') ? 'selected' : ''; ?>>Sachet</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="stok" name="stok" 
                                   value="<?php echo $data['stok'] ?? '0'; ?>" min="0" required>
                            <?php if ($is_edit): ?>
                                <small class="text-muted">Gunakan menu "Tambah Stok" untuk menambah stok</small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="stok_minimal" class="form-label">Stok Minimal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="stok_minimal" name="stok_minimal" 
                                   value="<?php echo $data['stok_minimal'] ?? '10'; ?>" min="0" required>
                            <small class="text-muted">Batas minimum stok untuk notifikasi</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo $data['keterangan'] ?? ''; ?></textarea>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> <?php echo $is_edit ? 'Update' : 'Simpan'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
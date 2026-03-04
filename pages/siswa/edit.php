<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Edit Siswa';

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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = clean_input($_POST['nis']);
    $nama_siswa = clean_input($_POST['nama_siswa']);
    $jenis_kelamin = clean_input($_POST['jenis_kelamin']);
    $kelas = clean_input($_POST['kelas']);
    $tanggal_lahir = clean_input($_POST['tanggal_lahir']);
    $alamat = clean_input($_POST['alamat']);
    $no_telp_ortu = clean_input($_POST['no_telp_ortu']);
    $foto = $data['foto'];
    
    // Cek NIS sudah ada atau belum (kecuali NIS sendiri)
    $check_nis = "SELECT * FROM tbl_siswa WHERE nis = '" . escape($conn, $nis) . "' AND id_siswa != $id";
    $result_check = mysqli_query($conn, $check_nis);
    
    if (mysqli_num_rows($result_check) > 0) {
        set_alert('danger', 'NIS sudah digunakan oleh siswa lain!');
    } else {
        // Handle upload foto jika ada
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $upload_result = upload_foto($_FILES['foto'], 'uploads/siswa/');
            if ($upload_result['success']) {
                // Hapus foto lama
                delete_foto($data['foto'], 'uploads/siswa/');
                $foto = $upload_result['filename'];
            } else {
                set_alert('warning', $upload_result['message']);
            }
        }
        
        // Update data
        $query = "UPDATE tbl_siswa SET 
                  nis = '" . escape($conn, $nis) . "',
                  nama_siswa = '" . escape($conn, $nama_siswa) . "',
                  jenis_kelamin = '" . escape($conn, $jenis_kelamin) . "',
                  kelas = '" . escape($conn, $kelas) . "',
                  tanggal_lahir = '" . escape($conn, $tanggal_lahir) . "',
                  alamat = '" . escape($conn, $alamat) . "',
                  no_telp_ortu = '" . escape($conn, $no_telp_ortu) . "',
                  foto = '" . escape($conn, $foto) . "'
                  WHERE id_siswa = $id";
        
        if (mysqli_query($conn, $query)) {
            set_alert('success', 'Data siswa berhasil diupdate!');
            header("Location: index.php");
            exit();
        } else {
            set_alert('danger', 'Gagal mengupdate data: ' . mysqli_error($conn));
        }
    }
}

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-user-edit"></i> Edit Siswa</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Siswa</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-edit"></i> Form Edit Siswa
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nis" name="nis" 
                                   value="<?php echo $data['nis']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_siswa" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" 
                                   value="<?php echo $data['nama_siswa']; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" <?php echo ($data['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="P" <?php echo ($data['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="kelas" name="kelas" 
                                   value="<?php echo $data['kelas']; ?>" placeholder="Contoh: 7A, 8B, 9C" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                   value="<?php echo $data['tanggal_lahir']; ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="no_telp_ortu" class="form-label">No. Telp Orang Tua</label>
                            <input type="text" class="form-control" id="no_telp_ortu" name="no_telp_ortu" 
                                   value="<?php echo $data['no_telp_ortu']; ?>" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo $data['alamat']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*"
                           onchange="previewImage(this, 'preview')">
                    <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                    
                    <div class="mt-2">
                        <img id="preview" src="../../uploads/siswa/<?php echo $data['foto']; ?>" 
                             alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
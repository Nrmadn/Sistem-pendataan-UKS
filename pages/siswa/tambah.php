<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Tambah Siswa';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = clean_input($_POST['nis']);
    $nama_siswa = clean_input($_POST['nama_siswa']);
    $jenis_kelamin = clean_input($_POST['jenis_kelamin']);
    $kelas = clean_input($_POST['kelas']);
    $tanggal_lahir = clean_input($_POST['tanggal_lahir']);
    $alamat = clean_input($_POST['alamat']);
    $no_telp_ortu = clean_input($_POST['no_telp_ortu']);
    $foto = 'default-avatar.png';
    
    // Cek NIS sudah ada atau belum
    $check_nis = "SELECT * FROM tbl_siswa WHERE nis = '" . escape($conn, $nis) . "'";
    $result_check = mysqli_query($conn, $check_nis);
    
    if (mysqli_num_rows($result_check) > 0) {
        set_alert('danger', 'NIS sudah terdaftar!');
    } else {
        // Handle upload foto jika ada
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $upload_result = upload_foto($_FILES['foto'], 'uploads/siswa/');
            if ($upload_result['success']) {
                $foto = $upload_result['filename'];
            } else {
                set_alert('warning', $upload_result['message']);
            }
        }
        
        // Insert data
        $query = "INSERT INTO tbl_siswa (nis, nama_siswa, jenis_kelamin, kelas, tanggal_lahir, alamat, no_telp_ortu, foto) 
                  VALUES ('" . escape($conn, $nis) . "', 
                          '" . escape($conn, $nama_siswa) . "', 
                          '" . escape($conn, $jenis_kelamin) . "', 
                          '" . escape($conn, $kelas) . "', 
                          '" . escape($conn, $tanggal_lahir) . "', 
                          '" . escape($conn, $alamat) . "', 
                          '" . escape($conn, $no_telp_ortu) . "', 
                          '" . escape($conn, $foto) . "')";
        
        if (mysqli_query($conn, $query)) {
            set_alert('success', 'Data siswa berhasil ditambahkan!');
            header("Location: index.php");
            exit();
        } else {
            set_alert('danger', 'Gagal menambahkan data: ' . mysqli_error($conn));
        }
    }
}

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-user-plus"></i> Tambah Siswa</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Siswa</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-edit"></i> Form Tambah Siswa
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nis" name="nis" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_siswa" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">-- Pilih --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="kelas" name="kelas" 
                                   placeholder="Contoh: 7A, 8B, 9C" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="no_telp_ortu" class="form-label">No. Telp Orang Tua</label>
                            <input type="text" class="form-control" id="no_telp_ortu" name="no_telp_ortu" 
                                   placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*"
                           onchange="previewImage(this, 'preview')">
                    <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                    
                    <div class="mt-2">
                        <img id="preview" src="../../uploads/siswa/default-avatar.png" 
                             alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
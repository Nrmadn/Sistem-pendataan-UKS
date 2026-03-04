<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Profil Saya';

// Get data user
$id_user = $_SESSION['user_id'];
$query = "SELECT * FROM tbl_user WHERE id_user = $id_user";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-user"></i> Profil Saya</h1>
        <p class="text-muted mb-0">Kelola informasi profil Anda</p>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <div class="row">
        <!-- Foto Profil -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <img src="../../uploads/users/<?php echo $data['foto']; ?>" 
                         alt="Foto Profil" class="img-thumbnail mb-3" 
                         style="max-width: 200px; border-radius: 50%;">
                    <h5><?php echo $data['nama_lengkap']; ?></h5>
                    <p class="text-muted mb-0">@<?php echo $data['username']; ?></p>
                    <span class="badge bg-<?php echo $data['role'] == 'admin' ? 'danger' : 'primary'; ?> mt-2">
                        <?php echo ucfirst($data['role']); ?>
                    </span>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="mb-3"><i class="fas fa-info-circle"></i> Informasi Akun</h6>
                    <p class="mb-2"><strong>Email:</strong><br><?php echo $data['email'] ?: '-'; ?></p>
                    <p class="mb-2"><strong>No. Telp:</strong><br><?php echo $data['no_telp'] ?: '-'; ?></p>
                    <p class="mb-0"><strong>Terdaftar:</strong><br><?php echo format_datetime($data['created_at']); ?></p>
                </div>
            </div>
        </div>

        <!-- Form Edit Profil -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-edit"></i> Edit Profil
                </div>
                <div class="card-body">
                    <form method="POST" action="edit.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   value="<?php echo $data['username']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                   value="<?php echo $data['nama_lengkap']; ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo $data['email']; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="no_telp" class="form-label">No. Telepon</label>
                                    <input type="text" class="form-control" id="no_telp" name="no_telp" 
                                           value="<?php echo $data['no_telp']; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*"
                                   onchange="previewImage(this, 'preview')">
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</small>
                            
                            <div class="mt-2">
                                <img id="preview" src="../../uploads/users/<?php echo $data['foto']; ?>" 
                                     alt="Preview" class="img-thumbnail" style="max-width: 150px;">
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="../dashboard/index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Card Ubah Password -->
            <div class="card mt-3">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-key"></i> Keamanan Akun
                </div>
                <div class="card-body">
                    <p class="mb-3">Untuk keamanan akun Anda, sebaiknya ubah password secara berkala.</p>
                    <a href="password.php" class="btn btn-warning">
                        <i class="fas fa-lock"></i> Ubah Password
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
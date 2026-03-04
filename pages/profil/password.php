<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Ubah Password';

// Get data user
$id_user = $_SESSION['user_id'];
$query = "SELECT * FROM tbl_user WHERE id_user = $id_user";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_lama = clean_input($_POST['password_lama']);
    $password_baru = clean_input($_POST['password_baru']);
    $password_konfirmasi = clean_input($_POST['password_konfirmasi']);
    
    // Validasi password lama
    if ($password_lama != $data['password']) {
        set_alert('danger', 'Password lama tidak sesuai!');
    }
    // Validasi password baru dan konfirmasi
    elseif ($password_baru != $password_konfirmasi) {
        set_alert('danger', 'Password baru dan konfirmasi password tidak sama!');
    }
    // Validasi panjang password
    elseif (strlen($password_baru) < 6) {
        set_alert('danger', 'Password baru minimal 6 karakter!');
    }
    else {
        // Update password (dalam production, gunakan password_hash)
        $query_update = "UPDATE tbl_user SET password = '" . escape($conn, $password_baru) . "' WHERE id_user = $id_user";
        
        if (mysqli_query($conn, $query_update)) {
            set_alert('success', 'Password berhasil diubah!');
        } else {
            set_alert('danger', 'Gagal mengubah password: ' . mysqli_error($conn));
        }
    }
}

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-key"></i> Ubah Password</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard/index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Profil</a></li>
                <li class="breadcrumb-item active">Ubah Password</li>
            </ol>
        </nav>
    </div>

    <!-- Alert -->
    <?php show_alert(); ?>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-lock"></i> Form Ubah Password
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Perhatian:</strong> Pastikan Anda mengingat password baru yang akan dibuat!
                    </div>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="password_lama" class="form-label">
                                Password Lama <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control" id="password_lama" 
                                   name="password_lama" required>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="password_baru" class="form-label">
                                Password Baru <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control" id="password_baru" 
                                   name="password_baru" required minlength="6">
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>

                        <div class="mb-3">
                            <label for="password_konfirmasi" class="form-label">
                                Konfirmasi Password Baru <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control" id="password_konfirmasi" 
                                   name="password_konfirmasi" required minlength="6">
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="showPassword" 
                                   onclick="togglePassword()">
                            <label class="form-check-label" for="showPassword">
                                Tampilkan Password
                            </label>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    var passwordLama = document.getElementById('password_lama');
    var passwordBaru = document.getElementById('password_baru');
    var passwordKonfirmasi = document.getElementById('password_konfirmasi');
    
    if (document.getElementById('showPassword').checked) {
        passwordLama.type = 'text';
        passwordBaru.type = 'text';
        passwordKonfirmasi.type = 'text';
    } else {
        passwordLama.type = 'password';
        passwordBaru.type = 'password';
        passwordKonfirmasi.type = 'password';
    }
}
</script>

<?php include '../../includes/footer.php'; ?>
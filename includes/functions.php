<?php
// Fungsi untuk memulai session
function init_session() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// Fungsi untuk cek login
function is_logged_in() {
    init_session();
    return isset($_SESSION['user_id']);
}

// Fungsi untuk cek role
function check_role($required_role) {
    init_session();
    if (!is_logged_in()) {
        return false;
    }
    
    if ($required_role == 'admin') {
        return $_SESSION['role'] == 'admin';
    }
    
    return true; // petugas dan admin bisa akses
}

// Fungsi untuk redirect jika belum login
function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

// Fungsi untuk redirect jika bukan admin
function require_admin() {
    require_login();
    if (!check_role('admin')) {
        header("Location: pages/dashboard/index.php");
        exit();
    }
}

// Fungsi untuk format tanggal Indonesia
function format_tanggal($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $split = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// Fungsi untuk format tanggal dan waktu Indonesia
function format_datetime($datetime) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $timestamp = strtotime($datetime);
    $split = explode('-', date('Y-m-d', $timestamp));
    $waktu = date('H:i', $timestamp);
    
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0] . ' ' . $waktu;
}

// Fungsi untuk upload foto
function upload_foto($file, $folder = 'uploads/') {
    $target_dir = "../" . $folder;
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Cek apakah file adalah gambar
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return array('success' => false, 'message' => 'File bukan gambar');
    }
    
    // Cek ukuran file (max 2MB)
    if ($file["size"] > 2000000) {
        return array('success' => false, 'message' => 'Ukuran file terlalu besar (max 2MB)');
    }
    
    // Cek format file
    if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
        return array('success' => false, 'message' => 'Hanya file JPG, JPEG, & PNG yang diperbolehkan');
    }
    
    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return array('success' => true, 'filename' => $new_filename);
    } else {
        return array('success' => false, 'message' => 'Terjadi kesalahan saat upload file');
    }
}

// Fungsi untuk hapus foto
function delete_foto($filename, $folder = 'uploads/') {
    if ($filename != 'default-avatar.png' && file_exists("../" . $folder . $filename)) {
        unlink("../" . $folder . $filename);
    }
}

// Fungsi untuk generate alert message
function set_alert($type, $message) {
    init_session();
    $_SESSION['alert'] = array(
        'type' => $type,
        'message' => $message
    );
}

// Fungsi untuk show alert message
function show_alert() {
    init_session();
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        echo '<div class="alert alert-' . $alert['type'] . ' alert-dismissible fade show" role="alert">
                ' . $alert['message'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['alert']);
    }
}

// Fungsi untuk menghitung umur
function hitung_umur($tanggal_lahir) {
    $birthDate = new DateTime($tanggal_lahir);
    $today = new DateTime("today");
    $umur = $today->diff($birthDate)->y;
    return $umur;
}
?>
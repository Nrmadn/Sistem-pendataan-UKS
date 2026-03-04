<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_SESSION['user_id'];
    $username = clean_input($_POST['username']);
    $nama_lengkap = clean_input($_POST['nama_lengkap']);
    $email = clean_input($_POST['email']);
    $no_telp = clean_input($_POST['no_telp']);
    
    // Get data lama
    $query_old = "SELECT * FROM tbl_user WHERE id_user = $id_user";
    $result_old = mysqli_query($conn, $query_old);
    $data_old = mysqli_fetch_assoc($result_old);
    $foto = $data_old['foto'];
    
    // Cek username sudah ada atau belum (kecuali username sendiri)
    $check_username = "SELECT * FROM tbl_user WHERE username = '" . escape($conn, $username) . "' AND id_user != $id_user";
    $result_check = mysqli_query($conn, $check_username);
    
    if (mysqli_num_rows($result_check) > 0) {
        set_alert('danger', 'Username sudah digunakan oleh user lain!');
        header("Location: index.php");
        exit();
    }
    
    // Handle upload foto jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $upload_result = upload_foto($_FILES['foto'], 'uploads/users/');
        if ($upload_result['success']) {
            // Hapus foto lama
            delete_foto($data_old['foto'], 'uploads/users/');
            $foto = $upload_result['filename'];
        } else {
            set_alert('warning', $upload_result['message']);
        }
    }
    
    // Update data
    $query = "UPDATE tbl_user SET 
              username = '" . escape($conn, $username) . "',
              nama_lengkap = '" . escape($conn, $nama_lengkap) . "',
              email = '" . escape($conn, $email) . "',
              no_telp = '" . escape($conn, $no_telp) . "',
              foto = '" . escape($conn, $foto) . "'
              WHERE id_user = $id_user";
    
    if (mysqli_query($conn, $query)) {
        // Update session
        $_SESSION['username'] = $username;
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        $_SESSION['foto'] = $foto;
        
        set_alert('success', 'Profil berhasil diupdate!');
    } else {
        set_alert('danger', 'Gagal mengupdate profil: ' . mysqli_error($conn));
    }
}

header("Location: index.php");
exit();
?>
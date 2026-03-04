<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

// Get ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get data siswa untuk hapus foto
$query = "SELECT foto FROM tbl_siswa WHERE id_siswa = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    
    // Delete data
    $query_delete = "DELETE FROM tbl_siswa WHERE id_siswa = $id";
    
    if (mysqli_query($conn, $query_delete)) {
        // Hapus foto jika ada
        delete_foto($data['foto'], 'uploads/siswa/');
        
        set_alert('success', 'Data siswa berhasil dihapus!');
    } else {
        set_alert('danger', 'Gagal menghapus data: ' . mysqli_error($conn));
    }
} else {
    set_alert('danger', 'Data siswa tidak ditemukan!');
}

header("Location: index.php");
exit();
?>
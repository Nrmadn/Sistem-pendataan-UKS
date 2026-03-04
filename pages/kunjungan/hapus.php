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

// Get obat yang digunakan untuk kembalikan stok
$query_obat = "SELECT id_obat, jumlah FROM tbl_penggunaan_obat WHERE id_kunjungan = $id";
$result_obat = mysqli_query($conn, $query_obat);

// Kembalikan stok obat
while ($row = mysqli_fetch_assoc($result_obat)) {
    $id_obat = $row['id_obat'];
    $jumlah = $row['jumlah'];
    
    // Update stok obat (kembalikan)
    $query_update_stok = "UPDATE tbl_obat SET stok = stok + $jumlah WHERE id_obat = $id_obat";
    mysqli_query($conn, $query_update_stok);
}

// Hapus penggunaan obat (akan otomatis terhapus karena ON DELETE CASCADE)
// Hapus kunjungan
$query_delete = "DELETE FROM tbl_kunjungan WHERE id_kunjungan = $id";

if (mysqli_query($conn, $query_delete)) {
    set_alert('success', 'Data kunjungan berhasil dihapus dan stok obat dikembalikan!');
} else {
    set_alert('danger', 'Gagal menghapus data: ' . mysqli_error($conn));
}

header("Location: index.php");
exit();
?>
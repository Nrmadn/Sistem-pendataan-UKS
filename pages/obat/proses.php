<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

if (!isset($_POST['action']) && !isset($_GET['action'])) {
    header("Location: index.php");
    exit();
}

$action = $_POST['action'] ?? $_GET['action'];

// INSERT - Tambah Obat Baru
if ($action == 'insert') {
    $nama_obat = clean_input($_POST['nama_obat']);
    $jenis_obat = clean_input($_POST['jenis_obat']);
    $satuan = clean_input($_POST['satuan']);
    $stok = intval($_POST['stok']);
    $stok_minimal = intval($_POST['stok_minimal']);
    $keterangan = clean_input($_POST['keterangan']);
    
    $query = "INSERT INTO tbl_obat (nama_obat, jenis_obat, satuan, stok, stok_minimal, keterangan) 
              VALUES ('" . escape($conn, $nama_obat) . "', 
                      '" . escape($conn, $jenis_obat) . "', 
                      '" . escape($conn, $satuan) . "', 
                      $stok, 
                      $stok_minimal, 
                      '" . escape($conn, $keterangan) . "')";
    
    if (mysqli_query($conn, $query)) {
        set_alert('success', 'Data obat berhasil ditambahkan!');
    } else {
        set_alert('danger', 'Gagal menambahkan data: ' . mysqli_error($conn));
    }
    
    header("Location: index.php");
    exit();
}

// UPDATE - Edit Obat
elseif ($action == 'update') {
    $id_obat = intval($_POST['id_obat']);
    $nama_obat = clean_input($_POST['nama_obat']);
    $jenis_obat = clean_input($_POST['jenis_obat']);
    $satuan = clean_input($_POST['satuan']);
    $stok = intval($_POST['stok']);
    $stok_minimal = intval($_POST['stok_minimal']);
    $keterangan = clean_input($_POST['keterangan']);
    
    $query = "UPDATE tbl_obat SET 
              nama_obat = '" . escape($conn, $nama_obat) . "',
              jenis_obat = '" . escape($conn, $jenis_obat) . "',
              satuan = '" . escape($conn, $satuan) . "',
              stok = $stok,
              stok_minimal = $stok_minimal,
              keterangan = '" . escape($conn, $keterangan) . "'
              WHERE id_obat = $id_obat";
    
    if (mysqli_query($conn, $query)) {
        set_alert('success', 'Data obat berhasil diupdate!');
    } else {
        set_alert('danger', 'Gagal mengupdate data: ' . mysqli_error($conn));
    }
    
    header("Location: index.php");
    exit();
}

// DELETE - Hapus Obat
elseif ($action == 'delete') {
    $id = intval($_GET['id']);
    
    $query = "DELETE FROM tbl_obat WHERE id_obat = $id";
    
    if (mysqli_query($conn, $query)) {
        set_alert('success', 'Data obat berhasil dihapus!');
    } else {
        set_alert('danger', 'Gagal menghapus data: ' . mysqli_error($conn));
    }
    
    header("Location: index.php");
    exit();
}

// TAMBAH STOK
elseif ($action == 'tambah_stok') {
    $id_obat = intval($_POST['id_obat']);
    $jumlah = intval($_POST['jumlah']);
    $tanggal_masuk = clean_input($_POST['tanggal_masuk']);
    $sumber = clean_input($_POST['sumber']);
    $keterangan = clean_input($_POST['keterangan']);
    $id_petugas = $_SESSION['user_id'];
    
    // Insert ke tbl_stok_masuk
    $query_stok_masuk = "INSERT INTO tbl_stok_masuk (id_obat, jumlah, tanggal_masuk, sumber, keterangan, id_petugas) 
                         VALUES ($id_obat, $jumlah, '" . escape($conn, $tanggal_masuk) . "', 
                                 '" . escape($conn, $sumber) . "', '" . escape($conn, $keterangan) . "', $id_petugas)";
    
    if (mysqli_query($conn, $query_stok_masuk)) {
        // Update stok obat
        $query_update_stok = "UPDATE tbl_obat SET stok = stok + $jumlah WHERE id_obat = $id_obat";
        mysqli_query($conn, $query_update_stok);
        
        set_alert('success', 'Stok obat berhasil ditambahkan!');
    } else {
        set_alert('danger', 'Gagal menambahkan stok: ' . mysqli_error($conn));
    }
    
    header("Location: stok.php");
    exit();
}

else {
    header("Location: index.php");
    exit();
}
?>
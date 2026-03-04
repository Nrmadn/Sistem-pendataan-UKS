<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

if (!isset($_POST['action'])) {
    header("Location: index.php");
    exit();
}

$action = $_POST['action'];

// INSERT - Tambah Kunjungan
if ($action == 'insert') {
    // Data kunjungan
    $id_siswa = intval($_POST['id_siswa']);
    $id_petugas = $_SESSION['user_id'];
    $tanggal_kunjungan = clean_input($_POST['tanggal_kunjungan']);
    $keluhan = clean_input($_POST['keluhan']);
    $diagnosa = clean_input($_POST['diagnosa']);
    $tindakan = clean_input($_POST['tindakan']);
    $suhu_tubuh = !empty($_POST['suhu_tubuh']) ? floatval($_POST['suhu_tubuh']) : null;
    $tekanan_darah = clean_input($_POST['tekanan_darah']);
    $status_kunjungan = clean_input($_POST['status_kunjungan']);
    $keterangan = clean_input($_POST['keterangan']);
    
    // Insert kunjungan
    $query = "INSERT INTO tbl_kunjungan 
              (id_siswa, id_petugas, tanggal_kunjungan, keluhan, diagnosa, tindakan, 
               suhu_tubuh, tekanan_darah, status_kunjungan, keterangan) 
              VALUES 
              ($id_siswa, $id_petugas, '" . escape($conn, $tanggal_kunjungan) . "', 
               '" . escape($conn, $keluhan) . "', '" . escape($conn, $diagnosa) . "', 
               '" . escape($conn, $tindakan) . "', " . ($suhu_tubuh ? $suhu_tubuh : 'NULL') . ", 
               '" . escape($conn, $tekanan_darah) . "', '" . escape($conn, $status_kunjungan) . "', 
               '" . escape($conn, $keterangan) . "')";
    
    if (mysqli_query($conn, $query)) {
        $id_kunjungan = mysqli_insert_id($conn);
        
        // Proses obat yang diberikan
        if (isset($_POST['obat']) && is_array($_POST['obat'])) {
            $obat_list = $_POST['obat'];
            $jumlah_list = $_POST['jumlah_obat'];
            
            for ($i = 0; $i < count($obat_list); $i++) {
                if (!empty($obat_list[$i]) && !empty($jumlah_list[$i])) {
                    $id_obat = intval($obat_list[$i]);
                    $jumlah = intval($jumlah_list[$i]);
                    
                    // Cek stok obat
                    $check_stok = "SELECT stok FROM tbl_obat WHERE id_obat = $id_obat";
                    $result_stok = mysqli_query($conn, $check_stok);
                    $stok_data = mysqli_fetch_assoc($result_stok);
                    
                    if ($stok_data['stok'] >= $jumlah) {
                        // Insert penggunaan obat
                        $query_obat = "INSERT INTO tbl_penggunaan_obat (id_kunjungan, id_obat, jumlah) 
                                       VALUES ($id_kunjungan, $id_obat, $jumlah)";
                        mysqli_query($conn, $query_obat);
                        
                        // Update stok obat
                        $query_update_stok = "UPDATE tbl_obat SET stok = stok - $jumlah WHERE id_obat = $id_obat";
                        mysqli_query($conn, $query_update_stok);
                    }
                }
            }
        }
        
        set_alert('success', 'Data kunjungan berhasil ditambahkan!');
        header("Location: detail.php?id=" . $id_kunjungan);
        exit();
    } else {
        set_alert('danger', 'Gagal menambahkan data: ' . mysqli_error($conn));
        header("Location: tambah.php");
        exit();
    }
}

// UPDATE - Edit Kunjungan
elseif ($action == 'update') {
    $id_kunjungan = intval($_POST['id_kunjungan']);
    $id_siswa = intval($_POST['id_siswa']);
    $id_petugas = $_SESSION['user_id'];
    $tanggal_kunjungan = clean_input($_POST['tanggal_kunjungan']);
    $keluhan = clean_input($_POST['keluhan']);
    $diagnosa = clean_input($_POST['diagnosa']);
    $tindakan = clean_input($_POST['tindakan']);
    $suhu_tubuh = !empty($_POST['suhu_tubuh']) ? floatval($_POST['suhu_tubuh']) : null;
    $tekanan_darah = clean_input($_POST['tekanan_darah']);
    $status_kunjungan = clean_input($_POST['status_kunjungan']);
    $keterangan = clean_input($_POST['keterangan']);
    
    // Update kunjungan
    $query = "UPDATE tbl_kunjungan SET 
              tanggal_kunjungan = '" . escape($conn, $tanggal_kunjungan) . "',
              keluhan = '" . escape($conn, $keluhan) . "',
              diagnosa = '" . escape($conn, $diagnosa) . "',
              tindakan = '" . escape($conn, $tindakan) . "',
              suhu_tubuh = " . ($suhu_tubuh ? $suhu_tubuh : 'NULL') . ",
              tekanan_darah = '" . escape($conn, $tekanan_darah) . "',
              status_kunjungan = '" . escape($conn, $status_kunjungan) . "',
              keterangan = '" . escape($conn, $keterangan) . "'
              WHERE id_kunjungan = $id_kunjungan";
    
    if (mysqli_query($conn, $query)) {
        set_alert('success', 'Data kunjungan berhasil diupdate!');
        header("Location: detail.php?id=" . $id_kunjungan);
        exit();
    } else {
        set_alert('danger', 'Gagal mengupdate data: ' . mysqli_error($conn));
        header("Location: edit.php?id=" . $id_kunjungan);
        exit();
    }
}

else {
    header("Location: index.php");
    exit();
}
?>
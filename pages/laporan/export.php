<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

if (!isset($_GET['type'])) {
    die('Type not specified');
}

$type = $_GET['type'];

// Set header untuk Excel
header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("content-disposition: attachment;filename=Laporan_" . ucfirst($type) . "_" . date('YmdHis') . ".xls");

if ($type == 'kunjungan') {
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];
    
    $query = "SELECT k.*, s.nama_siswa, s.nis, s.kelas, u.nama_lengkap as petugas 
              FROM tbl_kunjungan k 
              JOIN tbl_siswa s ON k.id_siswa = s.id_siswa 
              JOIN tbl_user u ON k.id_petugas = u.id_user 
              WHERE DATE(k.tanggal_kunjungan) BETWEEN '$dari' AND '$sampai'
              ORDER BY k.tanggal_kunjungan DESC";
    $result = mysqli_query($conn, $query);
    ?>
    
    <table border="1">
        <thead>
            <tr>
                <th colspan="9" style="text-align: center; font-size: 16px;">
                    <strong>LAPORAN KUNJUNGAN UKS</strong><br>
                    Periode: <?php echo date('d/m/Y', strtotime($dari)); ?> s/d <?php echo date('d/m/Y', strtotime($sampai)); ?>
                </th>
            </tr>
            <tr>
                <th>No</th>
                <th>Tanggal/Waktu</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Keluhan</th>
                <th>Diagnosa</th>
                <th>Status</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)): 
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal_kunjungan'])); ?></td>
                    <td><?php echo $row['nis']; ?></td>
                    <td><?php echo $row['nama_siswa']; ?></td>
                    <td><?php echo $row['kelas']; ?></td>
                    <td><?php echo $row['keluhan']; ?></td>
                    <td><?php echo $row['diagnosa'] ?: '-'; ?></td>
                    <td><?php echo ucfirst($row['status_kunjungan']); ?></td>
                    <td><?php echo $row['petugas']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <?php
}

elseif ($type == 'obat') {
    $query = "SELECT * FROM tbl_obat ORDER BY nama_obat ASC";
    $result = mysqli_query($conn, $query);
    ?>
    
    <table border="1">
        <thead>
            <tr>
                <th colspan="7" style="text-align: center; font-size: 16px;">
                    <strong>LAPORAN STOK OBAT UKS</strong><br>
                    Per Tanggal: <?php echo date('d/m/Y'); ?>
                </th>
            </tr>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Jenis</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Stok Minimal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)): 
                $status = '';
                if ($row['stok'] == 0) {
                    $status = 'Habis';
                } elseif ($row['stok'] <= $row['stok_minimal']) {
                    $status = 'Menipis';
                } else {
                    $status = 'Aman';
                }
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['nama_obat']; ?></td>
                    <td><?php echo $row['jenis_obat'] ?: '-'; ?></td>
                    <td><?php echo ucfirst($row['satuan']); ?></td>
                    <td style="text-align: center;"><?php echo $row['stok']; ?></td>
                    <td style="text-align: center;"><?php echo $row['stok_minimal']; ?></td>
                    <td><?php echo $status; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <?php
}

elseif ($type == 'penyakit') {
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];
    
    $query = "SELECT diagnosa, COUNT(*) as jumlah 
              FROM tbl_kunjungan 
              WHERE diagnosa IS NOT NULL 
              AND diagnosa != ''
              AND DATE(tanggal_kunjungan) BETWEEN '$dari' AND '$sampai'
              GROUP BY diagnosa 
              ORDER BY jumlah DESC";
    $result = mysqli_query($conn, $query);
    
    $query_total = "SELECT COUNT(*) as total FROM tbl_kunjungan 
                    WHERE DATE(tanggal_kunjungan) BETWEEN '$dari' AND '$sampai'";
    $total_kunjungan = mysqli_fetch_assoc(mysqli_query($conn, $query_total))['total'];
    ?>
    
    <table border="1">
        <thead>
            <tr>
                <th colspan="4" style="text-align: center; font-size: 16px;">
                    <strong>LAPORAN PENYAKIT/DIAGNOSA UKS</strong><br>
                    Periode: <?php echo date('d/m/Y', strtotime($dari)); ?> s/d <?php echo date('d/m/Y', strtotime($sampai)); ?>
                </th>
            </tr>
            <tr>
                <th>No</th>
                <th>Diagnosa/Penyakit</th>
                <th>Jumlah Kasus</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)): 
                $persentase = ($total_kunjungan > 0) ? 
                             round(($row['jumlah'] / $total_kunjungan) * 100, 1) : 0;
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row['diagnosa']; ?></td>
                    <td style="text-align: center;"><?php echo $row['jumlah']; ?></td>
                    <td style="text-align: center;"><?php echo $persentase; ?>%</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Total Kunjungan</th>
                <th style="text-align: center;"><?php echo $total_kunjungan; ?></th>
                <th style="text-align: center;">100%</th>
            </tr>
        </tfoot>
    </table>
    
    <?php
}
?>
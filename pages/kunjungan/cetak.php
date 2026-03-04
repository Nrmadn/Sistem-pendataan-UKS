<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login (tapi tidak redirect karena ini halaman cetak)
init_session();

// Get ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// Get data kunjungan
$query = "SELECT k.*, s.nama_siswa, s.nis, s.kelas, s.jenis_kelamin, s.tanggal_lahir, 
          s.alamat, s.no_telp_ortu, u.nama_lengkap as petugas 
          FROM tbl_kunjungan k 
          JOIN tbl_siswa s ON k.id_siswa = s.id_siswa 
          JOIN tbl_user u ON k.id_petugas = u.id_user 
          WHERE k.id_kunjungan = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die('Data tidak ditemukan!');
}

$data = mysqli_fetch_assoc($result);

// Get obat yang digunakan
$query_obat = "SELECT po.*, o.nama_obat, o.satuan 
               FROM tbl_penggunaan_obat po 
               JOIN tbl_obat o ON po.id_obat = o.id_obat 
               WHERE po.id_kunjungan = $id";
$result_obat = mysqli_query($conn, $query_obat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekam Medis - <?php echo $data['nama_siswa']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h3 {
            margin: 0;
            font-weight: bold;
        }
        .kop-surat p {
            margin: 0;
        }
        table {
            width: 100%;
        }
        .table-data td {
            padding: 5px;
        }
        .signature {
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Button Print -->
        <div class="no-print mb-3">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Cetak
            </button>
            <button onclick="window.close()" class="btn btn-secondary">
                Tutup
            </button>
        </div>

        <!-- Kop Surat -->
        <div class="kop-surat">
            <h3>UKS SMP NEGERI JAMBESARI</h3>
            <p>Jl. Pendidikan No. 123, Jambesari</p>
            <p>Telp: (0251) 123456 | Email: uks@smpnjambesari.sch.id</p>
        </div>

        <h4 class="text-center mb-4"><u>REKAM MEDIS KUNJUNGAN</u></h4>

        <!-- Data Siswa -->
        <h6 class="mb-2"><strong>DATA SISWA</strong></h6>
        <table class="table-data mb-3">
            <tr>
                <td width="25%">NIS</td>
                <td width="2%">:</td>
                <td><?php echo $data['nis']; ?></td>
            </tr>
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><?php echo $data['nama_siswa']; ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td><?php echo $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>:</td>
                <td><?php echo $data['kelas']; ?></td>
            </tr>
            <tr>
                <td>Tanggal Lahir / Umur</td>
                <td>:</td>
                <td>
                    <?php 
                    if ($data['tanggal_lahir']) {
                        echo format_tanggal($data['tanggal_lahir']) . ' / ' . hitung_umur($data['tanggal_lahir']) . ' tahun';
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
            </tr>
        </table>

        <hr>

        <!-- Data Kunjungan -->
        <h6 class="mb-2"><strong>DATA KUNJUNGAN</strong></h6>
        <table class="table-data mb-3">
            <tr>
                <td width="25%">Tanggal/Waktu</td>
                <td width="2%">:</td>
                <td><?php echo format_datetime($data['tanggal_kunjungan']); ?></td>
            </tr>
            <tr>
                <td>Keluhan</td>
                <td>:</td>
                <td><?php echo nl2br($data['keluhan']); ?></td>
            </tr>
        </table>

        <h6 class="mb-2"><strong>PEMERIKSAAN FISIK</strong></h6>
        <table class="table-data mb-3">
            <tr>
                <td width="25%">Suhu Tubuh</td>
                <td width="2%">:</td>
                <td><?php echo $data['suhu_tubuh'] ? $data['suhu_tubuh'] . '°C' : '-'; ?></td>
            </tr>
            <tr>
                <td>Tekanan Darah</td>
                <td>:</td>
                <td><?php echo $data['tekanan_darah'] ?: '-'; ?></td>
            </tr>
        </table>

        <h6 class="mb-2"><strong>DIAGNOSA DAN TINDAKAN</strong></h6>
        <table class="table-data mb-3">
            <tr>
                <td width="25%">Diagnosa</td>
                <td width="2%">:</td>
                <td><?php echo $data['diagnosa'] ?: '-'; ?></td>
            </tr>
            <tr>
                <td>Tindakan</td>
                <td>:</td>
                <td><?php echo $data['tindakan'] ?: '-'; ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:</td>
                <td><?php echo ucfirst($data['status_kunjungan']); ?></td>
            </tr>
        </table>

        <?php if (mysqli_num_rows($result_obat) > 0): ?>
            <h6 class="mb-2"><strong>OBAT YANG DIBERIKAN</strong></h6>
            <table class="table table-bordered mb-3">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Obat</th>
                        <th width="20%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row_obat = mysqli_fetch_assoc($result_obat)): 
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo $row_obat['nama_obat']; ?></td>
                            <td><?php echo $row_obat['jumlah']; ?> <?php echo $row_obat['satuan']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if ($data['keterangan']): ?>
            <h6 class="mb-2"><strong>KETERANGAN</strong></h6>
            <p><?php echo nl2br($data['keterangan']); ?></p>
        <?php endif; ?>

        <!-- Tanda Tangan -->
        <div class="signature">
            <table width="100%">
                <tr>
                    <td width="50%"></td>
                    <td width="50%" class="text-center">
                        <p class="mb-0">Jambesari, <?php echo format_tanggal(date('Y-m-d')); ?></p>
                        <p class="mb-5">Petugas UKS,</p>
                        <br><br>
                        <p class="mb-0"><u><?php echo $data['petugas']; ?></u></p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
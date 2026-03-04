<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Cek login
require_login();

$page_title = 'Laporan';

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-chart-bar"></i> Laporan</h1>
        <p class="text-muted mb-0">Berbagai jenis laporan UKS</p>
    </div>

    <div class="row">
        <!-- Laporan Kunjungan -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-notes-medical fa-4x text-primary"></i>
                    </div>
                    <h5 class="card-title">Laporan Kunjungan</h5>
                    <p class="card-text">Laporan data kunjungan siswa ke UKS berdasarkan periode tertentu</p>
                    <a href="kunjungan.php" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Obat -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-pills fa-4x text-success"></i>
                    </div>
                    <h5 class="card-title">Laporan Obat</h5>
                    <p class="card-text">Laporan stok obat, penggunaan obat, dan stok masuk</p>
                    <a href="obat.php" class="btn btn-success">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Penyakit -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-viruses fa-4x text-danger"></i>
                    </div>
                    <h5 class="card-title">Laporan Penyakit</h5>
                    <p class="card-text">Statistik dan grafik penyakit yang paling sering terjadi</p>
                    <a href="penyakit.php" class="btn btn-danger">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Info -->
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        <strong>Info:</strong> Semua laporan dapat diexport ke format Excel untuk pengolahan lebih lanjut.
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="../dashboard/index.php">
            <i class="fas fa-clinic-medical"></i> UKS Jambesari
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../dashboard/index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../kunjungan/index.php">
                        <i class="fas fa-notes-medical"></i> Kunjungan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../siswa/index.php">
                        <i class="fas fa-users"></i> Data Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../obat/index.php">
                        <i class="fas fa-pills"></i> Data Obat
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-chart-bar"></i> Laporan
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../laporan/kunjungan.php">Laporan Kunjungan</a></li>
                        <li><a class="dropdown-item" href="../laporan/obat.php">Laporan Obat</a></li>
                        <li><a class="dropdown-item" href="../laporan/penyakit.php">Laporan Penyakit</a></li>
                    </ul>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo $_SESSION['nama_lengkap']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="../profil/index.php">
                            <i class="fas fa-user"></i> Profil
                        </a></li>
                        <li><a class="dropdown-item" href="../profil/password.php">
                            <i class="fas fa-key"></i> Ubah Password
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../../logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
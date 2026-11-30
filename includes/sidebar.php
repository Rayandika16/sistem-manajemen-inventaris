<?php
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Guest';
?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading text-center">
                        <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Logo" class="img-fluid mb-2" style="max-width: 60px;">
                        <div class="font-weight-bold" style="font-size: 16px;">Masuk sebagai :
                            <span class="text-uppercase" style="color: #28a745;">
                                <?= htmlspecialchars(ucfirst($role)) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Dashboard -->
                    <a class="nav-link" href="?page=home">
                        <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                        Dashboard
                    </a>

                    <?php if (in_array($role, ['admin', 'head'])): ?>
                    <!-- Menu Master Data -->
                    <div class="sb-sidenav-menu-heading">Master</div>
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fas fa-database"></i></div>
                        Data
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="?page=databarang">Data Barang</a>
                            <a class="nav-link" href="?page=jenisbarang">Jenis Barang</a>
                            <a class="nav-link" href="?page=satuan">Satuan</a>
                            <a class="nav-link" href="?page=supplier">Data Supplier</a>
                            <?php if ($role === 'admin'): ?>
                            <a class="nav-link" href="?page=user">Data Pengguna</a>
                            <?php endif; ?>
                        </nav>
                    </div>
                    <?php endif; ?>

                    <?php if (in_array($role, ['admin', 'staff'])): ?>
                    <!-- Transaksi -->
                    <div class="sb-sidenav-menu-heading">Transaksi</div>
                    <a class="nav-link" href="?page=barangmasuk">
                        <div class="sb-nav-link-icon"><i class="fas fa-arrow-down"></i></div>
                        Barang Masuk
                    </a>
                    <a class="nav-link" href="?page=barangkeluar">
                        <div class="sb-nav-link-icon"><i class="fas fa-arrow-up"></i></div>
                        Barang Keluar
                    </a>
                    <?php endif; ?>

                    <?php if (in_array($role, ['admin', 'head'])): ?>
                    <!-- Notifikasi / Permintaan -->
                    <div class="sb-sidenav-menu-heading">Notifikasi</div>
                    <a class="nav-link" href="?page=inboxmasuk">
                        <div class="sb-nav-link-icon"><i class="fas fa-arrow-down"></i></div>
                        Permintaan Barang Masuk
                    </a>
                    <a class="nav-link" href="?page=inboxkeluar">
                        <div class="sb-nav-link-icon"><i class="fas fa-arrow-up"></i></div>
                        Permintaan Barang Keluar
                    </a>
                    <?php endif; ?>

                    <!-- Laporan untuk semua role -->
                    <div class="sb-sidenav-menu-heading">Laporan</div>
                    <a class="nav-link" href="?page=laporan_barangmasuk">
                        <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                        Laporan Barang Masuk
                    </a>
                    <a class="nav-link" href="?page=laporan_barangkeluar">
                        <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                        Laporan Barang Keluar
                    </a>
                    <a class="nav-link" href="?page=laporan_stok">
                        <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                        Laporan Stok
                    </a>

                </div>
            </div>
            <!-- Tombol Logout -->
            <div class="sb-sidenav-footer bg-light text-center">
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-danger w-100">Logout</a>
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main>

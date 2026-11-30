<?php
require '../koneksi.php';
require '../auth.php'; // Cek login
require '../auth_role.php';
require_role(['owner']); // hanya admin yang bisa akses
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Inventori HAC</title>
    <link href="../assets/css/styles.css" rel="stylesheet" />
    <link href="../assets/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <script src="../assets/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-light bg-light">
        <a class="navbar-brand" href="?page=home">Hamparan Artha Citra</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
        <!-- Navbar Search-->

    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <!-- Menampilkan user yang sedang login -->
                        <div class="sb-sidenav-menu-heading text-center">
                            <!-- Menambahkan Logo di atas Teks -->
                            <img src="../assets/img/logo.png" alt="Logo" class="img-fluid mb-2" style="max-width: 60px;">

                            <?php
                            // Mengambil role pengguna dari session
                            $role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Tidak di Kenal'; // Default "Guest" jika tidak ada session
                            ?>

                            <div class="font-weight-bold" style="font-size: 16px;">Masuk sebagai :
                                <span class="text-uppercase" style="color: #28a745;">
                                    <?php echo ucfirst($role); // Menampilkan role dengan huruf pertama kapital 
                                    ?>
                                </span>
                            </div>

                        </div>

                        <!-- Menu utama -->
                        <a class="nav-link" href="?page=home">
                            <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                            Dashboard
                        </a>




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
                <!-- Footer dengan tombol Logout -->
                <div class="sb-sidenav-footer bg-light text-center">
                    <a href="../logout.php" class="btn btn-danger w-100">Logout</a>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <!-- Content -->

                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : '';
                if (isset($_GET['aksi'])) {
                    $aksi = $_GET['aksi'];
                } else {
                    $aksi = ""; // atau tindakan lain jika key tidak ada
                }

                if ($page == "") {
                    include "home.php";
                }
                if ($page == "home") {
                    include "home.php";
                }



                if ($page == "laporan_barangmasuk") {
                    if ($aksi == "") {
                        include "page/laporan/laporan_barangmasuk.php";
                    }
                }

                if ($page == "laporan_barangkeluar") {
                    if ($aksi == "") {
                        include "page/laporan/laporan_barangkeluar.php";
                    }
                }

                if ($page == "laporan_stok") {
                    if ($aksi == "") {
                        include "page/laporan/laporan_stok.php";
                    }
                }

                if ($page == "inboxmasuk") {
                    if ($aksi == "") {
                        include "page/inboxmasuk/pesanmasuk.php";
                    }
                }

                if ($page == "inboxkeluar") {
                    if ($aksi == "") {
                        include "page/inboxkeluar/pesanmasuk.php";
                    }
                }

                ?>

            </main>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid text-center">
                    <div class="small">
                        © 2025 All rights reserved | Hamparan Artha Citra
                    </div>
                </div>
            </footer>

        </div>
    </div>
    <script src="../assets/js/jquery-3.5.1.slim.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/scripts.js"></script>
    <script src="../assets/js/jquery.dataTables.min.js"></script>
    <script src="../assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="../assets/js/datatables-init.js"></script>
</body>

</html>
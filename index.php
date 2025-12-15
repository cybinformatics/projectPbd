<?php
include 'function.php';

$sql = "SELECT * FROM vw_recent_activity LIMIT 20";
$result = $koneksi->query($sql);
$sum = $koneksi->query("SELECT * FROM vw_dashboard")->fetch_assoc();
?>;

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard - Store Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">db Store</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Menu</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-clipboard"></i></div>
                                Dashboard
                                
                            <a class="nav-link" href="master/barang.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                Barang

                            <a class="nav-link" href="master/vendor.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tag"></i></div>
                                Vendor
                            
                            <a class="nav-link" href="master/satuan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Satuan

                            <a class="nav-link" href="master/satuan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Margin Penjualan
                            </a>

                            <div class="sb-sidenav-menu-heading">TRANSAKSI</div>
                            <a class="nav-link" href="transaksi/pengadaan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                                Pengadaan
                            </a>
                            <a class="nav-link" href="transaksi/penerimaan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-inbox"></i></div>
                                Penerimaan
                            </a>
                            <a class="nav-link" href="transaksi/penjualan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                                Penjualan
                            </a>
                            <a class="nav-link active" href="transaksi/retur.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-undo"></i></div>
                                Retur
                            </a>
                            <a class="nav-link" href="transaksi/kartu_stok.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                                Kartu Stok
                            </a>

                            <div class="sb-sidenav-menu-heading">Other</div>
                                <a class="nav-link" href="roleuser.php">
                                <div class="sb-nav-link-icon"></div>
                                Role User
                                <a class="nav-link" href="logout.php">
                                <div class="sb-nav-link-icon"></div>
                                Logout
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="login.php">Login</a>
                                            <a class="nav-link" href="register.php">Register</a>
                                            <a class="nav-link" href="password.php">Forgot Password</a>
                                        </nav>
                                    </div>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Admin
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Selamat Datang!</li>
                        </ol>
                        <div class="row">

                            <!-- total Penerimaan -->
                            <div class="col-md-4">
                                <div class="card bg-success text-white mb-4" 
                                    style="cursor:pointer;" 
                                    data-toggle="modal" data-target="#modalPenerimaan">
                                    <div class="card-body text-center">
                                        Total Penerimaan Hari Ini
                                        <div style="font-size:28px; font-weight:bold;">
                                            <?= $sum['total_penerimaan'] ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Total Penjualan -->
                            <div class="col-md-4">
                                <div class="card bg-danger text-white mb-4" 
                                    style="cursor:pointer;" 
                                    data-toggle="modal" data-target="#modalPenjualan">
                                    <div class="card-body text-center">
                                        Total Penjualan Hari Ini
                                        <div style="font-size:28px; font-weight:bold;">
                                            <?= $sum['total_penjualan'] ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Total Retur -->
                            <div class="col-md-4">
                                <div class="card bg-warning text-white mb-4"
                                    style="cursor:pointer;"
                                    data-toggle="modal" data-target="#modalRetur">
                                    <div class="card-body text-center">
                                        Total Retur Hari Ini
                                        <div style="font-size:28px; font-weight:bold;">
                                            <?= $sum['total_retur'] ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--modal-->
                        <div class="modal fade" id="modalPenerimaan" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Penerimaan Hari Ini</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                <thead>
                                    <tr>
                                    <th>Waktu</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                $q = $koneksi->query("
                                    SELECT ks.created_at, b.nama AS barang, ks.masuk
                                    FROM kartu_stok ks
                                    JOIN barang b ON b.idbarang = ks.idbarang
                                    WHERE ks.jenis_transaksi = 'R'
                                    AND DATE(ks.created_at) = CURDATE()
                                ");
                                while($r = $q->fetch_assoc()):
                                ?>
                                    <tr>
                                    <td><?= $r['created_at'] ?></td>
                                    <td><?= $r['barang'] ?></td>
                                    <td><?= $r['masuk'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="modal fade" id="modalPenerimaan" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Penerimaan Hari Ini</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                <thead>
                                    <tr>
                                    <th>Waktu</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                $q = $koneksi->query("
                                    SELECT ks.created_at, b.nama AS barang, ks.masuk
                                    FROM kartu_stok ks
                                    JOIN barang b ON b.idbarang = ks.idbarang
                                    WHERE ks.jenis_transaksi = 'R'
                                    AND DATE(ks.created_at) = CURDATE()
                                ");
                                while($r = $q->fetch_assoc()):
                                ?>
                                    <tr>
                                    <td><?= $r['created_at'] ?></td>
                                    <td><?= $r['barang'] ?></td>
                                    <td><?= $r['masuk'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="modal fade" id="modalPenjualan" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detail Penjualan Hari Ini</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered">
                                <thead>
                                    <tr>
                                    <th>Waktu</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                $q = $koneksi->query("
                                    SELECT ks.created_at, b.nama AS barang, ks.keluar
                                    FROM kartu_stok ks
                                    JOIN barang b ON b.idbarang = ks.idbarang
                                    WHERE ks.jenis_transaksi = 'J'
                                    AND DATE(ks.created_at) = CURDATE()
                                ");
                                while($r = $q->fetch_assoc()):
                                ?>
                                    <tr>
                                    <td><?= $r['created_at'] ?></td>
                                    <td><?= $r['barang'] ?></td>
                                    <td><?= $r['keluar'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Recent Activity
                        </div>
                        <div class="card-body">
                                <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Barang</th>
                                        <th>Jenis</th>
                                        <th>Masuk</th>
                                        <th>Keluar</th>
                                        <th>Stok Akhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()) : ?>
                                        <?php
                                            if ($row['jenis_transaksi'] == 'R') {
                                                $warna = "table-success";
                                                $jenis = "Penerimaan (Masuk)";
                                            } elseif ($row['jenis_transaksi'] == 'J') {
                                                $warna = "table-danger";
                                                $jenis = "Penjualan (Keluar)";
                                            } else {
                                                $warna = "table-warning";
                                                $jenis = "Retur (Keluar)";
                                            }
                                        ?>

                                        <tr class="<?= $warna ?>">
                                            <td><?= $row['created_at'] ?></td>
                                            <td><?= $row['nama_barang'] ?></td>
                                            <td><?= $jenis ?></td>
                                            <td><?= $row['masuk'] ?></td>
                                            <td><?= $row['keluar'] ?></td>
                                            <td><?= $row['stok_akhir'] ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; db store 2025</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>

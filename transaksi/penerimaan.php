<?php
session_start();
include '../function.php';

$iduser = isset($_SESSION['iduser']) ? $_SESSION['iduser'] : 1;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';

$query = "
    SELECT pr.*, p.idpengadaan, v.nama_vendor, u.username
    FROM penerimaan pr
    LEFT JOIN pengadaan p ON p.idpengadaan = pr.idpengadaan
    LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
    LEFT JOIN user u ON u.iduser = pr.iduser
    WHERE 1=1
";

if (!empty($search)) {
    $searchSafe = $koneksi->real_escape_string($search);
    $query .= " AND (v.nama_vendor LIKE '%$searchSafe%' OR u.username LIKE '%$searchSafe%')";
}

if (!empty($filterStatus)) {
    $statusSafe = $koneksi->real_escape_string($filterStatus);
    $query .= " AND pr.status = '$statusSafe'";
}

$query .= " ORDER BY pr.idpenerimaan DESC";
$data = $koneksi->query($query);

// Proses Tambah
if(isset($_POST['tambah'])) {
    $idpengadaan = $_POST['idpengadaan'];
    
    $insert = $koneksi->query("INSERT INTO penerimaan (idpengadaan, iduser, status) 
                               VALUES ('$idpengadaan', '$iduser', 'in process')");
    
    if($insert) {
        $idpenerimaan = $koneksi->insert_id;
        echo "<script>alert('Penerimaan berhasil dibuat'); window.location='detail_penerimaan.php?id=$idpenerimaan';</script>";
    }
}

// Proses Hapus
if(isset($_GET['hapus'])) {
    $idpenerimaan = $_GET['hapus'];
    
    // Hapus detail dulu
    $koneksi->query("DELETE FROM detail_penerimaan WHERE idpenerimaan='$idpenerimaan'");
    // Hapus header
    $delete = $koneksi->query("DELETE FROM penerimaan WHERE idpenerimaan='$idpenerimaan'");
    
    if($delete) {
        echo "<script>alert('Penerimaan berhasil dihapus'); window.location='penerimaan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Penerimaan - db Store </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/projectpbd/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="../index.php">db Store</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
    
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">MENU</div>
                        <a class="nav-link" href="../index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link" href="../master/barang.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                            Barang
                        </a>
                        <a class="nav-link" href="../master/vendor.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tag"></i></div>
                            Vendor
                        </a>
                        <a class="nav-link" href="../master/satuan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Satuan
                        </a>
                        <a class="nav-link" href="../master/margin.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-percent"></i></div>
                            Margin Penjualan
                        </a>
                        
                        <div class="sb-sidenav-menu-heading">TRANSAKSI</div>
                        <a class="nav-link" href="pengadaan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Pengadaan
                        </a>
                        <a class="nav-link" href="penerimaan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-inbox"></i></div>
                            Penerimaan
                        </a>
                        <a class="nav-link" href="penjualan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                            Penjualan
                        </a>
                        <a class="nav-link active" href="retur.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-undo"></i></div>
                            Retur
                        </a>
                        <a class="nav-link" href="kartu_stok.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                            Kartu Stok
                        </a>
                        <div class="sb-sidenav-menu-heading">OTHER</div>
                        <a class="nav-link" href="../logout.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                            Logout
                        </a>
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
                    <h1 class="mt-4">Penerimaan</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Daftar penerimaan barang dari pengadaan!</li>
                    </ol>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPenerimaan">
                                    <i class="fas fa-plus"></i> Buat Penerimaan
                                </button>

                                <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
                                    <input 
                                        type="text" 
                                        name="search" 
                                        class="form-control form-control-sm" 
                                        placeholder="Cari vendor / user..." 
                                        value="<?= htmlspecialchars($search) ?>"
                                        style="min-width: 180px;"
                                    >

                                    <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                        <option value="">Semua Status</option>
                                        <option value="in process" <?= $filterStatus == 'in process' ? 'selected' : '' ?>>In Process</option>
                                        <option value="selesai" <?= $filterStatus == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                        <option value="batal" <?= $filterStatus == 'batal' ? 'selected' : '' ?>>Batal</option>
                                    </select>

                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    
                                    <?php if($search || $filterStatus): ?>
                                    <a href="penerimaan.php" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-redo"></i> Reset
                                    </a>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Tanggal</th>
                                            <th>ID Pengadaan</th>
                                            <th>Vendor</th>
                                            <th>User</th>
                                            <th>Status</th>
                                            <th style="width: 150px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if($data && $data->num_rows > 0):
                                            while($d = $data->fetch_assoc()): 
                                        ?>
                                        <tr>
                                            <td><?= $d['idpenerimaan'] ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($d['created_at'])) ?></td>
                                            <td><span class="badge bg-primary">#<?= $d['idpengadaan'] ?></span></td>
                                            <td><?= $d['nama_vendor'] ?></td>
                                            <td><?= $d['username'] ?></td>
                                            <td>
                                                <?php
                                                $badgeClass = 'secondary';
                                                if($d['status'] == 'in process') $badgeClass = 'warning';
                                                elseif($d['status'] == 'selesai') $badgeClass = 'success';
                                                elseif($d['status'] == 'batal') $badgeClass = 'danger';
                                                ?>
                                                <span class="badge bg-<?= $badgeClass ?>">
                                                    <?= ucfirst($d['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="detail_penerimaan.php?id=<?= $d['idpenerimaan'] ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="?hapus=<?= $d['idpenerimaan'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus penerimaan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        else: 
                                        ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data penerimaan</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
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

    <!-- Modal Tambah Penerimaan -->
    <div class="modal fade" id="modalTambahPenerimaan">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Buat Penerimaan Baru</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Pilih Pengadaan</label>
                            <select name="idpengadaan" class="form-control" required>
                                <option value="">-- Pilih Pengadaan --</option>
                                <?php
                                $pengadaans = $koneksi->query("
                                    SELECT p.*, v.nama_vendor 
                                    FROM pengadaan p
                                    LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
                                    WHERE p.status IN ('in process', 'sebagian')
                                    ORDER BY p.idpengadaan DESC
                                ");
                                while ($p = $pengadaans->fetch_assoc()):
                                ?>
                                    <option value="<?= $p['idpengadaan'] ?>">
                                        #<?= $p['idpengadaan'] ?> - <?= $p['nama_vendor'] ?> (Rp <?= number_format($p['total_nilai'], 0, ',', '.') ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Setelah membuat penerimaan, Anda akan diarahkan ke halaman detail untuk mencatat barang yang diterima.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button name="tambah" class="btn btn-primary">Buat Penerimaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/projectpbd/js/scripts.js"></script>
</body>
</html>
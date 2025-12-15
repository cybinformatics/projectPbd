<?php
session_start();
include '../function.php';

$iduser = isset($_SESSION['iduser']) ? $_SESSION['iduser'] : 1;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';
$filterVendor = isset($_GET['vendor']) ? $_GET['vendor'] : '';

$query = "
    SELECT p.*, v.nama_vendor, u.username
    FROM pengadaan p
    LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
    LEFT JOIN user u ON u.iduser = p.user_iduser
    WHERE 1=1
";

if (!empty($search)) {
    $searchSafe = $koneksi->real_escape_string($search);
    $query .= " AND (v.nama_vendor LIKE '%$searchSafe%' OR u.username LIKE '%$searchSafe%')";
}

if (!empty($filterStatus)) {
    $statusSafe = $koneksi->real_escape_string($filterStatus);
    $query .= " AND p.status = '$statusSafe'";
}

if (!empty($filterVendor)) {
    $vendorSafe = $koneksi->real_escape_string($filterVendor);
    $query .= " AND p.vendor_idvendor = '$vendorSafe'";
}

$query .= " ORDER BY p.idpengadaan DESC";
$data = $koneksi->query($query);

// Proses Tambah
if(isset($_POST['tambah'])) {
    $vendor_idvendor = $_POST['vendor_idvendor'];
    
    $insert = $koneksi->query("INSERT INTO pengadaan (user_iduser, vendor_idvendor, subtotal_nilai, ppn, total_nilai) 
                               VALUES ('$iduser', '$vendor_idvendor', 0, 0, 0)");
    
    if($insert) {
        $idpengadaan = $koneksi->insert_id;
        echo "<script>alert('Pengadaan berhasil dibuat'); window.location='detail_pengadaan.php?id=$idpengadaan';</script>";
    }
}

if(isset($_GET['hapus'])) {
    $idpengadaan = $_GET['hapus'];
    
    // Hapus detail 
    $koneksi->query("DELETE FROM detail_pengadaan WHERE idpengadaan='$idpengadaan'");
    // Hapus header
    $delete = $koneksi->query("DELETE FROM pengadaan WHERE idpengadaan='$idpengadaan'");
    
    if($delete) {
        echo "<script>alert('Pengadaan berhasil dihapus'); window.location='pengadaan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Pengadaan - db Store</title>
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
                    <h1 class="mt-4">Pengadaan</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Daftar transaksi pengadaan barang!</li>
                    </ol>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPengadaan">
                                    <i class="fas fa-plus"></i> Buat Pengadaan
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

                                    <select name="vendor" class="form-select form-select-sm" style="width: 160px;">
                                        <option value="">Semua Vendor</option>
                                        <?php
                                        $vendors = $koneksi->query("SELECT * FROM vendor WHERE status='Aktif' ORDER BY nama_vendor");
                                        while ($v = $vendors->fetch_assoc()):
                                        ?>
                                            <option value="<?= $v['idvendor'] ?>" <?= $filterVendor == $v['idvendor'] ? 'selected' : '' ?>>
                                                <?= $v['nama_vendor'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>

                                    <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                        <option value="">Semua Status</option>
                                        <option value="in process" <?= $filterStatus == 'in process' ? 'selected' : '' ?>>In Process</option>
                                        <option value="sebagian" <?= $filterStatus == 'sebagian' ? 'selected' : '' ?>>Sebagian</option>
                                        <option value="selesai" <?= $filterStatus == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                        <option value="batal" <?= $filterStatus == 'batal' ? 'selected' : '' ?>>Batal</option>
                                    </select>

                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    
                                    <?php if($search || $filterStatus || $filterVendor): ?>
                                    <a href="pengadaan.php" class="btn btn-secondary btn-sm">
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
                                            <th>Vendor</th>
                                            <th>User</th>
                                            <th>Subtotal</th>
                                            <th>PPN (10%)</th>
                                            <th>Total</th>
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
                                            <td><?= $d['idpengadaan'] ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($d['timestamp'])) ?></td>
                                            <td><?= $d['nama_vendor'] ?></td>
                                            <td><?= $d['username'] ?></td>
                                            <td>Rp <?= number_format($d['subtotal_nilai'], 0, ',', '.') ?></td>
                                            <td>Rp <?= number_format($d['ppn'], 0, ',', '.') ?></td>
                                            <td><strong>Rp <?= number_format($d['total_nilai'], 0, ',', '.') ?></strong></td>
                                            <td>
                                                <?php
                                                $badgeClass = 'secondary';
                                                if($d['status'] == 'in process') $badgeClass = 'warning';
                                                elseif($d['status'] == 'sebagian') $badgeClass = 'info';
                                                elseif($d['status'] == 'selesai') $badgeClass = 'success';
                                                elseif($d['status'] == 'batal') $badgeClass = 'danger';
                                                ?>
                                                <span class="badge bg-<?= $badgeClass ?>">
                                                    <?= ucfirst($d['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="detail_pengadaan.php?id=<?= $d['idpengadaan'] ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="?hapus=<?= $d['idpengadaan'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus pengadaan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        else: 
                                        ?>
                                        <tr>
                                            <td colspan="9" class="text-center">Tidak ada data pengadaan</td>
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

    <!-- Modal Tambah Pengadaan -->
    <div class="modal fade" id="modalTambahPengadaan">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Buat Pengadaan Baru</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Pilih Vendor</label>
                            <select name="vendor_idvendor" class="form-control" required>
                                <option value="">-- Pilih Vendor --</option>
                                <?php
                                $vendors = $koneksi->query("SELECT * FROM vendor WHERE status='Aktif' ORDER BY nama_vendor");
                                while ($v = $vendors->fetch_assoc()):
                                ?>
                                    <option value="<?= $v['idvendor'] ?>"><?= $v['nama_vendor'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Setelah membuat pengadaan, Anda akan diarahkan ke halaman detail untuk menambahkan barang.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button name="tambah" class="btn btn-primary">Buat Pengadaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/projectpbd/js/scripts.js"></script>
</body>
</html>
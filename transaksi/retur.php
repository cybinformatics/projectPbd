<?php
session_start();
include '../function.php';

$iduser = isset($_SESSION['iduser']) ? $_SESSION['iduser'] : 1;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filterPenerimaan = isset($_GET['penerimaan']) ? $_GET['penerimaan'] : '';
$filterTanggalDari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '';
$filterTanggalSampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '';

$query = "
    SELECT 
        r.idretur,
        r.created_at,
        p.idpenerimaan,
        pg.idpengadaan,
        v.nama_vendor,
        u.username,
        COUNT(dr.iddetail_retur) as jumlah_item,
        SUM(dr.jumlah) as total_qty_retur
    FROM retur r
    LEFT JOIN penerimaan p ON p.idpenerimaan = r.idpenerimaan
    LEFT JOIN pengadaan pg ON pg.idpengadaan = p.idpengadaan
    LEFT JOIN vendor v ON v.idvendor = pg.vendor_idvendor
    LEFT JOIN user u ON u.iduser = r.iduser
    LEFT JOIN detail_retur dr ON dr.idretur = r.idretur
    WHERE 1=1
";

if (!empty($search)) {
    $searchSafe = $koneksi->real_escape_string($search);
    $query .= " AND (v.nama_vendor LIKE '%$searchSafe%' OR u.username LIKE '%$searchSafe%')";
}

if (!empty($filterPenerimaan)) {
    $penerimaanSafe = $koneksi->real_escape_string($filterPenerimaan);
    $query .= " AND r.idpenerimaan = '$penerimaanSafe'";
}

if (!empty($filterTanggalDari)) {
    $tanggalDariSafe = $koneksi->real_escape_string($filterTanggalDari);
    $query .= " AND DATE(r.created_at) >= '$tanggalDariSafe'";
}

if (!empty($filterTanggalSampai)) {
    $tanggalSampaiSafe = $koneksi->real_escape_string($filterTanggalSampai);
    $query .= " AND DATE(r.created_at) <= '$tanggalSampaiSafe'";
}

$query .= " GROUP BY r.idretur ORDER BY r.idretur DESC";
$data = $koneksi->query($query);

// Proses Tambah
if(isset($_POST['tambah'])) {
    $idpenerimaan = $_POST['idpenerimaan'];
    
    $insert = $koneksi->query("INSERT INTO retur (idpenerimaan, iduser, created_at) 
                               VALUES ('$idpenerimaan', '$iduser', NOW())");
    
    if($insert) {
        $idretur = $koneksi->insert_id;
        echo "<script>alert('Retur berhasil dibuat'); window.location='detail_retur.php?id=$idretur';</script>";
    }
}

// Proses Hapus
if(isset($_GET['hapus'])) {
    $idretur = $_GET['hapus'];
    
    // Hapus detail dulu
    $koneksi->query("DELETE FROM detail_retur WHERE idretur='$idretur'");
    // Hapus header
    $delete = $koneksi->query("DELETE FROM retur WHERE idretur='$idretur'");
    
    if($delete) {
        echo "<script>alert('Retur berhasil dihapus'); window.location='retur.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Retur - db Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
                    <h1 class="mt-4">Retur Barang</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Daftar retur barang dari penerimaan!</li>
                    </ol>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahRetur">
                                    <i class="fas fa-plus"></i> Buat Retur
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

                                    <select name="penerimaan" class="form-select form-select-sm" style="width: 200px;">
                                        <option value="">Semua Penerimaan</option>
                                        <?php
                                        $penerimaans = $koneksi->query("
                                            SELECT p.idpenerimaan, p.created_at, v.nama_vendor
                                            FROM penerimaan p
                                            JOIN pengadaan pg ON pg.idpengadaan = p.idpengadaan
                                            JOIN vendor v ON v.idvendor = pg.vendor_idvendor
                                            ORDER BY p.idpenerimaan DESC
                                        ");
                                        while ($pen = $penerimaans->fetch_assoc()):
                                        ?>
                                            <option value="<?= $pen['idpenerimaan'] ?>" <?= $filterPenerimaan == $pen['idpenerimaan'] ? 'selected' : '' ?>>
                                                #<?= $pen['idpenerimaan'] ?> - <?= $pen['nama_vendor'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>

                                    <input 
                                        type="date" 
                                        name="tanggal_dari" 
                                        class="form-control form-control-sm" 
                                        value="<?= htmlspecialchars($filterTanggalDari) ?>"
                                        style="width: 150px;"
                                    >
                                    
                                    <input 
                                        type="date" 
                                        name="tanggal_sampai" 
                                        class="form-control form-control-sm" 
                                        value="<?= htmlspecialchars($filterTanggalSampai) ?>"
                                        style="width: 150px;"
                                    >

                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    
                                    <?php if($search || $filterPenerimaan || $filterTanggalDari || $filterTanggalSampai): ?>
                                    <a href="retur.php" class="btn btn-secondary btn-sm">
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
                                            <th>ID Retur</th>
                                            <th>Tanggal</th>
                                            <th>Penerimaan</th>
                                            <th>Pengadaan</th>
                                            <th>Vendor</th>
                                            <th>User</th>
                                            <th>Jumlah Item</th>
                                            <th>Total Qty</th>
                                            <th style="width: 150px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if($data && $data->num_rows > 0):
                                            while($d = $data->fetch_assoc()): 
                                        ?>
                                        <tr>
                                            <td><span class="badge bg-warning">#<?= $d['idretur'] ?></span></td>
                                            <td><?= date('d/m/Y H:i', strtotime($d['created_at'])) ?></td>
                                            <td>#<?= $d['idpenerimaan'] ?></td>
                                            <td>#<?= $d['idpengadaan'] ?></td>
                                            <td><?= $d['nama_vendor'] ?></td>
                                            <td><?= $d['username'] ?></td>
                                            <td class="text-center"><?= $d['jumlah_item'] ?></td>
                                            <td class="text-center"><strong><?= number_format($d['total_qty_retur']) ?></strong></td>
                                            <td>
                                                <a href="detail_retur.php?id=<?= $d['idretur'] ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="?hapus=<?= $d['idretur'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus retur ini? Stok akan dikembalikan!')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        else: 
                                        ?>
                                        <tr>
                                            <td colspan="9" class="text-center">Tidak ada data retur</td>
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

    <!-- Modal Tambah Retur -->
    <div class="modal fade" id="modalTambahRetur">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Buat Retur Baru</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Pilih Penerimaan</label>
                            <select name="idpenerimaan" id="select_penerimaan" class="form-control" required>
                                <option value="">-- Cari Penerimaan --</option>
                                <?php
                                $penerimaans = $koneksi->query("
                                    SELECT 
                                        p.idpenerimaan,
                                        p.created_at,
                                        pg.idpengadaan,
                                        v.nama_vendor,
                                        COUNT(dp.iddetail_penerimaan) as jumlah_item
                                    FROM penerimaan p
                                    JOIN pengadaan pg ON pg.idpengadaan = p.idpengadaan
                                    JOIN vendor v ON v.idvendor = pg.vendor_idvendor
                                    LEFT JOIN detail_penerimaan dp ON dp.idpenerimaan = p.idpenerimaan
                                    GROUP BY p.idpenerimaan
                                    ORDER BY p.idpenerimaan DESC
                                ");
                                while ($pen = $penerimaans->fetch_assoc()):
                                ?>
                                    <option value="<?= $pen['idpenerimaan'] ?>">
                                        #<?= $pen['idpenerimaan'] ?> | <?= $pen['nama_vendor'] ?> | 
                                        <?= date('d/m/Y', strtotime($pen['created_at'])) ?> | 
                                        (<?= $pen['jumlah_item'] ?> item)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Catatan:</strong> Setelah membuat retur, Anda akan diarahkan ke halaman detail untuk menambahkan barang yang diretur.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button name="tambah" class="btn btn-warning">Buat Retur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="/projectpbd/js/scripts.js"></script>
    
    <script>
    $(document).ready(function() {
        $('#select_penerimaan').select2({
            theme: 'bootstrap-5',
            placeholder: 'Cari penerimaan...',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalTambahRetur')
        });
    });
    </script>
</body>
</html>
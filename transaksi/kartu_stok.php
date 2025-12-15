<?php
session_start();
include '../function.php';

// Filter parameters
$filterBarang = isset($_GET['barang']) ? $_GET['barang'] : '';
$filterJenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$filterTanggalDari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '';
$filterTanggalSampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '';

// Build query
$query = "
    SELECT 
        ks.idkartu_stok,
        ks.created_at,
        b.nama AS nama_barang,
        ks.jenis_transaksi,
        ks.masuk,
        ks.keluar,
        ks.stock,
        ks.idtransaksi
    FROM kartu_stok ks
    JOIN barang b ON b.idbarang = ks.idbarang
    WHERE 1=1
";

if (!empty($filterBarang)) {
    $barangSafe = $koneksi->real_escape_string($filterBarang);
    $query .= " AND ks.idbarang = '$barangSafe'";
}

if (!empty($filterJenis)) {
    $jenisSafe = $koneksi->real_escape_string($filterJenis);
    $query .= " AND ks.jenis_transaksi = '$jenisSafe'";
}

if (!empty($filterTanggalDari)) {
    $tanggalDariSafe = $koneksi->real_escape_string($filterTanggalDari);
    $query .= " AND DATE(ks.created_at) >= '$tanggalDariSafe'";
}

if (!empty($filterTanggalSampai)) {
    $tanggalSampaiSafe = $koneksi->real_escape_string($filterTanggalSampai);
    $query .= " AND DATE(ks.created_at) <= '$tanggalSampaiSafe'";
}

$query .= " ORDER BY ks.created_at DESC, ks.idkartu_stok DESC";
$data = $koneksi->query($query);

$summaryQuery = "
    SELECT 
        COUNT(*) as total_transaksi,
        IFNULL(SUM(masuk), 0) as total_masuk,
        IFNULL(SUM(keluar), 0) as total_keluar
    FROM kartu_stok
    WHERE 1=1
";

if (!empty($filterBarang)) {
    $summaryQuery .= " AND idbarang = '$barangSafe'";
}
if (!empty($filterJenis)) {
    $summaryQuery .= " AND jenis_transaksi = '$jenisSafe'";
}
if (!empty($filterTanggalDari)) {
    $summaryQuery .= " AND DATE(created_at) >= '$tanggalDariSafe'";
}
if (!empty($filterTanggalSampai)) {
    $summaryQuery .= " AND DATE(created_at) <= '$tanggalSampaiSafe'";
}

$summary = $koneksi->query($summaryQuery)->fetch_assoc();

$summary['total_transaksi'] = $summary['total_transaksi'] ?? 0;
$summary['total_masuk'] = $summary['total_masuk'] ?? 0;
$summary['total_keluar'] = $summary['total_keluar'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Kartu Stok - Store Admin</title>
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
                    <h1 class="mt-4">Kartu Stok</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Riwayat pergerakan stok barang!</li>
                    </ol>
                    
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <div class="small">Total Transaksi</div>
                                    <div style="font-size:28px; font-weight:bold;">
                                        <?= number_format($summary['total_transaksi']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <div class="small">Total Barang Masuk</div>
                                    <div style="font-size:28px; font-weight:bold;">
                                        <?= number_format($summary['total_masuk']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <div class="small">Total Barang Keluar</div>
                                    <div style="font-size:28px; font-weight:bold;">
                                        <?= number_format($summary['total_keluar']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-filter me-2"></i>
                            Filter Data
                        </div>
                        <div class="card-body">
                            <form method="GET" class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Barang</label>
                                    <select name="barang" class="form-select">
                                        <option value="">Semua Barang</option>
                                        <?php
                                        $barangs = $koneksi->query("SELECT * FROM barang ORDER BY nama");
                                        while ($b = $barangs->fetch_assoc()):
                                        ?>
                                            <option value="<?= $b['idbarang'] ?>" <?= $filterBarang == $b['idbarang'] ? 'selected' : '' ?>>
                                                <?= $b['nama'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label">Jenis Transaksi</label>
                                    <select name="jenis" class="form-select">
                                        <option value="">Semua Jenis</option>
                                        <option value="R" <?= $filterJenis == 'R' ? 'selected' : '' ?>>Penerimaan (Masuk)</option>
                                        <option value="J" <?= $filterJenis == 'J' ? 'selected' : '' ?>>Penjualan (Keluar)</option>
                                        <option value="T" <?= $filterJenis == 'T' ? 'selected' : '' ?>>Retur (Keluar)</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">Tanggal Dari</label>
                                    <input type="date" name="tanggal_dari" class="form-control" value="<?= htmlspecialchars($filterTanggalDari) ?>">
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">Tanggal Sampai</label>
                                    <input type="date" name="tanggal_sampai" class="form-control" value="<?= htmlspecialchars($filterTanggalSampai) ?>">
                                </div>
                                
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                                
                                <?php if($filterBarang || $filterJenis || $filterTanggalDari || $filterTanggalSampai): ?>
                                <div class="col-md-12">
                                    <a href="kartu_stok.php" class="btn btn-secondary">
                                        <i class="fas fa-redo"></i> Reset Filter
                                    </a>
                                </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Data Kartu Stok
                        </div>
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Waktu</th>
                                            <th>Barang</th>
                                            <th>Jenis Transaksi</th>
                                            <th>Masuk</th>
                                            <th>Keluar</th>
                                            <th>Stok Akhir</th>
                                            <th>ID Transaksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if($data && $data->num_rows > 0):
                                            while($d = $data->fetch_assoc()): 
                                                // Determine row color and transaction type
                                                if ($d['jenis_transaksi'] == 'R') {
                                                    $warna = "table-success";
                                                    $jenis = "Penerimaan (Masuk)";
                                                    $icon = '<i class="fas fa-arrow-down text-success"></i>';
                                                } elseif ($d['jenis_transaksi'] == 'J') {
                                                    $warna = "table-danger";
                                                    $jenis = "Penjualan (Keluar)";
                                                    $icon = '<i class="fas fa-arrow-up text-danger"></i>';
                                                } else {
                                                    $warna = "table-warning";
                                                    $jenis = "Retur (Keluar)";
                                                    $icon = '<i class="fas fa-undo text-warning"></i>';
                                                }
                                        ?>
                                        <tr class="<?= $warna ?>">
                                            <td><?= $d['idkartu_stok'] ?></td>
                                            <td><?= date('d/m/Y H:i:s', strtotime($d['created_at'])) ?></td>
                                            <td><strong><?= $d['nama_barang'] ?></strong></td>
                                            <td><?= $icon ?> <?= $jenis ?></td>
                                            <td class="text-center">
                                                <?= $d['masuk'] > 0 ? '<span class="badge bg-success">' . number_format($d['masuk']) . '</span>' : '-' ?>
                                            </td>
                                            <td class="text-center">
                                                <?= $d['keluar'] > 0 ? '<span class="badge bg-danger">' . number_format($d['keluar']) . '</span>' : '-' ?>
                                            </td>
                                            <td class="text-center">
                                                <strong><?= number_format($d['stock']) ?></strong>
                                            </td>
                                            <td class="text-center"><?= $d['idtransaksi'] ?></td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        else: 
                                        ?>
                                        <tr>
                                            <td colspan="8" class="text-center">Tidak ada data kartu stok</td>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/projectpbd/js/scripts.js"></script>
</body>
</html>
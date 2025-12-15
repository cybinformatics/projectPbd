<?php
include '../function.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';
$filterBadanHukum = isset($_GET['badan_hukum']) ? $_GET['badan_hukum'] : '';

$query = "SELECT * FROM vendor WHERE 1=1";

if (!empty($search)) {
    $searchSafe = $koneksi->real_escape_string($search);
    $query .= " AND nama_vendor LIKE '%$searchSafe%'";
}

if (!empty($filterStatus)) {
    $statusSafe = $koneksi->real_escape_string($filterStatus);
    $query .= " AND status = '$statusSafe'";
}

if (!empty($filterBadanHukum)) {
    $bhSafe = $koneksi->real_escape_string($filterBadanHukum);
    $query .= " AND badan_hukum = '$bhSafe'";
}

$query .= " ORDER BY idvendor DESC";
$data = $koneksi->query($query);

// Proses Tambah
if(isset($_POST['tambah'])) {
    $nama_vendor = $_POST['nama_vendor'];
    $badan_hukum = $_POST['badan_hukum'];
    $status = $_POST['status'];
    
    $insert = $koneksi->query("INSERT INTO vendor (nama_vendor, badan_hukum, status) 
                               VALUES ('$nama_vendor', '$badan_hukum', '$status')");
    
    if($insert) {
        echo "<script>alert('Vendor berhasil ditambahkan'); window.location='vendor.php';</script>";
    }
}

// Proses Edit
if(isset($_POST['edit'])) {
    $idvendor = $_POST['idvendor'];
    $nama_vendor = $_POST['nama_vendor'];
    $badan_hukum = $_POST['badan_hukum'];
    $status = $_POST['status'];
    
    $update = $koneksi->query("UPDATE vendor SET 
                               nama_vendor='$nama_vendor', 
                               badan_hukum='$badan_hukum', 
                               status='$status' 
                               WHERE idvendor='$idvendor'");
    
    if($update) {
        echo "<script>alert('Vendor berhasil diupdate'); window.location='vendor.php';</script>";
    }
}

// Proses Hapus
if(isset($_GET['hapus'])) {
    $idvendor = $_GET['hapus'];
    $delete = $koneksi->query("DELETE FROM vendor WHERE idvendor='$idvendor'");
    
    if($delete) {
        echo "<script>alert('Vendor berhasil dihapus'); window.location='vendor.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Master Vendor - db Store </title>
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
                        <a class="nav-link" href="barang.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                            Barang
                        </a>
                        <a class="nav-link" href="vendor.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tag"></i></div>
                            Vendor
                        </a>
                        <a class="nav-link" href="satuan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Satuan
                        </a>
                        <a class="nav-link" href="margin.php">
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
                    <h1 class="mt-4">Master Vendor</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Data lengkap vendor supplier!</li>
                    </ol>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahVendor">
                                    <i class="fas fa-plus"></i> Tambah Vendor
                                </button>

                                <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
                                    <input 
                                        type="text" 
                                        name="search" 
                                        class="form-control form-control-sm" 
                                        placeholder="Cari nama vendor..." 
                                        value="<?= htmlspecialchars($search) ?>"
                                        style="min-width: 180px;"
                                    >

                                    <select name="badan_hukum" class="form-select form-select-sm" style="width: 140px;">
                                        <option value="">Semua Badan Hukum</option>
                                        <option value="P" <?= $filterBadanHukum == 'P' ? 'selected' : '' ?>>PT</option>
                                        <option value="C" <?= $filterBadanHukum == 'C' ? 'selected' : '' ?>>CV</option>
                                    </select>

                                    <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                        <option value="">Semua Status</option>
                                        <option value="Aktif" <?= $filterStatus == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                        <option value="Nonaktif" <?= $filterStatus == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                    </select>

                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    
                                    <?php if($search || $filterStatus || $filterBadanHukum): ?>
                                    <a href="vendor.php" class="btn btn-secondary btn-sm">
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
                                            <th>Nama Vendor</th>
                                            <th>Badan Hukum</th>
                                            <th>Status</th>
                                            <th style="width: 120px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if($data && $data->num_rows > 0):
                                            while($d = $data->fetch_assoc()): 
                                        ?>
                                        <tr>
                                            <td><?= $d['idvendor'] ?></td>
                                            <td><?= $d['nama_vendor'] ?></td>
                                            <td>
                                                <?php if($d['badan_hukum'] == 'P'): ?>
                                                    <span class="badge bg-primary">PT</span>
                                                <?php elseif($d['badan_hukum'] == 'C'): ?>
                                                    <span class="badge bg-info">CV</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $d['status']=='Aktif'?'success':'secondary' ?>">
                                                    <?= $d['status'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEdit<?= $d['idvendor'] ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?hapus=<?= $d['idvendor'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus vendor <?= $d['nama_vendor'] ?>?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="modalEdit<?= $d['idvendor'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST">
                                                        <div class="modal-header">
                                                            <h5>Edit Vendor</h5>
                                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="idvendor" value="<?= $d['idvendor'] ?>">
                                                            
                                                            <div class="mb-3">
                                                                <label>Nama Vendor</label>
                                                                <input name="nama_vendor" class="form-control" value="<?= $d['nama_vendor'] ?>" required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Badan Hukum</label>
                                                                <select name="badan_hukum" class="form-control" required>
                                                                    <option value="P" <?= $d['badan_hukum']=="P"?'selected':'' ?>>PT (Perseroan Terbatas)</option>
                                                                    <option value="C" <?= $d['badan_hukum']=="C"?'selected':'' ?>>CV (Commanditaire Vennootschap)</option>
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Status</label>
                                                                <select name="status" class="form-control" required>
                                                                    <option value="Aktif" <?= $d['status']=="Aktif"?'selected':'' ?>>Aktif</option>
                                                                    <option value="Nonaktif" <?= $d['status']=="Nonaktif"?'selected':'' ?>>Nonaktif</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button name="edit" class="btn btn-success">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <?php 
                                            endwhile;
                                        else: 
                                        ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data vendor</td>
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

    <!-- Modal Tambah Vendor -->
    <div class="modal fade" id="modalTambahVendor">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Tambah Vendor</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Vendor</label>
                            <input name="nama_vendor" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Badan Hukum</label>
                            <select name="badan_hukum" class="form-control" required>
                                <option value="">-- Pilih Badan Hukum --</option>
                                <option value="P">PT (Perseroan Terbatas)</option>
                                <option value="C">CV (Commanditaire Vennootschap)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button name="tambah" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/projectpbd/js/scripts.js"></script>
</body>
</html>
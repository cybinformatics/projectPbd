<?php
include '../function.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filterStatus = isset($_GET['status']) ? $_GET['status'] : '';
$filterSatuan = isset($_GET['satuan']) ? $_GET['satuan'] : '';
$query = "
    SELECT b.*, s.nama_satuan
    FROM barang b
    LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
    WHERE 1=1
";

// search nama
if (!empty($search)) {
    $searchSafe = $koneksi->real_escape_string($search);
    $query .= " AND (b.nama LIKE '%$searchSafe%' OR b.jenis LIKE '%$searchSafe%')";
}

// status
if (!empty($filterStatus)) {
    $statusSafe = $koneksi->real_escape_string($filterStatus);
    $query .= " AND b.status = '$statusSafe'";
}

// satuan
if (!empty($filterSatuan)) {
    $satuanSafe = $koneksi->real_escape_string($filterSatuan);
    $query .= " AND b.idsatuan = '$satuanSafe'";
}

// urutan
$query .= " ORDER BY b.idbarang DESC";

$data = $koneksi->query($query);

// tambah barang
if(isset($_POST['tambah'])) {
    $jenis = $_POST['jenis'];
    $nama = $_POST['nama'];
    $idsatuan = $_POST['idsatuan'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $status = $_POST['status'];
    
    $insert = $koneksi->query("INSERT INTO barang (jenis, nama, idsatuan, harga, jumlah, status) 
                               VALUES ('$jenis', '$nama', '$idsatuan', '$harga', '$jumlah', '$status')");
    
    if($insert) {
        echo "<script>alert('Barang berhasil ditambahkan'); window.location='barang.php';</script>";
    }
}

// edit barang
if(isset($_POST['edit'])) {
    $idbarang = $_POST['idbarang'];
    $jenis = $_POST['jenis'];
    $nama = $_POST['nama'];
    $idsatuan = $_POST['idsatuan'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $status = $_POST['status'];
    
    $update = $koneksi->query("UPDATE barang SET 
                               jenis='$jenis', 
                               nama='$nama', 
                               idsatuan='$idsatuan', 
                               harga='$harga', 
                               jumlah='$jumlah', 
                               status='$status' 
                               WHERE idbarang='$idbarang'");
    
    if($update) {
        echo "<script>alert('Barang berhasil diupdate'); window.location='barang.php';</script>";
    }
}

// haps barang
if(isset($_GET['hapus'])) {
    $idbarang = $_GET['hapus'];
    $delete = $koneksi->query("DELETE FROM barang WHERE idbarang='$idbarang'");
    
    if($delete) {
        echo "<script>alert('Barang berhasil dihapus'); window.location='barang.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Master Barang - db Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/projectpbd/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="../index.php">db Store</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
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
                    <h1 class="mt-4">Master Barang</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Data lengkap terkait barang!</li>
                    </ol>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
                                    <i class="fas fa-plus"></i> Tambah Barang
                                </button>

                                <form method="GET" class="d-flex flex-wrap align-items-center gap-2">
                                    <input 
                                        type="text" 
                                        name="search" 
                                        class="form-control form-control-sm" 
                                        placeholder="Cari nama / jenis..." 
                                        value="<?= htmlspecialchars($search) ?>"
                                        style="min-width: 180px;">

                                    <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                        <option value="">Semua Status</option>
                                        <option value="Aktif" <?= $filterStatus == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                        <option value="Nonaktif" <?= $filterStatus == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                    </select>

                                    <select name="satuan" class="form-select form-select-sm" style="width: 140px;">
                                        <option value="">Semua Satuan</option>
                                        <?php
                                        $qs = $koneksi->query("SELECT * FROM satuan ORDER BY nama_satuan");
                                        while ($st = $qs->fetch_assoc()):
                                        ?>
                                            <option value="<?= $st['idsatuan'] ?>" 
                                                <?= $filterSatuan == $st['idsatuan'] ? 'selected' : '' ?>>
                                                <?= $st['nama_satuan'] ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>

                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    
                                    <?php if($search || $filterStatus || $filterSatuan): ?>
                                    <a href="barang.php" class="btn btn-secondary btn-sm">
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
                                            <th>Jenis</th>
                                            <th>Nama</th>
                                            <th>Satuan</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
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
                                            <td><?= $d['idbarang'] ?></td>
                                            <td><?= $d['jenis'] ?></td>
                                            <td><?= $d['nama'] ?></td>
                                            <td><?= $d['nama_satuan'] ?></td>
                                            <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                            <td><?= $d['jumlah'] ?></td>
                                            <td>
                                                <span class="badge bg-<?= $d['status']=='Aktif'?'success':'secondary' ?>">
                                                    <?= $d['status'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEdit<?= $d['idbarang'] ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?hapus=<?= $d['idbarang'] ?>" 
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus barang <?= $d['nama'] ?>?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <!--modal editnya -->
                                        <div class="modal fade" id="modalEdit<?= $d['idbarang'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST">
                                                        <div class="modal-header">
                                                            <h5>Edit Barang</h5>
                                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="idbarang" value="<?= $d['idbarang'] ?>">
                                                            
                                                            <div class="mb-3">
                                                                <label>Jenis</label>
                                                                <input name="jenis" class="form-control" value="<?= $d['jenis'] ?>" required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Nama</label>
                                                                <input name="nama" class="form-control" value="<?= $d['nama'] ?>" required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Satuan</label>
                                                                <select name="idsatuan" class="form-control" required>
                                                                    <?php
                                                                    $s2 = $koneksi->query("SELECT * FROM satuan");
                                                                    while($s = $s2->fetch_assoc()):
                                                                    ?>
                                                                        <option value="<?= $s['idsatuan'] ?>"
                                                                            <?= $s['idsatuan']==$d['idsatuan']?'selected':'' ?>>
                                                                            <?= $s['nama_satuan'] ?>
                                                                        </option>
                                                                    <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Harga</label>
                                                                <input name="harga" type="number" class="form-control" value="<?= $d['harga'] ?>" required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Jumlah</label>
                                                                <input name="jumlah" type="number" class="form-control" value="<?= $d['jumlah'] ?>" required>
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
                                            <td colspan="8" class="text-center">Tidak ada data barang</td>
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

    <!-- modal add barang -->
    <div class="modal fade" id="modalTambahBarang">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Tambah Barang</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Jenis</label>
                            <input name="jenis" class="form-control" placeholder="M/D/B/F" required>
                            <small class="text-muted">M:Makanan, D:Minuman, B:Bahan Pangan, F:Buah</small>
                        </div>
                        
                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input name="nama" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Satuan</label>
                            <select name="idsatuan" class="form-control" required>
                                <option value="">-- Pilih Satuan --</option>
                                <?php
                                $qs = $koneksi->query("SELECT * FROM satuan ORDER BY nama_satuan");
                                while ($s = $qs->fetch_assoc()):
                                ?>
                                    <option value="<?= $s['idsatuan'] ?>"><?= $s['nama_satuan'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label>Harga</label>
                            <input name="harga" type="number" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Jumlah</label>
                            <input name="jumlah" type="number" class="form-control" value="0" required>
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
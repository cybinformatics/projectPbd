<?php
session_start();
include '../function.php';

$idpengadaan = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data header pengadaan
$header = $koneksi->query("
    SELECT p.*, v.nama_vendor, u.username
    FROM pengadaan p
    LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
    LEFT JOIN user u ON u.iduser = p.user_iduser
    WHERE p.idpengadaan = '$idpengadaan'
")->fetch_assoc();

if(!$header) {
    echo "<script>alert('Pengadaan tidak ditemukan'); window.location='pengadaan.php';</script>";
    exit;
}

// Ambil detail pengadaan
$detail = $koneksi->query("
    SELECT dp.*, b.nama as nama_barang, s.nama_satuan
    FROM detail_pengadaan dp
    LEFT JOIN barang b ON b.idbarang = dp.idbarang
    LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
    WHERE dp.idpengadaan = '$idpengadaan'
    ORDER BY dp.iddetail_pengadaan
");

// Proses Tambah Detail
if(isset($_POST['tambah_detail'])) {
    $idbarang = $_POST['idbarang'];
    $jumlah = $_POST['jumlah'];
    $harga_satuan = $_POST['harga_satuan'];
    
    // Trigger akan otomatis hitung sub_total dan update total pengadaan
    $insert = $koneksi->query("
        INSERT INTO detail_pengadaan (idpengadaan, idbarang, jumlah, harga_satuan) 
        VALUES ('$idpengadaan', '$idbarang', '$jumlah', '$harga_satuan')
    ");
    
    if($insert) {
        echo "<script>alert('Detail berhasil ditambahkan'); window.location='detail_pengadaan.php?id=$idpengadaan';</script>";
    } else {
        echo "<script>alert('Error: " . $koneksi->error . "');</script>";
    }
}

// Proses Edit Detail
if(isset($_POST['edit_detail'])) {
    $iddetail = $_POST['iddetail_pengadaan'];
    $jumlah = $_POST['jumlah'];
    $harga_satuan = $_POST['harga_satuan'];
    
    // Trigger akan otomatis hitung sub_total dan update total pengadaan
    $update = $koneksi->query("
        UPDATE detail_pengadaan SET 
        jumlah = '$jumlah',
        harga_satuan = '$harga_satuan'
        WHERE iddetail_pengadaan = '$iddetail'
    ");
    
    if($update) {
        echo "<script>alert('Detail berhasil diupdate'); window.location='detail_pengadaan.php?id=$idpengadaan';</script>";
    }
}

// Proses Hapus Detail
if(isset($_GET['hapus_detail'])) {
    $iddetail = $_GET['hapus_detail'];
    
    // Cek apakah sudah ada penerimaan
    $cekPenerimaan = $koneksi->query("SELECT COUNT(*) as total FROM penerimaan WHERE idpengadaan='$idpengadaan'")->fetch_assoc()['total'];
    
    if($cekPenerimaan > 0) {
        echo "<script>alert('Tidak bisa hapus! Sudah ada penerimaan untuk pengadaan ini.'); window.location='detail_pengadaan.php?id=$idpengadaan';</script>";
    } else {
        $delete = $koneksi->query("DELETE FROM detail_pengadaan WHERE iddetail_pengadaan='$iddetail'");
        
        if($delete) {
            echo "<script>alert('Detail berhasil dihapus'); window.location='detail_pengadaan.php?id=$idpengadaan';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Detail Pengadaan #<?= $idpengadaan ?> - Store Admin</title>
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
                        <a class="nav-link" href="../penjualan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                            Penjualan
                        </a>
                        <a class="nav-link" href="k../artu_stok.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                            Kartu Stok
                        </a>
                        <a class="nav-link" href="../transaksi/retur.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                            retur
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
                    <h1 class="mt-4">Detail Pengadaan #<?= $idpengadaan ?></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="pengadaan.php">Pengadaan</a></li>
                        <li class="breadcrumb-item active">Detail #<?= $idpengadaan ?></li>
                    </ol>
                    
                    <!-- Info Header -->
                    <div class="row mb-4">
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-info-circle"></i> Informasi Pengadaan
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Vendor:</strong> <?= $header['nama_vendor'] ?></p>
                                            <p><strong>User:</strong> <?= $header['username'] ?></p>
                                            <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($header['timestamp'])) ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Status:</strong> 
                                                <span class="badge bg-<?= $header['status']=='selesai'?'success':'warning' ?>">
                                                    <?= ucfirst($header['status']) ?>
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-xl-4">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <i class="fas fa-calculator"></i> Total Nilai
                                </div>
                                <div class="card-body">
                                    <p><strong>Subtotal:</strong> Rp <?= number_format($header['subtotal_nilai'], 0, ',', '.') ?></p>
                                    <p><strong>PPN (10%):</strong> Rp <?= number_format($header['ppn'], 0, ',', '.') ?></p>
                                    <hr>
                                    <h4><strong>Total:</strong> Rp <?= number_format($header['total_nilai'], 0, ',', '.') ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Detail Items -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-list"></i> Item Barang
                                </div>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                    <i class="fas fa-plus"></i> Tambah Item
                                </button>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Barang</th>
                                            <th>Satuan</th>
                                            <th>Jumlah</th>
                                            <th>Harga Satuan</th>
                                            <th>Sub Total</th>
                                            <th style="width: 120px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if($detail && $detail->num_rows > 0):
                                            $no = 1;
                                            while($d = $detail->fetch_assoc()): 
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $d['nama_barang'] ?></td>
                                            <td><?= $d['nama_satuan'] ?></td>
                                            <td><?= $d['jumlah'] ?></td>
                                            <td>Rp <?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
                                            <td><strong>Rp <?= number_format($d['sub_total'], 0, ',', '.') ?></strong></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEdit<?= $d['iddetail_pengadaan'] ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?id=<?= $idpengadaan ?>&hapus_detail=<?= $d['iddetail_pengadaan'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus item ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="modalEdit<?= $d['iddetail_pengadaan'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST">
                                                        <div class="modal-header">
                                                            <h5>Edit Item</h5>
                                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="iddetail_pengadaan" value="<?= $d['iddetail_pengadaan'] ?>">
                                                            
                                                            <div class="mb-3">
                                                                <label>Barang</label>
                                                                <input type="text" class="form-control" value="<?= $d['nama_barang'] ?>" disabled>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Jumlah</label>
                                                                <input name="jumlah" type="number" class="form-control" value="<?= $d['jumlah'] ?>" required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Harga Satuan</label>
                                                                <input name="harga_satuan" type="number" step="0.01" class="form-control" value="<?= $d['harga_satuan'] ?>" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button name="edit_detail" class="btn btn-success">Simpan</button>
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
                                            <td colspan="7" class="text-center">Belum ada item barang</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <a href="pengadaan.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Tambah Item Barang</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Barang</label>
                            <select name="idbarang" class="form-control" required>
                                <option value="">-- Pilih Barang --</option>
                                <?php
                                $barangs = $koneksi->query("SELECT b.*, s.nama_satuan FROM barang b LEFT JOIN satuan s ON s.idsatuan=b.idsatuan WHERE b.status='Aktif' ORDER BY b.nama");
                                while ($b = $barangs->fetch_assoc()):
                                ?>
                                    <option value="<?= $b['idbarang'] ?>">
                                        <?= $b['nama'] ?> (<?= $b['nama_satuan'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label>Jumlah</label>
                            <input name="jumlah" type="number" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Harga Satuan</label>
                            <input name="harga_satuan" type="number" step="0.01" class="form-control" required>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Sub total akan dihitung otomatis oleh sistem.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button name="tambah_detail" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/projectpbd/js/scripts.js"></script>
</body>
</html>
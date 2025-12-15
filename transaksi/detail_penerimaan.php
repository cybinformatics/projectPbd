<?php
session_start();
include '../function.php';

$idpenerimaan = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data header penerimaan
$header = $koneksi->query("
    SELECT pr.*, p.idpengadaan, v.nama_vendor, u.username
    FROM penerimaan pr
    LEFT JOIN pengadaan p ON p.idpengadaan = pr.idpengadaan
    LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
    LEFT JOIN user u ON u.iduser = pr.iduser
    WHERE pr.idpenerimaan = '$idpenerimaan'
")->fetch_assoc();

if(!$header) {
    echo "<script>alert('Penerimaan tidak ditemukan'); window.location='penerimaan.php';</script>";
    exit;
}

$idpengadaan = $header['idpengadaan'];

// Ambil detail pengadaan yang bisa diterima
$detailPengadaan = $koneksi->query("
    SELECT dp.*, b.nama as nama_barang, s.nama_satuan,
           IFNULL((SELECT SUM(dpr.jumlah) FROM detail_penerimaan dpr 
                   JOIN penerimaan pr2 ON pr2.idpenerimaan = dpr.idpenerimaan 
                   WHERE pr2.idpengadaan = '$idpengadaan' 
                   AND dpr.barang_idbarang = dp.idbarang), 0) as sudah_terima
    FROM detail_pengadaan dp
    LEFT JOIN barang b ON b.idbarang = dp.idbarang
    LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
    WHERE dp.idpengadaan = '$idpengadaan'
");

// Ambil detail penerimaan
$detail = $koneksi->query("
    SELECT dpr.*, b.nama as nama_barang, s.nama_satuan
    FROM detail_penerimaan dpr
    LEFT JOIN barang b ON b.idbarang = dpr.barang_idbarang
    LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
    WHERE dpr.idpenerimaan = '$idpenerimaan'
    ORDER BY dpr.iddetail_penerimaan
");

// Proses Tambah Detail
if(isset($_POST['tambah_detail'])) {
    $barang_idbarang = $_POST['barang_idbarang'];
    $jumlah = $_POST['jumlah'];
    $harga_satuan_terima = $_POST['harga_satuan_terima'];
    $insert = $koneksi->query("
        INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah, harga_satuan_terima, sub_total_terima) 
        VALUES ('$idpenerimaan', '$barang_idbarang', '$jumlah', '$harga_satuan_terima', ($jumlah * $harga_satuan_terima))
    ");
    
    if($insert) {
        echo "<script>alert('Barang berhasil diterima. Stok otomatis bertambah!'); window.location='detail_penerimaan.php?id=$idpenerimaan';</script>";
    } else {
        echo "<script>alert('Error: " . $koneksi->error . "');</script>";
    }
}

// Proses Edit Detail
if(isset($_POST['edit_detail'])) {
    $iddetail = $_POST['iddetail_penerimaan'];
    $jumlah = $_POST['jumlah'];
    $harga_satuan_terima = $_POST['harga_satuan_terima'];
    
    // Trigger akan otomatis update stok dan kartu_stok
    $update = $koneksi->query("
        UPDATE detail_penerimaan SET 
        jumlah = '$jumlah',
        harga_satuan_terima = '$harga_satuan_terima',
        sub_total_terima = ($jumlah * $harga_satuan_terima)
        WHERE iddetail_penerimaan = '$iddetail'
    ");
    
    if($update) {
        echo "<script>alert('Detail berhasil diupdate. Stok disesuaikan!'); window.location='detail_penerimaan.php?id=$idpenerimaan';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Detail Penerimaan #<?= $idpenerimaan ?> - Store Admin</title>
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
                        <a class="nav-link" href="../pengadaan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                            Pengadaan
                        </a>
                        <a class="nav-link" href="../penerimaan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-inbox"></i></div>
                            Penerimaan
                        </a>
                        <a class="nav-link" href="../penjualan.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-cash-register"></i></div>
                            Penjualan
                        </a>
                        <a class="nav-link active" href="../retur.php">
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
                    <h1 class="mt-4">Detail Penerimaan #<?= $idpenerimaan ?></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="penerimaan.php">Penerimaan</a></li>
                        <li class="breadcrumb-item active">Detail #<?= $idpenerimaan ?></li>
                    </ol>
                    
                    <!-- Info Header -->
                    <div class="row mb-4">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-info-circle"></i> Informasi Penerimaan
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p><strong>ID Pengadaan:</strong> #<?= $header['idpengadaan'] ?></p>
                                            <p><strong>Vendor:</strong> <?= $header['nama_vendor'] ?></p>
                                        </div>
                                        <div class="col-md-4">
                                            <p><strong>User:</strong> <?= $header['username'] ?></p>
                                            <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($header['created_at'])) ?></p>
                                        </div>
                                        <div class="col-md-4">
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
                    </div>

                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <strong>Otomatis:</strong> Saat menambah penerimaan, stok barang akan bertambah otomatis dan tercatat di kartu stok!
                    </div>
                    
                    <!-- Detail Items yang sudah diterima -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-check-square"></i> Barang yang Sudah Diterima
                                </div>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                    <i class="fas fa-plus"></i> Terima Barang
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
                                            <th>Jumlah Terima</th>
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
                                            <td><span class="badge bg-success"><?= $d['jumlah'] ?></span></td>
                                            <td>Rp <?= number_format($d['harga_satuan_terima'], 0, ',', '.') ?></td>
                                            <td><strong>Rp <?= number_format($d['sub_total_terima'], 0, ',', '.') ?></strong></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEdit<?= $d['iddetail_penerimaan'] ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="modalEdit<?= $d['iddetail_penerimaan'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST">
                                                        <div class="modal-header">
                                                            <h5>Edit Penerimaan</h5>
                                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="iddetail_penerimaan" value="<?= $d['iddetail_penerimaan'] ?>">
                                                            
                                                            <div class="mb-3">
                                                                <label>Barang</label>
                                                                <input type="text" class="form-control" value="<?= $d['nama_barang'] ?>" disabled>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Jumlah Terima</label>
                                                                <input name="jumlah" type="number" class="form-control" value="<?= $d['jumlah'] ?>" required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Harga Satuan Terima</label>
                                                                <input name="harga_satuan_terima" type="number" step="0.01" class="form-control" value="<?= $d['harga_satuan_terima'] ?>" required>
                                                            </div>

                                                            <div class="alert alert-warning">
                                                                <i class="fas fa-exclamation-triangle"></i> Perubahan jumlah akan menyesuaikan stok barang!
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
                                            <td colspan="7" class="text-center">Belum ada barang yang diterima</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <a href="penerimaan.php" class="btn btn-secondary">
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Terima Barang dari Pengadaan #<?= $idpengadaan ?></h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Barang</th>
                                        <th>Dipesan</th>
                                        <th>Sudah Terima</th>
                                        <th>Sisa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $detailPengadaan->data_seek(0);
                                    while($dp = $detailPengadaan->fetch_assoc()): 
                                        $sisa = $dp['jumlah'] - $dp['sudah_terima'];
                                    ?>
                                    <tr>
                                        <td><?= $dp['nama_barang'] ?></td>
                                        <td><?= $dp['jumlah'] ?></td>
                                        <td><?= $dp['sudah_terima'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $sisa > 0 ? 'warning' : 'success' ?>">
                                                <?= $sisa ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label>Pilih Barang</label>
                            <select name="barang_idbarang" class="form-control" id="selectBarang" required>
                                <option value="">-- Pilih Barang --</option>
                                <?php
                                $detailPengadaan->data_seek(0);
                                while ($dp = $detailPengadaan->fetch_assoc()):
                                    $sisa = $dp['jumlah'] - $dp['sudah_terima'];
                                    if($sisa > 0):
                                ?>
                                    <option value="<?= $dp['idbarang'] ?>" 
                                            data-harga="<?= $dp['harga_satuan'] ?>"
                                            data-sisa="<?= $sisa ?>">
                                        <?= $dp['nama_barang'] ?> (<?= $dp['nama_satuan'] ?>) - Sisa: <?= $sisa ?>
                                    </option>
                                <?php 
                                    endif;
                                endwhile; 
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label>Jumlah Terima</label>
                            <input name="jumlah" type="number" class="form-control" id="inputJumlah" required>
                            <small class="text-muted">Max: <span id="maxJumlah">-</span></small>
                        </div>
                        
                        <div class="mb-3">
                            <label>Harga Satuan Terima</label>
                            <input name="harga_satuan_terima" type="number" step="0.01" class="form-control" id="inputHarga" required>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Stok barang akan bertambah otomatis saat disimpan!
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button name="tambah_detail" class="btn btn-primary">Terima Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/projectpbd/js/scripts.js"></script>
    <script>
        document.getElementById('selectBarang').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const harga = selected.getAttribute('data-harga');
            const sisa = selected.getAttribute('data-sisa');
            
            document.getElementById('inputHarga').value = harga;
            document.getElementById('maxJumlah').textContent = sisa;
            document.getElementById('inputJumlah').max = sisa;
        });
    </script>
</body>
</html>
<?php
session_start();
include '../function.php';

$idpenjualan = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data header penjualan
$header = $koneksi->query("
    SELECT pj.*, u.username, m.persen
    FROM penjualan pj
    LEFT JOIN user u ON u.iduser = pj.iduser
    LEFT JOIN margin_penjualan m ON m.idmargin_penjualan = pj.idmargin_penjualan
    WHERE pj.idpenjualan = '$idpenjualan'
")->fetch_assoc();

if(!$header) {
    echo "<script>alert('Penjualan tidak ditemukan'); window.location='penjualan.php';</script>";
    exit;
}

// Ambil detail penjualan
$detail = $koneksi->query("
    SELECT dp.*, b.nama as nama_barang, s.nama_satuan, b.jumlah as stok_tersedia
    FROM detail_penjualan dp
    LEFT JOIN barang b ON b.idbarang = dp.idbarang
    LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
    WHERE dp.penjualan_idpenjualan = '$idpenjualan'
    ORDER BY dp.iddetail_penjualan
");

// Proses Tambah Detail
if(isset($_POST['tambah_detail'])) {
    $idbarang = $_POST['idbarang'];
    $jumlah = $_POST['jumlah'];
    $harga_satuan = $_POST['harga_satuan'];
    
    // Cek stok dulu
    $cekStok = $koneksi->query("SELECT jumlah FROM barang WHERE idbarang='$idbarang'")->fetch_assoc();
    
    if($cekStok['jumlah'] < $jumlah) {
        echo "<script>alert('Stok tidak cukup! Stok tersedia: " . $cekStok['jumlah'] . "'); window.location='detail_penjualan.php?id=$idpenjualan';</script>";
    } else {
        // Trigger akan otomatis:
        // 1. Cek stok (di BEFORE INSERT)
        // 2. Hitung subtotal
        // 3. Kurangi stok barang (di AFTER INSERT)
        // 4. Catat ke kartu_stok
        // 5. Update total penjualan
        $insert = $koneksi->query("
            INSERT INTO detail_penjualan (penjualan_idpenjualan, idbarang, jumlah, harga_satuan) 
            VALUES ('$idpenjualan', '$idbarang', '$jumlah', '$harga_satuan')
        ");
        
        if($insert) {
            echo "<script>alert('Item berhasil ditambahkan. Stok otomatis berkurang!'); window.location='detail_penjualan.php?id=$idpenjualan';</script>";
        } else {
            echo "<script>alert('Error: " . $koneksi->error . "');</script>";
        }
    }
}

// Proses Edit Detail
if(isset($_POST['edit_detail'])) {
    $iddetail = $_POST['iddetail_penjualan'];
    $jumlah = $_POST['jumlah'];
    $harga_satuan = $_POST['harga_satuan'];
    
    // Trigger akan otomatis sesuaikan stok dan kartu_stok
    $update = $koneksi->query("
        UPDATE detail_penjualan SET 
        jumlah = '$jumlah',
        harga_satuan = '$harga_satuan'
        WHERE iddetail_penjualan = '$iddetail'
    ");
    
    if($update) {
        echo "<script>alert('Detail berhasil diupdate. Stok disesuaikan!'); window.location='detail_penjualan.php?id=$idpenjualan';</script>";
    } else {
        echo "<script>alert('Error: " . $koneksi->error . "');</script>";
    }
}

// Proses Hapus Detail (jika diperlukan)
if(isset($_GET['hapus_detail'])) {
    $iddetail = $_GET['hapus_detail'];
    
    // Ambil data detail untuk kembalikan stok
    $detailData = $koneksi->query("SELECT * FROM detail_penjualan WHERE iddetail_penjualan='$iddetail'")->fetch_assoc();
    
    // Kembalikan stok
    $koneksi->query("UPDATE barang SET jumlah = jumlah + " . $detailData['jumlah'] . " WHERE idbarang='" . $detailData['idbarang'] . "'");
    
    // Hapus detail
    $delete = $koneksi->query("DELETE FROM detail_penjualan WHERE iddetail_penjualan='$iddetail'");
    
    if($delete) {
        // Update total penjualan
        $koneksi->query("CALL sp_update_total_penjualan($idpenjualan)");
        echo "<script>alert('Detail berhasil dihapus. Stok dikembalikan!'); window.location='detail_penjualan.php?id=$idpenjualan';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Detail Penjualan #<?= $idpenjualan ?> - Store Admin</title>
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
                    <h1 class="mt-4">Detail Penjualan #<?= $idpenjualan ?></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="penjualan.php">Penjualan</a></li>
                        <li class="breadcrumb-item active">Detail #<?= $idpenjualan ?></li>
                    </ol>
                    
                    <!-- Info Header -->
                    <div class="row mb-4">
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-info-circle"></i> Informasi Penjualan
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>User:</strong> <?= $header['username'] ?></p>
                                            <p><strong>Margin:</strong> <?= number_format($header['persen'], 2) ?>%</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($header['created_at'])) ?></p>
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

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Perhatian:</strong> Saat menambah penjualan, stok barang akan berkurang otomatis dan tercatat di kartu stok!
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
                                            <th>Subtotal</th>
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
                                            <td><strong>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></strong></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEdit<?= $d['iddetail_penjualan'] ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?id=<?= $idpenjualan ?>&hapus_detail=<?= $d['iddetail_penjualan'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus item ini? Stok akan dikembalikan.')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="modalEdit<?= $d['iddetail_penjualan'] ?>">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="POST">
                                                        <div class="modal-header">
                                                            <h5>Edit Item</h5>
                                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="iddetail_penjualan" value="<?= $d['iddetail_penjualan'] ?>">
                                                            
                                                            <div class="mb-3">
                                                                <label>Barang</label>
                                                                <input type="text" class="form-control" value="<?= $d['nama_barang'] ?>" disabled>
                                                                <small class="text-muted">Stok tersedia: <?= $d['stok_tersedia'] + $d['jumlah'] ?></small>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Jumlah</label>
                                                                <input name="jumlah" type="number" class="form-control" value="<?= $d['jumlah'] ?>" required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label>Harga Satuan</label>
                                                                <input name="harga_satuan" type="number" step="0.01" class="form-control" value="<?= $d['harga_satuan'] ?>" required>
                                                            </div>

                                                            <div class="alert alert-warning">
                                                                <i class="fas fa-exclamation-triangle"></i> Perubahan jumlah akan menyesuaikan stok!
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
                        <a href="penjualan.php" class="btn btn-secondary">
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
                        <h5>Tambah Item Penjualan</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Barang</label>
                            <select name="idbarang" class="form-control" id="selectBarang" required>
                                <option value="">-- Pilih Barang --</option>
                                <?php
                                $barangs = $koneksi->query("
                                    SELECT b.*, s.nama_satuan 
                                    FROM barang b 
                                    LEFT JOIN satuan s ON s.idsatuan=b.idsatuan 
                                    WHERE b.status='Aktif' AND b.jumlah > 0
                                    ORDER BY b.nama
                                ");
                                while ($b = $barangs->fetch_assoc()):
                                    // Hitung harga jual dengan margin
                                    $hargaJual = $b['harga'] * (1 + ($header['persen'] / 100));
                                ?>
                                    <option value="<?= $b['idbarang'] ?>" 
                                            data-stok="<?= $b['jumlah'] ?>"
                                            data-harga="<?= $hargaJual ?>">
                                        <?= $b['nama'] ?> (<?= $b['nama_satuan'] ?>) - Stok: <?= $b['jumlah'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label>Jumlah</label>
                            <input name="jumlah" type="number" class="form-control" id="inputJumlah" required>
                            <small class="text-muted">Stok tersedia: <span id="stokTersedia">-</span></small>
                        </div>
                        
                        <div class="mb-3">
                            <label>Harga Satuan (Sudah + Margin <?= number_format($header['persen'], 2) ?>%)</label>
                            <input name="harga_satuan" type="number" step="0.01" class="form-control" id="inputHarga" required>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Stok akan berkurang otomatis saat disimpan!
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
    <script>
        document.getElementById('selectBarang').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const stok = selected.getAttribute('data-stok');
            const harga = selected.getAttribute('data-harga');
            
            document.getElementById('stokTersedia').textContent = stok;
            document.getElementById('inputHarga').value = Math.round(harga);
            document.getElementById('inputJumlah').max = stok;
        });
    </script>
</body>
</html>
<?php
session_start();
include '../function.php';

$idretur = isset($_GET['id']) ? $_GET['id'] : 0;

// Get retur header
$retur = $koneksi->query("
    SELECT 
        r.*,
        p.idpenerimaan,
        pg.idpengadaan,
        v.nama_vendor,
        u.username
    FROM retur r
    JOIN penerimaan p ON p.idpenerimaan = r.idpenerimaan
    JOIN pengadaan pg ON pg.idpengadaan = p.idpengadaan
    JOIN vendor v ON v.idvendor = pg.vendor_idvendor
    JOIN user u ON u.iduser = r.iduser
    WHERE r.idretur = '$idretur'
")->fetch_assoc();

if(!$retur) {
    echo "<script>alert('Retur tidak ditemukan'); window.location='retur.php';</script>";
    exit;
}

// Get detail retur
$details = $koneksi->query("
    SELECT 
        dr.*,
        dp.barang_idbarang,
        b.nama AS nama_barang,
        s.nama_satuan,
        dp.jumlah AS jumlah_diterima,
        dp.harga_satuan_terima
    FROM detail_retur dr
    JOIN detail_penerimaan dp ON dp.iddetail_penerimaan = dr.iddetail_penerimaan
    JOIN barang b ON b.idbarang = dp.barang_idbarang
    JOIN satuan s ON s.idsatuan = b.idsatuan
    WHERE dr.idretur = '$idretur'
");

// Get barang yang bisa diretur (dari penerimaan ini)
$barangTersedia = $koneksi->query("
    SELECT 
        dp.iddetail_penerimaan,
        dp.barang_idbarang,
        b.nama AS nama_barang,
        s.nama_satuan,
        dp.jumlah AS jumlah_diterima,
        dp.harga_satuan_terima,
        IFNULL(SUM(dr.jumlah), 0) AS sudah_diretur,
        (dp.jumlah - IFNULL(SUM(dr.jumlah), 0)) AS bisa_diretur
    FROM detail_penerimaan dp
    JOIN barang b ON b.idbarang = dp.barang_idbarang
    JOIN satuan s ON s.idsatuan = b.idsatuan
    LEFT JOIN detail_retur dr ON dr.iddetail_penerimaan = dp.iddetail_penerimaan
    WHERE dp.idpenerimaan = '{$retur['idpenerimaan']}'
    GROUP BY dp.iddetail_penerimaan
    HAVING bisa_diretur > 0
");


if(isset($_POST['tambah_detail'])) {
    $iddetail_penerimaan = $_POST['iddetail_penerimaan'];
    $jumlah = $_POST['jumlah'];
    $alasan = $_POST['alasan'];
    

    $cek = $koneksi->query("
        SELECT 
            dp.jumlah AS jumlah_diterima,
            IFNULL(SUM(dr.jumlah), 0) AS sudah_diretur
        FROM detail_penerimaan dp
        LEFT JOIN detail_retur dr ON dr.iddetail_penerimaan = dp.iddetail_penerimaan
        WHERE dp.iddetail_penerimaan = '$iddetail_penerimaan'
        GROUP BY dp.iddetail_penerimaan
    ")->fetch_assoc();
    
    $bisa_diretur = $cek['jumlah_diterima'] - $cek['sudah_diretur'];
    
    if($jumlah > $bisa_diretur) {
        echo "<script>alert('Jumlah retur melebihi yang tersedia! Maksimal: $bisa_diretur');</script>";
    } else {
        $insert = $koneksi->query("
            INSERT INTO detail_retur (idretur, iddetail_penerimaan, jumlah, alasan)
            VALUES ('$idretur', '$iddetail_penerimaan', '$jumlah', '$alasan')
        ");
        
        if($insert) {
            echo "<script>alert('Detail retur berhasil ditambahkan'); window.location='detail_retur.php?id=$idretur';</script>";
        }
    }
}

// Proses Update Detail
if(isset($_POST['update_detail'])) {
    $iddetail_retur = $_POST['iddetail_retur'];
    $jumlah = $_POST['jumlah'];
    $alasan = $_POST['alasan'];
    
    $update = $koneksi->query("
        UPDATE detail_retur 
        SET jumlah = '$jumlah', alasan = '$alasan'
        WHERE iddetail_retur = '$iddetail_retur'
    ");
    
    if($update) {
        echo "<script>alert('Detail retur berhasil diupdate'); window.location='detail_retur.php?id=$idretur';</script>";
    }
}

// Proses Hapus Detail
if(isset($_GET['hapus_detail'])) {
    $iddetail_retur = $_GET['hapus_detail'];
    
    $delete = $koneksi->query("DELETE FROM detail_retur WHERE iddetail_retur='$iddetail_retur'");
    
    if($delete) {
        echo "<script>alert('Detail retur berhasil dihapus'); window.location='detail_retur.php?id=$idretur';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Detail Retur #<?= $idretur ?> - Store Admin</title>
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
                    <h1 class="mt-4">Detail Retur #<?= $idretur ?></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="retur.php">Retur</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                    
                    <!-- Info Retur -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-white">
                                    <i class="fas fa-info-circle"></i> Informasi Retur
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">ID Retur</th>
                                            <td><span class="badge bg-warning">#<?= $retur['idretur'] ?></span></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Retur</th>
                                            <td><?= date('d/m/Y H:i', strtotime($retur['created_at'])) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Penerimaan</th>
                                            <td>
                                                <a href="detail_penerimaan.php?id=<?= $retur['idpenerimaan'] ?>" class="btn btn-sm btn-info">
                                                    #<?= $retur['idpenerimaan'] ?> <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Pengadaan</th>
                                            <td>
                                                <a href="detail_pengadaan.php?id=<?= $retur['idpengadaan'] ?>" class="btn btn-sm btn-primary">
                                                    #<?= $retur['idpengadaan'] ?> <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Vendor</th>
                                            <td><?= $retur['nama_vendor'] ?></td>
                                        </tr>
                                        <tr>
                                            <th>User</th>
                                            <td><?= $retur['username'] ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <i class="fas fa-chart-bar"></i> Ringkasan
                                </div>
                                <div class="card-body">
                                    <?php
                                    $summary = $koneksi->query("
                                        SELECT 
                                            COUNT(*) as jumlah_item,
                                            SUM(jumlah) as total_qty
                                        FROM detail_retur
                                        WHERE idretur = '$idretur'
                                    ")->fetch_assoc();
                                    ?>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h3 class="text-warning"><?= $summary['jumlah_item'] ?></h3>
                                            <small>Jumlah Item Diretur</small>
                                        </div>
                                        <div class="col-6">
                                            <h3 class="text-danger"><?= number_format($summary['total_qty']) ?></h3>
                                            <small>Total Quantity Retur</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tambah Detail -->
                    <div class="card mb-4 border-warning">
                        <div class="card-header bg-warning text-white">
                            <i class="fas fa-plus"></i> Tambah Barang Retur
                        </div>
                        <div class="card-body">
                            <?php if($barangTersedia && $barangTersedia->num_rows > 0): ?>
                            <form method="POST" id="formTambah">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label>Barang <span class="text-danger">*</span></label>
                                        <select name="iddetail_penerimaan" id="select_barang" class="form-control" required>
                                            <option value="">-- Cari/Pilih Barang --</option>
                                            <?php while($bt = $barangTersedia->fetch_assoc()): ?>
                                                <option 
                                                    value="<?= $bt['iddetail_penerimaan'] ?>"
                                                    data-max="<?= $bt['bisa_diretur'] ?>"
                                                    data-satuan="<?= $bt['nama_satuan'] ?>"
                                                >
                                                    <?= $bt['nama_barang'] ?> 
                                                    (Diterima: <?= $bt['jumlah_diterima'] ?> | 
                                                    Diretur: <?= $bt['sudah_diretur'] ?> | 
                                                    Tersisa: <?= $bt['bisa_diretur'] ?>)
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <label>Jumlah Retur <span class="text-danger">*</span></label>
                                        <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required>
                                        <small class="text-muted">Max: <span id="max_qty">-</span> <span id="satuan_text"></span></small>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <label>Alasan Retur <span class="text-danger">*</span></label>
                                        <input type="text" name="alasan" class="form-control" placeholder="Ex: Barang rusak" required>
                                    </div>
                                    
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" name="tambah_detail" class="btn btn-warning w-100">
                                            <i class="fas fa-plus"></i> Tambah
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <?php else: ?>
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i> Tidak ada barang yang bisa diretur dari penerimaan ini.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Tabel Detail -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-list"></i> Daftar Barang Diretur
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-warning">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Barang</th>
                                            <th>Satuan</th>
                                            <th>Jumlah Diterima</th>
                                            <th>Jumlah Retur</th>
                                            <th>Harga Satuan</th>
                                            <th>Subtotal</th>
                                            <th>Alasan</th>
                                            <th width="12%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if($details && $details->num_rows > 0):
                                            $no = 1;
                                            $total_retur = 0;
                                            while($d = $details->fetch_assoc()): 
                                                $subtotal = $d['jumlah'] * $d['harga_satuan_terima'];
                                                $total_retur += $subtotal;
                                        ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td><?= $d['nama_barang'] ?></td>
                                            <td><?= $d['nama_satuan'] ?></td>
                                            <td class="text-center"><?= number_format($d['jumlah_diterima']) ?></td>
                                            <td class="text-center"><strong class="text-danger"><?= number_format($d['jumlah']) ?></strong></td>
                                            <td class="text-end">Rp <?= number_format($d['harga_satuan_terima'], 0, ',', '.') ?></td>
                                            <td class="text-end"><strong>Rp <?= number_format($subtotal, 0, ',', '.') ?></strong></td>
                                            <td><small><?= $d['alasan'] ?></small></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-info" 
                                                        onclick="editDetail(<?= $d['iddetail_retur'] ?>, '<?= $d['nama_barang'] ?>', <?= $d['jumlah'] ?>, '<?= addslashes($d['alasan']) ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?id=<?= $idretur ?>&hapus_detail=<?= $d['iddetail_retur'] ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Hapus item ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        ?>
                                        <tr class="table-secondary">
                                            <td colspan="6" class="text-end"><strong>TOTAL NILAI RETUR:</strong></td>
                                            <td class="text-end"><strong class="text-danger fs-5">Rp <?= number_format($total_retur, 0, ',', '.') ?></strong></td>
                                            <td colspan="2"></td>
                                        </tr>
                                        <?php 
                                        else: 
                                        ?>
                                        <tr>
                                            <td colspan="9" class="text-center">Belum ada barang diretur</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <a href="retur.php" class="btn btn-secondary">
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

    <!-- Modal Edit Detail -->
    <div class="modal fade" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Edit Detail Retur</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="iddetail_retur" id="edit_id">
                        
                        <div class="mb-3">
                            <label>Barang</label>
                            <input type="text" id="edit_barang" class="form-control" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label>Jumlah Retur</label>
                            <input type="number" name="jumlah" id="edit_jumlah" class="form-control" min="1" required>
                        </div>
                        
                        <div class="mb-3">
                            <label>Alasan</label>
                            <input type="text" name="alasan" id="edit_alasan" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button name="update_detail" class="btn btn-warning">Update</button>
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
        $('#select_barang').select2({
            theme: 'bootstrap-5',
            placeholder: 'Cari barang...',
            allowClear: true,
            width: '100%'
        });
        
        $('#select_barang').on('change', function() {
            const selected = $(this).find(':selected');
            const max = selected.data('max');
            const satuan = selected.data('satuan');
            
            $('#max_qty').text(max || '-');
            $('#satuan_text').text(satuan || '');
            $('#jumlah').attr('max', max);
            $('#jumlah').val('');
        });

        $('#jumlah').on('input', function() {
            const max = parseInt($(this).attr('max'));
            const val = parseInt($(this).val());
            
            if(val > max) {
                alert('Jumlah tidak boleh melebihi ' + max);
                $(this).val(max);
            }
        });
    });
    
    function editDetail(id, barang, jumlah, alasan) {
        $('#edit_id').val(id);
        $('#edit_barang').val(barang);
        $('#edit_jumlah').val(jumlah);
        $('#edit_alasan').val(alasan);
        
        var modal = new bootstrap.Modal(document.getElementById('modalEdit'));
        modal.show();
    }
    </script>
</body>
</html>
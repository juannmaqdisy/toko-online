<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>POS - Kasir Penjualan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .border-left-primary { border-left: .25rem solid #4e73df!important; }
        .border-left-success { border-left: .25rem solid #1cc88a!important; }
        .border-left-danger { border-left: .25rem solid #e74a3b!important; }
        .sidebar { min-height: 100vh; background: #4e73df; background-image: linear-gradient(180deg,#4e73df 10%%,#224abe 100%%); }
        .sidebar .nav-link { color: rgba(255,255,255,.8); font-weight: 700; }
        .sidebar .nav-link:hover { color: #fff; }
        .sidebar .nav-item.active .nav-link { color: #fff; background-color: rgba(255,255,255,.15); }
    </style>
</head>
<body class="bg-light">

<div class="d-flex">
    <div class="sidebar p-3 text-white" style="width: 250px;">
        <div class="text-center mb-4">
            <h5 class="font-weight-bold"><i class="fas fa-store"></i> Kasir Toko</h5>
            <hr class="border-light">
        </div>
        <ul class="nav flex-column font-weight-bold">
            <li class="nav-item mb-2">
                <a href="<?= base_url('dashboard') ?>" class="nav-link rounded">
                    <i class="fas fa-fw fa-boxes mr-2"></i> Dashboard 
                </a>
            </li>
            <li class="nav-item mb-2 active">
                <a href="<?= base_url('transaksi') ?>" class="nav-link rounded">
                    <i class="fas fa-fw fa-shopping-cart mr-2"></i> Kasir (POS)
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="<?= base_url('transaksi/riwayat') ?>" class="nav-link rounded">
                    <i class="fas fa-fw fa-history mr-2"></i> Riwayat Transaksi
                </a>
            </li>
        </ul>
    </div>

    <div class="flex-grow-1">
        <nav class="navbar navbar-expand navbar-white bg-white static-top mb-4 shadow-sm px-4 justify-content-between">
            <h4 class="mb-0 text-gray-800 font-weight-bold"><i class="fas fa-calculator text-primary"></i> Point of Sale (POS)</h4>
            <div class="text-muted small">
                <i class="fas fa-user-circle"></i> Petugas Kasir: <strong><?= $this->session->userdata('first_name') ?? 'Petugas' ?></strong>
            </div>
        </nav>

        <div class="container-fluid px-4">
            
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <div class="row mb-4">
                <div class="col-xl-4 col-md-6 mb-2">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body py-2">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Item di Keranjang</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($keranjang ?? []) ?> Produk</div>
                                </div>
                                <div class="col-auto"><i class="fas fa-shopping-basket fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-md-6 mb-2">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body py-2">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Tagihan Saat Ini</div>
                                    <div class="h4 mb-0 font-weight-bold text-success">Rp <?= number_format($total, 0, ',', '.'); ?></div>
                                </div>
                                <div class="col-auto"><i class="fas fa-money-bill-wave fa-2x text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card shadow mb-4">
                        <div class="card-body bg-white border-bottom py-3">
                            <form action="<?= base_url('transaksi/tambah_keranjang'); ?>" method="post" class="form-row align-items-center" id="form-pos">
                                <div class="col-md-7 my-1">
                                    <label class="sr-only">Pilih Produk</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-light"><i class="fas fa-barcode"></i></div>
                                        </div>
                                        <select name="produk_id" class="form-control" required>
                                            <option value="">-- Cari / Pilih Produk --</option>
                                            <?php foreach($produk as $p): ?>
                                                <option value="<?= $p->id; ?>">
                                                    <?= htmlspecialchars($p->name); ?> (Stok: <?= $p->stock; ?>) - Rp<?= number_format($p->sell_price, 0, ',', '.'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 my-1">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-light">Qty</div>
                                        </div>
                                        <input type="number" name="jumlah" value="1" min="1" class="form-control text-center" required>
                                    </div>
                                </div>
                                <div class="col-md-2 my-1">
                                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-plus"></i> Tambah</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card shadow">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-light">
                            <h6 class="m-0 font-weight-bold text-secondary"><i class="fas fa-list-ol"></i> Daftar Belanja Mandiri</h6>
                            <?php if(!empty($keranjang)): ?>
                                <a href="<?= base_url('transaksi/kosongkan_keranjang'); ?>" class="btn btn-sm btn-outline-danger shadow-sm" onclick="return confirm('Kosongkan semua isi keranjang belanja?')">
                                    <i class="fas fa-trash-alt"></i> Bersihkan
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover mb-0 m-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Nama Produk</th>
                                            <th class="text-right" width="20%">Harga Satuan</th>
                                            <th class="text-center" width="12%">Qty</th>
                                            <th class="text-right" width="22%">Subtotal</th>
                                            <th class="text-center" width="10%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($keranjang)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-5 text-muted">
                                                    <i class="fas fa-shopping-cart fa-3x text-gray-300 mb-3 d-block"></i>
                                                    Belum ada item produk di dalam keranjang belanja.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach($keranjang as $item): ?>
                                                <tr>
                                                    <td class="align-middle font-weight-bold text-dark"><?= htmlspecialchars($item['nama']); ?></td>
                                                    <td class="text-right align-middle">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                                    <td class="text-center align-middle font-weight-bold"><?= $item['jumlah']; ?></td>
                                                    <td class="text-right align-middle text-primary font-weight-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                                    <td class="text-center align-middle">
                                                        <a href="<?= base_url('transaksi/hapus_keranjang/'.$item['produk_id']); ?>" class="btn btn-sm btn-circle btn-danger" title="Hapus item">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow mb-4 border-left-success">
                        <div class="card-header bg-success py-3">
                            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-receipt"></i> Checkout Kasir</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-4 bg-light p-3 rounded text-center">
                                <span class="text-muted text-uppercase font-weight-bold d-block small">TOTAL YANG HARUS DIBAYAR</span>
                                <h2 class="font-weight-bold text-danger mb-0">Rp <?= number_format($total, 0, ',', '.'); ?></h2>
                            </div>
                            
                            <form action="<?= base_url('transaksi/bayar'); ?>" method="post">
                                <input type="hidden" name="total" id="total_belanja" value="<?= $total; ?>">

                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">Jumlah Uang Tunai Bayar (Rp):</label>
                                    <div class="input-group input-group-lg">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text font-weight-bold">Rp</span>
                                        </div>
                                        <input type="number" name="bayar" id="uang_pay" class="form-control text-right font-weight-bold text-success" min="<?= $total; ?>" placeholder="0" required <?= empty($keranjang) ? 'disabled' : ''; ?>>
                                    </div>
                                </div>

                                <div class="form-group shadow-sm border rounded p-3 bg-white">
                                    <label class="font-weight-bold text-muted small text-uppercase mb-1 d-block">Uang Kembali Anda</label>
                                    <div class="text-right font-weight-bold text-dark h3 mb-0" id="uang_kembalian_label">Rp 0</div>
                                </div>

                                <button type="submit" class="btn btn-success btn-lg btn-block shadow font-weight-bold mt-4" <?= empty($keranjang) ? 'disabled' : ''; ?>>
                                    <i class="fas fa-save mr-2"></i> PROSES & SIMPAN TRANSAKSI
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const totalBelanja = <?= $total; ?>;
    const uangBayarInput = document.getElementById('uang_pay');
    const uangKembalianDiv = document.getElementById('uang_kembalian_label');

    if(uangBayarInput) {
        uangBayarInput.addEventListener('input', function() {
            const bayar = parseFloat(this.value) || 0;
            const kembalian = bayar - totalBelanja;

            if (kembalian >= 0) {
                uangKembalianDiv.innerText = 'Rp ' + kembalian.toLocaleString('id-ID');
                uangKembalianDiv.className = 'text-right font-weight-bold text-success h3 mb-0';
            } else {
                uangKembalianDiv.innerText = 'Rp 0';
                uangKembalianDiv.className = 'text-right font-weight-bold text-danger h3 mb-0';
            }
        });
    }

    // Auto-Submit saat produk dipilih langsung memicu keranjang
    // const selectProduk = document.querySelector('select[name="produk_id"]');
    // if (selectProduk) {
    //    selectProduk.addEventListener('change', function() {
    //        if (this.value !== "") {
    //            document.getElementById('form-pos').submit();
    //        }
    //    });
    //}
    
</script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>POS - Kasir Penjualan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🛒 Aplikasi Kasir (POS)</h2>
        <a href="<?= base_url('index.php/transaksi/riwayat'); ?>" class="btn btn-info">📋 Riwayat Transaksi</a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <form action="<?= base_url('index.php/transaksi/tambah_keranjang'); ?>" method="post" class="form-inline" id="form-pos">
                        <label class="mr-2 font-weight-bold">Pilih Produk:</label>
                        <select name="produk_id" class="form-control mr-3 col-md-5" required>
                            <option value="">-- Cari / Pilih Produk --</option>
                            <?php foreach($produk as $p): ?>
                                <option value="<?= $p->id; ?>">
                                    <?= $p->name; ?> (Stok: <?= $p->stock; ?>) - Rp<?= number_format($p->sell_price, 0, ',', '.'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label class="mr-2 font-weight-bold">Jumlah:</label>
                        <input type="number" name="jumlah" value="1" min="1" class="form-control mr-3" style="width: 80px;" required>

                        <button type="submit" class="btn btn-primary">➕ Tambah</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold text-secondary">🛒 Keranjang Belanja</h5>
                    <?php if(!empty($keranjang)): ?>
                        <a href="<?= base_url('index.php/transaksi/kosongkan_keranjang'); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Kosongkan keranjang?')">Kosongkan</a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>Produk</th>
                                <th class="text-right">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($keranjang)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada produk di keranjang.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($keranjang as $item): ?>
                                    <tr>
                                        <td><?= $item['nama']; ?></td>
                                        <td class="text-right">Rp<?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                        <td class="text-center"><?= $item['jumlah']; ?></td>
                                        <td class="text-right">Rp<?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/transaksi/hapus_keranjang/'.$item['produk_id']); ?>" class="btn btn-sm btn-danger">❌</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 font-weight-bold">🧾 Total Pembayaran</h5>
                </div>
                <div class="card-body">
                    <h1 class="text-right font-weight-bold text-danger mb-4">
                        Rp<?= number_format($total, 0, ',', '.'); ?>
                    </h1>
                    
                    <form action="<?= base_url('index.php/transaksi/bayar'); ?>" method="post">
                        <input type="hidden" name="total" id="total_belanja" value="<?= $total; ?>">

                        <div class="form-group">
                            <label class="font-weight-bold">Uang Bayar (Rp):</label>
                            <input type="number" name="bayar" id="uang_bayar" class="form-control form-control-lg text-right" min="<?= $total; ?>" placeholder="0" required <?= empty($keranjang) ? 'disabled' : ''; ?>>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Uang Kembalian:</label>
                            <div class="form-control form-control-lg bg-light text-right font-weight-bold" id="uang_kembalian" style="font-size: 1.5rem;">Rp0</div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg btn-block shadow font-weight-bold" <?= empty($keranjang) ? 'disabled' : ''; ?>>
                            💾 PROSES TRANSAKSI
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const totalBelanja = <?= $total; ?>;
    const uangBayarInput = document.getElementById('uang_bayar');
    const uangKembalianDiv = document.getElementById('uang_kembalian');

    // Fitur 1: Hitung kembalian otomatis
    if(uangBayarInput) {
        uangBayarInput.addEventListener('input', function() {
            const bayar = parseFloat(this.value) || 0;
            const kembalian = bayar - totalBelanja;

            if (kembalian >= 0) {
                uangKembalianDiv.innerText = 'Rp ' + kembalian.toLocaleString('id-ID');
                uangKembalianDiv.classList.remove('text-danger');
                uangKembalianDiv.classList.add('text-success');
            } else {
                uangKembalianDiv.innerText = 'Rp 0';
                uangKembalianDiv.classList.remove('text-success');
                uangKembalianDiv.classList.add('text-danger');
            }
        });
    }

    // Fitur 2: JavaScript Auto-Submit Saat Produk Dipilih / Di-scan
    const selectProduk = document.querySelector('select[name="produk_id"]');
    if (selectProduk) {
        selectProduk.addEventListener('change', function() {
            if (this.value !== "") {
                document.getElementById('form-pos').submit();
            }
        });
    }
</script>

</body>
</html>
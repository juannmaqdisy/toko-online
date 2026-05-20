<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi Penjualan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📋 Riwayat Transaksi Penjualan</h4>
            <a href="<?= site_url('transaksi'); ?>" class="btn btn-primary btn-sm">🛒 Kembali ke POS</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal Transaksi</th>
                        <th>Kasir</th>
                        <th class="text-right">Total Belanja</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($transaksi)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat transaksi data ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($transaksi as $t): ?>
                            <tr>
                                <td class="font-weight-bold text-primary"><?= $t->transaction_no; ?></td>
                                <td><?= date('d-m-Y H:i:s', strtotime($t->created_at)); ?></td>
                                <td><?= $t->first_name . ' ' . $t->last_name; ?></td>
                                <td class="text-right font-weight-bold text-success">Rp<?= number_format($t->total, 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <a href="<?= site_url('transaksi/struk/'.$t->id); ?>" class="btn btn-sm btn-outline-secondary">🖨️ Cetak Struk</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian - <?= $transaksi->transaction_no; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 320px;
            margin: 20px auto;
            font-size: 13px;
            line-height: 1.4;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        .action-buttons {
            margin-top: 30px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        @media print {
            .action-buttons, .action-buttons * { display: none !important; }
            body { margin: 0 auto; padding: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="text-center">
        <h6 class="font-weight-bold mb-0">SMK ASSALAFIYYAH SLEMAN</h6>
        <small>Yogyakarta, Indonesia</small><br>
        <small>Telp: 0812-3456-7890</small>
    </div>
    
    <div class="line"></div>
    
    <table>
        <tr><td>No. TRX :</td><td class="text-right font-weight-bold"><?= $transaksi->transaction_no; ?></td></tr>
        <tr><td>Tanggal :</td><td class="text-right"><?= date('d/m/Y H:i', strtotime($transaksi->created_at)); ?></td></tr>
        <tr><td>Kasir   :</td><td class="text-right"><?= htmlspecialchars($transaksi->first_name); ?></td></tr>
    </table>
    
    <div class="line"></div>
    
    <table>
        <?php foreach($transaksi->items as $item): ?>
            <tr>
                <td colspan="2"><strong><?= htmlspecialchars($item->nama_produk); ?></strong></td>
            </tr>
            <tr>
                <td><?= $item->quantity; ?> x Rp<?= number_format($item->price, 0, ',', '.'); ?></td>
                <td class="text-right">Rp<?= number_format($item->subtotal, 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr style="font-size: 15px;">
            <td><strong>TOTAL :</strong></td>
            <td class="text-right"><strong>Rp<?= number_format($transaksi->total, 0, ',', '.'); ?></strong></td>
        </tr>
        <tr>
            <td>TUNAI :</td>
            <td class="text-right">Rp<?= number_format($transaksi->pay_amount, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>KEMBALI :</td>
            <td class="text-right">Rp<?= number_format($transaksi->change_amount, 0, ',', '.'); ?></td>
        </tr>
    </table>
    
    <div class="line"></div>
    
    <div class="text-center mt-3">
        <strong>-- TERIMA KASIH --</strong><br>
        <small>Barang yang sudah dibeli<br>tidak dapat ditukar/dikembalikan.</small>
    </div>

    <div class="action-buttons">
        <button class="btn btn-primary btn-block shadow font-weight-bold mb-2" onclick="window.print()">
            <i class="fas fa-print"></i> CETAK STRUK SEKARANG
        </button>
        <a href="<?= base_url('transaksi'); ?>" class="btn btn-success btn-block shadow font-weight-bold mb-1">
            <i class="fas fa-shopping-cart"></i> KEMBALI KE POS (KASIR)
        </a>
        <a href="<?= base_url('transaksi/riwayat'); ?>" class="btn btn-secondary btn-block btn-sm shadow-sm">
            <i class="fas fa-history"></i> Buka Log Riwayat
        </a>
    </div>

</body>
</html>
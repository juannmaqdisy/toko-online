<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian - <?= $transaksi->transaction_no; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 10px auto;
            font-size: 14px;
            line-height: 1.3;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        .btn-print {
            background-color: #007bff; color: white; border: none;
            padding: 8px 15px; cursor: pointer; border-radius: 4px;
            display: block; width: 100%; margin-top: 20px; font-weight: bold;
        }
        @media print {
            .btn-print { display: none; }
            body { margin: 0; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="text-center">
        <strong>SMK ASSALAFIYYAH SLEMAN</strong><br>
        Yogyakarta, Indonesia<br>
        Telp: 0812-3456-7890
    </div>
    
    <div class="line"></div>
    
    <table>
        <tr><td>No. TRX :</td><td class="text-right"><?= $transaksi->transaction_no; ?></td></tr>
        <tr><td>Tanggal :</td><td class="text-right"><?= date('d/m/Y H:i', strtotime($transaksi->created_at)); ?></td></tr>
        <tr><td>Kasir   :</td><td class="text-right"><?= $transaksi->first_name; ?></td></tr>
    </table>
    
    <div class="line"></div>
    
    <table>
        <?php foreach($transaksi->items as $item): ?>
            <tr>
                <td colspan="2"><strong><?= $item->nama_produk; ?></strong></td>
            </tr>
            <tr>
                <td><?= $item->quantity; ?> x Rp<?= number_format($item->price, 0, ',', '.'); ?></td>
                <td class="text-right">Rp<?= number_format($item->subtotal, 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <div class="line"></div>
    
    <table>
        <tr>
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
    
    <div class="text-center" style="margin-top: 15px;">
        -- TERIMA KASIH --<br>
        Barang yang sudah dibeli<br>tidak dapat ditukar/dikembalikan.
    </div>

    <button class="btn-print" onclick="window.print()">🖨️ CETAK STRUK</button>
    <a href="<?= site_url('transaksi'); ?>" class="btn-print text-center" style="background-color: #6c757d; text-decoration: none;">🛒 KEMBALI KE POS</a>

    <script>
        window.onload = function() {
            // Un-comment kode dibawah jika ingin memicu printer dialog otomatis saat struk terbuka
            // window.print();
        }
    </script>
</body>
</html>
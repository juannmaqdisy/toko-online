<?php
/**
 * views/transaksi/riwayat.php
 * Halaman Log Riwayat Transaksi Penjualan
 */
?>

<div class="container-fluid">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"></h1> <a href="<?= base_url('transaksi'); ?>" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-cart-plus fa-sm text-white-50"></i> Buka Kasir POS
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-info"><i class="fas fa-table mr-1"></i> Log Buku Transaksi Terbaru</h6>
            <span class="badge badge-info py-2 px-3"><?= count($transaksi ?? []) ?> Entri Log Terdaftar</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" width="15%">No. Transaksi</th>
                            <th width="25%">Tanggal Penjualan</th>
                            <th>Petugas Kasir</th>
                            <th class="text-right" width="20%">Total Belanja</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($transaksi)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x text-gray-300 mb-3 d-block"></i>
                                    Belum ada data riwayat transaksi penjualan yang ditemukan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($transaksi as $t): ?>
                                <tr>
                                    <td class="font-weight-bold text-primary text-center align-middle"><?= $t->transaction_no; ?></td>
                                    <td class="align-middle text-dark"><i class="far fa-calendar-alt text-muted mr-1"></i> <?= date('d M Y H:i:s', strtotime($t->created_at)); ?></td>
                                    <td class="align-middle"><i class="fas fa-user-edit text-muted mr-1"></i> <?= htmlspecialchars($t->first_name . ' ' . $t->last_name); ?></td>
                                    <td class="text-right font-weight-bold text-success align-middle">Rp <?= number_format($t->total, 0, ',', '.'); ?></td>
                                    <td class="text-center align-middle">
                                        <a href="<?= base_url('transaksi/struk/'.$t->id); ?>" class="btn btn-sm btn-outline-secondary btn-icon-split shadow-sm" target="_blank" title="Print Struk">
                                            <i class="fas fa-print fa-sm mr-1"></i> Cetak Struk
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
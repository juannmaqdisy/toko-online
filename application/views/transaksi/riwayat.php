<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi Penjualan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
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
                <a href="<?= base_url('stok') ?>" class="nav-link rounded">
                    <i class="fas fa-fw fa-boxes mr-2"></i> Dashboard Stok
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="<?= base_url('transaksi') ?>" class="nav-link rounded">
                    <i class="fas fa-fw fa-shopping-cart mr-2"></i> Kasir (POS)
                </a>
            </li>
            <li class="nav-item mb-2 active">
                <a href="<?= base_url('transaksi/riwayat') ?>" class="nav-link rounded">
                    <i class="fas fa-fw fa-history mr-2"></i> Riwayat Transaksi
                </a>
            </li>
        </ul>
    </div>

    <div class="flex-grow-1">
        <nav class="navbar navbar-expand navbar-white bg-white static-top mb-4 shadow-sm px-4 justify-content-between">
            <h4 class="mb-0 text-gray-800 font-weight-bold"><i class="fas fa-history text-info"></i> Riwayat Penjualan</h4>
            <a href="<?= base_url('transaksi'); ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-cart-plus fa-sm text-white-50"></i> Buka Kasir POS
            </a>
        </nav>

        <div class="container-fluid px-4">
            
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-info"><i class="fas fa-table mr-1"></i> Log Buku Transaksi Terbaru</h6>
                    <span class="badge badge-info py-2 px-3"><?= count($transaksi ?? []) ?> Entri Log Terdaftar</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0 m-0">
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
                                                <a href="<?= base_url('transaksi/struk/'.$t->id); ?>" class="btn btn-sm btn-outline-secondary btn-icon-split shadow-sm" title="Print Struk">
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>